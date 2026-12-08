<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\BillController;
use App\Models\Meter;
use App\Models\IncomeExpenses;
use App\Models\User;
use App\Models\RoomHasService;
use App\Models\RoomHasDiscount;
use App\Models\Service;
use App\Models\Discount;
use App\Models\Contract;
use App\Models\Receipt;
use App\Models\PaymentList;
use App\Models\Bank;
use App\Models\AdditionalCosts;
use App\Models\RentBill;
use App\Models\Branch;
use App\Models\ClearBalance;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;
use App\Models\RoomForRents;
use App\Models\StatusRentBill;
use App\Models\Renter;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as WriterXlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class BillController extends Controller
{
    public function index(Request $request)
    {
        // $rent = RentBill::get();
        // foreach($rent as $re){
        //     $ru = RentBill::find($re->id);
        //     $ru->total = $ru->total_amount;
        //     $ru->save();
        // }
        // return Receipt::with('payment_list')->where('ref_status_id', 5)
        //                                 ->whereHas('room.floor.building', function ($query) {
        //                                     $query->where('ref_branch_id', session("branch_id"));
        //                                 })
        //                                 ->get();
        // หมายเหตุ: การสร้างบิลค่าเช่ารายเดือนย้ายไปเป็น scheduled command แล้ว
        // ดู: app/Console/Commands/GenerateMonthlyRentBills.php (รันรายชั่วโมงผ่าน scheduler)
        // และ trigger ทันทีตอนแก้ไข billing_date ใน SettingController::update_branch
        $data['renter'] = Renter::whereHas('room_for_rent', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                ->whereHas('room_for_rent.rent_bills', function ($query) {
                                                    $query->where('ref_type_id', 1)
                                                            ->where('ref_status_id', 7);
                                                })
                                ->whereHas('room_for_rent.room', function ($query) {
                                    $query->where('status', 2);
                                })->get();

        // ค่าปรับ: คำนวณจาก scheduler (bills:update-fines รายชั่วโมง) ไม่คิดตอนเปิดหน้าแล้ว เพราะวนบิลทุกสาขาทำให้หน้าช้า

        $data['page_url'] = 'bill';
        // "ค้างชำระ" (id 7) อยู่บนสุด ที่เหลือเรียงตาม id เดิม
        $data['status_rent_bill'] = StatusRentBill::orderByRaw('id = 7 DESC')->orderBy('id')->get();
        $data['buildings'] = Building::where('ref_branch_id', session("branch_id"))->get();
        $data['floors'] = Floor::whereHas('building', function ($query) {
                                        $query->where('ref_branch_id', session("branch_id"));
                                    })->get();

        return view('bill/index', $data);
    }
    public function get_rooms_missing_invoices($month, $year)
    {
        $data['contract_by_month'] = $this->buildRoomsMissingInvoices($month, $year);
        return view('bill/rooms-missing-invoices', $data);
    }

    public function get_count_rooms_missing_invoices($month, $year)
    {
        $result = $this->buildRoomsMissingInvoices($month, $year);

        $count = 0;
        foreach ($result as $floor) {
            $count += count($floor['contract'] ?? []);
        }

        return response()->json(['count' => $count]);
    }

    // ดึงผู้เช่าที่มีบิลค่าเช่าค้างชำระ สำหรับ select ใน modal ชำระค่าเช่าหลายห้อง
    public function get_renters_for_payment()
    {
        $renters = Renter::whereHas('room_for_rent', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                ->whereHas('room_for_rent.rent_bills', function ($query) {
                                    $query->where('ref_type_id', 1)
                                            ->where('ref_status_id', 7);
                                })
                                ->whereHas('room_for_rent.room', function ($query) {
                                    $query->where('status', 2);
                                })->get();

        return response()->json(
            $renters->map(function ($r) {
                return [
                    'value' => $r->id,
                    'text'  => trim($r->prefix.' '.$r->name.' '.$r->surname),
                ];
            })->values()
        );
    }

    // คืนรายการห้องที่มีสัญญาในเดือนนั้นแต่ยังไม่มีบิลค่าเช่า จัดกลุ่มตามชั้น
    private function buildRoomsMissingInvoices($month, $year)
    {
        $targetDate = Carbon::create($year, $month, 1)->endOfMonth();

        // ดึงสัญญาที่วันเริ่มเข้าพัก นั่นคือ contract_date ไม่เกินเดือนที่กำหนด
        // เช่น ปัจจุบัน $month / $year = 05/2026 ต้องดึง สัญญา ที่ contract_date = 05/2026/?, 04/2026/?, 05/2026/?...
        $contracts = Contract::whereDate(
                                            'contract_date',
                                            '<=',
                                            $targetDate
                                        )
                                ->whereHas('room_by_occupancy_id', function ($query) {
                                    // เฉพาะสัญญาที่ตรงกับ occupancy ปัจจุบันของห้อง
                                    // กันสัญญาเก่า (ผู้เช่าที่ย้ายออกแล้ว) ของห้องเดียวกันโผล่ซ้ำ
                                    $query->where('status', 2)
                                          ->whereColumn('rooms.occupancy_id', 'contracts.occupancy_id')
                                          // เฉพาะห้องของสาขาที่เลือกอยู่
                                          ->whereHas('floor.building', function ($q) {
                                              $q->where('ref_branch_id', session("branch_id"));
                                          });
                                })
                                ->get()
                                ->sortBy([
                                            fn ($a, $b) =>
                                                ($a->room_by_occupancy_id->floor->name ?? '')
                                                <=>
                                                ($b->room_by_occupancy_id->floor->name ?? ''),

                                            fn ($a, $b) =>
                                                ($a->room_by_occupancy_id->name ?? '')
                                                <=>
                                                ($b->room_by_occupancy_id->name ?? ''),
                                        ]);
        $result = [];
        // for เพื่อ ค้นหา bill ค่าเช่า เดือนตาม $month, $year ของห้องนั้น ๆ ตามสัญญา (ปกติ 1 สัญญา จะมีแค่ 1 ห้อง อยู่แล้ว)
        foreach ($contracts as $contract) {

            $invoice_room_have_month = RentBill::where('month', $month)->where('year', $year)->where('ref_room_id', $contract->ref_room_id)->where('ref_type_id', 1)->first();
                // ถ้า $invoice_room_have_month ไม่มี = เดือนนี้ไม่มีบิลค่าเช่า ทั้ง ๆ ที่มีในสัญญา;
                // ดังนั้น จึง เอามาเก็บไว่ใน $result;
            if(empty($invoice_room_have_month)){
                $result[$contract->room_by_occupancy_id->floor->id]['name'] = $contract->room_by_occupancy_id->floor->name;
                $result[$contract->room_by_occupancy_id->floor->id]['contract'][] = $contract;
            }

        }

        return $result;
    }
    
    // คำนวณค่าปรับเกินชำระของบิลค้างทุกสาขา — logic ย้ายไป App\Services\RentBillFineUpdater
    // ไม่เรียกตอนเปิดหน้าบิล/โหลดตารางแล้ว (ช้ามาก) ให้ scheduler bills:update-fines รันรายชั่วโมงแทน
    public function get_update_to_current_fine(){
        return \App\Services\RentBillFineUpdater::run();
    }
    public function get_room_for_payment(Request $request) // ดึง ห้อง   // ข้อมูลชำระเงินห้อง ที่ติ๊ก
    {
        // return $request;
        // $data['list_data'] = RentBill::with('payment_list')
        //                                 ->where('ref_status_id', '!=', 5)
        //                                 ->whereHas('room.floor.building', function ($query) {
        //                                     $query->where('ref_branch_id', session("branch_id"));
        //                                 })
        //                                 ->where('ref_type_id', 1)
        //                                 ->get()
        //                                 ->filter(function ($bill) {
        //                                     return $bill->total_not_discount_amount >= $bill->total_amount;
        //                                 });
        // $data['type'] = [ 1 => 'บิลค่าเช่าห้อง', 2 => 'บิลค่าประกันห้อง', 3 => 'บิลค่าจองห้อง', 4 => 'บิลย้ายออก', 4 => 'บิลหนี้สูญ' ];
        // $data['payment_channel'] = [ 1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'];
        $data['list'] = $request->list;
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        // return $request->invoice_ids;
        // if($request->delete_list_id){
        //     $request->
        // }
        $invoice_alls = RentBill::orderBy('rooms.name')
                                        ->join('rooms', 'rent_bills.ref_room_id', '=', 'rooms.id')
                                        // ->with('payment_rent_room_array')
                                        ->whereIn('rent_bills.id', $request->invoice_ids)
                                        ->whereNotIn('rent_bills.ref_status_id', [3,5]);
        if(@$request->delete_list_id){
            $invoice_alls = $invoice_alls->whereNotIn('rent_bills.id', $request->delete_list_id);
        }
        $invoice_alls = $invoice_alls->where('rent_bills.ref_type_id', 1)
                                        ->select('rent_bills.*')
                                        ->get();
        foreach($invoice_alls as $invoice_a){
            $invoice_a->total_installment_payment_price = PaymentList::where('installment_payment', 1)
                                                        ->where('document_type', 2)
                                                        ->where('paid', 0)
                                                        ->whereHas('receipt', function ($q) use ($invoice_a) {
                                                            $q->where('ref_rent_bill_id', $invoice_a->id);
                                                        })
                                                        ->sum('price') ?? 0; // ยอดที่แบ่งจ่ายแล้ว แต่ยังไม่เอาไปลด
        }
        $data['invoice_alls'] = $invoice_alls; 
        // return 123;
        return view('bill/list-payment-all', $data);
        
        // $html = view('bill/list-payment-all', $data)->render();
        // $have = count($invoice_alls) > 0 ? 1 : 0;
        // return ['html' => $html, 'have' => $have];
    }
    
    function get_list_payment_by_id(Request $request) // ดึง ห้อง   // ข้อมูลชำระเงินห้อง ที่ติ๊ก
    {
        if(!$request->list){
            return "";
        }
        $data['list'] = $request->list;
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        // return $request->invoice_ids;
        $invoice = RentBill::find($request->invoice_id);
        $data['total_installment_payment_price'] = PaymentList::where('installment_payment', 1)
                                                        ->where('document_type', 2)
                                                        ->where('paid', 0)
                                                        ->whereHas('receipt', function ($q) use ($request) {
                                                            $q->where('ref_rent_bill_id', $request->invoice_id)
                                                                ->where('ref_status_id', '!=', 6); // ไม่นับใบเสร็จที่ยกเลิก
                                                        })
                                                        ->sum('price'); // ยอดที่แบ่งจ่ายแล้ว แต่ยังไม่เอาไปลด
        // return $receipt_list = PaymentList::whereHas('receipt', function ($query) use ($invoice) {
        //                             $query->where('ref_rent_bill_id', $invoice->id);
        //                         })->where('title', $invoice->payment_fine_array)->where('fine', 1)->where('document_type', 2)->first();
        $data['payment_fine_price'] = 0;
        if (in_array('payment_other_array', $request->list)) {
            $data['payment_fine_price'] = $invoice->payment_fine->price ?? 0 - $invoice->receipt->where('ref_status_id', '!=', 6)->sum(function ($r) { return $r->total_fine_amount; }); // ค่าปรับ RentBill - ค่าปรับ Receipt (ไม่นับใบเสร็จที่ยกเลิก) // หายอดค่าปรับที่เหลือ
        }
        $data['invoice'] = $invoice;
        // ยอดค้างของบิล = ยอดเต็ม - ยอดที่ชำระไปแล้ว (สำหรับใช้เป็น default และ max ของช่อง "ระบุยอด")
        $receipt_total_amount = Receipt::where('ref_rent_bill_id', $request->invoice_id)->where('ref_status_id', '!=', 6)->get()->sum->total_amount ?? 0; // ไม่นับใบเสร็จที่ยกเลิก
        $data['remaining_amount'] = $invoice->total_amount - $receipt_total_amount;
        // return 123;
        return view('bill/list-payment-by-id', $data);
        
    }
    public function waiting_for_confirmation(Request $request) // ดึง ใบเสร็จที่รอคอนเฟิร์มการชำระเงิน ref_status_id = 2
    {
        $request['limit'] = 9999999;
        $request['re'] = 1;
        $request['ref_status_id'] = 2;
        // $data['list_data'] = RentBill::with('payment_list')
        //                                 ->where('ref_status_id', '!=', 5)
        //                                 ->whereHas('room.floor.building', function ($query) {
        //                                     $query->where('ref_branch_id', session("branch_id"));
        //                                 })
        //                                 ->where('ref_type_id', 1)
        //                                 ->get()
        //                                 ->filter(function ($bill) {
        //                                     return $bill->total_not_discount_amount >= $bill->total_amount;
        //                                 });
        $data['type'] = [ 1 => 'บิลค่าเช่าห้อง', 2 => 'บิลค่าประกันห้อง', 3 => 'บิลค่าจองห้อง', 4 => 'ใบเสร็จย้ายออก', 5 => 'บิลหนี้สูญ', 6 => 'คืนเงินประกัน', 7 => 'ใบย้ายออก', 8 => 'ใบเสร็จย้ายห้อง' ];
        $data['payment_channel'] = [ 1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'];
        $data['list_data'] = Receipt::orderBy('rooms.name')
                                        ->with('payment_list')
                                        ->join('rooms', 'receipts.ref_room_id', '=', 'rooms.id')
                                        ->where('receipts.ref_status_id', 2)
                                        ->whereHas('room.floor.building', function ($query) {
                                            $query->where('ref_branch_id', session("branch_id"));
                                        })
                                        ->select('receipts.*')
                                        ->get()
                                        ->filter(function ($bill) {
                                            return $bill->total_amount && !$bill->isBadDebtMoveOut(); // ใบย้ายออกของผู้เช่าหนี ไม่มีเงินเข้า-ออกจริง ไม่ต้องคอนเฟิร์ม
                                        });

        return view('bill/waiting-for-confirmation', $data);
    }
    public function confirmation(Request $request)
    {
        $request['limit'] = 9999999;
        $request['re'] = 1;
        $request['ref_status_id'] = 2;
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->pluck('bank', 'id');
        
        $confirm_by_ceo = Receipt::with('payment_list')
                                    ->where('ref_status_id', 5)
                                    ->where('receipts.payment_channel', 1)
                                    ->where('receipts.clear_balances', 0)
                                    ->whereIn('ref_type_id', [1,2,3,7,8]) // 7 = ใบย้ายออก (เงินที่เก็บ/คืนตอนเช็คเอาท์ด้วยเงินสด), 8 = ใบเสร็จย้ายห้อง
                                    ->whereHas('room.floor.building', function ($query) {
                                        $query->where('ref_branch_id', session('branch_id'));
                                })
                                    ->get()
                                    ->sum(fn($item) => $item->cash_in_amount); // ยอดเงินเข้าบัญชีจริง (Receipt::getCashInAmountAttribute — ใบย้ายออกกลับเครื่องหมาย ยกเว้นผู้เช่าหนี)

        $list_data = Receipt::with('payment_list')
                                ->where('receipts.ref_status_id', 5)
                                ->where('receipts.payment_channel', 2)
                                ->where('receipts.clear_balances', 0)
                                ->whereIn('ref_type_id', [1,2,3,7,8]) // 7 = ใบย้ายออก (เงินที่เก็บ/คืนตอนเช็คเอาท์ด้วยโอน), 8 = ใบเสร็จย้ายห้อง
                                ->whereHas('room.floor.building', function ($query) {
                                    $query->where('ref_branch_id', session('branch_id'));
                                })
                                ->get()
                                ->filter(fn($bill) => $bill->total_amount)
                                ->groupBy('ref_bank_id')
                                ->map(fn($group) => $group->sum(fn($item) => $item->cash_in_amount)); // ยอดเงินเข้าบัญชีจริง (Receipt::getCashInAmountAttribute)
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
        
        $data['list_data'] = $list_data;
        return view('bill/confirmation', $data);
    }
    
    public function datatable(Request $request)
    {
        // ค่าปรับ: คำนวณจาก scheduler (bills:update-fines รายชั่วโมง) ไม่คิดทุกครั้งที่โหลดตารางแล้ว
        // return RentBill::find(96)->payment_list;
        $results = RentBill::orderBy('rooms.name')
                                ->join('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                ->join('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                ->join('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
                                ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                                ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                                ->where('buildings.ref_branch_id', session("branch_id"))
                                ->where('rent_bills.ref_type_id', 1)
                                // ผู้เช่าปัจจุบัน: แสดงทุกบิล / ผู้เช่าที่ย้ายออกแล้ว: แสดงเฉพาะบิลที่ชำระแล้ว (2 = ชำระโดยพนักงาน, 5 = ชำระเงิน)
                                ->where(function ($q) {
                                    $q->where('room_for_rents.status', 1)
                                      ->orWhereIn('rent_bills.ref_status_id', [2, 5]);
                                })
                                ->distinct('rent_bills.id')
                                ->select('rent_bills.*', 'rent_bills.id as rent_bill_id', 'renters.prefix' , DB::raw('CONCAT(renters.name, " ", COALESCE(renters.surname, "")) as renter_name'), 'rooms.name as room_name', 'rooms.rent');

        if(@$request->search){
            $results = $results->Where(function ($query) use ($request) {
                                    $query->whereRaw("CONCAT(renters.prefix ,' ' , renters.name, ' ', renters.surname) LIKE ?", ["%{$request->search}%"])
                                        ->orWhere('rooms.name','LIKE','%'.$request->search.'%');
                                });
        }
        if(@$request->ref_status_id != "all"){
            $results = $results->Where('rent_bills.ref_status_id','LIKE','%'.$request->ref_status_id.'%');
        }
        if(@$request->room_name){
            $results = $results->Where('rooms.name','LIKE','%'.$request->room_name.'%');
        }
        if(@$request->invoice_number){
            $results = $results->Where('rent_bills.invoice_number','LIKE','%'.$request->invoice_number.'%');
        }
        if(@$request->room_rent){
            $results = $results->Where('rent_bills.total', $request->room_rent);
        }
        if(@$request->building != "all"){
            $results = $results->Where('room_for_rents.ref_building_id', $request->building);
        }
        if(@$request->floor != "all"){
            $results = $results->Where('room_for_rents.ref_floor_id', $request->floor);
        }
        if(@$request->month){
            session(['month' => $request->month]);
            $results = $results->Where('rent_bills.year', explode('-', $request->month)[0])->Where('rent_bills.month', explode('-', $request->month)[1]);
        }

        $limit = 15;
        if(@$request['limit']){
            $limit = $request['limit'];
        }

        $allIdsQuery = clone $results; // <-- แยกออกเป็น object ใหม่
        $allIds = $allIdsQuery->where('rent_bills.ref_status_id', 3)
                            ->get()
                            ->pluck('id')
                            ->implode(',');

        $results = $results->paginate($limit);
        // $results = $results->get();

        foreach ($results as $res) {
            // บิลไม่สมบูรณ์ที่เลขมิเตอร์ไม่ตรงกับเมนูมิเตอร์ → sync เลขน้ำ/ไฟ (คำเตือนแสดงใน modal บิล)
            if($res->ref_status_id == 3 && $res->room){
                \App\Services\IncompleteBillSync::syncMeterIfChanged(RentBill::find($res->id), $res->room);
            }
            // คิดค่าน้ำบิลไม่สมบูรณ์ใหม่ = หน่วยในบิล × ราคาค่าน้ำปัจจุบันของห้อง (+ ขั้นต่ำ แบบ 4)
            if($res->ref_status_id == 3 && $res->room){
                \App\Services\IncompleteBillSync::syncWaterBill(RentBill::find($res->id), $res->room);
            }
            // คิดค่าไฟบิลไม่สมบูรณ์ใหม่ = หน่วยในบิล × ราคาค่าไฟปัจจุบันของห้อง (+ ขั้นต่ำ)
            // ข้ามห้องที่ยังไม่ตั้งราคาค่าไฟ กันยอดค่าไฟจากไฟล์ Excel (บิลนำเข้า) ถูกเขียนทับเป็น 0
            if($res->ref_status_id == 3 && $res->room && $res->room->ele_baht_per_unit > 0){
                \App\Services\IncompleteBillSync::syncElectricityBill(RentBill::find($res->id), $res->room);
            }
            // $total_fine = 0;
            // $receipt = Receipt::where('ref_rent_bill_id', $res->rent_bill_id)->get();
            // foreach ($receipt as $rec) {
            //     $total_fine += $rec->payment_list_fine->sum('price');
            // }
            // $res->total_fine = $total_fine; // ค่าปรับทั้งหมดของ ใบแจ้งหนี้ นี้
            // $res['totalFine'] = $res->receipt->payment_list_fine()->where('fine', 1)->sum('price');
        }
        // DB::commit();
        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['allIds'] = $allIds;
        $data['list_data'] = $results;
        
        if(@$request->re){
            return $data['list_data'];
        }

        return view('bill/table', $data);
    }
    // คอนเฟิร์มบิล
    public function incomplete_update(Request $request, $submit = null)
    {
        DB::beginTransaction();
        try{
            // return $submit;
            $rent_bill = RentBill::find($request->id);
            $rent_bill->water_amount = $request->water_amount;
            $rent_bill->water_unit = $request->water_unit;
            // เลขก่อนหน้า (เลขตั้งต้น) แก้ได้ใน modal
            if ($request->filled('water_prev_unit')) {
                $rent_bill->previous_water_unit = (int) $request->water_prev_unit;
            }

            $pay_list = PaymentList::find($request->payment_list_id);
            $pay_list->unit  =  $request->water_unit;
            $pay_list->price  =  $request->water_amount;
            $pay_list->save();

            // TEMP แก้เลขไฟในบิล: บันทึกเลขไฟ/ยอดค่าไฟ ที่กรอกใน modal (title ค่าไฟมีตัวเลขเต็ม ต้องสร้างใหม่)
            if ($request->filled('ele_unit') && $request->ele_payment_list_id) {
                $ele_unit  = (int) $request->ele_unit;
                if ($request->filled('ele_prev_unit')) {
                    $rent_bill->previous_electricity_unit = (int) $request->ele_prev_unit;
                }
                $ele_start = (int) $rent_bill->previous_electricity_unit;
                $rent_bill->electricity_unit   = $ele_unit;
                $rent_bill->electricity_amount = $request->ele_amount;

                $ele_list = PaymentList::find($request->ele_payment_list_id);
                $ele_list->title = preg_replace('/\s*\([^()]*\)\s*$/u', '', $ele_list->title)
                                 . " ($ele_unit - $ele_start = " . ($ele_unit - $ele_start) . " ยูนิต)";
                $ele_list->unit  = $ele_unit;
                $ele_list->price = $request->ele_amount;
                $ele_list->save();
            }

            $amount = PaymentList::where('ref_payment_id', $rent_bill->id)->where('document_type', 1)->where('discount', 0)->sum('price') - PaymentList::where('ref_payment_id', $rent_bill->id)->where('document_type', 1)->where('discount', 1)->sum('price');

            $total = Room::find($request->ref_room_id)->rent;

            PaymentList::where('ref_payment_id', $rent_bill->id)->where('new_list_from_incomplate', 1)->where('document_type', 1)->delete();
            
                if(@$request->payment_sd_list['title']){
                    foreach($request->payment_sd_list['title'] as $key => $payment_sd_list_title){

                        $pay_list = new PaymentList;
                        $pay_list->title  =  $payment_sd_list_title;
                        $pay_list->price  =  $request->payment_sd_list['price'][$key];
                        $pay_list->ref_payment_id  =  $rent_bill->id;
                        $pay_list->document_type  =  1; // RentBill ใบแจ้งหนี้, ใบแจ้งชำระเงิน
                        $pay_list->discount  =  $request->payment_sd_list['discount'][$key];
                        $pay_list->new_list_from_incomplate  =  1;
                        $pay_list->save();
                        
                        $total = $this->calculate_total($total, $request->payment_sd_list['discount'][$key], $request->payment_sd_list['price'][$key]);
                    
                    }
                }
            if(@$submit == 'approve'){
                $rent_bill->ref_status_id = 7;
                // คอนเฟิร์ม → จำการคิดค่าปรับจากตั้งค่าห้องตอนนี้ (แก้ตั้งค่าทีหลังไม่กระทบบิลนี้)
                if ($rent_bill->ref_type_id == 1) {
                    $rent_bill->lockFineFromRoom();
                }
            }

            $rent_bill->remark = $request->remark;
            $rent_bill->total = $rent_bill->total_amount;

            $rent_bill->save();

            // คอนเฟิร์มแล้ว → คิดค่าปรับถึงวันนี้ทันที (เดิมต้องรอ bills:update-fines รอบชั่วโมง บิลที่เลยวันนัดจ่ายแล้วจึงยังไม่ขึ้นค่าปรับ)
            if (@$submit == 'approve' && $rent_bill->ref_type_id == 1) {
                \App\Services\RentBillFineUpdater::applyFine($rent_bill, date('Y-m-d'));
            }

            // อัปเดตเลขมิเตอร์น้ำหน้ามิเตอร์ ให้ตรงกับที่แก้ในบิล — ยึด "เดือน/ปีของบิล" ตรงๆ
            // (เดิม orderBy หาเดือนล่าสุด ทำให้บนข้อมูลที่มีเดือนอนาคต ไปเขียนผิดแถว/หลุดเงื่อนไข last_bill จนไม่อัปเดต)
            $meter = Meter::where('ref_room_id', $rent_bill->ref_room_id)
                            ->where('month', $rent_bill->month)
                            ->where('year', $rent_bill->year)
                            ->first();
            if ($meter) {
                $meter->water_unit = $request->water_unit;
                // TEMP แก้เลขไฟในบิล: เมนูมิเตอร์ตามเลขไฟในบิลด้วย ไม่งั้นเปิดบิลครั้งหน้า syncMeterIfChanged ดึงเลขเดิมกลับมา
                if ($request->filled('ele_unit') && $request->ele_payment_list_id) {
                    $meter->electricity_unit = (int) $request->ele_unit;
                }
                $meter->save();
            }
            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
    // คอนเฟิร์มบิลทั้งหมด
    public function confirm_bill_all(Request $request)
    {
        DB::beginTransaction();
        try{
            // คอนเฟิร์มทีละบิล (เดิม update ทีเดียว) เพื่อจำการคิดค่าปรับของแต่ละบิลจากตั้งค่าห้องตอนนี้
            $bills = RentBill::whereIn('id', (array) $request->id)->where('ref_status_id', 3)->with('room')->get();
            // preview = 1 → ยังไม่คอนเฟิร์ม แค่บอกว่าถ้าคอนเฟิร์มตอนนี้จะมีค่าปรับกี่ใบ รวมกี่บาท (ใช้แจ้งผู้ใช้ก่อนกดยืนยัน)
            if ($request->preview) {
                $fines = $bills->map(fn ($bill) => \App\Services\RentBillFineUpdater::preview($bill) + ['bill_total' => (float) $bill->total_amount])->where('price', '>', 0);
                DB::rollBack();
                // total_after = ยอดรวมหลังคอนเฟิร์มของบิลที่มีค่าปรับ (ยอดบิลเดิม + ค่าปรับ)
                return ['count' => $fines->count(), 'total' => $fines->sum('price'), 'total_after' => $fines->sum('bill_total') + $fines->sum('price')];
            }
            foreach ($bills as $bill) {
                $bill->ref_status_id = 7;
                if ($bill->ref_type_id == 1) {
                    $bill->lockFineFromRoom();
                }
                $bill->save();
                // คิดค่าปรับถึงวันนี้ทันที ไม่ต้องรอ bills:update-fines รอบชั่วโมง
                if ($bill->ref_type_id == 1) {
                    \App\Services\RentBillFineUpdater::applyFine($bill, date('Y-m-d'));
                }
            }

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
     // ชำระบิล
    public function payment_bill(Request $request) // ชำระบิล
    {
        DB::beginTransaction();
        try{
            // กันชำระซ้ำ (idempotency): ถ้า token นี้เคยถูกใช้สร้างใบเสร็จแล้ว = เป็นการกดซ้ำ ปฏิเสธทันที
            // unique index บนคอลัมน์ idempotency_key เป็น backstop ระดับ DB เผื่อ 2 คำขอมาพร้อมกัน
            $idem_key = $request->idempotency_key;
            if ($idem_key && Receipt::where('idempotency_key', $idem_key)->exists()) {
                DB::rollBack();
                return response()->json(['errors' => ['บิลนี้ถูกชำระไปแล้ว (ระบบกันชำระซ้ำ) กรุณาปิดหน้าต่างแล้วตรวจสอบใบเสร็จอีกครั้ง']], 422);
            }

            $room = Room::find($request->ref_room_id);
            // return $request;
            // return $this->generateInvoiceCode();
            $rent_bill = RentBill::find($request->id);
            if($request->fine_paid_at){
                $rent_bill->fine_paid_at = date('Y-m-d');
            }
            // $rent_bill->payment_channel = $request->payment_channel;
            // $rent_bill->water_amount = $request->water_amount;
            // $rent_bill->water_unit = $request->water_unit;
            
            $amount = PaymentList::where('ref_payment_id', $rent_bill->id)->where('document_type', 1)->where('discount', 0)->sum('price') - PaymentList::where('ref_payment_id', $rent_bill->id)->where('document_type', 1)->where('discount', 1)->sum('price');

            $image_name = "";
            if($request->file('evidence_of_money_transfer')){
                // return 3;
                    $request->validate([
                        'evidence_of_money_transfer' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                    ],[
                        'evidence_of_money_transfer.required' => 'กรุณาเลือกรูปภาพ',
                        'evidence_of_money_transfer.image' => 'ไฟล์ที่เลือกต้องเป็นรูปภาพเท่านั้น',
                        'evidence_of_money_transfer.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: jpeg, png, jpg, gif หรือ webp',
                        'evidence_of_money_transfer.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
                    ]);
                $file = $request->file('evidence_of_money_transfer');
                $nameExtension = $file->getClientOriginalName();
                $extension = pathinfo($nameExtension, PATHINFO_EXTENSION);
                $img_name = pathinfo($nameExtension, PATHINFO_FILENAME);
                $path = "upload/receipt/";
                $image_name = $img_name.rand().'.'.$extension;
            }
            // return 2;
            $branch = Branch::find(session("branch_id"));

            $todayDay = Carbon::now()->day; // วันที่ปัจจุบัน เช่น 14
            $payment_end_date = (int) $branch->payment_end_date; // วันที่ที่เก็บไว้ เช่น 10

            if($request->payment_channel == 1){
                $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
            }else{
                $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date2)->format('Y-m-d');
            }
            $receipt = new Receipt;
            $receipt->receipt_number =  $this->generateReceiptCode();
            // $receipt->ref_occupancy_id  =  $room->ref_occupancy_id;
            $receipt->ref_room_id  =  $request->ref_room_id;
            $receipt->ref_rent_bill_id  =  $request->ref_rent_bill_id;
            $receipt->ref_contract_id  =  $request->ref_contract_id;
            $receipt->ref_renter_id  =  $request->ref_renter_id;
            $receipt->payment_format  =  $request->payment_format;
            $receipt->payment_channel  =  $request->payment_channel; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน
            $receipt->ref_bank_id  =  $request->ref_bank_id;
            $receipt->transfer_time  =  $request->transfer_time;
            $receipt->payment_date  =  $payment_date;
            $receipt->amount  =  $amount;
            $receipt->ref_type_id  =  $request->ref_type_id;
            $receipt->paid_on_checkout  =  $request->paid_on_checkout ?? 0;
            $receipt->remark  =  $request->remark;
            if($request->payment_channel == 3){
                $receipt->ref_status_id  =  5;
            }else{
                $receipt->ref_status_id  =  2;
            }
            $receipt->evidence_of_money_transfer  =  $image_name;
            $receipt->ref_user_id =  Auth::id();
            $receipt->idempotency_key = $idem_key; // token กันชำระซ้ำ (unique index ใน DB)

            // เลยวันสิ้นสุดการชำระของสาขา → ล่าช้า แยกเป็น
            //   2 = ล่าช้าแบบนัดเวลา: บิลมีการตั้งค่าค่าปรับ (จำไว้ตอนคอนเฟิร์ม) และวันที่ชำระไม่เลยวันนัดจ่ายของบิล (fine_start_date)
            //   3 = ล่าช้าแบบไม่ได้นัดเวลา: นอกเหนือจากนั้น (บิลไม่มีค่าปรับ หรือชำระเลยวันนัดจ่ายแล้ว)
            if ($todayDay > $payment_end_date) {
                if ($rent_bill->fine_per_day > 0 && !empty($rent_bill->fine_start_date)
                    && $payment_date <= date('Y-m-d', strtotime($rent_bill->fine_start_date))) {
                    $receipt->payment_on_time  =  2;
                }else{
                    $receipt->payment_on_time  =  3;
                }
            }
            $receipt->save();

            $payment_list_rent_bad = PaymentList::whereHas('invoice', function ($query) use ($room) {
                                            $query->where('ref_type_id', 5)->where('ref_contract_id', $room->contract->id);
                                        })
                                        ->where('document_type', 1)
                                        ->get();
            if($payment_list_rent_bad->isNotEmpty()){
                // return "มี";
                foreach($payment_list_rent_bad as $p_rent_bad){
                    if($p_rent_bad->bad_debt_rent_status == 1){
                        PaymentList::destroy($p_rent_bad->id);
                    }
                }
                // return $payment_list_rent_bad;
            }

            $bad_debt = RentBill::where('ref_type_id', 5)->where('ref_contract_id', $room->contract->id)->get();
            if($bad_debt->isNotEmpty()){
                // return "มี";
                foreach($bad_debt as $bad){
                    if(count($bad->payment_list) == 0){
                        RentBill::destroy($bad->id);
                    }
                }
                // return $payment_list_rent_bad;
            }

            
            $total = Room::find($request->ref_room_id)->rent;

            if($request->payment_format == 1){ // ถ้าติ๊กจ่ายเต็มจำนวน 

                foreach($rent_bill->payment_list as $payment_list){
                    $title = $payment_list->title;
                    if (strpos($payment_list->title, 'Water rate') !== false){
                        $title = $payment_list->title.number_format($payment_list->unit).' - '.($rent_bill->previous_water_unit).' = '.($payment_list->unit - ($rent_bill->previous_water_unit)).' ยูนิต)';
                    }
                    $pay_list = new PaymentList;
                    $pay_list->title  =  $title;
                    $pay_list->unit  =  $payment_list->unit;
                    $pay_list->price  =  $payment_list->price;
                    $pay_list->ref_payment_id  =  $receipt->id;
                    $pay_list->document_type  =  2;
                    $pay_list->discount  =  $payment_list->discount;
                    if ($payment_list->title && str_contains($payment_list->title, 'ค่าปรับ')) {
                        $pay_list->fine  =  1; // รายการนี้เป็นค่าปรับ
                    }
                    $pay_list->save();
                    
                    $total = $this->calculate_total($total, $payment_list->discount, $payment_list->price);

                }

                if(@$request->payment_sd_list['title']){
                    foreach($request->payment_sd_list['title'] as $key => $payment_sd_list_title){

                        PaymentList::where('id', $request->payment_sd_list['id'][$key])->update(['paid' => 1]);

                        $pay_list = new PaymentList;
                        $pay_list->title  =  $payment_sd_list_title;
                        $pay_list->price  =  $request->payment_sd_list['price'][$key];
                        $pay_list->ref_payment_id  =  $receipt->id;
                        $pay_list->document_type  =  2; // Receipt ใบเสร็จรับเงิน
                        $pay_list->discount  =  $request->payment_sd_list['discount'][$key];

                        if ($payment_sd_list_title && str_contains($payment_sd_list_title, 'ค่าปรับ')) {
                            $pay_list->fine  =  1; // รายการนี้เป็นค่าปรับ ค่าปรับนี้จะไม่เอาไปเช็คว่าจ่ายครบไหม
                        }

                        $pay_list->save();

                        // $pay_list = new PaymentList;
                        // $pay_list->title  =  $payment_sd_list_title;
                        // $pay_list->price  =  $request->payment_sd_list['price'][$key];
                        // $pay_list->ref_payment_id  =  $rent_bill->id;
                        // $pay_list->document_type  =  1; // RentBill ใบแจ้งหนี้, ใบแจ้งชำระเงิน
                        // $pay_list->discount  =  $request->payment_sd_list['discount'][$key];
                        // $pay_list->save();
                        
                        $total = $this->calculate_total($total, $request->payment_sd_list['discount'][$key], $request->payment_sd_list['price'][$key]);
                    
                    }
                }

                // $rent_bill->paid_on_checkout  =  $request->paid_on_checkout ?? 0;
                $rent_bill->ref_status_id = 2;

            }else{  // ถ้าติ๊กแบ่งจ่าย

                foreach($request->payment_list['title'] as $key => $payment_list_title){

                    $pay_list = new PaymentList;
                    $pay_list->title  =  $payment_list_title;
                    $pay_list->price  =  $request->payment_list['price'][$key];
                    $pay_list->ref_payment_id  =  $receipt->id;
                    $pay_list->document_type  =  2;
                    $pay_list->discount  =  $request->payment_list['discount'][$key];

                    if(@$request->payment_list['id'][$key]){
                        if($request->payment_list['id'][$key] === "installment_payment"){
                            PaymentList::where('installment_payment', 1)
                                        ->where('document_type', 2)
                                        ->whereHas('receipt', function ($q) use ($request) {
                                            $q->where('ref_rent_bill_id', $request->id);
                                        })
                                        ->update([
                                            'paid' => 1
                                        ]);
                        }else{
                            PaymentList::where('id', $request->payment_list['id'][$key])->update(['paid' => 1]);
                        }
                    }else{
                        $pay_list->installment_payment  =  1;
                    }

                    if ($payment_list_title && str_contains($payment_list_title, 'ค่าปรับ')) {
                        $pay_list->fine  =  1; // รายการนี้เป็นค่าปรับ ค่าปรับนี้จะไม่เอาไปเช็คว่าจ่ายครบไหม
                    }

                    $pay_list->save();
                }

                $receipt_price = Receipt::where('ref_rent_bill_id', $request->id)->where('ref_status_id', '!=', 6)->get(); // ไม่นับใบเสร็จที่ยกเลิก

                $receipt_price = $receipt_price->pluck('payment_list')->flatten()->sum('price');
                
                $invoice_price = $rent_bill->total_amount; // ยอดรวม ใบแจ้งหนี้
                if($receipt_price >= $invoice_price){ // เช็คว่ายอดรวมใบเสร็จ ทั้งหมด เท่า ใบแจ้งหนี้หรือยัง ถ้ายอดเท่ากัน แสดงว่า จ่ายครบแล้ว
                    $rent_bill->ref_status_id = 2;

                }
            }
            $rent_bill->total = $rent_bill->total_amount;
            $rent_bill->payment_channel = $request->payment_channel;
            $rent_bill->ref_status_id = 2;

            $rent_bill->save();
            
            if(@$file) $file->move($path, $image_name);

            // หักจากเงินประกัน (payment_channel 3) = ไม่มีเงินเข้าใหม่ (เงินประกันลงรายรับไปแล้วตอนรับ) จึงไม่ลงรายรับซ้ำ
            if ($receipt->payment_channel == 3) {
                DB::commit();
                return true;
            }

            $expenses = new IncomeExpenses;
            $expenses->type  =  1;
            $expenses->label  =  "ใบเสร็จค่าเช่าห้อง";
            $expenses->amount  =  0;
            $expenses->date  =  Carbon::now();
            $expenses->time  =  date('H:i:s');
            $expenses->ref_room_id  =  $request->ref_room_id;
            $expenses->ref_category_id  =  1;
            $expenses->name  =  $receipt->renter->fullName();
            $expenses->address  =  $receipt->renter->fullThaiAddress();
            $expenses->id_card_number  =  $receipt->renter->id_card_number;
            // $expenses->branch  =  0;
            $expenses->phone  =  $receipt->renter->phone;
            // $expenses->remark  =  0;
            $expenses->ref_receipt_id  =  $receipt->id;
            $expenses->ref_user_id  =  Auth::id();
            $expenses->ref_branch_id  =  session("branch_id");
            $expenses->save();
            
            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
//// ดึงห้อง ชำระเงินหลายห้อง
    public function get_room_rent_bill(Request $request, $renter_id)
    {

        $data['page_url'] = 'room';
        $data['renter_id'] = $renter_id;
        $roomIds = RentBill::where('ref_type_id', 1)
                                ->whereHas('room_for_rent', function ($query) use ($renter_id) {
                                    $query->where('ref_renter_id', $renter_id)
                                            ->where('status', 1);
                                })
                                ->pluck('id')
                                ->toArray();
                                
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        
        return $roomIds;
    }
    public function calculate_total($total, $discount, $price)
    {
        if($discount == 0){
            $total += $price;
        }else{
            $total -= $price;
        }
        return $total;
    }
    public function invoice($id, $overdue = null)
    {
        
        $data['page_url'] = 'bill';
        // บิลไม่สมบูรณ์ที่เลขมิเตอร์ไม่ตรงกับเมนูมิเตอร์ → sync ก่อนโหลดบิลมาแสดง, sync ไม่ได้ → คำเตือนบนสุด modal
        $meterBill = RentBill::find($id);
        $data['meter_warnings'] =\App\Services\IncompleteBillSync::syncMeterIfChanged($meterBill, $meterBill?->room);
        $invoice = RentBill::with(['receipt.payment_list_not_fine', 'room_for_rent.room.floor.building'])->find($id);
        $receipt = Receipt::where('ref_rent_bill_id', $id)->where('ref_status_id', '!=', 6)->get(); // ไม่นับใบเสร็จที่ยกเลิก
        $data['receipt_total_amount'] = $receipt->sum->total_amount ?? 0;
        $fine_invoice = PaymentList::where('ref_payment_id', $id)->where('document_type', 1)->where('fine', 1)->first();
        $data['fine_invoice_price'] = 0;
        if(@$fine_invoice){
            $data['fine_invoice_price'] = $fine_invoice->price;
        }
        $invoice_fine = PaymentList::where('ref_payment_id', $id)->where('document_type', 1)->where('fine', 1)->first();
        $data['fine_price'] = $invoice_fine->price ?? 0;
        if(@$receipt){
            foreach($receipt as $rec){
                $fine = PaymentList::where('ref_payment_id', $rec->id)->where('document_type', 2)->where('fine', 1)->first();
                if(@$fine){
                    $data['fine_price'] = $invoice_fine->price - $fine->price;
                }
            }
        }
        $contract = Contract::find($invoice->ref_contract_id);
        $data['expenses'] = AdditionalCosts::where('ref_rent_bill_id', $id)->get();
        $data['invoice'] = $invoice;
        $data['contract'] = $contract;

        // map ชื่อรายการ -> id ของค่าบริการ/ส่วนลดที่ตั้งค่าไว้ในห้องนี้
        // ใช้จับคู่ว่าแถวไหนในบิลมาจากค่าบริการ/ส่วนลด (เพื่อให้กดลบได้)
        $data['roomServiceTitles'] = RoomHasService::where('ref_room_id', $contract->ref_room_id)
            ->with('service')->get()
            ->filter(fn($r) => optional($r->service)->name)
            ->mapWithKeys(fn($r) => [$r->service->name => $r->id])
            ->toArray();
        $data['roomDiscountTitles'] = RoomHasDiscount::where('ref_room_id', $contract->ref_room_id)
            ->with('discount')->get()
            ->filter(fn($r) => optional($r->discount)->name)
            ->mapWithKeys(fn($r) => [$r->discount->name => $r->id])
            ->toArray();
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];
        
        $prevMonth = (int)$invoice->month - 1;
        $prevYear = (int)$invoice->year;

        if ($prevMonth < 1) {
            $prevMonth = 12;
            $prevYear -= 1;
        }

        $prevMonth = str_pad($prevMonth, 2, '0', STR_PAD_LEFT);
        
        $data['meterPrevious'] = Meter::where('ref_room_id', $contract->ref_room_id)->where('month', $prevMonth)->where('year', $prevYear)->first();

        if(@$overdue == 1){
            $data['overdue'] = 1;
        }

        if($invoice->ref_status_id == 3){
            $water_list = PaymentList::where('ref_payment_id', $id)->where('document_type', 1)->where('title', 'like', '%ค่าน้ำ (Water rate)%')->first();
            $data['water_list'] = $water_list;
            return view('bill/incomplete', $data);
        }
        // if($invoice->ref_status_id == 7){
            return view('bill/payment', $data);
        // }
        // return view('bill/invoice', $data);
    }
    // ลบรายการค่าบริการ/ส่วนลด ออกจากบิล (ไม่สมบูรณ์) และลบออกจากค่าบริการ/ส่วนลดของห้องด้วย
    public function delete_bill_item(Request $request)
    {
        DB::beginTransaction();
        try {
            $payment = PaymentList::find($request->payment_list_id);
            if ($payment) {
                $billId = $payment->ref_payment_id;
                $payment->delete();

                // ลบออกจากค่าบริการ/ส่วนลดที่ตั้งค่าไว้ในห้องด้วย
                if ($request->type === 'service' && $request->room_has_id) {
                    RoomHasService::where('id', $request->room_has_id)->delete();
                } elseif ($request->type === 'discount' && $request->room_has_id) {
                    RoomHasDiscount::where('id', $request->room_has_id)->delete();
                }

                // อัปเดตยอดรวมบิลให้ตรงกับรายการที่เหลือ
                $bill = RentBill::find($billId);
                if ($bill) {
                    $bill->total = $bill->total_amount;
                    $bill->save();
                }
            }
            DB::commit();
            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            return false;
        }
    }
    public function bill_summary()
    {
        // หน้า /bill ใช้แค่ยอดรอคอนเฟิร์ม/คอนเฟิร์มแล้ว — ไม่เรียก summary() ทั้งก้อนเพราะช้ามาก
        // รูปแบบค่าต้องเหมือนเดิม: JS เช็ก confirm_by_employee != "0 บาท" เพื่อเปิด/ปิดปุ่มคอนเฟิร์มทั้งหมด
        $confirm = $this->summary_confirm(session("branch_id"));
        return [
            'confirm_by_employee'                => money_format_th($confirm['confirm_by_employee']).' บาท',
            'confirm_by_ceo'                     => money_format_th($confirm['confirm_by_ceo']).' บาท',
            'confirm_by_employee_confirm_by_ceo' => money_format_th($confirm['confirm_by_employee'] + $confirm['confirm_by_ceo']).' บาท',
            'cash_wait_for_confirm'              => money_format_th($confirm['cash_wait_for_confirm']),
            'transfer_wait_for_confirm'          => money_format_th($confirm['transfer_wait_for_confirm']),
        ];
    }
    public function change_status_bill_receipt(Request $request)
    {
        // ยืนยันการชำระเงินรวมทุกประเภทใบเสร็จไว้ที่เดียว (หน้ารอคอนเฟิร์ม) จึงต้องเช็คสิทธิ์ตามประเภทของใบที่เลือกมา
        $receipt_types = Receipt::whereIn('id', (array) $request->id)->distinct()->pluck('ref_type_id');
        foreach ($receipt_types as $ref_type_id) {
            $this->authorize('permission', Permission::confirm_payment_for_receipt_type($ref_type_id));
        }

        DB::beginTransaction();
        try{
            // return $request;
            // if($request->status == 3){
            //     PaymentList::whereHas('invoice.room.floor.building', function ($query) {
            //                         $query->where('ref_branch_id', session("branch_id"));
            //                     })->where('ref_payment_id', $id)->where('document_type', 1)->where('new_list_from_incomplate', 1)->get();
            // }
            // if($id == 'all'){
                Receipt::whereIn('id', $request->id)->update(['ref_status_id'=> 5]);
                foreach($request->id as $id){
                    $receict = Receipt::find($id);
                    // ใบย้ายออก (7) / ใบเสร็จย้ายห้อง (8): บิลของใบพวกนี้เป็น ชำระเงิน (5) ตั้งแต่บันทึก ไม่ต้องคิดสถานะบิลใหม่
                    // (ยอดใบย้ายออกมีทั้งบวก/ลบ เทียบยอดแบบบิลค่าเช่าไม่ได้ จะกลายเป็นค้างชำระผิด ๆ)
                    if (in_array($receict->ref_type_id, [7, 8])) {
                        continue;
                    }
                    $bill = RentBill::with(['receipt.payment_list', 'payment_list'])
                                        ->where('id', $receict->ref_rent_bill_id)
                                        ->first();

                    // foreach ($bills as $bill) {
                    //     if ($bill->total_not_discount_amount >= $bill->total_amount) {
                    //         foreach ($bills as $bill) {
                    // return $bill->total_amount;
                                // นับยอดชำระเฉพาะใบเสร็จที่เปลี่ยนสถานะแล้ว (ชำระเงิน = 5) เท่านั้น ไม่รวมที่ยังรอคอนเฟิร์ม
                                $paid_confirmed = $bill->receipt
                                                        ->where('ref_status_id', 5)
                                                        ->sum(function ($receipt) {
                                                            return $receipt->payment_list->where('discount', 0)->sum('price');
                                                        });
                                // จำนวนใบเสร็จที่ยังรอคอนเฟิร์ม (status 2) ของบิลนี้
                                $pending_receipt = $bill->receipt->where('ref_status_id', 2)->count();

                                if ($pending_receipt > 0) {
                                    $bill->ref_status_id = 2; // ยังมีใบเสร็จรอคอนเฟิร์ม → คงเป็น ชำระเงิน(โดยพนักงาน)
                                } elseif ($paid_confirmed >= $bill->total_amount) {
                                    $bill->ref_status_id = $request->status; // 5 = ชำระเงิน (ชำระครบเต็มจำนวน)
                                } else {
                                    $bill->ref_status_id = 7; // ค้างชำระ (ยังเหลือยอดค้าง)
                                }
                                $bill->save();
                    //         }
                    //     }
                    // }
                }
                DB::commit();
                return true;
            // }

            // $update = RentBill::whereIn('id', explode(',', $id));
            // $update->update(['ref_status_id' => $request->status]);

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
    public function clear_balance(Request $request)
    {
        DB::beginTransaction();
        try{
                // $clear_balance = new ClearBalance;
                // $clear_balance->price = $request->price;
                // $clear_balance->ref_branch_id = session("branch_id");
                // $clear_balance->save();
                // เคลียร์เฉพาะใบเสร็จของสาขาที่เลือกอยู่ (เดิมไม่กรองสาขา → กดที่สาขาเดียว ยอดในบัญชีของทุกสาขาถูกเคลียร์ไปด้วย)
                Receipt::where('ref_status_id', 5)
                        ->where('clear_balances', 0)
                        ->whereHas('room.floor.building', function ($query) {
                            $query->where('ref_branch_id', session('branch_id'));
                        })
                        ->update(['clear_balances' => 1]);
                DB::commit();
                return true;

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    public function change_status_bill_invoice(Request $request, $id = null)
    {
        DB::beginTransaction();
        try{
            // return $request;
            if($request->status == 3){
                // PaymentList::whereHas('invoice.room.floor.building', function ($query) {
                //                     $query->where('ref_branch_id', session("branch_id"));
                //                 })->where('ref_payment_id', $id)->where('document_type', 1)->where('new_list_from_incomplate', 1)->get();
                                
                // ยกเลิกใบแจ้งหนี้ที่คอนเฟิร์มแล้ว → ล็อกค่าไฟไว้ตามที่คอนเฟิร์ม (IncompleteBillSync ไม่แตะค่าไฟของบิล confirm_locked = 1 รายการอื่นอัปเดตปกติ)
                // + ล้างการจำค่าปรับ → คอนเฟิร์มใหม่จะจำใหม่ตามตั้งค่าตอนนั้น
                $update = RentBill::where('id', $id)->update(['ref_status_id' => $request->status, 'confirm_locked' => 1] + RentBill::CLEAR_FINE_LOCK);
                // ล้างรายการค่าปรับที่คิดไว้แล้วในบิลด้วย (การตั้งค่าค่าปรับถูกล้างแล้ว → ยอดค่าปรับเดิมต้องไม่ค้างในบิลไม่สมบูรณ์)
                // คอนเฟิร์มใหม่ → จำการตั้งค่าใหม่ แล้ว bills:update-fines คิดค่าปรับให้ใหม่
                PaymentList::where('ref_payment_id', $id)->where('document_type', 1)->where('fine', 1)->delete();
            }
            // if($id == 'all'){
                // Receipt::whereIn('id', $request->id)->update(['ref_status_id'=> 5]);
                // return $request->id;
                if(!$request->id){
                    $request->id = [$id];
                }
                $bills = RentBill::with(['receipt.payment_list', 'payment_list'])
                                        ->whereIn('id', $request->id)
                                        ->get();
                // foreach($request->id as $id){
                //     $receict = Receipt::find($id);
                //     $bill = RentBill::with(['receipt.payment_list', 'payment_list'])
                //                         ->where('id', $receict->ref_rent_bill_id)
                //                         ->first();

                    // foreach ($bills as $bill) {
                    //     if ($bill->total_not_discount_amount >= $bill->total_amount) {
                            foreach ($bills as $bill) {
                                Receipt::where('ref_rent_bill_id', $bill->id)->update(['ref_status_id'=> 5]);
                                // โหลดสถานะใบเสร็จใหม่หลังอัปเดต เพื่อให้นับเฉพาะใบที่เปลี่ยนสถานะแล้ว (5)
                                $bill->load('receipt.payment_list');
                                // นับยอดชำระเฉพาะใบเสร็จที่เปลี่ยนสถานะแล้ว (ชำระเงิน = 5) เท่านั้น
                                $paid_confirmed = $bill->receipt
                                                        ->where('ref_status_id', 5)
                                                        ->sum(function ($receipt) {
                                                            return $receipt->payment_list->where('discount', 0)->sum('price');
                                                        });
                    // return $bill->total_amount;
                                if ($paid_confirmed >= $bill->total_amount) {
                                    $bill->ref_status_id = $request->status;
                                    $bill->save();
                                } elseif ($request->status == 5) {
                                    // กรณีกดชำระเงินแต่ยอดยังไม่ครบ → ค้างชำระ
                                    $bill->ref_status_id = 7;
                                    $bill->save();
                                }
                            }
                    //     }
                    // }
                // }
                DB::commit();
                return true;
            // }

            // $update = RentBill::whereIn('id', explode(',', $id));
            // $update->update(['ref_status_id' => $request->status]);

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
    // ปลดล็อกบิลที่เคยคอนเฟิร์ม (ถูกยกเลิกใบแจ้งหนี้) ให้กลับมาอัปเดตตามเลขมิเตอร์/การตั้งค่าปัจจุบัน
    public function unlock_bill_sync($id)
    {
        DB::beginTransaction();
        try {
            $unlocked = \App\Services\IncompleteBillSync::unlock($id);
            DB::commit();
            return $unlocked;
        } catch (\Throwable $e) {
            DB::rollBack();
            return false;
        }
    }
    public function delete_receipt(Request $request, $id)
    {
        DB::beginTransaction();
        // return $request;
        try{
                $re_del = Receipt::find($id);
                foreach($re_del->payment_list as $payment_list){
                    
                    PaymentList::where('ref_payment_id', $re_del->ref_rent_bill_id)->where('document_type', 1)->Where('title', $payment_list->title)->update(['paid' => 0]); // แก้ไข paid ของรายการ ใบแจ้งหนี้ ให้เป็น 0 
                    
                }
                    PaymentList::where('ref_payment_id', $re_del->id)->where('document_type', 2)->delete(); // ลบรายการ ใบเสร็จ

                
                IncomeExpenses::where('ref_receipt_id', $id)->delete();

                $re_del?->delete();
                
                $rent_bill = RentBill::find($re_del->ref_rent_bill_id);
                // if(count($rent_bill->receipt) == 0){
                   $rent_bill->ref_status_id = 7;
                   $rent_bill->save();
                   
                    // DB::commit();
                    // return [ 'rent_bill_id' => $rent_bill->id ];
                // }

                // DB::commit();
                // return true;

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
    public function generateReceiptCode()
    {
        $year = Carbon::now()->year;
        $month = Carbon::now()->month;
        
        $yearMonth = $year . str_pad($month, 2, '0', STR_PAD_LEFT);
        
        $latestReceipt = Receipt::whereYear('created_at', $year)
                                ->whereMonth('created_at', $month)
                                ->latest('id')
                                ->first();
        
        $sequence = $latestReceipt ? ((int) substr($latestReceipt->receipt_number, -6)) + 1 : 1;
        $sequenceCode = str_pad($sequence, 6, '0', STR_PAD_LEFT);
        
        $receiptCode = 'RE' . $yearMonth . $sequenceCode;
        
        return $receiptCode;
        
    }
    public function export_excel(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // ตัวอย่างข้อมูล
        $results = RentBill::orderBy('rooms.name','ASC')
                                ->join('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                ->join('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                ->join('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
                                ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                                ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                                ->where('buildings.ref_branch_id', session("branch_id"))
                                ->where('rent_bills.ref_type_id', 1)
                                // ให้ตรงกับตาราง (datatable): ผู้เช่าที่ย้ายออกแล้ว แสดงเฉพาะบิลที่ชำระแล้ว (2, 5)
                                ->where(function ($q) {
                                    $q->where('room_for_rents.status', 1)
                                      ->orWhereIn('rent_bills.ref_status_id', [2, 5]);
                                })
                                ->distinct('rent_bills.id')
                                ->with(['payment_list', 'status', 'room_for_rent.renter'])
                                ->select('rent_bills.*', 'renters.prefix' , DB::raw('CONCAT(renters.name, " ", COALESCE(renters.surname, "")) as renter_name'),
                                'rooms.name as room_name', 'rooms.id as room_id', 'renters.id_card_number', 'renters.phone');

        // กรองให้ตรงกับที่แสดงในตาราง (datatable)
        if(@$request->search){
            $results = $results->Where(function ($query) use ($request) {
                                    $query->whereRaw("CONCAT(renters.prefix ,' ' , renters.name, ' ', renters.surname) LIKE ?", ["%{$request->search}%"])
                                        ->orWhere('rooms.name','LIKE','%'.$request->search.'%');
                                });
        }
        if(@$request->ref_status_id != "all"){
            $results = $results->Where('rent_bills.ref_status_id','LIKE','%'.$request->ref_status_id.'%');
        }
        if(@$request->room_name){
            $results = $results->Where('rooms.name','LIKE','%'.$request->room_name.'%');
        }
        if(@$request->invoice_number){
            $results = $results->Where('rent_bills.invoice_number','LIKE','%'.$request->invoice_number.'%');
        }
        if(@$request->room_rent){
            $results = $results->Where('rent_bills.total', $request->room_rent);
        }
        if(@$request->building != "all"){
            $results = $results->Where('room_for_rents.ref_building_id', $request->building);
        }
        if(@$request->floor != "all"){
            $results = $results->Where('room_for_rents.ref_floor_id', $request->floor);
        }
        if(@$request->month){
            $results = $results->Where('rent_bills.year', explode('-', $request->month)[0])->Where('rent_bills.month', explode('-', $request->month)[1]);
        }

        $results = $results->get();

        $branch = Branch::find(session("branch_id"));

        // ช่องค่าบริการ / ส่วนลด = ทุกรายการในเมนูค่าบริการ-ส่วนลดของสาขา
        $services  = Service::where('ref_branch_id', session("branch_id"))->orderBy('id')->get(['id', 'name']);
        $discounts = Discount::where('ref_branch_id', session("branch_id"))->orderBy('id')->get(['id', 'name']);

        // รายการที่ไม่ตรงเมนู (พิมพ์ชื่อเอง) → แยกคอลัมน์ตามชื่อรายการจริง (สร้างหัวคอลัมน์หลังวนบิลครบ)
        // คอลัมน์ค่าบริการ / ส่วนลด แสดงเฉพาะรายการที่มีอยู่ในบิลชุดที่ส่งออก (ไม่มีบิลไหนมี → ไม่แสดงคอลัมน์)
        $service_headers  = $services->pluck('name')->toArray();
        $discount_headers = $discounts->map(fn($d) => str_contains($d->name, 'ส่วนลด') ? $d->name : 'ส่วนลด ' . $d->name)->toArray();

        $data_1 = [
            "ห้อง",
            "ค่าเช่าห้อง",
            "มิเตอร์น้ำก่อน",
            "มิเตอร์น้ำหลัง",
            "หน่วยที่ใช้",
            "ค่าน้ำประปา",
            "มิเตอร์ไฟฟ้าก่อน",
            "มิเตอร์ไฟฟ้าหลัง",
            "หน่วยที่ใช้",
            "ค่าไฟฟ้า",
        ];
        $data_2 = [
            "ค่าปรับ",
            "รวม",
            "หมายเหตุ",
            "ชื่อ",
            "ที่อยู่",
            "เลขประจำตัวผู้เสียภาษี",
            "สำนักงานสาขา",
            "เบอร์โทร",
            "สถานะบิล"
        ];

        // สร้าง label ของ filter เพื่อบอกผู้เปิดไฟล์ว่าข้อมูลนี้คือของอะไร
        $month_label    = @$request->month ? date('m-Y', strtotime($request->month)) : 'ทุกเดือน';
        $building_label = (@$request->building && $request->building != "all") ? (optional(Building::find($request->building))->name ?? 'ทุกอาคาร') : 'ทุกอาคาร';
        $floor_label    = (@$request->floor && $request->floor != "all") ? (optional(Floor::find($request->floor))->name ?? 'ทุกชั้น') : 'ทุกชั้น';
        $status_label   = (@$request->ref_status_id && $request->ref_status_id != "all") ? (optional(StatusRentBill::find($request->ref_status_id))->name ?? 'ทุกสถานะ') : 'ทุกสถานะ';

        $note = "หมายเหตุ: เดือน {$month_label} | อาคาร {$building_label} | ชั้น {$floor_label} | สถานะ {$status_label}";
        if (@$request->search) {
            $note .= " | ค้นหา: {$request->search}";
        }

        $rent_titles = [\App\Services\RoomRentLines::FURNITURE, \App\Services\RoomRentLines::AIR];
        $rows_out = []; // แต่ละห้อง: name, head (ห้อง..ค่าไฟ), svc, other, disc, other_disc, tail (ค่าปรับ..สถานะ)
        $other_count = $other_disc_count = []; // ชื่อรายการ => จำนวนบิลที่มี (ใช้เรียงคอลัมน์)
        $service_used = $discount_used = []; // id รายการจากการตั้งค่า ที่มีอยู่ในบิลอย่างน้อย 1 ใบ

        // บิลค่าเช่า: ทุกตัวเลขมาจากรายการในบิล (payment_list) แต่ละรายการถูกนับลงช่องเดียว → ผลรวมทุกช่อง = ช่อง "รวม"
        foreach ($results as $row) {
            $rent = $water = $ele = $fine = 0;
            $service_amount  = array_fill_keys($services->pluck('id')->all(), 0);
            $discount_amount = array_fill_keys($discounts->pluck('id')->all(), 0);
            $other = $other_discount = []; // ชื่อรายการจริง => ยอด

            foreach ($row->payment_list as $pl) {
                $title = trim((string) $pl->title);
                $price = (float) $pl->price;

                if ($pl->fine == 1) {
                    $fine += $pl->discount == 1 ? -$price : $price;
                    continue;
                }

                if ($pl->discount == 1) {
                    $d = $discounts->first(fn($x) => $pl->ref_discount_id == $x->id)
                      ?? ($pl->ref_discount_id ? null : $discounts->first(fn($x) => trim($x->name) === $title));
                    if ($d) {
                        $discount_amount[$d->id] += $price;
                        $discount_used[$d->id] = true;
                    } else {
                        $key = preg_replace('/\s+/u', ' ', $title);
                        $other_discount[$key] = ($other_discount[$key] ?? 0) + $price;
                    }
                    continue;
                }

                if (str_starts_with($title, 'ค่าเช่าห้อง (Room rate)') || in_array($title, $rent_titles, true)) {
                    $rent += $price;
                } elseif (str_starts_with($title, 'ค่าน้ำ (Water rate)')) {
                    $water += $price;
                } elseif (str_starts_with($title, 'ค่าไฟฟ้า (Electrical rate)')) {
                    $ele += $price;
                } else {
                    $s = $services->first(fn($x) => $pl->ref_service_id == $x->id)
                      ?? ($pl->ref_service_id ? null : $services->first(fn($x) => trim($x->name) === $title));
                    if ($s) {
                        $service_amount[$s->id] += $price;
                        $service_used[$s->id] = true;
                    } else {
                        $key = preg_replace('/\s+/u', ' ', $title);
                        $other[$key] = ($other[$key] ?? 0) + $price;
                    }
                }
            }

            // เลขมิเตอร์/หน่วยที่ใช้ ให้ตรงกับที่หน้าบิลแสดง (คอลัมน์ในหัวบิลเป็นเลขปัดเศษ อาจคลาดจากบิล 1 หน่วย)
            // น้ำ: หน้าบิลแสดง unit ของรายการค่าน้ำ - previous_water_unit
            $water_line = $row->payment_list->first(fn($p) => $p->discount == 0 && str_starts_with(trim($p->title), 'ค่าน้ำ (Water rate)'));
            $water_prev = (int) $row->previous_water_unit;
            $water_cur  = $water_line ? (int) $water_line->unit : (int) $row->water_unit;
            // ไฟ: หน้าบิลแสดงจากชื่อรายการ "(ปัจจุบัน - ก่อน = หน่วย ยูนิต)"
            $ele_line = $row->payment_list->first(fn($p) => $p->discount == 0 && str_starts_with(trim($p->title), 'ค่าไฟฟ้า (Electrical rate)'));
            if ($ele_line && preg_match('/\((\d+)\s*-\s*(\d+)\s*=\s*(-?\d+)/', $ele_line->title, $em)) {
                [$ele_cur, $ele_prev, $ele_used] = [(int) $em[1], (int) $em[2], (int) $em[3]];
            } else {
                $ele_cur  = (int) $row->electricity_unit;
                $ele_prev = (int) $row->previous_electricity_unit;
                $ele_used = $ele_cur - $ele_prev;
            }

            foreach (array_keys($other) as $k) { $other_count[$k] = ($other_count[$k] ?? 0) + 1; }
            foreach (array_keys($other_discount) as $k) { $other_disc_count[$k] = ($other_disc_count[$k] ?? 0) + 1; }

            $rows_out[] = [
                'name' => $row->room_name,
                'head' => [
                    $row->room_name,
                    $rent,
                    $water_prev,
                    $water_cur,
                    $water_cur - $water_prev,
                    $water,
                    $ele_prev,
                    $ele_cur,
                    $ele_used,
                    $ele,
                ],
                'svc'        => $service_amount, // id => ยอด
                'other'      => $other,
                'disc'       => $discount_amount, // id => ยอด
                'other_disc' => $other_discount,
                'tail' => [
                    $fine,
                    (float) $row->total_amount,
                    (string) $row->remark,
                    $row->renter_name,
                    @$row->room_for_rent->renter->fullThaiAddress(),
                    $row->id_card_number,
                    "",
                    $row->phone,
                    $row->status->name ?? '',
                ],
            ];
        }

        // ห้องที่ไม่มีบิลค่าเช่าในเดือนนี้ → แสดงเป็น 0 ทุกช่อง
        // เฉพาะเมื่อเลือกเดือน และไม่ได้กรองด้วยสถานะ / เลขบิล / ยอดบิล (ห้องไม่มีบิลไม่มีค่าเหล่านี้)
        $no_bill_filter_ok = @$request->month
            && (!@$request->ref_status_id || $request->ref_status_id == "all")
            && !@$request->invoice_number
            && !@$request->room_rent;
        if ($no_bill_filter_ok) {
            [$year, $month] = explode('-', $request->month);

            // ห้องที่มีบิลค่าเช่าเดือนนี้อยู่แล้ว (ไม่นับบิลยกเลิก) — รวมบิลที่ถูกซ่อนตามเงื่อนไขตาราง ไม่ให้ขึ้นว่า "ไม่มีบิล"
            $rooms_with_bill = RentBill::join('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                    ->where('rent_bills.ref_type_id', 1)
                                    ->where('rent_bills.ref_status_id', '!=', 6)
                                    ->where('rent_bills.year', (int) $year)
                                    ->where('rent_bills.month', (int) $month)
                                    ->pluck('room_for_rents.ref_room_id')
                                    ->merge($results->pluck('room_id'))
                                    ->unique()
                                    ->all();

            $rooms_no_bill = Room::join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                                ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                                ->whereNull('floors.deleted_at')
                                ->whereNull('buildings.deleted_at')
                                ->where('buildings.ref_branch_id', session("branch_id"))
                                ->whereNotIn('rooms.id', $rooms_with_bill)
                                ->select('rooms.id', 'rooms.name');
            if (@$request->search) {
                $rooms_no_bill->where('rooms.name', 'LIKE', '%' . $request->search . '%');
            }
            if (@$request->room_name) {
                $rooms_no_bill->where('rooms.name', 'LIKE', '%' . $request->room_name . '%');
            }
            if (@$request->building && $request->building != "all") {
                $rooms_no_bill->where('floors.ref_building_id', $request->building);
            }
            if (@$request->floor && $request->floor != "all") {
                $rooms_no_bill->where('rooms.ref_floor_id', $request->floor);
            }

            foreach ($rooms_no_bill->get() as $room) {
                $rows_out[] = [
                    'name'       => $room->name,
                    'head'       => array_merge([$room->name], array_fill(0, count($data_1) - 1, 0)),
                    'svc'        => [],
                    'other'      => [],
                    'disc'       => [],
                    'other_disc' => [],
                    'tail'       => [0, 0, "", "", "", "", "", "", "ไม่มีบิล"],
                ];
            }
        }

        // คอลัมน์รายการจริงที่ไม่ตรงเมนู: เรียงตามจำนวนบิลที่มีรายการนั้น (มาก → น้อย)
        uksort($other_count, fn($a, $b) => [$other_count[$b], $a] <=> [$other_count[$a], $b]);
        uksort($other_disc_count, fn($a, $b) => [$other_disc_count[$b], $a] <=> [$other_disc_count[$a], $b]);
        $other_titles      = array_keys($other_count);
        $other_disc_titles = array_keys($other_disc_count);

        // ค่าบริการ / ส่วนลด จากการตั้งค่า: เหลือเฉพาะรายการที่มีอยู่ในบิล
        $services  = $services->filter(fn($x) => isset($service_used[$x->id]))->values();
        $discounts = $discounts->filter(fn($x) => isset($discount_used[$x->id]))->values();
        $service_headers  = $services->pluck('name')->toArray();
        $discount_headers = $discounts->map(fn($d) => str_contains($d->name, 'ส่วนลด') ? $d->name : 'ส่วนลด ' . $d->name)->toArray();

        $data = [
            [$branch->name],
            ["บิลค่าเช่าห้องเดือน " . $month_label],
            [$note],
            array_merge(
                $data_1,
                $service_headers,
                $other_titles,
                $discount_headers,
                array_map(fn($t) => '(ส่วนลด) ' . $t, $other_disc_titles),
                $data_2
            ),
        ];

        usort($rows_out, fn($a, $b) => strnatcasecmp($a['name'], $b['name']));
        foreach ($rows_out as $r) {
            $data[] = array_merge(
                $r['head'],
                $services->map(fn($x) => $r['svc'][$x->id] ?? 0)->all(),
                array_map(fn($t) => $r['other'][$t] ?? 0, $other_titles),
                $discounts->map(fn($x) => $r['disc'][$x->id] ?? 0)->all(),
                array_map(fn($t) => $r['other_disc'][$t] ?? 0, $other_disc_titles),
                $r['tail']
            );
        }

        // ใส่ข้อมูลลงในชีต
        $sheet->fromArray($data, null, 'A1', true);

        // ✅ ใส่พื้นหลังแถวหัวตาราง (แถวที่ 4)
        $sheet->getStyle('A4:' . $sheet->getHighestColumn() . '4')
            ->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('CCE5FF'); // ฟ้าอ่อน

        // ✅ ใส่พื้นหลังเฉพาะคอลัมน์ค่าน้ำ (F) และค่าไฟ (J)
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("F5:F{$lastRow}")
            ->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('d9f8fc'); // เขียวอ่อน

        $sheet->getStyle("J5:J{$lastRow}")
            ->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('fce5e6'); // เหลืองอ่อน

        // ✅ ใส่เส้นขอบทุกช่อง
        $lastCol = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$lastCol}{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // ✅ ปรับความกว้างคอลัมน์อัตโนมัติ
        // เกิน 26 คอลัมน์ได้ (Z → AA) range('A', 'AB') ใช้ไม่ได้ → วนด้วย index
        $lastColIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($lastCol);
        for ($i = 1; $i <= $lastColIndex; $i++) {
            $sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }

        // ✅ รวมเซลล์แถวหัว (ชื่อสาขา / หัวข้อ / หมายเหตุ) ให้แสดงเต็มความกว้างตาราง
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->mergeCells("A3:{$lastCol}3");

        $sheet->getStyle(
            'A1:' . 
            $sheet->getHighestColumn() . 
            $sheet->getHighestRow()
        )->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // แถวหัว (ชื่อสาขา / หัวข้อ / หมายเหตุ) ให้ชิดซ้าย
        $sheet->getStyle("A1:{$lastCol}3")
            ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

        // ตั้งชื่อไฟล์ให้สื่อความหมายตาม filter ที่เลือก
        $name_parts = ['บิลค่าเช่า', $month_label];
        if (@$request->building && $request->building != "all") { $name_parts[] = $building_label; }
        if (@$request->floor && $request->floor != "all") { $name_parts[] = 'ชั้น'.$floor_label; }
        if (@$request->ref_status_id && $request->ref_status_id != "all") { $name_parts[] = $status_label; }
        $file_name = implode('_', $name_parts) . '.xlsx';
        $file_name = preg_replace('/[\\\\\/:*?"<>|]/', '-', $file_name); // กันอักขระต้องห้ามในชื่อไฟล์
        $file_path = "upload/export_excel/".$file_name;

        $writer = new WriterXlsx($spreadsheet);
        $writer->save($file_path);
        return redirect($file_path);
    }
    public function export_excel_summary(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // ตัวอย่างข้อมูล
        
        $results = RentBill::orderBy('rooms.name')
                                ->join('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                ->join('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                ->join('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
                                ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                                ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                                ->where('buildings.ref_branch_id', session("branch_id"))
                                ->where('rent_bills.ref_type_id', 1)
                                ->where('room_for_rents.status', 1)
                                ->distinct('rent_bills.id')
                                ->select('rent_bills.*', 'rent_bills.id as rent_bill_id', 'renters.prefix' , DB::raw('CONCAT(renters.name, " ", COALESCE(renters.surname, "")) as renter_name'), 'rooms.name as room_name', 'rooms.rent');
                                
        if(@$request->search){
            $results = $results->Where(function ($query) use ($request) {
                                    $query->whereRaw("CONCAT(renters.prefix ,' ' , renters.name, ' ', renters.surname) LIKE ?", ["%{$request->search}%"])
                                        ->orWhere('rooms.name','LIKE','%'.$request->search.'%');
                                });
        }
            // return 456;
        if(@$request->ref_status_id && $request->ref_status_id != "all"){
            // return 123;
            $results = $results->Where('rent_bills.ref_status_id','LIKE','%'.$request->ref_status_id.'%');
        }
        if(@$request->room_name){
            $results = $results->Where('rooms.name','LIKE','%'.$request->room_name.'%');
        }
        if(@$request->invoice_number){
            $results = $results->Where('rent_bills.invoice_number','LIKE','%'.$request->invoice_number.'%');
        }
        if(@$request->room_rent){
            $results = $results->Where('rent_bills.total', $request->room_rent);
        }
        if(@$request->building && $request->building != "all"){
            $results = $results->Where('room_for_rents.ref_building_id', $request->building);
        }
        if(@$request->floor && $request->floor != "all"){
            $results = $results->Where('room_for_rents.ref_floor_id', $request->floor);
        }
        if(@$request->month){
            $results = $results->Where('rent_bills.year', explode('-', $request->month)[0])->Where('rent_bills.month', explode('-', $request->month)[1]);
        }
                                
        $results = $results->get();

        $branch = Branch::find(session("branch_id"));
        $data = 
        [
            [
                $branch->name
            ],
            [
                "ใบสรุปบิล"
            ],
            [
                "ห้อง",
                "ผู้เช่า",
                "จำนวนเงินรวม",
                "สถานะบิล"
            ]
        ];
        // return $data;
        foreach($results as $row){
            
            if (count(@$row->receipt) > 0 & $row->ref_status_id == 7){
                $status = "ค้างชำระ";
            }else{
                $status = $row->status->name;
            }

            $data[] = [
                        $row->room_name,
                        $row->prefix.' '.$row->renter_name,
                        number_format($row->total_amount),
                        $status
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
        $writer->save("upload/export_excel/บิลค่าเช่า-".date('m-Y', strtotime($request->month)).".xlsx");
        return redirect("upload/export_excel/บิลค่าเช่า-".date('m-Y', strtotime($request->month)).".xlsx");
    }
}