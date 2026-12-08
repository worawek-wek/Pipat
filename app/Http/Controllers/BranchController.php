<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaveController;
use App\Models\User;
use App\Models\Province;
use App\Models\District;
use App\Models\Subdistrict;
use App\Models\Apartment;
use App\Models\Branch;
use App\Models\Leave;
use App\Models\UserHasBranch;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        return view('branch/index');
    }
    public function add(Request $request)
    {
        $data['province'] = Province::get();
        $data['district'] = District::get();
        $data['subdistrict'] = Subdistrict::get();
        return view('branch/add',$data);
    }
///////////
    public function store(Request $request)
    {
        DB::beginTransaction();
        try{
            $insert = new Branch;
            $insert->name  =  $request->name;
            $insert->address  =  $request->address;
            $insert->ref_province_id  =  $request->ref_province_id;
            $insert->ref_district_id  =  $request->ref_district_id;
            $insert->ref_subdistrict_id  =  $request->ref_subdistrict_id;
            $insert->zipcode  =  $request->zipcode;
            $insert->phone  =  $request->phone;
            $insert->email  =  $request->email;
            $insert->billing_date  =  $request->billing_date;
            $insert->payment_end_date  =  $request->payment_end_date;
            $insert->ref_apartment_id  =  1;
            $insert->ref_user_id  =  Auth::id();
            $insert->save();
            
            // $user_has_branch = UserHasBranch::where('ref_user_id', Auth::id())->oldest()->first();

            // $user = User::whereHas('user_has_branch', function ($query) use ($user_has_branch) {
            //                 $query->where('ref_branch_id', $user_has_branch->ref_branch_id);
            //             })->get();

            // foreach($user as $user_v){
                $uhb = new UserHasBranch;
                $uhb->ref_user_id  =  Auth::id();
                $uhb->ref_branch_id  =  $insert->id;
                $uhb->ref_position_id  =  1;
                $uhb->save();
            // }

            DB::commit();
            return true;
        } catch (QueryException $err) {
            DB::rollBack();
            return false;
        }
        //
    }
    
///////////
    public function manage(Request $request)
    {
        $apartment = Apartment::first();
        
        $branch = Branch::whereHas('user_has_branch', function ($query) {
                            $query->where('ref_user_id', Auth::id());
                        })->get();

        foreach($branch as $branch_val){
            $branch_val->summary = $this->summary_room_status($branch_val->id);
        }
        $data['apartment'] = $apartment;
        $data['branch'] = $branch;
        // แยกกรณี "ระบบยังไม่มีสาขาเลย" ออกจาก "มีสาขาแต่ยังไม่ผูกกับ user นี้"
        $data['has_any_branch'] = Branch::exists();
        return view('branch/manage',$data);
    }

    /**
     * ปุ่ม "สร้าง Permission ที่เพิ่มใหม่" ในหน้า branch/add
     * ระบบนี้ไม่ได้ใช้ artisan migrate (ไม่มีตาราง migrations) จึงเรียก up() ของไฟล์ migration ตรง ๆ
     * ทุกไฟล์เช็คก่อนเพิ่ม กดซ้ำได้ ไม่สร้างซ้ำ และไม่แตะสถานะสิทธิ์ที่ตั้งไว้แล้ว
     */
    private const PERMISSION_MIGRATIONS = [
        '2026_10_12_000000_add_contract_create_permission.php',
        '2026_10_12_000001_add_deposit_payment_permission.php',
        '2026_11_11_000000_add_menu_user_permission.php',
    ];

    public function create_new_permissions()
    {
        $count = function () {
            return [DB::table('permissions')->count(), DB::table('permission_group_has_user_branchs')->count()];
        };

        [$permissions_before, $rows_before] = $count();

        DB::transaction(function () {
            foreach (self::PERMISSION_MIGRATIONS as $file) {
                (require database_path('migrations/'.$file))->up();
            }
        });

        [$permissions_after, $rows_after] = $count();

        return response()->json([
            'permissions' => $permissions_after - $permissions_before,
            'user_rows'   => $rows_after - $rows_before,
        ]);
    }

    // ลบบิลค่าเช่า "เดือนที่ทำสัญญา" ของผู้เช่าปัจจุบัน ตามชื่อห้องที่กรอก (เข้าพักหลังวันทำบิล บิลเดือนแรกต้องเป็นเดือนถัดไป)
    // กรองสาขาเสมอ เพราะชื่อห้องซ้ำข้ามสาขา ; สัญญาปัจจุบัน = สัญญาของห้องที่ occupancy_id ตรงกับห้อง
    // ลบพร้อมของที่ผูกกับบิล: รายการในบิล, additional_costs, ใบเสร็จ + รายการใบเสร็จ, รายรับรายจ่าย + income_lists
    // ไม่ลบบิลค่าประกัน/บิลเดือนอื่น และไม่ลบไฟล์สลิปที่อัปโหลด ; กดซ้ำได้ (ลบแล้วจะไม่เจออีก)
    private function first_month_bills_ids(Request $request)
    {
        $names = collect(preg_split('/[\s,]+/u', (string) $request->rooms))->filter()->unique()->values();

        $rooms = DB::table('rooms as r')
                    ->join('floors as f', 'f.id', '=', 'r.ref_floor_id')
                    ->join('buildings as b', 'b.id', '=', 'f.ref_building_id')
                    ->where('b.ref_branch_id', $request->branch_id)
                    ->whereNull('r.deleted_at')
                    ->whereIn('r.name', $names->all() ?: [''])
                    ->get(['r.id', 'r.name', 'r.occupancy_id']);

        $bills = [];
        $no_bill = [];
        foreach ($rooms as $room) {
            $contract = DB::table('contracts')->where('ref_room_id', $room->id)->where('occupancy_id', $room->occupancy_id)
                            ->orderByDesc('id')->first(['id', 'contract_date']);
            $billIds = $contract && $contract->contract_date
                ? DB::table('rent_bills')->where('ref_contract_id', $contract->id)->where('ref_type_id', 1)
                        ->where('year', (int) date('Y', strtotime($contract->contract_date)))
                        ->where('month', (int) date('m', strtotime($contract->contract_date)))
                        ->pluck('id')->all()
                : [];
            if ($billIds) {
                $bills = array_merge($bills, $billIds);
            } else {
                $no_bill[] = $room->name;
            }
        }
        $not_found = $names->diff($rooms->pluck('name'))->values()->all();

        $receipts = $bills ? DB::table('receipts')->whereIn('ref_rent_bill_id', $bills)->pluck('id')->all() : [];
        $incomes  = $receipts ? DB::table('income_expenses')->whereIn('ref_receipt_id', $receipts)->pluck('id')->all() : [];

        return [$bills, $receipts, $incomes, $not_found, $no_bill];
    }

    public function first_month_bills_preview(Request $request)
    {
        [$bills, $receipts, $incomes, $not_found, $no_bill] = $this->first_month_bills_ids($request);

        $rows = DB::table('rent_bills as rb')
                    ->join('contracts as c', 'c.id', '=', 'rb.ref_contract_id')
                    ->join('rooms as r', 'r.id', '=', 'rb.ref_room_id')
                    ->whereIn('rb.id', $bills ?: [0])
                    ->orderBy('r.name')
                    ->get(['rb.id', 'rb.invoice_number', 'rb.month', 'rb.year', 'rb.total', 'c.contract_date', 'r.name as room',
                           DB::raw('(SELECT COUNT(*) FROM receipts rc WHERE rc.ref_rent_bill_id = rb.id) as receipts')]);

        return response()->json([
            'rows'      => $rows,
            'bills'     => count($bills),
            'receipts'  => count($receipts),
            'incomes'   => count($incomes),
            'not_found' => $not_found,
            'no_bill'   => $no_bill,
        ]);
    }

    public function first_month_bills_delete(Request $request)
    {
        $deleted = DB::transaction(function () use ($request) {
            [$bills, $receipts, $incomes] = $this->first_month_bills_ids($request);
            if (!$bills) {
                return null;
            }

            return [
                'income_lists'     => $incomes ? DB::table('income_lists')->whereIn('ref_payment_id', $incomes)->delete() : 0,
                'incomes'          => $incomes ? DB::table('income_expenses')->whereIn('id', $incomes)->delete() : 0,
                'receipt_lines'    => $receipts ? DB::table('payment_lists')->where('document_type', 2)->whereIn('ref_payment_id', $receipts)->delete() : 0,
                'receipts'         => $receipts ? DB::table('receipts')->whereIn('id', $receipts)->delete() : 0,
                'additional_costs' => DB::table('additional_costs')->whereIn('ref_rent_bill_id', $bills)->delete(),
                'bill_lines'       => DB::table('payment_lists')->where('document_type', 1)->whereIn('ref_payment_id', $bills)->delete(),
                'bills'            => DB::table('rent_bills')->whereIn('id', $bills)->delete(),
            ];
        });

        return response()->json(['deleted' => $deleted]);
    }

    // ให้ "ค่าบริการ" และ "ส่วนลด" (ตั้งค่า > ค่าบริการ ส่วนลด) ของทุกสาขามีเหมือนสาขาเจริญใจ
    // จับคู่ตามชื่อในสาขาปลายทาง: ชื่อตรง → อัปเดตราคา, ไม่มี → เพิ่มใหม่, รายการที่เจริญใจไม่มี → ลบ
    // อัปเดตแก้แค่ราคาตั้งต้น ไม่แตะราคารายห้อง เหมือน service_update/discount_update
    // ลบทำแบบเดียวกับ service_delete/discount_delete: ลบการผูกกับห้อง (room_has_*) แล้ว sync บิลไม่สมบูรณ์ของห้องนั้น
    // สำรองแถวที่ลบไว้ที่ storage/app/service-discount-backup ก่อน ; กดซ้ำได้
    private const COPY_SOURCE_BRANCH_ID = 1;
    private const COPY_TABLES = [
        'services'  => ['label' => 'ค่าบริการ', 'link' => 'room_has_services',  'fk' => 'ref_service_id'],
        'discounts' => ['label' => 'ส่วนลด',   'link' => 'room_has_discounts', 'fk' => 'ref_discount_id'],
    ];

    private function service_discount_plan()
    {
        $branches = Branch::where('id', '!=', self::COPY_SOURCE_BRANCH_ID)->orderBy('id')->get(['id', 'name']);
        $plan = [];

        foreach (self::COPY_TABLES as $table => $cfg) {
            $label = $cfg['label'];
            $source = DB::table($table)->where('ref_branch_id', self::COPY_SOURCE_BRANCH_ID)->orderBy('id')->get(['name', 'price']);
            $sourceNames = $source->map(fn ($s) => trim($s->name))->all();

            foreach ($branches as $branch) {
                $existing = DB::table($table)->where('ref_branch_id', $branch->id)->get(['id', 'name', 'price'])
                                ->groupBy(fn ($r) => trim($r->name));

                foreach ($source as $src) {
                    $matches = $existing->get(trim($src->name));
                    if (!$matches) {
                        $action = 'insert';
                    } elseif ($matches->contains(fn ($r) => (float) $r->price != (float) $src->price)) {
                        $action = 'update';
                    } else {
                        $action = 'same';
                    }
                    $plan[] = [
                        'table'     => $table,
                        'type'      => $label,
                        'branch_id' => $branch->id,
                        'branch'    => $branch->name,
                        'name'      => trim($src->name),
                        'price'     => $src->price,
                        'old_price' => $matches ? $matches->pluck('price')->unique()->implode(', ') : null,
                        'ids'       => $matches ? $matches->pluck('id')->all() : [],
                        'action'    => $action,
                        'rooms'     => 0,
                    ];
                }

                foreach ($existing as $name => $rows) {
                    if (in_array($name, $sourceNames, true)) {
                        continue;
                    }
                    foreach ($rows as $row) {
                        $plan[] = [
                            'table'     => $table,
                            'type'      => $label,
                            'branch_id' => $branch->id,
                            'branch'    => $branch->name,
                            'name'      => $name,
                            'price'     => null,
                            'old_price' => $row->price,
                            'ids'       => [$row->id],
                            'action'    => 'delete',
                            'rooms'     => DB::table($cfg['link'])->where($cfg['fk'], $row->id)->count(),
                        ];
                    }
                }
            }
        }

        return $plan;
    }

    public function copy_service_discount_preview()
    {
        $plan = collect($this->service_discount_plan());

        return response()->json([
            'insert' => $plan->where('action', 'insert')->count(),
            'update' => $plan->where('action', 'update')->count(),
            'delete' => $plan->where('action', 'delete')->count(),
            'rooms'  => $plan->where('action', 'delete')->sum('rooms'),
            'same'   => $plan->where('action', 'same')->count(),
            'rows'   => $plan->where('action', '!=', 'same')->map(fn ($p) => collect($p)->except('ids'))->values(),
        ]);
    }

    public function copy_service_discount_store()
    {
        $backup = 'service-discount-backup/'.date('Ymd-His').'.json';

        $counter = DB::transaction(function () use ($backup) {
            $counter = ['insert' => 0, 'update' => 0, 'delete' => 0, 'room_links' => 0, 'bills' => 0];
            $now = now();
            $plan = $this->service_discount_plan();

            // สำรองแถวที่จะลบ + การผูกกับห้อง ก่อนลบ
            $deleted = [];
            foreach ($plan as $p) {
                if ($p['action'] !== 'delete') {
                    continue;
                }
                $cfg = self::COPY_TABLES[$p['table']];
                $deleted[] = [
                    'table' => $p['table'],
                    'row'   => DB::table($p['table'])->whereIn('id', $p['ids'])->first(),
                    'rooms' => DB::table($cfg['link'])->whereIn($cfg['fk'], $p['ids'])->get(),
                ];
            }
            if ($deleted) {
                Storage::put($backup, json_encode($deleted, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            }

            $syncRooms = [];
            foreach ($plan as $p) {
                if ($p['action'] === 'insert') {
                    DB::table($p['table'])->insert([
                        'name'          => $p['name'],
                        'price'         => $p['price'],
                        'ref_branch_id' => $p['branch_id'],
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                    $counter['insert']++;
                } elseif ($p['action'] === 'update') {
                    DB::table($p['table'])->whereIn('id', $p['ids'])->update(['price' => $p['price'], 'updated_at' => $now]);
                    $counter['update']++;
                } elseif ($p['action'] === 'delete') {
                    $cfg = self::COPY_TABLES[$p['table']];
                    $links = DB::table($cfg['link'])->whereIn($cfg['fk'], $p['ids']);
                    array_push($syncRooms, ...(clone $links)->pluck('ref_room_id')->all());
                    $counter['room_links'] += $links->delete();
                    DB::table($p['table'])->whereIn('id', $p['ids'])->delete();
                    $counter['delete']++;
                }
            }

            // เอารายการที่ลบออกจากบิลไม่สมบูรณ์ของห้องที่เคยใช้ (เหมือน service_delete/discount_delete)
            foreach (array_unique($syncRooms) as $room_id) {
                $counter['bills'] += \App\Services\IncompleteBillSync::syncServicesDiscounts($room_id);
            }

            return $counter;
        });

        $counter['backup'] = $counter['delete'] ? 'storage/app/'.$backup : null;

        return response()->json($counter);
    }
}
