<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaveController;
use App\Models\User;
use App\Models\Electricity;
use App\Models\Water;
use App\Models\QRCode;
use App\Models\Bank;
use App\Models\Renter;
use App\Models\Building;
use App\Models\Service;
use App\Models\RoomHasService;
use App\Models\Discount;
use App\Models\RoomHasDiscount;
use App\Models\Floor;
use App\Models\Room;
use App\Models\Meter;
use App\Models\Branch;
use App\Models\Apartment;
use App\Models\Province;
use App\Models\District;
use App\Models\Subdistrict;
use App\Models\Company;
use App\Models\RentalcontractModel;
use App\Models\Setting_bill;
use App\Models\RentBill;
use App\Models\Contract;
use App\Models\Receipt;
use App\Models\PaymentList;
use App\Models\PermissionGroupHasUserBranch;
use App\Models\Permission;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;
use App\Models\UserHasBranch;
use Carbon\Carbon;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function fine(Request $request)
    {
        $data['buildings'] = Building::where('ref_branch_id', session("branch_id"))->get();
        $data['floors'] = Floor::whereHas('building', function ($query) {
                                            $query->where('ref_branch_id', session("branch_id"));
                                        })->get();
        $data['page_url'] = 'setting/fine';

        return view('setting/setting-fine', $data);
    }
    public function fine_datatable(Request $request)
    {
        $results = Room::orderBy('rooms.name', 'ASC')
                        ->leftJoin('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                        ->leftJoin('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                        ->whereHas('floor.building', function ($query) {
                            $query->where('ref_branch_id', session("branch_id"));
                        })
                        ->select('rooms.*');

        if($request->building != "all"){
            $results = $results->Where('buildings.id', $request->building);
        }
        if($request->floor != "all"){
            $results = $results->Where('floors.id', $request->floor);
        }

        $limit = 15;
        if(@$request['limit']){
            $limit = $request['limit'];
        }
        // $data['prefix'] = [ 1 => 'บริษัท', 2 => 'นาย', 3 => 'นางสาว', 4 => 'นาง'];
        $results = $results->paginate($limit);

        $data['list_data'] = $results;

        return view('setting/setting-fine-table', $data);
    }

    public function fine_edit($id)
    {
        $data['page_url'] = 'fine';
        $data['fine'] = Room::find($id);
        return view('setting/setting-fine-form', $data);
    }

    public function fine_update(Request $request, $id)
    {
        DB::beginTransaction();

        try{

            $update = Room::whereIn('id', explode(',', $id))
                            ->update([
                                'fine_type' => $request->fine_type == null?0:$request->fine_type,
                                'fine_day' => $request->fine_day == null?0:$request->fine_day,
                                // 'after_fine_day' => $request->after_fine_day == null?0:$request->after_fine_day,
                                'maximum_fine' => $request->maximum_fine == null?0:$request->maximum_fine,
                                'start_fine_day' => $request->start_fine_day == null?0:$request->start_fine_day
                            ]);
            DB::commit();

            // ไม่คิดค่าปรับบิลใหม่: บิลจำการคิดค่าปรับไว้ตอนกดคอนเฟิร์มแล้ว แก้ตั้งค่ามีผลกับบิลที่คอนเฟิร์มหลังจากนี้เท่านั้น
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }

    // ห้องในสาขาที่ยังไม่ได้กำหนดค่าปรับ (fine_day ว่าง/0)
    private function rooms_without_fine()
    {
        return Room::whereHas('floor.building', function ($query) {
                        $query->where('ref_branch_id', session("branch_id"));
                    })
                    ->where(function ($q) {
                        $q->whereNull('fine_day')->orWhere('fine_day', '<=', 0);
                    });
    }

    // บิลค่าเช่าเดือนนี้ "ทุกห้องในสาขา" (ไม่ใช่บิลไม่สมบูรณ์) จะถูกคิดค่าปรับตอนกดปุ่ม
    const APPLY_DEFAULT_FINE_BILL_MONTH = 11;
    const APPLY_DEFAULT_FINE_BILL_YEAR  = 2026;
    const APPLY_DEFAULT_FINE_START_DAY  = 5; // วันนัดจ่ายของบิลเดือน 11 = 5/12 (ค่าปรับเริ่มนับ 6/12)

    // บิลค่าเช่าเดือน 11 ของทุกห้องในสาขา ทุกสถานะยกเว้น 3 (ไม่สมบูรณ์)
    // และยกเว้นบิลค้างชำระ (7) ที่จำค่าปรับในบิลไว้แล้ว (fine_per_day > 0) — scheduler รายชั่วโมงคิดให้อยู่แล้ว
    private function apply_default_fine_bills()
    {
        return RentBill::whereHas('room.floor.building', function ($query) {
                            $query->where('ref_branch_id', session("branch_id"));
                        })
                        ->where('ref_type_id', 1)
                        ->where('ref_status_id', '!=', 3)
                        ->where(function ($q) {
                            $q->where('ref_status_id', '!=', 7)
                              ->orWhereNull('fine_per_day')
                              ->orWhere('fine_per_day', '<=', 0);
                        })
                        ->where('month', self::APPLY_DEFAULT_FINE_BILL_MONTH)
                        ->where('year', self::APPLY_DEFAULT_FINE_BILL_YEAR);
    }

    // จำนวนห้องที่ยังไม่ได้กำหนดค่าปรับ + ค่าปรับเริ่มต้นที่จะใช้ + จำนวนบิลเดือน 11 (แสดงในแจ้งเตือนก่อนกด)
    public function fine_default_info()
    {
        return [
            'count'      => $this->rooms_without_fine()->count(),
            'fine'       => Room::defaultFine(session("branch_id")),
            'bill_count' => $this->apply_default_fine_bills()->count(),
        ];
    }

    // 1) ตั้งค่าปรับเริ่มต้น (Room::defaultFine) ให้เฉพาะห้องที่ยังไม่ได้กำหนดค่าปรับ ห้องที่ตั้งไว้แล้วไม่แตะ
    // 2) บิลค่าเช่าเดือน 11 ของทุกห้องในสาขา ทุกสถานะยกเว้น 3 (ไม่สมบูรณ์) → คิดค่าปรับ
    //    - วันนัดจ่าย (fine_start_date) = 5/12 ทุกใบ (APPLY_DEFAULT_FINE_START_DAY) ไม่ใช้วันนัดจ่ายของห้อง/สาขา
    //    - บิลที่ยังไม่ได้จำค่าปรับ (fine_per_day ว่าง/0) → ค่าปรับรายวัน/สูงสุด จากตั้งค่าห้องตอนนี้ (หลังข้อ 1)
    //    - บิลที่จำค่าปรับไว้แล้ว (> 0) → ค่าปรับรายวัน/สูงสุด ใช้ค่าเดิม
    //    - ยังไม่มีใบเสร็จ → คิดถึงวันนี้ ; มีใบเสร็จแล้ว (ไม่นับที่ยกเลิก) → คิดถึงวันที่ชำระของใบเสร็จแรก
    //      (บิลที่ชำระแล้ว ยอดบิลจะสูงกว่าใบเสร็จเท่ากับค่าปรับที่เพิ่ม)
    public function fine_apply_default()
    {
        DB::beginTransaction();
        try{
            $room_ids = $this->rooms_without_fine()->pluck('id')->all();
            if (!empty($room_ids)) {
                Room::whereIn('id', $room_ids)->update(Room::defaultFine(session("branch_id")));
            }

            $bills = $this->apply_default_fine_bills()
                            ->with(['room', 'receipt' => fn ($q) => $q->where('ref_status_id', '!=', 6)])
                            ->get();
            // วันนัดจ่ายของบิลเดือน 11 = วันที่ 5 ของเดือนถัดไป (5/12) ไม่ใช้วันนัดจ่ายของห้อง/สาขา
            $fine_start_date = date('Y-m-', strtotime(sprintf('%04d-%02d-01 +1 month', self::APPLY_DEFAULT_FINE_BILL_YEAR, self::APPLY_DEFAULT_FINE_BILL_MONTH)))
                             .sprintf('%02d', self::APPLY_DEFAULT_FINE_START_DAY);
            $days_in_bill_month = (int) date('t', strtotime(sprintf('%04d-%02d-01', self::APPLY_DEFAULT_FINE_BILL_YEAR, self::APPLY_DEFAULT_FINE_BILL_MONTH)));

            $fine_count = 0;
            foreach ($bills as $bill) {
                // ยังไม่ได้จำค่าปรับ → ค่าปรับรายวัน/สูงสุด จากตั้งค่าห้องตอนนี้ (หลังข้อ 1) ; จำไว้แล้ว → ใช้ค่าเดิม
                if (!($bill->fine_per_day > 0)) {
                    $fine_day = (int) @$bill->room->fine_day;
                    $bill->fine_per_day = max($fine_day, 0);
                    $bill->fine_max = (int) @$bill->room->maximum_fine > 0
                        ? (int) $bill->room->maximum_fine
                        : $days_in_bill_month * $bill->fine_per_day;
                }
                $bill->fine_start_date = $fine_start_date;
                $bill->save();

                $first_receipt = $bill->receipt->sortBy(fn ($r) => $r->payment_date ?: $r->created_at)->first();
                $until = $first_receipt ? ($first_receipt->payment_date ?: $first_receipt->created_at) : date('Y-m-d');
                if (\App\Services\RentBillFineUpdater::applyFine($bill, (string) $until) > 0) {
                    $fine_count++;
                }
            }

            DB::commit();
        } catch (\Exception $err) {
            DB::rollBack();
            return ['status' => false, 'message' => 'กำหนดค่าปรับไม่สำเร็จ'];
        }

        return [
            'status'     => true,
            'count'      => count($room_ids),
            'bill_count' => $bills->count(),
            'fine_count' => $fine_count,
        ];
    }
    public function manage_bill(Request $request)
    {
        return view('setting/setting-manageBill',[
            'data' => Setting_bill::forBranch(session('branch_id')),
            'branch' => Branch::find(session('branch_id')),
        ]);
    }
    public function manage_billSubmit(Request $request)
    {
        DB::beginTransaction();
        try{
            $data = session('branch_id') ? Setting_bill::forBranch(session('branch_id')) : null;
            if($data){
                $data->type  =  $request->type;
                $data->company_name  =  $request->company_name;
                $data->address  =  $request->address;
                $data->tax_no  =  $request->tax_no;
                $data->phone  =  $request->phone;
                $data->email  =  $request->email;
                $data->type_doc  =  $request->type_doc;
                // $data->detail_footer  =  $request->detail_footer;
                $data->detail_footer  =  null;
                $data->detail_doc  =  $request->detail_doc;
                if($data->save()){
                    DB::commit();
                    return 1;
                }else{
                    return 0;
                }
            }else{
                return 0;
            }
          
        } catch (QueryException $err) {
            // DB::rollBack();
        }
    }
    
    public function rental_contract(Request $request)
    {
        $data['data'] = RentalcontractModel::forBranch(session('branch_id'));
        // $data['company'] = Company::where('ref_branch_id', session('branch_id'))->get();

        // ระยะขอบกระดาษ (mm) — ไม่มีค่าในฐานให้ใช้ 20mm เท่าค่าเดิมที่เคย hard code ไว้
        $data['marginTop']    = @$data['data']->margin_top    ?? 20;
        $data['marginRight']  = @$data['data']->margin_right  ?? 20;
        $data['marginBottom'] = @$data['data']->margin_bottom ?? 20;
        $data['marginLeft']   = @$data['data']->margin_left   ?? 20;

        return view('setting/setting-rentalContract',$data);
    }
    public function rental_contractSubmit(Request $request)
    {
        DB::beginTransaction();
        try{
            $data = RentalcontractModel::forBranch(session('branch_id'));
            $data->detail  =  $request->detail;
            // ระยะขอบกระดาษ (mm) จำกัด 0-50 กัน input แปลก ๆ ทำให้เอกสารพัง
            $data->margin_top     =  min(50, max(0, (int) $request->margin_top));
            $data->margin_right   =  min(50, max(0, (int) $request->margin_right));
            $data->margin_bottom  =  min(50, max(0, (int) $request->margin_bottom));
            $data->margin_left    =  min(50, max(0, (int) $request->margin_left));
            $data->save();
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function dorm_info()
    {
        $branch = Branch::find(session("branch_id"));
        $data['province'] = Province::get();
        $data['district'] = District::where('province_id', $branch->ref_province_id)->get();
        $data['subdistrict'] = Subdistrict::where('district_id', $branch->ref_district_id)->get();
        $data['branch'] = $branch;
        return view('setting/setting-dormInfo', $data);
    }
    public function get_contract_data()
    {
        $branch = Branch::find(session("branch_id"));
        $data['name'] = $branch->name;
        $data['address'] = $branch->fullThaiAddress();
        $data['dormPhone'] = $branch->phone;
        $data['renter'] = 'นาย สมชาย';
        $data['cartID'] = '1234567891234';
        $data['tel'] = '029999999';
        $data['roomName'] = 'A101';
        $data['floorName'] = '3';
        $data['contractPeriod'] = '12 เดือน';
        $data['contractDate'] = '1 มกราคม 2568';
        $data['contractEndDate'] = '31 ธันวาคม 2568';
        $data['deposit'] = '5,000 บาท';
        $data['depositText'] = $this->bahtToThaiText(5000);
        $data['allRoomRent'] = '7,500 บาท';
        $data['furnitureRental'] = '1,000 บาท';
        $data['roomRent'] = '6,500 บาท';
        $data['paymentDueDate'] = '5 มกราคม 2568';
        $data['electricityStartUnit'] = '0000';
        $data['waterStartUnit'] = '0000';
        $data['tenant_signature'] = 'นาย สมชาย';
        return $data;
    }
    public function update_branch(Request $request)
    {
        DB::beginTransaction();
        try{

            $update = Branch::find(session("branch_id"));
            $oldBillingDate = (int) $update->billing_date;
            $update->name  =  $request->name;
            $update->address  =  $request->address;
            $update->ref_province_id  =  $request->ref_province_id;
            $update->ref_district_id  =  $request->ref_district_id;
            $update->ref_subdistrict_id  =  $request->ref_subdistrict_id;
            $update->zipcode  =  $request->zipcode;
            $update->phone  =  $request->phone;
            $update->email  =  $request->email;
            $update->billing_date  =  $request->billing_date;
            $update->payment_end_date  =  $request->payment_end_date;
            $update->lat  =  $request->lat;
            $update->lng  =  $request->lng;
            $update->save();

            DB::commit();

            // ถ้า billing_date เปลี่ยน และวันที่ใหม่ <= วันนี้ → trigger สร้างบิลทันที (idempotent)
            $newBillingDate = (int) $request->billing_date;
            if ($newBillingDate !== $oldBillingDate && $newBillingDate <= (int) date('d')) {
                Artisan::call('bills:generate-monthly-rent', ['--branch_id' => $update->id]);
            }

            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function room_rent(Request $request)
    {
        $data['buildings'] = Building::where('ref_branch_id', session("branch_id"))->get();
        $data['floors'] = Floor::whereHas('building', function ($query) {
                                            $query->where('ref_branch_id', session("branch_id"));
                                        })->get();
        $data['page_url'] = 'setting/room-rent';

        return view('setting/setting-roomRent',$data);
    }
    public function room_rent_datatable(Request $request)
    {
        $results = Room::orderBy('rooms.name', 'ASC')
                        ->leftJoin('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                        ->leftJoin('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                        ->whereHas('floor.building', function ($query) {
                            $query->where('ref_branch_id', session("branch_id"));
                        })
                        ->select('rooms.*');
        
        if($request->building != "all"){
            $results = $results->Where('buildings.id', $request->building);
        }
        if($request->floor != "all"){
            $results = $results->Where('floors.id', $request->floor);
        }

        $limit = 15;
        if(@$request['limit']){
            $limit = $request['limit'];
        }
        // $data['prefix'] = [ 1 => 'บริษัท', 2 => 'นาย', 3 => 'นางสาว', 4 => 'นาง'];
        $results = $results->paginate($limit);

        $data['list_data'] = $results;

        return view('setting/setting-roomRent-table', $data);
    }

    public function room_rent_edit($id)
    {
        $data['page_url'] = 'room_rent';
        $data['multi'] = $id == 'all'; // กำหนดหลายห้อง (ห้องที่ติ๊กในตาราง)
        $data['room_rent'] = $data['multi'] ? null : Room::find($id);
        // สัญญาของผู้เช่าปัจจุบัน (ห้องที่มีผู้เช่า) → แสดงช่อง "ออกบิล" ของรายการเฟอร์นิเจอร์/แอร์
        $data['rent_contract'] = ($data['room_rent'] && $data['room_rent']->status == 2) ? $data['room_rent']->contract : null;
        return view('setting/setting-roomRent-form', $data);
    }

    public function room_rent_update(Request $request, $id)
    {
        DB::beginTransaction();

        try{
            $room_ids = explode(',', $id);

            // ห้องเดียว → กำหนดทุกรายการ ; หลายห้อง → เฉพาะรายการที่เลือก (items[]) รายการอื่นของแต่ละห้องคงยอดเดิม
            $fields = ['rent', 'furniture_rental', 'air_rental'];
            if ($request->multi) {
                $fields = array_values(array_intersect($fields, (array) $request->items));
                if (empty($fields)) {
                    DB::rollBack();
                    return response()->json(['status' => false, 'message' => 'กรุณาเลือกรายการที่จะกำหนด']);
                }
            }

            $values = [];
            foreach ($fields as $field) {
                $values[$field] = $request->{$field} == null ? 0 : $request->{$field};
            }
            Room::whereIn('id', $room_ids)->update($values);

            // เอารายการเฟอร์นิเจอร์/แอร์ในบิลไหม → เก็บที่สัญญาของผู้เช่าปัจจุบัน (ห้องที่มีผู้เช่า) ยอดที่ห้องไม่ถูกแตะ
            // ห้องเดียว: ค่าจากช่องติ๊ก (0/1) ; หลายห้อง: เฉพาะรายการที่เลือก และเลือก ออกบิล/ไม่ออกบิล (ค่าว่าง = คงเดิม)
            $use_values = [];
            foreach (\App\Services\RoomRentLines::ITEMS as $field => [$item_title, $use_column]) {
                if ($request->multi && !in_array($field, $fields)) {
                    continue;
                }
                if (in_array((string) $request->{$use_column}, ['0', '1'], true)) {
                    $use_values[$use_column] = (int) $request->{$use_column};
                }
            }
            if ($use_values) {
                foreach (Room::whereIn('id', $room_ids)->where('status', 2)->get() as $rented_room) {
                    $current_contract = $rented_room->contract;
                    if ($current_contract) {
                        foreach ($use_values as $use_column => $use_value) {
                            $current_contract->{$use_column} = $use_value;
                        }
                        $current_contract->save();
                    }
                }
            }

            // อัปเดตค่าเช่าในบิลไม่สมบูรณ์ของห้องเหล่านี้ให้ตรงกับค่าเช่าใหม่ / รายการที่เลือกเอา
            foreach ($room_ids as $roomId) {
                \App\Services\IncompleteBillSync::syncRent($roomId);
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function room_layout(Request $request)
    {
        // $response = Http::get('http://100.64.10.101:7953/getRealTimeData.aspx');
        // $xmlString = $response->body();
        
        // // แปลง XML เป็น SimpleXMLElement
        // $xmlObject = simplexml_load_string($xmlString);

        // // แปลง SimpleXMLElement เป็น array ถ้าต้องการ
        // $json = json_encode($xmlObject);
        // $array = json_decode($json, true);

        // return $array; // ส่งกลับเป็น array
        
        $data['building'] = Building::where('ref_branch_id',session("branch_id"))->get();
        // $data['floor'] = Floor::where('ref_building_id',session("branch_id"))->get();
        return view('setting/setting-roomLayout', $data);
    }
    public function insert_all(Request $request)
    {
        DB::beginTransaction();
        try{
            $targetPath = rand().'_'.$request->file('file')->getClientOriginalName();
            $request->file('file')->move('upload/time_excel/', $targetPath);

            $Reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();

            $spreadSheet = $Reader->load('upload/time_excel/'.$targetPath);
            $excelSheet = $spreadSheet->getActiveSheet();
            $spreadSheetAry = $excelSheet->toArray();
            $default_fine = $this->default_room_fine(session("branch_id")); // ค่าปรับเริ่มต้นของห้องใหม่ (คิดครั้งเดียวก่อนวนลูป)
            // $ta = [];
            foreach($spreadSheetAry as $key => $value){
                if($key == 0){ continue; }
                if (strpos($value[0], 'ตึก') !== false) {
                    // ทำสิ่งที่ต้องการเมื่อพบคำว่า "ตึก"
                    $building = new Building;
                    $building->name  =  $value[0];
                    $building->ref_branch_id  =  session("branch_id");
                    $building->save();
                    continue;
                }
                if (strpos($value[0], 'ชั้น') !== false) {
                    // ทำสิ่งที่ต้องการเมื่อพบคำว่า "ชั้น"
                    $floor = new Floor;
                    $floor->name  =  $value[0];
                    $floor->ref_building_id  =  $building->id;
                    $floor->save();
                    continue;
                }

                $room = new Room;
                $room->name  =  $value[0];
                $room->ref_floor_id  =  $floor->id;
                $this->apply_room_fine($room, $default_fine);
                $room->save();
                $this->create_room_meter($room);

            }

            DB::commit();
            return 1;
            $data = array(
                "status" => true,
                "modal" => "".view('user-time/import-excel-modal')
            );
            return $data;
            
        } catch (QueryException $err) {
            DB::rollBack();
        }
        
        $data['building'] = Building::where('ref_branch_id',session("branch_id"))->get();
        // $data['floor'] = Floor::where('ref_building_id',session("branch_id"))->get();
        return view('setting/setting-roomLayout', $data);
    }
    public function room_layout_building(Request $request)
    {
        $data['building'] = Building::where('ref_branch_id',session("branch_id"))->get();
        return view('setting/setting-roomLayout-building', $data);
    }
    public function room_layout_building_insert(Request $request)
    {
        DB::beginTransaction();
        try{
            $insert = new Building;
            $insert->name  =  $request->name;
            $insert->ref_branch_id  =  session("branch_id");
            $insert->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function room_layout_building_delete($id)
    {
        $building = Building::find($id);
        if (!$building) {
            return ['status' => false, 'message' => 'ไม่พบตึกนี้'];
        }

        DB::beginTransaction();
        try{
            // soft delete ตึก + ชั้น + ห้องทั้งหมดในตึก (ข้อมูลบิล/ใบเสร็จ/สัญญา ยังอยู่)
            foreach (Floor::where('ref_building_id', $id)->get() as $floor) {
                $this->soft_delete_floor($floor);
            }
            $building->name = $building->name.Building::DELETED_SUFFIX;
            $building->save();
            $building->delete();

            DB::commit();
            return ['status' => true];
        } catch (QueryException $err) {
            DB::rollBack();
            return ['status' => false, 'message' => 'ลบตึกไม่สำเร็จ'];
        }
    }
    // ข้อมูลแสดงในแจ้งเตือนก่อนลบห้อง/ชั้น/ตึก: รายชื่อห้องที่จะถูกลบไปด้วย + ห้องที่ยังมีผู้เช่า/ผู้จอง
    // ลบห้อง: เพิ่มที่ตั้งห้อง + จำนวนสัญญา/บิล/ใบเสร็จ ที่ยังเก็บไว้
    public function room_layout_delete_info($type, $id)
    {
        $rooms = Room::orderBy('name');
        if ($type == 'room') {
            $rooms = $rooms->where('id', $id);
        } elseif ($type == 'building') {
            $rooms = $rooms->whereHas('floor', function ($query) use ($id) {
                $query->where('ref_building_id', $id);
            });
        } else {
            $rooms = $rooms->where('ref_floor_id', $id);
        }
        $rooms = $rooms->get();

        $status = [1 => 'มีผู้จอง', 2 => 'มีผู้เช่า'];
        $data = [
            'rooms'    => $rooms->pluck('name'),
            'occupied' => $rooms->where('status', '!=', 0)->map(function ($room) use ($status) {
                return $room->name.' ('.($status[$room->status] ?? 'ไม่ว่าง').')';
            })->values(),
        ];

        if ($type == 'room' && $room = $rooms->first()) {
            $data['location'] = ($room->floor->building->name ?? '-').' / '.($room->floor->name ?? '-'); // ชื่อมีคำว่า ตึก/ชั้น อยู่แล้ว
            $data['history'] = [
                'สัญญา'   => Contract::where('ref_room_id', $id)->count(),
                'บิล'     => RentBill::where('ref_room_id', $id)->count(),
                'ใบเสร็จ' => Receipt::where('ref_room_id', $id)->count(),
            ];
            // บิลที่ยังไม่ชำระครบ (ไม่สมบูรณ์ / ค้างชำระ) — ลบห้องแล้วยังต้องตามเก็บ
            $data['unpaid_bills'] = RentBill::where('ref_room_id', $id)->whereIn('ref_status_id', [2, 3, 4, 7])->count();
        }

        return $data;
    }
    // ห้องใหม่: สร้างแถวมิเตอร์เดือนปัจจุบัน เลขเริ่มต้น 0 (หน้าทำสัญญาเข้าพัก/มิเตอร์ ต้องมีแถวนี้)
    private function create_room_meter($room)
    {
        $meter = new Meter; // $fillable มีแค่ ref_reason_id → set ทีละ property
        $meter->ref_room_id      = $room->id;
        $meter->month            = date('m');
        $meter->year             = date('Y');
        $meter->water_unit       = 0;
        $meter->electricity_unit = 0;
        $meter->save();
    }
    // ค่าปรับเริ่มต้นของห้องใหม่ในสาขา — กติกาอยู่ที่ Room::defaultFine (ใช้ร่วมกับตอนห้องกลับมาว่าง)
    private function default_room_fine($branch_id)
    {
        return Room::defaultFine($branch_id);
    }
    private function apply_room_fine($room, array $fine)
    {
        foreach ($fine as $field => $value) {
            $room->{$field} = $value;
        }
    }
    // soft delete ชั้น + ห้องทั้งหมดในชั้น — ใช้ทั้งลบชั้นและลบตึก
    private function soft_delete_floor($floor)
    {
        foreach (Room::where('ref_floor_id', $floor->id)->get() as $room) {
            Meter::where('ref_room_id', $room->id)->delete(); // ลบห้อง → ลบมิเตอร์ของห้อง
            $room->name = $room->name.Room::DELETED_SUFFIX;
            $room->save();
            $room->delete();
        }
        $floor->name = $floor->name.Floor::DELETED_SUFFIX;
        $floor->save();
        $floor->delete();
    }
    public function room_layout_floor($building_id)
    {
        $data['row']['floor'] = Floor::where('ref_building_id', $building_id)->get();
        return view('setting/setting-roomLayout-floor', $data);
    }
    public function room_layout_floor_insert(Request $request)
    {
        DB::beginTransaction();
        try{
            $insert = new Floor;
            $insert->name  =  $request->name;
            $insert->ref_building_id  =  $request->ref_building_id;
            $insert->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function room_layout_floor_delete($id)
    {
        $floor = Floor::find($id);
        if (!$floor) {
            return ['status' => false, 'message' => 'ไม่พบชั้นนี้'];
        }

        DB::beginTransaction();
        try{
            // soft delete ชั้น + ห้องทั้งหมดในชั้น (ข้อมูลบิล/ใบเสร็จ/สัญญา ยังอยู่)
            $this->soft_delete_floor($floor);

            DB::commit();
            return ['status' => true];
        } catch (QueryException $err) {
            DB::rollBack();
            return ['status' => false, 'message' => 'ลบชั้นไม่สำเร็จ'];
        }
    }
    public function room_layout_room($floor_id)
    {
        $data['floor']['room'] = Room::where('ref_floor_id', $floor_id)->orderBy('name')->get();
        return view('setting/setting-roomLayout-room', $data);
    }
    public function room_layout_room_insert(Request $request)
    {
        DB::beginTransaction();
        try{
            $insert = new Room;
            $insert->name  =  $request->name;
            $insert->ref_floor_id  =  $request->ref_floor_id;
            $insert->minimum_water_bill = 0;
            $this->apply_room_fine($insert, $this->default_room_fine(session("branch_id")));
            $insert->save();
            $this->create_room_meter($insert);

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function room_layout_room_update(Request $request)
    {
        DB::beginTransaction();
        try{
            foreach($request->room as $room){
                $update = Room::find($room['id']);
                $update->name  =  $room['value'];
                $update->save();
            }
                
            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function room_layout_room_delete($id)
    {
        // ห้องที่ยังมีผู้เช่า/ผู้จอง ลบได้ — แจ้งเตือนผลที่ตามมาก่อนลบแล้ว (confirmLayoutDelete)
        $room = Room::find($id);
        if (!$room) {
            return ['status' => false, 'message' => 'ไม่พบห้องนี้'];
        }

        DB::beginTransaction();
        try{
            // soft delete: ห้องหายจากรายการ แต่ข้อมูลที่เกี่ยวกับห้องยังอยู่ — ชื่อห้องต่อท้ายว่าถูกลบแล้ว
            Meter::where('ref_room_id', $room->id)->delete(); // ลบห้อง → ลบมิเตอร์ของห้อง
            $room->name = $room->name.Room::DELETED_SUFFIX;
            $room->save();
            $room->delete();

            DB::commit();
            return ['status' => true];
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    // public function water_electric_bill(Request $request)
    // {
    //     return view('setting/setting-waterElectricBill');
    // }
    public function water_electric_bill(Request $request)
    {
        $data['buildings'] = Building::where('ref_branch_id', session("branch_id"))->get();
        $data['floors'] = Floor::whereHas('building', function ($query) {
                                            $query->where('ref_branch_id', session("branch_id"));
                                        })->get();
        $data['page_url'] = 'setting/water-electric-bill';

        return view('setting/setting-waterElectricBill', $data);
    }
    public function water_electric_bill_datatable(Request $request)
    {
        $results = Room::orderBy('rooms.name', 'ASC')
                        ->leftJoin('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                        ->leftJoin('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                        ->whereHas('floor.building', function ($query) {
                            $query->where('ref_branch_id', session("branch_id"));
                        })
                        ->select('rooms.*');
        
        if($request->building != "all"){
            $results = $results->Where('buildings.id', $request->building);
        }
        if($request->floor != "all"){
            $results = $results->Where('floors.id', $request->floor);
        }

        $limit = 15;
        if(@$request['limit']){
            $limit = $request['limit'];
        }
        // $data['prefix'] = [ 1 => 'บริษัท', 2 => 'นาย', 3 => 'นางสาว', 4 => 'นาง'];
        $results = $results->paginate($limit);

        $data['list_data'] = $results;

        return view('setting/setting-waterElectricBill-table', $data);
    }

    public function water_bill_edit($id)
    {
        $data['page_url'] = 'water-electric-bill';
        $water_bill = Room::find($id);
        $data['water_bill'] = $water_bill;
        if($water_bill){
            $data['how'] = [$water_bill->how_to_cal_water => 'checked' ];
        }else{
            $data['how'] = [ 4 => 'checked' ];
        }
        return view('setting/setting-waterBill-form', $data);
    }

    public function electric_bill_edit($id)
    {
        $data['page_url'] = 'water-electric-bill';
        $electric_bill = Room::find($id);
        $data['electric_bill'] = $electric_bill;
        if($electric_bill){
            $data['how'] = [$electric_bill->how_to_cal_ele => 'checked' ];
        }else{
            $data['how'] = [ 3 => 'checked' ];
        }
        return view('setting/setting-electricBill-form', $data);
    }

    public function water_bill_update(Request $request, $id)
    {
        DB::beginTransaction();

        try{
            $data_update['how_to_cal_water'] = $request->how_to_cal_water ?? 0;
            if($request->how_to_cal_water == 3){
                $data_update['water_baht_per_unit'] = $request->water_baht_per_unit ?? 0;
            }else{
                $data_update['water_baht_per_unit'] = $request->water_baht_per_unit_2 ?? 0;
            }

            $data_update['water_monthly_rental'] = $request->water_monthly_rental ?? 0;
            $data_update['minimum_water_bill'] = $request->minimum_water_bill ?? 0;
            
            $update = Room::whereIn('id', explode(',', $id))
                            ->update($data_update);
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function electric_bill_update(Request $request, $id)
    {
        DB::beginTransaction();

        try{

            $data_update['how_to_cal_ele'] = $request->how_to_cal_ele ?? 0;
            if($request->how_to_cal_ele == 2){
                $data_update['ele_baht_per_unit'] = $request->ele_baht_per_unit ?? 0;
            }else{
                $data_update['ele_baht_per_unit'] = $request->ele_baht_per_unit_2 ?? 0;
            }

            $data_update['ele_monthly_rental'] = $request->ele_monthly_rental ?? 0;
            $data_update['minimum_ele_bill'] = $request->minimum_ele_bill ?? 0;

            $update = Room::whereIn('id', explode(',', $id))
                            ->update($data_update);

            // คิดค่าไฟในบิลไม่สมบูรณ์ของห้องเหล่านี้ใหม่ ตามราคาค่าไฟใหม่
            foreach (explode(',', $id) as $roomId) {
                \App\Services\IncompleteBillSync::syncElectricityRate($roomId);
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function service_discount(Request $request)
    {
        $data['page_url'] = 'setting/setting-serviceDiscount';
        return view('setting/setting-serviceDiscount', $data);
    }

    public function service_datatable(Request $request)
    {
        $data['building'] = Building::where('ref_branch_id',session("branch_id"))->get();
        
        // $data['list_data'] = $results;

        return view('setting/setting-service-table', $data);
    }
    public function get_service(Request $request)
    {
        $data['service'] = Service::where('ref_branch_id',session("branch_id"))->get();
        
        // $data['list_data'] = $results;

        return view('setting/setting-service-form-add', $data);
    }
    public function delete_service(Request $request)
    {
        $data['service'] = Service::where('ref_branch_id',session("branch_id"))->get();
        
        // $data['list_data'] = $results;

        return view('setting/setting-service-form-delete', $data);
    }
    // ฟอร์ม "เพิ่มค่าบริการหลายห้อง" — เลือกค่าบริการที่จะเพิ่ม (flow เดียวกับลบค่าบริการหลายห้อง)
    public function add_service_multi(Request $request)
    {
        $data['service'] = Service::where('ref_branch_id',session("branch_id"))->get();

        return view('setting/setting-service-form-add-multi', $data);
    }
    // เพิ่มค่าบริการที่เลือกให้ห้องที่เลือก — ไม่แตะค่าบริการอื่นที่ห้องมีอยู่แล้ว ; ห้องที่มีค่าบริการนี้อยู่แล้ว → ปรับราคาตามที่กรอก
    public function service_on_room_add(Request $request)
    {
        DB::beginTransaction();
        try{
            foreach ((array) $request->id as $room_id) {
                foreach ((array) $request->ref_service_id as $service_id) {
                    $row = RoomHasService::where('ref_room_id', $room_id)->where('ref_service_id', $service_id)->first() ?? new RoomHasService;
                    $row->ref_room_id    = $room_id;
                    $row->ref_service_id = $service_id;
                    $row->price          = $request->price[$service_id] ?? 0;
                    $row->save();
                }

                // ใส่ค่าบริการที่เพิ่มลงบิลไม่สมบูรณ์ของห้องนี้ด้วย
                \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function service_room($id)
    {
        // $data['service_id'] = RoomHasService::where('ref_room_id', $id)->pluck('ref_service_id')->toArray();
        $data['service'] = Service::with(['room_has_service' => function ($query) use ($id) {
                                        $query->where('ref_room_id', $id);
                                    }])->where('ref_branch_id',session("branch_id"))->get();
        
        $data['room_id'] = $id;

        return view('setting/setting-service-view', $data);
    }

    public function service_insert(Request $request)
    {
        DB::beginTransaction();

        try{
            $insert = new Service;
            $insert->name  =  $request->name;
            $insert->price  =  $request->price;
            $insert->ref_branch_id  =  session("branch_id");
            $insert->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function service_update(Request $request, $id)
    {
        DB::beginTransaction();
        // return 1;
        try{

            $update = Service::find($id);
            $update->name  =  $request->name;
            $update->price  =  $request->price;
            $renamed = $update->isDirty('name');
            $update->save();

            // เปลี่ยนชื่อ → ชื่อรายการในบิลไม่สมบูรณ์ของห้องที่ใช้ค่าบริการนี้เปลี่ยนตาม
            // (ราคาในบิลใช้ราคาของแต่ละห้อง ไม่ใช่ราคาตั้งต้นนี้)
            if ($renamed) {
                foreach (RoomHasService::where('ref_service_id', $id)->pluck('ref_room_id')->unique() as $room_id) {
                    \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
                }
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function service_room_update(Request $request)
    {
        DB::beginTransaction();
        try{
            $ref_room_id = explode(',',$request->ref_room_id);
            RoomHasService::whereIn('ref_room_id', $ref_room_id)->delete();
            if(@$ref_room_id){
                foreach($ref_room_id as $room_id){
                    if(@$request->ref_service_id){
                        foreach($request->ref_service_id as $id){
                            $insert = new RoomHasService;
                            $insert->ref_room_id  =  $room_id;
                            $insert->ref_service_id  =  $id;
                            $insert->price  =  $request->price[$id];
                            $insert->save();
                        }
                    }

                    // อัปเดตค่าบริการ/ส่วนลดในบิลไม่สมบูรณ์ทุกใบของห้องนี้ให้ตรงกับเมนู
                    \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
                }

            }
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function service_on_room_delete(Request $request)
    {
        DB::beginTransaction();
        try{
            RoomHasService::whereIn('ref_room_id', $request->id)->whereIn('ref_service_id', $request->ref_service_id)->delete();

            // เอาค่าบริการที่ลบออกจากบิลไม่สมบูรณ์ของห้องเหล่านี้ด้วย
            foreach ((array) $request->id as $room_id) {
                \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function service_delete($id)
    {
        DB::beginTransaction();
        try{
            $roomIds = RoomHasService::where('ref_service_id', $id)->pluck('ref_room_id')->unique();
            Service::destroy($id);
            RoomHasService::where('ref_service_id', $id)->delete();

            // เอาค่าบริการที่ลบออกจากบิลไม่สมบูรณ์ของห้องที่เคยใช้
            foreach ($roomIds as $room_id) {
                \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }

    /////////////////////////////////////////////////
    /////////////////////////////////////////////////
    
    public function discount_discount(Request $request)
    {
        $data['page_url'] = 'setting/setting-discountDiscount';
        return view('setting/setting-discountDiscount', $data);
    }

    public function discount_datatable(Request $request)
    {
        $data['building'] = Building::where('ref_branch_id',session("branch_id"))->get();

        return view('setting/setting-discount-table', $data);
    }
    public function get_discount(Request $request)
    {
        $data['discount'] = Discount::where('ref_branch_id',session("branch_id"))->get();

        return view('setting/setting-discount-form-add', $data);
    }
    public function delete_discount(Request $request)
    {
        $data['discount'] = Discount::where('ref_branch_id',session("branch_id"))->get();

        return view('setting/setting-discount-form-delete', $data);
    }
    // ฟอร์ม "เพิ่มส่วนลดหลายห้อง" — เลือกส่วนลดที่จะเพิ่ม (flow เดียวกับลบส่วนลดหลายห้อง)
    public function add_discount_multi(Request $request)
    {
        $data['discount'] = Discount::where('ref_branch_id',session("branch_id"))->get();

        return view('setting/setting-discount-form-add-multi', $data);
    }
    // เพิ่มส่วนลดที่เลือกให้ห้องที่เลือก — ไม่แตะส่วนลดอื่นที่ห้องมีอยู่แล้ว ; ห้องที่มีส่วนลดนี้อยู่แล้ว → ปรับราคาตามที่กรอก
    public function discount_on_room_add(Request $request)
    {
        DB::beginTransaction();
        try{
            foreach ((array) $request->id as $room_id) {
                foreach ((array) $request->ref_discount_id as $discount_id) {
                    $row = RoomHasDiscount::where('ref_room_id', $room_id)->where('ref_discount_id', $discount_id)->first() ?? new RoomHasDiscount;
                    $row->ref_room_id     = $room_id;
                    $row->ref_discount_id = $discount_id;
                    $row->price           = $request->price[$discount_id] ?? 0;
                    $row->save();
                }

                // ใส่ส่วนลดที่เพิ่มลงบิลไม่สมบูรณ์ของห้องนี้ด้วย
                \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function discount_room($id)
    {
        // $data['discount_id'] = RoomHasDiscount::where('ref_room_id', $id)->pluck('ref_discount_id')->toArray();
        $data['discount'] = Discount::with(['room_has_discount' => function ($query) use ($id) {
                                        $query->where('ref_room_id', $id);
                                    }])->where('ref_branch_id',session("branch_id"))->get();
        $data['room_id'] = $id;

        return view('setting/setting-discount-view', $data);
    }

    public function discount_insert(Request $request)
    {
        DB::beginTransaction();

        try{
            $insert = new Discount;
            $insert->name  =  $request->name;
            $insert->price  =  $request->price;
            $insert->ref_branch_id  =  session("branch_id");
            $insert->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function discount_update(Request $request, $id)
    {
        DB::beginTransaction();
        // return 1;
        try{

            $update = Discount::find($id);
            $update->name  =  $request->name;
            $update->price  =  $request->price;
            $renamed = $update->isDirty('name');
            $update->save();

            // เปลี่ยนชื่อ → ชื่อรายการในบิลไม่สมบูรณ์ของห้องที่ใช้ส่วนลดนี้เปลี่ยนตาม
            // (ราคาในบิลใช้ราคาของแต่ละห้อง ไม่ใช่ราคาตั้งต้นนี้)
            if ($renamed) {
                foreach (RoomHasDiscount::where('ref_discount_id', $id)->pluck('ref_room_id')->unique() as $room_id) {
                    \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
                }
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function discount_room_update(Request $request)
    {
        DB::beginTransaction();
        try{
            $ref_room_id = explode(',',$request->ref_room_id);
            RoomHasDiscount::whereIn('ref_room_id', $ref_room_id)->delete();
            foreach($ref_room_id as $room_id){
                foreach($request->ref_discount_id ?? [] as $id){
                    $insert = new RoomHasDiscount;
                    $insert->ref_room_id  =  $room_id;
                    $insert->ref_discount_id  =  $id;
                    $insert->price  =  $request->price[$id];
                    $insert->save();
                }

                // อัปเดตค่าบริการ/ส่วนลดในบิลไม่สมบูรณ์ทุกใบของห้องนี้ให้ตรงกับเมนู
                \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
            }
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function discount_on_room_delete(Request $request)
    {
        DB::beginTransaction();
        try{
            RoomHasDiscount::whereIn('ref_room_id', $request->id)->whereIn('ref_discount_id', $request->ref_discount_id)->delete();

            // เอาส่วนลดที่ลบออกจากบิลไม่สมบูรณ์ของห้องเหล่านี้ด้วย
            foreach ((array) $request->id as $room_id) {
                \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function discount_delete($id)
    {
        DB::beginTransaction();
        try{
            $roomIds = RoomHasDiscount::where('ref_discount_id', $id)->pluck('ref_room_id')->unique();
            Discount::destroy($id);
            RoomHasDiscount::where('ref_discount_id', $id)->delete();

            // เอาส่วนลดที่ลบออกจากบิลไม่สมบูรณ์ของห้องที่เคยใช้
            foreach ($roomIds as $room_id) {
                \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
            }

            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }

    /////////////////////////////////////////////////
    /////////////////////////////////////////////////

    public function bank(Request $request)
    {
        
        $data['page_url'] = 'setting/bank';
        $data['bank'] = Bank::where('ref_branch_id',session("branch_id"))->get();

        return view('setting/setting-bank', $data);
    }
    public function bank_datatable(Request $request)
    {
        $results = Bank::where('ref_branch_id',session("branch_id"))->orderBy('id','DESC')->get();
        
        $data['list_data'] = $results;

        return view('setting/setting-bank-table', $data);
    }
    
    public function bank_insert(Request $request)
    {
        DB::beginTransaction();

        try{
            $insert = new Bank;
            $insert->bank  =  $request->bank;
            $insert->branch  =  $request->branch;
            $insert->bank_account_name  =  $request->bank_account_name;
            $insert->bank_account_number  =  $request->bank_account_number;
            $insert->remark  =  $request->remark;
            $insert->ref_branch_id  =  session("branch_id");
            $insert->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function bank_edit($id)
    {
        $data['page_url'] = 'bank';
        $data['bank'] = Bank::find($id);
        return view('setting/setting-bank-form', $data);
    }
 

    public function bank_update(Request $request, $id)
    {
        DB::beginTransaction();

        try{

            $update = Bank::find($id);
            $update->bank  =  $request->bank;
            $update->branch  =  $request->branch;
            $update->bank_account_name  =  $request->bank_account_name;
            $update->bank_account_number  =  $request->bank_account_number;
            $update->remark  =  $request->remark;
            $update->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function bank_delete($id)
    {
        DB::beginTransaction();
        try{
            Bank::destroy($id);
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    
    /////////////////////////////////////////////////
    /////////////////////////////////////////////////

    public function blacklist(Request $request)
    {
        $data['page_url'] = 'setting/blacklist';
        $data['renters'] = Renter::where('blacklist_status', 0)->get();

        return view('setting/setting-blacklist', $data);
    }
    public function blacklist_datatable(Request $request)
    {
        $results = Renter::where('blacklist_status', 1)->orderBy('blacklist_date', 'desc');
        
        if(@$request->search){
            $results = $results->where(function ($query) use ($request) {
                                    $query->where('name','LIKE','%'.$request->search.'%')
                                        ->orWhere('surname','LIKE','%'.$request->search.'%')
                                        ->orWhere('phone','LIKE','%'.$request->search.'%')
                                        ->orWhere('id_card_number','LIKE','%'.$request->search.'%');
                                });
        }

        $limit = 15;
        if(@$request['limit']){
            $limit = $request['limit'];
        }
        // $data['prefix'] = [ 1 => 'บริษัท', 2 => 'นาย', 3 => 'นางสาว', 4 => 'นาง'];
        $results = $results->paginate($limit);
        
        $data['list_data'] = $results;

        return view('setting/setting-blacklist-table', $data);
    }
    
    public function blacklist_insert(Request $request)
    {
        DB::beginTransaction();

        try{
            $update = Renter::find($request->id);
            $update->blacklist_detail  =  $request->blacklist_detail;
            $update->blacklist_status  =  1;
            $update->blacklist_date  =  Carbon::now();
            $update->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function blacklist_edit($id)
    {
        $data['page_url'] = 'blacklist';
        $data['renters'] = Renter::where('blacklist_status', 0)->get();
        $data['blacklist'] = Renter::find($id);
        return view('setting/setting-blacklist-form', $data);
    }
 

    public function blacklist_update(Request $request)
    {
        DB::beginTransaction();

        try{
                $update = Renter::find($request->last_id);
                $update->blacklist_detail  =  null;
                $update->blacklist_status  =  0;
                $update->save();

                $update_new = Renter::find($request->id);
                $update_new->blacklist_detail  =  $request->blacklist_detail;
                $update_new->blacklist_status  =  1;
                $update_new->blacklist_date  =  $update->blacklist_date;
                $update_new->save();
                
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function blacklist_delete($id)
    {
        DB::beginTransaction();
        try{

            if(Auth::user()->user_has_branch->position->id == 1)
            {
                $update = Renter::find($id);
                $update->blacklist_detail  =  null;
                $update->blacklist_status  =  0;
                $update->blacklist_date  =  null;
                $update->save();
                DB::commit();
                return 1;

            }else{
                return 0;
            }
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    /////////////////////////////////////////////////    /////////////////////////////////////////////////

    public function company(Request $request)
    {
        
        $data['page_url'] = 'setting/company';
        $data['company'] = Company::where('ref_branch_id',session("branch_id"))->get();

        return view('setting/setting-company', $data);
    }
    public function company_datatable(Request $request)
    {
        $results = Company::where('ref_branch_id',session("branch_id"))->orderBy('id','DESC')->get();
        
        $data['list_data'] = $results;

        return view('setting/setting-company-table', $data);
    }
    
    public function company_insert(Request $request)
    {
        DB::beginTransaction();

        try{
            $insert = new Company;
            $insert->name  =  $request->name;
            $insert->detail  =  $request->detail;
            $insert->ref_branch_id  =  session("branch_id");
            $insert->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function company_edit($id)
    {
        $data['page_url'] = 'company';
        $data['company'] = Company::find($id);
        return view('setting/setting-company-form', $data);
    }
 

    public function company_update(Request $request, $id)
    {
        DB::beginTransaction();

        try{

            $update = Company::find($id);
            $update->name  =  $request->name;
            $update->detail  =  $request->detail;
            $update->save();
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function company_delete($id)
    {
        DB::beginTransaction();
        try{
            Company::destroy($id);
            
            DB::commit();
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    ////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////
    //    User User User User
    ////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////
    /**
     * ตำแหน่งของคนที่ล็อกอิน "ในสาขาปัจจุบัน" (ไม่ใช่ users.ref_position_id ซึ่งเป็นค่ารวมทั้งระบบ)
     * คืน null ถ้าไม่ได้ล็อกอิน หรือไม่ได้เป็นสมาชิกสาขานี้
     */
    private function personnel_branch_position()
    {
        $user = Auth::guard()->user();
        if(!$user){
            return null;
        }
        $uhb = UserHasBranch::where('ref_branch_id', session("branch_id"))->where('ref_user_id', $user->id)->first();
        return $uhb ? $uhb->ref_position_id : null;
    }

    /** แก้ไขบุคลากร/เปลี่ยนตำแหน่ง ทำได้เฉพาะเจ้าของหอพักของสาขานี้ (ตรงกับที่ UI เปิดให้เห็น) */
    private function personnel_can_manage()
    {
        return $this->personnel_branch_position() == 1;
    }

    /** เพิ่ม/ลบบุคลากร ปิดเฉพาะแม่บ้าน(3) กับ รปภ(4) ให้ตรงกับ class d-write ในหน้าจอ */
    private function personnel_can_write()
    {
        $position = $this->personnel_branch_position();
        return $position !== null && !in_array($position, [3, 4]);
    }

    public function insert_user_has_branch(Request $request) // เพิ่ม บุคลากร จาก เบอร์โทร email
    {
        if(!$this->personnel_can_write()){
            return "คุณไม่มีสิทธิ์ในการใช้งาน";
        }
        DB::beginTransaction();
        try{
            // Validate required field
            if (empty($request->email)) {
                return "กรุณากรอกอีเมลหรือเบอร์โทรศัพท์เพื่อค้นหา";
            }
            
            // $user = User::where('email', $request->email)->first();
            $email_check = $request->email;
            $user = User::where(function ($query) use ($email_check) {
                $query->where('email', $email_check)
                ->orWhere('phone', $email_check);
            })
            ->first();
            
            if(!$user){
                return "ไม่พบบุคลากร";
            }
            $ref_position_id = $user->ref_position_id;
            $u_h_b = UserHasBranch::where('ref_user_id', $user->id)->where("ref_branch_id", session("branch_id"))->first();

            if($u_h_b){
                return "บุคลากรนี้อยู่ในสาขานี้อยู่แล้ว";
            }
            // return $user->id;
            $uhb = new UserHasBranch;
            $uhb->ref_user_id  =  $user->id;
            $uhb->ref_branch_id  =  session("branch_id");
            $uhb->ref_position_id  =  Position::EMPLOYEE;
            $uhb->save();

            // สร้างสิทธิ์ของ user ในสาขานี้ตามค่าเริ่มต้นของตำแหน่ง
            PermissionGroupHasUserBranch::apply_position_default($user->id, session("branch_id"), $uhb->ref_position_id);

            DB::commit();
            
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function insert_user_to_branch(Request $request) // สร้าง บุคลากร ด้วยตนเอง
    {
        if(!$this->personnel_can_write()){
            return "คุณไม่มีสิทธิ์ในการใช้งาน";
        }
        DB::beginTransaction();
        try{
            // Validate required fields
            if (empty($request->name)) {
                return "กรุณากรอกชื่อพนักงาน";
            }
            if (empty($request->salary)) {
                return "กรุณากรอกเงินเดือน";
            }
            if (empty($request->phone)) {
                return "กรุณากรอกเบอร์โทรศัพท์";
            }
            if (empty($request->email)) {
                return "กรุณากรอกอีเมล";
            }
            if (empty($request->password)) {
                return "กรุณากรอกรหัสผ่าน";
            }
            
            $work_start_date = null;
            if($request->work_start_date){
                $work_start_date = Carbon::createFromFormat('d/m/Y', $request->work_start_date)->format('Y-m-d');
            }

            $ref_user_id = $request->ref_user_id;
            if($ref_user_id == null){
                $ref_user_id = 0;
            }

            $user = new User;
            $user->name  =  $request->name;
            $user->username  =  $request->username;
            $user->salary  =  preg_replace('/\D/', '', $request->salary);
            $user->phone  =  $request->phone;
            $user->email  =  $request->email;
            $user->work_start_date  =  $work_start_date;
            $user->ref_position_id  =  $request->ref_position_id;
            $user->ref_user_id  =  $ref_user_id;
            $user->remark  =  $request->remark;
            // $user->ref_branch_id  =  session("branch_id");
            $user->password = Hash::make($request->password);
            $user->save();

            $uhb = new UserHasBranch;
            $uhb->ref_user_id  =  $user->id;
            $uhb->ref_branch_id  =  session("branch_id");
            $uhb->ref_position_id  =  $request->ref_position_id;
            $uhb->save();

            // สร้างสิทธิ์ของ user ในสาขานี้ตามค่าเริ่มต้นของตำแหน่ง
            PermissionGroupHasUserBranch::apply_position_default($user->id, session("branch_id"), $uhb->ref_position_id);


            DB::commit();
            
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }
    public function update_user(Request $request, $id)
    {
        if(!$this->personnel_can_manage()){
            return "คุณไม่มีสิทธิ์ในการใช้งาน";
        }
        $user = User::find($id);
        if(!$user){
            return "ไม่พบข้อมูลบุคลากร";
        }
        $uhb = UserHasBranch::where('ref_user_id',$id)->where('ref_branch_id', session("branch_id"))->first();
        if(!$uhb){
            return "บุคลากรคนนี้ไม่ได้อยู่ในสาขานี้";
        }

        $work_start_date = null;
        if(!empty($request->work_start_date)){
            try{
                $work_start_date = Carbon::createFromFormat('d/m/Y', $request->work_start_date)->format('Y-m-d');
            } catch (\Exception $e) {
                return "รูปแบบวันที่เข้าทำงานไม่ถูกต้อง (วัน/เดือน/ปี)";
            }
        }

        DB::beginTransaction();
        // return $request;
        try{
            $user->name  =  $request->name;
            $user->username  =  $request->username;
            $user->salary  =  preg_replace('/\D/', '', $request->salary);
            $user->phone  =  $request->phone;
            $user->email  =  $request->email;
            $user->work_start_date  =  $work_start_date;
            $user->ref_position_id  =  $request->ref_position_id;
            $user->remark  =  $request->remark;
            if(!empty($request->password)){
                $user->password = Hash::make($request->password);
            }
            $user->save();

            $uhb->ref_position_id  =  $request->ref_position_id;
            $uhb->save();

            PermissionGroupHasUserBranch::where('ref_user_id', $id)->where('ref_branch_id', session("branch_id"))->update(['status' => 0]);

            // ต้องจำกัดเฉพาะแถวของ user คนนี้ในสาขานี้ กันไปแก้สิทธิ์ของคนอื่น
            $permission_id = $request->permission_id ?: [];
            if(count($permission_id)){
                PermissionGroupHasUserBranch::whereIn('id', $permission_id)
                    ->where('ref_user_id', $id)
                    ->where('ref_branch_id', session("branch_id"))
                    ->update(['status' => 1]);
            }

            DB::commit();
            return 1;
        } catch (\Throwable $err) {
            DB::rollBack();
            return "บันทึกไม่สำเร็จ : ".$err->getMessage();
        }
    }
    
    public function room_layout_qr_code(Request $request)
    {
        $data['qr_code'] = QRCode::where('ref_branch_id', session("branch_id"))->get();
        $data['building'] = Building::where('ref_branch_id',session("branch_id"))->get();
        return view('setting/setting-roomLayout-qr-code', $data);
    }
    
    public function upload_qr_code(Request $request)
    {
        DB::beginTransaction();

        try{
            $request->validate([
                'qr_code' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ],[
                'qr_code.required' => 'กรุณาเลือกรูปภาพ',
                'qr_code.image' => 'ไฟล์ที่เลือกต้องเป็นรูปภาพเท่านั้น',
                'qr_code.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: jpeg, png, jpg, gif หรือ webp',
                'qr_code.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
            ]);
            $qrc = new QRCode;            
            $qrc->ref_branch_id = session("branch_id");
            if($request->file('qr_code')){
                // return 123;
                $file = $request->file('qr_code');
                $nameExtension = $file->getClientOriginalName();
                $extension = pathinfo($nameExtension, PATHINFO_EXTENSION);
                $img_name = pathinfo($nameExtension, PATHINFO_FILENAME);
                $path = "upload/qr-code/";
                $image_name = $img_name.rand().'.'.$extension;

                $qrc->qr_code = $image_name;

            }
            $qrc->save();

            DB::commit();
            
            if(@$file) {
                @unlink("$path/$lastImage");
                $file->move($path, $image_name);
            }

            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
            
    }
    public function update_qr_code(Request $request)
    {
        DB::beginTransaction();

        try{
            Floor::query()->update(['qr_code' => ""]);
            if(!$request->floor){
                DB::commit();
                return 1;
            }
            foreach($request->floor as $key => $floor){
                $qrc = Floor::find($key);            
                $qrc->qr_code = $floor;
                $qrc->save();
            }
            
            DB::commit();
            
            return 1;
        } catch (QueryException $err) {
            DB::rollBack();
        }
            
    }
    public function delete_qr_code($id)
    {
        DB::beginTransaction();
        try{
            $qr_code = QRCode::find($id);
            $delete = QRCode::destroy(explode(',',$id));

            Floor::where('qr_code', $qr_code->qr_code)->update(['qr_code' => ""]);

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
        }
        //
    }
    public function change_position(Request $request, $user_has_branch_id)
    {
        if(!$this->personnel_can_manage()){
            return "คุณไม่มีสิทธิ์ในการใช้งาน";
        }

        // ต้องล็อกไว้ที่สาขาปัจจุบันเท่านั้น กันยิง id ของสาขาอื่นเข้ามา
        $uhb = UserHasBranch::where('id', $user_has_branch_id)->where('ref_branch_id', session("branch_id"))->first();
        if(!$uhb){
            return "ไม่พบบุคลากรคนนี้ในสาขานี้";
        }
        if($uhb->ref_user_id == Auth::id()){
            return "คุณไม่สามารถเปลี่ยนตำแหน่งของตัวเองได้";
        }

        DB::beginTransaction();
        try{
            $changed_to_employee = $uhb->ref_position_id != Position::EMPLOYEE && $request->ref_position_id == Position::EMPLOYEE;

            $uhb->ref_position_id  =  $request->ref_position_id;
            $uhb->save();

            // เปลี่ยนเป็นพนักงาน -> รีเซ็ตสิทธิ์เป็นค่าเริ่มต้นของพนักงาน
            if($changed_to_employee){
                PermissionGroupHasUserBranch::apply_position_default($uhb->ref_user_id, $uhb->ref_branch_id, Position::EMPLOYEE);
            }

            DB::commit();

            return 1;
        } catch (\Throwable $err) {
            DB::rollBack();
            return "บันทึกไม่สำเร็จ : ".$err->getMessage();
        }
        //
    }
    public function delete_user_in_branch(Request $request, $id)
    {
        DB::beginTransaction();
        // $ref_position_id = 1 เจ้าของหอพัก
        try{

            $user = Auth::guard()->user();
            if($user){
                // ใช้ตำแหน่ง "ในสาขาปัจจุบัน" เป็นตัวตัดสินสิทธิ์
                $user_position = $this->personnel_branch_position();
                if(!$this->personnel_can_write()){
                    DB::rollBack();
                    return response()->json([ "title"=> "เกิดข้อผิดพลาด", "text"=> "คุณไม่มีสิทธิ์ในการใช้งาน"],500);
                }
                // จำกัดเฉพาะสมาชิกของสาขาปัจจุบัน กันยิง id ของสาขาอื่นเข้ามา
                $branch = UserHasBranch::whereIn('id', explode(',',$id))->where('ref_branch_id', session("branch_id"))->get();
                if(count($branch) > 0)
                {
                    foreach($branch as $data){
                        if($user->id == $data->ref_user_id){
                            DB::rollBack();
                            return response()->json([ "title"=> "เกิดข้อผิดพลาด", "text"=> "คุณไม่สามารถลบตัวเองออกได้ !"],500);
                        }
                        $data_position = $data->ref_position_id;

                        if($data_position == 1){
                            if($user_position != 1){
                                DB::rollBack();
                                return response()->json([ "title"=> "เกิดข้อผิดพลาด", "text"=> "คุณไม่สามารถลบข้อมูลของเจ้าของหอพักได้ !"],500);
                            }
                        }
                        UserHasBranch::destroy($data->id);
                        PermissionGroupHasUserBranch::where('ref_user_id', $data->ref_user_id)->where('ref_branch_id', session("branch_id"))->delete();
                    }
                }
                else
                {
                    DB::rollBack();
                    return response()->json([ "title"=> "เกิดข้อผิดพลาด", "text"=> "ไม่พบข้อมูลบุคลากรที่ต้องการลบ !"],500);
                }
                DB::commit();
                return response()->json([ "title"=> "ดำเนินการสำเร็จ", "text"=> "ลบข้อมูลผู้ลงทะเบียนเรียบร้อย"],200);
            }
            else
            {
                DB::rollBack();
                return response()->json([ "title"=> "เกิดข้อผิดพลาด", "text"=> "ไม่พบข้อมูลผู้ใช้งาน !"],500);
            }

            // DB::commit();
            // return true;
        } catch (\Throwable $err) {
            DB::rollBack();
            return response()->json([ "title"=> "เกิดข้อผิดพลาด", "text"=> $err->getMessage()],500);
        }
        //
    }
    /////////////////////////////////////////////////
    
    public function insert_electricity_bill(Request $request)
    {
        DB::beginTransaction();
        try{
            $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
            $insert = new Electricity;
            $insert->use_unit = $request->use_unit;
            $insert->amount = $request->amount;
            $insert->payment_date = $payment_date;
            $insert->ref_branch_id = session("branch_id");
            if($request->file('slip')){
                // return 123;
                    $request->validate([
                        'slip' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                    ],[
                        'slip.required' => 'กรุณาเลือกรูปภาพ',
                        'slip.image' => 'ไฟล์ที่เลือกต้องเป็นรูปภาพเท่านั้น',
                        'slip.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: jpeg, png, jpg, gif หรือ webp',
                        'slip.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
                    ]);
                $file = $request->file('slip');
                $nameExtension = $file->getClientOriginalName();
                $extension = pathinfo($nameExtension, PATHINFO_EXTENSION);
                $img_name = pathinfo($nameExtension, PATHINFO_FILENAME);
                $path = "upload/slip/";
                $slip = $img_name.rand().'.'.$extension;
                $insert->slip = $slip;
            }
            $insert->save();

            if(@$file) $file->move($path, $slip);

            DB::commit();

            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        // return view('analysis/analysis-elect');
    }
    /////////////////////////////////////////////////
    
    public function insert_water_bill(Request $request)
    {
        DB::beginTransaction();
        try{
            $payment_date = Carbon::createFromFormat('d/m/Y', $request->payment_date)->format('Y-m-d');
            $insert = new Water;
            $insert->use_unit = $request->use_unit;
            $insert->amount = $request->amount;
            $insert->payment_date = $payment_date;
            $insert->ref_branch_id = session("branch_id");
            if($request->file('slip')){
                // return 123;
                    $request->validate([
                        'slip' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                    ],[
                        'slip.required' => 'กรุณาเลือกรูปภาพ',
                        'slip.image' => 'ไฟล์ที่เลือกต้องเป็นรูปภาพเท่านั้น',
                        'slip.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: jpeg, png, jpg, gif หรือ webp',
                        'slip.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
                    ]);
                $file = $request->file('slip');
                $nameExtension = $file->getClientOriginalName();
                $extension = pathinfo($nameExtension, PATHINFO_EXTENSION);
                $img_name = pathinfo($nameExtension, PATHINFO_FILENAME);
                $path = "upload/slip/";
                $slip = $img_name.rand().'.'.$extension;
                $insert->slip = $slip;
            }
            $insert->save();

            if(@$file) $file->move($path, $slip);

            DB::commit();

            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        // return view('analysis/analysis-elect');
    }
}
