<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaveController;
use App\Models\User;
use App\Models\Room;
use App\Models\Branch;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Leave;
use App\Models\Meter;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as WriterXlsx;
use Carbon\Carbon;

class MeterController extends Controller
{
    public function index(Request $request)
    {
        // $meter = Meter::where('month', date('m'))->where('year', date('Y'))->get();
        // foreach ($meter as $met) {
        //     $prev = $met->previousMonthMeter;

        //     if ($met->water_unit == 0 && $prev) {
        //         Meter::where('id', $met->id)
        //             ->update(['water_unit' => $prev->water_unit]);
        //     }
        // }
        // DB::table('rooms')
        //     ->where('name', 'like', '1%')
        //     ->whereIn('ref_floor_id', [95,96,97,98,99,100,101,102,103])
        //     ->update([
        //         'name' => DB::raw('CONCAT("A", SUBSTRING(name, 2))')
        //     ]);
        // DB::table('rooms')
        //     ->where('name', 'like', '2%')
        //     ->whereIn('ref_floor_id', [95,96,97,98,99,100,101,102,103])
        //     ->update([
        //         'name' => DB::raw('CONCAT("B", SUBSTRING(name, 2))')
        //     ]);
        //     DB::commit();
            // return 1;
        // $response = Http::get('http://100.74.37.42:7953/getRealTimeData.aspx'); // ตำหรุ
        // $response = Http::get('http://100.111.169.37:7953/getRealTimeData.aspx'); // บางปลา
        // $response = Http::get('http://100.79.137.14:7953/getRealTimeData.aspx'); // แพรกษา

        // $response = Http::post('http://kittinakornplace.com/api/update_meter', [$electricity]);
        
        // // ตรวจสอบผลลัพธ์จาก API response
        // if ($response->successful()) {
        //     return $data = $response->json(); // ถ้าผลลัพธ์เป็น JSON
        //     // หรือ $response->body() ถ้าอยากได้เป็น text
        // } else {
        //     // ถ้าการส่ง request ล้มเหลว
        //     return $response->status(); // แสดง status code
        // }
        
        // // ตัดอันที่ซ้ำออก
        // Meter::selectRaw('MIN(id) as id, ref_room_id, month, year')
        //             ->groupBy('ref_room_id', 'month', 'year')
        //             ->get()
        //             ->each(function ($ro) {
        //                 Meter::where('ref_room_id', $ro->ref_room_id)
        //                     ->where('month', $ro->month)
        //                     ->where('year', $ro->year)
        //                     ->where('id', '!=', $ro->id)
        //             ->delete();
        // });
        // DB::commit();
        // return 123;
        // // ตัดอันที่ซ้ำออก

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // $check_this_month = Meter::where('year', date('Y'))->where('month', date('m'))->first();
        // if(!$check_this_month){
        //     $room = Room::whereHas('floor.building', function ($query) {
        //                                 $query->where('ref_branch_id', session("branch_id"));
        //                             })->get();
        //     foreach($room as $ro){
        //         $meter = $ro->last_meter;	
        //         if(!$meter){
        //             continue;
        //         }
        //         if($meter->year == date("Y") && $meter->month == date('m')){
        //             continue;
        //         }
        //             $insert_m = new Meter; 					
        //             $insert_m->water_unit  =  $meter->water_unit;
        //             $insert_m->ref_room_id  =  $meter->ref_room_id;
        //             $insert_m->month  =  date('m');
        //             $insert_m->year  =  date('Y');
        //             $insert_m->electricity_unit  =  $meter->electricity_unit;
        //             $insert_m->save();
        //     }
        // }
        //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        // return 123;
            // $ip_meter = "100.113.164.114";
            // $connection = @fsockopen($ip_meter, 7953, $errno, $errstr, 10); // 10 คือ timeout
            // if (!is_resource($connection)) {
            //     return "Error: $errstr ($errno)";
            //     // continue;
            // }
            // return $response = Http::get('http://'.$ip_meter.':7953/getRealTimeData.aspx'); // เจริญใจ

            // $xmlString = $response->body();
            
            // // แปลง XML เป็น SimpleXMLElement
            // $xmlObject = simplexml_load_string($xmlString);

            // // แปลง SimpleXMLElement เป็น array ถ้าต้องการ
            // $json = json_encode($xmlObject);
            // $array = json_decode($json, true);

            // return $electricity = $array['Meters']['Meter']; // ส่งกลับเป็น array
        //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // หมายเหตุ: การดึงเลขมิเตอร์ไฟฟ้า real-time ย้ายไปเป็น scheduled command แล้ว
        // รันด้วย: php artisan meters:sync-electricity (ทำงานอัตโนมัติทุก 3 นาทีผ่าน scheduler)
        //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // // 100.74.37.42
        
        // $meter = [
        //     ["A101",	"1232"],["A102",	"539"],["A103",	"1005"],["ห้องแม่บ้าน/รปภ",	"1233"],["ห้องแม่บ้าน/รปภ",	"2076"],
        //     ["A106",	"0"],["A107",	"0"],["A108",	"0"],["ORANGE ทดสอบเท่านั้น",	"0"],["A201",	"560"],["A202",	"695"],
        //     ["A203",	"849"],["A204",	"786"],["A205",	"351"],["A206",	"795"],["A207",	"418"],["A208",	"1175"],["A209",	"1305"],
        //     ["A210",	"2772"],["A211",	"578"],["A212",	"1283"],["A213",	"917"],["A214",	"769"],["A215",	"622"],["A301",	"623"],
        //     ["A302",	"740"],["A303",	"684"],["A304",	"577"],["A305",	"543"],["A306",	"369"],["A307",	"716"],["A308",	"1067"],
        //     ["A309",	"509"],["A310",	"659"],["A311",	"664"],["A312",	"815"],["A313",	"877"],["A314",	"563"],["A315",	"509"],
        //     ["A401",	"478"],["A402",	"748"],["A403",	"347"],["A404",	"656"],["A405",	"1037"],["A406",	"615"],["A407",	"821"],
        //     ["A408",	"0"],["A409",	"745"],["A410",	"662"],["A411",	"1273"],["A412",	"764"],["A413",	"1214"],["A414",	"796"],
        //     ["A415",	"507"],["A501",	"631"],["A502",	"467"],["A503",	"929"],["A504",	"282"],["A505",	"379"],["A506",	"657"],["A507",	"259"],
        //     ["A508",	"739"],["A509",	"624"],["A510",	"753"],["A511",	"646"],["A512",	"687"],["A513",	"525"],["A514",	"875"],["A515",	"468"],
        //     ["A601",	"193"],["A602",	"617"],["A603",	"438"],["A604",	"400"],["A605",	"391"],["A606",	"380"],["A607",	"508"],["A608",	"533"],
        //     ["A609",	"548"],["A610",	"1343"],["A611",	"690"],["A612",	"791"],["A613",	"545"],["A614",	"484"],["A615",	"830"],["A701",	"1004"],
        //     ["A702",	"0"],["A703",	"0"],["A704",	"401"],["A705",	"0"],["A706",	"363"],["A707",	"0"],["A708",	"401"],["A709",	"391"],
        //     ["A710",	"620"],["A711",	"565"],["A712",	"631"],["A713",	"623"],["A714",	"449"],["A715",	"780"],["A801",	"265"],["A802",	"675"],
        //     ["A803",	"0"],["A804",	"121"],["A805",	"0"],["A806",	"0"],["A807",	"92"],["A808",	"293"],["A809",	"1283"],["A810",	"306"],
        //     ["A811",	"135"],["A812",	"598"],["A813",	"564"],["A814",	"427"],["A815",	"477"],["B101",	"3488"],["B102",	"193"],["B103",	"117"],
        //     ["ฟิตเนส",	"0"],["B105",	"0"],["ออฟฟิศ",	"0"],["B107",	"0"],["B108",	"860"],["B201",	"1524"],["B202",	"376"],["B203",	"631"],
        //     ["B204",	"368"],["B205",	"856"],["B206",	"899"],["B207",	"875"],["B208",	"431"],["B209",	"508"],["B210",	"776"],["B211",	"557"],
        //     ["B212",	"451"],["B213",	"742"],["B214",	"704"],["B215",	"662"],["B301",	"994"],["B302",	"464"],["B303",	"846"],["B304",	"521"],
        //     ["B305",	"451"],["B306",	"452"],["B307",	"836"],["B308",	"0"],["B309",	"545"],["B310",	"593"],["B311",	"0"],["B312",	"1052"],
        //     ["B313",	"691"],["B314",	"788"],["B315",	"0"],["B401",	"572"],["B402",	"539"],["B403",	"444"],["B404",	"389"],["B405",	"529"],
        //     ["B406",	"582"],["B407",	"527"],["B408",	"501"],["B409",	"524"],["B410",	"505"],["B411",	"625"],["B412",	"538"],["B413",	"451"],
        //     ["B414",	"589"],["B415",	"620"],["B501",	"453"],["B502",	"645"],["B503",	"320"],["B504",	"569"],["B505",	"7"],["B506",	"699"],
        //     ["B507",	"444"],["B508",	"442"],["B509",	"480"],["B510",	"772"],["B511",	"321"],["B512",	"434"],["B513",	"594"],["B514",	"290"],
        //     ["B515",	"27"],["B601",	"271"],["B602",	"731"],["B603",	"631"],["B604",	"729"],["B605",	"441"],["B606",	"309"],["B607",	"543"],
        //     ["B608",	"806"],["B609",	"288"],["B610",	"589"],["B611",	"491"],["B612",	"615"],["B613",	"386"],["B614",	"846"],["B615",	"613"],
        //     ["B701",	"530"],["B702",	"221"],["B703",	"0"],["B704",	"28"],["B705",	"0"],["B706",	"284"],["B707",	"0"],["B708",	"507"],
        //     ["B709",	"634"],["B710",	"477"],["B711",	"0"],["ห้องพี่หมิว",	"1064"],["B713",	"1047"],["B714",	"877"],["B715",	"438"],["B801",	"474"],
        //     ["B802",	"124"],["B803",	"0"],["B804",	"321"],["B805",	"0"],["B806",	"369"],["B807",	"301"],["B808",	"494"],["B809",	"0"],
        //     ["B810",	"466"],["B811",	"464"],["B812",	"314"],["B813",	"626"],["B814",	"354"],["B815",	"1428"]
        // ];
        
        // $meter_array = [];
        // foreach($meter as $me){
        //     $room = Room::whereHas('floor.building', function ($query) {
        //             $query->where('ref_branch_id', session("branch_id"));
        //         })
        //         ->leftJoin('meters', 'meters.ref_room_id', '=', 'rooms.id')
        //         ->where('rooms.name', $me[0])
        //         ->where('meters.month', "5")
        //         ->where('meters.year', "2025")
        //         ->select('meters.id as meter_id')
        //         ->first();
        //         if(!$room){
        //             continue;
        //         }
        //         $meter_array[] = [
        //                 "id" => $room->meter_id,
        //                 "value" => $me[1]
        //         ];
        // }
        // // return ;
        // $meter = new Request([
        //     "meter" => $meter_array
        // ]);
        // // return $meter;

        // $this->water_unit_update($meter);

        $data['page_url'] = 'meter';
        $data['buildings'] = Building::where('ref_branch_id', session("branch_id"))->get();
        $data['floors'] = Floor::whereHas('building', function ($query) {
                                        $query->where('ref_branch_id', session("branch_id"));
                                    })->get();

        return view('meter/index', $data);
    }
    
    // สร้างแถวมิเตอร์เดือนปัจจุบันให้ห้องในสาขาที่ยังไม่มี (ใช้กรณีต่อเครื่องมิเตอร์ไม่ได้ ทำให้ sync ไม่สร้างให้)
    // เลขน้ำ/ไฟตั้งต้น = มิเตอร์ล่าสุดของห้อง (หน่วยที่ใช้ = 0 จนกว่าจะแก้) ห้องที่มีแถวแล้วไม่แตะ
    public function create_current_month()
    {
        $month = date('m');
        $year  = date('Y');

        $rooms = Room::whereHas('floor.building', function ($query) {
                            $query->where('ref_branch_id', session("branch_id"));
                        })
                        ->whereNotIn('id', Meter::where('month', $month)->where('year', $year)->select('ref_room_id'))
                        ->get();

        DB::beginTransaction();
        try {
            foreach ($rooms as $ro) {
                $latestMeter = Meter::where('ref_room_id', $ro->id)
                                    ->orderBy('year', 'desc')
                                    ->orderBy('month', 'desc')
                                    ->first();

                $meter = new Meter;
                $meter->ref_room_id      = $ro->id;
                $meter->month            = $month;
                $meter->year             = $year;
                $meter->water_unit       = $latestMeter?->water_unit ?? 0;
                $meter->electricity_unit = $latestMeter?->electricity_unit ?? 0;
                $meter->save();
            }

            DB::commit();
            return response()->json(['status' => true, 'created' => $rooms->count()]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // สร้างแถวมิเตอร์ย้อนหลัง ตั้งแต่เดือน 7/2026 ถึงเดือนปัจจุบัน ให้ห้อง "ทุกสาขา" ที่ยังไม่มีแถวของเดือนนั้น
    // (ปุ่มอยู่ที่หน้า branch/add กดครั้งเดียวทำทุกสาขา ไม่ขึ้นกับสาขาที่เลือกอยู่)
    // (ห้องที่นำเข้า/สร้างทีหลัง จะไม่มีแถวของเดือนก่อนหน้า) ห้อง+เดือนที่มีแถวแล้วไม่แตะ
    // เลขน้ำ/ไฟตั้งต้น = มิเตอร์เดือนก่อนหน้าที่ใกล้ที่สุดของห้อง ; ถ้าไม่มีเดือนก่อนหน้าเลย ใช้ของเดือนถัดไปที่ใกล้ที่สุด
    // เพื่อให้หน่วยที่ใช้ของเดือนที่สร้างย้อนหลังเป็น 0 ไม่กระโดด ; ห้องที่ไม่เคยมีมิเตอร์เลย → 0
    public function create_missing()
    {
        $months = [];   // [ปี*100+เดือน => [เดือน, ปี]] เรียงจากเก่าไปใหม่
        for ($t = mktime(0, 0, 0, 7, 1, 2026); $t <= time(); $t = strtotime('+1 month', $t)) {
            $months[(int) date('Ym', $t)] = [(int) date('n', $t), (int) date('Y', $t)];
        }

        // เฉพาะห้องของสาขาที่ยังมีอยู่ (ห้องค้างของสาขาที่ถูกลบไปแล้วไม่ต้องสร้าง)
        $rooms = Room::join('floors', 'floors.id', '=', 'rooms.ref_floor_id')
                        ->join('buildings', 'buildings.id', '=', 'floors.ref_building_id')
                        ->join('branchs', 'branchs.id', '=', 'buildings.ref_branch_id')
                        ->select('rooms.id', 'branchs.id as branch_id', 'branchs.name as branch_name')
                        ->get();

        $meters = Meter::whereIn('ref_room_id', $rooms->pluck('id'))->get()->groupBy('ref_room_id');

        $created   = array_fill_keys(array_keys($months), 0);
        $by_branch = [];

        DB::beginTransaction();
        try {
            foreach ($rooms as $ro) {
                // มิเตอร์ทั้งหมดของห้อง key ด้วย ปี*100+เดือน เรียงจากเก่าไปใหม่
                $by_period = [];
                foreach ($meters[$ro->id] ?? [] as $m) {
                    $by_period[$m->year * 100 + $m->month] = $m;
                }
                ksort($by_period);

                foreach ($months as $period => [$month, $year]) {
                    if (isset($by_period[$period])) {
                        continue; // มีแถวเดือนนี้แล้ว ไม่แตะ
                    }

                    $source = null;
                    foreach ($by_period as $p => $m) {
                        if ($p < $period) {
                            $source = $m;        // เดือนก่อนหน้าที่ใกล้ที่สุด (วนจนตัวสุดท้ายที่ยังน้อยกว่า)
                        } elseif (!$source) {
                            $source = $m;        // ไม่มีเดือนก่อนหน้า → เดือนถัดไปที่ใกล้ที่สุด
                            break;
                        } else {
                            break;
                        }
                    }

                    // Meter model มี $fillable แค่ ref_reason_id → ต้อง set property ตรงเพื่อ bypass fillable
                    $meter = new Meter;
                    $meter->ref_room_id      = $ro->id;
                    $meter->month            = $month;
                    $meter->year             = $year;
                    $meter->water_unit       = $source?->water_unit ?? 0;
                    $meter->electricity_unit = $source?->electricity_unit ?? 0;
                    $meter->save();

                    $by_period[$period] = $meter;
                    ksort($by_period);
                    $created[$period]++;
                    $by_branch[$ro->branch_id] = ['branch' => $ro->branch_name, 'created' => ($by_branch[$ro->branch_id]['created'] ?? 0) + 1];
                }
            }

            DB::commit();

            $detail = [];
            foreach ($months as $period => [$month, $year]) {
                $detail[] = ['month' => str_pad($month, 2, '0', STR_PAD_LEFT).'/'.$year, 'created' => $created[$period]];
            }

            return response()->json(['status' => true, 'created' => array_sum($created), 'detail' => $detail, 'branches' => array_values($by_branch)]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ลบแถวมิเตอร์ซ้ำ (ห้อง+เดือนเดียวกันมีหลายแถว) ทุกสาขา — ปุ่มอยู่ที่หน้า branch/add
    // logic อยู่ที่ App\Services\MeterDuplicateCleaner (ใช้ร่วมกับ meters:ensure-current-month)
    // preview=1 → แค่นับ ไม่ลบ
    public function delete_duplicates(Request $request)
    {
        try {
            $result = \App\Services\MeterDuplicateCleaner::run((bool) $request->preview);
            return response()->json(['status' => true] + $result);
        } catch (\Throwable $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function unit_rate($room_id)
    {
        $room = Room::select('water_baht_per_unit', 'ele_baht_per_unit')->find($room_id);
        
        return response()->json([
            'status'  => true,
            'water_baht_per_unit' => $room->water_baht_per_unit,
            'ele_baht_per_unit' => $room->ele_baht_per_unit
        ]);
    }
    public function get_moving_meter_room_count()
    {
        $latestMeter = Meter::select('year', 'month')
                                ->orderByDesc('year')
                                ->orderByDesc('month')
                                ->first();

        $data['water'] = $results = Room::whereHas('floor.building', function ($query) {
                                            $query->where('ref_branch_id', session("branch_id"));
                                        })
                                        ->leftJoin('meters', 'meters.ref_room_id', '=', 'rooms.id')
                                        ->where('rooms.status', 0)
                                        ->where('meters.year', $latestMeter->year)
                                        ->where('meters.month', $latestMeter->month)
                                        ->whereColumn('rooms.move_out_water_meter', '!=', 'meters.water_unit')
                                        ->orderBy('rooms.name')
                                        ->pluck('rooms.name')
                                        ->toArray();

        $data['electricity'] = $results = Room::whereHas('floor.building', function ($query) {
                                            $query->where('ref_branch_id', session("branch_id"));
                                        })
                                        ->leftJoin('meters', 'meters.ref_room_id', '=', 'rooms.id')
                                        ->where('rooms.status', 0)
                                        ->where('meters.year', $latestMeter->year)
                                        ->where('meters.month', $latestMeter->month)
                                        ->whereColumn('rooms.move_out_electricity_meter', '!=', 'meters.electricity_unit')
                                        ->orderBy('rooms.name')
                                        ->pluck('rooms.name')
                                        ->toArray();

        return $data;
    }
    public function change_meter(Request $request, $id)
    {
        DB::beginTransaction();
        // return $request->meter_before_change[$request->ref_reason_id];
        $meter = Meter::find($id);
        $meter->meter_before_change  =  $request->meter_before_change[$request->ref_reason_id];
        $meter->start_value_of_new_meter  =  $request->start_value_of_new_meter[$request->ref_reason_id];
        $meter->water_unit  =  $request->start_value_of_new_meter[$request->ref_reason_id];
        $meter->ref_reason_id  =  $request->ref_reason_id;
        $meter->save();

        DB::commit();
        return true;
    }
    public function change_electricity_meter(Request $request, $id)
    {
        DB::beginTransaction();
        // return $request->meter_before_change[$request->ref_reason_ele_id];
        $meter = Meter::find($id);
        $meter->meter_before_change  =  $request->meter_before_change[$request->ref_reason_ele_id];
        $meter->start_value_of_new_meter  =  $request->start_value_of_new_meter[$request->ref_reason_ele_id];
        $meter->electricity_unit  =  $request->start_value_of_new_meter[$request->ref_reason_ele_id];
        $meter->ref_reason_id  =  $request->ref_reason_ele_id;
        $meter->save();

        DB::commit();
        return true;
    }
    
    public function get_water_meter_unit($id)
    {
        $meter = Meter::find($id);
        return (int) $meter->water_unit;
    }
    public function get_electricity_meter_unit($id)
    {
        $meter = Meter::find($id);
        return (int) $meter->electricity_unit;
    }
    
    /**
     * รับเลขมิเตอร์ไฟที่ยิงมาจากเครื่อง collector (local) แล้วอัปเดตลง DB
     * - ยืนยันตัวตนด้วย shared secret (header X-Api-Key)
     * - เทียบสาขาด้วย IP (รองรับหลายสาขาที่ใช้ ip_meter เดียวกัน)
     * payload: { "readings": [ { "ip": "100.x.x.x", "meters": [ {"@attributes":{"GroupName":"424"},"Value":[1234]}, ... ] }, ... ] }
     */
    public function update_meter(Request $request)
    {
        // --- auth ---
        $expectedKey = config('services.meter_push.key');
        if (empty($expectedKey) || !hash_equals((string) $expectedKey, (string) $request->header('X-Api-Key'))) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        $readings = $request->input('readings', []);
        if (!is_array($readings) || empty($readings)) {
            return response()->json(['status' => false, 'message' => 'no readings'], 422);
        }

        $updated = 0;
        $periods = []; // เดือนมิเตอร์ที่อัปเดต (แต่ละสาขาอาจต่างกันตามวันทำบิล)
        $unmatchedIps = [];

        DB::beginTransaction();
        try {
            foreach ($readings as $reading) {
                $ip     = $reading['ip'] ?? null;
                $meters = $reading['meters'] ?? [];
                if (!$ip || !is_array($meters) || empty($meters)) {
                    continue;
                }

                // เทียบสาขาด้วย IP — รองรับหลายสาขาที่ใช้ IP เดียวกัน
                $branches = Branch::where('ip_meter', $ip)->get();
                if ($branches->isEmpty()) {
                    $unmatchedIps[] = $ip;
                    continue;
                }

                foreach ($branches as $bra) {
                    // ถึงวันทำบิลของสาขาแล้ว → เลขไฟเข้าแถวเดือนถัดไป (App\Services\MeterPeriod)
                    [$month, $year] = \App\Services\MeterPeriod::forBillingDate($bra->billing_date);
                    $periods[] = "{$month}/{$year}";

                    $rooms = Room::whereHas('floor.building', function ($q) use ($bra) {
                        $q->where('ref_branch_id', $bra->id);
                    })->get();

                    foreach ($rooms as $ro) {
                        $filtered = array_filter($meters, function ($item) use ($ro) {
                            return ($item['@attributes']['GroupName'] ?? null) == $ro->name;
                        });
                        if (empty($filtered)) {
                            // ห้องนี้ไม่มีเลขจากเครื่อง → ไม่แตะ (กันทับเลขเดิมเป็น 0)
                            continue;
                        }
                        $electricity_unit = reset($filtered)['Value'][0] ?? 0;

                        $meter = Meter::firstOrNew([
                            'ref_room_id' => $ro->id,
                            'month'       => $month,
                            'year'        => $year,
                        ]);
                        if (!$meter->exists) {
                            // เดือนใหม่ → ยก water_unit จากมิเตอร์ล่าสุด (ค่าน้ำไม่มี realtime)
                            $latestMeter = Meter::where('ref_room_id', $ro->id)
                                                ->orderBy('year', 'desc')
                                                ->orderBy('month', 'desc')
                                                ->first();
                            $meter->water_unit = $latestMeter?->water_unit ?? 0;
                        }
                        // Meter $fillable มีแค่ ref_reason_id → set property ตรงเพื่อ bypass
                        $meter->ref_room_id      = $ro->id;
                        $meter->month            = $month;
                        $meter->year             = $year;
                        $meter->electricity_unit = $electricity_unit;
                        $meter->save();

                        \App\Services\IncompleteBillSync::sync($ro->id, $month, $year);
                        $updated++;
                    }
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('[api update_meter] ' . $e->getMessage());
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }

        return response()->json([
            'status'        => true,
            'updated'       => $updated,
            'month'         => implode(', ', array_unique($periods)),
            'unmatched_ips' => array_values(array_unique($unmatchedIps)),
        ]);
    }
    public function datatable($request)
    {
        $month = date('m');
        $year = date('Y');

        if($request->month){
            $month = explode('-', $request->month)[1];
            $year = explode('-', $request->month)[0];
        }

        //////// หา เดือนก่อนหน้า
        $year_month_previous = date('Y-m', strtotime($year.'-'.$month . ' -1 month'));
        // dd($year_month_previous);
        $month_previous = explode('-', $year_month_previous)[1];
        $year_previous = explode('-', $year_month_previous)[0];
        //////// หา เดือนก่อนหน้า จบ

        $results = Room::orderBy('rooms.name')
                        ->leftJoin('meters', 'meters.ref_room_id', '=', 'rooms.id')
                        ->leftJoin('floors', 'floors.id', '=', 'rooms.ref_floor_id')
                        ->leftJoin('buildings', 'buildings.id', '=', 'floors.ref_building_id')
                        ->Where('meters.month', $month)->Where('meters.year', $year)
                        ->where('ref_branch_id',session("branch_id"))
                        ->with([
                            'meterPrevious' => fn($q) => $q->where('month', $month_previous)->where('year', $year_previous),
                        ])
                        ->select('rooms.*',
                                'meters.water_unit',
                                'meters.meter_before_change',
                                'meters.meter_electricity_before_change',
                                'meters.start_value_of_new_meter',
                                'meters.start_value_of_new_meter_electricity',
                                'meters.electricity_unit',
                                DB::raw("
                                    CASE meters.ref_reason_id
                                        WHEN 1 THEN 'มิเตอร์เต็ม'
                                        WHEN 2 THEN 'เปลี่ยนมิเตอร์'
                                        ELSE ''
                                    END as reason_name
                                "),
                                'meters.id as meters_id');

        
        if ($request->building != "all") {
            // return 456;
            $results->whereHas('floor', function ($query) use ($request) {
                $query->where('ref_building_id', $request->building);
            });
        }
        if ($request->floor != "all") {
            // return 123;
            $results->where('rooms.ref_floor_id', $request->floor);
        }

        $limit = 15;
        if(@$request['limit']){
        $limit = $request['limit'];
        }
        $results = $results->paginate($limit);
        // return 123;

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;
        $data['search_month'] = $month;
        $data['search_year'] = $year;
        $data['month_previous'] = $month_previous;
        $data['year_previous'] = $year_previous;

        return $data;

    }
    public function electricity_datatable(Request $request)
    {
        $data = $this->datatable($request);

        if ($data['list_data']->total() == 0) {
            return view('meter/empty-state', $data + ['type' => 'electricity']);
        }

        return view('meter/electricity-table', $data);
    }
    public function water_datatable(Request $request)
    {
        $data = $this->datatable($request);

        if ($data['list_data']->total() == 0) {
            return view('meter/empty-state', $data + ['type' => 'water']);
        }

        return view('meter/water-table', $data);
    }
    public function water_unit_update(Request $request)
    {
        DB::beginTransaction();
        try{
            foreach($request->meter as $meter){
                $update = Meter::find($meter['id']);
                $update->water_unit  =  $meter['value'];
                $update->save();

                // อัปเดตบิลไม่สมบูรณ์ของห้อง/เดือนนั้นให้ตรงกับเลขมิเตอร์น้ำที่กรอกใหม่
                \App\Services\IncompleteBillSync::sync($update->ref_room_id, $update->month, $update->year);
            }

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
        }
    }

    public function electricityExportExcel(Request $request)
    {
        $month = date('m');
        $year = date('Y');

        if($request->month){
            $month = explode('-', $request->month)[1];
            $year = explode('-', $request->month)[0];
        }

        //////// หา เดือนก่อนหน้า
        $year_month_previous = date('Y-m', strtotime($year.'-'.$month . ' -1 month'));
        // dd($year_month_previous);
        $month_previous = explode('-', $year_month_previous)[1];
        $year_previous = explode('-', $year_month_previous)[0];
        //////// หา เดือนก่อนหน้า จบ
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // ตัวอย่างข้อมูล
        
        $results = Room::orderBy('rooms.name')
                        ->leftJoin('meters', 'meters.ref_room_id', '=', 'rooms.id')
                        ->leftJoin('floors', 'floors.id', '=', 'rooms.ref_floor_id')
                        ->leftJoin('buildings', 'buildings.id', '=', 'floors.ref_building_id')
                        ->Where('meters.month', $month)->Where('meters.year', $year)
                        ->where('ref_branch_id',session("branch_id"))
                        ->with([
                            'meterPrevious' => fn($q) => $q->where('month', $month_previous)->where('year', $year_previous),
                        ])
                        ->select('rooms.*',
                                'rooms.name as room_name',
                                'floors.name as floor_name',
                                'meters.water_unit',
                                'meters.meter_before_change',
                                'meters.meter_electricity_before_change',
                                'meters.start_value_of_new_meter',
                                'meters.start_value_of_new_meter_electricity',
                                'meters.electricity_unit',
                                DB::raw("
                                    CASE meters.ref_reason_id
                                        WHEN 1 THEN 'มิเตอร์เต็ม'
                                        WHEN 2 THEN 'เปลี่ยนมิเตอร์'
                                        ELSE ''
                                    END as reason_name
                                "),
                                'meters.id as meters_id');
                        
                        
        if ($request->building != "all") {
            // return 456;
            $results->whereHas('floor', function ($query) use ($request) {
                $query->where('ref_building_id', $request->building);
            });
        }
        if ($request->floor != "all") {
            // return 123;
            $results->where('rooms.ref_floor_id', $request->floor);
        }

        $results = $results->get();
        $data = 
        [
            ['ข้อมูล มิเตอร์ไฟ'],
            [
                'เดือน '.date('m/Y', strtotime($year.'-'.$month))
            ],
            [
                "ชั้น",
                "ห้อง",
                "เลขมิเตอร์ไฟฟ้าก่อนหน้า",
                "เลขมิเตอร์ไฟฟ้าล่าสุด",
                "หน่วยที่ใช้"
            ]
        ];
        // return $data;
        foreach($results as $key => $row){
            
                $ele_unit_used = intval($row->electricity_unit+$row->meter_before_change-$row->start_value_of_new_meter_electricity) - intval(@$row->meterPrevious->electricity_unit);
                
            $data[] = [
                        $row->floor_name,
                        $row->room_name,
                        (string) intval(optional($row->meterPrevious)->electricity_unit),
                        (string) intval($row->electricity_unit),
                        (string) (intval($ele_unit_used)),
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
        $writer->save("upload/export_excel/ข้อมูลมิเตอร์ไฟ".date('m-Y', strtotime($year.'-'.$month)).".xlsx");
        return redirect("upload/export_excel/ข้อมูลมิเตอร์ไฟ".date('m-Y', strtotime($year.'-'.$month)).".xlsx");
    }
    public function waterExportExcel(Request $request)
    {
        $month = date('m');
        $year = date('Y');

        if($request->month){
            $month = explode('-', $request->month)[1];
            $year = explode('-', $request->month)[0];
        }

        //////// หา เดือนก่อนหน้า
        $year_month_previous = date('Y-m', strtotime($year.'-'.$month . ' -1 month'));
        // dd($year_month_previous);
        $month_previous = explode('-', $year_month_previous)[1];
        $year_previous = explode('-', $year_month_previous)[0];
        //////// หา เดือนก่อนหน้า จบ
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // ตัวอย่างข้อมูล
        $results = Room::orderBy('rooms.name')
                        ->leftJoin('meters', 'meters.ref_room_id', '=', 'rooms.id')
                        ->leftJoin('floors', 'floors.id', '=', 'rooms.ref_floor_id')
                        ->leftJoin('buildings', 'buildings.id', '=', 'floors.ref_building_id')
                        ->Where('meters.month', $month)->Where('meters.year', $year)
                        ->where('ref_branch_id',session("branch_id"))
                        ->with([
                            'meterPrevious' => fn($q) => $q->where('month', $month_previous)->where('year', $year_previous),
                        ])
                        ->select('rooms.*',
                                'rooms.name as room_name',
                                'floors.name as floor_name',
                                'meters.water_unit',
                                'meters.meter_before_change',
                                'meters.meter_electricity_before_change',
                                'meters.start_value_of_new_meter',
                                'meters.start_value_of_new_meter_electricity',
                                'meters.electricity_unit',
                                DB::raw("
                                    CASE meters.ref_reason_id
                                        WHEN 1 THEN 'มิเตอร์เต็ม'
                                        WHEN 2 THEN 'เปลี่ยนมิเตอร์'
                                        ELSE ''
                                    END as reason_name
                                "),
                                'meters.id as meters_id');
                        
                        
        if ($request->building != "all") {
            // return 456;
            $results->whereHas('floor', function ($query) use ($request) {
                $query->where('ref_building_id', $request->building);
            });
        }
        if ($request->floor != "all") {
            // return 123;
            $results->where('rooms.ref_floor_id', $request->floor);
        }

        $results = $results->get();
        $data = 
        [
            ['ข้อมูล มิเตอร์น้ำ'],
            [
                'เดือน '.date('m/Y', strtotime($year.'-'.$month))
            ],
            [
                "ชั้น",
                "ห้อง",
                "เลขมิเตอร์น้ำก่อนหน้า",
                "เลขมิเตอร์น้ำล่าสุด",
                "หน่วยที่ใช้",
            ]
        ];
        // return $data;
        foreach($results as $key=>$row){
            
                $water_unit_used = intval($row->water_unit+$row->meter_before_change-$row->start_value_of_new_meter) - intval(@$row->meterPrevious->water_unit);
            $data[] = [
                        $row->floor_name,
                        $row->room_name,
                        (string) intval(optional($row->meterPrevious)->water_unit),
                        (string) intval($row->water_unit),
                        (string) (intval($water_unit_used ?? 0)),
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
        $writer->save("upload/export_excel/ข้อมูลมิเตอร์น้ำ".date('m-Y', strtotime($year.'-'.$month)).".xlsx");
        return redirect("upload/export_excel/ข้อมูลมิเตอร์น้ำ".date('m-Y', strtotime($year.'-'.$month)).".xlsx");
    }
    public function allExportExcel(Request $request)
    {
        $month = date('m');
        $year = date('Y');

        if($request->month){
            $month = explode('-', $request->month)[1];
            $year = explode('-', $request->month)[0];
        }

        //////// หา เดือนก่อนหน้า
        $year_month_previous = date('Y-m', strtotime($year.'-'.$month . ' -1 month'));
        // dd($year_month_previous);
        $month_previous = explode('-', $year_month_previous)[1];
        $year_previous = explode('-', $year_month_previous)[0];
        //////// หา เดือนก่อนหน้า จบ
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // ตัวอย่างข้อมูล
        $results = Room::orderBy('rooms.name')
                        ->leftJoin('meters', 'meters.ref_room_id', '=', 'rooms.id')
                        ->leftJoin('floors', 'floors.id', '=', 'rooms.ref_floor_id')
                        ->leftJoin('buildings', 'buildings.id', '=', 'floors.ref_building_id')
                        ->Where('meters.month', $month)->Where('meters.year', $year)
                        ->where('ref_branch_id',session("branch_id"))
                        ->with([
                            'meterPrevious' => fn($q) => $q->where('month', $month_previous)->where('year', $year_previous),
                        ])
                        ->select('rooms.*',
                                'rooms.name as room_name',
                                'floors.name as floor_name',
                                'meters.water_unit',
                                'meters.meter_before_change',
                                'meters.meter_electricity_before_change',
                                'meters.start_value_of_new_meter',
                                'meters.start_value_of_new_meter_electricity',
                                'meters.electricity_unit',
                                DB::raw("
                                    CASE meters.ref_reason_id
                                        WHEN 1 THEN 'มิเตอร์เต็ม'
                                        WHEN 2 THEN 'เปลี่ยนมิเตอร์'
                                        ELSE ''
                                    END as reason_name
                                "),
                                'meters.id as meters_id')
                        ->get();
        $data = 
        [
            ['ข้อมูล มิเตอร์น้ำ'],
            [
                'เดือน '.date('m/Y', strtotime($year.'-'.$month))
            ],
            [
                "ชั้น",
                "ห้อง",
                "เลขมิเตอร์น้ำก่อนหน้า",
                "เลขมิเตอร์น้ำล่าสุด",
                "หน่วยที่ใช้",
                "เลขมิเตอร์ไฟฟ้าก่อนหน้า",
                "เลขมิเตอร์ไฟฟ้าล่าสุด",
                "หน่วยที่ใช้"
            ]
        ];
        // return $data;
        foreach($results as $key=>$row){

            $water_unit_used = "0";
            $ele_unit_used = "0";
            // if(intval($row->water_unit) - intval(@$row->meterPrevious->water_unit) != 0){
                $water_unit_used = intval($row->water_unit+$row->meter_before_change-$row->start_value_of_new_meter) - intval(@$row->meterPrevious->water_unit);
            // }
            // $current_month_usage = intval($row->water_unit+$row->meter_before_change-$row->start_value_of_new_meter) - intval($row->meterPrevious->water_unit);

            // if(intval($row->electricity_unit) - intval(@$row->meterPrevious->electricity_unit) != 0){
                $ele_unit_used = intval($row->electricity_unit+$row->meter_before_change-$row->start_value_of_new_meter_electricity) - intval(@$row->meterPrevious->electricity_unit);
            // }

            $data[] = [
                        $row->floor_name,
                        $row->room_name,
                        (string) (@$row->meterPrevious->water_unit),
                        (string) ($row->water_unit),
                        (string) $water_unit_used,
                        (string) (@$row->meterPrevious->electricity_unit),
                        (string) ($row->electricity_unit),
                        (string) $ele_unit_used,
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
        $writer->save("upload/export_excel/ข้อมูลมิเตอร์น้ำ-ไฟฟ้า".date('m-Y', strtotime($year.'-'.$month)).".xlsx");
        return redirect("upload/export_excel/ข้อมูลมิเตอร์น้ำ-ไฟฟ้า".date('m-Y', strtotime($year.'-'.$month)).".xlsx");
    }
}
