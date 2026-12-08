<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaveController;
use App\Models\IncomeExpenses;
use App\Models\User;
use App\Models\MoveOut;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\RentalcontractModel;
use App\Models\Receipt;
use App\Models\PaymentList;
use App\Models\Province;
use App\Models\Service;
use App\Models\RoomHasService;
use App\Models\Discount;
use App\Models\RoomHasDiscount;
use App\Models\District;
use App\Models\Subdistrict;
use App\Models\Renter;
use App\Models\Meter;
use App\Models\Building;
use App\Models\Floor;
use App\Models\RentBill;
use App\Models\Room;
use App\Models\Bank;
use App\Models\Asset;
use App\Models\RoomHasAsset;
use App\Models\RoomForRents;
use App\Models\Contract;
use App\Models\StatusRoom;
use App\Models\AdditionalCosts;
use App\Models\Vehicle;
use App\Models\RoomChange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as WriterXlsx;
use Carbon\Carbon;
use App\Services\IncompleteBillSync;

class RoomController extends Controller
{
    public function index(Request $request, $branch_id = null)
    {
        DB::beginTransaction();

        if(!is_null($branch_id)){
            session(["branch_id" => $branch_id]);
            return redirect('room');
        }
        // $rentbill = RentBill::where('ref_type_id', 2)->get();
        // foreach($rentbill as $bill){
        //     $insert = new RentBill;
        //     $insert->ref_room_for_rent_id  = $bill->ref_room_for_rent_id;
        //     $insert->month  = $bill->month;
        //     $insert->year  = $bill->year;
        //     $insert->electricity_unit  = $bill->electricity_unit;
        //     $insert->electricity_amount  = $bill->electricity_amount;
        //     $insert->water_unit  = $bill->water_unit;
        //     $insert->water_amount  = $bill->water_amount;
        //     $insert->invoice_number  = $bill->invoice_number;
        //     $insert->ref_room_id = $bill->ref_room_id;
        //     $insert->ref_contract_id = $bill->ref_contract_id;
        //     $insert->ref_status_id = 5;
        //     $insert->ref_type_id = 6;
        //     $insert->ref_user_id = $bill->ref_user_id;
        //     $insert->save();
        //     foreach($bill->payment_not_discount as $pay){

        //         $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
        //         $pay_list->title  =  $pay->title;
        //         $pay_list->price  =  $pay->price;
        //         $pay_list->ref_payment_id  =  $insert->id;
        //         $pay_list->document_type  =  $pay->document_type;
        //         $pay_list->save();
                
        //     }
        // }

        ///////////////////////////////////
        ///////////////////////////////////
        ///////////////////////////////////

        // $rentbill = RentBill::where('ref_type_id', 6)->get();
        // foreach($rentbill as $bill){
        //     $insert = new RentBill;
        //     $insert->ref_room_for_rent_id = $bill->ref_room_for_rent_id;
        //     $insert->month = $bill->month;
        //     $insert->year = $bill->year;
        //     $insert->electricity_unit = $bill->electricity_unit;
        //     $insert->electricity_amount = $bill->electricity_amount;
        //     $insert->water_unit = $bill->water_unit;
        //     $insert->water_amount = $bill->water_amount;
        //     $insert->invoice_number = $this->generateInvoiceCode();
        //     $insert->ref_room_id = $bill->ref_room_id;
        //     $insert->ref_contract_id = $bill->ref_contract_id;
        //     $insert->ref_status_id = 5;
        //     $insert->ref_type_id = 7;
        //     $insert->ref_user_id = $bill->ref_user_id;
        //     $insert->save();

        //     foreach($bill->payment_list as $pay){
        //         $pay_list = new PaymentList; // สร้างรายการ รายการคืน/หักเงินประกัน 
        //         $pay_list->title  =  $pay->title;
        //         $pay_list->price  =  $pay->price;
        //         $pay_list->ref_payment_id  =  $insert->id;
        //         $pay_list->document_type  =  1;
        //         $pay_list->save();
        //     }

        //     $bill_receipt_move_out = RentBill::where('ref_type_id', 4)->where('ref_status_id', 3)->where('ref_contract_id', $bill->ref_contract_id)->first(); // ใบเสร็จย้ายออก ชำระโดย หักจากเงินประกัน
        //     if ($bill_receipt_move_out) {
        //         foreach($bill_receipt_move_out->payment_list as $brmopl){

        //             $pay_list = new PaymentList; // สร้างรายการ รายการคืน/หักเงินประกัน 
        //             $pay_list->title  =  $brmopl->title;
        //             $pay_list->price  =  $brmopl->price;
        //             $pay_list->ref_payment_id  =  $insert->id;
        //             $pay_list->document_type  =  1;
        //             $pay_list->discount  =  !$brmopl->discount;
        //             $pay_list->save();
        //         }
        //     }
        //     // }
        // }
        
        ///////////////////////////////////
        ///////////////////////////////////
        ///////////////////////////////////
        
            DB::commit();

        // $r_f_r = RoomForRents::get();
        // foreach($r_f_r as $r){
        //     $room = Renter::find($r->ref_renter_id);
        //     $room->ref_branch_id = $r->ref_branch_id;
        //     $room->save();
        // }
        // DB::commit();

        // return $receipt = Receipt::where('ref_rent_bill_id', 48)->get()->pluck('total_amount')->sum();

        // return Auth::id();
        $data['page_url'] = 'room';
        // $contract_room_has = Contract::groupBy('ref_room_id')->get('ref_room_id')->toArray();
        // $data['renter'] = RoomForRents::leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
        //                                 // ->whereNotIn('room_for_rents.id', $contract_room_has)
        //                                 ->select('renters.*')
        //                                 ->distinct('renters.id')
        //                                 ->orderBy('renters.id')
        //                                 ->get();

        $data['renter'] = Renter::whereHas('room_for_rent', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                // ->whereHas('room_for_rent.rent_bills', function ($query) {
                                //                     $query->where('ref_type_id', 3)
                                //                             ->where('ref_status_id', '!=', 5);
                                //                 })
                                ->whereHas('room_for_rent.room', function ($query) {
                                    $query->where('status', 2);
                                })
                                ->orderBy('id', 'asc') // เรียงผู้เช่าก่อนไปหลัง
                                ->get();
                                        
        $data['province'] = Province::get();
        $data['district'] = District::get();
        $data['subdistrict'] = Subdistrict::get();
        $data['buildings'] = Building::where('ref_branch_id', session("branch_id"))->get();
        $data['floors'] = Floor::whereHas('building', function ($query) {
                                        $query->where('ref_branch_id', session("branch_id"));
                                    })->get();
        $data['service'] = Service::where('ref_branch_id', session("branch_id"))->get();
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['asset'] = Asset::with('room_has_asset.room')->get();
        // $data['asset'] = Asset::get();
        // $data['selected_buildings'] = [];

        // $room = Room::where('status', 1)->get('id')->toArray();
        // $room_check = [];
        // foreach($room as $r_f_r){
        //     $room_check[] = $r_f_r['id'];
        // }
        // $data['room_check'] = $room_check;
        $data['summary'] = $this->room_page_summary(session("branch_id"));

        return view('room/index', $data);
    }
    public function datatable(Request $request)
    {
        // Subquery: เอา room_for_rents ล่าสุดต่อห้อง
        $latestRoomForRent = DB::table('room_for_rents as r1')
            ->select('r1.*')
            ->whereRaw('r1.updated_at = (
                SELECT MIN(r2.updated_at)
                FROM room_for_rents r2
                WHERE r2.occupancy_id = r1.occupancy_id
                AND r2.status = 1
            )');

        $results = Room::orderBy('rooms.name', 'ASC')
                        ->whereHas('floor.building', function ($query) {
                            $query->where('ref_branch_id', session("branch_id"));
                        })
                        ->leftJoinSub($latestRoomForRent, 'room_for_rents', function ($join) {
                            $join->on('rooms.occupancy_id', '=', 'room_for_rents.occupancy_id');
                                    // ->where('room_for_rents.status', 1);
                        })
                        ->leftJoin('contracts', 'rooms.occupancy_id', '=', 'contracts.occupancy_id')
                        ->leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                        ->leftJoin('rent_bills', function ($join) {
                            $join->on('room_for_rents.id', '=', 'rent_bills.ref_room_for_rent_id')
                                ->orderBy('rent_bills.created_at', 'desc')
                                ->where('rent_bills.ref_type_id', 3);
                        })
                        ->leftJoin('receipts', 'rent_bills.id', '=', 'receipts.ref_rent_bill_id')
                        ->groupBy('rooms.id')
                        ->select(
                            'rooms.id',
                            DB::raw('MAX(rooms.name) as room_name'),
                            DB::raw('MAX(rooms.status) as status'),
                            DB::raw('MAX(renters.prefix) as renter_prefix'),
                            DB::raw('MAX(CONCAT(renters.name, " ", COALESCE(renters.surname, ""))) as renter_name'),
                            DB::raw('MAX(rent_bills.ref_status_id) as rent_bill_status'),
                            DB::raw('MAX(rent_bills.id) as rent_bill_id'),
                            DB::raw('MAX(receipts.id) as receipt_id'),
                            DB::raw('MAX(receipts.ref_status_id) as receipt_status_id'),
                            DB::raw('EXISTS(SELECT 1 FROM room_for_rents b WHERE b.ref_room_id = rooms.id AND b.is_advance_booking = 1 AND b.status = 1) as has_advance_booking'),
                            DB::raw('(SELECT MAX(b.id) FROM room_for_rents b WHERE b.ref_room_id = rooms.id AND b.is_advance_booking = 1 AND b.status = 1) as advance_booking_id'), // ใช้เปิด popup รายละเอียดการจองล่วงหน้า
                            DB::raw('
                                CASE
                                    WHEN MAX(rent_bills.ref_status_id) = 7 THEN "ค้างชำระ"
                                    WHEN MAX(rooms.status) = 0 THEN "ห้องว่าง"
                                    WHEN MAX(rooms.status) = 1 THEN "ห้องจอง"
                                    WHEN MAX(rooms.status) = 2 THEN "มีผู้พักอาศัย"
                                END as status_name
                            ')
                        );

        // ฟิลเตอร์เพิ่มเติม
        if (@$request->search) {
            $results = $results->Where(function ($query) use ($request) {
                $query->whereRaw("CONCAT(renters.prefix ,' ' , renters.name, ' ', COALESCE(renters.surname, '')) LIKE ?", ["%{$request->search}%"])
                    ->orWhere('rooms.name', 'LIKE', '%'.$request->search.'%');
            });
        }

        if ($request->building != "all" && @$request->building) {
            $results->whereHas('floor', function ($query) use ($request) {
                $query->where('ref_building_id', $request->building);
            });
            // $results->where('room_for_rents.ref_building_id', $request->building);
        }
        if ($request->floor != "all") {
            $results->where('rooms.ref_floor_id', $request->floor);
        }

        // paginate
        $limit = $request->limit ?? 15;

        $results = $results->paginate($limit);
        // $results = $results->paginate($limit);

        $status_room = StatusRoom::select('name', 'color')->get()->toArray();

        $status_room = array_column($status_room, 'color', 'name');

        // return $results->items();
        // dd($results);
        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;
        $data['status_room'] = $status_room;

        $data['list_data'] = $results;

        return view('room/table', $data);
    }

    // รายชื่อห้องที่มีผู้พักอาศัย แต่ยังไม่มีใบเสร็จค่าประกัน (receipts ref_type_id 2 ที่ไม่ยกเลิก) ในรอบการเข้าพักปัจจุบัน
    public function no_deposit_list()
    {
        $occupancy_contracts = 'SELECT c.id FROM contracts c WHERE c.occupancy_id = rooms.occupancy_id';

        $data['rooms'] = DB::table('rooms')
            ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
            ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
            ->where('buildings.ref_branch_id', session('branch_id'))
            ->whereNull('rooms.deleted_at')
            ->where('rooms.status', 2)
            ->whereRaw("NOT EXISTS (SELECT 1 FROM receipts re WHERE re.ref_contract_id IN ($occupancy_contracts) AND re.ref_type_id = 2 AND re.ref_status_id <> 6 AND re.amount > 0)")
            ->select(
                'rooms.id',
                'rooms.name as room_name',
                'buildings.name as building_name',
                DB::raw("(SELECT CONCAT(IFNULL(r.prefix, ''), ' ', r.name, ' ', IFNULL(r.surname, '')) FROM room_for_rents rfr JOIN renters r ON r.id = rfr.ref_renter_id WHERE rfr.occupancy_id = rooms.occupancy_id AND rfr.status = 1 ORDER BY rfr.id LIMIT 1) as renter_name"),
                DB::raw("(SELECT rfr.date_stay FROM room_for_rents rfr WHERE rfr.occupancy_id = rooms.occupancy_id AND rfr.status = 1 ORDER BY rfr.id LIMIT 1) as date_stay"),
                DB::raw("(SELECT MAX(c.security_deposit) FROM contracts c WHERE c.occupancy_id = rooms.occupancy_id) as security_deposit"),
                DB::raw("EXISTS (SELECT 1 FROM rent_bills rb WHERE rb.ref_contract_id IN ($occupancy_contracts) AND rb.ref_type_id = 2 AND rb.ref_status_id <> 6) as has_deposit_bill")
            )
            ->orderBy('buildings.name')
            ->orderBy('rooms.name')
            ->get();

        return view('room/room-no-deposit-list', $data);
    }

    public function reserve_form(Request $request, $id = null)
    {
        // return Auth::id();
        
        $data['room_id'] = $id;
        $data['room'] = Room::find($id);
        $data['is_advance_booking'] = $request->is_advance == 1 ? 1 : 0; // 1 = จองล่วงหน้า (ห้องยังมีผู้เช่าเดิมอยู่)
        // วันสิ้นสุดสัญญาของผู้เช่าปัจจุบัน (ใช้เป็นขั้นต่ำของวันที่เข้าพัก เมื่อจองล่วงหน้า)
        $data['current_contract_end'] = null;
        if($data['is_advance_booking'] == 1 && $data['room']){
            $current_contract = Contract::where('ref_room_id', $id)
                                        ->where('occupancy_id', $data['room']->occupancy_id)
                                        ->orderBy('id', 'desc')
                                        ->first();
            if($current_contract && $current_contract->contract_date && $current_contract->period){
                $data['current_contract_end'] = Carbon::parse($current_contract->contract_date)
                                                        ->addMonths((int)$current_contract->period);
            }
        }
        $data['room_name'] = $request->room_name;
        $data['province'] = Province::get();
        $data['district'] = District::get();
        $data['subdistrict'] = Subdistrict::get();
        $data['buildings'] = Building::where('ref_branch_id', session("branch_id"))->get();
        $data['all_rooms'] = Room::whereHas('floor.building', function ($query) {
                                        $query->where('ref_branch_id', session("branch_id"));
                                    })->get();
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['floors'] = Floor::get();
        $data['asset'] = Asset::with('room_has_asset.room')->get();
        
        $data['renter'] = Renter::whereHas('room_for_rent', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                ->whereHas('room_for_rent.rent_bills', function ($query) {
                                                    $query->where('ref_type_id', 3)
                                                            ->where('ref_status_id', '!=', 5);
                                                })
                                ->whereHas('room_for_rent.room', function ($query) {
                                    $query->where('status', 1);
                                })
                                ->orderBy('id', 'asc') // เรียงผู้เช่าก่อนไปหลัง
                                ->get();

        return view('room/room-reserve-form', $data);
    }
    
    public function reserve_data(Request $request)
    {
        // return Auth::id();
        $data['room_id'] = $request->room_id;
        $data['room_name'] = $request->room_name;
        $data['room'] = Room::find($request->room_id);

        $receipt_jong = Receipt::where('ref_room_id', $request->room_id)
                                ->where('ref_type_id', 3)
                                ->orderBy('id',"DESC")
                                ->first(); // ใบเสร็จ

        $data['receipt_jong'] = $receipt_jong;
        
        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];

        return view('room/room-reserve-data', $data);
    }

    public function get_check_in($room_id)
    {
        // return Auth::id();
        $data['page_url'] = 'room';

        $room = Room::find($room_id);
        $data['check_in'] = "1";
        $data['room'] = $room;
        $data['service'] = Service::where('ref_branch_id', session("branch_id"))->get();
        $data['discount'] = Discount::where('ref_branch_id', session("branch_id"))->get();
        $data['room_has_service'] = RoomHasService::where('ref_room_id', $room_id)->pluck('ref_service_id')->toArray();
        $data['room_has_discount'] = RoomHasDiscount::where('ref_room_id', $room_id)->pluck('ref_discount_id')->toArray();
        $meter = Meter::where('ref_room_id', $room_id)->orderBy('created_at','DESC')->first();
        $data['meter'] = $meter;
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get(); // ส่วนชำระค่าประกัน (โอนเงิน)

        return view('room/room-check-in-form', $data);
    }

    /**
     * สร้างค่าบริการ/ส่วนลดใหม่ของสาขาปัจจุบัน จากปุ่ม "+ เพิ่ม" ในฟอร์ม check-in / ทำสัญญาเช่า
     * เหมือน SettingController::service_insert/discount_insert แต่อยู่ใต้ room/ เพื่อใช้สิทธิ์ผังห้อง
     * (คนที่ถูกปิดเมนูตั้งค่าหอพักก็เพิ่มรายการตอนทำสัญญาได้) ; ชื่อซ้ำในสาขาเดียวกันไม่สร้างใหม่
     */
    public function quick_add_service_discount(Request $request)
    {
        $request->validate([
            'type'  => 'required|in:service,discount',
            'name'  => 'required|string|max:225',
            'price' => 'required|numeric|min:0',
        ], [
            'name.required'  => 'กรุณากรอกชื่อรายการ',
            'price.required' => 'กรุณากรอกราคา',
            'price.numeric'  => 'ราคาต้องเป็นตัวเลข',
            'price.min'      => 'ราคาต้องไม่ติดลบ',
        ]);

        $model = $request->type === 'service' ? Service::class : Discount::class;
        $name = trim($request->name);

        if ($model::where('ref_branch_id', session('branch_id'))->where('name', $name)->exists()) {
            return response()->json(['message' => 'มีรายการชื่อ "'.$name.'" อยู่แล้ว'], 422);
        }

        $item = new $model;
        $item->name = $name;
        $item->price = $request->price;
        $item->ref_branch_id = session('branch_id');
        $item->save();

        return response()->json(['id' => $item->id, 'name' => $item->name, 'price' => (float) $item->price]);
    }
    
    // form ทำสัญญาหลายห้อง
    public function room_rental_contract_form(Request $request)
    {
        $data['renter_contract'] = RoomForRents::where(function ($q) {
                                                    $q->whereHas('rent_bills', function ($query) {
                                                            $query->where('ref_type_id', 3)
                                                                ->where('ref_status_id', 5);
                                                        })
                                                    ->orWhereDoesntHave('rent_bills');
                                                })
                                                ->whereHas('room', function ($query) {
                                                    $query->where('status', 1);
                                                })
                                                ->where('status', 1)
                                                ->where('ref_branch_id', session("branch_id"))
                                                ->with('renter')
                                                ->select('ref_renter_id') // เลือกเฉพาะ ref_room_id
                                                ->distinct('ref_renter_id')
                                                ->orderBy('ref_renter_id', 'asc') // เรียงผู้เช่าก่อนไปหลัง (id น้อยกว่า = เข้าระบบก่อน)
                                                ->get();
        
        return view('room/room-all-form-contract', $data);
    }
    

    public function reserve_form_check_user(Request $request){
        $keyword = $request->input('keyword');
        // $room = Room::where('name', $keyword)->first();
        $room = Room::orderBy('rooms.ref_floor_id','ASC')
            ->whereHas('floor.building', function ($query) {
                $query->where('ref_branch_id', session("branch_id"));
            })
            ->where('rooms.name',$keyword)
            ->where('rooms.status',0)
            ->first();
        return response()->json([
            'found' => $room ? true : false
        ]);
    }
    // view
    public function show($id)
    {
        $data['page_url'] = 'room';

        $room = Room::find($id);
        // return $room->room_for_rent_all;
        if($room->status == 2){
            $contract = Contract::where('ref_room_id', $id)->orderBy('id','DESC')->first();
            $data['contract'] = $contract;
        }
        
        $room_for_rent = RoomForRents::leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                                    ->where('room_for_rents.status', 1)
                                                    ->where('room_for_rents.is_advance_booking', 0) // กัน booking จองล่วงหน้าหลุดมาเป็นผู้เช่าปัจจุบัน
                                                    ->where('room_for_rents.ref_room_id', $id)
                                                    ->select('room_for_rents.*','room_for_rents.id as room_for_rent_id', 'renters.*', 'renters.id as renter_id', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                                    ->orderBy('room_for_rents.created_at', 'desc') // หรือใช้ 'id' ตามที่ต้องการ
                                                    ->first();
        $data['room_for_rent'] = $room_for_rent;
        $data['renter'] = Renter::orderBy('room_for_rents.id','asc')
                                    ->leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                                    ->where('room_for_rents.ref_room_id', $id)
                                    ->where('room_for_rents.status', 1)
                                    ->where('room_for_rents.is_advance_booking', 0) // กัน booking จองล่วงหน้าหลุดมาปนกับผู้เช่าปัจจุบัน
                                    ->select('renters.*', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                    ->get();

        // ผู้จองล่วงหน้า (รอผู้เช่าเดิมย้ายออก) — ปัจจุบันซ้อนได้ชั้นเดียว
        $data['advance_booking'] = RoomForRents::leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                                    ->where('room_for_rents.status', 1)
                                                    ->where('room_for_rents.is_advance_booking', 1)
                                                    ->where('room_for_rents.ref_room_id', $id)
                                                    ->select('room_for_rents.*','room_for_rents.id as room_for_rent_id', 'renters.*', 'renters.id as renter_id', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                                    ->orderBy('room_for_rents.id', 'asc')
                                                    ->first();

        $data['bill_month'] = RentBill::oldest()->first();
        // เลือกบิลย้อนหลัง: แสดงเฉพาะเดือนที่มีบิลอยู่จริงของผู้เช่าชุดนี้ (occupancy ปัจจุบัน)
        $month_year_bill = collect();
        $bill_months = RentBill::where('ref_room_id', $id)
                                ->whereHas('room_for_rent', function ($query) use ($room) {
                                    $query->where('occupancy_id', $room->occupancy_id);
                                })
                                ->where('ref_status_id', '!=', 3) // บิลไม่สมบูรณ์ (ยังไม่ได้ยืนยัน) หน้ารายละเอียดบิลไม่แสดง จึงไม่ต้องขึ้นใน dropdown
                                ->get(['year', 'month']);
        foreach ($bill_months as $bill_month_row) {
            $month_year_bill->push((object) [
                'month' => (int) $bill_month_row->month,
                'year'  => (int) $bill_month_row->year,
            ]);
        }
        $month_year_bill = $month_year_bill->unique(function ($m) { return $m->year.'-'.$m->month; })
                                            ->sortByDesc(function ($m) { return ($m->year * 100) + $m->month; })
                                            ->values();
        $data['month_year_bill'] = $month_year_bill;
        // บิลค่าเช่าของผู้เช่าชุดนี้ ใช้ทำเครื่องหมายสถานะใน dropdown เลือกบิลย้อนหลัง
        $rent_bills_status = RentBill::where('ref_room_id', $id)
                                        ->whereHas('room_for_rent', function ($query) use ($room) {
                                            $query->where('occupancy_id', $room->occupancy_id);
                                        })
                                        ->get(['year', 'month', 'ref_status_id']); // ทุกประเภทบิล (ค่าเช่า/ค่าประกัน/ฯลฯ)
        // เดือนที่ค้างชำระ (ref_status_id = 7) → สี danger
        $data['overdue_months'] = $rent_bills_status->where('ref_status_id', 7)
                                        ->map(function ($b) { return $b->year.'-'.$b->month; })
                                        ->unique()->values()->all();
        // เดือนที่ชำระเงินโดยพนักงาน (ref_status_id = 2) → สี warning
        $data['pending_months'] = $rent_bills_status->where('ref_status_id', 2)
                                        ->map(function ($b) { return $b->year.'-'.$b->month; })
                                        ->unique()->values()->all();
        $month_thai = [
            "0","มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน",
            "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"
        ];
        $data['month_thai'] = $month_thai;
        $data['receipt'] = Receipt::where('ref_room_id', $id)->where('ref_type_id', 3)->orderBy('id','DESC')->first();
        $data['room'] = $room;
        $data['otherRooms'] = Room::whereHas('floor.building', function ($query) {
                                        $query->where('ref_branch_id', session("branch_id"));
                                    })->where('status', 0)->whereNot('id', $id)->get();
        
        $data['service'] = Service::where('ref_branch_id', session("branch_id"))->get();
        $data['discount'] = Discount::where('ref_branch_id', session("branch_id"))->get();
        
        $meter = Meter::where('ref_room_id', $id)->orderBy('created_at','DESC')->first();
        $data['meter'] = $meter;
        $data['room_has_service'] = RoomHasService::where('ref_room_id', $id)->pluck('ref_service_id')->toArray();
        $data['room_has_discount'] = RoomHasDiscount::where('ref_room_id', $id)->pluck('ref_discount_id')->toArray();
        $province = Province::find(@$room_for_rent->ref_province_id)->name_in_thai ?? '';
        $district = District::find(@$room_for_rent->ref_district_id)->name_in_thai ?? '';
        $subdistrict = Subdistrict::find(@$room_for_rent->ref_subdistrict_id);
        $data['asset'] = Asset::with(['room_has_asset' => function ($query) use ($id) { // ดึงข้อมูล รายการทรัพย์สิน
                                        $query->where('ref_room_id', $id); // with โดยแค่อันที่ห้องนี้มี
                                    }])->whereIn('id',[1,2])->get();
        $data['asset_has_room'] = RoomHasAsset::whereIn('ref_room_id', (array) $id)
                                                ->pluck('status', 'ref_asset_id')
                                                ->toArray();
        $data['address'] = $room_for_rent->addess.' '.@$subdistrict->name_in_thai.' '.@$district.' '.@$province.' '.@$subdistrict->zip_code;
        // return $room_for_rent->room_for_rent_id;
        $move_invoice_7 = RentBill::where('ref_status_id', 7)->where('ref_type_id', 1)->where('ref_room_for_rent_id', $room_for_rent->room_for_rent_id)->first();
        $move_invoice_2 = RentBill::where('ref_type_id', 2)->where('ref_room_for_rent_id', $room_for_rent->room_for_rent_id)->first();
        $move_invoice_type_4 = RentBill::where('ref_type_id', 4)->where('ref_room_for_rent_id', $room_for_rent->room_for_rent_id)->first();
        $move_invoice_5 = RentBill::where('ref_type_id', 1)->where('ref_room_for_rent_id', $room_for_rent->room_for_rent_id)->first();
        $move_contract = Contract::where('ref_room_id', $id)->orderBy('id','desc')->first();
        $data['move_contract'] = $move_contract;
        if(@$move_invoice_7){
            $data['move_expenses'] = AdditionalCosts::where('ref_rent_bill_id', $id)->get();
            $data['move_invoice_7'] = $move_invoice_7;
        }
        
            $data['move_bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['move_invoice_2'] = $move_invoice_2;
        $data['move_invoice_5'] = $move_invoice_5;
        $data['move_invoice_type_4'] = $move_invoice_type_4;
        
        return view('room/view', $data);
    }
//// เพิ่มผู้เช่า
    public function get_form_add_renter($room_id, $room_for_rent_id = null)
    {
        $data['page_url'] = 'room';
        if(@$room_for_rent_id){
            // return $room_for_rent_id;
            $room_for_rent = RoomForRents::find($room_for_rent_id);
            $data['renter_edit'] = $room_for_rent;
        }
        $room = Room::find($room_id);
        $province = Province::get();
        $district = District::get();
        $subdistrict = Subdistrict::get();

        $data['room'] = $room;
        $data['province'] = $province;
        $data['district'] = $district;
        $data['subdistrict'] = $subdistrict;

        return view('room/add-renter', $data);
    }
    
//// ยกเลิกการจอง
    public function delete_reserve(Request $request, $occupancy_id)
    {
        DB::beginTransaction();

        try{
            // $occupancy = Occupancy::find($occupancy_id);
            // $occupancy->status = 3;
            // $occupancy->save();
            
            // $occupancy_other = Occupancy::where('ref_room_id', $occupancy->ref_room_id)->whereIn('status', [1,2])->where('id', '!=', $occupancy_id)->first();
            // if(!$occupancy_other){ // ถ้าไม่พบ occupancy ที่จอง หรือ มีผู้พักอาศัย
                $vacated_rooms = Room::where('occupancy_id', $occupancy_id)->get();
                $room = Room::where('occupancy_id', $occupancy_id)->update(['status' => 0]);
                foreach($vacated_rooms as $vacated_room){
                    $vacated_room->resetFineToDefault(); // ห้องกลับมาว่าง (ยกเลิกการจอง) → ค่าปรับเป็นค่าเริ่มต้น
                }
                $room = RoomForRents::where('occupancy_id', $occupancy_id)->update(['status' => 0]);
                $booking = Booking::where('occupancy_id', $occupancy_id)->update(['status_cancel' => 1]);
                
                // $room_for_rent = RoomForRents::where('occupancy_id', $occupancy_id)->get();
                // RoomForRents::where('occupancy_id', $occupancy_id)->delete();
                // foreach($room_for_rent as $room_for_rent){
                //     RentBill::where('ref_room_for_rent_id', $room_for_rent->id)->delete();
                // }
            // }
            
            DB::commit();

            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }

//// จองซ้อน (จองล่วงหน้า) — ดึง booking ที่ยัง active เท่านั้น ใช้ร่วมกันทั้งฟอร์ม/บันทึก/ยกเลิก
    private function find_active_advance_booking($room_for_rent_id)
    {
        return RoomForRents::where('id', $room_for_rent_id)
                            ->where('is_advance_booking', 1)
                            ->where('status', 1)
                            ->first();
    }

//// ฟอร์มแก้ไขข้อมูลการจองซ้อน
    public function advance_booking_form($room_for_rent_id)
    {
        $booking = $this->find_active_advance_booking($room_for_rent_id);
        if(!$booking){
            return response()->json(['status' => false, 'message' => 'ไม่พบข้อมูลการจองซ้อน (อาจถูกยกเลิก หรือเลื่อนเป็นผู้เช่าปัจจุบันไปแล้ว)'], 404);
        }

        $renter = Renter::find($booking->ref_renter_id);

        $data['page_url'] = 'room';
        $data['booking'] = $booking;
        $data['renter'] = $renter;
        $data['room'] = Room::find($booking->ref_room_id);
        // วันหมดสัญญาของผู้เช่าปัจจุบัน (แสดงเทียบกับวันที่เข้าพักของผู้จองล่วงหน้า)
        $data['current_contract_end'] = null;
        if ($data['room']) {
            $current_contract = Contract::where('ref_room_id', $data['room']->id)
                                        ->where('occupancy_id', $data['room']->occupancy_id)
                                        ->orderBy('id', 'desc')
                                        ->first();
            if ($current_contract && $current_contract->contract_date && $current_contract->period) {
                $data['current_contract_end'] = Carbon::parse($current_contract->contract_date)->addMonths((int) $current_contract->period);
            }
        }
        $data['province'] = Province::get();
        // ส่งเฉพาะอำเภอ/ตำบลของค่าที่เลือกไว้ (ที่เหลือโหลดผ่าน /get-districts, /get-subdistricts ตอนเปลี่ยนจังหวัด)
        // ถ้าส่งทั้งประเทศ จะได้ตำบลหลักพัน option ทำให้ modal หนักโดยไม่จำเป็น
        $data['district'] = $renter && $renter->ref_province_id
                                ? District::where('province_id', $renter->ref_province_id)->get()
                                : collect();
        $data['subdistrict'] = $renter && $renter->ref_district_id
                                ? Subdistrict::where('district_id', $renter->ref_district_id)->get()
                                : collect();

        return view('room/advance-booking-edit', $data);
    }

//// บันทึกการแก้ไขข้อมูลการจองซ้อน (ข้อมูลผู้จอง + ที่อยู่ + วันที่เข้าพัก)
    public function advance_booking_update(Request $request, $room_for_rent_id)
    {
        $request->validate([
            'prefix'         => 'nullable|string|max:50',
            'name'           => 'required|string|max:255',
            'surname'        => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'id_card_number' => 'required|string|max:13',
            'address'        => 'nullable|string|max:500',
            'zipcode'        => 'nullable|string|max:10',
            'date_stay'      => 'required|date_format:d/m/Y',
            'booking_date'   => 'nullable|date_format:d/m/Y',
        ], [
            'booking_date.date_format' => 'รูปแบบวันที่จองต้องเป็น วัน/เดือน/ปี',
            'name.required'           => 'กรุณากรอกชื่อผู้จอง',
            'id_card_number.required' => 'กรุณากรอกเลขบัตรประชาชน/Passport',
            'id_card_number.max'      => 'เลขบัตรประชาชน/Passport ต้องไม่เกิน 13 หลัก',
            'date_stay.required'      => 'กรุณาระบุวันที่เข้าพัก',
            'date_stay.date_format'   => 'รูปแบบวันที่เข้าพักต้องเป็น วัน/เดือน/ปี',
        ]);

        DB::beginTransaction();
        try{
            $booking = $this->find_active_advance_booking($room_for_rent_id);
            if(!$booking){
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'ไม่พบข้อมูลการจองซ้อน (อาจถูกยกเลิก หรือเลื่อนเป็นผู้เช่าปัจจุบันไปแล้ว)'], 404);
            }

            $renter = Renter::find($booking->ref_renter_id);
            if(!$renter){
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'ไม่พบข้อมูลผู้จองที่ผูกกับการจองนี้'], 404);
            }

            $renter->prefix              =  $request->prefix;
            $renter->name                =  $request->name;
            $renter->surname             =  $request->surname;
            $renter->phone               =  $request->phone;
            $renter->id_card_number      =  $request->id_card_number;
            $renter->address             =  $request->address;
            $renter->ref_province_id     =  $request->ref_province_id;
            $renter->ref_district_id     =  $request->ref_district_id;
            $renter->ref_subdistrict_id  =  $request->ref_subdistrict_id;
            $renter->zipcode             =  $request->zipcode;
            if ($request->filled('booking_date')) {
                $renter->booking_date    =  Carbon::createFromFormat('d/m/Y', $request->booking_date)->format('Y-m-d');
            }
            $renter->save();

            // date_stay เก็บเป็น Y-m-d ตามเดิม (ฟอร์มรับเป็น d/m/Y)
            $booking->date_stay = Carbon::createFromFormat('d/m/Y', $request->date_stay)->format('Y-m-d');
            $booking->save();

            DB::commit();
            return response()->json(['status' => true]);
        } catch (\Throwable $err) {
            // จับ Throwable ไม่ใช่แค่ QueryException เพื่อไม่ให้ error อื่น (เช่น parse วันที่) หลุดเป็น 500 ที่ไม่ rollback
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'บันทึกไม่สำเร็จ: '.$err->getMessage()], 500);
        }
    }

//// ยกเลิกการจองซ้อน
//// หมายเหตุ: ใช้ delete_reserve ร่วมไม่ได้ เพราะตัวนั้นสั่ง Room.status = 0 (ทำให้ห้องกลายเป็นว่าง)
//// แต่ห้องที่มีจองซ้อนยังมีผู้เช่าเดิมอยู่ จึงต้องปิดเฉพาะ booking ใบนี้ ห้ามแตะสถานะ/occupancy ของห้อง
    public function advance_booking_cancel(Request $request, $room_for_rent_id)
    {
        DB::beginTransaction();
        try{
            $booking = $this->find_active_advance_booking($room_for_rent_id);
            if(!$booking){
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'ไม่พบข้อมูลการจองซ้อน (อาจถูกยกเลิก หรือเลื่อนเป็นผู้เช่าปัจจุบันไปแล้ว)'], 404);
            }

            $booking->status = 0; // ปิดเฉพาะ booking จองล่วงหน้าใบนี้
            $booking->save();

            // ปิดใบจองที่ผูกกับ occupancy เดียวกัน (ถ้ามี) — พฤติกรรมเดียวกับ delete_reserve
            Booking::where('occupancy_id', $booking->occupancy_id)->update(['status_cancel' => 1]);

            DB::commit();
            return response()->json(['status' => true]);
        } catch (\Throwable $err) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'ยกเลิกไม่สำเร็จ: '.$err->getMessage()], 500);
        }
    }

//// รายการทรัพย์สิน
    public function get_asset($room_id, $asset_id)
    {
        DB::beginTransaction();
        $data['page_url'] = 'room';

        $room_has_asset = RoomHasAsset::where('ref_room_id', $room_id)->where('ref_asset_id', $asset_id)->first();
        if($room_has_asset){

            $data['room_has_asset'] = $room_has_asset;

        }else{
            $insert = new RoomHasAsset();
            $insert->ref_room_id = $room_id;
            $insert->ref_asset_id = $asset_id;
            $insert->status = 0;
            $insert->condition = 1;
            $insert->image_name = "";
            $insert->remark = "";
            $insert->save();

            $data['room_has_asset'] = $insert;

            DB::commit();
        }
        
        return view('room/room-asset-form', $data);
    }

//// ย้ายออก
    public function get_invoice_move_out($contract_id){
        $move_invoice_type_7 = RentBill::where('ref_contract_id', $contract_id)->where('ref_type_id', 7)->first(); // invoice ย้ายออก
        // return $move_invoice_type_7->total_amount;
        // return $move_invoice_type_7->payment_list;
    }
//// แท็บ -ย้ายออก
    public function get_move_out($id)
    {
        DB::beginTransaction();
        $room = Room::find($id);
        $data['room'] = $room;
        if(in_array($room->status, [0,1])){
            return '<div class="text-center mx-4 text-muted">
                        <i class="ti ti-file-x" style="font-size: 60px;"></i>
                        <h5 class="mt-2">ไม่พบข้อมูล</h5>
                    </div>';
        }
        if($room->status == 2){
            $contract = Contract::where('ref_room_id', $id)->orderBy('id','DESC')->first();
            $data['contract'] = $contract;
        }

        $move_invoice_type_7 = RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 7)->first(); // invoice ย้ายออก

        $room_for_rent = RoomForRents::leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                                    ->where('room_for_rents.ref_room_id', $id)
                                                    ->where('room_for_rents.is_advance_booking', 0) // ย้ายออก = ผู้เช่าปัจจุบันเท่านั้น ไม่ใช่ผู้จองล่วงหน้า
                                                    ->select('room_for_rents.*','room_for_rents.id as room_for_rent_id', 'renters.*', 'renters.id as renter_id', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                                    ->orderBy('room_for_rents.created_at', 'desc') // หรือใช้ 'id' ตามที่ต้องการ
                                                    ->first();

        $receipt_1 = Receipt::where('ref_contract_id', $contract->id)->where('ref_type_id', 1)->orderBy('id','DESC')->where('paid_on_checkout', 1)->latest()->get();
        $data['receipt_1'] = $receipt_1;

        $data['renter'] = Renter::leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                                    ->where('room_for_rents.ref_room_id', $id)
                                    ->where('room_for_rents.is_advance_booking', 0) // ไม่รวมผู้จองล่วงหน้าในรายการผู้เช่าที่จะย้ายออก
                                    ->select('renters.*')
                                    ->orderBy('room_for_rents.id',"DESC")
                                    ->get();

        $data['asset'] = Asset::with(['room_has_asset' => function ($query) use ($id) { // ดึงข้อมูล รายการทรัพย์สิน
                                        $query->where('ref_room_id', $id); // with โดยแค่อันที่ห้องนี้มี
                                    }])->whereIn('id',[1,2])->get();

        $move_invoice_7 = RentBill::where('ref_status_id', 7)->where('ref_type_id', 1)->where('ref_contract_id', $contract->id)->get(); // บิลค่าเช่า ที่ค้างชำระ
        $move_invoice_6 = RentBill::where('ref_type_id', 6)->where('ref_contract_id', $contract->id)->latest()->first(); // เงินประกัน

        // ต้นแบบสำหรับสร้างบิลย้ายออก/เงินประกัน = บิลแรกเข้า (type 2)
        // ผู้เช่าที่ import จาก Excel ไม่มีบิลแรกเข้า → ใช้บิลแรกของสัญญาแทน, ไม่มีบิลเลย → สร้างจากสัญญา/ผู้เช่าปัจจุบัน
        $move_in_bill = RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 2)->first();
        $rentbill = $move_in_bill
                    ?? RentBill::where('ref_contract_id', $contract->id)->orderBy('id')->first()
                    ?? (object) [
                        'ref_room_for_rent_id' => $room_for_rent->room_for_rent_id ?? null,
                        'month'                => date('m'),
                        'year'                 => date('Y'),
                        'electricity_unit'     => 0,
                        'electricity_amount'   => 0,
                        'water_unit'           => 0,
                        'water_amount'         => 0,
                        'invoice_number'       => null,
                        'ref_room_id'          => $id,
                        'ref_contract_id'      => $contract->id,
                        'ref_user_id'          => Auth::id(),
                    ];

        if(!$move_invoice_type_7){

                $insert = new RentBill;
                $insert->ref_room_for_rent_id  = $rentbill->ref_room_for_rent_id;
                $insert->month  = $rentbill->month;
                $insert->year  = $rentbill->year;
                $insert->electricity_unit  = $rentbill->electricity_unit;
                $insert->electricity_amount  = $rentbill->electricity_amount;
                $insert->water_unit  = $rentbill->water_unit;
                $insert->water_amount  = $rentbill->water_amount;
                $insert->invoice_number  = $rentbill->invoice_number;
                $insert->ref_room_id = $rentbill->ref_room_id;
                $insert->ref_contract_id = $rentbill->ref_contract_id;
                $insert->ref_status_id = 5;
                $insert->ref_type_id = 7;
                $insert->ref_user_id = $rentbill->ref_user_id;
                $insert->save();
            
            $move_invoice_type_7 = RentBill::where('ref_contract_id', $contract->id)->where('ref_type_id', 7)->first(); // invoice ย้ายออก

        }

        if(!$move_invoice_6){

                $insert = new RentBill;
                $insert->ref_room_for_rent_id  = $rentbill->ref_room_for_rent_id;
                $insert->month  = $rentbill->month;
                $insert->year  = $rentbill->year;
                $insert->electricity_unit  = $rentbill->electricity_unit;
                $insert->electricity_amount  = $rentbill->electricity_amount;
                $insert->water_unit  = $rentbill->water_unit;
                $insert->water_amount  = $rentbill->water_amount;
                $insert->invoice_number  = $rentbill->invoice_number;
                $insert->ref_room_id = $rentbill->ref_room_id;
                $insert->ref_contract_id = $rentbill->ref_contract_id;
                $insert->ref_status_id = 5;
                $insert->ref_type_id = 6;
                $insert->ref_user_id = $rentbill->ref_user_id;
                $insert->save();
                // คัดลอกรายการเงินประกันจากบิลแรกเข้าเท่านั้น — บิลต้นแบบอื่นเป็นค่าเช่า ห้ามคัดมาเป็นเงินประกัน
                // คืนเฉพาะ "เงินประกันห้อง" — ค่าคีย์การ์ด/รายการอื่นไม่ใช่เงินประกัน ไม่คืนตอนย้ายออก
                foreach(($move_in_bill ? $move_in_bill->payment_not_discount : []) as $pay){
                    if (PaymentList::isDepositExtra($pay->title)) continue;

                    $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
                    $pay_list->title  =  $pay->title;
                    $pay_list->price  =  $pay->price;
                    $pay_list->ref_payment_id  =  $insert->id;
                    $pay_list->document_type  =  $pay->document_type;
                    $pay_list->save();
                    
                }
            
            $move_invoice_6 = RentBill::where('ref_type_id', 6)->where('ref_contract_id', $contract->id)->latest()->first(); // เงินประกัน

        }
        $this->fillEmptyRefundBill($move_invoice_6, $move_in_bill);

        $receipt_move_out_deducted = Receipt::where('ref_contract_id', $contract->id)->where('payment_channel', 3)->where('ref_type_id', 4)->where('ref_status_id', '!=', 6)->latest()->first(); // ใบเสร็จย้ายออก ชำระ หักจากเงิน (ไม่นับใบเสร็จที่ยกเลิก)

        // คำนวนยอดสรุปการย้ายออก เริ่ม
        $cal = $move_invoice_6->total_amount; // 1. ยอดเงินประกันคืนลูกค้า

        if(@$receipt_move_out_deducted){
            $cal = $cal-($receipt_move_out_deducted->total_amount ?? 0); // 2. เอามาลบยอดใบเสร็จย้ายออก ที่ชำระโดย หักจากเงินประกัน
        }
        foreach($receipt_1 as $row){
            if($row->ref_status_id == 6){ continue; } // ข้ามใบเสร็จที่ยกเลิก ไม่นำมาลบยอดคืนเงินประกัน
            if($row->payment_channel == 3){
                $cal = $cal-($row->total_amount ?? 0); // 3. และลบยอดใบเสร็จค่าเช่าห้อง ที่ชำระโดย หักจากเงินประกัน
            }
        }
        // คำนวนยอดสรุปการย้ายออก จบ

        $data['cal'] = $cal;

        $move_invoice_type_4 = RentBill::where('ref_type_id', 4)->where('ref_room_id', $id)->first(); // ใบเสร็จย้ายออก
        $move_invoice_5 = RentBill::where('ref_type_id', 1)->where('ref_room_for_rent_id', $room_for_rent->room_for_rent_id)->first();
        $move_contract = Contract::find(@$move_invoice_5->ref_contract_id) ?? $contract; // ผู้เช่าที่ยังไม่มีบิลค่าเช่า (เช่น import มา) → ใช้สัญญาล่าสุดของห้อง
        $data['move_contract'] = $move_contract;
        if(@$move_invoice_7){
            $data['move_expenses'] = AdditionalCosts::where('ref_rent_bill_id', $id)->get();
            $data['move_invoice_7'] = $move_invoice_7;
        }

        $meter = Meter::where('ref_room_id', $id)->orderBy('created_at','DESC')->first();
        // บิลผู้เช่าหนี
        $renter = Renter::leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                            ->where('room_for_rents.ref_room_id', $id)
                            ->where('room_for_rents.status', 1)
                            ->where('room_for_rents.is_advance_booking', 0) // ไม่รวม booking จองล่วงหน้าในรายการผู้เช่าปัจจุบัน
                            ->select('renters.*','room_for_rents.id as room_for_rents_id')
                            ->get();

        $renter_ids = $renter->pluck('room_for_rents_id')->toArray();

        $bad_debt_invoice = RentBill::where('ref_type_id', 5)->where('ref_room_id', $id)->whereIn('ref_room_for_rent_id', $renter_ids)->first();
        // บิลผู้เช่าหนี

        $data['bad_debt_invoice'] = $bad_debt_invoice;
        $data['move_bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['meter'] = $meter;
        $data['move_invoice_6'] = $move_invoice_6;
        $data['move_invoice_type_4'] = $move_invoice_type_4;
        $data['move_invoice_5'] = $move_invoice_5;
        $data['room_for_rent'] = $room_for_rent;
        $data['move_invoice_type_7'] = $move_invoice_type_7;
        $data['payment_channel'] = [ 1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'];

        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];
            DB::commit();
        // return view('room/move-out', $data);
        
        $month_thai = [
            "0","มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน",
            "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"
        ];
        
        $data['month_thai'] = $month_thai;

        return [
                    'html' => view('room/move-out', $data)->render(),
                    'invoice_move_out' => $move_invoice_type_4 == null ? 0 : 1
                ];
    }
    // ดึงใบเสร็จย้ายออก
    public function get_move_out_detail_receipt($id)
    {
        // $invoice = RentBill::where('ref_type_id', 4)->where('ref_room_id', $id)->first();
        $contract = Contract::where('ref_room_id', $id)->latest()->first();
        $renter = Renter::leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                            ->where('room_for_rents.ref_room_id', $id)
                            ->where('room_for_rents.status', 1)
                            ->where('room_for_rents.is_advance_booking', 0) // ไม่รวม booking จองล่วงหน้าในรายการผู้เช่าปัจจุบัน
                            ->select('renters.*','room_for_rents.id as room_for_rents_id')
                            ->get();

        $renter_ids = $renter->pluck('room_for_rents_id')->toArray();
        
        $move_invoice_6 = RentBill::with('payment_list')->where('ref_type_id', 6)->where('ref_room_id', $id)->whereIn('ref_room_for_rent_id', $renter_ids)->latest()->first(); // เงินประกัน

        $receipt_1 = Receipt::where('ref_contract_id', $contract->id)->where('ref_type_id', 1)->where('paid_on_checkout', 1)->where('payment_channel', 3)->where('ref_status_id', '!=', 6)->get(); // ใบเสร็จค่าห้องที่ค้างชำระ (ไม่นับใบเสร็จที่ยกเลิก)

        $invoice = RentBill::where('ref_type_id', 4)->where('ref_room_id', $id)->where('ref_contract_id', $contract->id)->first(); // invoice ใบเสร็จย้ายออก
        
        // คำนวนยอดสรุปการย้ายออก เริ่ม
        $cal = $move_invoice_6->total_amount; // 1. ยอดเงินประกันคืนลูกค้า

        // if(@$receipt_1){
            // return $receipt_1->payment_channel;
            if(count($receipt_1) > 0){
                $cal = $cal-($receipt_1->sum('total_amount') ?? 0); // 2. เอามาลบยอดใบเสร็จย้ายออก ที่ชำระโดย หักจากเงินประกัน
            }
        // }

        // if(@$invoice > 0){
        //     if(@count($invoice->receipt) > 0){
        //         // return $invoice->receipt;
                if($invoice){
                    $active_move_out_receipt = $invoice->receipt->where('ref_status_id', '!=', 6)->first(); // ใบเสร็จย้ายออกที่ใช้งาน (ไม่นับที่ยกเลิก)
                    if(@$active_move_out_receipt->payment_channel == 3){
                        $cal = $cal-($active_move_out_receipt->total_amount ?? 0); // 2. เอามาลบยอดใบเสร็จย้ายออก ที่ชำระโดย หักจากเงินประกัน
                    }
                }
        //     }
        // }
        // if(@$receipt_1){
        //     if($receipt_1->payment_channel == 3){
        //         $cal = $cal-($receipt_1->total_amount ?? 0); // 3. และลบยอดใบเสร็จค่าเช่าห้อง ที่ชำระโดย หักจากเงินประกัน
        //     }
        // }
        // คำนวนยอดสรุปการย้ายออก จบ

        if($cal >= 0){
            $html['cal'] = "<span class='text-danger'>
                                ยอดเงินประกันคืนผู้เช่า
                            &nbsp; ".number_format(abs($cal))."&nbsp; บาท</span>";
        }else{
            $html['cal'] = "<span class='text-success'>
                            เก็บเงินผู้เช่าเพิ่ม
                            &nbsp; ".number_format(abs($cal))."&nbsp; บาท</span>";
        }
        if(!$invoice){
            $html["move_out_receipt_bill"] = $this->get_move_out_form_receipt($id)->render();
            return $html;
        }
        $data['invoice'] = $invoice;
        $data['contract'] = $contract;
        // ใบเสร็จย้ายออกที่ใช้งาน (ไม่นับที่ยกเลิก) + ใบที่ถูกยกเลิก (แสดงเป็นพาเนลชมพู)
        $data['receipt'] = Receipt::where('ref_rent_bill_id', $invoice->id)->where('ref_status_id', '!=', 6)->orderBy('id','desc')->first();
        $data['canceled_move_out_receipts'] = Receipt::where('ref_rent_bill_id', $invoice->id)->where('ref_status_id', 6)->orderBy('id','desc')->get();
        $data['amount_receipt_payment_chanel_deposit'] = 1000;
        // if($invoice->receipt_move_out){
        //     $invoice->receipt_move_out->total_amount 
        // }
        $data['move_bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();

        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];

        $html["move_out_receipt_bill"] = view('room/move-out-detail-receipt', $data)->render();
        return $html;
    }
    public function get_move_out_form_receipt($id)
    {
        $data['room'] = Room::find($id);
        $contract = Contract::where('ref_room_id', $id)->latest()->first();
        $renter = Renter::leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                                    ->where('room_for_rents.ref_room_id', $id)
                                    ->where('room_for_rents.status', 1)
                                    ->where('room_for_rents.is_advance_booking', 0) // ไม่รวม booking จองล่วงหน้าในรายการผู้เช่าปัจจุบัน
                                    ->select('renters.*','room_for_rents.id as room_for_rents_id')
                                    ->orderBy('room_for_rents.id', 'asc') // เรียงผู้เช่าก่อนไปหลัง
                                    ->get();
        $renter_ids = $renter->pluck('room_for_rents_id')->toArray();

        $invoice = RentBill::where('ref_type_id', 4)->where('ref_room_id', $id)->where('ref_contract_id', $contract->id)->first();

        // ทรัพย์สินสถานะเสียหาย -> ใช้ pre-fill รายการชำระเงิน (ค่าปรับ) เมื่อยังไม่มี invoice
        $data['damaged_assets'] = RoomHasAsset::with('asset')
                                                ->where('ref_room_id', $id)
                                                ->where('status', '!=', 0)
                                                ->where('condition', 0)
                                                ->get();

        $data['renter'] = $renter;
        $data['contract'] = $contract;
        $data['invoice'] = $invoice;

        return view('room/move-out-form-receipt', $data);
    }

    // ใบเสร็จย้ายออก
    public function move_out_detail_bad_debt_bill($id)
    {
        DB::beginTransaction();
        $renter = Renter::leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                            ->where('room_for_rents.ref_room_id', $id)
                            ->where('room_for_rents.status', 1)
                            ->where('room_for_rents.is_advance_booking', 0) // ไม่รวม booking จองล่วงหน้าในรายการผู้เช่าปัจจุบัน
                            ->select('renters.*','room_for_rents.id as room_for_rents_id')
                            ->get();

        $renter_ids = $renter->pluck('room_for_rents_id')->toArray();

        $move_invoice_6 = RentBill::with('payment_list')->where('ref_type_id', 6)->where('ref_room_id', $id)->whereIn('ref_room_for_rent_id', $renter_ids)->latest()->first(); // เงินประกัน

        $invoice = RentBill::where('ref_type_id', 5)->where('ref_room_id', $id)->whereIn('ref_room_for_rent_id', $renter_ids)->first(); // บิลหนี้สูญ
        
        // $receipt_move_out_deducted = Receipt::where('ref_contract_id', $contract->id)->where('payment_channel', 3)->where('ref_type_id', 4)->latest()->first(); // ใบเสร็จย้ายออก ชำระ หักจากเงิน

        // คำนวนยอดสรุปการย้ายออก เริ่ม
        $cal = $move_invoice_6->total_amount; // 1. ยอดเงินประกันคืนลูกค้า

        if(!$invoice){ // ถ้าไม่มี บิลหนี้สูญ ให้สร้างเลย

            $invoice = new RentBill;
            $invoice->invoice_number =  $this->generateInvoiceCode();
            $invoice->ref_room_id =  $id;
            $invoice->ref_contract_id =  $move_invoice_6->ref_contract_id;
            $invoice->ref_status_id =  5;
            $invoice->ref_type_id =  5; // 5 = บิลหนี้สูญ
            $invoice->ref_user_id =  Auth::id();
            $invoice->ref_room_for_rent_id  =  $renter_ids[0];
            $invoice->month  =  date('m');
            $invoice->year  =  date('Y');
            $invoice->name  =  $move_invoice_6->room_for_rent->renter->fullName();
            $invoice->address  =  $move_invoice_6->room_for_rent->renter->fullThaiAddress();
            $invoice->phone  =  $move_invoice_6->room_for_rent->renter->phone;
            $invoice->id_card_number  =  $move_invoice_6->room_for_rent->renter->id_card_number;
            $invoice->remark  =  $move_invoice_6->room_for_rent->renter->remark;
            $invoice->save();
        }
            //// เริ่ม เช็คว่ามี บิลค่าเช่า ที่ค้างชำระไหม — รองรับหลายบิล/หลายเดือน
            $invoice_rent_rooms = RentBill::where('ref_type_id', 1)->where('ref_status_id', 7)->where('ref_room_id', $id)->whereIn('ref_room_for_rent_id', $renter_ids)->get();

            foreach ($invoice_rent_rooms as $invoice_rent_room) {
                $title = "ค่าเช่าห้อง ".$invoice->room->name." เดือน $invoice_rent_room->month/$invoice_rent_room->year";

                // กัน duplicate โดย match title (มี month/year อยู่ในนั้น)
                $pml = PaymentList::where('ref_payment_id', $invoice->id)
                                    ->where('document_type', 1)
                                    ->where('bad_debt_rent_status', 1)
                                    ->where('title', $title)
                                    ->first();
                if(!$pml){
                    $pay_list = new PaymentList; // สร้างรายการ ค่าห้องของบิลเดือนนี้
                    $pay_list->title  =  $title;
                    $pay_list->price  =  $invoice_rent_room->total_amount;
                    $pay_list->ref_payment_id  =  $invoice->id;
                    $pay_list->document_type  =  1;
                    $pay_list->bad_debt_rent_status  =  1; // 1 = รายการที่เป็นค่าเช่าค้างชำระ
                    $pay_list->save();
                }
            }
            DB::commit();
            //// เช็คว่ามี บิลค่าเช่า ที่ค้างชำระไหม /// จบ

            $cal = $cal-($invoice->total_amount ?? 0); // 2. เอามาลบยอดใบเสร็จย้ายออก ที่ชำระโดย หักจากเงินประกัน

        // if(@$receipt_1){
        //     if($receipt_1->payment_channel == 3){
        //         $cal = $cal-($receipt_1->total_amount ?? 0); // 3. และลบยอดใบเสร็จค่าเช่าห้อง ที่ชำระโดย หักจากเงินประกัน
        //     }
        // }
        // คำนวนยอดสรุปการย้ายออก จบ

        if($cal >= 0){
            $html['cal'] = "<span class='text-success'>
                                หอพักได้รับเงินประกัน
                            &nbsp; ".number_format(abs($cal))."&nbsp; บาท</span>";
        }else{
            $html['cal'] = "<span class='text-danger'>
                            หนี้สูญ
                            &nbsp; ".number_format(abs($cal))."&nbsp; บาท</span>";
        }

        if(!$invoice){
            $html["bad_debt_bill"] = $this->move_out_form_bad_debt_bill($id)->render();
            return $html;

        }

        $data['invoice'] = $invoice;
        $data['receipt'] = $invoice->receipt_move_out ?? null;
        $data['amount_receipt_payment_chanel_deposit'] = 1000;
        // if($invoice->receipt_move_out){
        //     $invoice->receipt_move_out->total_amount 
        // }
        $data['move_bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();

        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];

        $html["bad_debt_bill"] = view('room/move-out-detail-bad-debt-bill', $data)->render();
        return $html;
    }
    public function move_out_form_bad_debt_bill($id)
    {
        $room = Room::find($id);
        $data['room'] = $room;
        $renter = Renter::leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                                    ->where('room_for_rents.ref_room_id', $id)
                                    ->where('room_for_rents.status', 1)
                                    ->where('room_for_rents.is_advance_booking', 0) // ไม่รวม booking จองล่วงหน้าในรายการผู้เช่าปัจจุบัน
                                    ->select('renters.*','room_for_rents.id as room_for_rents_id')
                                    ->orderBy('room_for_rents.id', 'asc') // เรียงผู้เช่าก่อนไปหลัง
                                    ->get();
        $renter_ids = $renter->pluck('room_for_rents_id')->toArray();

        $invoice = RentBill::where('ref_type_id', 5)->where('ref_room_id', $id)->whereIn('ref_room_for_rent_id', $renter_ids)->first();
        $invoice_rent_room = RentBill::where('ref_type_id', 1)->where('ref_status_id', 7)->where('ref_room_id', $id)->whereIn('ref_room_for_rent_id', $renter_ids)->first();

        $data['renter'] = $renter;
        $data['invoice'] = $invoice;
        $data['invoice_rent_room'] = $invoice_rent_room;

        return view('room/move-out-form-bad-debt-bill', $data);
    }

//// Update รายการทรัพย์สิน
    public function update_asset(Request $request)
    {
        DB::beginTransaction();
        try{
            $r_h_a = RoomHasAsset::find($request->id);
            $r_h_a->status  =  $request->status;
            $r_h_a->condition  =  $request->condition;
            $r_h_a->remark  =  $request->remark;
            if($request->file('image_name')){
                // return 123;
                    $request->validate([
                        'image_name' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                    ],[
                        'image_name.required' => 'กรุณาเลือกรูปภาพ',
                        'image_name.image' => 'ไฟล์ที่เลือกต้องเป็นรูปภาพเท่านั้น',
                        'image_name.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: jpeg, png, jpg, gif หรือ webp',
                        'image_name.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
                    ]);
                $file = $request->file('image_name');
                $nameExtension = $file->getClientOriginalName();
                $extension = pathinfo($nameExtension, PATHINFO_EXTENSION);
                $img_name = pathinfo($nameExtension, PATHINFO_FILENAME);
                $path = "upload/asset/";
                $image_name = $img_name.rand().'.'.$extension;
                $r_h_a->image_name = $image_name;
            }
            
            $r_h_a->save();

            DB::commit();
            
            if(@$file) {
                @unlink("$path/$lastImage");
                $file->move($path, $image_name);
            }
            
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
//// Update รายการทรัพย์สิน ก่อนย้ายออก
    public function asset_upload_image_move_out(Request $request)
    {
        DB::beginTransaction();
        try{
            $r_h_a = RoomHasAsset::find($request->id);
            if($request->file('image_move_out')){
                // return 123;
                    $request->validate([
                        'image_move_out' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                    ],[
                        'image_move_out.required' => 'กรุณาเลือกรูปภาพ',
                        'image_move_out.image' => 'ไฟล์ที่เลือกต้องเป็นรูปภาพเท่านั้น',
                        'image_move_out.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: jpeg, png, jpg, gif หรือ webp',
                        'image_move_out.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
                    ]);
                $file = $request->file('image_move_out');
                $nameExtension = $file->getClientOriginalName();
                $extension = pathinfo($nameExtension, PATHINFO_EXTENSION);
                $img_name = pathinfo($nameExtension, PATHINFO_FILENAME);
                $path = "upload/asset/";
                $image_move_out = $img_name.rand().'.'.$extension;
                //////////////
                $r_h_a->image_move_out = $image_move_out;
                //////////////
            }
            
            $r_h_a->save();

            $button = "<button class='btn btn-xs btn-label-info waves-effect text-black px-2'
                    onclick=\"showImage('" . asset('upload/asset/' . $r_h_a->image_move_out) . "')\">
                    <i class='ti ti-photo me-1'></i> ภาพก่อนย้ายออก
                </button>";

            DB::commit();
            
            if(@$file) {
                @unlink("$path/$lastImage");
                $file->move($path, $image_move_out);
            }
            return response()->json([
                'success' => true,
                'message' => 'บันทึกเรียบร้อยแล้ว',
                'button' => $button
            ]);
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
    
    /**
     * บิลคืนเงินประกัน (type 6) ที่ถูกสร้างตอนเปิดหน้าย้ายออก "ก่อน" มีบิลค่าประกัน (type 2) จะไม่มีรายการ
     * และไม่ถูกเติมอีกเพราะบิลมีอยู่แล้ว → ถ้ายังว่าง + ยังไม่ออกใบเสร็จคืนเงิน + ตอนนี้มีบิลค่าประกันแล้ว ให้คัดลอกรายการ "เงินประกันห้อง" มาใส่
     */
    private function fillEmptyRefundBill($refund_bill, $move_in_bill)
    {
        if (!$refund_bill || !$move_in_bill) return;
        if (PaymentList::where('ref_payment_id', $refund_bill->id)->where('document_type', 1)->exists()) return;
        if (Receipt::where('ref_contract_id', $refund_bill->ref_contract_id)->where('ref_type_id', 6)->where('ref_status_id', '!=', 6)->exists()) return;

        foreach ($move_in_bill->payment_not_discount as $pay) {
            if (PaymentList::isDepositExtra($pay->title)) continue; // คืนเฉพาะเงินประกันห้อง

            $pay_list = new PaymentList;
            $pay_list->title          = $pay->title;
            $pay_list->price          = $pay->price;
            $pay_list->ref_payment_id = $refund_bill->id;
            $pay_list->document_type  = $pay->document_type;
            $pay_list->save();
        }
        $refund_bill->unsetRelation('payment_list');
    }

    // form ชำระค่าประกัน
    public function get_deposit(Request $request)
    {
        $data['page_url'] = 'room';
        $contract = Contract::leftJoin('renters', 'contracts.ref_renter_id', '=', 'renters.id')
                                ->leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                                ->where('contracts.id', $request->contract_id)
                                ->select('contracts.*', 'renters.*', 'room_for_rents.deposit', 'room_for_rents.payment_received_date','contracts.id as contract_id','renters.id as renter_id', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                ->orderBy('contracts.created_at', 'desc') // หรือใช้ 'id' ตามที่ต้องการ
                                ->first();
                                
        // return $receipt_reservation = Receipt::where('receipt_number', $contract->receipt_no)->where('ref_type_id', 3)->first(); // ใบเสร็จค่าจองห้อง
        $receipt_security_deposit = Receipt::where('ref_contract_id', $contract->contract_id)->where('ref_type_id', 2)->where('ref_status_id', '!=', 6)->get();  // ใบเสร็จค่าประกันทั้งหมด (ไม่รวมที่ยกเลิก)
        
        $data['rent_bill'] = RentBill::find($request->rent_bill_id);
        // return $data['rent_bill']->payment_list;
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['contract'] = $contract;
        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];
        // $data['receipt_reservation'] = $receipt_reservation;
        $data['receipt_security_deposit'] = $receipt_security_deposit;
        // if($receipt_reservation){

        // }
        // return $contract->security_deposit;
        // ยอดค้าง = ยอดคงเหลือรวมของรายการในบิล (ไม่นับแถวที่ "เพิ่มรายการ" เองตอนชำระ ซึ่งเป็นค่าใช้จ่ายเพิ่ม)
        $data['receipt_amount'] = collect($data['rent_bill']->depositItemBreakdown())->sum('remaining');

        return view('room/room-deposit-form', $data);
    }

    // เปิด form ชำระค่าจอง
    public function get_reservation(Request $request)
    {
        $data['page_url'] = 'room';
        $data['rent_bill'] = RentBill::leftJoin('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                ->leftJoin('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
                                ->leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                ->where('rent_bills.id', $request->rent_bill_id)
                                ->select('rent_bills.*','rooms.name as room_name','rent_bills.id as rent_bill_id', 'renters.*', 'room_for_rents.ref_room_id', 'room_for_rents.deposit', 'room_for_rents.payment_received_date','rent_bills.id as rent_bill_id','renters.id as renter_id', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                ->orderBy('rent_bills.created_at', 'desc') // หรือใช้ 'id' ตามที่ต้องการ
                                ->first();
                                
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        
        return view('room/room-reservation-form', $data);
    }
    //// ชำระค่าจองหลายห้อง
    public function get_room_rental_reservation($id)
    {
        $data['page_url'] = 'room';
        // $reservation_room_has = Contract::where('ref_renter_id', $id)->groupBy('ref_room_id')->get('ref_room_id')->toArray();
        $data['rent_bill_s'] = RentBill::leftJoin('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                        ->leftJoin('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
                                        ->leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                        ->where('renters.id', $id)
                                        ->where('rent_bills.ref_status_id', 7)
                                        ->where('rent_bills.ref_type_id', 3)
                                        ->select('rent_bills.*','rooms.name as room_name','room_for_rents.ref_room_id', 
                                                'room_for_rents.deposit','room_for_rents.ref_renter_id', 'room_for_rents.payment_received_date','renters.id_card_number', 'renters.phone',
                                                DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                        ->orderBy('rooms.name')
                                        ->get();
                                
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        
        return view('room/room-rental-reservation', $data);
    }
//// ดึงห้อง ย้ายออกหลายห้อง
    public function get_room_move_out(Request $request, $renter_id)
    {
        DB::beginTransaction();

        $data['page_url'] = 'room';
        $data['renter_id'] = $renter_id;
        $room = Room::whereHas('room_for_rent_s', function ($query) use ($renter_id) {
                    $query->where('ref_renter_id', $renter_id);
                });
        if($request->delete_move_out_rooms){
            $room = $room->whereNotIn('id', $request->delete_move_out_rooms);
        }
        $room = $room->where('status', 2)
                ->get();

        $calculate = 0;

        foreach($room as $row){
            // if(!$row['move_invoice_4']){
            //     continue;
            // }
            // return $row['move_invoice_4'];
            $move_invoice_type_7 = RentBill::where('ref_contract_id', $row->contract->id)->where('ref_type_id', 7)->first(); // invoice ย้ายออก
            
            $move_invoice_6 = RentBill::with('payment_list')->where('ref_type_id', 6)->where('ref_contract_id', $row->contract->id)->latest()->first(); // เงินประกัน
            
            if(!$move_invoice_type_7){

                    $rentbill = RentBill::where('ref_contract_id', $row->contract->id)->where('ref_type_id', 2)->first();
                    $insert = new RentBill;
                    $insert->ref_room_for_rent_id  = $rentbill->ref_room_for_rent_id;
                    $insert->month  = $rentbill->month;
                    $insert->year  = $rentbill->year;
                    $insert->electricity_unit  = $rentbill->electricity_unit;
                    $insert->electricity_amount  = $rentbill->electricity_amount;
                    $insert->water_unit  = $rentbill->water_unit;
                    $insert->water_amount  = $rentbill->water_amount;
                    $insert->invoice_number  = $rentbill->invoice_number;
                    $insert->ref_room_id = $rentbill->ref_room_id;
                    $insert->ref_contract_id = $rentbill->ref_contract_id;
                    $insert->ref_status_id = 5;
                    $insert->ref_type_id = 7;
                    $insert->ref_user_id = $rentbill->ref_user_id;
                    $insert->save();
                
                $move_invoice_type_7 = RentBill::where('ref_contract_id', $row->contract->id)->where('ref_type_id', 7)->first(); // invoice ย้ายออก

            }

            if(!$move_invoice_6){

                $rentbill = RentBill::where('ref_contract_id', $row->contract->id)->where('ref_type_id', 2)->first();
                    $insert = new RentBill;
                    $insert->ref_room_for_rent_id  = $rentbill->ref_room_for_rent_id;
                    $insert->month  = $rentbill->month;
                    $insert->year  = $rentbill->year;
                    $insert->electricity_unit  = $rentbill->electricity_unit;
                    $insert->electricity_amount  = $rentbill->electricity_amount;
                    $insert->water_unit  = $rentbill->water_unit;
                    $insert->water_amount  = $rentbill->water_amount;
                    $insert->invoice_number  = $rentbill->invoice_number;
                    $insert->ref_room_id = $rentbill->ref_room_id;
                    $insert->ref_contract_id = $rentbill->ref_contract_id;
                    $insert->ref_status_id = 5;
                    $insert->ref_type_id = 6;
                    $insert->ref_user_id = $rentbill->ref_user_id;
                    $insert->save();
                    foreach($rentbill->payment_not_discount as $pay){
                        if (PaymentList::isDepositExtra($pay->title)) continue; // คืนเฉพาะเงินประกันห้อง (ค่าคีย์การ์ด/รายการอื่นไม่คืน)

                        $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
                        $pay_list->title  =  $pay->title;
                        $pay_list->price  =  $pay->price;
                        $pay_list->ref_payment_id  =  $insert->id;
                        $pay_list->document_type  =  $pay->document_type;
                        $pay_list->save();
                        
                    }
                
                $move_invoice_6 = RentBill::where('ref_type_id', 6)->where('ref_contract_id', $row->contract->id)->latest()->first(); // เงินประกัน

            }
            $this->fillEmptyRefundBill($move_invoice_6, RentBill::where('ref_contract_id', $row->contract->id)->where('ref_type_id', 2)->first());

            $calculate += $move_invoice_6->total_amount ?? 0;

            $move_invoice_4 = RentBill::where('ref_type_id', 4)->where('ref_room_id', $row->id)->where('ref_contract_id', $row->contract->id)->first();
            if($move_invoice_4){
                $move_receipt_4 = Receipt::where('ref_rent_bill_id', $move_invoice_4->id)->where('payment_channel', 3)->first();
                $calculate -= $move_receipt_4->total_amount ?? 0;
            }

            $move_invoice_paid_1 = RentBill::where('ref_type_id', 1)->where('ref_room_id', $row->id)->where('ref_contract_id', $row->contract->id)->where('paid_on_checkout', 1)->first();
            $move_invoice_1 = RentBill::where('ref_type_id', 1)->whereNotIn('ref_status_id', [3,5])->where('ref_room_id', $row->id)->where('ref_contract_id', $row->contract->id)->first();
            
            // return $move_invoice_1->receipt[0]->payment_list;
            if($move_invoice_paid_1){
                $move_receipt_1 = Receipt::where('ref_rent_bill_id', $move_invoice_paid_1->id)->where('payment_channel', 3)->first();
                $calculate -= $move_receipt_1->total_amount ?? 0;
            }
            // if(count($move_invoice_4->receipt ?? []) > 0){
            //     return $move_invoice_4->receipt;
            // }
            // return $move_invoice_4;
            

            $row['move_invoice_paid_1'] = $move_invoice_paid_1;
            $row['move_invoice_1'] = $move_invoice_1;
            $row['move_invoice_4'] = $move_invoice_4;
            $row['move_invoice_6'] = $move_invoice_6;
            $row['move_invoice_type_7'] = $move_invoice_type_7;
        }
        DB::commit();
        $data['room'] = $room;
        $data['calculate'] = $calculate;
        $data['payment_channel'] = [ 1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'];

        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];
        // $data['move_invoice_type_7'] = $move_invoice_type_7;
        // $data['move_invoice_6'] = $move_invoice_6;
        // // $reservation_room_has = Contract::where('ref_renter_id', $id)->groupBy('ref_room_id')->get('ref_room_id')->toArray();
        // $data['rent_bill_s'] = RentBill::leftJoin('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
        //                                 ->leftJoin('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
        //                                 ->leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
        //                                 ->where('renters.id', $id)
        //                                 // ->where('rent_bills.ref_status_id', 7)
        //                                 ->where('rent_bills.ref_type_id', 4)
        //                                 ->select('rent_bills.*','rooms.name as room_name','room_for_rents.ref_room_id', 
        //                                         'room_for_rents.deposit','room_for_rents.ref_renter_id', 'room_for_rents.payment_received_date','renters.id_card_number', 'renters.phone',
        //                                         DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
        //                                 ->orderBy('rooms.name')
        //                                 ->get();
                                
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        
        return view('room/room-move-out', $data);
    }
////////////////////////////////////////////////////////////////////////////////////////////////////////////
//    room/receipt ชำระ ค่าจอง, ค่าประกัน
    public function insert_receipt(Request $request)
    {
        DB::beginTransaction();
        // return 1;
        // return $request->payment_date2;
        // return 456;
        try{

            $image_name = "";
            if($request->payment_channel == 1){
                $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
            }else{
                $payment_date = Carbon::createFromFormat('d/m/Y', trim($request->payment_date))->format('Y-m-d');
                
                if($request->file('evidence_of_money_transfer')){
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
            }
            $receipt = new Receipt;
            $receipt->receipt_number =  $this->generateReceiptCode();
            $receipt->ref_room_id  =  $request->ref_room_id;
            $receipt->ref_rent_bill_id  =  $request->ref_rent_bill_id;
            $receipt->ref_contract_id  =  $request->ref_contract_id;
            $receipt->ref_renter_id  =  $request->ref_renter_id;
            $receipt->payment_format  =  $request->payment_format; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน
            $receipt->payment_channel  =  $request->payment_channel;
            $receipt->ref_bank_id  =  $request->ref_bank_id;
            $receipt->transfer_time  =  $request->transfer_time;
            $receipt->payment_date  =  $payment_date;
            $receipt->amount  =  $request->amount;
            $receipt->ref_type_id  =  $request->ref_type_id;
            $receipt->ref_status_id  =  2;
            $receipt->evidence_of_money_transfer  =  $image_name;
            $receipt->ref_user_id =  Auth::id();
            $receipt->save();
            
            foreach($request->payment_list['title'] as $key => $payment_list_title){
                // ยอด 0/ว่าง = ไม่ชำระรายการนี้ในใบเสร็จนี้ → ไม่สร้างรายการในใบเสร็จ
                if ((float) ($request->payment_list['price'][$key] ?? 0) <= 0) continue;
                $payment_list_id = $request->payment_list['id'][$key] ?? null; // แถวที่เพิ่มใหม่อาจไม่มี id
                if($payment_list_id === "installment_payment"){
                    PaymentList::where('installment_payment', 1)
                                ->where('document_type', 2)
                                ->whereHas('receipt', function ($q) use ($request) {
                                    $q->where('ref_rent_bill_id', $request->ref_rent_bill_id);
                                })
                                ->update([
                                    'paid' => 1
                                ]);
                }elseif($payment_list_id){
                    PaymentList::where('id', $payment_list_id)->update(['paid' => 1]);
                }

                $pay_list = new PaymentList;
                $pay_list->title  =  $payment_list_title;
                $pay_list->price  =  $request->payment_list['price'][$key];
                $pay_list->discount  =  $request->payment_list['discount'][$key] ?? 0;
                $pay_list->ref_payment_id  =  $receipt->id;
                $pay_list->document_type  =  2;
                $pay_list->save();
            }

            // หมายเหตุใบเสร็จ: สรุปยอด "เงินประกันห้อง" เท่านั้น (ไม่รวมค่าคีย์การ์ด/รายการอื่น) ณ เวลาที่ออกใบเสร็จนี้
            // (อ่านบิลใหม่ให้รวมใบเสร็จที่เพิ่งบันทึก)
            $bill = RentBill::find($request->ref_rent_bill_id);
            $deposit_items = collect($bill->depositItemBreakdown())->filter(fn ($i) => !PaymentList::isDepositExtra($i['title']));
            $bill_total = $deposit_items->sum('price');       // เงินประกันห้องทั้งหมด
            $bill_balance = $deposit_items->sum('remaining'); // คงเหลือ
            $bill_paid = $deposit_items->sum('paid');         // ชำระแล้ว (รวมยอดที่หักจากค่าจอง)
            $receipt->remark = 'ประกัน '.number_format($bill_total).' บาท'
                                .' ยอดจ่ายสุทธิ ณ ปัจจุบัน '.number_format($bill_paid).' บาท'
                                .' ค้างจ่าย '.number_format($bill_balance).' บาท';
            $receipt->save();

            if($request->ref_type_id == 2){
                // ค่าประกัน: ชำระครบเมื่อทุกรายการในบิลไม่มียอดคงเหลือ (แถวที่เพิ่มเองตอนชำระเป็นค่าใช้จ่ายเพิ่ม ทำให้ยอดใบเสร็จรวมเกินบิลได้)
                $bill_fully_paid = collect($bill->depositItemBreakdown())->sum('remaining') <= 0;
            }else{
                $receipt_total_amount = Receipt::where('ref_rent_bill_id', $request->ref_rent_bill_id)->where('ref_status_id', '!=', 6)->get()->pluck('total_amount')->sum(); // ไม่นับใบเสร็จที่ยกเลิก
                $bill_fully_paid = $bill->total_amount == $receipt_total_amount;
            }
            if($bill_fully_paid){
                $r_b = RentBill::find($request->ref_rent_bill_id);
                $r_b->ref_status_id =  2; //  5 = ชำระแล้ว
                $r_b->save();
            }
            $expenses = new IncomeExpenses;
            $expenses->type  =  1;
            if($request->ref_type_id == 2){
                $expenses->label  =  "ใบเสร็จค่าประกันห้อง";
                $expenses->ref_category_id  =  2;
            }else{
                $expenses->label  =  "ใบเสร็จค่าจองห้อง";
                $expenses->ref_category_id  =  3;
            }
            $expenses->amount  =  0;
            $expenses->date  =  Carbon::now();
            $expenses->time  =  date('H:i:s');
            $expenses->ref_room_id  =  $request->ref_room_id;
            $expenses->name  =  $receipt->renter->fullName();
            $expenses->address  =  $receipt->renter->fullThaiAddress();
            $expenses->id_card_number  =  $receipt->renter->id_card_number;
            // $expenses->branch  =  0;
            $expenses->phone  =  $receipt->renter->phone;
            // $expenses->remark  =  0;
            $expenses->ref_user_id  =  Auth::id();
            $expenses->ref_receipt_id  =  $receipt->id;
            $expenses->ref_branch_id  =  session("branch_id");
            $expenses->save();

            if(@$file) $file->move($path, $image_name);

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
    // บันทึก ย้ายออก
    public function move_out_form_all(Request $request)
    {
        DB::beginTransaction();
        // return $request;
        try{

            foreach($request->room as $room){
                
                // $request->room_single;
                $merged = array_merge($room, $request->insert_single);
                $this->move_out_submit(new Request($merged));
            }
            return true;
            // $room = Room::whereHas('room_for_rent_main', function ($query) use ($request) {
            //                                         $query->where('ref_renter_id', $request->ref_renter_id);
            //                                     })->update([ 'status' => 0 ]);
//             $meter = Meter::where('ref_room_id', $request->room_id)->orderBy('year', 'desc')->orderBy('month', 'desc')->first();	
//             if($meter){
//                 $room->move_out_electricity_meter = $meter->electricity_unit;
//                 $room->move_out_water_meter = $meter->water_unit;
//             }
//             $room->save();
            
//             RoomForRents::where('ref_room_id', $request->room_id)->update(['status' => 0]);
//             $invoice = RentBill::where('ref_room_id', $request->room_id)->where('ref_status_id', 3)->first();
//             if(@$invoice){
//                 RentBill::destroy($invoice->id);
//                 PaymentList::where('ref_payment_id', $invoice->id)->where('document_type', 1)->delete();
//             }
//             if($request->move_out_type == 2){
//                     $up_renter = Renter::find($request->ref_renter_id);
//                     $up_renter->blacklist_detail  =  "ผู้เช่าหนี";
//                     $up_renter->blacklist_status  =  1;
//                     $up_renter->blacklist_date  =  Carbon::now();
//                     $up_renter->save();
//             }
//             RoomHasAsset::where('ref_room_id', $request->room_id)->delete();

// // ใบเสร็จเกี่ยวกับสรุปย้ายออก
//             $invoice_summarize = RentBill::find($request->invoice_id);
//             PaymentList::where('ref_payment_id', $request->invoice_id)->where('document_type', 1)->delete();
//             //////////////////////////////////////////////////////////////////////////////////////////////////////
            
//                 $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
                
//                 $image_name = "";
//                 if($request->file('evidence_of_money_transfer')){
//                     // return 3;
//                         $request->validate([
//                             'evidence_of_money_transfer' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
//                         ],[
//                             'evidence_of_money_transfer.required' => 'กรุณาเลือกรูปภาพ',
//                             'evidence_of_money_transfer.image' => 'ไฟล์ที่เลือกต้องเป็นรูปภาพเท่านั้น',
//                             'evidence_of_money_transfer.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: jpeg, png, jpg, gif หรือ webp',
//                             'evidence_of_money_transfer.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
//                         ]);
//                     $file = $request->file('evidence_of_money_transfer');
//                     $nameExtension = $file->getClientOriginalName();
//                     $extension = pathinfo($nameExtension, PATHINFO_EXTENSION);
//                     $img_name = pathinfo($nameExtension, PATHINFO_FILENAME);
//                     $path = "upload/receipt/";
//                     $image_name = $img_name.rand().'.'.$extension;
//                 }

//                 $receipt = new Receipt;
//                 $receipt->receipt_number =  $this->generateReceiptCode();
//                 $receipt->ref_room_id  =  $room->id;
//                 $receipt->ref_rent_bill_id  =  $request->invoice_id;
//                 $receipt->ref_contract_id  =  $invoice_summarize->ref_contract_id;
//                 $receipt->ref_renter_id  =  $request->ref_renter_id;
//                 $receipt->payment_format  =  $request->payment_format;
//                 $receipt->payment_channel  =  $request->receipt_payment_channel; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน / 3/หักจากเงินประกัน
//                 $receipt->ref_bank_id  =  $request->ref_bank_id;
//                 $receipt->transfer_time  =  $request->transfer_time;
//                 $receipt->payment_date  =  $payment_date;
//                 $receipt->ref_type_id  =  7;
//                 $receipt->ref_status_id  =  5;
//                 $receipt->evidence_of_money_transfer  =  $image_name;
//                 $receipt->ref_user_id =  Auth::id();
//                 $receipt->amount  =  0;
//                 $receipt->save();

//             //////////////////////////////////////////////////////////////////////////////////////////////////////
//             $move_invoice_6 = RentBill::where('ref_type_id', 6)->where('ref_room_id', $room->id)->latest()->first(); // เงินประกัน
//             foreach($move_invoice_6->payment_list as $payment_list){

//                     $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
//                     $pay_list->title  =  $payment_list->title;
//                     $pay_list->price  =  $payment_list->price;
//                     $pay_list->ref_payment_id  =  $request->invoice_id;
//                     $pay_list->document_type  =  1;
//                     $pay_list->save();

//                     $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
//                     $pay_list->title  =  $payment_list->title;
//                     $pay_list->price  =  $payment_list->price;
//                     $pay_list->ref_payment_id  =  $receipt->id;
//                     $pay_list->document_type  =  2;
//                     $pay_list->save();

//             }

//             $receipt_move_out_deducted = Receipt::where('ref_contract_id', $invoice_summarize->ref_contract_id)->where('payment_channel', 3)->where('ref_type_id', 4)->latest()->first();
//             if($receipt_move_out_deducted){
//                 foreach($receipt_move_out_deducted->payment_list as $payment_list){
//                         $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
//                         $pay_list->title  =  $payment_list->title;
//                         $pay_list->price  =  $payment_list->price*-1;
//                         $pay_list->ref_payment_id  =  $request->invoice_id;
//                         $pay_list->document_type  =  1;
//                         $pay_list->save();
                        
//                         $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
//                         $pay_list->title  =  $payment_list->title;
//                         $pay_list->price  =  $payment_list->price*-1;
//                         $pay_list->ref_payment_id  =  $receipt->id;
//                         $pay_list->document_type  =  2;
//                         $pay_list->save();
//                 }
//             }
//             $invoice_summarize->ref_status_id  =  5;
//             $invoice_summarize->save();
            
            // $request->merge([
            //     'payment_channel' => $request->bad_debt_payment_channel,
            // ]);
            // return $request;
            // return $this->payment_receipt_move_out_bill($request);
            // new MoveOut();

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    // บันทึก ย้ายออก
    public function move_out_submit(Request $request)
    {
        DB::beginTransaction();
        // return $request;
        try{
            $room = Room::find($request->room_id);
            $current_occupancy_id = $room->occupancy_id; // เก็บ occupancy ผู้เช่าเดิมไว้ ก่อนเลื่อนขั้น booking จองล่วงหน้า
            $room->status = 0;
            $meter = Meter::where('ref_room_id', $request->room_id)->orderBy('year', 'desc')->orderBy('month', 'desc')->first();
            if($meter){
                $room->move_out_electricity_meter = $meter->electricity_unit;
                $room->move_out_water_meter = $meter->water_unit;
            }
            $room->save();

            // จำกัดเฉพาะ occupancy ของผู้เช่าเดิม เพื่อกันไม่ให้ booking จองล่วงหน้า (occupancy ใหม่) โดน reset status
            RoomForRents::where('ref_room_id', $request->room_id)
                        ->where('occupancy_id', $current_occupancy_id)
                        ->update(['status' => 0]);
            // จำกัด scope เฉพาะ contract ปัจจุบัน เพื่อกันไม่ให้บิล/ใบเสร็จของผู้เช่าเก่าโดนเปลี่ยน status
            $current_contract_id = RentBill::where('id', $request->invoice_id)->value('ref_contract_id');
            RentBill::where('ref_room_id', $request->room_id)
                    ->where('ref_contract_id', $current_contract_id)
                    ->where('ref_status_id' , 2)
                    ->update(['ref_status_id' => 5]);
            Receipt::where('ref_room_id', $request->room_id)
                    ->where('ref_contract_id', $current_contract_id)
                    ->where('ref_status_id', '!=', 6) // ไม่แตะใบเสร็จที่ยกเลิก ให้คงสถานะยกเลิกไว้ (ยกเลิก != ชำระแล้ว)
                    ->update(['ref_status_id' => 5]);
            // foreach($rent_bill_wait as $rbw){

            // }
            $invoice = RentBill::where('ref_room_id', $request->room_id)->where('ref_status_id', 3)->first();
            if(@$invoice){
                RentBill::destroy($invoice->id);
                PaymentList::where('ref_payment_id', $invoice->id)->where('document_type', 1)->delete();
            }
            RoomHasAsset::where('ref_room_id', $request->room_id)->delete();

// ใบเสร็จเกี่ยวกับสรุปย้ายออก
            $invoice_summarize = RentBill::find($request->invoice_id);
            PaymentList::where('ref_payment_id', $request->invoice_id)->where('document_type', 1)->delete();
            //////////////////////////////////////////////////////////////////////////////////////////////////////
            
                $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
                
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

                $receipt = new Receipt; // สร้าง ใบเสร็จสรุปการย้ายออก ไม่ใช่ ใบเสร็จย้ายออก
                $receipt->receipt_number =  $this->generateReceiptCode();
                $receipt->ref_room_id  =  $room->id;
                $receipt->ref_rent_bill_id  =  $request->invoice_id;
                $receipt->ref_contract_id  =  $invoice_summarize->ref_contract_id;
                $receipt->ref_renter_id  =  $request->ref_renter_id;
                $receipt->payment_format  =  $request->payment_format;
                $receipt->payment_channel  =  $request->move_out_payment_channel; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน / 3/หักจากเงินประกัน
                $receipt->ref_bank_id  =  $request->ref_bank_id;
                $receipt->transfer_time  =  $request->transfer_time;
                $receipt->payment_date  =  $payment_date;
                $receipt->ref_type_id  =  7;
                $receipt->ref_status_id  =  5;
                $receipt->move_out_type  =  $request->move_out_type;
                $receipt->remark  =  $request->remark;
                $receipt->evidence_of_money_transfer  =  $image_name;
                $receipt->ref_user_id =  Auth::id();
                $receipt->amount  =  0;
                $receipt->save();

            //////////////////////////////////////////////////////////////////////////////////////////////////////
            // หาด้วยสัญญา (เหมือน get_move_out) ไม่ใช่เลขห้อง — ผู้เช่าที่เคยย้ายห้อง บิลคืนเงินประกันยังผูกกับห้องเดิม
            // ค้นด้วยห้องปัจจุบันจะไม่เจอแล้วพัง (ย้ายออกไม่ได้) หรือไปเจอบิลของผู้เช่าคนก่อนในห้องเดียวกัน
            $move_invoice_6 = RentBill::where('ref_type_id', 6)->where('ref_contract_id', $invoice_summarize->ref_contract_id)->latest()->first(); // เงินประกัน

            $receipt_deposit_refun = new Receipt; // สร้าง ใบเสร็จคืนเงินประกัน
            $receipt_deposit_refun->receipt_number =  $this->generateReceiptCode();
            $receipt_deposit_refun->ref_room_id  =  $room->id;
            $receipt_deposit_refun->ref_rent_bill_id  =  $move_invoice_6->id;
            $receipt_deposit_refun->ref_contract_id  =  $invoice_summarize->ref_contract_id;
            $receipt_deposit_refun->ref_renter_id  =  $request->ref_renter_id;
            $receipt_deposit_refun->payment_format  =  $request->payment_format;
            $receipt_deposit_refun->payment_channel  =  $request->move_out_payment_channel; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน / 3/หักจากเงินประกัน
            $receipt_deposit_refun->ref_bank_id  =  $request->ref_bank_id;
            $receipt_deposit_refun->transfer_time  =  $request->transfer_time;
            $receipt_deposit_refun->payment_date  =  $payment_date;
            $receipt_deposit_refun->ref_type_id  =  6;
            $receipt_deposit_refun->ref_status_id  =  5;
            $receipt_deposit_refun->move_out_type  =  $request->move_out_type;
            $receipt_deposit_refun->evidence_of_money_transfer  =  "";
            $receipt_deposit_refun->ref_user_id =  Auth::id();
            $receipt_deposit_refun->amount  =  0;
            $receipt_deposit_refun->save();

            // ไม่บันทึก "ใบเสร็จคืนเงินประกัน" ลงรายรับ-รายจ่าย (income-expenses)
            // เก็บไว้เฉพาะใบเสร็จย้ายออกเท่านั้น

            foreach($move_invoice_6->payment_list as $payment_list){
                
                    $pay_list = new PaymentList; // สร้างรายการ Invoice คืนเงินประกัน ใน ใบย้ายออก
                    $pay_list->title  =  $payment_list->title;
                    $pay_list->price  =  $payment_list->price;
                    $pay_list->ref_payment_id  =  $receipt_deposit_refun->id;
                    $pay_list->document_type  =  2;
                    $pay_list->save();
                    
                    $pay_list = new PaymentList; // สร้างรายการ Invoice คืนเงินประกัน ใน ใบย้ายออก
                    $pay_list->title  =  $payment_list->title;
                    $pay_list->price  =  $payment_list->price;
                    $pay_list->ref_payment_id  =  $request->invoice_id;
                    $pay_list->document_type  =  1;
                    $pay_list->save();

                    $pay_list = new PaymentList; // สร้างรายการ ใบเสร็จ คืนเงินประกัน ใน ใบย้ายออก
                    $pay_list->title  =  $payment_list->title;
                    $pay_list->price  =  $payment_list->price;
                    $pay_list->ref_payment_id  =  $receipt->id;
                    $pay_list->document_type  =  2;
                    $pay_list->save();
            }

            if($request->move_out_type == 2){
                    $up_renter = Renter::find($request->ref_renter_id);
                    $up_renter->blacklist_detail  =  "ผู้เช่าหนี";
                    $up_renter->blacklist_status  =  1;
                    $up_renter->blacklist_date  =  Carbon::now();
                    $up_renter->save();
                    // $invoice_summarize->ref_contract_id;
                    /////////////////////////////////////////////////////////////////////////////////////////////////////
                    $invoice_bad_debt = RentBill::where('ref_contract_id', $invoice_summarize->ref_contract_id)->where('ref_type_id', 5)->first(); // บิลหนี้สูญ

                    if($invoice_bad_debt){

                        $receipt_bad_debt = new Receipt; // สร้าง ใบเสร็จผู้เช่าหนี้
                        $receipt_bad_debt->receipt_number =  $this->generateReceiptCode();
                        $receipt_bad_debt->ref_room_id  =  $room->id;
                        $receipt_bad_debt->ref_rent_bill_id  =  $invoice_bad_debt->id;
                        $receipt_bad_debt->ref_contract_id  =  $invoice_summarize->ref_contract_id;
                        $receipt_bad_debt->ref_renter_id  =  $request->ref_renter_id;
                        $receipt_bad_debt->payment_format  =  $request->payment_format;
                        $receipt_bad_debt->payment_channel  =  $request->move_out_payment_channel; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน / 3/หักจากเงินประกัน
                        $receipt_bad_debt->ref_bank_id  =  $request->ref_bank_id;
                        $receipt_bad_debt->transfer_time  =  $request->transfer_time;
                        $receipt_bad_debt->payment_date  =  $payment_date;
                        $receipt_bad_debt->ref_type_id  =  5; // 5 = ผู้เช่าหนี
                        $receipt_bad_debt->ref_status_id  =  5;
                        $receipt_bad_debt->move_out_type  =  $request->move_out_type;
                        $receipt_bad_debt->evidence_of_money_transfer  =  "";
                        $receipt_bad_debt->ref_user_id =  Auth::id();
                        $receipt_bad_debt->amount  =  0;
                        $receipt_bad_debt->save();

                        foreach($invoice_bad_debt->payment_list as $payment_list){
                                $pay_list = new PaymentList; // สร้างรายการ Invoice หักจากเงินประกัน ใน ใบย้ายออก
                                $pay_list->title  =  $payment_list->title;
                                $pay_list->price  =  $payment_list->price;
                                $pay_list->ref_payment_id  =  $request->invoice_id;
                                $pay_list->discount  =  !$payment_list->discount;
                                $pay_list->document_type  =  1;
                                $pay_list->save();
                                
                                $pay_list = new PaymentList; // สร้างรายการ ใบเสร็จ หักจากเงินประกัน ใน ใบย้ายออก
                                $pay_list->title  =  $payment_list->title;
                                $pay_list->price  =  $payment_list->price;
                                $pay_list->ref_payment_id  =  $receipt->id;
                                $pay_list->discount  =  !$payment_list->discount;
                                $pay_list->document_type  =  2;
                                $pay_list->save();

                                $pay_list = new PaymentList; // สร้างรายการ ใบเสร็จ คืนเงินประกัน ใน ใบย้ายออก
                                $pay_list->title  =  $payment_list->title;
                                $pay_list->price  =  $payment_list->price;
                                $pay_list->ref_payment_id  =  $receipt_bad_debt->id;
                                $pay_list->document_type  =  2;
                                $pay_list->save();
                        }
                        // ผู้เช่าหนี: ไม่บันทึกรายรับ-รายจ่าย (ยอดเงินไม่มีการเพิ่มลด)

                    }

            }else{
                
                // return 1;

                // return $receipt_deposit_refun->id;
                // return 456;
                // $move_invoice_6 = RentBill::where('ref_type_id', 6)->where('ref_room_id', $room->id)->latest()->first(); // เงินประกัน

                $receipt_rent_room_deducted = Receipt::where('ref_contract_id', $invoice_summarize->ref_contract_id)->where('payment_channel', 3)->where('ref_type_id', 1)->where('paid_on_checkout', 1)->where('ref_status_id', '!=', 6)->latest()->first(); // ใบเสร็จค่าเช่าห้อง ที่ชำระโดย หักจากเงินประกัน (ไม่นับใบเสร็จที่ยกเลิก)
                if($receipt_rent_room_deducted){
                    foreach($receipt_rent_room_deducted->payment_list as $payment_list){
                            $pay_list = new PaymentList; // สร้างรายการ Invoice หักจากเงินประกัน ใน ใบย้ายออก
                            $pay_list->title  =  $payment_list->title;
                            $pay_list->price  =  $payment_list->price;
                            $pay_list->ref_payment_id  =  $request->invoice_id;
                            $pay_list->discount  =  !$payment_list->discount;
                            $pay_list->document_type  =  1;
                            $pay_list->save();
                            
                            $pay_list = new PaymentList; // สร้างรายการ ใบเสร็จ หักจากเงินประกัน ใน ใบย้ายออก
                            $pay_list->title  =  $payment_list->title;
                            $pay_list->price  =  $payment_list->price;
                            $pay_list->ref_payment_id  =  $receipt->id;
                            $pay_list->discount  =  !$payment_list->discount;
                            $pay_list->document_type  =  2;
                            $pay_list->save();
                    }
                }

                $receipt_move_out_deducted = Receipt::where('ref_contract_id', $invoice_summarize->ref_contract_id)->where('payment_channel', 3)->where('ref_type_id', 4)->where('ref_status_id', '!=', 6)->latest()->first(); // ใบเสร็จย้ายออก ที่ชำระโดย หักจากเงินประกัน (ไม่นับใบเสร็จที่ยกเลิก)
                if($receipt_move_out_deducted){
                    foreach($receipt_move_out_deducted->payment_list as $payment_list){
                            $pay_list = new PaymentList; // สร้างรายการ Invoice หักจากเงินประกัน ใน ใบย้ายออก
                            $pay_list->title  =  $payment_list->title;
                            $pay_list->price  =  $payment_list->price;
                            $pay_list->ref_payment_id  =  $request->invoice_id;
                            $pay_list->discount  =  !$payment_list->discount;
                            $pay_list->document_type  =  1;
                            $pay_list->save();
                            
                            $pay_list = new PaymentList; // สร้างรายการ ใบเสร็จ หักจากเงินประกัน ใน ใบย้ายออก
                            $pay_list->title  =  $payment_list->title;
                            $pay_list->price  =  $payment_list->price;
                            $pay_list->ref_payment_id  =  $receipt->id;
                            $pay_list->discount  =  !$payment_list->discount;
                            $pay_list->document_type  =  2;
                            $pay_list->save();
                    }
                }
                
                $receipt_move_out_find = Receipt::where('ref_contract_id', $invoice_summarize->ref_contract_id)->where('ref_type_id', 4)->where('ref_status_id', '!=', 6)->latest()->first(); // ใบเสร็จย้ายออก ที่ชำระโดย หักจากเงินประกัน (ไม่นับใบเสร็จที่ยกเลิก)
                if($receipt_move_out_find){
                    foreach($receipt_move_out_find->payment_list as $payment_list){
                        if (strpos($payment_list->title, 'ค่าน้ำ') !== false) {
                            
                            $latestMeter = Meter::where('ref_room_id', $request->room_id)
                                                        ->orderByDesc('year')
                                                        ->orderByDesc('month')
                                                        ->first();

                            $latestMeter->water_unit = $payment_list->unit;
                            $latestMeter->save();
                        }
                    }
                }

            }

            $invoice_summarize->ref_status_id  =  5;
            $invoice_summarize->save();

            // ใบย้ายออก ที่มีเงินเข้า/ออกจริง → รอคอนเฟิร์ม (2) ให้เจ้าของยืนยันก่อน แล้วค่อยนับในยอดในบัญชี
            // ยอด 0 บาท ไม่มีเงินให้ยืนยัน (และหน้ารอคอนเฟิร์มไม่แสดงใบยอด 0) → คงเป็น ชำระเงิน (5)
            // ผู้เช่าหนี: ไม่มีเงินเข้า-ออกจริง → ไม่เข้ารอคอนเฟิร์ม (คงเป็น ชำระเงิน 5) และไม่บันทึกรายรับ-รายจ่าย
            if($receipt->total_amount != 0 && $request->move_out_type != 2){
                $receipt->ref_status_id  =  2;
                $receipt->save();
            }

            // รายรับ-รายจ่าย ของขั้นตอนย้ายออก: บันทึกเฉพาะ "ใบย้ายออก" (ใบสรุปว่าคืนหรือเก็บเงินเพิ่ม) ใบนี้ใบเดียว
            // ไม่บันทึก ใบเสร็จย้ายออก (payment_receipt_move_out_bill) และ ใบเสร็จคืนเงินประกัน
            if($request->move_out_type != 2){
            $expenses = new IncomeExpenses;
            $expenses->type  =  $receipt->total_amount < 0 ? 1 : 2; // ยอดติดลบ (เก็บเงินผู้เช่าเพิ่ม) = รายรับ / ยอดบวก (คืนเงินประกัน) = รายจ่าย
            $expenses->label  =  "ใบย้ายออก";
            $expenses->amount  =  abs($receipt->total_amount);
            $expenses->date  =  Carbon::now();
            $expenses->time  =  date('H:i:s');
            $expenses->ref_room_id  =  $request->ref_room_id ?? $room->id;
            $expenses->ref_category_id  =  1;
            $expenses->name  =  $receipt->renter->fullName();
            $expenses->address  =  $receipt->renter->fullThaiAddress();
            $expenses->id_card_number  =  $receipt->renter->id_card_number;
            $expenses->phone  =  $receipt->renter->phone;
            $expenses->ref_receipt_id  =  $receipt->id;
            $expenses->ref_user_id  =  Auth::id();
            $expenses->ref_branch_id  =  session("branch_id");
            $expenses->save();
            }
            // $request->merge([
            //     'payment_channel' => $request->bad_debt_payment_channel,
            // ]);
            // return $request;
            // return $this->payment_receipt_move_out_bill($request);
            // new MoveOut();

            // เลื่อนขั้น "จองล่วงหน้า" ให้เป็นห้องจองปกติ หลังผู้เช่าเดิมย้ายออก
            // (ปัจจุบันซ้อนได้ชั้นเดียว ใช้ FIFO เผื่ออนาคตขยายเป็นหลายชั้นได้โดยไม่ต้องแก้จุดนี้)
            $advance_booking = RoomForRents::where('ref_room_id', $room->id)
                                            ->where('is_advance_booking', 1)
                                            ->where('status', 1)
                                            ->where('occupancy_id', '!=', $current_occupancy_id)
                                            ->orderBy('id', 'asc')
                                            ->first();
            if($advance_booking){
                $advance_booking->is_advance_booking = 0; // กลายเป็น booking ปัจจุบันของห้อง
                $advance_booking->save();

                $room->occupancy_id = $advance_booking->occupancy_id;
                $room->status = 1; // → ห้องจอง พร้อมให้พนักงานทำสัญญาเช่าต่อ
                $room->save();
            } else {
                $room->resetFineToDefault(); // ห้องกลับมาว่าง (ย้ายออก / ผู้เช่าหนี) → ค่าปรับเป็นค่าเริ่มต้น
            }

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    // ค่าน้ำ ค่าไฟฟ้า สุดท้าย
    public function get_last_meter($room_id)
    {
        try{
            $rent_bill = RentBill::where('ref_room_id', $room_id)->whereIn('ref_type_id', [1,4])->orderBy('year', 'DESC')->orderBy('month', 'DESC')->first();
            // มิเตอร์จริงล่าสุดของห้อง = แถวที่ใหม่สุด (รวมเดือนถัดไปที่จดเลขไว้แล้ว)
            // ใช้ year*100+month เป็นตัวเรียง กันปัญหา month เก็บเป็น string ไม่ pad
            $meter = Meter::where('ref_room_id', $room_id)
                            ->orderByRaw('(year * 100 + month) DESC')
                            ->first();
            return response()->json([
                'status'  => true,
                'old_water_unit' => floor($rent_bill->payment_water->unit),
                'old_electricity_unit' => floor($rent_bill->payment_electricity->unit),
                'water_unit' => floor($meter->water_unit),
                'electricity_unit' => floor($meter->electricity_unit)
            ]);
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    // มิเตอร์ของห้องตามเดือน/ปี ที่ต้องการ ถ้าเดือนนั้นไม่มีข้อมูล ถอยไปแถวล่าสุดที่ไม่เกินเดือนนั้น
    // ใช้ year*100+month เป็นตัวเรียง กันปัญหา month เก็บเป็น string ไม่ pad
    private function find_meter_for_month($room_id, $month, $year)
    {
        if (!$month || !$year) {
            return null;
        }

        return Meter::where('ref_room_id', $room_id)
                    ->whereRaw('(year * 100 + month) <= ?', [$year * 100 + $month])
                    ->orderByRaw('(year * 100 + month) DESC')
                    ->first();
    }
    // เลขมิเตอร์ของห้อง ตามเดือน/ปี ที่เลือก (ใช้กับช่อง "เลขมิเตอร์เข้าพัก" ในฟอร์มสัญญา)
    public function get_meter_by_month(Request $request, $room_id)
    {
        $month = (int) $request->month;
        $year  = (int) $request->year;

        if (!$month || !$year) {
            return response()->json(['status' => false]);
        }

        $ym    = $year * 100 + $month;
        $meter = $this->find_meter_for_month($room_id, $month, $year);

        if (!$meter) {
            return response()->json(['status' => false]);
        }

        return response()->json([
            'status'           => true,
            'exact'            => ((int) $meter->year * 100 + (int) $meter->month) === $ym,
            'month'            => (int) $meter->month,
            'year'             => (int) $meter->year,
            'water_unit'       => (int) floor($meter->water_unit),
            'electricity_unit' => (int) floor($meter->electricity_unit),
        ]);
    }
    // บันทึกใบเสร็จย้ายออก
    public function save_move_out_receipt(Request $request)
    {
        DB::beginTransaction();
        // return $request;
        try{
            if($request->invoice_id){

                $invoice = RentBill::find($request->invoice_id);
                PaymentList::where('ref_payment_id', $invoice->id)->where('document_type', 1)->delete();

            }else{
                $invoice = new RentBill;
                $invoice->invoice_number =  $this->generateInvoiceCode();
                $invoice->ref_room_id =  $request->ref_room_id;
                $invoice->ref_contract_id =  $request->ref_contract_id;
                $invoice->ref_status_id =  5;
                $invoice->ref_type_id =  4; // 4 = บิลย้ายออก
                $invoice->ref_user_id =  Auth::id();
                $invoice->ref_room_for_rent_id  =  $request->ref_room_for_rent_id;
                $invoice->month  =  date('m');
                $invoice->year  =  date('Y');
            }
                $invoice->name  =  $request->name;
                $invoice->address  =  $request->homeland;
                $invoice->phone  =  $request->phone;
                $invoice->id_card_number  =  $request->id_card_number;
                $invoice->remark  =  $request->remark;
                $invoice->save();

                foreach($request->payment_list['title'] as $key => $title){
                    $unit = 0;
                    // $text = 'ค่าน้ำ (19 - 15 = 4 ยูนิต)';
                    if (strpos($title, 'ค่าน้ำ') !== false || strpos($title, 'ค่าไฟฟ้า') !== false) {
                        preg_match('/\((\d+)/', $title, $matches);
                        $unit = (int) ($matches[1] ?? 0);
                    }

                    $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
                    $pay_list->title  =  $title;
                    $pay_list->price  =  $request->payment_list['price'][$key];
                    $pay_list->ref_payment_id  =  $invoice->id;
                    $pay_list->document_type  =  1;
                    $pay_list->unit  =  $unit;
                    // return $request->payment_list['discount'][$key];
                    $pay_list->discount  =  $request->payment_list['discount'][$key];
                    $pay_list->save();
                }

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    // บันทึก การแก้ไข รายการ คืนเงินประกัน ย้ายออก
    public function update_deposit_refund(Request $request)
    {
        DB::beginTransaction();
        // return $request;
        try{
                $invoice = RentBill::find($request->invoice_id);
                PaymentList::where('ref_payment_id', $invoice->id)->where('document_type', 1)->delete();

                foreach($request->payment_list_p['title'] as $key => $title){
                    $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
                    $pay_list->title  =  $title;
                    $pay_list->price  =  $request->payment_list_p['price'][$key];
                    $pay_list->ref_payment_id  =  $invoice->id;
                    $pay_list->document_type  =  1;
                    $pay_list->save();
                }
                $invoice->total  =  $invoice->total_amount;
                $invoice->save();

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    public function save_move_out_bad_debt_bill(Request $request)
    {
        DB::beginTransaction();
        // return $request;
        try{
            if($request->invoice_id){

                $invoice = RentBill::find($request->invoice_id);
                // ลบรายการเดิมทั้งหมดแล้วสร้างใหม่จากฟอร์ม (รวมรายการค่าเช่าหนี้สูญที่ตอนนี้กรอก/แก้ได้แล้ว) กันบันทึกซ้ำ
                PaymentList::where('ref_payment_id', $invoice->id)->where('document_type', 1)->delete();

            }else{
                $invoice = new RentBill;
                $invoice->invoice_number =  $this->generateInvoiceCode();
                $invoice->ref_room_id =  $request->ref_room_id;
                $invoice->ref_contract_id =  $request->ref_contract_id;
                $invoice->ref_status_id =  5;
                $invoice->ref_type_id =  5; // 5 = บิลหนี้สูญ
                $invoice->ref_user_id =  Auth::id();
                $invoice->ref_room_for_rent_id  =  $request->ref_room_for_rent_id;
                $invoice->month  =  date('m');
                $invoice->year  =  date('Y');
            }
                $invoice->name  =  $request->name;
                $invoice->address  =  $request->homeland;
                $invoice->phone  =  $request->phone;
                $invoice->id_card_number  =  $request->id_card_number;
                $invoice->remark  =  $request->remark;
                $invoice->save();

                foreach($request->payment_list['title'] ?? [] as $key => $title){
                    $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
                    $pay_list->title  =  $title;
                    $pay_list->price  =  $request->payment_list['price'][$key];
                    $pay_list->ref_payment_id  =  $invoice->id;
                    $pay_list->document_type  =  1;
                    // return $request->payment_list['discount'][$key];
                    $pay_list->discount  =  $request->payment_list['discount'][$key];
                    $pay_list->bad_debt_rent_status  =  $request->payment_list['bad_debt_rent_status'][$key] ?? 0;
                    $pay_list->save();
                }

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    // ชำระเงินใบเสร็จย้ายออก
    public function payment_receipt_move_out_bill(Request $request)
    {
        DB::beginTransaction();
        try{
                $invoice = RentBill::find($request->invoice_id);

                $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
                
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

                $receipt = new Receipt;
                $receipt->receipt_number =  $this->generateReceiptCode();
                $receipt->ref_room_id  =  $invoice->ref_room_id;
                $receipt->ref_rent_bill_id  =  $invoice->id;
                $receipt->ref_contract_id  =  $invoice->ref_contract_id;
                $receipt->ref_renter_id  =  $invoice->room_for_rent->ref_renter_id;
                $receipt->payment_format  =  $request->payment_format;
                $receipt->payment_channel  =  $request->receipt_payment_channel ?? $request->bad_debt_payment_channel; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน / หักจากเงินประกัน
                $receipt->ref_bank_id  =  $request->ref_bank_id;
                $receipt->transfer_time  =  $request->transfer_time;
                $receipt->payment_date  =  $payment_date;
                $receipt->amount  =  $invoice->total_amount;
                $receipt->ref_type_id  =  $request->ref_type_id;
                $receipt->ref_status_id  =  5;
                $receipt->evidence_of_money_transfer  =  $image_name;
                $receipt->remark  =  $invoice->remark;
                $receipt->ref_user_id =  Auth::id();
                $receipt->save();

                // ใบเสร็จย้ายออก: ไม่บันทึกลงรายรับ-รายจ่าย

                foreach($invoice->payment_list as $key => $payment_list){
                    $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
                    $pay_list->title  =  $payment_list->title;
                    $pay_list->price  =  $payment_list->price;
                    $pay_list->unit  =  $payment_list->unit;
                    $pay_list->ref_payment_id  =  $receipt->id;
                    $pay_list->document_type  =  2;
                    $pay_list->discount  =  $payment_list->discount;
                    $pay_list->save();
                }
                
                $invoice->ref_status_id  =  5;
                $invoice->payment_channel  =  $request->receipt_payment_channel ?? $request->bad_debt_payment_channel;
                $invoice->save();
                // if($request->receipt_payment_channel == 3){

                // }
            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    // ยกเลิกใบเสร็จย้ายออก (แท็บย้ายออก) -> เปลี่ยนสถานะเป็น "ยกเลิก" (6) + สร้างรายจ่ายหักล้าง (ไม่ลบรายรับเดิม)
    public function cancel_move_out_receipt(Request $request, $receipt_id)
    {
        DB::beginTransaction();
        try {
            $receipt = Receipt::find($receipt_id);
            if (!$receipt) {
                return response()->json(['errors' => ['ไม่พบใบเสร็จ']], 404);
            }
            if ($receipt->ref_status_id == 6) {
                return response()->json(['errors' => ['ใบเสร็จนี้ถูกยกเลิกไปแล้ว']], 422);
            }

            // เปลี่ยนสถานะใบเสร็จเป็น "ยกเลิก" + บันทึกเหตุผลการยกเลิก
            $receipt->ref_status_id = 6;
            $receipt->cancel_remark = $request->cancel_remark;
            $receipt->save();

            // คืนสถานะบิลย้ายออกให้กลับมาเคลียร์/ชำระใหม่ได้
            $invoice = RentBill::find($receipt->ref_rent_bill_id);
            if ($invoice) {
                $invoice->ref_status_id = 7; // ค้างชำระ
                $invoice->save();
            }

            // ใบเสร็จที่ไม่เคยลงรายรับ (เช่น หักจากเงินประกัน / ข้อมูลนำเข้า) ไม่ต้องมีรายจ่ายมาหักล้าง
            if (!IncomeExpenses::where('ref_receipt_id', $receipt->id)->where('type', 1)->exists()) {
                DB::commit();
                return true;
            }

            // ไม่ลบรายรับเดิม แต่สร้างรายจ่ายมาหักล้างยอดที่ยกเลิก
            $expenses = new IncomeExpenses;
            $expenses->type  =  2; // รายจ่าย
            $expenses->label  =  "ยกเลิกใบเสร็จย้ายออก";
            $expenses->amount  =  abs($receipt->total_amount);
            $expenses->date  =  Carbon::now();
            $expenses->time  =  date('H:i:s');
            $expenses->ref_room_id  =  $receipt->ref_room_id;
            $expenses->ref_category_id  =  3;
            $expenses->name  =  $receipt->renter->fullName();
            $expenses->address  =  $receipt->renter->fullThaiAddress();
            $expenses->id_card_number  =  $receipt->renter->id_card_number;
            $expenses->phone  =  $receipt->renter->phone;
            $expenses->ref_receipt_id  =  $receipt->id;
            $expenses->ref_user_id  =  Auth::id();
            $expenses->ref_branch_id  =  session("branch_id");
            $expenses->save();

            DB::commit();
            return true;
        } catch (\Exception $err) {
            DB::rollBack();
            return false;
        }
    }
    // ยกเลิกใบเสร็จทั่วไป (เช่น บิลค่าเช่ารายเดือน) -> เปลี่ยนสถานะเป็น "ยกเลิก" (6) + คืนสถานะบิล + สร้างรายจ่ายหักล้าง (ไม่ลบรายรับเดิม)
    public function cancel_receipt(Request $request, $receipt_id)
    {
        DB::beginTransaction();
        try {
            $receipt = Receipt::find($receipt_id);
            if (!$receipt) {
                return response()->json(['errors' => ['ไม่พบใบเสร็จ']], 404);
            }
            if ($receipt->ref_status_id == 6) {
                return response()->json(['errors' => ['ใบเสร็จนี้ถูกยกเลิกไปแล้ว']], 422);
            }

            // เปลี่ยนสถานะใบเสร็จเป็น "ยกเลิก" + บันทึกเหตุผล
            $receipt->ref_status_id = 6;
            $receipt->cancel_remark = $request->cancel_remark;
            $receipt->save();

            // คืนสถานะบิลให้กลับมาค้างชำระ (ชำระใหม่ได้)
            $invoice = RentBill::find($receipt->ref_rent_bill_id);
            if ($invoice) {
                $invoice->ref_status_id = 7; // ค้างชำระ
                $invoice->save();
            }

            // ใบเสร็จที่ไม่เคยลงรายรับ (เช่น หักจากเงินประกัน / ข้อมูลนำเข้า) ไม่ต้องมีรายจ่ายมาหักล้าง
            if (!IncomeExpenses::where('ref_receipt_id', $receipt->id)->where('type', 1)->exists()) {
                DB::commit();
                return true;
            }

            // ไม่ลบรายรับเดิม แต่สร้างรายจ่ายมาหักล้างยอดที่ยกเลิก
            $labels = [1 => 'ยกเลิกใบเสร็จค่าเช่า', 2 => 'ยกเลิกใบเสร็จเงินประกันห้อง', 3 => 'ยกเลิกใบเสร็จค่าจอง', 4 => 'ยกเลิกใบเสร็จย้ายออก'];
            $expenses = new IncomeExpenses;
            $expenses->type  =  2; // รายจ่าย
            $expenses->label  =  $labels[$receipt->ref_type_id] ?? 'ยกเลิกใบเสร็จ';
            $expenses->amount  =  abs($receipt->total_amount);
            $expenses->date  =  Carbon::now();
            $expenses->time  =  date('H:i:s');
            $expenses->ref_room_id  =  $receipt->ref_room_id;
            $expenses->ref_category_id  =  1;
            $expenses->name  =  $receipt->renter->fullName();
            $expenses->address  =  $receipt->renter->fullThaiAddress();
            $expenses->id_card_number  =  $receipt->renter->id_card_number;
            $expenses->phone  =  $receipt->renter->phone;
            $expenses->ref_receipt_id  =  $receipt->id;
            $expenses->ref_user_id  =  Auth::id();
            $expenses->ref_branch_id  =  session("branch_id");
            $expenses->save();

            DB::commit();
            return true;
        } catch (\Exception $err) {
            DB::rollBack();
            return false;
        }
    }
//   ชำระ ค่าจองหลายห้อง
    public function insert_receipt_all(Request $request)
    {
        // return $request;
        try{
            foreach($request->insert as $insert){
                // $request->insert_single;
                $merged = array_merge($insert, $request->insert_single);
                $this->insert_receipt(new Request($merged));
            }
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    
    public function get_room_rental_contract($id)
    {
        $data['room'] = Room::find($id);
        $renter = Renter::find($id);
        $meter = Meter::where('ref_room_id', $id)->orderBy('created_at','DESC')->first();
        $data['renter'] = $renter;
        $data['meter'] = $meter;
        $province = Province::find($renter->ref_province_id)->name_in_thai ?? '';
        $district = District::find($renter->ref_district_id)->name_in_thai ?? '';
        $subdistrict = Subdistrict::find($renter->ref_subdistrict_id) ?? '';
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['address'] = $renter->addess.' '.@$subdistrict->name_in_thai ?? ''.' '.$district.' '.$province.' '.@$subdistrict->zip_code ?? '';
        $contract_room_has = Contract::where('ref_renter_id', $id)->groupBy('ref_room_id')->get('ref_room_id')->toArray();
        $data['room_for_rent'] = RoomForRents::where(function ($q) {
                                                    $q->whereHas('rent_bills', function ($query) {
                                                            $query->where('ref_type_id', 3)
                                                                ->where('ref_status_id', 5);
                                                        })
                                                    ->orWhereDoesntHave('rent_bills');
                                                })
                                                ->whereHas('room', function ($query) {
                                                    $query->where('status', 1);
                                                })
                                                ->where('status', 1)
                                                ->where('ref_branch_id', session("branch_id"))
                                                ->where('ref_renter_id', $id)
                                                ->get();
        // $data['room_for_rent'] = RoomForRents::leftJoin('room', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
        //                                         ->where('ref_renter_id', $id)
        //                                         // ->whereNotIn('ref_room_id', $contract_room_has)
        //                                         ->get();

        return view('room/room-rental-contract', $data);
    }
    public function get_room_rental_move_out($id)
    {
        $renter = Renter::find($id);
        if(@$renter){
            $renter->fullName = $renter->fullName();
            $renter_address = $renter->fullThaiAddress();
        }else{
            $renter = [
                    "id" => "",
                    "ref_branch_id" => session("branch_id"),
                    "prefix" => "",
                    "name" => "",
                    "surname" => "",
                    "salary" => "",
                    "phone" => "",
                    "id_card_number" => "",
                    "address" => null,
                    "ref_subdistrict_id" => null,
                    "ref_district_id" => null,
                    "ref_province_id" => null,
                    "zipcode" => null,
                    "birthdate" => "",
                    "booking_date" => "",
                    "booking_channel" => "",
                    "blacklist_status" => 0,
                    "blacklist_detail" => null,
                    "blacklist_date" => null,
                    "created_at" => "",
                    "updated_at" => "",
                    "fullName" => "",
                    "subdistrict" => null,
                    "district" => null,
                    "province" => null
            ];
            $renter_address = "";
        }

        return response()->json([
            'success' => true,
            'renter' => $renter,
            'renter_address' => $renter_address
        ]);
    }
    // form สัญญา
    public function get_room_form_contract($id)
    {
        $room = Room::find($id);
        $data['room'] = $room;
        // $renter = Renter::where('ref_room_id', $id)->first();
        $data['province'] = Province::get();
        $data['district'] = District::get();
        $data['subdistrict'] = Subdistrict::get();

        $contract = Renter::leftJoin('contracts', function ($join) use ($room) {
                                        $join->on('renters.id', '=', 'contracts.ref_renter_id')
                                            ->where('contracts.occupancy_id', $room->occupancy_id);
                                    })
                                ->leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                                ->where('room_for_rents.occupancy_id', $room->occupancy_id)
                                ->select('contracts.*', 'renters.*', 'room_for_rents.deposit', 'room_for_rents.date_stay', 'contracts.id as contracts_id', 'contracts.address as contract_address', 'renters.address as renter_address', 'contracts.remark as contract_remark', 'room_for_rents.payment_received_date','contracts.id as contract_id','renters.id as renter_id', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                ->orderBy('contracts.created_at', 'desc') // หรือใช้ 'id' ตามที่ต้องการ
                                ->first();

        $address = $contract->renter_address;

        $province = Province::find(@$contract->ref_province_id)->name_in_thai ?? '';
        $district = District::find(@$contract->ref_district_id)->name_in_thai ?? '';
        $subdistrict = Subdistrict::find(@$contract->ref_subdistrict_id);

        $data['address'] = $contract->renter_address.' '.@$subdistrict->name_in_thai.' '.@$district.' '.@$province.' '.@$subdistrict->zip_code;

        if($contract->contracts_id != null){
            // return 123;
            $contract = Contract::leftJoin('renters','contracts.ref_renter_id' , '=', 'renters.id')
                                    ->leftJoin('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                                    ->where('contracts.occupancy_id', $room->occupancy_id)
                                    ->select('contracts.*', 'renters.*', 'room_for_rents.deposit', 'contracts.id as contracts_id', 'contracts.address as contract_address', 'renters.address as renter_address', 'contracts.remark as contract_remark', 'room_for_rents.payment_received_date','contracts.id as contract_id','renters.id as renter_id', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                    ->orderBy('contracts.created_at', 'desc') // หรือใช้ 'id' ตามที่ต้องการ
                                    ->first();

            $data['address'] = $contract->contract_address;
        }

        // return 123;
        $data['receipt'] = Receipt::whereHas('invoice.room_for_rent', function ($query) use ($room) {
                                    $query->where('occupancy_id', $room->occupancy_id);
                                })->where('ref_room_id', $id)->where('ref_type_id', 3)->orderBy('id','DESC')->first();

        $data['contract'] = $contract;

        // แก้ไขสัญญา: ส่งบิลค่าประกัน + สถานะว่าแก้ไขได้ไหม ไปให้ฟอร์ม
        if($contract->contracts_id != null){
            [$data['deposit_bill'], $data['can_edit_deposit']] = $this->deposit_bill_state($contract->contracts_id);
        }

        // เลขมิเตอร์ตั้งต้นของฟอร์ม = มิเตอร์ของเดือนตาม "วันที่ทำสัญญา" ที่ฟอร์มแสดง
        // (ต้องใช้ตรรกะเดียวกับ get_meter_by_month ที่ JS เรียกตอนผู้ใช้เปลี่ยนวันที่ ไม่งั้นค่า default จะคนละเดือนกัน)
        $form_contract_date = @$contract->contract_date ?: (@$contract->date_stay ?: date('Y-m-d'));
        $data['meter'] = $this->find_meter_for_month(
            $id,
            (int) date('m', strtotime($form_contract_date)),
            (int) date('Y', strtotime($form_contract_date))
        );

        $data['service'] = Service::where('ref_branch_id', session("branch_id"))->get();
        $data['discount'] = Discount::where('ref_branch_id', session("branch_id"))->get();

        $data['room_has_service'] = RoomHasService::where('ref_room_id', $id)->pluck('ref_service_id')->toArray();
        $data['room_has_discount'] = RoomHasDiscount::where('ref_room_id', $id)->pluck('ref_discount_id')->toArray();
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get(); // ส่วนชำระค่าประกัน (โอนเงิน)

        return view('room/room-form-contract', $data);
    }
    // รายละเอียด สัญญา
    public function get_room_detail_contract($id)
    {
        // return 1234;
        $room = Room::find($id);
        $data['room'] = $room;
        // $renter = Renter::where('ref_room_id', $id)->first();
        $meter = Meter::where('ref_room_id', $id)->orderBy('created_at','DESC')->first();
        // $data['renter'] = $renter;
        $data['meter'] = $meter;
        $data['province'] = Province::get();
        $data['district'] = District::get();
        $data['subdistrict'] = Subdistrict::get();
        $contract = Contract::leftJoin('renters', 'contracts.ref_renter_id', '=', 'renters.id')
                                ->where('contracts.occupancy_id', $room->occupancy_id)
                                ->select('contracts.*','contracts.id as contract_id', 'renters.*', 'renters.id as renter_id', DB::raw("CONCAT(renters.name, ' ', IFNULL(renters.surname, '')) as full_name"))
                                ->orderBy('contracts.created_at', 'desc') // หรือใช้ 'id' ตามที่ต้องการ
                                ->first();
                                
        $province = Province::find(@$contract->ref_province_id)->name_in_thai ?? '';
        $district = District::find(@$contract->ref_district_id)->name_in_thai ?? '';
        $subdistrict = Subdistrict::find(@$contract->ref_subdistrict_id);

        $data['contract_date_to'] = Carbon::createFromFormat('Y-m-d', $contract->contract_date)->addMonths($contract->period)->format('d/m/Y'); // แสดงผลแบบ 20/06/2025
        $receipt_first = Receipt::where('ref_contract_id', $contract->contract_id)->first();
        $receipt = Receipt::where('ref_contract_id', $contract->contract_id)->get();
        
        $receipt_wait_for_confirm = Receipt::where('ref_room_id', $id)
                                                ->whereIn('ref_type_id', [2,3]) // 2=ค่าประกัน, 3=ค่าจอง (ให้ตรงกับ scope ของบรรทัดอื่นใน section นี้)
                                                ->where('ref_status_id', 2)
                                                ->whereHas('invoice.room_for_rent', function ($query) use ($room) {
                                                    $query->where('occupancy_id', $room->occupancy_id);
                                                })
                                                ->orderBy('id',"DESC")
                                                ->get(); // ใบเสร็จค่าประกัน/ค่าจอง รอคอนเฟิร์ม

        $receipt_deposit_and_jong = Receipt::where('ref_room_id', $id)
                                    ->whereIn('ref_type_id', [2,3])
                                    // ->where('ref_status_id', 5)
                                    ->whereHas('invoice.room_for_rent', function ($query) use ($room) {
                                        $query->where('occupancy_id', $room->occupancy_id);
                                    })
                                    ->orderBy('id',"DESC")
                                    ->get(); // ใบเสร็จค่าประกัน และ ค่าจอง
                                    
        $receipt = Receipt::where('ref_room_id', $id)
                                    ->where('ref_type_id', 2)
                                    // ->where('ref_status_id', 5)
                                    ->where('ref_contract_id', $contract->contract_id)
                                    ->orderBy('id',"DESC")
                                    ->get(); // ใบเสร็จค่าประกัน

        $invoice_deposit_and_jong = RentBill::where('ref_room_id', $id)
                                    ->whereIn('ref_type_id', [2,3])
                                    // ->where('ref_status_id', 5)
                                    ->whereHas('room_for_rent', function ($query) use ($room) {
                                        $query->where('occupancy_id', $room->occupancy_id);
                                    })
                                    ->orderBy('id',"DESC")
                                    ->get(); // ใบแจ้งหนี้ค่าประกัน และ ค่าจอง

        $receipt_jong = Receipt::whereHas('invoice.room_for_rent', function ($query) use ($room) {
                                        $query->where('occupancy_id', $room->occupancy_id);
                                    })
                                    ->where('ref_room_id', $id)
                                    ->where('ref_type_id', 3)
                                    ->orderBy('id',"DESC")
                                    ->first(); // ใบเสร็จค่าจอง
        
        // $rent_bill_jong = RentBill::where('ref_type_id', 3)->where('ref_room_id', $id)->where('ref_room_for_rent_id', $room->room_for_rent_main->id)->first();
        $rent_bill = RentBill::where('ref_type_id', 2)->where('ref_contract_id', $contract->contract_id)->first();

        $data['address'] = $contract->addess.' '.@$subdistrict->name_in_thai.' '.@$district.' '.@$province.' '.@$subdistrict->zip_code;
        $data['contract'] = $contract;
        $data['receipt_wait_for_confirm'] = $receipt_wait_for_confirm;
        $data['receipt'] = $receipt;
        $data['receipt_jong'] = $receipt_jong;
        $data['receipt_deposit_and_jong'] = $receipt_deposit_and_jong;
        $data['invoice_deposit_and_jong'] = $invoice_deposit_and_jong;
        // $data['rent_bill_jong_total_amount'] = $rent_bill_jong->total_amount ?? 0;
        $data['rent_bill'] = $rent_bill;
        $data['room_changes'] = RoomChange::with(['old_room', 'new_room'])
                                            ->where('occupancy_id', $room->occupancy_id)
                                            ->orderBy('id', 'asc')
                                            ->get(); // ข้อมูลย้ายห้อง
        $data['service'] = Service::where('ref_branch_id', session("branch_id"))->get();
        $data['discount'] = Discount::where('ref_branch_id', session("branch_id"))->get();

        $data['room_has_service'] = RoomHasService::where('ref_room_id', $id)->pluck('ref_service_id')->toArray();
        $data['room_has_discount'] = RoomHasDiscount::where('ref_room_id', $id)->pluck('ref_discount_id')->toArray();

        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];
        
        return view('room/room-detail-contract', $data);
    }
    // พิมพ์สัญญาเช่า: อิงจาก template ในเมนู ตั้งค่าหอพัก -> สัญญาเช่า แล้วแทน placeholder ด้วยข้อมูลจริงของห้องนี้
    public function print_rental_contract($id)
    {
        $room     = Room::find($id);
        $branch   = Branch::find(session("branch_id"));
        $setting  = RentalcontractModel::forRoom($id);
        $template = optional($setting)->detail ?? '';

        // สัญญาล่าสุดของห้องนี้ (ตาม occupancy ปัจจุบัน) ให้ตรงกับหน้าแสดงข้อมูลสัญญา
        $contract = Contract::where('occupancy_id', @$room->occupancy_id)
                                ->orderBy('created_at', 'desc')
                                ->first();

        // วันที่/เดือน-ปี ภาษาไทย (พ.ศ.)
        $thaiMonths = [1=>'มกราคม',2=>'กุมภาพันธ์',3=>'มีนาคม',4=>'เมษายน',5=>'พฤษภาคม',6=>'มิถุนายน',
                       7=>'กรกฎาคม',8=>'สิงหาคม',9=>'กันยายน',10=>'ตุลาคม',11=>'พฤศจิกายน',12=>'ธันวาคม'];
        $now           = Carbon::now();
        $todayThai     = $now->format('j') . ' ' . $thaiMonths[(int)$now->format('n')] . ' ' . ($now->year + 543);
        $monthYearThai = $thaiMonths[(int)$now->format('n')] . ' ' . ($now->year + 543);

        // วันที่เริ่ม/สิ้นสุดสัญญา
        $contractDate    = @$contract->contract_date ? Carbon::parse($contract->contract_date)->format('d/m/Y') : '';
        $contractEndDate = @$contract->contract_date ? Carbon::parse($contract->contract_date)->addMonths((int)@$contract->period)->format('d/m/Y') : '';

        // ค่าเช่า (ให้ตรงกับที่แสดงในหน้าข้อมูลสัญญา)
        // เฟอร์นิเจอร์/แอร์ นับเฉพาะที่สัญญาเลือกเอา (RoomRentLines::extras)
        $rentExtras      = $room ? \App\Services\RoomRentLines::extras($room, $contract) : [];
        $furnitureRental = (float) ($rentExtras[\App\Services\RoomRentLines::FURNITURE] ?? 0);
        $roomRentOnly    = (float) @$room->rent;
        $allRoomRent     = $roomRentOnly + array_sum($rentExtras);

        $renter     = @$contract->renter;
        $renterName = $renter ? trim($renter->prefix.' '.$renter->name.' '.$renter->surname) : '';

        // เงินประกันในสัญญา = เฉพาะยอด "เงินประกันห้อง" ไม่รวมค่าคีย์การ์ด/รายการอื่นในบิลค่าประกัน
        // (contracts.security_deposit เก็บยอดรวมทุกรายการ) — คิดแบบเดียวกับหน้าข้อมูลสัญญา room-detail-contract
        $depositOnly = (float) @$contract->security_deposit;
        $depositBill = $contract ? RentBill::where('ref_type_id', 2)->where('ref_contract_id', $contract->id)->first() : null;
        if ($depositBill) {
            $billDepositOnly = (float) collect($depositBill->depositItemBreakdown())
                                    ->filter(fn ($i) => !\App\Models\PaymentList::isDepositExtra($i['title']))
                                    ->sum('price');
            if ($billDepositOnly > 0) $depositOnly = $billDepositOnly;
        }

        // map placeholder -> ค่าจริง (ชุด token เดียวกับปุ่มในเมนู ตั้งค่าหอพัก -> สัญญาเช่า)
        $map = [
            '{ชื่อหอพัก}'                     => @$branch->name,
            '{ที่อยู่หอพัก}'                    => @$branch->fullThaiAddress(),
            '{เบอร์โทรติดต่อหอพัก}'             => @$branch->phone,
            '{วันที่ปัจจุบัน}'                   => $todayThai,
            '{เดือน/ปีปัจจุบัน}'                 => $monthYearThai,
            '{วัน}'                            => $now->format('j'),
            '{เดือน}'                          => $thaiMonths[(int)$now->format('n')],
            '{ปีพ.ศ.}'                         => (string) ($now->year + 543),
            '{ชื่อผู้เช่า}'                      => $renterName,
            '{หมายเลขบัตรประชาชนผู้เช่า}'         => @$contract->id_card_number,
            '{เบอร์โทรผู้เช่า}'                  => @$contract->phone,
            '{หมายเลขห้องพัก}'                  => @$room->name,
            '{หมายเลขชั้นของห้องพัก}'            => optional($room->floor)->name,
            '{ระยะเวลาสัญญา}'                   => @$contract->period ? $contract->period.' เดือน' : '',
            '{วันที่เริ่มต้นสัญญา}'               => $contractDate,
            '{วันที่สิ้นสุดสัญญา}'                => $contractEndDate,
            '{เงินประกันห้อง}'                  => number_format($depositOnly).' บาท',
            '{เงินประกันห้อง(ตัวอักษร)}'         => $this->bahtToThaiText($depositOnly),
            '{ค่าเช่าห้อง}'                     => number_format($allRoomRent).' บาท',
            '{ค่าเช่าเฟอร์นิเจอร์}'              => number_format($furnitureRental).' บาท',
            '{ค่าเช่าห้องไม่รวมค่าเฟอร์นิเจอร์}'  => number_format($roomRentOnly).' บาท',
            '{วันที่สิ้นสุดการชำระเงิน}'          => @$branch->payment_end_date,
            '{เลขมิเตอร์ไฟฟ้าเข้าพัก}'           => @$contract->electricity_meter_start_living,
            '{เลขมิเตอร์น้ำเข้าพัก}'             => @$contract->water_meter_start_living,
            '{ลายเซนต์ผู้เช่า}'                  => $renterName,
        ];
        $map = array_map(fn($v) => (string) $v, $map); // กัน null ก่อนส่งเข้า strtr

        $content = strtr($template, $map);

        // ระยะขอบกระดาษ (mm) ตั้งค่าจาก ตั้งค่าหอพัก -> สัญญาเช่า, ไม่มีค่าให้ใช้ 20mm
        return view('room/room-rental-contract-print', [
            'content'      => $content,
            'marginTop'    => optional($setting)->margin_top    ?? 20,
            'marginRight'  => optional($setting)->margin_right  ?? 20,
            'marginBottom' => optional($setting)->margin_bottom ?? 20,
            'marginLeft'   => optional($setting)->margin_left   ?? 20,
        ]);
    }
    // ยกเลิกใบเสร็จเงินประกัน (หน้าสัญญา) -> เปลี่ยนสถานะเป็น "ยกเลิก" (6) + สร้างรายจ่ายหักล้าง (ไม่ลบรายรับเดิม)
    public function cancel_deposit_receipt(Request $request, $receipt_id)
    {
        DB::beginTransaction();
        try {
            $receipt = Receipt::find($receipt_id);
            if (!$receipt) {
                return response()->json(['errors' => ['ไม่พบใบเสร็จ']], 404);
            }
            if ($receipt->ref_status_id == 6) {
                return response()->json(['errors' => ['ใบเสร็จนี้ถูกยกเลิกไปแล้ว']], 422);
            }

            // เปลี่ยนสถานะใบเสร็จเป็น "ยกเลิก" + บันทึกเหตุผลการยกเลิก
            $receipt->ref_status_id = 6;
            $receipt->cancel_remark = $request->cancel_remark;
            $receipt->save();

            // ใบเสร็จที่ไม่เคยลงรายรับ (เช่น ข้อมูลนำเข้า) ไม่ต้องมีรายจ่ายมาหักล้าง
            if (!IncomeExpenses::where('ref_receipt_id', $receipt->id)->where('type', 1)->exists()) {
                DB::commit();
                return true;
            }

            // ไม่ลบรายรับเดิม แต่สร้างรายจ่ายมาหักล้างยอดที่ยกเลิก
            $expenses = new IncomeExpenses;
            $expenses->type  =  2; // รายจ่าย
            $expenses->label  =  "ยกเลิกใบเสร็จเงินประกันห้อง";
            $expenses->amount  =  abs($receipt->total_amount);
            $expenses->date  =  Carbon::now();
            $expenses->time  =  date('H:i:s');
            $expenses->ref_room_id  =  $receipt->ref_room_id;
            $expenses->ref_category_id  =  1;
            $expenses->name  =  $receipt->renter->fullName();
            $expenses->address  =  $receipt->renter->fullThaiAddress();
            $expenses->id_card_number  =  $receipt->renter->id_card_number;
            $expenses->phone  =  $receipt->renter->phone;
            $expenses->ref_receipt_id  =  $receipt->id;
            $expenses->ref_user_id  =  Auth::id();
            $expenses->ref_branch_id  =  session("branch_id");
            $expenses->save();

            DB::commit();
            return true;
        } catch (\Exception $err) {
            DB::rollBack();
            return false;
        }
    }
    public function get_bill($id, $month)
    {
        $data['page_url'] = 'bill';
        $room = Room::find($id);
        // ห้องที่ยังไม่มีบิล (เช่น ห้องจอง) จะไม่มีเดือนให้เลือก หน้าจอส่ง month มาเป็น "null" — คืนค่าว่างแทนที่จะพัง 500
        if (!$room || !preg_match('/^\d{4}-\d{1,2}$/', (string) $month)) {
            return response('');
        }
        // return $room->occupancy_id;
        $invoice = RentBill::with(['payment_list', 'room_for_rent.room', 'receipt' => function ($query) {
                                $query->where('ref_status_id', '!=', 6); // ไม่นับใบเสร็จที่ยกเลิก
                            }])
                            ->where('ref_room_id', $id)
                            ->whereHas('room_for_rent', function ($query) use ($room) {
                                $query->where('occupancy_id', $room->occupancy_id);
                            })
                            ->whereNotIn('ref_status_id', [ 3, 5 ])
                            ->where('year', explode('-', $month)[0])
                            ->where('month', explode('-', $month)[1])  // พฤษภาคม
                            ->get(); // ใบเรียกเก็บเงิน กรณียังไม่ชำระ หรือ ชำระไม่หมด

        $bill_year  = explode('-', $month)[0];
        $bill_month = explode('-', $month)[1];  // พฤษภาคม
        $receipt = Receipt::where('ref_room_id', $id)
                            ->whereHas('invoice.room_for_rent', function ($query) use ($room) {
                                $query->where('occupancy_id', $room->occupancy_id);
                            })
                            // แสดงเฉพาะใบเสร็จที่ผูกกับบิลของเดือนที่เลือก — ไม่ดูจาก created_at
                            // เพราะใบเสร็จที่ออก/นำเข้าคนละเดือนกับบิล จะไปโผล่ในเดือนที่ไม่ใช่ของมัน
                            ->whereHas('invoice', function ($q) use ($bill_year, $bill_month) {
                                $q->where('year', $bill_year)
                                    ->where('month', $bill_month);
                            })
                            ->orderBy('id',"DESC")
                            ->get(); // ใบเสร็จ
                            
        $data['days'] = [
            'Sunday'    => 'อาทิตย์',
            'Monday'    => 'จันทร์',
            'Tuesday'   => 'อังคาร',
            'Wednesday' => 'พุธ',
            'Thursday'  => 'พฤหัสบดี',
            'Friday'    => 'ศุกร์',
            'Saturday'  => 'เสาร์',
        ];

        // เตรียมข้อมูลสำหรับแสดงยอด + ฟอร์มชำระบิล inline (เหมือนหน้าบิลค่าเช่า)
        foreach ($invoice as $item_invoice) {
            // ยอดที่ชำระมาแล้ว (ผลรวมใบเสร็จที่อ้างถึงบิลนี้)
            $item_invoice->paid_amount = $item_invoice->receipt->sum->total_amount ?? 0; // receipt ถูกกรองใบเสร็จที่ยกเลิกออกแล้วตอน with()
            // สัญญาเช่า สำหรับฟอร์มชำระบิล
            $item_invoice->pay_contract = Contract::find($item_invoice->ref_contract_id);
            // ยอดค่าปรับคงเหลือ = ค่าปรับในใบแจ้งหนี้ - ค่าปรับที่ชำระไปแล้วในใบเสร็จ
            $invoice_fine = PaymentList::where('ref_payment_id', $item_invoice->id)->where('document_type', 1)->where('fine', 1)->first();
            $fine_price = $invoice_fine->price ?? 0;
            foreach ($item_invoice->receipt as $rec) {
                $rec_fine = PaymentList::where('ref_payment_id', $rec->id)->where('document_type', 2)->where('fine', 1)->first();
                if ($rec_fine) {
                    $fine_price = ($invoice_fine->price ?? 0) - $rec_fine->price;
                }
            }
            $item_invoice->fine_price = $fine_price;
        }
        $data['invoice'] = $invoice;
        $data['bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['receipt'] = $receipt;
        $data['bill_month'] = Carbon::createFromFormat('Y-m', $month)->locale('th')->isoFormat('MMMM/YYYY');

        return view('room/room-detail-bill', $data);
    }
    // ย้ายห้อง (endpoint เดิม: ย้ายอย่างเดียว ไม่มีใบเสร็จ — UI ใหม่ใช้ change_room_submit)
    public function change_room($old_room_id, $new_room_id)
    {
        DB::beginTransaction();
        try{
            $this->move_occupancy_to_room($old_room_id, $new_room_id);

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
    }
    // ย้ายห้อง ขั้นที่ 2: ฟอร์มใบเสร็จย้ายห้อง (ค่าย้ายห้อง 1,000 + ส่วนลด/ค่าน้ำค่าไฟสุดท้าย/รายการอื่น + ชำระเงิน)
    public function change_room_form($old_room_id, $new_room_id)
    {
        $room = Room::findOrFail($old_room_id);
        $new_room = Room::findOrFail($new_room_id);

        $overdue = $this->change_room_overdue($room);
        if($overdue){
            return response()->json(['message' => $overdue['message'], 'overdue' => $overdue], 422);
        }

        $data['room'] = $room;
        $data['new_room'] = $new_room;
        $data['renter'] = RoomForRents::with('renter')
                                        ->where('ref_room_id', $old_room_id)
                                        ->where('occupancy_id', $room->occupancy_id)
                                        ->where('is_advance_booking', 0)
                                        ->orderBy('id', 'asc') // ผู้เช่าหลักก่อน
                                        ->get();
        $data['move_bank'] = Bank::where('ref_branch_id', session("branch_id"))->get();
        $data['move_fee'] = self::CHANGE_ROOM_FEE;
        // ค่าเริ่มต้นช่องมิเตอร์เข้าพักห้องใหม่ = มิเตอร์ล่าสุดของห้องใหม่ (เหมือนฟอร์มเข้าพัก)
        $data['new_meter'] = Meter::where('ref_room_id', $new_room->id)->orderBy('created_at','DESC')->first();

        return view('room/change-room-form', $data);
    }
    // ย้ายห้องได้เมื่อห้องเดิมไม่มีบิลค่าเช่าค้างชำระ (ของผู้เช่าชุดปัจจุบัน)
    // เกณฑ์เดียวกับ "ห้องค้างชำระ" (Controller::summary_room_status): สถานะ 2/4/5/7 และยอดบิล > ยอดใบเสร็จที่ไม่ยกเลิก
    // + บิลไม่สมบูรณ์ (สถานะ 3 = ยังไม่คอนเฟิร์ม) ก็บล็อคด้วย — กันบิลร่างค้างอยู่ที่ห้องเดิมซึ่งกลายเป็นห้องว่าง
    // คืน null = ย้ายได้ / array = ข้อมูลสำหรับ popup แจ้งเตือน
    //   (room, months = เดือนค้างชำระ, incomplete_months = เดือนบิลไม่สมบูรณ์ เช่น "พ.ย. 2569", message ข้อความเต็ม)
    private function change_room_overdue($room)
    {
        if(!$room->occupancy_id){
            return null;
        }
        $bills = RentBill::with(['payment_list', 'receipt.payment_list'])
                            ->where('ref_room_id', $room->id)
                            ->where('ref_type_id', 1)
                            ->whereIn('ref_status_id', [2, 3, 4, 5, 7])
                            ->whereHas('room_for_rent', function ($query) use ($room) {
                                $query->where('occupancy_id', $room->occupancy_id);
                            })
                            ->get()
                            ->sortBy(fn ($b) => $b->year * 100 + $b->month);
        $month_label = fn ($b) => Carbon::create((int) $b->year, (int) $b->month, 1)->locale('th')->isoFormat('MMM').' '.((int) $b->year + 543);

        $months = $bills->where('ref_status_id', '!=', 3)
                        ->filter(function ($bill) {
                            $receiptTotal = $bill->receipt?->where('ref_status_id', '!=', 6)->sum(fn ($r) => $r->total_amount) ?? 0;
                            return $bill->total_amount > $receiptTotal;
                        })
                        ->map($month_label)->unique()->values();
        $incomplete_months = $bills->where('ref_status_id', 3)->map($month_label)->unique()->values();

        if($months->isEmpty() && $incomplete_months->isEmpty()){
            return null;
        }
        $reasons = [];
        if($months->isNotEmpty()){
            $reasons[] = 'มีบิลค่าเช่าค้างชำระ (เดือน '.$months->implode(', ').')';
        }
        if($incomplete_months->isNotEmpty()){
            $reasons[] = 'มีบิลไม่สมบูรณ์ (เดือน '.$incomplete_months->implode(', ').')';
        }
        return [
            'room'              => $room->name,
            'months'            => $months->all(),
            'incomplete_months' => $incomplete_months->all(),
            'message'           => 'ห้อง '.$room->name.' '.implode(' และ', $reasons).' กรุณาจัดการบิลให้เรียบร้อยก่อนย้ายห้อง',
        ];
    }
    const CHANGE_ROOM_FEE = 1000; // ค่าย้ายห้อง (แก้ยอดไม่ได้ ลบออกได้)
    // ย้ายห้อง ขั้นที่ 3: ชำระเงิน = ออกบิล/ใบเสร็จย้ายห้อง (type 8) + ย้ายห้องจริง + บันทึกประวัติ (room_changes)
    public function change_room_submit(Request $request)
    {
        $request->validate([
            'old_room_id' => 'required|integer',
            'new_room_id' => 'required|integer',
            'ref_room_for_rent_id' => 'required|integer',
            'receipt_payment_channel' => 'required|in:1,2',
            'evidence_of_money_transfer' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'water_meter_start_living' => 'required|integer|min:0',
            'electricity_meter_start_living' => 'required|integer|min:0',
        ],[
            'ref_room_for_rent_id.required' => 'กรุณาเลือกผู้เช่า (หัวบิล)',
            'water_meter_start_living.*' => 'กรุณากรอกเลขมิเตอร์น้ำประปา (เข้าพัก) เป็นตัวเลข',
            'electricity_meter_start_living.*' => 'กรุณากรอกเลขมิเตอร์ค่าไฟ (เข้าพัก) เป็นตัวเลข',
            'evidence_of_money_transfer.image' => 'ไฟล์ที่เลือกต้องเป็นรูปภาพเท่านั้น',
            'evidence_of_money_transfer.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: jpeg, png, jpg, gif หรือ webp',
            'evidence_of_money_transfer.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
        ]);

        $o_room = Room::findOrFail($request->old_room_id);
        $n_room = Room::findOrFail($request->new_room_id);
        if($n_room->status != 0 || $n_room->id == $o_room->id){
            return response()->json(['errors' => ['new_room_id' => 'ห้อง '.$n_room->name.' ไม่ว่างแล้ว กรุณาเลือกห้องใหม่']], 422);
        }
        if(!in_array($o_room->status, [1, 2]) || !$o_room->occupancy_id){
            return response()->json(['errors' => ['old_room_id' => 'ห้อง '.$o_room->name.' ไม่มีผู้เช่า']], 422);
        }
        $overdue = $this->change_room_overdue($o_room);
        if($overdue){
            return response()->json(['message' => $overdue['message'], 'overdue' => $overdue], 422);
        }
        $rfr = RoomForRents::where('id', $request->ref_room_for_rent_id)
                            ->where('ref_room_id', $o_room->id)
                            ->where('occupancy_id', $o_room->occupancy_id)
                            ->first();
        if(!$rfr){
            return response()->json(['errors' => ['ref_room_for_rent_id' => 'ไม่พบผู้เช่าของห้องนี้']], 422);
        }

        // รายการชำระ: ค่าย้ายห้องคิดยอดจากฝั่ง server เสมอ (กันแก้ยอดจากหน้าเว็บ) + รายการที่เพิ่มเอง
        $items = [];
        if($request->move_fee == 1){
            $items[] = ['title' => 'ค่าย้ายห้อง', 'price' => self::CHANGE_ROOM_FEE, 'discount' => 0, 'unit' => 0];
        }
        foreach($request->payment_list['title'] ?? [] as $key => $title){
            $title = trim((string) $title);
            $price = (float) ($request->payment_list['price'][$key] ?? 0);
            if($title === '' || $price < 0){
                return response()->json(['errors' => ['payment_list' => 'กรุณากรอกรายการและจำนวนเงินให้ครบ']], 422);
            }
            $unit = 0;
            if (strpos($title, 'ค่าน้ำ') !== false || strpos($title, 'ค่าไฟฟ้า') !== false) {
                preg_match('/\((\d+)/', $title, $matches); // เลขมิเตอร์ล่าสุด เช่น ค่าน้ำ (19 - 15 = 4 ยูนิต)
                $unit = (int) ($matches[1] ?? 0);
            }
            $items[] = ['title' => $title, 'price' => $price, 'discount' => (int) ($request->payment_list['discount'][$key] ?? 0), 'unit' => $unit];
        }
        $total = collect($items)->sum(fn ($i) => $i['discount'] == 1 ? -$i['price'] : $i['price']);
        if($total < 0){
            return response()->json(['errors' => ['payment_list' => 'ยอดส่วนลดเกินยอดรวม']], 422);
        }

        $date_input = $request->receipt_payment_channel == 2 ? $request->payment_date2 : $request->payment_date;
        try {
            $payment_date = Carbon::createFromFormat('d/m/Y', $date_input)->format('Y-m-d');
        } catch (\Throwable $e) {
            return response()->json(['errors' => ['payment_date' => 'รูปแบบวันที่ไม่ถูกต้อง']], 422);
        }

        DB::beginTransaction();
        try{
            $contract = Contract::where('ref_room_id', $o_room->id)->where('occupancy_id', $o_room->occupancy_id)->orderBy('id', 'DESC')->first();
            $occupancy_id = $o_room->occupancy_id;
            $old_water_meter = $contract->water_meter_start_living ?? null;
            $old_electricity_meter = $contract->electricity_meter_start_living ?? null;

            $this->move_occupancy_to_room($o_room->id, $n_room->id);

            // ย้ายห้อง = เข้าพักใหม่: เลขมิเตอร์เข้าพักในสัญญา → เลขของห้องใหม่ (บิลแรกของห้องใหม่ใช้เลขนี้
            // ผ่าน RentBill::isFirstRentBillOfContract) — เลขเดิมเก็บไว้ใน room_changes
            if($contract){
                $contract->water_meter_start_living = (int) $request->water_meter_start_living;
                $contract->electricity_meter_start_living = (int) $request->electricity_meter_start_living;
                $contract->save();
            }

            $invoice = null;
            $receipt = null;
            $image_name = "";
            $file = null;
            if(count($items) > 0){
                $renter = Renter::find($rfr->ref_renter_id);

                $invoice = new RentBill;
                $invoice->invoice_number =  $this->generateInvoiceCode();
                $invoice->ref_room_id =  $n_room->id;
                $invoice->ref_contract_id =  $contract->id ?? null;
                $invoice->ref_room_for_rent_id  =  $rfr->id;
                $invoice->ref_status_id =  5;
                $invoice->ref_type_id =  8; // 8 = บิลย้ายห้อง
                $invoice->ref_user_id =  Auth::id();
                $invoice->month  =  date('m', strtotime($payment_date));
                $invoice->year  =  date('Y', strtotime($payment_date));
                $invoice->name  =  $request->name;
                $invoice->address  =  $request->homeland;
                $invoice->phone  =  $request->phone;
                $invoice->id_card_number  =  $request->id_card_number;
                $invoice->remark  =  $request->remark;
                $invoice->payment_channel  =  $request->receipt_payment_channel;
                $invoice->total  =  $total;
                $invoice->save();

                if($request->receipt_payment_channel == 2 && $request->file('evidence_of_money_transfer')){
                    $file = $request->file('evidence_of_money_transfer');
                    $nameExtension = $file->getClientOriginalName();
                    $image_name = pathinfo($nameExtension, PATHINFO_FILENAME).rand().'.'.pathinfo($nameExtension, PATHINFO_EXTENSION);
                }

                $receipt = new Receipt;
                $receipt->receipt_number =  $this->generateReceiptCode();
                $receipt->ref_room_id  =  $n_room->id;
                $receipt->ref_rent_bill_id  =  $invoice->id;
                $receipt->ref_contract_id  =  $invoice->ref_contract_id;
                $receipt->ref_renter_id  =  $rfr->ref_renter_id;
                $receipt->payment_format  =  1;
                $receipt->payment_channel  =  $request->receipt_payment_channel; // 1=เงินสด / 2=โอนเงิน
                $receipt->ref_bank_id  =  $request->receipt_payment_channel == 2 ? $request->ref_bank_id : null;
                $receipt->transfer_time  =  $request->receipt_payment_channel == 2 ? $request->transfer_time : null;
                $receipt->payment_date  =  $payment_date;
                $receipt->amount  =  $total;
                $receipt->ref_type_id  =  8;
                $receipt->ref_status_id  =  $total != 0 ? 2 : 5; // ใบเสร็จย้ายห้อง ที่มียอดเงิน → รอคอนเฟิร์ม (2) / ยอด 0 บาท ไม่มีอะไรให้ยืนยัน → ชำระเงิน (5)
                $receipt->evidence_of_money_transfer  =  $image_name;
                $receipt->remark  =  $request->remark;
                $receipt->ref_user_id =  Auth::id();
                $receipt->save();

                foreach($items as $item){
                    foreach([[ $invoice->id, 1 ], [ $receipt->id, 2 ]] as [$ref_payment_id, $document_type]){
                        $pay_list = new PaymentList;
                        $pay_list->title  =  $item['title'];
                        $pay_list->price  =  $item['price'];
                        $pay_list->unit  =  $item['unit'];
                        $pay_list->discount  =  $item['discount'];
                        $pay_list->ref_payment_id  =  $ref_payment_id;
                        $pay_list->document_type  =  $document_type; // 1 = บิล, 2 = ใบเสร็จ
                        $pay_list->save();
                    }
                }

                $expenses = new IncomeExpenses;
                $expenses->type  =  1;
                $expenses->label  =  "ใบเสร็จย้ายห้อง";
                $expenses->amount  =  0;
                $expenses->date  =  Carbon::now();
                $expenses->time  =  date('H:i:s');
                $expenses->ref_room_id  =  $n_room->id;
                $expenses->ref_category_id  =  3;
                $expenses->name  =  @$renter ? $renter->fullName() : '';
                $expenses->address  =  @$renter ? $renter->fullThaiAddress() : '';
                $expenses->id_card_number  =  @$renter->id_card_number;
                $expenses->phone  =  @$renter->phone;
                $expenses->ref_user_id  =  Auth::id();
                $expenses->ref_receipt_id  =  $receipt->id;
                $expenses->ref_branch_id  =  session("branch_id");
                $expenses->save();
            }

            $room_change = new RoomChange;
            $room_change->occupancy_id  =  $occupancy_id;
            $room_change->ref_contract_id  =  $contract->id ?? null;
            $room_change->ref_room_for_rent_id  =  $rfr->id;
            $room_change->ref_renter_id  =  $rfr->ref_renter_id;
            $room_change->ref_old_room_id  =  $o_room->id;
            $room_change->ref_new_room_id  =  $n_room->id;
            $room_change->change_date  =  $payment_date;
            $room_change->water_meter_start  =  (int) $request->water_meter_start_living;
            $room_change->electricity_meter_start  =  (int) $request->electricity_meter_start_living;
            $room_change->old_water_meter_start_living  =  $old_water_meter;
            $room_change->old_electricity_meter_start_living  =  $old_electricity_meter;
            $room_change->ref_rent_bill_id  =  $invoice->id ?? null;
            $room_change->ref_receipt_id  =  $receipt->id ?? null;
            $room_change->ref_branch_id  =  session("branch_id");
            $room_change->ref_user_id  =  Auth::id();
            $room_change->save();

            DB::commit();

            if($file){
                $file->move("upload/receipt/", $image_name);
            }

            return response()->json([
                'status' => true,
                'room_change_id' => $room_change->id,
                'new_room_id' => $n_room->id,
            ]);
        } catch (\Throwable $err) { // ไฟล์นี้ไม่ได้ import QueryException → จับ Throwable ให้ rollback จริง
            DB::rollBack();
            report($err);
            return response()->json(['status' => false, 'message' => 'บันทึกไม่สำเร็จ'], 500);
        }
    }
    // ย้ายผู้เช่า/สัญญา/บิล/ใบเสร็จ ของ occupancy ปัจจุบัน จากห้องเดิมไปห้องใหม่ (ต้องเรียกภายใน transaction)
    private function move_occupancy_to_room($old_room_id, $new_room_id)
    {
            $o_room = Room::find(($old_room_id));

            $rfr = RoomForRents::where('ref_room_id', $old_room_id)->where('occupancy_id', $o_room->occupancy_id)->first();
            RoomForRents::where('ref_room_id', $old_room_id)->where('occupancy_id', $o_room->occupancy_id)->update([
                'ref_room_id' => $new_room_id
            ]);
            if($rfr){
                    
                Vehicle::where('ref_room_for_rent_id', $rfr->id)->update([
                    'ref_room_id' => $new_room_id
                ]);
                
                $contract = Contract::where('ref_room_id', $old_room_id)->where('occupancy_id', $o_room->occupancy_id)->first();
                
                Contract::where('ref_room_id', $old_room_id)->where('occupancy_id', $o_room->occupancy_id)->update([
                    'ref_room_id' => $new_room_id
                ]);

                // ย้ายห้อง = ย้ายออก + เข้าพักใหม่: บิล/ใบเสร็จเก่าทุกประเภท (รวมค่าประกัน/ค่าจอง) อยู่กับห้องเดิม
                // ไม่ย้าย ref_room_id ไปห้องใหม่ (เดิมเคยย้ายทั้งหมด)
            }

            $status = Room::find(($old_room_id))->status;

            $n_room = Room::find($new_room_id);
            $n_room->occupancy_id  =  $o_room->occupancy_id;
            $n_room->status  =  $status;
            $n_room->save();

            // เลื่อนขั้น "จองล่วงหน้า" ให้เป็นห้องจองปกติ หลังผู้เช่าเดิมย้ายห้อง
            // (เหมือนตอนย้ายออกขณะมีการจองซ้อน — ปัจจุบันซ้อนได้ชั้นเดียว ใช้ FIFO เผื่ออนาคต)
            $advance_booking = RoomForRents::where('ref_room_id', $old_room_id)
                                            ->where('is_advance_booking', 1)
                                            ->where('status', 1)
                                            ->where('occupancy_id', '!=', $o_room->occupancy_id)
                                            ->orderBy('id', 'asc')
                                            ->first();
            if($advance_booking){
                $advance_booking->is_advance_booking = 0; // กลายเป็น booking ปัจจุบันของห้องเดิม
                $advance_booking->save();

                $o_room->occupancy_id  =  $advance_booking->occupancy_id;
                $o_room->status  =  1; // → ห้องจอง พร้อมให้พนักงานทำสัญญาเช่าต่อ
                $o_room->save();
            } else {
                $o_room->occupancy_id  =  0;
                $o_room->status  =  0;
                $o_room->save();
                $o_room->resetFineToDefault(); // ห้องเดิมกลับมาว่าง (ย้ายห้อง) → ค่าปรับเป็นค่าเริ่มต้น
            }
    }
    public function room_summary()
    {
        return $this->room_page_summary(session("branch_id"));

    }
    // หน้า /room ใช้แค่ ห้องจอง / ห้องว่าง / ห้องค้างชำระ / อัตราเข้าพัก
    // ไม่เรียก summary() ตัวเต็มเพราะช้ามาก (~20 วินาที, N+1)
    private function room_page_summary($branch_id)
    {
        $data = $this->summary_room_status($branch_id);

        $all_room = Room::whereHas('floor.building', function ($query) use ($branch_id) {
                                $query->where('ref_branch_id', $branch_id);
                            })->count();

        $all_booking_rented = Room::whereHas('floor.building', function ($query) use ($branch_id) {
                                        $query->where('ref_branch_id', $branch_id);
                                    })
                                    ->where('rooms.status', 2)->count();

        $data['percent'] = 0; // อัตราเข้าพัก
        if ($all_room > 0) {
            $data['percent'] = number_format((100/$all_room)*$all_booking_rented, 2);
        }

        return $data;
    }
    // เปิด/ปิด โหมดสุ่มข้อมูลทดสอบ (เก็บใน session) แล้ว redirect กลับหน้าเดิม
    public function toggle_test_data()
    {
        session(['test_data_mode' => !session('test_data_mode', false)]);
        return redirect()->back();
    }
    public function get_districts($id)
    {
        return $district = District::where('province_id', $id)->get();
    }
    public function get_subdistricts($id)
    {
        return Subdistrict::where('district_id', $id)->get();
    }
    public function get_zipcode($id)
    {
        return Subdistrict::find($id)->zip_code;
    }
    public function get_floors($id)
    {
        if($id == "all"){
            return Floor::whereHas('building', function ($query) {
                            $query->where('ref_branch_id', session("branch_id"));
                        })->get();
        }
        return Floor::where('ref_building_id', $id)->get();
    }
    public function selected(Request $request)
    {
        $data['structure'] = $request;
        // $structure = [
        //     "buildings" => [
        //         1 => [2 => [12, 13, 14]],
        //         2 => [4 => [17, 133]],
        //     ]
        // ];

        // ดึงข้อมูลชื่อจาก DB ทีละชุด
        if(@$request['buildings']){
            $data['buildings'] = Building::whereIn('id', array_keys($request['buildings']))->pluck('name', 'id');
            $data['floors'] = Floor::pluck('name', 'id');
            $data['rooms'] = Room::pluck('name', 'id');
        }else{
            if(!$request['rooms']){
                return '';
            }
            $roomIds = $request['rooms'];
            $rooms = Room::with('floor')->whereIn('id', $roomIds)->get();
            if(count($rooms) == 0){
                return view('room/selected');
            }
            $structure = [];
            foreach ($rooms as $ro) {
                $buildingId = $ro->floor->ref_building_id;
                $floorId    = $ro->floor->id;
                $roomId     = $ro->id;

                $structure[$buildingId][$floorId][] = $roomId;
                $buildings[$buildingId] = $ro->floor->building->name;
            }
            $data['structure']['buildings'] = $structure;

            $data['buildings'] = $buildings;
            $data['class'] = 'col-sm-4';
        }

            $data['floors'] = Floor::whereHas('building', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })->pluck('name', 'id');
            $data['rooms'] = Room::whereHas('floor.building', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })->pluck('name', 'id');
        // return $data;
        return view('room/selected', $data);
        
        // return view('room/selected', $data);
    }
    
    // เข้าพักทันทีโดยไม่ต้องจอง
    public function insert_check_in(Request $request)
    {
        $booking_date = Carbon::createFromFormat('d/m/Y', $request->contract_date)->format('Y-m-d');
        $date_stay = Carbon::createFromFormat('d/m/Y', $request->contract_date)->format('Y-m-d');
        $payment_received_date = Carbon::createFromFormat('d/m/Y', $request->contract_date)->format('Y-m-d');
        $occupancy_id = $this->nextOccupancyId();
        // return $request;
        try{
            // return 123;
            $renter_blacklist = Renter::where('id_card_number', $request->id_card_number)->where('blacklist_status', 1)->first();
            if ($renter_blacklist) {
                return response()->json([
                    'status' => false,
                    'message' => 'บุคคลนี้ไม่สามารถ จอง ได้ เนื่องจากถูกขึ้นบัญชีดำ <br> เหตุผล '.$renter_blacklist->blacklist_detail.'<br>'.$renter_blacklist->room_for_rent->branch->name
                ]);
            }

            DB::beginTransaction(); // ผู้เช่า + สัญญา + ใบเสร็จ สำเร็จพร้อมกัน ไม่งั้นย้อนทั้งหมด
            $room = Room::find($request->room_id);

            $renter = new Renter;
            $renter->ref_branch_id  =  session("branch_id");
            $renter->prefix  =  $request->prefix;
            $renter->name  =  $request->name;
            $renter->surname  =  $request->surname;
            $renter->phone  =  $request->phone;
            $renter->id_card_number  =  $request->id_card_number;
            $renter->address  =  $request->address;
            $renter->ref_subdistrict_id  =  $request->ref_subdistrict_id;
            $renter->ref_district_id  =  $request->ref_district_id;
            $renter->ref_province_id  =  $request->ref_province_id;
            $renter->zipcode  =  $request->zipcode;
            $renter->booking_date  =  $booking_date;
            $renter->booking_channel  =  'จองโดยตรงกับที่พัก';
            $renter->save();
                    
                $r_f_r = new RoomForRents;
                $r_f_r->occupancy_id  =  $occupancy_id;
                $r_f_r->date_stay  =  $date_stay;
                $r_f_r->ref_room_id  =  $request->room_id;
                $r_f_r->ref_floor_id  =  $room->ref_floor_id;
                $r_f_r->ref_building_id  =  $room->floor->ref_building_id;
                $r_f_r->ref_branch_id  =  session("branch_id");
                $r_f_r->ref_renter_id  =  $renter->id;
                $r_f_r->ref_user_id  =  Auth::id();
                $r_f_r->deposit  =  0;
                $r_f_r->payment_method  =  1;
                $r_f_r->payment_received_date  =  $payment_received_date;
                $r_f_r->save();
                
                    // $update_room = Room::find($r_n->id);
                    $room->occupancy_id  =  $occupancy_id;
                    $room->status  =  1;
                    $room->save();
                            
            // $merged = array_merge($insert, $request);
            $request->merge([
                'check_in' => 1,
                'ref_room_id' => $request->room_id,
                'ref_renter_id' => $renter->id
            ]);
            $result = $this->insert_contract($request);

            // ไม่ส่ง message กลับเมื่อสำเร็จ เพราะ JS ฝั่งหน้าเข้าพักใช้ message เป็นตัวเช็ค error
            $ids = $result instanceof \Illuminate\Http\JsonResponse ? $result->getData(true) : [];
            if (empty($ids['success'])) {
                DB::rollBack();
                return response()->json(['message' => $ids['message'] ?? 'บันทึกไม่สำเร็จ']);
            }
            DB::commit();

            return response()->json([
                'rent_bill_id' => $ids['rent_bill_id'] ?? null,
                'contract_id'  => $ids['contract_id'] ?? null,
            ]);
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        } catch (\Throwable $err) {
            DB::rollBack(0); // ย้อนทุกชั้น (insert_contract/insert_receipt เปิด transaction ซ้อน) เช่น validation สลิปโอนเงินไม่ผ่าน → Laravel ตอบ 422 พร้อม errors
            throw $err;
        }
        //
    }
/// ทำสัญญา
    public function insert_contract(Request $request) /// ทำสัญญา
    {
        // ชำระค่าประกันพร้อมทำสัญญา (ออกใบเสร็จเมื่อมี payment_channel) — เฉพาะผู้มีสิทธิ์ชำระเงิน
        if (!\Illuminate\Support\Facades\Gate::allows('permission', \App\Models\Permission::DEPOSIT_PAYMENT)) {
            $request->request->remove('payment_channel');
        }

        DB::beginTransaction();
    // return $request;
        try{
            $contract_date = Carbon::createFromFormat('d/m/Y', $request->contract_date)->format('Y-m-d');
        // return $request->contract;
        
            $year = Carbon::now()->year;
            $month = Carbon::now()->month - 1;

            // ดึงเลขล่าสุดครั้งเดียว (scope ด้วย prefix ของเลข invoice กันเลขซ้ำ)
            $invoicePrefix = 'INV' . $year . str_pad($month, 2, '0', STR_PAD_LEFT);
            $sequence = RentBill::maxInvoiceSequence($invoicePrefix);

            foreach($request->contract as $row){
                $pay = [];
            // return $row;
                $room = Room::find($row['ref_room_id'] ?? $request->ref_room_id); //save อยู่ข้างล่าง
                if(@$row['deduction_booking_date']){
                    $deduction_booking_date = Carbon::createFromFormat('d/m/Y', $row['deduction_booking_date'])->format('Y-m-d');
                }
                
                // ฟอร์มไม่ส่ง ref_renter_id มา (เช่น dropdown ผู้เช่าค้างที่ตัวเลือก placeholder) → หาเองจากผู้เช่าปัจจุบันของห้อง (occupancy เดียวกัน)
                $renterId = $request->ref_renter_id;
                if (empty($renterId) || !is_numeric($renterId)) {
                    $renterId = RoomForRents::where('ref_room_id', $room->id)
                        ->where('occupancy_id', $room->occupancy_id)
                        ->where('status', 1)
                        ->where('is_advance_booking', 0)
                        ->latest('id')
                        ->value('ref_renter_id');
                }
                if (empty($renterId)) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'ไม่พบผู้เช่าของห้อง '.$room->name.' กรุณาเลือกผู้เช่าก่อนทำสัญญา']);
                }

                $contract = new Contract;

                $contract->occupancy_id  =  $room->occupancy_id;
                $contract->ref_renter_id  =  $renterId;
                // $contract->homeland  =  $request->homeland;
                $contract->phone  =  $request->phone;
                $contract->id_card_number  =  $request->id_card_number; 
                $contract->address  =  $request->address;
                $contract->contract_date  =  $contract_date;
                $contract->period  =  $request->period;
                $contract->remark  =  $request->remark;

                $contract->ref_room_id  =  $row['ref_room_id'] ?? $request->ref_room_id;
                    $contracts = $row['deposit'];
                    $security_deposit = collect($contracts)->sum(function ($item) { // รวมจำนวนเงิน ค่าประกัน security_deposit ทั้งหมด
                        return (float) $item['security_deposit'];
                    });
                $contract->security_deposit  = $security_deposit;
                $contract->deduction_booking_amount  =  $row['deduction_booking_amount'] ?? 0;
                $contract->deduction_booking_date  =  $deduction_booking_date ?? null;
                $contract->receipt_no  =  $row['receipt_no'] ?? null;
                $contract->water_meter_start_living  =  @$row['water_meter_start_living'];
                $contract->electricity_meter_start_living  =  @$row['electricity_meter_start_living'];
                // เอารายการเฟอร์นิเจอร์/แอร์ในบิลไหม (default ทุกเดือนของผู้เช่ารายนี้) ; ฟอร์มที่ไม่มีช่องติ๊ก (ทำสัญญาหลายห้อง) → เอา
                foreach (\App\Services\RoomRentLines::ITEMS as [$itemTitle, $useColumn]) {
                    $contract->{$useColumn} = array_key_exists($useColumn, $row) ? (int) (bool) $row[$useColumn] : 1;
                }
                $contract->save();

                // เข้าพักหลังวันทำบิลของเดือนนี้ (branches.billing_date) → ไม่สร้างบิลค่าเช่าเดือนนี้
                // บิลค่าเช่าเดือนแรกจะเป็นเดือนถัดไป (cron bills:generate-monthly-rent สร้างให้เมื่อถึงวันทำบิล)
                // เดือนที่มีวันน้อยกว่า billing_date (เช่น ตั้ง 31 แต่ ก.พ.) → ใช้วันสุดท้ายของเดือน ; สาขาไม่ได้ตั้ง → สร้างบิลตามเดิม
                $billingDay = (int) Branch::where('id', $room->floor->building->ref_branch_id ?? session('branch_id'))->value('billing_date');
                $r_b_room = null;
                $r_f_r = RoomForRents::where('ref_room_id', $row['ref_room_id'] ?? $request->ref_room_id)->where('is_advance_booking', 0)->latest()->first();
                $createRentBill = true;
                if ($billingDay > 0) {
                    $billingDateThisMonth = Carbon::now()->startOfMonth()->day(min($billingDay, Carbon::now()->daysInMonth))->format('Y-m-d');
                    $createRentBill = $contract_date <= $billingDateThisMonth;
                }

                if ($createRentBill) {
                $prevMonth = (int)date('m') - 1;
                $prevYear = (int)date('Y');

                if ($prevMonth < 1) {
                    $prevMonth = 12;
                    $prevYear -= 1;
                }

                $prevMonth = str_pad($prevMonth, 2, '0', STR_PAD_LEFT);

                
                $meterPrevious = Meter::where('ref_room_id', $room->id)->where('month', $prevMonth)->where('year', $prevYear)->first();
                $meter = Meter::where('ref_room_id', $room->id)->where('month', date('m'))->where('year', date('Y'))->first();
                // dd($meter);

                // บิลใบนี้คือบิลค่าเช่าเดือนแรกของผู้เช่า → เลขตั้งต้น = เลขมิเตอร์แรกเข้าในสัญญาเสมอ
                // (ไม่ว่าวันที่ทำสัญญาจะเป็นเดือนนี้หรือเดือนก่อน ๆ)
                $water_start_bill = (int) $row['water_meter_start_living'];
                $ele_start_bill   = (int) $row['electricity_meter_start_living'];

                $current_month_usage_water = (int)$meter->water_unit - $water_start_bill;
                $current_month_usage_electricity = (int)$meter->electricity_unit - $ele_start_bill;

                $prevMonth = str_pad($prevMonth, 2, '0', STR_PAD_LEFT);

                // $electricity_unit = $this->find_meter_by_name($room->name);
                
                $r_b_room = new RentBill;  // สร้างบิลค่าเช่าห้อง สำหรับ 
                $r_b_room->ref_room_for_rent_id  =  $r_f_r->id;
                $r_b_room->month  =  date('m');
                $r_b_room->year  =  date('Y');
                $r_b_room->previous_electricity_unit  =  $ele_start_bill;
                $r_b_room->electricity_unit  =  $meter->electricity_unit;
                $electricity_cal_price = $room->ele_baht_per_unit*$current_month_usage_electricity;

                if($room->how_to_cal_ele == 3 && $electricity_cal_price < $room->minimum_ele_bill){ // ค่าไฟ: 3 = ขั้นต่ำเป็นจำนวนเงิน (ค่าน้ำใช้ 4)
                    $electricity_cal_price = $room->minimum_ele_bill;
                }
                $r_b_room->electricity_amount  =  $electricity_cal_price;

                $r_b_room->previous_water_unit  =  $water_start_bill;
                $r_b_room->water_unit  =  (int)$meter->water_unit;
                
                $water_cal_price = $room->water_baht_per_unit*$current_month_usage_water;
                
                if($room->how_to_cal_water == 4 && $water_cal_price < $room->minimum_water_bill){
                    $water_cal_price = $room->minimum_water_bill;
                }
                $r_b_room->water_amount  =  $water_cal_price;

                // ปิดไว้: การบันทึกสัญญา "ไม่" เขียนทับเลขมิเตอร์ในเมนูมิเตอร์
                // เลขมิเตอร์เข้าพักเก็บไว้ที่สัญญา/บิลเท่านั้น (previous_*_unit) หน้ามิเตอร์เป็นข้อมูลของฝั่งมิเตอร์เอง
                // ถ้าต้องการให้กลับมาเขียนทับเหมือนเดิม ให้เปิดคอมเมนต์ข้างล่างนี้
                // // อัปเดตเลขมิเตอร์น้ำปัจจุบัน (หน้ามิเตอร์) ของห้องนั้น เดือนปัจจุบัน ให้ตรงกับเลขเข้าพักที่กรอกในสัญญา
                // // อัปเดตเฉพาะ record ที่มีอยู่ ไม่สร้างใหม่
                // if ($meter) {
                //     $meter->water_unit  =  (int) $row['water_meter_start_living'];
                //     $meter->save();
                // }

                    $receipt = new Receipt;

$sequence++;

    $invoiceCode = 'INV'. $year
                        . str_pad($month, 2, '0', STR_PAD_LEFT)
                        . str_pad($sequence, 6, '0', STR_PAD_LEFT);

                $r_b_room->invoice_number =  $invoiceCode;
                $r_b_room->ref_room_id =  $row['ref_room_id'] ?? $request->ref_room_id;
                $r_b_room->ref_contract_id =  $contract->id;
                $r_b_room->ref_status_id =  3; // 3 = ไม่สมบูรณ์ / ค้างชำระ
                $r_b_room->ref_type_id =  1; // 1 = ค่าเช่าห้อง
                $r_b_room->ref_user_id =  Auth::id();
                $r_b_room->save();
                } // end if ($createRentBill)

                $r_b = new RentBill; // สร้างบิลค่าประกันห้อง
                $r_b->ref_room_for_rent_id  =  $r_f_r->id;
                $r_b->month  =  date('m');
                $r_b->year  =  date('Y');
                $r_b->electricity_unit  =  0;
                $r_b->electricity_amount  =  0;
                $r_b->water_unit  =  0;
                $r_b->water_amount  =  0;
                
$sequence++;

    $invoiceCode = 'INV'. $year
                        . str_pad($month, 2, '0', STR_PAD_LEFT)
                        . str_pad($sequence, 6, '0', STR_PAD_LEFT);

                $r_b->invoice_number  =  $invoiceCode;
                $r_b->ref_room_id =  $row['ref_room_id'] ?? $request->ref_room_id;
                $r_b->ref_contract_id =  $contract->id;
                $r_b->ref_status_id =  7; // 7 = ค้างชำระ
                $r_b->ref_type_id =  2; // 2 = ค่าประกันห้อง
                $r_b->ref_user_id =  Auth::id();
                $r_b->remark  =  $request->remark;
                $r_b->save();
                
                foreach($row['deposit'] as $d_i => $r){
                    if ($d_i != 0 && (float) ($r['security_deposit'] ?? 0) <= 0) continue; // รายการเสริมที่ไม่กรอก/0 (เช่น ค่าคีย์การ์ด) ไม่ต้องสร้าง — แถวแรก เงินประกันห้อง บังคับกรอกอยู่แล้ว
                    $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
                    $pay_list->title  =  $r['title'];
                    $pay_list->price  =  $r['security_deposit'];
                    $pay_list->ref_payment_id  =  $r_b->id;
                    $pay_list->document_type  =  1;
                    $pay_list->save();
                    
                    $pay['payment_list']['title'][]  =  $r['title'];
                    $pay['payment_list']['price'][]  =  $r['security_deposit'];
                    $pay['payment_list']['discount'][]  =  0;
                    $pay['payment_list']['id'][]  =  $pay_list->id;
                }
                if($request->check_in == null){
                    if($row['deduction_booking_amount'] > 0){
                        $pay_list = new PaymentList; // สร้างรายการ ค่าห้อง
                        $pay_list->title  =  "หักจากค่าจองห้องพัก";
                        $pay_list->price  =  $row['deduction_booking_amount'];
                        $pay_list->ref_payment_id  =  $r_b->id;
                        $pay_list->document_type  =  1;
                        $pay_list->discount  =  1;
                        $pay_list->save();
                        
                        $pay['payment_list']['title'][]  =  'หักจากค่าจองห้องพัก';
                        $pay['payment_list']['price'][]  =  $row['deduction_booking_amount'];
                        $pay['payment_list']['discount'][]  =  1;
                        $pay['payment_list']['id'][]  =  $pay_list->id;
                    }
                }
                if ($r_b_room) {
                // สร้างรายการ ค่าห้อง + ค่าเช่าเฟอร์นิเจอร์ + ค่าเช่าแอร์ แยกบรรทัดตามเมนูตั้งค่าค่าเช่าห้อง
                \App\Services\RoomRentLines::create($r_b_room->id, $room, "ค่าเช่าห้อง (Room rate) $room->name เดือน ".(date('m'))."/".date('Y'), $contract);
                
                $pay_list = new PaymentList; // สร้างรายการ ค่าน้ำ
                $pay_list->title  =  "ค่าน้ำ (Water rate) เดือน ".(date('m'))." ("; 
                $pay_list->unit  =  (int)$meter->water_unit;
                $pay_list->price  =  $water_cal_price;
                $pay_list->ref_payment_id  =  $r_b_room->id;
                $pay_list->document_type  =  1;
                $pay_list->save();

                $pay_list = new PaymentList; // สร้างรายการ ค่าไฟ
                $pay_list->title  =  "ค่าไฟฟ้า (Electrical rate) เดือน ".(date('m'))." (".(int)$meter->electricity_unit." - ".$ele_start_bill." = ".(int)$current_month_usage_electricity." ยูนิต)";
                $pay_list->unit  =  (int)$meter->electricity_unit;
                $pay_list->price  =  $electricity_cal_price;
                $pay_list->ref_payment_id  =  $r_b_room->id;
                $pay_list->document_type  =  1;
                $pay_list->save();
                }

                RoomHasService::where('ref_room_id', $row['ref_room_id'] ?? $request->ref_room_id)->delete(); // ลบค่าบริการห้อง เพื่อ สร้างใหม่
                if(@$request->ref_service_id){
                    foreach($request->ref_service_id as $ser){ // for เพื่อสร้าง ค่าบริการห้องใหม่
                        
                        $insert = new RoomHasService;
                        $insert->ref_room_id  =  $row['ref_room_id'] ?? $request->ref_room_id;
                        $insert->ref_service_id  =  $ser;
                        $insert->price  =  $request->service_price[$ser];
                        $insert->save();
                        if (!$r_b_room) continue; // ไม่มีบิลค่าเช่าเดือนนี้ — ค่าบริการจะเข้าบิลเดือนถัดไปเอง (syncBillServicesDiscounts)

                        $payment_list_title = Service::find($ser)->name;
                        $pay_list = new PaymentList;
                        $pay_list->title  =  $payment_list_title;
                        $pay_list->price  =  $request->service_price[$ser];
                        $pay_list->ref_payment_id  =  $r_b_room->id;
                        $pay_list->document_type  =  1;
                        $pay_list->save();
                    }
                }
                RoomHasDiscount::where('ref_room_id', $row['ref_room_id'] ?? $request->ref_room_id)->delete(); // ลบส่วนลดห้อง เพื่อ สร้างใหม่
                if(@$request->ref_discount_id){
                    foreach($request->ref_discount_id as $dis){ // for เพื่อสร้าง ส่วนลดห้อง ใหม่

                        $insert = new RoomHasDiscount;
                        $insert->ref_room_id  =  $row['ref_room_id'] ?? $request->ref_room_id;
                        $insert->ref_discount_id  =  $dis;
                        $insert->price  =  $request->discount_price[$dis];
                        $insert->save();
                        if (!$r_b_room) continue; // ไม่มีบิลค่าเช่าเดือนนี้ — ส่วนลดจะเข้าบิลเดือนถัดไปเอง (syncBillServicesDiscounts)

                        $payment_list_title = Discount::find($dis)->name;

                        $pay_list = new PaymentList;
                        $pay_list->title  =  $payment_list_title;
                        $pay_list->price  =  $request->discount_price[$dis];
                        $pay_list->ref_payment_id  =  $r_b_room->id;
                        $pay_list->document_type  =  1; // 1 = ใบแจ้งหนี้ หรือ ใบเรียกเก็บเงิน
                        $pay_list->discount  =  1; // 1 = ส่วนลด
                        $pay_list->save();

                    }
                }
                
                if ($r_b_room) {
                    $update_r_1 = RentBill::find($r_b_room->id);
                    $update_r_1->total = $update_r_1->total_amount;
                    $update_r_1->save();
                }

                $update_r_2 = RentBill::find($r_b->id);
                $update_r_2->total = $update_r_2->total_amount;
                $update_r_2->save();
                // return 333;

                $room->status = 2;
                $room->save();

                if(@$request->payment_channel){

                    $pay['payment_format']  =  1;
                    $pay['ref_room_id']  =  $room->id;
                    $pay['ref_rent_bill_id']  =  $r_b->id;
                    $pay['ref_contract_id']  =  $contract->id;
                    $pay['ref_renter_id']  =  $request->ref_renter_id;
                    $pay['amount']  =  $update_r_2->total_amount;
                    $pay['ref_type_id']  =  2;

                    // แบ่งจ่าย (หน้าเข้าพัก): เอายอดที่จ่ายครั้งนี้ไล่ตัดรายการเงินประกันตามลำดับ — ส่วนที่เหลือชำระต่อที่หน้าห้องพัก
                    if ($request->payment_format == 2) {
                        $pay_amount = (float) $request->pay_amount;
                        if ($pay_amount <= 0 || $pay_amount > $update_r_2->total_amount) {
                            DB::rollBack();
                            return response()->json(['success' => false, 'message' => 'ยอดแบ่งจ่ายต้องมากกว่า 0 และไม่เกิน '.number_format($update_r_2->total_amount).' บาท']);
                        }
                        $remaining = $pay_amount;
                        $split = [];
                        foreach ($pay['payment_list']['title'] as $k => $title) {
                            if ($pay['payment_list']['discount'][$k] == 1 || $remaining <= 0) continue;
                            $part = min($remaining, (float) $pay['payment_list']['price'][$k]);
                            $remaining -= $part;
                            $split['title'][]    = $title;
                            $split['price'][]    = $part;
                            $split['discount'][] = 0;
                            $split['id'][]       = $pay['payment_list']['id'][$k];
                        }
                        $pay['payment_list'] = $split;
                        $pay['amount'] = $pay_amount;
                    }

                    $merged = array_merge($pay, $request->all());
                    $receiptRequest = new Request($merged);
                    $receiptRequest->files = $request->files; // ส่งสลิปโอนเงินต่อ (new Request ไม่พาไฟล์มาด้วย)
                    if ($this->insert_receipt($receiptRequest) !== true) {
                        DB::rollBack();
                        return response()->json(['success' => false, 'message' => 'บันทึกการชำระเงินไม่สำเร็จ']);
                    }

                }
                
            }
            
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'บันทึกเรียบร้อยแล้ว',
                'rent_bill_id' => $r_b->id,
                'contract_id' => $contract->id,
            ]);
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }

/// สร้างบิลค่าเช่าเอง เลือกเดือน เลือกห้อง
    public function create_rent_bill(Request $request) // สร้างบิลค่าเช่าของเดือนที่เลือก จาก modal ห้องที่ค้างบิล
    {
        DB::beginTransaction();
        $month   = str_pad((int) $request->month, 2, '0', STR_PAD_LEFT); // '05'
        $year    = (int) $request->year;                                 // 2026
        $roomIds = $request->rooms ?? [];                                // array ของ ref_room_id

        if (empty($roomIds)) {
            return response()->json(['success' => false, 'message' => 'กรุณาเลือกห้องอย่างน้อย 1 ห้อง'], 422);
        }

        $targetDate = Carbon::create($year, (int) $month, 1)->endOfMonth();

        // เดือน/ปี ก่อนหน้า สำหรับใช้เป็น baseline ของมิเตอร์
        $prevMonthNum = (int) $month - 1;
        $prevYear     = $year;
        if ($prevMonthNum < 1) {
            $prevMonthNum = 12;
            $prevYear -= 1;
        }
        $prevMonth = str_pad($prevMonthNum, 2, '0', STR_PAD_LEFT);

        try {
            // เลขลำดับ invoice ล่าสุด (scope ด้วย prefix ของเลข invoice กันเลขซ้ำ)
            $invoicePrefix = 'INV' . $year . $month;
            $sequence = RentBill::maxInvoiceSequence($invoicePrefix);

            $created = 0;
            $skipped = [];

            foreach ($roomIds as $roomId) {
                $room = Room::find($roomId);
                if (empty($room)) {
                    continue;
                }

                // กันสร้างบิลค่าเช่าซ้ำ (เดือน/ปี/ห้อง เดียวกัน)
                $exists = RentBill::where('ref_type_id', 1)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->where('ref_room_id', $roomId)
                    ->first();
                if (!empty($exists)) {
                    $skipped[] = $room->name;
                    continue;
                }

                $contract = Contract::where('ref_room_id', $roomId)
                    ->whereDate('contract_date', '<=', $targetDate)
                    ->latest('contract_date')
                    ->first();

                $r_f_r = RoomForRents::where('ref_room_id', $roomId)->where('is_advance_booking', 0)->latest('id')->first();

                // baseline = เลขมิเตอร์เดือนก่อนหน้า; ถ้าไม่มีใช้เลขเริ่มต้นจากสัญญา
                $meterPrevious = Meter::where('ref_room_id', $roomId)->where('month', $prevMonth)->where('year', $prevYear)->first();
                $waterStart    = $meterPrevious ? (int) $meterPrevious->water_unit       : (int) ($contract->water_meter_start_living ?? 0);
                $eleStart      = $meterPrevious ? (int) $meterPrevious->electricity_unit : (int) ($contract->electricity_meter_start_living ?? 0);

                // ถ้าบิลเดือนนี้คือ "บิลค่าเช่าเดือนแรก" ของสัญญา ให้ใช้เลขมิเตอร์เข้าพักในสัญญาเป็นตัวตั้งต้น
                // แทนมิเตอร์เดือนก่อนหน้า เพราะผู้เช่าเพิ่งเข้าพัก ไม่ควรคิดหน่วยของผู้เช่าเดิม
                // (บิลแรกอาจเป็นเดือนถัดจากเดือนที่ทำสัญญา ถ้าเข้าพักหลังวันทำบิล)
                if ($contract && $contract->water_meter_start_living !== null && $contract->electricity_meter_start_living !== null
                    && RentBill::isFirstRentBillOfContract($contract, $year, $month)) {
                    $waterStart = (int) ($contract->water_meter_start_living ?? 0);
                    $eleStart   = (int) ($contract->electricity_meter_start_living ?? 0);
                }

                // มิเตอร์ของเดือนที่เลือก
                $meter = Meter::where('ref_room_id', $roomId)->where('month', $month)->where('year', $year)->first();

                if ($meter) {
                    $waterCurrent = (int) $meter->water_unit;
                    $eleCurrent   = (int) $meter->electricity_unit;

                    $usageWater = max(0, $waterCurrent - $waterStart);
                    $usageEle   = max(0, $eleCurrent - $eleStart);

                    $waterAmount = $room->water_baht_per_unit * $usageWater;
                    if ($room->how_to_cal_water == 4 && $waterAmount < $room->minimum_water_bill) {
                        $waterAmount = $room->minimum_water_bill;
                    }

                    $eleAmount = $room->ele_baht_per_unit * $usageEle;
                    if ($room->how_to_cal_ele == 3 && $eleAmount < $room->minimum_ele_bill) { // ค่าไฟ: 3 = ขั้นต่ำเป็นจำนวนเงิน (ค่าน้ำใช้ 4)
                        $eleAmount = $room->minimum_ele_bill;
                    }
                } else {
                    // ไม่มีมิเตอร์ของเดือนนี้ → คิดค่าน้ำ/ไฟ = 0
                    $waterCurrent = $waterStart;
                    $eleCurrent   = $eleStart;
                    $usageWater   = 0;
                    $usageEle     = 0;
                    $waterAmount  = 0;
                    $eleAmount    = 0;
                }

                $sequence++;
                $invoiceCode = 'INV' . $year . $month . str_pad($sequence, 6, '0', STR_PAD_LEFT);

                $r_b_room = new RentBill;
                $r_b_room->ref_room_for_rent_id    = $r_f_r->id ?? null;
                $r_b_room->month                   = $month;
                $r_b_room->year                    = $year;
                $r_b_room->previous_water_unit     = $waterStart;
                $r_b_room->water_unit              = $waterCurrent;
                $r_b_room->water_amount            = $waterAmount;
                $r_b_room->previous_electricity_unit = $eleStart;
                $r_b_room->electricity_unit        = $eleCurrent;
                $r_b_room->electricity_amount      = $eleAmount;
                $r_b_room->invoice_number          = $invoiceCode;
                $r_b_room->ref_room_id             = $roomId;
                $r_b_room->ref_contract_id         = $contract->id ?? null;
                $r_b_room->ref_status_id           = 3; // 3 = ไม่สมบูรณ์ / ค้างชำระ
                $r_b_room->ref_type_id             = 1; // 1 = ค่าเช่าห้อง
                $r_b_room->ref_user_id             = Auth::id();
                $r_b_room->save();

                // ค่าห้อง + ค่าเช่าเฟอร์นิเจอร์ + ค่าเช่าแอร์ แยกบรรทัดตามเมนูตั้งค่าค่าเช่าห้อง
                \App\Services\RoomRentLines::create($r_b_room->id, $room, "ค่าเช่าห้อง (Room rate) $room->name เดือน $month/$year");

                $pay_list = new PaymentList; // ค่าน้ำ
                // title เป็นแค่ prefix เปิดวงเล็บ ส่วน "(current - previous = usage ยูนิต)" view จะ render ต่อเองพร้อมช่องแก้ไข
                // (ถ้าใส่ตัวเลขเต็มมาด้วยจะซ้ำกับ widget ใน view)
                $pay_list->title          = "ค่าน้ำ (Water rate) เดือน $month (";
                $pay_list->unit           = $waterCurrent;
                $pay_list->price          = $waterAmount;
                $pay_list->ref_payment_id = $r_b_room->id;
                $pay_list->document_type  = 1;
                $pay_list->save();

                $pay_list = new PaymentList; // ค่าไฟ
                $pay_list->title          = "ค่าไฟฟ้า (Electrical rate) เดือน $month ($eleCurrent - $eleStart = $usageEle ยูนิต)";
                $pay_list->unit           = $eleCurrent;
                $pay_list->price          = $eleAmount;
                $pay_list->ref_payment_id = $r_b_room->id;
                $pay_list->document_type  = 1;
                $pay_list->save();

                // ค่าบริการของห้อง (จากเมนูค่าบริการส่วนลด)
                $services = RoomHasService::where('ref_room_id', $roomId)->get();
                foreach ($services as $svc) {
                    $pay_list = new PaymentList;
                    $pay_list->title          = optional($svc->service)->name ?? 'ค่าบริการ';
                    $pay_list->price          = $svc->price;
                    $pay_list->ref_payment_id = $r_b_room->id;
                    $pay_list->document_type  = 1;
                    $pay_list->save();
                }

                // ส่วนลดของห้อง (จากเมนูค่าบริการส่วนลด)
                $discounts = RoomHasDiscount::where('ref_room_id', $roomId)->get();
                foreach ($discounts as $dis) {
                    $pay_list = new PaymentList;
                    $pay_list->title          = optional($dis->discount)->name ?? 'ส่วนลด';
                    $pay_list->price          = $dis->price;
                    $pay_list->ref_payment_id = $r_b_room->id;
                    $pay_list->document_type  = 1; // 1 = ใบแจ้งหนี้
                    $pay_list->discount       = 1; // 1 = ส่วนลด
                    $pay_list->save();
                }

                $update_r_1 = RentBill::find($r_b_room->id);
                $update_r_1->total = $update_r_1->total_amount;
                $update_r_1->save();

                $created++;
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "สร้างบิลค่าเช่าสำเร็จ $created ห้อง" . (count($skipped) ? ' (ข้าม ' . count($skipped) . ' ห้องที่มีบิลแล้ว)' : ''),
                'created'  => $created,
                'skipped'  => $skipped,
            ]);
        } catch (\Exception $err) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $err->getMessage()], 500);
        }
    }


////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // บิลค่าประกันของสัญญา + แก้ไขได้ไหม (แก้ได้เมื่อยังไม่มีบิล หรือ ไม่มีใบเสร็จเงินประกันที่ยังไม่ถูกยกเลิก)
    private function deposit_bill_state($contract_id)
    {
        $bill = RentBill::where('ref_type_id', 2)->where('ref_contract_id', $contract_id)->first();

        $has_active_receipt = Receipt::where('ref_type_id', 2)
                                    ->where('ref_status_id', '!=', 6)
                                    ->where(function ($q) use ($contract_id, $bill) {
                                        $q->where('ref_contract_id', $contract_id);
                                        if ($bill) {
                                            $q->orWhere('ref_rent_bill_id', $bill->id);
                                        }
                                    })
                                    ->exists();

        return [$bill, !$has_active_receipt];
    }

    public function update_contract(Request $request, $id)
    {
        DB::beginTransaction();
        try{
            $contract_date = Carbon::createFromFormat('d/m/Y', $request->contract_date)->format('Y-m-d');
        // return $request->contract;
            foreach($request->contract as $row){
            // return $row;

                $renter = Renter::find($request->ref_renter_id);
                // $renter->prefix  =  $request->prefix;
                $renter->name  =  explode(' ', $request->name)[0];
                $renter->surname  =  @explode(' ', $request->name)[1];
                $renter->phone  =  $request->phone;
                $renter->id_card_number  =  $request->id_card_number;
                $renter->address  =  $request->address;
                $renter->save();
            
                $update = Contract::find($id);

                $update->ref_renter_id  =  $request->ref_renter_id;
                // $update->homeland  =  $request->homeland;
                $update->phone  =  $request->phone;
                $update->id_card_number  =  $request->id_card_number; 
                $update->address  =  $request->address;
                $update->contract_date  =  $contract_date;
                $update->period  =  $request->period;
                $update->remark  =  $request->remark;

                $update->ref_room_id  =  $row['ref_room_id'];
                $update->water_meter_start_living  =  $row['water_meter_start_living'];
                $update->electricity_meter_start_living  =  $row['electricity_meter_start_living'];
                $update->save();

                // บิลค่าประกัน: สร้าง/แก้ไขได้เฉพาะเมื่อยังไม่มีการชำระ (ไม่มีใบเสร็จ หรือ ใบเสร็จเงินประกันถูกยกเลิกหมดแล้ว)
                $deposit_items = collect($row['deposit'] ?? [])->filter(function ($item) {
                    return trim($item['title'] ?? '') !== '' && (float) ($item['security_deposit'] ?? 0) > 0;
                });
                if ($deposit_items->isNotEmpty()) {
                    [$r_b, $can_edit_deposit] = $this->deposit_bill_state($update->id);

                    if ($can_edit_deposit) {
                        if (!$r_b) {
                            // ยังไม่มีบิลค่าประกัน -> สร้างใหม่ (รูปแบบเดียวกับ insert_contract)
                            $r_f_r = RoomForRents::where('ref_room_id', $row['ref_room_id'])->where('occupancy_id', $update->occupancy_id)->where('ref_renter_id', $update->ref_renter_id)->latest()->first()
                                    ?? RoomForRents::where('ref_room_id', $row['ref_room_id'])->where('occupancy_id', $update->occupancy_id)->latest()->first()
                                    ?? RoomForRents::where('ref_room_id', $row['ref_room_id'])->where('is_advance_booking', 0)->latest()->first();

                            $invoicePrefix = 'INV' . Carbon::now()->year . str_pad(Carbon::now()->month - 1, 2, '0', STR_PAD_LEFT);
                            $sequence = RentBill::maxInvoiceSequence($invoicePrefix) + 1;

                            $r_b = new RentBill;
                            $r_b->ref_room_for_rent_id  =  $r_f_r->id ?? null;
                            $r_b->month  =  date('m');
                            $r_b->year  =  date('Y');
                            $r_b->electricity_unit  =  0;
                            $r_b->electricity_amount  =  0;
                            $r_b->water_unit  =  0;
                            $r_b->water_amount  =  0;
                            $r_b->invoice_number  =  $invoicePrefix . str_pad($sequence, 6, '0', STR_PAD_LEFT);
                            $r_b->ref_room_id =  $row['ref_room_id'];
                            $r_b->ref_contract_id =  $update->id;
                            $r_b->ref_type_id =  2; // 2 = ค่าประกันห้อง
                            $r_b->ref_user_id =  Auth::id();
                            $r_b->remark  =  $request->remark;
                            $r_b->ref_status_id =  7; // 7 = ค้างชำระ
                            $r_b->save();

                            if ($update->deduction_booking_amount > 0) {
                                $pay_list = new PaymentList;
                                $pay_list->title  =  "หักจากค่าจองห้องพัก";
                                $pay_list->price  =  $update->deduction_booking_amount;
                                $pay_list->ref_payment_id  =  $r_b->id;
                                $pay_list->document_type  =  1;
                                $pay_list->discount  =  1;
                                $pay_list->save();
                            }
                        } else {
                            // มีบิลอยู่แล้ว -> ลบรายการเงินประกันเดิม (คงรายการหักค่าจองไว้) แล้วสร้างใหม่ตามฟอร์ม
                            PaymentList::where('ref_payment_id', $r_b->id)->where('document_type', 1)->where('discount', 0)->delete();
                        }

                        foreach ($deposit_items as $item) {
                            $pay_list = new PaymentList;
                            $pay_list->title  =  $item['title'];
                            $pay_list->price  =  $item['security_deposit'];
                            $pay_list->ref_payment_id  =  $r_b->id;
                            $pay_list->document_type  =  1;
                            $pay_list->save();
                        }

                        $r_b = RentBill::find($r_b->id);
                        $r_b->total = $r_b->total_amount;
                        $r_b->ref_status_id =  7; // ไม่มีใบเสร็จที่ใช้งานอยู่ -> ค้างชำระ
                        $r_b->save();

                        $update->security_deposit  =  $deposit_items->sum(function ($item) {
                            return (float) $item['security_deposit'];
                        });
                        $update->save();
                    }
                }

                // แก้เลขมิเตอร์เข้าพักในสัญญา -> อัปเดตเลขตั้งต้นในบิลค่าเช่าเดือนแรกของสัญญา (บิลแรกเข้า) ด้วย
                // เฉพาะบิลที่ยังไม่สมบูรณ์ (status 3) บิลที่คอนเฟิร์มแล้วไม่แตะ
                // บิลแรกไม่ผูกกับเดือนที่ทำสัญญา (เข้าพักหลังวันทำบิล บิลแรกจะเป็นเดือนถัดไป)
                $first_bill = RentBill::where('ref_contract_id', $update->id)
                                      ->where('ref_type_id', 1) // 1 = ค่าเช่าห้อง
                                      ->where('ref_status_id', '!=', 6) // ไม่นับที่ยกเลิก
                                      ->orderBy('year', 'ASC')->orderBy('month', 'ASC')->orderBy('id', 'ASC')
                                      ->first();

                if ($first_bill && $first_bill->ref_status_id == 3
                    && RentBill::isFirstRentBillOfContract($update, $first_bill->year, $first_bill->month)) {
                    $first_bill->previous_water_unit        =  (int) $row['water_meter_start_living'];
                    // บิลที่เคยคอนเฟิร์มแล้ว (confirm_locked) → ค่าไฟคงตามที่คอนเฟิร์มไว้ ไม่แก้เลขตั้งต้นไฟ
                    if (!$first_bill->confirm_locked) {
                        $first_bill->previous_electricity_unit  =  (int) $row['electricity_meter_start_living'];
                    }
                    $first_bill->save();

                    // คิดยอดค่าน้ำ/ค่าไฟ + รายการในบิลใหม่ตามเลขตั้งต้นที่แก้
                    IncompleteBillSync::sync($first_bill->ref_room_id, $first_bill->month, $first_bill->year);

                    // sync() ไม่ได้คิดยอดรวมหัวบิล → คิดใหม่จากรายการทั้งหมด
                    $first_bill = RentBill::find($first_bill->id);
                    $first_bill->total = $first_bill->total_amount;
                    $first_bill->save();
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
    public function find_meter_by_name($room_name)
    {
        $ip_meter = Branch::find(session("branch_id"))->ip_meter;

        $response = Http::get('http://' . $ip_meter . ':7953/getRealTimeData.aspx');
        $xmlString = $response->body();
        $xmlObject = simplexml_load_string($xmlString);
        $json = json_encode($xmlObject);
        $array = json_decode($json, true);

        $meters = $array['Meters']['Meter'];

        // ห่อด้วย collection
        $collection = collect(array_keys($meters) !== range(0, count($meters) - 1) ? [$meters] : $meters);


        // ใช้ firstWhere หา GroupName ที่ตรงกับชื่อห้อง
        $data = $collection->firstWhere('@attributes.GroupName', $room_name);
        
        $electricity_unit = 0;
        if ($data) {
            $electricity_unit = $data['Value'][0];
        }
        return $electricity_unit;
    }
    // เพิ่ม หรือ แก้ไข ผู้เช่า
    public function insert_or_update_renter(Request $request)
    {
        DB::beginTransaction();
        // $booking_date = Carbon::createFromFormat('d/m/Y', $request->booking_date)->format('Y-m-d');
        // $date_stay = Carbon::createFromFormat('d/m/Y', $request->date_stay)->format('Y-m-d');
        $birthdate = null;
        if($request->birthdate){
            $birthdate = Carbon::createFromFormat('d/m/Y', $request->birthdate)->format('Y-m-d');
        }
        $room = Room::find($request->room_id);
        // return $request;
        $room_for_rent = RoomForRents::find($request->room_for_rent_id);

        // หา RoomForRents "หลัก/ปัจจุบัน" ของห้องนี้ ใช้เป็นแหล่งข้อมูล booking
        // (การเช่ามีผู้เช่าเข้า-ออกได้ จึงดึงจาก status=1 ล่าสุดของห้อง)
        $mainRfr    = optional($room)->room_for_rent_main;
        $sourceRfr  = $room_for_rent ?: $mainRfr; // ใช้ตัวที่ส่งมาก่อน ไม่งั้นใช้ main
        $mainRenter = optional($sourceRfr)->renter;

        try{
            
            // return $this->generateInvoiceCode();
            if(@$request->renter_id){
                $renter = Renter::find($request->renter_id);

                Vehicle::where('ref_room_for_rent_id', $request->room_for_rent_id)->delete();

            }else{
                $renter = new Renter;
            }

                $renter->ref_branch_id  =  session("branch_id");
                $renter->prefix  =  $request->prefix;
                $renter->name  =  $request->name;
                $renter->surname  =  $request->surname;
                $renter->phone  =  $request->phone;
                $renter->salary  =  $request->salary ?? 0;
                $renter->id_card_number  =  $request->id_card_number;
                $renter->address  =  $request->address;
                $renter->ref_subdistrict_id  =  $request->ref_subdistrict_id;
                $renter->ref_district_id  =  $request->ref_district_id;
                $renter->ref_province_id  =  $request->ref_province_id;
                $renter->birthdate  =  $birthdate;
                $renter->zipcode  =  $request->zipcode;
                $renter->booking_date  =  optional($mainRenter)->booking_date ?? now()->toDateString();
                $renter->booking_channel  =  optional($mainRenter)->booking_channel;
                $renter->save();

            $room_for_rent_id = optional($sourceRfr)->id;

            if(!$request->renter_id){

                $r_t_r = new RoomForRents;
                $r_t_r->occupancy_id  =  optional($room)->occupancy_id;
                $r_t_r->date_stay  =  optional($sourceRfr)->payment_received_date;
                $r_t_r->ref_room_id  =  $request->room_id;
                $r_t_r->ref_floor_id  =  optional($sourceRfr)->ref_floor_id;
                $r_t_r->ref_building_id  =  optional($sourceRfr)->ref_building_id;
                $r_t_r->ref_branch_id  =  session("branch_id");
                $r_t_r->ref_renter_id  =  $renter->id;
                $r_t_r->ref_user_id  =  Auth::id();
                $r_t_r->deposit  =  optional($sourceRfr)->deposit;
                $r_t_r->payment_method  =  optional($sourceRfr)->payment_method;
                $r_t_r->payment_received_date  =  optional($sourceRfr)->payment_received_date;
                $r_t_r->status  =  1;
                $r_t_r->save();

                $room_for_rent_id = $r_t_r->id;
            }
            // return $request->vehicles;
            foreach($request->vehicles ?? [] as $vehicle){
                if($vehicle['car_registration'] == '' & $vehicle['detail'] == ''){
                    continue;
                }
                $vehi = new Vehicle();
                $vehi->ref_renter_id = $renter->id;
                $vehi->ref_room_for_rent_id = $room_for_rent_id;
                $vehi->ref_room_id = $request->room_id;
                $vehi->ref_type_id = $vehicle['ref_type_id'];
                $vehi->car_registration = $vehicle['car_registration'];
                $vehi->detail = $vehicle['detail'];
                $vehi->remark = "-";
                $vehi->save();
            }

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }

    }
    // หาเลข occupancy_id ถัดไป
    private function nextOccupancyId()
    {
        // occupancy_id ของการจองล่วงหน้าถูกบันทึกใน room_for_rents เท่านั้น (ไม่เขียนทับ rooms)
        // จึงต้องหาค่าสูงสุดจากทั้งสองตาราง ไม่งั้นการจองล่วงหน้าหลายห้องจะได้ occupancy_id ชนกัน
        $maxRoom = (int) Room::max('occupancy_id');
        $maxRfr  = (int) RoomForRents::max('occupancy_id');
        return max($maxRoom, $maxRfr) + 1;
    }
    // จองห้อง
    public function store(Request $request)
    {
        DB::beginTransaction();
        $booking_date = Carbon::createFromFormat('d/m/Y', $request->booking_date)->format('Y-m-d');
        $date_stay = Carbon::createFromFormat('d/m/Y', $request->date_stay)->format('Y-m-d');
        $payment_received_date = Carbon::createFromFormat('d/m/Y', $request->date_stay)->format('Y-m-d');
        // return $request;
        try{
            // return 123;
            $renter_blacklist = Renter::where('id_card_number', $request->id_card_number)->where('blacklist_status', 1)->first();
            if ($renter_blacklist) {
                return response()->json([
                    'status' => false,
                    'message' => 'บุคคลนี้ไม่สามารถ จอง ได้ เนื่องจากถูกขึ้นบัญชีดำ <br> เหตุผล '.$renter_blacklist->blacklist_detail.'<br>'.$renter_blacklist->room_for_rent->branch->name
                ]);
            }

            // จองล่วงหน้า = จองห้องที่ยังมีผู้เช่าเดิมอยู่ ตรวจเงื่อนไขให้ครบก่อนเริ่มบันทึกข้อมูล (กัน record ค้าง)
            $is_advance = $request->is_advance_booking == 1;
            if($is_advance){
                // ตัดช่องว่างเฉพาะหัว-ท้ายแต่ละชื่อ (ชื่อห้องบางห้องมีเว้นวรรคกลางชื่อ เช่น "B101 ร้านซักผ้า")
                $adv_names = $request->room_text ? array_values(array_filter(array_map('trim', explode(',', $request->room_text)), 'strlen')) : [];
                $adv_rooms = Room::whereHas('floor.building', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                ->when($request->room_text, function ($q) use ($adv_names) {
                                    $q->whereIn('name', $adv_names);
                                }, function ($q) use ($request) {
                                    $q->whereIn('id', $request->room_text_id ?? []);
                                })
                                ->get();
                if($adv_rooms->count() != 1){
                    return response()->json(['status' => false, 'message' => 'การจองล่วงหน้าต้องเลือกห้องที่มีผู้เช่าอยู่ทีละ 1 ห้องเท่านั้น']);
                }
                if($adv_rooms->first()->status == 0){
                    return response()->json(['status' => false, 'message' => 'ห้องนี้ว่างอยู่ กรุณาใช้การจองปกติแทนการจองล่วงหน้า']);
                }
                // ปัจจุบันซ้อนได้ชั้นเดียว: หากมี booking จองล่วงหน้าค้างอยู่แล้ว ไม่ให้จองซ้อน
                $already_booked = RoomForRents::where('ref_room_id', $adv_rooms->first()->id)
                                            ->where('is_advance_booking', 1)
                                            ->where('status', 1)
                                            ->exists();
                if($already_booked){
                    return response()->json(['status' => false, 'message' => 'ห้องนี้มีผู้จองล่วงหน้าแล้ว ไม่สามารถจองซ้อนได้']);
                }
                // ยกเลิกการล็อกวันที่: อนุญาตให้เลือกวันเข้าพักของการจองล่วงหน้าได้ทุกวัน (ไม่บังคับต้องหลังวันหมดสัญญาของผู้เช่าปัจจุบัน)
            }

            $renter = new Renter;
            $renter->ref_branch_id  =  session("branch_id");
            $renter->prefix  =  $request->prefix;
            $renter->name  =  $request->name;
            $renter->surname  =  $request->surname;
            $renter->phone  =  $request->phone;
            $renter->id_card_number  =  $request->id_card_number;
            $renter->address  =  $request->address;
            $renter->ref_subdistrict_id  =  $request->ref_subdistrict_id;
            $renter->ref_district_id  =  $request->ref_district_id;
            $renter->ref_province_id  =  $request->ref_province_id;
            $renter->zipcode  =  $request->zipcode;
            $renter->booking_date  =  $booking_date;
            $renter->booking_channel  =  $request->booking_channel;
            $renter->save();
            if($request->select_channel == 1){
                // return $request->room_text;
                if(@$request->room_text){

                    // ตัดช่องว่างเฉพาะหัว-ท้ายแต่ละชื่อ (ชื่อห้องบางห้องมีเว้นวรรคกลางชื่อ เช่น "B101 ร้านซักผ้า")
                    $room_names = array_values(array_filter(array_map('trim', explode(',', $request->room_text)), 'strlen'));
                    $room_all = Room::whereHas('floor.building', function ($query) {
                                        $query->where('ref_branch_id', session("branch_id"));
                                    })
                                    ->where('status', $is_advance ? '!=' : '=', 0) // จองล่วงหน้า = ห้องที่ไม่ว่าง / จองปกติ = ห้องว่าง
                                    ->whereIn('name', $room_names)
                                    ->get();

                    // เช็คห้องที่ไม่ว่าง ถ้ามีให้ error ว่า ห้องเหล่านี้ไม่ว่าง (ข้ามเมื่อจองล่วงหน้า เพราะตั้งใจจองห้องที่ไม่ว่าง)
                    $vacant_room_all = $is_advance ? [] : Room::whereHas('floor.building', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                ->where('status', '!=', 0)
                                ->whereIn('name', $room_names)
                                ->pluck('name') // ดึงเฉพาะคอลัมน์ name
                                ->toArray();    // แปลงเป็น array

                }else{
                    $room_all = Room::whereIn('id', $request->room_text_id)->where('status', $is_advance ? '!=' : '=', 0)->get();

                    // เช็คห้องที่ไม่ว่าง ถ้ามีให้ error ว่า ห้องเหล่านี้ไม่ว่าง (ข้ามเมื่อจองล่วงหน้า)
                    $vacant_room_all = $is_advance ? [] : Room::whereHas('floor.building', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                ->where('status', '!=', 0)
                                ->whereIn('id', $request->room_text_id)
                                ->pluck('name') // ดึงเฉพาะคอลัมน์ name
                                ->toArray();    // แปลงเป็น array
                }

                    if (!empty($vacant_room_all)) {
                        return response()->json([
                            'status' => false,
                            'message' => 'ไม่สามารถจองห้องเหล่านี้ได้ <br>' . implode(', ', $vacant_room_all)
                        ]);
                    }
                    
                // เช็คห้องที่ไม่ว่าง ถ้ามีให้ error ว่า ห้องเหล่านี้ไม่ว่าง จบ }
                
                if(count($room_all) == 0){
                    return response()->json([
                                                'status' => false,
                                                'message' => 'โปรดเลือกห้องที่ว่าง'
                                            ]);
                }

                foreach($room_all as $r_n){

                    $occupancy_id = $this->nextOccupancyId();
            
                    $r_f_r = new RoomForRents;
                    $r_f_r->occupancy_id  =  $occupancy_id;
                    $r_f_r->date_stay  =  $date_stay;
                    $r_f_r->ref_room_id  =  $r_n->id;
                    $r_f_r->ref_floor_id  =  $r_n->ref_floor_id;
                    $r_f_r->ref_building_id  =  $r_n->floor->ref_building_id;
                    $r_f_r->ref_branch_id  =  session("branch_id");
                    $r_f_r->ref_renter_id  =  $renter->id;
                    $r_f_r->ref_user_id  =  Auth::id();
                    $r_f_r->deposit  =  $request->deposit ?? 0;
                    $r_f_r->payment_method  =  $request->payment_channel ?? 1;
                    $r_f_r->payment_received_date  =  $payment_received_date;
                    $r_f_r->is_advance_booking  =  $is_advance ? 1 : 0; // จองล่วงหน้า: รอคิวจนผู้เช่าเดิมย้ายออกจึงเลื่อนขั้น
                    $r_f_r->save();

                    $update_room = Room::find($r_n->id);
                    // จองล่วงหน้า: ไม่เขียนทับสถานะ/occupancy ของห้อง (ปล่อยให้ผู้เช่าเดิมแสดงต่อไป)
                    if(!$is_advance){
                        $update_room->occupancy_id  =  $occupancy_id;
                        $update_room->status  =  1;
                        $update_room->save();
                    }

                    if($request->deposit_status == 1){

                        $r_b = new RentBill;
                        $r_b->ref_room_for_rent_id  =  $r_f_r->id;
                        $r_b->month  =  date('m')-1;
                        $r_b->year  =  date('Y');
                        $r_b->electricity_unit  =  0;
                        $r_b->electricity_amount  =  0;
                        $r_b->water_unit  =  0;
                        $r_b->water_amount  =  0;
                        $r_b->total  =  $request->deposit;
                        $r_b->invoice_number  =  $this->generateInvoiceCode();
                        $r_b->ref_room_id =  $r_n->id;
                        $r_b->ref_status_id =  7; //  3 = ไม่สมบูรณ์
                        $r_b->ref_type_id =  3;  //  3 ค่าจอง
                        $r_b->ref_user_id =  Auth::id();
                        $r_b->save();

                        // $receipt = new Receipt;
                        // $receipt->receipt_number =  $this->generateReceiptCode();
                        // $receipt->ref_room_id  =  $r_n->id;
                        // $receipt->ref_rent_bill_id  =  1; // รอ
                        // // $receipt->ref_contract_id  =  $request->ref_contract_id;
                        // $receipt->ref_renter_id  =  $renter->id;
                        // $receipt->payment_format  =  1;
                        // $receipt->payment_channel  =  $request->payment_channel;
                        // $receipt->payment_date  =  $payment_received_date;
                        // $receipt->amount  =  $request->deposit;
                        // $receipt->save();
                            
                        $payment_list = new PaymentList;
                        $payment_list->title  =  'เงินค่าจองห้อง';
                        $payment_list->price  =  $request->deposit;
                        $payment_list->ref_payment_id  =  $r_b->id;
                        $payment_list->document_type  =  1;     //  1 = rent_bill
                        $payment_list->save();
                        
                        // ชำระเงินค่าจอง
                        $image_name = "";
                        if($request->payment_channel == 1){
                            $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
                        }else{
                            $payment_date = Carbon::createFromFormat('d/m/Y', trim($request->payment_date))->format('Y-m-d');
                            
                            if($request->file('evidence_of_money_transfer')){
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
                        }
                        $receipt = new Receipt;
                        $receipt->receipt_number =  $this->generateReceiptCode();
                        $receipt->ref_room_id  =  $r_n->id;
                        $receipt->ref_rent_bill_id  =  $r_b->id;
                        // $receipt->ref_contract_id  =  '';
                        $receipt->ref_renter_id  =  $renter->id;
                        $receipt->payment_format  =  1; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน
                        $receipt->payment_channel  =  $request->payment_channel;
                        $receipt->ref_bank_id  =  $request->ref_bank_id ?? null; // ชำระเงินสดไม่มีธนาคาร — '' ใส่คอลัมน์ int ไม่ได้
                        $receipt->transfer_time  =  $request->transfer_time;
                        $receipt->payment_date  =  $payment_date;
                        $receipt->amount  =  $request->deposit;
                        $receipt->ref_type_id  =  3;
                        $receipt->ref_status_id  =  2;
                        $receipt->evidence_of_money_transfer  =  $image_name;
                        $receipt->ref_user_id =  Auth::id();
                        $receipt->save();

                            
                        $payment_list = new PaymentList;
                        $payment_list->title  =  'รับชำระค่าจองห้อง '.$update_room->name;
                        $payment_list->price  =  $request->deposit;
                        $payment_list->ref_payment_id  =  $receipt->id;
                        $payment_list->document_type  =  2;     //  1 = rent_bill
                        $payment_list->save();

                        // foreach($request->payment_list['title'] as $key => $payment_list_title){
                        //     $pay_list = new PaymentList;
                        //     $pay_list->title  =  $payment_list_title;
                        //     $pay_list->price  =  $request->payment_list['price'][$key];
                        //     $pay_list->discount  =  $request->payment_list['discount'][$key] ?? 0;
                        //     $pay_list->ref_payment_id  =  $receipt->id;
                        //     $pay_list->document_type  =  2;
                        //     $pay_list->save();
                        // }

                        $receipt_total_amount = Receipt::where('ref_rent_bill_id', $r_b->id)->where('ref_status_id', '!=', 6)->get()->pluck('total_amount')->sum(); // ไม่นับใบเสร็จที่ยกเลิก
                        $invoice_total_amount = RentBill::find($r_b->id)->total_amount;
                        if($invoice_total_amount == $receipt_total_amount){
                            $r_b = RentBill::find($r_b->id);
                            $r_b->ref_status_id =  5; //  5 = ชำระแล้ว
                            $r_b->save();
                        }
                        $expenses = new IncomeExpenses;
                        $expenses->type  =  1;
                        $expenses->label  =  "ใบเสร็จค่าจองห้อง";
                        $expenses->amount  =  0;
                        $expenses->date  =  Carbon::now();
                        $expenses->time  =  date('H:i:s');
                        $expenses->ref_room_id  =  $r_n->id;
                        $expenses->ref_category_id  =  1;
                        $expenses->name  =  $receipt->renter->fullName();
                        $expenses->address  =  $receipt->renter->fullThaiAddress();
                        $expenses->id_card_number  =  $receipt->renter->id_card_number;
                        // $expenses->branch  =  0;
                        $expenses->phone  =  $receipt->renter->phone;
                        // $expenses->remark  =  0;
                        $expenses->ref_user_id  =  Auth::id();
                        $expenses->ref_receipt_id  =  $receipt->id;
                        $expenses->ref_branch_id  =  session("branch_id");
                        $expenses->save();

                        if(@$file) $file->move($path, $image_name);
                    }
                        
                        $booking = new Booking;
                        $booking->occupancy_id  =  $occupancy_id;
                        $booking->ref_room_id  =  $r_n->id;
                        $booking->ref_room_for_rent_id  =  $r_f_r->id;
                        $booking->save();
                }
            }else{

                foreach($request->buildings as $key => $building){
                    foreach($building as $key_2 => $floor){
                        foreach($floor as $room){
                            
                            $occupancy_id = $this->nextOccupancyId();

                            $r_f_r = new RoomForRents;
                            $r_f_r->occupancy_id  =  $occupancy_id;
                            $r_f_r->date_stay  =  $date_stay;
                            $r_f_r->ref_room_id  =  $room;
                            $r_f_r->ref_floor_id  =  $key_2;
                            $r_f_r->ref_building_id  =  $key;
                            $r_f_r->ref_branch_id  =  session("branch_id");
                            $r_f_r->ref_renter_id  =  $renter->id;
                            $r_f_r->ref_user_id  =  Auth::id();
                            $r_f_r->deposit  =  $request->deposit ?? 0;
                            $r_f_r->payment_method  =  $request->payment_channel ?? 1;
                            $r_f_r->payment_received_date  =  $payment_received_date;
                            $r_f_r->save();

                            $update_room = Room::find($room);
                            $update_room->occupancy_id  =  $occupancy_id;
                            $update_room->status  =  1;
                            $update_room->save();

                            if($request->deposit_status == 1){

                                $r_b = new RentBill;
                                $r_b->ref_room_for_rent_id  =  $r_f_r->id;
                                $r_b->month  =  date('m')-1;
                                $r_b->year  =  date('Y');
                                $r_b->electricity_unit  =  0;
                                $r_b->electricity_amount  =  0;
                                $r_b->water_unit  =  0;
                                $r_b->water_amount  =  0;
                                $r_b->total  =  $request->deposit;
                                $r_b->invoice_number  =  $this->generateInvoiceCode();
                                $r_b->ref_room_id =  $room;
                                $r_b->ref_status_id =  7; //  3 = ไม่สมบูรณ์
                                $r_b->ref_type_id =  3;  //  3 ค่าจอง
                                $r_b->ref_user_id =  Auth::id();
                                $r_b->save();

                                // $receipt = new Receipt;
                                // $receipt->receipt_number =  $this->generateReceiptCode();
                                // $receipt->ref_room_id  =  $room;
                                // $receipt->ref_rent_bill_id  =  1; // รอ
                                // // $receipt->ref_contract_id  =  $request->ref_contract_id;
                                // $receipt->ref_renter_id  =  $renter->id;
                                // $receipt->payment_format  =  1;
                                // $receipt->payment_channel  =  $request->payment_channel;
                                // $receipt->payment_date  =  $payment_received_date;
                                // $receipt->amount  =  $request->deposit;
                                // $receipt->save();
                                    
                                $payment_list = new PaymentList;
                                $payment_list->title  =  'เงินค่าจองห้อง';
                                $payment_list->price  =  $request->deposit;
                                $payment_list->ref_payment_id  =  $r_b->id;
                                $payment_list->document_type  =  1;     //  1 = rent_bill
                                $payment_list->save();

                                
                                // ชำระเงินค่าจอง
                                $image_name = "";
                                if($request->payment_channel == 1){
                                    $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
                                }else{
                                    $payment_date = Carbon::createFromFormat('d/m/Y', trim($request->payment_date))->format('Y-m-d');
                                    
                                    if($request->file('evidence_of_money_transfer')){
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
                                }
                                $receipt = new Receipt;
                                $receipt->receipt_number =  $this->generateReceiptCode();
                                $receipt->ref_room_id  =  $room;
                                $receipt->ref_rent_bill_id  =  $r_b->id;
                                // $receipt->ref_contract_id  =  '';
                                $receipt->ref_renter_id  =  $renter->id;
                                $receipt->payment_format  =  1; // รูปแบบชำระเงิน 1=เงินสด / 2=โอนเงิน
                                $receipt->payment_channel  =  $request->payment_channel;
                                $receipt->ref_bank_id  =  $request->ref_bank_id ?? null; // ชำระเงินสดไม่มีธนาคาร — '' ใส่คอลัมน์ int ไม่ได้
                                $receipt->transfer_time  =  $request->transfer_time;
                                $receipt->payment_date  =  $payment_date;
                                $receipt->amount  =  $request->deposit;
                                $receipt->ref_type_id  =  3;
                                $receipt->ref_status_id  =  2;
                                $receipt->evidence_of_money_transfer  =  $image_name;
                                $receipt->ref_user_id =  Auth::id();
                                $receipt->save();

                                
                                $payment_list = new PaymentList;
                                $payment_list->title  =  'รับชำระค่าจองห้อง '.$update_room->name;
                                $payment_list->price  =  $request->deposit;
                                $payment_list->ref_payment_id  =  $receipt->id;
                                $payment_list->document_type  =  2;     //  1 = rent_bill
                                $payment_list->save();

                                // foreach($request->payment_list['title'] as $key => $payment_list_title){
                                //     $pay_list = new PaymentList;
                                //     $pay_list->title  =  $payment_list_title;
                                //     $pay_list->price  =  $request->payment_list['price'][$key];
                                //     $pay_list->discount  =  $request->payment_list['discount'][$key] ?? 0;
                                //     $pay_list->ref_payment_id  =  $receipt->id;
                                //     $pay_list->document_type  =  2;
                                //     $pay_list->save();
                                // }

                                $receipt_total_amount = Receipt::where('ref_rent_bill_id', $r_b->id)->where('ref_status_id', '!=', 6)->get()->pluck('total_amount')->sum(); // ไม่นับใบเสร็จที่ยกเลิก
                                $invoice_total_amount = RentBill::find($r_b->id)->total_amount;
                                if($invoice_total_amount == $receipt_total_amount){
                                    $r_b = RentBill::find($r_b->id);
                                    $r_b->ref_status_id =  5; //  5 = ชำระแล้ว
                                    $r_b->save();
                                }
                                $expenses = new IncomeExpenses;
                                $expenses->type  =  1;
                                $expenses->label  =  "ใบเสร็จค่าจองห้อง";
                                $expenses->amount  =  0;
                                $expenses->date  =  Carbon::now();
                                $expenses->time  =  date('H:i:s');
                                $expenses->ref_room_id  =  $room;
                                $expenses->ref_category_id  =  1;
                                $expenses->name  =  $receipt->renter->fullName();
                                $expenses->address  =  $receipt->renter->fullThaiAddress();
                                $expenses->id_card_number  =  $receipt->renter->id_card_number;
                                // $expenses->branch  =  0;
                                $expenses->phone  =  $receipt->renter->phone;
                                // $expenses->remark  =  0;
                                $expenses->ref_user_id  =  Auth::id();
                                $expenses->ref_receipt_id  =  $receipt->id;
                                $expenses->ref_branch_id  =  session("branch_id");
                                $expenses->save();

                                if(@$file) $file->move($path, $image_name);
                            }
                            
                                $booking = new Booking;
                                $booking->occupancy_id  =  $occupancy_id;
                                $booking->ref_room_id  =  $room;
                                $booking->ref_room_for_rent_id  =  $r_f_r->id;
                                $booking->save();
                        }
                    }
                }
            }
            
            DB::commit();

            return $renter->id;
            // return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
    // public function generateInvoiceCode()
    // {
    //     $year = Carbon::now()->format('Y');   // 2024
    //     $month = Carbon::now()->format('m');  // 01-12

    //     $yearMonth = $year . $month;

    //     // ใช้ lock เพื่อป้องกัน race condition
    //     return DB::transaction(function () use ($year, $month, $yearMonth) {
    //         $latestInvoice = RentBill::where('year', $year)
    //                                 ->where('month', $month)
    //                                 ->lockForUpdate()   // lock row
    //                                 ->latest('id')
    //                                 ->first();

    //         $sequence = $latestInvoice ? (int)substr($latestInvoice->invoice_number, -6) + 1 : 1;
    //         $sequenceCode = str_pad($sequence, 6, '0', STR_PAD_LEFT);

    //         return 'INV' . $yearMonth . $sequenceCode;
    //     });
    // }
    public function generateInvoiceCode()
    {
        // Get the current year and month
        $year = Carbon::now()->year; // 2024
        $month = Carbon::now()->month-1; // 10
        
        // Format year and month
        $yearMonth = $year . str_pad($month, 2, '0', STR_PAD_LEFT); // 202410
        $prefix = 'INV' . $yearMonth;

        // หา sequence ล่าสุดจาก prefix ของเลข invoice ตรงๆ (กันเลขซ้ำจากการ scope ด้วย month)
        $sequence = RentBill::maxInvoiceSequence($prefix) + 1;
        $sequenceCode = str_pad($sequence, 6, '0', STR_PAD_LEFT); // 000001

        // Generate the invoice code
        $invoiceCode = $prefix . $sequenceCode;

        return $invoiceCode;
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
    
    public function export_excel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // ตัวอย่างข้อมูล
        $latestRoomForRent = DB::table('room_for_rents as r1')
                                ->select('r1.*')
                                ->whereRaw('r1.updated_at = (
                                    SELECT MAX(r2.updated_at)
                                    FROM room_for_rents r2
                                    WHERE r2.ref_room_id = r1.ref_room_id
                                )');

        $results = Room::orderBy('rooms.ref_floor_id','ASC')
                            ->orderBy('rooms.name', 'ASC')
                            ->whereHas('floor.building', function ($query) {
                                $query->where('ref_branch_id', session("branch_id"));
                            })
                            ->leftJoinSub($latestRoomForRent, 'room_for_rents', function ($join) {
                                $join->on('rooms.id', '=', 'room_for_rents.ref_room_id');
                            })
                            ->leftJoin('contracts', 'rooms.id', '=', 'contracts.ref_room_id')
                            ->leftJoin('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                            ->leftJoin('rent_bills', function ($join) {
                                $join->on('room_for_rents.id', '=', 'rent_bills.ref_room_for_rent_id')
                                    ->orderBy('rent_bills.created_at', 'desc')
                                    ->where('rent_bills.ref_type_id', 3);
                            })
                            ->leftJoin('receipts', 'rent_bills.id', '=', 'receipts.ref_rent_bill_id')
                            ->groupBy('rooms.id')
                            ->select(
                                'rooms.id',
                                DB::raw('MAX(rooms.name) as room_name'),
                                DB::raw('MAX(rooms.status) as status'),
                                DB::raw('MAX(renters.prefix) as renter_prefix'),
                                DB::raw('MAX(CONCAT(renters.name, " ", COALESCE(renters.surname, ""))) as renter_name'),
                                DB::raw('MAX(rent_bills.ref_status_id) as rent_bill_status'),
                                DB::raw('MAX(rent_bills.id) as rent_bill_id'),
                                DB::raw('MAX(receipts.id) as receipt_id'),
                                DB::raw('
                                    CASE 
                                        WHEN MAX(rent_bills.ref_status_id) != 5 AND MAX(receipts.id) IS NULL THEN "ค้างชำระ"
                                        WHEN MAX(rooms.status) = 0 THEN "ห้องว่าง"
                                        WHEN MAX(rooms.status) = 1 THEN "ห้องจอง"
                                        WHEN MAX(rooms.status) = 2 THEN "มีผู้พักอาศัย"
                                    END as status_name
                                ')
                            )->get();
        $data = 
        [
            [
                "ห้อง",
                "ผู้เช่า",
                "สถานะ"
            ]
        ];
        // return $data;
        foreach($results as $row){
            $name = '-';
            if ($row->status_name != "ห้องว่าง"){
                $name = $row->prefix.' '.$row->renter_name;
            }
            if ($row->status == 1 && $row->status_name == "ค้างชำระ"){
                $status = "ห้องจอง(ค้างชำระ)";
            }else{
                $status = $row->status_name;
            }

            $data[] = [
                        $row->room_name,
                        $name,
                        $status,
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
        $writer->save("upload/export_excel/all-".date('m-Y', strtotime('-1 month')).".xlsx");
        return redirect("upload/export_excel/all-".date('m-Y', strtotime('-1 month')).".xlsx");
    }
}
