<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * นำเข้าข้อมูลผู้เช่าจากไฟล์ Excel
 *
 * ทำงาน 2 ขั้น เพื่อให้เห็นผลก่อนเขียนลงฐานข้อมูลจริง
 *   1) preview() - อัปโหลดไฟล์ อ่านหัวตาราง เดา mapping คอลัมน์ แล้วส่งผลตรวจกลับไปให้ยืนยัน
 *   2) store()   - นำเข้าจริงตาม mapping ที่ยืนยันแล้ว ใน transaction เดียว
 *
 * เหตุผลที่ต้องเลือกสาขา: ชื่อห้องไม่ unique ข้ามสาขา (เช่น A101 มีอยู่หลายสาขา)
 * ถ้าหา room จากชื่ออย่างเดียวจะผูกผู้เช่าเข้าห้องผิดสาขาโดยไม่มี error ให้เห็น
 */
class RenterImportController extends Controller
{
    /** คำนำหน้าที่คอลัมน์ prefix ของตาราง renters รับได้ (enum) เรียงยาวไปสั้นเพื่อให้ตัดคำได้ถูก */
    private const PREFIXES = ['บริษัท', 'นางสาว', 'นาง', 'นาย'];

    /** ฟิลด์ที่ map ได้ => [ชื่อที่แสดง, จำเป็นไหม, คำที่ใช้เดาจากหัวตาราง] */
    private const FIELDS = [
        'room'      => ['ชื่อห้อง', true, ['ชื่อห้อง', 'เลขห้อง', 'ห้อง', 'room']],
        'fullname'  => ['ชื่อ-นามสกุล', true, ['ชื่อ-นามสกุล', 'ชื่อ - นามสกุล', 'ชื่อผู้เช่า', 'ชื่อ']],
        'phone'     => ['เบอร์โทร', false, ['เบอร์โทร', 'โทรศัพท์', 'phone']],
        'id_card'   => ['เลขบัตรประชาชน', false, ['บัตรประชาชน', 'เลขประจำตัว', 'id card']],
        'address'   => ['ที่อยู่', false, ['ที่อยู่', 'ทะเบียนบ้าน', 'address']],
        'birthdate' => ['วันเกิด', false, ['วันเกิด', 'birth']],
        'date_stay' => ['วันที่เข้าพัก', false, ['วันที่เข้าพัก', 'วันเข้าพัก', 'เข้าพัก']],
        'period'    => ['อายุสัญญา (เดือน)', false, ['อายุสัญญา', 'ระยะเวลาสัญญา', 'period']],
        'remark'    => ['หมายเหตุ', false, ['หมายเหตุ', 'remark', 'note']],
        'veh1_type' => ['ประเภทรถคันที่ 1', false, ['ประเภทยานพาหนะคันที่ 1', 'ประเภทรถคันที่ 1']],
        'veh1_reg'  => ['ทะเบียนรถคันที่ 1', false, ['ทะเบียนยานพาหนะคันที่ 1', 'ทะเบียนรถคันที่ 1']],
        'veh2_type' => ['ประเภทรถคันที่ 2', false, ['ประเภทยานพาหนะคันที่ 2', 'ประเภทรถคันที่ 2']],
        'veh2_reg'  => ['ทะเบียนรถคันที่ 2', false, ['ทะเบียนยานพาหนะคันที่ 2', 'ทะเบียนรถคันที่ 2']],
        'veh3_type' => ['ประเภทรถคันที่ 3', false, ['ประเภทยานพาหนะคันที่ 3', 'ประเภทรถคันที่ 3']],
        'veh3_reg'  => ['ทะเบียนรถคันที่ 3', false, ['ทะเบียนยานพาหนะคันที่ 3', 'ทะเบียนรถคันที่ 3']],
    ];

    public function index()
    {
        $data['page_url'] = 'renter';
        $data['branches'] = Branch::orderBy('id')->get();
        $data['fields']   = self::FIELDS;

        return view('renter/import', $data);
    }

    /**
     * ขั้นที่ 1 - อ่านไฟล์ ตรวจข้อมูล แล้วส่งผลกลับไปให้ยืนยัน (ยังไม่เขียน DB)
     */
    public function preview(Request $request)
    {
        $request->validate([
            'file'          => 'required|file|mimes:xlsx,xls|max:10240',
            'ref_branch_id' => 'required|integer|exists:branchs,id',
        ], [
            'file.required'          => 'กรุณาเลือกไฟล์ Excel',
            'file.mimes'             => 'รองรับเฉพาะไฟล์ .xlsx และ .xls',
            'file.max'               => 'ไฟล์ต้องไม่เกิน 10 MB',
            'ref_branch_id.required' => 'กรุณาเลือกสาขา',
        ]);

        $this->purge_stale_uploads();

        // เก็บใน storage/app (ไม่ใช่ public/) เพราะไฟล์มีเลขบัตรประชาชน
        $token = $request->file('file')->store('renter-import');

        try {
            $rows = $this->read_rows($token);
        } catch (\Throwable $e) {
            Storage::delete($token);

            return response()->json(['status' => false, 'message' => 'อ่านไฟล์ไม่สำเร็จ: '.$e->getMessage()], 422);
        }

        $header_row = $request->filled('header_row')
            ? (int) $request->header_row - 1
            : $this->detect_header_row($rows);

        $headers = array_map(fn ($h) => $this->clean($h), $rows[$header_row] ?? []);
        $mapping = $request->filled('mapping') ? $request->mapping : $this->guess_mapping($headers);

        $result = $this->analyse($rows, $header_row, $mapping, (int) $request->ref_branch_id);
        unset($result['ready']);   // แถวเต็มไม่ต้องส่งกลับ หน้าเว็บใช้แค่ preview กับตัวเลขสรุป

        return response()->json([
            'status'     => true,
            'token'      => $token,
            'header_row' => $header_row + 1,
            'headers'    => $headers,
            'mapping'    => $mapping,
        ] + $result);
    }

    /**
     * ขั้นที่ 2 - นำเข้าจริง
     */
    public function store(Request $request)
    {
        $request->validate([
            'token'         => 'required|string',
            'ref_branch_id' => 'required|integer|exists:branchs,id',
            'header_row'    => 'required|integer|min:1',
            'mapping'       => 'required|array',
        ]);

        if (! Storage::exists($request->token)) {
            return response()->json(['status' => false, 'message' => 'ไฟล์หมดอายุแล้ว กรุณาอัปโหลดใหม่'], 422);
        }

        $branch_id = (int) $request->ref_branch_id;
        $rows      = $this->read_rows($request->token);
        $analysis  = $this->analyse($rows, (int) $request->header_row - 1, $request->mapping, $branch_id);

        if (empty($analysis['ready'])) {
            return response()->json(['status' => false, 'message' => 'ไม่มีแถวที่นำเข้าได้'], 422);
        }

        $with_contract = $request->boolean('with_contract');
        $counter       = ['rooms' => 0, 'renters' => 0, 'room_for_rents' => 0, 'contracts' => 0, 'vehicles' => 0];

        DB::beginTransaction();
        try {
            // occupancy_id = เลขรอบการเข้าพัก ใช้ผูก rooms / room_for_rents / contracts เข้าด้วยกัน
            // ออกเลขแบบเดียวกับ RoomController::nextOccupancyId() คือ MAX()+1 ของสองตารางนี้
            // (ไม่ได้มาจาก auto_increment ของตาราง occupancys ซึ่งระบบไม่ได้ใช้งาน)
            $occ = max(
                (int) DB::table('rooms')->max('occupancy_id'),
                (int) DB::table('room_for_rents')->max('occupancy_id')
            );

            // ผู้เช่าหลายคนในห้องเดียวกันต้องอยู่ occupancy เดียวกัน จึงจัดกลุ่มตามห้องก่อน
            $by_room = [];
            foreach ($analysis['ready'] as $r) {
                $by_room[$r['room']['id']][] = $r;
            }

            foreach ($by_room as $room_id => $group) {
                $occ++;

                foreach ($group as $r) {
                    $renter_id = DB::table('renters')->insertGetId([
                        'ref_branch_id'    => $branch_id,
                        'prefix'           => $r['prefix'],
                        'name'             => $r['name'],
                        'surname'          => $r['surname'],
                        'salary'           => 0,
                        'phone'            => $r['phone'],
                        'id_card_number'   => $r['id_card'],
                        'address'          => $r['address'],
                        'birthdate'        => $r['birthdate'],
                        'booking_date'     => $r['date_stay'],
                        'booking_channel'  => 'นำเข้าจาก Excel',
                        'blacklist_status' => 0,
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ]);
                    $counter['renters']++;

                    $rfr_id = DB::table('room_for_rents')->insertGetId([
                        'occupancy_id'          => $occ,
                        'date_stay'             => $r['date_stay'],
                        'ref_room_id'           => $room_id,
                        'ref_floor_id'          => $r['room']['ref_floor_id'],
                        'ref_building_id'       => $r['room']['ref_building_id'],
                        'ref_branch_id'         => $branch_id,
                        'ref_renter_id'         => $renter_id,
                        'ref_user_id'           => Auth::id() ?: 1,
                        'status'                => 1,
                        'is_advance_booking'    => 0,
                        'move_out_type'         => 0,
                        'deposit'               => 0,
                        'payment_method'        => 1,
                        'payment_received_date' => $r['date_stay'],
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ]);
                    $counter['room_for_rents']++;

                    if ($with_contract) {
                        DB::table('contracts')->insert([
                            'occupancy_id'   => $occ,
                            'ref_renter_id'  => $renter_id,
                            'ref_room_id'    => $room_id,
                            'phone'          => $r['phone'],
                            'id_card_number' => $r['id_card'],
                            'address'        => $r['address'],
                            'contract_date'  => $r['date_stay'],
                            'period'         => $r['period'],
                            'remark'         => $r['remark'],
                            'created_at'     => now(),
                            'updated_at'     => now(),
                        ]);
                        $counter['contracts']++;
                    }

                    foreach ($r['vehicles'] as $v) {
                        DB::table('vehicles')->insert([
                            'ref_renter_id'        => $renter_id,
                            'ref_room_for_rent_id' => $rfr_id,
                            'ref_room_id'          => $room_id,
                            'ref_type_id'          => $v['type'],
                            'car_registration'     => $v['reg'],
                            'created_at'           => now(),
                            'updated_at'           => now(),
                        ]);
                        $counter['vehicles']++;
                    }
                }

                DB::table('rooms')->where('id', $room_id)
                    ->update(['occupancy_id' => $occ, 'status' => 2, 'updated_at' => now()]);
                $counter['rooms']++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'นำเข้าไม่สำเร็จ ยกเลิกการเปลี่ยนแปลงทั้งหมดแล้ว<br><small>'.$e->getMessage().'</small>',
            ], 500);
        }

        Storage::delete($request->token);

        return response()->json([
            'status'   => true,
            'counter'  => $counter,
            'skipped'  => $analysis['skipped'],
            'warnings' => $analysis['warnings'],
        ]);
    }

    // ---------------------------------------------------------------- helpers

    /**
     * ลบไฟล์ที่อัปโหลดไว้ตอน preview แต่ผู้ใช้ไม่ได้กดนำเข้าต่อ
     * ไฟล์พวกนี้มีเลขบัตรประชาชน จึงไม่ควรค้างอยู่ในเครื่อง เก็บไว้ 1 วันพอให้ทำงานค้างไว้ข้ามวันได้
     */
    private function purge_stale_uploads()
    {
        foreach (Storage::files('renter-import') as $file) {
            if (Storage::lastModified($file) < strtotime('-1 day')) {
                Storage::delete($file);
            }
        }
    }

    private function read_rows($token)
    {
        $path   = Storage::path($token);
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);

        return $reader->load($path)->getSheet(0)->toArray(null, true, false, false);
    }

    private function clean($v)
    {
        return trim(preg_replace('/\s+/u', ' ', (string) $v));
    }

    /** หาแถวหัวตาราง: แถวแรกที่มีคำที่รู้จักอย่างน้อย 3 คำ (ไฟล์ export มักมีหัวรายงานคร่อมอยู่ข้างบน) */
    private function detect_header_row($rows)
    {
        foreach (array_slice($rows, 0, 20, true) as $i => $row) {
            $hit = 0;
            foreach ($row as $cell) {
                $cell = $this->clean($cell);
                if ($cell === '') {
                    continue;
                }
                foreach (self::FIELDS as [$label, $required, $keywords]) {
                    foreach ($keywords as $kw) {
                        if (mb_stripos($cell, $kw) !== false) {
                            $hit++;
                            continue 3;
                        }
                    }
                }
            }
            if ($hit >= 3) {
                return $i;
            }
        }

        return 0;
    }

    /** เดาว่าฟิลด์ไหนตรงกับคอลัมน์ไหน จากข้อความหัวตาราง (คอลัมน์หนึ่งใช้ได้ครั้งเดียว) */
    private function guess_mapping($headers)
    {
        $mapping = [];
        $used    = [];

        foreach (self::FIELDS as $key => [$label, $required, $keywords]) {
            $mapping[$key] = null;
            foreach ($keywords as $kw) {
                foreach ($headers as $i => $h) {
                    if ($h === '' || in_array($i, $used, true)) {
                        continue;
                    }
                    if (mb_stripos($h, $kw) !== false) {
                        $mapping[$key] = $i;
                        $used[]        = $i;
                        continue 3;
                    }
                }
            }
        }

        return $mapping;
    }

    /** แปลง d/m/Y (รับทั้ง ค.ศ. และ พ.ศ.) -> Y-m-d ; คืน false ถ้ารูปแบบผิด, null ถ้าว่าง */
    private function to_date($v)
    {
        $v = $this->clean($v);
        if ($v === '') {
            return null;
        }
        if (preg_match('#^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$#', $v, $m)) {
            $y = (int) $m[3];
            if ($y > 2400) {
                $y -= 543;   // พ.ศ. -> ค.ศ.
            }

            return sprintf('%04d-%02d-%02d', $y, $m[2], $m[1]);
        }
        if (preg_match('#^(\d{4})-(\d{2})-(\d{2})#', $v, $m)) {
            return "$m[1]-$m[2]-$m[3]";
        }

        return false;
    }

    /**
     * ตรวจทุกแถวเทียบกับฐานข้อมูล แล้วแยกเป็น พร้อมนำเข้า / ข้าม / เตือน
     * ใช้ทั้งตอน preview และตอน store เพื่อให้สิ่งที่ผู้ใช้ยืนยันกับสิ่งที่บันทึกจริงมาจากตรรกะเดียวกัน
     */
    private function analyse($rows, $header_row, $mapping, $branch_id)
    {
        $col = fn ($row, $key) => isset($mapping[$key]) && $mapping[$key] !== null && $mapping[$key] !== ''
            ? $this->clean($row[(int) $mapping[$key]] ?? '')
            : '';

        // ห้องทั้งหมดของสาขานี้ + ห้องไหนมีผู้เช่าอยู่แล้ว
        $rooms = DB::table('rooms')
            ->join('floors', 'floors.id', '=', 'rooms.ref_floor_id')
            ->join('buildings', 'buildings.id', '=', 'floors.ref_building_id')
            ->where('buildings.ref_branch_id', $branch_id)
            ->whereNull('rooms.deleted_at') // ข้ามห้องที่ถูกลบแล้ว
            ->select('rooms.id', 'rooms.name', 'rooms.ref_floor_id', 'floors.ref_building_id')
            ->get();

        $room_map = [];
        foreach ($rooms as $r) {
            $room_map[$r->name][] = (array) $r;
        }

        $taken = DB::table('room_for_rents')
            ->where('ref_branch_id', $branch_id)->where('status', 1)
            ->pluck('ref_room_id')->flip();

        $ready = $skipped = $warnings = $preview = [];
        $seen_room = [];   // ห้องที่แถวก่อนหน้าในไฟล์นี้จองไว้แล้ว (อยู่ร่วมห้องได้ ไม่นับเป็นซ้ำ)

        foreach (array_slice($rows, $header_row + 1, null, true) as $i => $row) {
            $line     = $i + 1;   // เลขแถวตามที่เห็นใน Excel
            $room_raw = $col($row, 'room');
            $full_raw = $col($row, 'fullname');

            if ($room_raw === '' && $full_raw === '') {
                continue;   // แถวว่าง
            }

            // ตัดอักขระที่มองไม่เห็นหน้าชื่อห้อง (เช่นพินทุ์ ฺ ที่ติดมาจากการพิมพ์ผิด)
            $room_name = preg_replace('/^[\x{0E3A}\x{0E4D}\x{200B}\s]+/u', '', $room_raw);

            if ($room_raw === '') {
                $skipped[] = ['line' => $line, 'value' => $full_raw, 'reason' => 'ไม่ได้ระบุห้อง'];
                continue;
            }
            if ($full_raw === '') {
                $skipped[] = ['line' => $line, 'value' => $room_raw, 'reason' => 'ไม่ได้ระบุชื่อผู้เช่า'];
                continue;
            }
            if (! isset($room_map[$room_name])) {
                $skipped[] = ['line' => $line, 'value' => $room_raw, 'reason' => 'ไม่พบห้องนี้ในสาขาที่เลือก'];
                continue;
            }

            $room = $room_map[$room_name][0];

            if (isset($taken[$room['id']]) && ! isset($seen_room[$room['id']])) {
                $skipped[] = ['line' => $line, 'value' => $room_name, 'reason' => 'ห้องนี้มีผู้เช่าอยู่แล้วในระบบ'];
                continue;
            }
            $seen_room[$room['id']] = true;

            if ($room_name !== $room_raw) {
                $warnings[] = ['line' => $line, 'value' => $room_raw, 'note' => 'แก้ชื่อห้องเป็น "'.$room_name.'"'];
            }
            if (count($room_map[$room_name]) > 1) {
                $warnings[] = ['line' => $line, 'value' => $room_name, 'note' => 'ชื่อห้องซ้ำในสาขานี้ ใช้ห้องแรกที่เจอ'];
            }

            // แยกคำนำหน้า / ชื่อ / นามสกุล
            $prefix = null;
            $rest   = $full_raw;
            foreach (self::PREFIXES as $p) {
                if (mb_strpos($rest, $p) === 0) {
                    $prefix = $p;
                    $rest   = $this->clean(mb_substr($rest, mb_strlen($p)));
                    break;
                }
            }
            if ($prefix === null) {
                $prefix     = 'นาย';
                $warnings[] = ['line' => $line, 'value' => $full_raw, 'note' => 'ไม่มีคำนำหน้าในไฟล์ ใช้ "นาย" ไปก่อน'];
            }
            [$name, $surname] = array_pad(explode(' ', $rest, 2), 2, null);

            $birthdate = $this->to_date($col($row, 'birthdate'));
            if ($birthdate === false) {
                $warnings[] = ['line' => $line, 'value' => $col($row, 'birthdate'), 'note' => 'วันเกิดรูปแบบไม่ถูกต้อง เว้นว่างไว้'];
                $birthdate  = null;
            }

            $date_stay = $this->to_date($col($row, 'date_stay'));
            if ($date_stay === false) {
                $warnings[] = ['line' => $line, 'value' => $col($row, 'date_stay'), 'note' => 'วันที่เข้าพักรูปแบบไม่ถูกต้อง ใช้วันนี้แทน'];
                $date_stay  = null;
            }
            if ($date_stay === null) {
                $warnings[] = ['line' => $line, 'value' => $room_name, 'note' => 'ไม่มีวันที่เข้าพัก ใช้วันนี้แทน'];
                $date_stay  = date('Y-m-d');
            }

            $vehicles = [];
            foreach ([['veh1_type', 'veh1_reg'], ['veh2_type', 'veh2_reg'], ['veh3_type', 'veh3_reg']] as [$tk, $rk]) {
                $reg = $col($row, $rk);
                if ($reg === '') {
                    continue;   // ไม่มีทะเบียน = ไม่มีรถจริง (ไฟล์ export ใส่ "รถยนต์" ไว้ทุกแถวแม้ไม่มีรถ)
                }
                $vehicles[] = [
                    'type' => mb_strpos($col($row, $tk), 'จักรยาน') !== false ? '2' : '1',
                    'reg'  => $reg,
                ];
            }

            $period = $col($row, 'period');

            $ready[] = [
                'line'      => $line,
                'room'      => $room,
                'prefix'    => $prefix,
                'name'      => $name,
                'surname'   => $surname,
                'phone'     => $col($row, 'phone'),
                'id_card'   => $col($row, 'id_card'),
                'address'   => $col($row, 'address') ?: null,
                'birthdate' => $birthdate,
                'date_stay' => $date_stay,
                'period'    => $period !== '' ? (int) $period : null,
                'remark'    => $col($row, 'remark') ?: null,
                'vehicles'  => $vehicles,
            ];
        }

        foreach (array_slice($ready, 0, 20) as $r) {
            $preview[] = [
                'line'      => $r['line'],
                'room'      => $r['room']['name'],
                'fullname'  => trim($r['prefix'].' '.$r['name'].' '.$r['surname']),
                'phone'     => $r['phone'],
                'id_card'   => $r['id_card'],
                'date_stay' => $r['date_stay'],
                'vehicles'  => count($r['vehicles']),
            ];
        }

        return [
            'ready'         => $ready,
            'ready_count'   => count($ready),
            'room_count'    => count(array_unique(array_map(fn ($r) => $r['room']['id'], $ready))),
            'vehicle_count' => array_sum(array_map(fn ($r) => count($r['vehicles']), $ready)),
            'skipped'       => $skipped,
            'warnings'      => $warnings,
            'preview'       => $preview,
        ];
    }
}
