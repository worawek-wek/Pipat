<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaveController;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use App\Models\RoomForRents;
use App\Models\Renter;
use App\Models\Contract;
use App\Models\Position;
use App\Models\Branch;
use App\Models\Receipt;
use App\Models\RentBill;
use App\Models\Bank;
use App\Models\PaymentList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as WriterXlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class ReportController extends Controller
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
    public function view_overview(Request $request)
    {
        $data['page_url'] = 'report/view-overview';
        
        return view('report/report-viewOverview', $data);
    }
    /**
     * รายงานภาพรวม: ห้องของสาขา + บิล (ค่าเช่า/จอง/ประกัน) ของ "เดือนที่เลือก" (ไม่นับบิลยกเลิก)
     * ใช้ร่วมกัน: ตาราง / Excel / PDF
     */
    public static function view_overview_query(Request $request)
    {
        $billMonth = function ($query) use ($request) {
            $query->where('ref_status_id', '!=', 6); // ไม่นับบิลที่ยกเลิก
            if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
                [$year, $month] = explode('-', $request->month);
                $query->where('year', $year)->where('month', $month);
            }
        };

        return Room::orderBy('rooms.name','ASC')
                    ->whereHas('floor.building', function ($query) {
                        $query->where('ref_branch_id', session("branch_id"));
                    })
                    ->with([
                        'rent_bill_rent'    => $billMonth,
                        'rent_bill_booking' => $billMonth,
                        'rent_bill_deposit' => $billMonth,
                    ]);
    }

    public function view_overview_datatable(Request $request)
    {
        $results = self::view_overview_query($request);
                                // ->leftJoin('receipts', 'rooms.id', '=',  'receipts.ref_room_id')
                                // ->leftJoin('rent_bills', 'receipts.ref_rent_bill_id', '=', 'rent_bills.id')
                                // ->leftJoin('renters', 'receipts.ref_renter_id', '=', 'renters.id')
                                // ->where('rent_bills.ref_type_id', 1)
                                // ->where('rent_bills.ref_status_id', 5)
                                // ->distinct('rooms.id')
                                // ->select('rooms.*','rent_bills.water_amount','rent_bills.electricity_amount', 'rooms.name as room_name', 'rooms.id as room_id', 'rooms.rent');
        
        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            // $results = $results->where('rent_bills.year', $year)
            //                 ->where('rent_bills.month', $month);
        }

        $limit = $request->limit ?? 15;

        $results = $results->paginate($limit);

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['list_data'] = $results;

        return view('report/report-viewOverview-table', $data);
    }
    // รายงานบิลค่าเช่า
    public function rent_bill(Request $request)
    {
        $data['page_url'] = 'report/rent-bill';


        return view('report/report-rentBill', $data);
    }
    public function rent_bill_datatable(Request $request)
    {
        $results = Receipt::orderBy(
                                Room::select('name')
                                    ->whereColumn('rooms.id', 'receipts.ref_room_id')
                                    ->limit(1)
                            )
                            ->whereHas('room.floor.building', function ($query) {
                                $query->where('ref_branch_id', session("branch_id"));
                            })
                            ->whereHas('invoice', function ($query) {
                                $query->where('ref_type_id', 1);
                            });
        
        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            // [$year, $month] = explode('-', $request->month);
            $results = $results->whereHas('invoice', function ($query) use ($request) {
                [$year, $month] = explode('-', $request->month);
                                $query->where('year', $year)
                                        ->where('month', $month);
                            });
        }

        $limit = $request->limit ?? 15;

        $results = $results->paginate($limit);

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['list_data'] = $results;

        return view('report/report-rentBill-table', $data);
    }
    public function rent_bill_summary(Request $request)
    {

        $paid_wait_confirm = Receipt::with('payment_list') // เพื่อ preload
                            ->join('rent_bills', 'receipts.ref_rent_bill_id', '=', 'rent_bills.id')
                            ->where('receipts.ref_status_id', 2)
                            ->where('receipts.ref_type_id', 1)
                            ->whereHas('room.floor.building', function ($query) {
                                $query->where('ref_branch_id', session('branch_id'));
                            })
                            ->select('receipts.*');
        
        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $paid_wait_confirm = $paid_wait_confirm->where('rent_bills.year', $year)
                            ->where('rent_bills.month', $month);
        }                    
        $paid_wait_confirm = $paid_wait_confirm->get()->sum(function($receipt) {
                                return $receipt->total_amount;
                            });

        ////////////////////////////////////////////////////////////////

        $paid = Receipt::with('payment_list') // เพื่อ preload
                            ->join('rent_bills', 'receipts.ref_rent_bill_id', '=', 'rent_bills.id')
                            ->where('receipts.ref_status_id', 5)
                            ->where('receipts.ref_type_id', 1)
                            ->whereHas('room.floor.building', function ($query) {
                                $query->where('ref_branch_id', session('branch_id'));
                            })
                            ->select('receipts.*');
        
        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $paid = $paid->where('rent_bills.year', $year)
                            ->where('rent_bills.month', $month);
        }                    
        $paid = $paid->get()->sum(function($receipt) {
                                return $receipt->total_amount;
                            });
        // return $overdue = $paid->get()->sum->total_amount;

        ////////////////////////////////////////////////////////////////

        $overdue = RentBill::with('payment_list')
                            ->where('ref_status_id', "!=", 3)
                            ->where('ref_type_id', 1)
                            ->whereHas('room.floor.building', function ($query) {
                                $query->where('ref_branch_id', session('branch_id'));
                            });
                            
        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $overdue = $overdue->where('rent_bills.year', $year)
                            ->where('rent_bills.month', $month);
        }                    
            $overdue = $overdue->get()
                            ->sum(function($rent_bill) {
                                return $rent_bill->total_amount;
                            });

        $data['paid_wait_confirm'] = number_format($paid_wait_confirm).' บาท';
        $data['paid'] = number_format($paid).' บาท';
        $data['overdue'] = number_format($overdue-$paid-$paid_wait_confirm).' บาท';


        /////////////////////////////////////////////////////////////////////////////////////////////////////////


        // การ์ดเงินสด/โอน: กรองตามเดือนของบิล เหมือนการ์ด ชำระแล้ว/รอยืนยัน ข้างบน (ไม่เลือกเดือน → ทุกเดือน)
        $billMonth = function ($query) use ($request) {
            if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
                [$year, $month] = explode('-', $request->month);
                $query->where('year', $year)->where('month', $month);
            }
        };

        $confirm_by_ceo = Receipt::with('payment_list')
                                    ->where('ref_status_id', 5)
                                    ->where('receipts.payment_channel', 1)
                                    ->whereIn('ref_type_id', [1])
                                    ->whereHas('invoice', $billMonth)
                                    ->whereHas('room.floor.building', function ($query) {
                                        $query->where('ref_branch_id', session('branch_id'));
                                })
                                    ->get()
                                    ->sum('total_amount');

        $list_data = Receipt::with('payment_list')
                                ->where('receipts.ref_status_id', 5)
                                ->where('receipts.payment_channel', 2)
                                ->whereIn('ref_type_id', [1])
                                ->whereHas('invoice', $billMonth)
                                ->whereHas('room.floor.building', function ($query) {
                                    $query->where('ref_branch_id', session('branch_id'));
                                })
                                ->get()
                                ->filter(fn($bill) => $bill->total_amount)
                                ->groupBy('ref_bank_id')
                                ->map(fn($group) => $group->sum(fn($item) => $item->total_amount));; // ใช้ Accessor ได้ตรงนี้
        $total_amount = [];
        foreach($list_data as $bank_id => $amount){
            $bank = Bank::find($bank_id);
            $total_amount[] = [ 'bank' => $bank, 'amount' => $amount];
        }
        // return $total_amount;
        // foreach ($total_amount as $key => $item){
        // // foreach($total_amount as $total){
        //     return $item['bank']->bank;
        // }
        $data['confirm_by_ceo'] = $confirm_by_ceo;
        $data['total_amount'] = $total_amount;

        
        $transfer = array_sum(array_column($total_amount, 'amount'));
        $cash = $confirm_by_ceo;
        // $cash_wait_for_confirm = $this->summary(session("branch_id"), $month, $year)['cash_wait_for_confirm'];
        
        $total_all = $transfer
                     + $cash;
                    //  + $cash_wait_for_confirm;

        if($total_all > 0){
            $percent_transfer = $total_all > 0 ? ($transfer / $total_all) * 100 : 0;
            $percent_cash    = $total_all > 0 ? ($cash / $total_all) * 100 : 0;
            // $percent_cash_wait_for_confirm   = 100 - ($percent_transfer + $percent_cash);
        }

        $data['transfer'] = $transfer;
        $data['cash'] = $cash;
        // $data['cash_wait_for_confirm'] = $cash_wait_for_confirm;

        $data['percent_transfer'] = number_format($percent_transfer ?? 0);
        $data['percent_cash'] = number_format($percent_cash ?? 0);

        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        
        $cash_wait_for_confirm = Receipt::with('payment_list')
                                    ->where('ref_status_id', 2)
                                    ->where('receipts.payment_channel', 1)
                                    ->whereIn('ref_type_id', [1])
                                    ->whereHas('invoice', $billMonth)
                                    ->whereHas('room.floor.building', function ($query) {
                                        $query->where('ref_branch_id', session('branch_id'));
                                })
                                    ->get()
                                    ->sum('total_amount');

        $transfer_wait_for_confirm = Receipt::with('payment_list')
                                ->where('receipts.ref_status_id', 2)
                                ->where('receipts.payment_channel', 2)
                                ->whereIn('ref_type_id', [1])
                                ->whereHas('invoice', $billMonth)
                                ->whereHas('room.floor.building', function ($query) {
                                    $query->where('ref_branch_id', session('branch_id'));
                                })
                                ->get()
                                ->filter(fn($bill) => $bill->total_amount)
                                ->groupBy('ref_bank_id')
                                ->map(fn($group) => $group->sum(fn($item) => $item->total_amount));; // ใช้ Accessor ได้ตรงนี้
        $total_amount_wait_for_confirm = [];
        foreach($transfer_wait_for_confirm as $bank_id => $amount){
            $bank = Bank::find($bank_id);
            $total_amount_wait_for_confirm[] = [ 'bank' => $bank, 'amount' => $amount];
        }
        // return $total_amount_wait_for_confirm;
        // foreach ($total_amount_wait_for_confirm as $key => $item){
        // // foreach($total_amount_wait_for_confirm as $total){
        //     return $item['bank']->bank;
        // }
        $data['cash_wait_for_confirm'] = $cash_wait_for_confirm;
        $data['total_amount_wait_for_confirm'] = $total_amount_wait_for_confirm;


        
        $transfer_wait_for_confirm = array_sum(array_column($total_amount_wait_for_confirm, 'amount'));
        // $cash_wait_for_confirm = $cash_wait_for_confirm;
        // $cash_wait_for_confirm_wait_for_confirm = $this->summary(session("branch_id"), $month, $year)['cash_wait_for_confirm_wait_for_confirm'];
        
        $total_all = $transfer_wait_for_confirm
                     + $cash_wait_for_confirm;
                    //  + $cash_wait_for_confirm_wait_for_confirm;

        if($total_all > 0){
            $percent_transfer_wait_for_confirm = $total_all > 0 ? ($transfer_wait_for_confirm / $total_all) * 100 : 0;
            $percent_cash_wait_for_confirm    = $total_all > 0 ? ($cash_wait_for_confirm / $total_all) * 100 : 0;
            // $percent_cash_wait_for_confirm_wait_for_confirm   = 100 - ($percent_transfer_wait_for_confirm + $percent_cash_wait_for_confirm);
        }

        $data['transfer_wait_for_confirm'] = $transfer_wait_for_confirm;
        $data['cash_wait_for_confirm'] = $cash_wait_for_confirm;

        $data['percent_transfer_wait_for_confirm'] = number_format($percent_transfer_wait_for_confirm ?? 0);
        $data['percent_cash_wait_for_confirm'] = number_format($percent_cash_wait_for_confirm ?? 0);

        return view('report/report-header', $data);
    }
    public function move_in(Request $request)
    {
        // return $income_2 = PaymentList::whereHas('receipt.room.floor.building', function ($query) {
        //                             $query->where('ref_branch_id', session("branch_id"));
        //                         })
        //                         ->whereHas('receipt', function ($query) {
        //                             $query->where('ref_type_id', 2);
        //                         })
        //                         ->where('discount', 1)->sum('price');
        $data['page_url'] = 'report/move-in';
        // การ์ดสรุปคำนวณตาม filter ใน move_in_datatable

        return view('report/report-moveIn', $data);
    }
    public function move_in_datatable(Request $request)
    {
        $results = Contract::orderBy('created_at','desc')
                            ->whereHas('room.floor.building', function ($query) {
                                $query->where('ref_branch_id', session("branch_id"));
                            });

        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $results = $results->whereYear('created_at', $year)
                                ->whereMonth('created_at', $month);
        }

        // การ์ดสรุป ตาม filter เดียวกับตาราง (ยอดเดียวกับคอลัมน์ ค่าประกันห้อง / หักค่ามัดจำจอง / รวม)
        $all = (clone $results)->with('renter.room_for_rent')->get();
        $data['summary'] = [
            'count'     => $all->count(),
            'deposit'   => $all->sum(fn($r) => (float) $r->security_deposit),
            'deduction' => $all->sum(fn($r) => (float) (optional(optional($r->renter)->room_for_rent)->deposit ?? 0)),
        ];
        $data['summary']['net'] = $data['summary']['deposit'] - $data['summary']['deduction'];

        $limit = $request->limit ?? 15;

        $results = $results->paginate($limit);

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['list_data'] = $results;

        return view('report/report-moveIn-table', $data);
    }
    public function move_out_datatable(Request $request)
    {
        $results = Receipt::orderBy('id','DESC')
                            ->whereIn('ref_status_id', [2, 5]) // ใบย้ายออกที่ยังรอคอนเฟิร์ม (2) ก็คือย้ายออกแล้ว ต้องอยู่ในรายงานด้วย
                            ->where('ref_type_id', 7)
                            ->where('move_out_type', 1)
                            ->whereHas('room.floor.building', function ($query) {
                                $query->where('ref_branch_id', session("branch_id"));
                            });

        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $results = $results->whereYear('created_at', $year)
                                ->whereMonth('created_at', $month);
        }

        $data['summary'] = $this->move_out_summary($results); // การ์ดสรุป ตาม filter เดียวกับตาราง

        $limit = $request->limit ?? 15;

        $results = $results->paginate($limit);

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['list_data'] = $results;

        return view('report/report-moveOut-table', $data);
    }
    public function move_out(Request $request)
    {
        $data['page_url'] = 'report/move-out';

        // การ์ดสรุปคำนวณตาม filter ใน move_out_datatable

        return view('report/report-moveOut', $data);
    }
    public function badDebt(Request $request)
    {
        // การ์ดสรุปคำนวณตาม filter ใน badDebt_datatable
        $data['page_url'] = 'report/bad-debt';
        return view('report/report-badDebt', $data);
    }
    /** รายงานหนี้สูญ: ใบเสร็จย้ายออกแบบหนี้สูญ ตามเดือนที่ออกใบเสร็จ — ใช้ร่วมกัน ตาราง / Excel / PDF */
    public static function bad_debt_query(Request $request)
    {
        $results = Receipt::orderBy('id','DESC')
                            ->whereIn('ref_status_id', [2, 5]) // ใบย้ายออกที่ยังรอคอนเฟิร์ม (2) ก็คือย้ายออกแล้ว ต้องอยู่ในรายงานด้วย
                            ->where('ref_type_id', 7)
                            ->where('move_out_type', 2)
                            ->whereHas('room.floor.building', function ($query) {
                                $query->where('ref_branch_id', session("branch_id"));
                            });

        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $results = $results->whereYear('created_at', $year)
                                ->whereMonth('created_at', $month);
        }
        return $results;
    }

    public function badDebt_datatable(Request $request)
    {
        $results = self::bad_debt_query($request);

        $data['summary'] = $this->move_out_summary($results); // การ์ดสรุป ตาม filter เดียวกับตาราง

        $limit = $request->limit ?? 15;

        $results = $results->paginate($limit);

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['list_data'] = $results;

        return view('report/report-badDebt-table', $data);
    }

    /** การ์ดสรุปหน้าย้ายออก / หนี้สูญ จาก query ของตาราง: จำนวนห้อง, ยอดคืนผู้เช่า (+), ยอดเก็บเพิ่ม (-) */
    private function move_out_summary($query): array
    {
        $all = (clone $query)->get();
        return [
            'count'   => $all->count(),
            'yod_kun' => $all->filter(fn($r) => $r->total_amount > 0)->sum('total_amount'),
            'keb'     => $all->filter(fn($r) => $r->total_amount < 0)->sum('total_amount'),
        ];
    }
    public function view_overview_excel(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // สร้างหัวตาราง 2 แถว
        $sheet->mergeCells('A1:A2')->setCellValue('A1', 'ห้อง');
        $sheet->mergeCells('B1:H1')->setCellValue('B1', 'บิลค่าเช่าห้อง');
        $sheet->mergeCells('I1:J1')->setCellValue('I1', 'บิลจองห้อง');
        $sheet->mergeCells('K1:L1')->setCellValue('K1', 'บิลเงินประกัน');
        $sheet->mergeCells('M1:N1')->setCellValue('M1', 'บิลย้ายออก');
        $sheet->mergeCells('O1:O2')->setCellValue('O1', 'คืนเงินประกัน');

        $sheet->setCellValue('B2', 'ค่าเช่าห้อง');
        $sheet->setCellValue('C2', 'ค่าน้ำ');
        $sheet->setCellValue('D2', 'ค่าไฟ');
        $sheet->setCellValue('E2', 'ค่าที่จอดรถยนต์');
        $sheet->setCellValue('F2', 'ค่าที่จอดรถมอเตอร์ไซค์');
        $sheet->setCellValue('G2', 'ส่วนกลาง');
        $sheet->setCellValue('H2', 'ค่าไฟเกิน');
        $sheet->setCellValue('I2', 'ค่ามัดจำการจอง');
        $sheet->setCellValue('J2', 'คืนมัดจำการจอง');
        $sheet->setCellValue('K2', 'ค่าประกันห้อง');
        $sheet->setCellValue('L2', 'หักค่ามัดจำจอง');
        $sheet->setCellValue('M2', 'ค่าน้ำ');
        $sheet->setCellValue('N2', 'ค่าไฟ');

        // สไตล์หัวตาราง
        $sheet->getStyle('A1:O2')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
            'font' => ['bold' => true],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getRowDimension(2)->setRowHeight(25);
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // ดึงข้อมูลจากฐานข้อมูล
        // $results = Receipt::orderBy('rooms.id','ASC')
        //     ->join('rent_bills', 'receipts.ref_rent_bill_id', '=', 'rent_bills.id')
        //     ->join('renters', 'receipts.ref_renter_id', '=', 'renters.id')
        //     ->join('rooms', 'receipts.ref_room_id', '=', 'rooms.id')
        //     ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
        //     ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
        //     ->where('buildings.ref_branch_id', session("branch_id"))
        //     ->where('rent_bills.ref_type_id', 1)
        //     ->where('rent_bills.ref_status_id', 5)
        //     ->distinct('rooms.id')
        //     ->select(
        //         'receipts.*',
        //         'rent_bills.water_amount',
        //         'rent_bills.electricity_amount',
        //         'renters.prefix',
        //         DB::raw('CONCAT(renters.name, " ", COALESCE(renters.surname, "")) as renter_name'),
        //         'rooms.name as room_name',
        //         'rooms.id as room_id',
        //         'rooms.rent',
        //         'renters.phone'
        //     );

        // if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
        //     [$year, $month] = explode('-', $request->month);
        //     $results = $results->where('rent_bills.year', $year)
        //                     ->where('rent_bills.month', $month);
        // }

        $results = self::view_overview_query($request)->get(); // บิลของเดือนที่เลือก (เหมือนตาราง)

        // ใส่ข้อมูลเริ่มที่แถว 3
        $rowIndex = 3;
        foreach ($results as $row) {
            // $sheet->fromArray([
            //     $row->room_name,
            //     number_format($row->invoice->payment_rent_room->price),
            //     $row->water_amount,
            //     $row->electricity_amount,
            //     number_format($row->invoice->payment_car_parking_fee->price ?? 0), // ค่าที่จอดรถยนต์
            //     number_format($row->invoice->payment_motorcycle_parking_fee->price ?? 0), // ค่าที่จอดรถมอเตอร์ไซค์
            //     0, // ส่วนกลาง
            //     0, // ค่าไฟเกิน
            //     0, // ค่ามัดจำการจอง
            //     0, // คืนมัดจำ
            //     0, // ค่าประกันห้อง
            //     0, // หักค่ามัดจำจอง
            //     0, // ค่าน้ำย้ายออก
            //     0, // ค่าไฟย้ายออก
            //     0  // คืนเงินประกัน
            // ], null, 'A' . $rowIndex++);

             $sheet->fromArray([
                $row->name,
                number_format($row->rent_bill_rent->payment_rent_room->price ?? 0),
                number_format($row->rent_bill_rent->water_amount ?? 0), // ค่าน้ำ/ไฟ จากบิลค่าเช่าเดือนที่เลือก (rooms ไม่มีคอลัมน์นี้)
                number_format($row->rent_bill_rent->electricity_amount ?? 0),
                number_format($row->rent_bill_rent->payment_car_parking_fee->price ?? 0), // ค่าที่จอดรถยนต์
                number_format($row->rent_bill_rent->payment_motorcycle_parking_fee->price ?? 0), // ค่าที่จอดรถมอเตอร์ไซค์
                0, // ส่วนกลาง
                0, // ค่าไฟเกิน
                number_format($row->rent_bill_booking->total_amount ?? 0), // ค่ามัดจำการจอง
                0, // คืนมัดจำ
                number_format($row->rent_bill_deposit->total_amount ?? 0), // ค่าประกันห้อง
                number_format($row->rent_bill_booking->total_amount ?? 0), // หักค่ามัดจำจอง
                0, // ค่าน้ำย้ายออก
                0, // ค่าไฟย้ายออก
                0  // คืนเงินประกัน
            ], null, 'A' . $rowIndex++);
        }

        // สร้างไฟล์
        $fileName = "รายงานภาพรวม_" . date('m-Y', strtotime($request->month)) . ".xlsx";
        $filePath = public_path("upload/export_excel/{$fileName}");

        $writer = new WriterXlsx($spreadsheet);
        $writer->save($filePath);

        return redirect("upload/export_excel/{$fileName}");
    }
    private const MONTH_TH = [1 => 'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];

    /** ป้ายเดือนของ Excel รายงานย้ายออก / หนี้สูญ เช่น "ตุลาคม/2026" (ไม่เลือกเดือน = "ทั้งหมด") */
    private function move_out_excel_month_label(Request $request): string
    {
        if (!empty($request->month) && preg_match('/^(\d{4})-(\d{2})$/', $request->month, $m)) {
            return (self::MONTH_TH[(int) $m[2]] ?? $m[2]) . '/' . $m[1];
        }
        return 'ทั้งหมด';
    }

    /** หัวไฟล์ Excel รายงานย้ายออก / หนี้สูญ: ชื่อสาขา, หัวข้อ, สรุป 3 บรรทัด (แถว 1-5) */
    private function move_out_excel_head($sheet, string $title, array $summary): void
    {
        $sheet->setCellValue('A1', optional(Branch::find(session('branch_id')))->name);
        $sheet->setCellValue('A2', $title);
        $sheet->mergeCells('A2:D2');
        $sheet->getStyle('A1:A2')->getFont()->setBold(true);
        $r = 3;
        foreach ($summary as $label => $value) {
            $sheet->setCellValue("A{$r}", $label);
            $sheet->mergeCells("A{$r}:B{$r}");
            $sheet->setCellValue("C{$r}", $value);
            $r++;
        }
    }

    /** เขียน 1 แถว: [คอลัมน์ => ค่า] — ค่าที่เป็น string ล้วนตัวเลข (เบอร์โทร, เลขบัตร, เลขใบเสร็จ) เก็บเป็นข้อความ ไม่ให้ 0 นำหน้าหาย */
    private function excel_put_row($sheet, int $row, array $cells): void
    {
        foreach ($cells as $col => $value) {
            if (is_string($value)) {
                $sheet->setCellValueExplicit($col . $row, $value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            } else {
                $sheet->setCellValue($col . $row, $value);
            }
        }
    }

    /** จัดกลาง + ปรับความกว้างอัตโนมัติ ตั้งแต่แถวหัวตารางลงไป แล้วบันทึกไฟล์ */
    private function move_out_excel_save($spreadsheet, $sheet, int $header_row, string $file_name)
    {
        $last_col = $sheet->getHighestColumn();
        $last_row = max($sheet->getHighestRow(), $header_row);
        $sheet->getStyle("A{$header_row}:{$last_col}{$last_row}")->getAlignment()
              ->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $last_index = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($last_col);
        for ($i = 3; $i <= $last_index; $i++) { // A-B ถูกรวมเซลล์กับข้อความสรุปยาว ๆ ไม่ต้อง autosize
            $sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }
        $sheet->getColumnDimension('A')->setWidth(22);
        $sheet->getColumnDimension('B')->setWidth(22);

        $file_name = preg_replace('/[\\\\\/:*?"<>|]/', '-', $file_name); // กันอักขระต้องห้ามในชื่อไฟล์
        $writer = new WriterXlsx($spreadsheet);
        $writer->save("upload/export_excel/{$file_name}");
        return redirect("upload/export_excel/{$file_name}");
    }

    /** Excel รายงานย้ายออก — รูปแบบเดียวกับไฟล์ตัวอย่าง "รายงานย้ายออก.xlsx": 1 แถวสรุปต่อห้อง ตามด้วยแถวใบเสร็จของห้องนั้น */
    public function move_out_export_excel(Request $request)
    {
        $results = Receipt::orderBy('id','DESC')
                            ->whereIn('ref_status_id', [2, 5]) // ใบย้ายออกที่ยังรอคอนเฟิร์ม (2) ก็คือย้ายออกแล้ว ต้องอยู่ในรายงานด้วย
                            ->where('ref_type_id', 7)
                            ->where('move_out_type', 1)
                            ->whereHas('room.floor.building', function ($query) {
                                $query->where('ref_branch_id', session("branch_id"));
                            });

        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $results = $results->whereYear('created_at', $year)
                                ->whereMonth('created_at', $month);
        }

        $summary = $this->move_out_summary($results); // ยอดเดียวกับการ์ดสรุปบนหน้าเว็บ
        $results = $results->with(['room', 'renter', 'invoice', 'payment_list'])->get();
        $month_label = $this->move_out_excel_month_label($request);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $this->move_out_excel_head($sheet, 'ภาพรวมย้ายออกเดือน ' . $month_label, [
            'รวมจำนวนห้องย้ายออกทั้งหมด'            => $summary['count'],
            'รวมจำนวนเงินที่ต้องเก็บเพิ่มจากผู้เช่า' => abs($summary['keb']),
            'รวมจำนวนเงินที่ต้องคืนให้ผู้เช่า'       => $summary['yod_kun'],
        ]);

        // หัวตาราง 2 แถว (แถว 10-11)
        $this->excel_put_row($sheet, 10, [
            'A' => 'ห้อง', 'B' => 'วันที่ย้ายเข้า', 'C' => 'ข้อมูลผู้เช่า', 'J' => 'เลขที่ใบเสร็จ', 'K' => 'ประเภทใบเสร็จ', 'L' => 'รูปแบบการชำระ',
            'M' => 'ใบเสร็จค่าเช่าห้อง', 'O' => 'ยอดรวมใบเสร็จ', 'P' => 'วันที่ชำระ', 'Q' => 'รับชำระโดย', 'R' => 'ช่องทางการชำระ',
            'S' => 'ยอดชำระเกิน', 'U' => 'รวมยอดชำระ', 'V' => 'รวมยอดหักเงินประกัน', 'W' => 'เงินประกันรวม', 'X' => 'คืนเงินประกัน', 'Z' => 'เก็บผู้เช่าเพิ่ม',
        ]);
        $this->excel_put_row($sheet, 11, [
            'C' => 'ชื่อ-นามสกุล', 'D' => 'เบอร์โทร', 'E' => 'เลขบัตรประชาชน', 'F' => 'ที่อยู่', 'G' => 'ระยะเวลาสัญญา', 'H' => 'วันที่ทำสัญญา', 'I' => 'วันที่สิ้นสุดสัญญา',
            'M' => 'รอบบิล', 'N' => 'ยอดชำระ', 'S' => 'ใบเสร็จค่าเช่าห้อง', 'T' => 'ใบเสร็จย้ายออก',
            'X' => 'ยอดรวม', 'Y' => 'ช่องทาง', 'Z' => 'ยอดรวม', 'AA' => 'ช่องทาง',
        ]);
        foreach (['A10:A11', 'B10:B11', 'C10:I10', 'J10:J11', 'K10:K11', 'L10:L11', 'M10:N10', 'O10:O11', 'P10:P11', 'Q10:Q11', 'R10:R11',
                  'S10:T10', 'U10:U11', 'V10:V11', 'W10:W11', 'X10:Y10', 'Z10:AA10'] as $range) {
            $sheet->mergeCells($range);
        }

        $channel = [1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'];
        $fmt = fn($d) => $d ? date('d/m/Y', strtotime($d)) : '';
        $r = 12;
        foreach ($results as $row) {
            $contract = $row->ref_contract_id ? Contract::find($row->ref_contract_id) : null;
            $renter   = $row->renter;
            $stay     = optional($row->invoice)->ref_room_for_rent_id ? RoomForRents::find($row->invoice->ref_room_for_rent_id) : null;

            // ใบเสร็จที่ชำระตอนย้ายออก: ใบเสร็จค่าเช่าห้อง (ชำระตอนย้ายออก) + ใบเสร็จย้ายออก — ไม่นับใบที่ยกเลิก
            $receipts = !$row->ref_contract_id ? collect() : Receipt::with(['invoice', 'user', 'payment_list'])
                            ->where('ref_contract_id', $row->ref_contract_id)
                            ->where('ref_status_id', '!=', 6)
                            ->where(function ($q) {
                                $q->where(function ($q) { $q->where('ref_type_id', 1)->where('paid_on_checkout', 1); })
                                  ->orWhere('ref_type_id', 4);
                            })
                            ->orderBy('id')->get();

            $paid    = $receipts->where('payment_channel', '!=', 3)->sum(fn($x) => (float) $x->total_amount);
            $deduct  = $receipts->where('payment_channel', 3)->sum(fn($x) => (float) $x->total_amount);
            $deposit = (float) (optional($row->deposit_move_out)->total_amount ?? 0);
            $total   = (float) $row->total_amount; // บวก = คืนเงินประกันให้ผู้เช่า / ลบ = เก็บผู้เช่าเพิ่ม
            $refund  = $total > 0 ? $total : 0;
            $collect = $total < 0 ? abs($total) : 0;
            $ch      = $channel[$row->payment_channel] ?? '-';

            $period = optional($contract)->period;
            $start  = optional($contract)->contract_date;
            $end    = ($start && (int) $period > 0) ? Carbon::parse($start)->addMonths((int) $period)->format('d/m/Y') : '';

            $this->excel_put_row($sheet, $r++, [
                'A' => (string) (optional($row->room)->name ?? '-'),
                'B' => $fmt(optional($stay)->date_stay),
                'C' => $renter ? $renter->fullName() : '',
                'D' => (string) (optional($renter)->phone ?? ''),
                'E' => (string) (optional($renter)->id_card_number ?? ''),
                'F' => $renter ? (string) $renter->fullThaiAddress() : '',
                'G' => (int) $period > 0 ? $period . ' เดือน' : '-',
                'H' => $fmt($start),
                'I' => $end,
                'S' => 0, 'T' => 0,
                'U' => $paid, 'V' => $deduct, 'W' => $deposit,
                'X' => $refund,  'Y'  => $refund > 0 ? $ch : '-',
                'Z' => $collect, 'AA' => $collect > 0 ? $ch : '-',
            ]);

            foreach ($receipts as $rc) {
                $is_rent = $rc->ref_type_id == 1;
                $amount  = (float) $rc->total_amount;
                $this->excel_put_row($sheet, $r++, [
                    'J' => (string) $rc->receipt_number,
                    'K' => $is_rent ? 'ใบเสร็จค่าเช่าห้อง' : 'ใบเสร็จย้ายออก',
                    'L' => $rc->payment_channel == 3 ? 'หักจากเงินประกัน' : ($rc->payment_format == 2 ? 'แบ่งจ่าย' : 'จ่ายเต็ม'),
                    'M' => ($is_rent && $rc->invoice) ? ((int) $rc->invoice->month . '/' . $rc->invoice->year) : '-',
                    'N' => $amount,
                    'O' => $amount,
                    'P' => $fmt($rc->payment_date),
                    'Q' => (string) (optional($rc->user)->name ?? ''),
                    'R' => $channel[$rc->payment_channel] ?? '-',
                ]);
            }
        }

        return $this->move_out_excel_save($spreadsheet, $sheet, 10, 'ภาพรวมย้ายออก(' . str_replace('/', '-', $month_label) . ').xlsx');
    }

    /** Excel รายงานหนี้สูญ — รูปแบบเดียวกับไฟล์ตัวอย่าง "รายงานหนี้สูญ.xlsx": แต่ละห้องมีแถวบิลค่าเช่าที่ค้าง + แถว "รวม" */
    public function badDebt_export_excel(Request $request)
    {
        // ใช้ข้อมูลชุดเดียวกับตาราง (ใบย้ายออกของผู้เช่าหนี ตามเดือนที่ออกใบ)
        $results = self::bad_debt_query($request)->with(['room', 'user', 'payment_list'])->get();
        $rent_titles = [\App\Services\RoomRentLines::FURNITURE, \App\Services\RoomRentLines::AIR];

        $rooms = [];
        $other_titles = []; // รายการอื่นในบิลค่าเช่า (เช่น ค่าที่จอดรถยนต์) → 1 คอลัมน์ต่อชื่อรายการ
        $has_extra_other = false;
        foreach ($results as $row) {
            $bad   = $row->receipt_bad_debt; // ใบเสร็จหนี้สูญ: 1 บรรทัดต่อบิลค่าเช่าที่ค้าง + รายการที่พิมพ์เพิ่มเอง
            $lines = $bad ? $bad->payment_list : collect();
            $bills = !$row->ref_contract_id ? collect() : RentBill::with('payment_list')
                        ->where('ref_contract_id', $row->ref_contract_id)
                        ->where('ref_type_id', 1)->where('ref_status_id', '!=', 6)->get();

            $bill_rows = [];
            $extra = ['water' => 0, 'ele' => 0, 'other' => 0];
            $debt = 0;
            foreach ($lines as $pl) {
                $title = trim((string) $pl->title);
                $price = $pl->discount == 1 ? -(float) $pl->price : (float) $pl->price;
                $debt += $price;

                if (preg_match('/เดือน\s*(\d{1,2})\s*\/\s*(\d{4})/u', $title, $m)) {
                    $bill = $bills->first(fn($b) => (int) $b->month === (int) $m[1] && (int) $b->year === (int) $m[2]);
                    $br = ['sort' => $m[2] * 100 + $m[1], 'round' => (int) $m[1] . '/' . $m[2], 'rent' => 0, 'water' => 0, 'ele' => 0, 'paid' => 0, 'other' => []];
                    if ($bill) {
                        $bill_total = 0;
                        foreach ($bill->payment_list as $bp) {
                            $bt = trim((string) $bp->title);
                            if ($bp->fine == 1) {
                                continue; // ค่าปรับไม่ถูกนับเป็นหนี้สูญ (ยอดหนี้สูญของบิล = ยอดบิลไม่รวมค่าปรับ - ที่ชำระแล้ว)
                            }
                            $bv = $bp->discount == 1 ? -(float) $bp->price : (float) $bp->price;
                            $bill_total += $bv;
                            if ($bp->discount != 1 && (str_starts_with($bt, 'ค่าเช่าห้อง (Room rate)') || in_array($bt, $rent_titles, true))) {
                                $br['rent'] += $bv;
                            } elseif ($bp->discount != 1 && str_starts_with($bt, 'ค่าน้ำ (Water rate)')) {
                                $br['water'] += $bv;
                            } elseif ($bp->discount != 1 && str_starts_with($bt, 'ค่าไฟฟ้า (Electrical rate)')) {
                                $br['ele'] += $bv;
                            } else {
                                $key = preg_replace('/\s+/u', ' ', $bt);
                                $br['other'][$key] = ($br['other'][$key] ?? 0) + $bv;
                            }
                        }
                        $br['paid'] = $bill_total - $price; // ยอดบิล - ยอดที่บันทึกเป็นหนี้สูญ = ส่วนที่ชำระแล้ว
                    } else {
                        $br['rent'] = $price; // หาบิลต้นทางไม่เจอ → แสดงยอดหนี้ไว้ที่ค่าเช่าห้อง
                    }
                    foreach (array_keys($br['other']) as $k) { $other_titles[$k] = ($other_titles[$k] ?? 0) + 1; }
                    $bill_rows[] = $br;
                } elseif (str_contains($title, 'ค่าน้ำ')) {
                    $extra['water'] += $price;
                } elseif (str_contains($title, 'ค่าไฟ')) {
                    $extra['ele'] += $price;
                } else {
                    $extra['other'] += $price;
                    $has_extra_other = true;
                }
            }
            usort($bill_rows, fn($a, $b) => $a['sort'] <=> $b['sort']);

            $deposit = (float) (optional($row->deposit_move_out)->total_amount ?? 0);
            $rooms[] = [
                'name'    => (string) (optional($row->room)->name ?? '-'),
                'bills'   => $bill_rows,
                'date'    => $row->payment_date ? date('d/m/Y', strtotime($row->payment_date)) : date('d/m/Y', strtotime($row->created_at)),
                'extra'   => $extra,
                'by'      => (string) (optional($row->user)->name ?? ''),
                'deposit' => $deposit,
                'total'   => $debt - $deposit, // บวก = หนี้ที่เหลือหลังหักเงินประกัน / ลบ = เงินประกันเหลือ
            ];
        }
        uksort($other_titles, fn($a, $b) => [$other_titles[$b], $a] <=> [$other_titles[$a], $b]);
        $other_titles = array_keys($other_titles);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $this->move_out_excel_head($sheet, 'ภาพรวมบิลหนี้สูญเดือน ' . $this->move_out_excel_month_label($request), [
            'รวมจำนวนห้องหนี้สูญทั้งหมด'             => count($rooms),
            'รวมจำนวนเงินที่ต้องเก็บเพิ่มจากผู้เช่า' => array_sum(array_map(fn($x) => max($x['total'], 0), $rooms)),
            'รวมจำนวนเงินที่ต้องคืนให้ผู้เช่า'       => array_sum(array_map(fn($x) => max(-$x['total'], 0), $rooms)),
        ]);

        // ตำแหน่งคอลัมน์: A ห้อง | บิลค่าเช่า (B..) | ใบเสร็จย้ายออก | รายการเงินประกัน | รวม
        $col = fn(int $i) => \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
        $bill_heads  = array_merge(['รอบบิล', 'ค่าเช่าห้อง', 'ค่าน้ำ', 'ค่าไฟ', 'ชำระแล้ว'], $other_titles);
        $extra_heads = array_merge(['วันที่', 'ค่าน้ำ', 'ค่าไฟ'], $has_extra_other ? ['อื่น ๆ'] : []);
        $bill_start  = 2;
        $extra_start = $bill_start + count($bill_heads);
        $dep_start   = $extra_start + count($extra_heads);
        $total_col   = $dep_start + 2;

        // หัวตาราง 2 แถว (แถว 7-8)
        $sheet->setCellValue('A7', 'ห้อง');
        $sheet->setCellValue($col($bill_start) . '7', 'บิลค่าเช่า');
        $sheet->setCellValue($col($extra_start) . '7', 'ใบเสร็จย้ายออก');
        $sheet->setCellValue($col($dep_start) . '7', 'รายการเงินประกัน');
        $sheet->setCellValue($col($total_col) . '7', 'รวม');
        foreach ($bill_heads as $i => $h)  { $sheet->setCellValue($col($bill_start + $i) . '8', $h); }
        foreach ($extra_heads as $i => $h) { $sheet->setCellValue($col($extra_start + $i) . '8', $h); }
        $sheet->setCellValue($col($dep_start) . '8', 'แจ้งโดย');
        $sheet->setCellValue($col($dep_start + 1) . '8', 'คืนเงินประกันห้อง');
        $sheet->mergeCells('A7:A8');
        $sheet->mergeCells($col($bill_start) . '7:' . $col($extra_start - 1) . '7');
        $sheet->mergeCells($col($extra_start) . '7:' . $col($dep_start - 1) . '7');
        $sheet->mergeCells($col($dep_start) . '7:' . $col($dep_start + 1) . '7');
        $sheet->mergeCells($col($total_col) . '7:' . $col($total_col) . '8');

        $r = 9;
        foreach ($rooms as $room) {
            $first = $r;
            $sum = ['rent' => 0, 'water' => 0, 'ele' => 0, 'paid' => 0, 'other' => array_fill_keys($other_titles, 0)];
            foreach ($room['bills'] as $br) {
                $cells = [$br['round'], $br['rent'], $br['water'], $br['ele'], $br['paid']];
                foreach ($other_titles as $t) { $cells[] = $br['other'][$t] ?? 0; $sum['other'][$t] += $br['other'][$t] ?? 0; }
                foreach (['rent', 'water', 'ele', 'paid'] as $k) { $sum[$k] += $br[$k]; }
                foreach ($cells as $i => $v) { $this->excel_put_row($sheet, $r, [$col($bill_start + $i) => $v]); }
                $r++;
            }
            // แถว "รวม" ของห้อง
            $cells = array_merge(['รวม', $sum['rent'], $sum['water'], $sum['ele'], $sum['paid']], array_values($sum['other']));
            foreach ($cells as $i => $v) { $this->excel_put_row($sheet, $r, [$col($bill_start + $i) => $v]); }
            $last = $r++;

            // ค่าที่แสดงครั้งเดียวต่อห้อง (แถวแรกของห้อง)
            $once = [
                'A' => $room['name'],
                $col($extra_start)     => $room['date'],
                $col($extra_start + 1) => $room['extra']['water'],
                $col($extra_start + 2) => $room['extra']['ele'],
                $col($dep_start)       => $room['by'],
                $col($dep_start + 1)   => -$room['deposit'],
                $col($total_col)       => $room['total'],
            ];
            if ($has_extra_other) { $once[$col($extra_start + 3)] = $room['extra']['other']; }
            $this->excel_put_row($sheet, $first, $once);
            if ($last > $first) {
                foreach (['A', $col($dep_start), $col($dep_start + 1), $col($total_col)] as $c) {
                    $sheet->mergeCells("{$c}{$first}:{$c}{$last}");
                }
            }
        }

        return $this->move_out_excel_save($spreadsheet, $sheet, 7, 'รายงานหนี้สูญ.xlsx');
    }
    public function monthly_booking(Request $request)
    {
        // $receipt = Receipt:;
        $data['page_url'] = 'report/monthly-booking';
        return view('report/report-monthlyBooking', $data);
    }
    public function monthly_booking_datatable(Request $request)
    {
        // $receipt = Receipt:;
        $results = Booking::orderBy(
                                    DB::table('room_for_rents')
                                        ->select('renters.booking_date')
                                        ->join('renters', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                                        ->whereColumn('room_for_rents.id', 'bookings.ref_room_for_rent_id'),
                                    'asc'
                                            )
                                    ->whereHas('room_for_rent.room.floor.building', function ($query) { // เฉพาะสาขาที่เลือก
                                        $query->where('ref_branch_id', session("branch_id"));
                                    });

                        // ตรวจสอบว่า $request->month มีค่าและอยู่ในรูปแบบที่ถูกต้อง
        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $results = $results->whereHas('room_for_rent.renter', function ($query) use ($year, $month) {
                                    $query->whereYear('booking_date', $year)
                                        ->whereMonth('booking_date', $month);
                                });
        }
        $reserveQuery = clone $results;
        $cancelQuery  = clone $results;

        $data['reserve'] = $reserveQuery->count();
        $data['cancel']  = $cancelQuery->where('status_cancel', 1)->count();
                        // จัดการเรื่อง limit
        $limit = $request->limit ?? 15;

        $results = $results->paginate($limit);

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['list_data'] = $results;
        
        return view('report/report-monthlyBooking-table', $data);
    }
    
    public function rent_bill_excel(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $results = Receipt::orderBy('rooms.name','ASC')
                                ->leftJoin('rent_bills', 'receipts.ref_rent_bill_id', '=', 'rent_bills.id')
                                ->leftJoin('renters', 'receipts.ref_renter_id', '=', 'renters.id')
                                ->leftJoin('rooms', 'receipts.ref_room_id', '=', 'rooms.id')
                                ->whereHas('room.floor.building', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                ->where('rent_bills.ref_type_id', 1)
                                // ->where('rent_bills.ref_status_id', 5)
                                ->distinct('receipts.id')
                                ->select('receipts.*','rent_bills.water_amount','rent_bills.electricity_amount', 'renters.prefix' 
                                , DB::raw('CONCAT(renters.name, " ", COALESCE(renters.surname, "")) as renter_name')
                                , 'rooms.name as room_name', 'rooms.id as room_id', 'rooms.rent', 'renters.phone'
                                , 'receipts.receipt_number as receipt_number', 'receipts.payment_date as payment_date');
        
        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            // กรองตามเดือนของบิล (เหมือน rent_bill_datatable / PDF)
            $results = $results->where('rent_bills.year', $year)
                            ->where('rent_bills.month', $month);
        }

        $results = $results->get();

        $data =
        [
            [
                "ห้อง",
                "ชื่อผู้เช่า",
                "เลขที่ใบเสร็จ",
                "วันที่รับชำระ",
                "ช่องทาง",
                "รับชำระโดย",
                "ค่าห้องเช่า",
                "ค่าน้ำ",
                "ค่าไฟ",
                "ค่าที่จอด รถยนต์",
                "ค่าที่จอด รถมอเตอร์ไซค์",
                "อื่น ๆ",
                "รวม",
                "สถานะ"
            ]
        ];
        foreach($results as $key => $row){
            $data[] = [
                        $row->room_name,
                        $row->renter_name,
                        $row->receipt_number,
                        date("d/m/Y" , strtotime($row->payment_date)),
                        $row->payment_method == 1? "เงินสด" : "โอนเงิน",
                        $row->user->name,
                        number_format(@$row->payment_rent_room->price ?? 0),
                        number_format(@$row->payment_water->price ?? 0),
                        number_format(@$row->payment_electricity->price ?? 0),
                        number_format(@$row->payment_car_parking_fee->price ?? 0) ,
                        number_format(@$row->payment_motorcycle_parking_fee->price ?? 0),
                        number_format(@$row->payment_other_total_amount ?? 0),
                        $row->total_amount,
                        "ชำระแล้ว"
            ];
        }
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($data);
        $sheet->getStyle(
            'A1:' . 
            $sheet->getHighestColumn() . 
            $sheet->getHighestRow()
        )->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        $writer = new WriterXlsx($spreadsheet);
        $writer->save("upload/export_excel/รายงานบิลค่าเช่า".date('m-Y', strtotime($request->month)).".xlsx");
        return redirect("upload/export_excel/รายงานบิลค่าเช่า".date('m-Y', strtotime($request->month)).".xlsx");
    }
    public function move_in_excel(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $results = Contract::orderBy('id','ASC')
                            ->whereHas('room.floor.building', function ($query) { // เฉพาะสาขาที่เลือก (เหมือน move_in_datatable)
                                $query->where('ref_branch_id', session("branch_id"));
                            });

        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $results = $results->whereYear('created_at', $year)
                                ->whereMonth('created_at', $month);
        }

        $results = $results->get();

        $data =
        [
            [
                "ห้อง",
                "วันที่",
                "ชื่อผู้เช่า",
                "โดย",
                "ช่องทาง",
                "ค่าประกันห้อง",
                "หักค่ามัดจำจอง",
                "รวม",
            ]
        ];
        foreach($results as $key => $row){
            $data[] = [
                        $row->room->name,
                        date('d/m/Y', strtotime($row->created_at)),
                        $row->renter->prefix.' '.$row->renter->name.' '.$row->renter->surname,
                        $row->renter->room_for_rent->user->name,
                        $row->renter->room_for_rent->payment_method == 1 ? 'เงินสด': 'โอนเงิน',
                        $row->security_deposit,
                        $row->renter->room_for_rent->deposit,
                        $row->security_deposit-@$row->renter->room_for_rent->deposit
            ];
        }
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($data);
        $sheet->getStyle(
            'A1:' . 
            $sheet->getHighestColumn() . 
            $sheet->getHighestRow()
        )->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->getColumnDimension('A')->setWidth(10);  // ห้อง
        $sheet->getColumnDimension('B')->setWidth(15);  // วันที่
        $sheet->getColumnDimension('C')->setWidth(30);  // ชื่อผู้เช่า
        $sheet->getColumnDimension('D')->setWidth(25);  // โดย
        $sheet->getColumnDimension('E')->setWidth(20);  // ช่องทาง
        $sheet->getColumnDimension('F')->setWidth(20);  // ค่าประกันห้อง
        $sheet->getColumnDimension('G')->setWidth(20);  // หักค่ามัดจำจอง
        $sheet->getColumnDimension('H')->setWidth(15);  // รวม
        
        $writer = new WriterXlsx($spreadsheet);
        $writer->save("upload/export_excel/รายงานย้ายเข้า".date('m-Y', strtotime($request->month)).".xlsx");
        return redirect("upload/export_excel/รายงานย้ายเข้า".date('m-Y', strtotime($request->month)).".xlsx");
    }
    public function monthly_booking_excel(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $results = Receipt::orderBy('rooms.name', 'ASC')
                            ->join('renters', 'receipts.ref_renter_id', '=', 'renters.id')
                            ->join('rooms', 'receipts.ref_room_id', '=', 'rooms.id')
                            ->join('room_for_rents', function($join) {
                                $join->on('receipts.ref_room_id', '=', 'room_for_rents.ref_room_id')
                                    ->whereColumn('receipts.ref_renter_id', '=', 'room_for_rents.ref_renter_id');
                            })
                            ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                            ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                            ->where('buildings.ref_branch_id', session("branch_id"))
                            ->where('receipts.ref_type_id', 3)
                            ->select(
                                'receipts.*',
                                'renters.prefix',
                                DB::raw('CONCAT(renters.name, " ", COALESCE(renters.surname, "")) as renter_name'),
                                'renters.booking_date',
                                'room_for_rents.payment_method as payment_method',
                                'room_for_rents.date_stay as date_stay',
                                'rooms.name as room_name',
                                'rooms.rent'
                            )
                            ->distinct('receipts.id');

                        // ตรวจสอบว่า $request->month มีค่าและอยู่ในรูปแบบที่ถูกต้อง
        if (!empty($request->month) && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = explode('-', $request->month);
            $results = $results->whereYear('renters.booking_date', $year)
                            ->whereMonth('renters.booking_date', $month);
        }

        $results = $results->get();
        
        $data = 
        [
            [
                "ห้อง",
                "ชื่อผู้จอง",
                "หมายเลขการจอง",
                "วันที่จอง",
                "วันที่เข้าพัก",
                "ช่องทาง",
                "รับจองโดย",
                "ค่ามัดจำ",
                "รวม",
                "สถานะ"
            ]
        ];
        foreach($results as $key => $row){
            $data[] = [
                        $row->room_name,
                        $row->renter_name,
                        $row->receipt_number,
                        date("d/m/Y" , strtotime($row->booking_date)),
                        date("d/m/Y" , strtotime($row->date_stay)),
                        $row->payment_method == 1? "เงินสด" : "โอนเงิน",
                        $row->user->name,
                        $row->amount,
                        $row->amount,
                        $row->จองแล้ว
            ];
        }
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($data);
        $sheet->getStyle(
            'A1:' . 
            $sheet->getHighestColumn() . 
            $sheet->getHighestRow()
        )->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        $writer = new WriterXlsx($spreadsheet);
        $writer->save("upload/export_excel/รายงานจองรายเดือน".date('m-Y', strtotime($request->month)).".xlsx");
        return redirect("upload/export_excel/รายงานจองรายเดือน".date('m-Y', strtotime($request->month)).".xlsx");
    }
}
