<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaveController;
use App\Models\User;
use App\Models\Room;
use App\Models\Receipt;
use App\Models\Position;
use App\Models\Branch;
use App\Models\Work_shift;
use App\Models\Schedule;
use App\Models\Leave;
use App\Models\RentBill;
use App\Models\RoomForRents;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class DashboardController extends Controller
{
    
    protected $LeaveController;

    public function __construct(LeaveController $LeaveController)
    {
        $this->LeaveController = $LeaveController;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id = null)
    {
        // return $lastMonth = Carbon::now()->subMonth()->year;
        // return session("branch_id");
        if(!is_null($id)){
            session(["branch_id" => $id]);
            return redirect('dashboard');
        }


        $data['page_url'] = 'dashboard';
        $summary = $this->summary(session("branch_id"));
        // การ์ด "วิเคราะห์รายรับค่าเช่ารายเดือน" + กราฟ "รายได้แยกตามประเภทการชำระ" ใช้ข้อมูลเดือนก่อนหน้า
        $prev_month = Carbon::now()->subMonth();
        $summary_month = $this->summary(session("branch_id"), $prev_month->month, $prev_month->year);
        $data['prev_month'] = $prev_month;
        // return $summary['all_receipt_late'];
        $total = $summary_month['all_receipt_on_time'] + $summary_month['all_receipt_late_with_appointment'] + $summary_month['all_receipt_late'];

        if ($total > 0) {
            $data['persen_overview'] = "100";
            $percent_on_time = ($summary_month['all_receipt_on_time'] / $total) * 100;
            $percent_late_with_appointment = ($summary_month['all_receipt_late_with_appointment'] / $total) * 100;
            $percent_late = ($summary_month['all_receipt_late'] / $total) * 100;
        } else {
            $data['persen_overview'] = "0";
            $percent_on_time = $percent_late_with_appointment = $percent_late = 0;
        }
        $data['percent_on_time'] = number_format($percent_on_time);
        $data['percent_late_with_appointment'] = number_format($percent_late_with_appointment);
        $data['percent_late'] = number_format($percent_late);
        $data['summary'] = $summary;
        $data['summary_month'] = $summary_month;

        return view('dashboard/index', $data);
    }
    public function overdue(Request $request)
    {
        $data['page_url'] = 'dashboard';
        // ใช้แค่ 2 ค่า ไม่ต้องคำนวณทั้ง summary() ที่ช้า
        $data['summary'] = [
            'overdueRoomCount'   => $this->summary_room_status(session("branch_id"))['overdueRoomCount'],
            'overdueTotalAmount' => $this->summary_overdue_amount(session("branch_id")),
        ];
        return view('dashboard/overdue', $data);
    }
    public function datatable(Request $request)
    {
            // 1️⃣ ดึง Room + RentBill + Receipt
            $rooms = Room::with([
                    'rent_bill' => function ($q) {
                        $q->whereIn('ref_status_id', [2, 4, 5, 7])
                        ->where('ref_type_id', 1)
                        ->with(['payment_list', 'receipt.payment_list']); // eager load กัน N+1 ใน accessor total_amount
                    }
                ])
                ->whereHas('floor.building', function ($q) {
                    $q->where('ref_branch_id', session('branch_id'));
                })
                ->get(); // ต้อง get ก่อน เพราะใช้ accessor

            // 2️⃣ คำนวณยอดค้างต่อห้อง + กรองเฉพาะที่มียอดค้าง
            $rooms = $rooms->map(function ($room) {

                $totalOverdue = 0;
                $overdueMonths = 0; // บิลค่าเช่า 1 ใบ = 1 เดือน

                foreach ($room->rent_bill as $bill) {
                    $billTotal = $bill->total_amount ?? 0;
                    $receiptTotal = $bill->receipt?->where('ref_status_id', '!=', 6)->sum('total_amount') ?? 0; // ไม่นับใบเสร็จที่ยกเลิก

                    $billOverdue = $billTotal - $receiptTotal;
                    $totalOverdue += $billOverdue;
                    if($billOverdue > 0){
                        $overdueMonths++;
                    }
                }

                $room->total_overdue = $totalOverdue;
                $room->overdue_months = $overdueMonths;

                return $room;

            })->filter(function ($room) {
                return $room->total_overdue > 0;
            });

            // ช่อง Search: ค้นจากชื่อห้อง หรือ ชื่อผู้เช่า (คอลัมน์ที่แสดงในตาราง)
            $search = trim((string) $request->search);
            if ($search !== '') {
                $rooms = $rooms->filter(function ($room) use ($search) {
                    $renter = $room->room_for_rent?->renter;
                    return mb_stripos((string) $room->name, $search) !== false
                        || ($renter && mb_stripos($renter->fullName(), $search) !== false);
                });
            }
            $rooms = $rooms->values(); // รี index ใหม่

            // 3️⃣ Pagination หลัง filter
            $perPage = (int) $request->limit ?: 10;
            $page = $request->get('page', 1);

            $paginatedRooms = new LengthAwarePaginator(
                $rooms->forPage($page, $perPage),
                $rooms->count(),
                $perPage,
                $page,
                [
                    'path' => $request->url(),
                    'query' => $request->query()
                ]
            );

        $data['list_data'] = $paginatedRooms;
        $data['query'] = request()->query();
        $data['query']['limit'] = $request->limit ?? 15;

        return view('dashboard/table', $data);
    }
    public function monthly_rent_income(Request $request)
    {
        $year = $request->input('year', now()->year);

        $receipts = \App\Models\Receipt::whereHas('room.floor.building', function ($query) {
                                                    $query->where('ref_branch_id', session("branch_id"));
                                                })
                                                // ->whereHas('invoice', function ($query) {
                                                //     $query->where('ref_status_id', 5);
                                                // })
                                                // ยึดเดือน/ปีของบิล ให้ตรงกับการ์ด "วิเคราะห์รายรับค่าเช่ารายเดือน"
                                                ->whereHas('invoice', function ($query) use ($year) {
                                                    $query->where('year', $year);
                                                })
                                                ->with(['payment_list', 'invoice'])
                                                ->where('ref_type_id', 1)
                                                ->where('ref_status_id', '!=', 6) // ไม่นับใบเสร็จที่ยกเลิก
                                                ->get();

        // แยกยอดตามประเภทการชำระ (payment_on_time) เหมือนการ์ด "วิเคราะห์รายรับค่าเช่ารายเดือน"
        $payment_types = [
            1 => 'จ่ายตรงเวลา',
            2 => 'จ่ายล่าช้าแบบนัดเวลา',
            3 => 'จ่ายล่าช้าแบบไม่ได้นัดเวลา',
        ];

        $series = [];
        foreach ($payment_types as $type_id => $type_name) {
            // ล่าช้า 2 แบบ แยกตามค่าปรับที่ตั้งในบิล (Receipt::paymentTimingType)
            $totalByMonth = $receipts->filter(fn ($r) => $r->paymentTimingType() === $type_id)
                                        ->groupBy(function ($item) {
                                            return (int) $item->invoice->month;
                                        })
                                        ->map(function ($group) {
                                            return $group->sum('total_amount');
                                        });

            $series[] = [
                'name' => $type_name,
                'data' => collect(range(1, 12))->map(function ($month) use ($totalByMonth) {
                                return $totalByMonth->get($month, 0);
                            })->values(),
            ];
        }

        return response()->json($series);
    }
    public function change_password_form()
    {
        $user = Auth::user();

        $user->work_start_date_th = $this->ChangeDateToTH($user->work_start_date);
        $user->birthday_th = $this->ChangeDateToTH($user->birthday);

        $data['user'] = $user;
        return view('dashboard/change_password', $data);

    }
    public function invoice($room_id)
    {
        $room = Room::find($room_id);
        $branch_id = session('branch_id');

        $invoice = RentBill::with(['room', 'receipt'])
                                ->where('ref_room_id', $room_id)
                                ->whereHas('room.floor.building', function ($q) use ($branch_id) {
                                    $q->where('ref_branch_id', $branch_id);
                                })
                                ->whereIn('ref_status_id', [2, 4, 5, 7])
                                ->where('ref_type_id', 1)
                                ->get()
                                ->filter(function ($bill) {

                                    $billTotal = $bill->total_amount ?? 0;
                                    $receiptTotal = $bill->receipt?->where('ref_status_id', '!=', 6)->sum('total_amount') ?? 0; // ไม่นับใบเสร็จที่ยกเลิก

                                    return $billTotal > $receiptTotal; // ค้างจริง
                                })
                                ->values(); // รีเซ็ตคีย์ใหม่หลัง filter เพื่อให้ $invoice[0] ใช้งานได้
        // $receipt = Receipt::where('ref_rent_bill_id', $id)->get();
        // $fine_invoice = PaymentList::where('ref_payment_id', $id)->where('document_type', 1)->where('fine', 1)->first();
        // $data['fine_invoice_price'] = 0;
        // if(@$fine_invoice){
        //     $data['fine_invoice_price'] = $fine_invoice->price;
        // }
        // $invoice_fine = PaymentList::where('ref_payment_id', $id)->where('document_type', 1)->where('fine', 1)->first();
        // $data['fine_price'] = $invoice_fine->price ?? 0;
        // if(@$receipt){
        //     foreach($receipt as $rec){
        //         $fine = PaymentList::where('ref_payment_id', $rec->id)->where('document_type', 2)->where('fine', 1)->first();
        //         if(@$fine){
        //             $data['fine_price'] = $invoice_fine->price - $fine->price;
        //         }
        //     }
        // }
        // $contract = Contract::find($invoice->ref_contract_id);
        // $data['expenses'] = AdditionalCosts::where('ref_rent_bill_id', $id)->get();
        // $data['invoice'] = $invoice;
        // $data['contract'] = $contract;
        // $data['bank'] = Bank::get();
        // $data['days'] = [
        //     'Sunday'    => 'อาทิตย์',
        //     'Monday'    => 'จันทร์',
        //     'Tuesday'   => 'อังคาร',
        //     'Wednesday' => 'พุธ',
        //     'Thursday'  => 'พฤหัสบดี',
        //     'Friday'    => 'ศุกร์',
        //     'Saturday'  => 'เสาร์',
        // ];
        
        // $prevMonth = (int)$invoice->month - 1;
        // $prevYear = (int)$invoice->year;

        // if ($prevMonth < 1) {
        //     $prevMonth = 12;
        //     $prevYear -= 1;
        // }

        // $prevMonth = str_pad($prevMonth, 2, '0', STR_PAD_LEFT);
        
        // $data['meterPrevious'] = Meter::where('ref_room_id', $contract->ref_room_id)->where('month', $prevMonth)->where('year', $prevYear)->first();

        $data['page_url'] = 'dashboard';
        // $invoice = RentBill::find($id);
        $data['room'] = $room;
        $data['invoice'] = $invoice;

        return view('dashboard/invoice', $data);
    }
    
    public function ChangeDateToTH($date)
    {
        ////////////////////// แปลงรูปแบบวันเกิดเป็น ไทย
        // สร้าง Carbon instance จากวันที่
        $m = date('m', strtotime($date));
        $date = Carbon::createFromFormat('Y-m-d', $date);

        // คำนวณปีพุทธศักราช
        $buddhistYear = $date->year + 543;

        // แปลงวันที่เป็นรูปแบบไทย
        $thaiDate = $date->formatLocalized('%e %B ' . $buddhistYear);
        
        $monthTH = [ 
                "01" => "มกราคม",
                "02" => "กุมภาพันธ์",
                "03" => "มีนาคม",
                "04" => "เมษายน",
                "05" => "พฤษภาคม",
                "06" => "มิถุนายน",
                "07" => "กรกฎาคม",
                "08" => "สิงหาคม",
                "09" => "กันยายน",
                "10" => "ตุลาคม",
                "11" => "พฤศจิกายน",
                "12" => "ธันวาคม"
        ];
        $monthEN = [    
                "01" => "January",
                "02" => "February",
                "03" => "March",
                "04" => "April",
                "05" => "May",
                "06" => "June",
                "07" => "July",
                "08" => "August",
                "09" => "September",
                "10" => "October",
                "11" => "November",
                "12" => "December"
        ];
        return str_replace($monthEN[$m], $monthTH[$m], $thaiDate);
    }
}
