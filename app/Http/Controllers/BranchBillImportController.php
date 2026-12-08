<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * อัปเดตบิลค่าเช่าเดือน 9/2026 ของ 5 สาขา จากไฟล์ Excel ที่วางไว้ใน public/import-excel/บิลเดือน 9
 * (ปุ่มอยู่ที่หน้า branch/add สาขาละ 1 ปุ่ม อ่านไฟล์จากโฟลเดอร์ตรง ๆ ไม่ต้องอัปโหลด)
 *
 * ต่างจาก BillImportController ตรงที่ตัวนี้ "ไม่สร้างบิลใหม่" แต่แก้บิลเดือน 9 ที่ระบบออกไว้แล้ว
 *   - รายการในบิล (ค่าเช่า/ค่าน้ำ/ค่าไฟ/ค่าบริการ) และเลขมิเตอร์ ใช้ตามไฟล์ทั้งหมด
 *   - ตั้งสถานะบิลเป็น ค้างชำระ (7)
 *   - บิลที่มีใบเสร็จแล้ว / ไม่ใช่สถานะ ไม่สมบูรณ์-ค้างชำระ จะไม่แตะ
 *
 * ทำงาน 2 ขั้นเหมือนตัวนำเข้าอื่น: preview() ดูผลก่อน แล้ว store() เขียนจริงใน transaction เดียว
 * ไฟล์ของแต่ละสาขาหน้าตาไม่เหมือนกัน จึงกำหนดตำแหน่งคอลัมน์แยกรายสาขาไว้ใน self::BRANCHES
 */
class BranchBillImportController extends Controller
{
    private const FOLDER = 'import-excel/บิลเดือน 9';
    private const MONTH  = 9;
    private const YEAR   = 2026;

    /** คำที่ต้องเจอในหัวรายงานของชีต กันหยิบชีต/ไฟล์ผิดเดือน */
    private const PERIOD_KEYWORD = 'กันยายน';

    /** สถานะบิลที่ยอมให้แก้: 3 = ไม่สมบูรณ์, 7 = ค้างชำระ */
    private const EDITABLE_STATUS = [3, 7];
    private const STATUS_OVERDUE  = 7;

    /**
     * ตั้งค่ารายสาขา
     *   sheet      ชื่อชีต (null = ชีตแรก)
     *   header_row แถวหัวตารางที่ช่องแรกเป็น "ห้อง" (เลขแถวตาม Excel)
     *   first_row  แถวข้อมูลแถวแรก
     *   cols       ตำแหน่งคอลัมน์ (index เริ่มที่ 0)
     *   charges    รายการอื่น ๆ [คอลัมน์, ชื่อรายการในบิล, ตัวคูณ] ตัวคูณ -1 = รายการหัก
     *              ชื่อรายการตั้งให้ตรงกับ "ค่าบริการ" ของสาขา (ตาราง services) เพื่อผูก ref_service_id ได้
     *   sections   แถวคั่น "ตึก X" => [ตัวอักษรนำหน้าห้อง, จำนวนหลักหน้าที่ต้องตัดทิ้ง]
     *   alias      ชื่อในไฟล์ => ชื่อห้องในระบบ (ชื่อซ้ำหลายแถวให้ไล่ตามลำดับ)
     */
    private const BRANCHES = [
        'charoenjai' => [
            'label'      => 'เจริญใจ',
            'file'       => 'เจริญใจ.xlsx',
            'branch_id'  => 1,
            'sheet'      => null,
            'header_row' => 4,
            'first_row'  => 5,
            'cols'       => [
                'room' => 0, 'rent' => 1,
                'water_prev' => 2, 'water_curr' => 3, 'water_amt' => 4,
                'ele_prev' => 5, 'ele_curr' => 6, 'ele_amt' => 7,
                'total' => 10,
            ],
            'charges'    => [
                [8, 'ค่าที่จอดรถยนต์', 1],
                [9, 'ค่าที่จอดมอเตอร์ไซค์', 1],
            ],
            // ห้องที่ไฟล์ไม่ได้เขียนเลขห้อง จับคู่ตามที่ตกลงไว้ตอนนำเข้าเดือน 8
            'alias'      => [
                'ห้องแม่บ้าน/รปภ' => ['A104', 'A105'],
                'ห้องพี่หมิว'      => ['B712'],
            ],
        ],
        'tamru' => [
            'label'      => 'ตำหรุ',
            'file'       => 'ตำหรุ.xlsx',
            'branch_id'  => 33,
            'sheet'      => null,
            'header_row' => 3,
            'first_row'  => 5,
            'cols'       => [
                'room' => 0, 'rent' => 1,
                'water_prev' => 2, 'water_curr' => 3, 'water_amt' => 6,
                'ele_prev' => 7, 'ele_curr' => 8, 'ele_amt' => 11,
                'total' => 17,
            ],
            'charges'    => [
                [12, 'ค่าจอดรถยนต์', 1],
                [13, 'ค่าจอดรถจักรยานยนต์', 1],
                [14, 'ค่าส่วนกลาง', 1],
                [15, 'ค่าปรับ', 1],
                [16, 'ค่าใช้จ่ายอื่นๆ', 1],
            ],
            // ชื่อห้องในตาราง rooms ของสาขานี้พิมพ์ตกหล่น
            'alias'      => [
                'A309'  => ['A09'],
                'C109'  => ['C09'],
                'C311'  => ['C3111'],
                'C411'  => ['C4111'],
                'C511'  => ['C5111'],
                'C513'  => ['C13'],
                'C611'  => ['C6111'],
                'D4603' => ['D603'],
                'D4611' => ['D46111'],
            ],
        ],
        'huachiew' => [
            'label'      => 'หัวเฉียว',
            'file'       => 'หัวเฉียว.xlsx',
            'branch_id'  => 39,
            'sheet'      => null,
            'header_row' => 2,
            'first_row'  => 4,
            'cols'       => [
                'room' => 0, 'rent' => 1,
                'water_prev' => 2, 'water_curr' => 3, 'water_amt' => 6,
                'ele_prev' => 7, 'ele_curr' => 8, 'ele_amt' => 11,
                'total' => 15,
            ],
            'charges'    => [
                [12, 'ค่าส่วนกลาง', 1],
                [13, 'ค่าเช่าตู้เย็น', 1],
                [14, 'ค่าใช้จ่ายอื่นๆ', 1],
            ],
        ],
        'praeksa' => [
            'label'      => 'แพรกษา',
            'file'       => 'แพรกษา.xlsx',
            'branch_id'  => 40,
            'sheet'      => 'กันยายน2569',
            'header_row' => 3,
            'first_row'  => 5,
            // ค่าน้ำ/ค่าไฟ ใช้คอลัมน์ "เป็นเงิน" (คิดขั้นต่ำแล้ว) ไม่ใช่คอลัมน์ "ซ่อน" ที่เป็นยอดดิบ
            'cols'       => [
                'room' => 0, 'rent' => 1,
                'water_prev' => 2, 'water_curr' => 3, 'water_amt' => 7,
                'ele_prev' => 8, 'ele_curr' => 9, 'ele_amt' => 13,
                'total' => 17,
            ],
            'charges'    => [
                [14, 'ค่าที่จอดรถยนต์', 1],
                [15, 'ค่าที่จอดมอเตอร์ไซค์', 1],
                [16, 'ค่าใช้จ่ายอื่นๆ', 1],
            ],
            // ตึก A เขียน 101 = A101 ; ตึก B เขียน 1101 = B101 (ตัดเลข 1 ตัวหน้าออก)
            'sections'   => [
                'A' => ['A', 0],
                'B' => ['B', 1],
            ],
        ],
        'kingkaew' => [
            'label'      => 'กิ่งแก้ว',
            'file'       => 'กิ่งแก้ว.xlsx',
            'branch_id'  => 43,
            'sheet'      => 'ก.ย.69',
            'header_row' => 3,
            'first_row'  => 4,
            'cols'       => [
                'room' => 0, 'rent' => 1,
                'water_prev' => 2, 'water_curr' => 3, 'water_amt' => 6,
                'ele_prev' => 7, 'ele_curr' => 8, 'ele_amt' => 11,
                'total' => 19,
            ],
            // คอลัมน์ "ค่ารถ" รวมรถยนต์กับมอเตอร์ไซค์ไว้ช่องเดียว จึงใช้ชื่อกลาง (ยังมีคำว่า "ค่าที่จอด" ให้ RentBill จัดเป็นค่าจอด)
            'charges'    => [
                [12, 'ค่าที่จอดรถ', 1],
                [13, 'หัก ณ ที่จ่าย 5%', -1],
                [14, 'ค่าส่วนกลาง', 1],
                [15, 'ค่าใช้จ่ายอื่นๆ', 1],
            ],
        ],
        'rewat' => [
            'label'       => 'เรวัติ',
            'file'        => 'เรวัติ.xlsx',
            'branch_id'   => 42,
            'sheet'       => null,
            'header_row'  => 3,
            'header_cell' => [1, 'ค่าเช่า'],   // ไฟล์นี้ช่องหัวคอลัมน์ห้องเว้นว่าง
            'first_row'   => 5,
            // ค่าน้ำ/ค่าไฟ ใช้คอลัมน์ "เป็นเงิน" (คิดขั้นต่ำแล้ว) ไม่ใช่คอลัมน์ "ซ่อน" ที่เป็นยอดดิบ
            'cols'        => [
                'room' => 0, 'rent' => 1,
                'water_prev' => 2, 'water_curr' => 3, 'water_amt' => 7,
                'ele_prev' => 8, 'ele_curr' => 9, 'ele_amt' => 13,
                'total' => 18,
            ],
            'charges'     => [
                [14, 'ค่าที่จอดรถ', 1],
                [15, 'ค่าส่วนกลาง', 1],
                [16, 'ค่าอินเตอร์เน็ต', 1],
                [17, 'ค่าใช้จ่ายอื่นๆ', 1],
            ],
        ],
        'srinakarin' => [
            'label'      => 'ศรีนครินทร์',
            'file'       => 'ศรีนครินทร์.xlsx',
            'branch_id'  => 41,
            'sheet'      => null,
            'header_row' => 3,
            'first_row'  => 5,
            // ค่าน้ำ/ค่าไฟ ใช้คอลัมน์ "เป็นเงิน" (คิดขั้นต่ำแล้ว) ไม่ใช่คอลัมน์ "ซ่อน" ที่เป็นยอดดิบ
            'cols'       => [
                'room' => 0, 'rent' => 17,
                'water_prev' => 5, 'water_curr' => 6, 'water_amt' => 10,
                'ele_prev' => 11, 'ele_curr' => 12, 'ele_amt' => 16,
                'total' => 26,
            ],
            'charges'    => [
                [18, 'ค่าที่จอดรถยนต์', 1],
                [19, 'ค่าที่จอดมอเตอร์ไซค์', 1],
                [20, 'ค่าส่วนกลาง', 1],
                [21, 'ค่าเช่าเฟอร์นิเจอร์', 1],
                [22, 'ค่าอินเตอร์เน็ต', 1],
                [23, 'ค่าเคเบิ้ลทีวี', 1],
                [24, 'ค่าปรับ', 1],
                [25, 'ค่าใช้จ่ายอื่นๆ', 1],
            ],
        ],
    ];

    /** รายชื่อปุ่มสำหรับหน้า branch/add */
    public static function buttons()
    {
        $buttons = [];
        foreach (self::BRANCHES as $key => $cfg) {
            $buttons[] = [
                'key'    => $key,
                'label'  => $cfg['label'],
                'file'   => $cfg['file'],
                'exists' => is_file(public_path(self::FOLDER.'/'.$cfg['file'])),
            ];
        }

        return $buttons;
    }

    /**
     * ขั้นที่ 1 - อ่านไฟล์ เทียบกับบิลเดือน 9 ในระบบ แล้วส่งผลกลับไปให้ยืนยัน (ยังไม่เขียน DB)
     */
    public function preview(Request $request)
    {
        $key = (string) $request->branch;
        if (! isset(self::BRANCHES[$key])) {
            return response()->json(['status' => false, 'message' => 'ไม่รู้จักสาขานี้'], 422);
        }

        try {
            $result = $this->analyse($key);
        } catch (\Throwable $e) {
            return response()->json(['status' => false, 'message' => 'อ่านไฟล์ไม่สำเร็จ: '.$e->getMessage()], 422);
        }
        unset($result['ready']);   // แถวเต็มไม่ต้องส่งกลับ หน้าเว็บใช้แค่ตัวเลขสรุปกับตัวอย่าง

        return response()->json(['status' => true] + $result);
    }

    /**
     * ขั้นที่ 2 - แก้บิลจริง
     */
    public function store(Request $request)
    {
        $key = (string) $request->branch;
        if (! isset(self::BRANCHES[$key])) {
            return response()->json(['status' => false, 'message' => 'ไม่รู้จักสาขานี้'], 422);
        }

        try {
            $analysis = $this->analyse($key);
        } catch (\Throwable $e) {
            return response()->json(['status' => false, 'message' => 'อ่านไฟล์ไม่สำเร็จ: '.$e->getMessage()], 422);
        }

        if (empty($analysis['ready'])) {
            return response()->json(['status' => false, 'message' => 'ไม่มีบิลที่อัปเดตได้'], 422);
        }

        $bill_ids = array_column($analysis['ready'], 'bill_id');

        // เก็บของเดิมไว้ก่อนเขียนทับ เผื่อต้องย้อน
        $backup = 'bill-import-backup/'.$key.'-'.date('Ymd-His').'.json';
        Storage::put($backup, json_encode([
            'rent_bills'    => DB::table('rent_bills')->whereIn('id', $bill_ids)->get(),
            'payment_lists' => DB::table('payment_lists')->whereIn('ref_payment_id', $bill_ids)->where('document_type', 1)->get(),
        ], JSON_UNESCAPED_UNICODE));

        $counter = ['bills' => 0, 'items' => 0];

        DB::beginTransaction();
        try {
            foreach ($analysis['ready'] as $r) {
                DB::table('rent_bills')->where('id', $r['bill_id'])->update([
                    'previous_water_unit'       => $r['water_prev'],
                    'water_unit'                => $r['water_curr'],
                    'water_amount'              => $r['water_amt'],
                    'previous_electricity_unit' => $r['ele_prev'],
                    'electricity_unit'          => $r['ele_curr'],
                    'electricity_amount'        => $r['ele_amt'],
                    'total'                     => $r['total'],
                    'ref_status_id'             => self::STATUS_OVERDUE,
                    'updated_at'                => now(),
                ]);
                $counter['bills']++;

                // รายการในบิลใช้ตามไฟล์ทั้งชุด (document_type 1 = ใบแจ้งหนี้)
                DB::table('payment_lists')->where('ref_payment_id', $r['bill_id'])->where('document_type', 1)->delete();

                foreach ($r['items'] as $item) {
                    DB::table('payment_lists')->insert([
                        'title'          => $item['title'],
                        'unit'           => $item['unit'],
                        'price'          => $item['price'],
                        'ref_payment_id' => $r['bill_id'],
                        'document_type'  => 1,
                        'ref_service_id' => $item['service_id'],
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                    $counter['items']++;
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'อัปเดตไม่สำเร็จ ยกเลิกการเปลี่ยนแปลงทั้งหมดแล้ว<br><small>'.$e->getMessage().'</small>',
            ], 500);
        }

        return response()->json([
            'status'  => true,
            'label'   => $analysis['label'],
            'counter' => $counter,
            'skipped' => $analysis['skipped'],
            'backup'  => 'storage/app/'.$backup,
        ]);
    }

    // ---------------------------------------------------------------- helpers

    private function read_rows($cfg)
    {
        $path = public_path(self::FOLDER.'/'.$cfg['file']);
        if (! is_file($path)) {
            throw new \RuntimeException('ไม่พบไฟล์ '.$cfg['file'].' ในโฟลเดอร์ public/'.self::FOLDER);
        }

        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);

        // ไฟล์ที่เก็บหลายเดือนไว้คนละชีต โหลดเฉพาะชีตของเดือนนี้ (ชื่อชีตบางอันมีช่องว่างท้าย)
        $sheet_name = null;
        if ($cfg['sheet'] !== null) {
            foreach ($reader->listWorksheetNames($path) as $name) {
                if (trim($name) === $cfg['sheet']) {
                    $sheet_name = $name;
                }
            }
            if ($sheet_name === null) {
                throw new \RuntimeException('ไม่พบชีต "'.$cfg['sheet'].'" ในไฟล์ '.$cfg['file']);
            }
            $reader->setLoadSheetsOnly([$sheet_name]);
        }

        $book  = $reader->load($path);
        $sheet = $sheet_name === null ? $book->getSheet(0) : $book->getSheetByName($sheet_name);
        $rows  = $sheet->toArray(null, true, false, false);

        [$header_col, $header_text] = $cfg['header_cell'] ?? [$cfg['cols']['room'], 'ห้อง'];
        if ($this->clean($rows[$cfg['header_row'] - 1][$header_col] ?? '') !== $header_text) {
            throw new \RuntimeException('หัวตารางของไฟล์ '.$cfg['file'].' ไม่อยู่ที่แถว '.$cfg['header_row'].' เหมือนเดิม (รูปแบบไฟล์เปลี่ยน)');
        }

        $title = '';
        foreach (array_slice($rows, 0, $cfg['header_row']) as $row) {
            $title .= ' '.implode(' ', array_map(fn ($v) => $this->clean($v), $row));
        }
        if (mb_strpos($title, self::PERIOD_KEYWORD) === false) {
            throw new \RuntimeException('หัวรายงานของไฟล์ '.$cfg['file'].' ไม่ใช่เดือน'.self::PERIOD_KEYWORD);
        }

        return [$rows, $sheet->getTitle()];
    }

    private function clean($v)
    {
        return trim(preg_replace('/\s+/u', ' ', (string) $v));
    }

    /** ตัวเลขในไฟล์อาจมี comma / ช่องว่าง ติดมา -> แปลงเป็น float (ว่าง = 0) */
    private function to_number($v)
    {
        $v = str_replace([',', ' ', "\xC2\xA0"], '', (string) $v);

        return is_numeric($v) ? round((float) $v, 2) : 0.0;
    }

    /**
     * รหัสห้องนำหน้า เช่น "1411 cp all" -> 1411, "A101,102 ร้านค้า" -> A101, "ิB103" -> B103
     * ใช้จับคู่เมื่อชื่อในไฟล์กับในระบบใส่คำต่อท้ายไม่ตรงกัน ; ชื่อที่ไม่มีเลขห้องนำหน้าคืน null
     */
    private function room_code($name)
    {
        $name = preg_replace('/[\x{0E31}\x{0E34}-\x{0E3A}\x{0E47}-\x{0E4E}\x{200B}\s]+/u', '', (string) $name);

        return preg_match('/^([A-Za-z]{0,2}\d+)/', $name, $m) ? strtoupper($m[1]) : null;
    }

    /**
     * หาห้องของแถวนี้ คืน [ห้อง|null, กำกวม?]
     * ถ้ามีห้องเข้าข่ายหลายห้อง (ชื่อซ้ำ / ห้องที่สร้างซ้อนภายหลัง) เลือกห้องที่มีบิลเดือนนี้
     */
    private function resolve_room($value, $section, $cfg, $by_name, $by_code, $bills, &$alias_seen)
    {
        if (isset($cfg['alias'][$value])) {
            $n      = $alias_seen[$value] ?? 0;
            $target = $cfg['alias'][$value][$n] ?? null;
            $alias_seen[$value] = $n + 1;

            $candidates = $target !== null ? ($by_name[$target] ?? []) : [];
        } else {
            $name = $value;
            if ($section !== null && preg_match('/^\d+$/', $value)) {
                [$prefix, $strip] = $section;
                $name = $prefix.substr($value, $strip);
            }

            $candidates = $by_name[$name] ?? [];
            $code       = $this->room_code($name);
            if ($code !== null) {
                foreach ($by_code[$code] ?? [] as $room) {
                    $candidates[$room->id] = $room;
                }
            }
        }

        $candidates = array_values($candidates);   // key เป็น room id อยู่แล้ว จึงไม่ซ้ำ
        $with_bill  = array_values(array_filter($candidates, fn ($room) => isset($bills[$room->id])));

        if (count($with_bill) === 1) {
            return [$with_bill[0], false];
        }
        if (count($with_bill) > 1) {
            return [null, true];
        }

        return [$candidates[0] ?? null, false];
    }

    /**
     * อ่านไฟล์ของสาขา แล้วแยกแต่ละแถวเป็น พร้อมอัปเดต / ข้าม / เตือน
     * ใช้ทั้งตอน preview และตอน store เพื่อให้สิ่งที่ผู้ใช้ยืนยันกับสิ่งที่บันทึกจริงมาจากตรรกะเดียวกัน
     */
    private function analyse($key)
    {
        $cfg = self::BRANCHES[$key];
        $col = $cfg['cols'];
        [$rows, $sheet_title] = $this->read_rows($cfg);

        $month_txt = str_pad(self::MONTH, 2, '0', STR_PAD_LEFT);
        $period    = $month_txt.'/'.self::YEAR;

        $rooms = DB::table('rooms')
            ->join('floors', 'floors.id', '=', 'rooms.ref_floor_id')
            ->join('buildings', 'buildings.id', '=', 'floors.ref_building_id')
            ->where('buildings.ref_branch_id', $cfg['branch_id'])
            ->whereNull('rooms.deleted_at') // ข้ามห้องที่ถูกลบแล้ว
            ->select('rooms.id', 'rooms.name')
            ->get();

        $by_name = $by_code = $room_name = [];
        foreach ($rooms as $room) {
            $by_name[$room->name][$room->id] = $room;
            $room_name[$room->id]            = $room->name;
            if (($code = $this->room_code($room->name)) !== null) {
                $by_code[$code][$room->id] = $room;
            }
        }
        $room_ids = array_keys($room_name) ?: [0];

        // บิลค่าเช่าเดือนนี้ของสาขา (1 ห้องควรมีใบเดียว ถ้ามีมากกว่านั้นไม่แตะ)
        $bills = DB::table('rent_bills')
            ->where('ref_type_id', 1)->where('month', self::MONTH)->where('year', self::YEAR)
            ->whereIn('ref_room_id', $room_ids)
            ->get()
            ->groupBy('ref_room_id');

        // บิลที่มีใบเสร็จแล้ว (ไม่นับใบเสร็จที่ยกเลิก status 6)
        $paid = DB::table('receipts')
            ->whereIn('ref_rent_bill_id', $bills->flatten()->pluck('id')->all() ?: [0])
            ->where('ref_status_id', '!=', 6)
            ->pluck('ref_rent_bill_id')->flip();

        $services = DB::table('services')->where('ref_branch_id', $cfg['branch_id'])->orderByDesc('id')->pluck('id', 'name');

        $ready = $skipped = $warnings = [];
        $seen  = $alias_seen = [];
        $section = null;

        foreach (array_slice($rows, $cfg['first_row'] - 1, null, true) as $i => $row) {
            $line  = $i + 1;   // เลขแถวตามที่เห็นใน Excel
            $value = $this->clean($row[$col['room']] ?? '');

            if ($value === '' || $value === 'รวม') {
                continue;   // แถวว่าง หรือแถวรวมยอดท้ายตาราง
            }
            if (preg_match('/^ตึก\s*([A-Za-z])/u', $value, $m)) {
                $section = $cfg['sections'][strtoupper($m[1])] ?? null;   // แถวคั่นตึก
                continue;
            }

            $rent       = $this->to_number($row[$col['rent']] ?? '');
            $water      = $this->to_number($row[$col['water_amt']] ?? '');
            $ele        = $this->to_number($row[$col['ele_amt']] ?? '');
            $water_prev = (int) $this->to_number($row[$col['water_prev']] ?? '');
            $water_curr = (int) $this->to_number($row[$col['water_curr']] ?? '');
            $ele_prev   = (int) $this->to_number($row[$col['ele_prev']] ?? '');
            $ele_curr   = (int) $this->to_number($row[$col['ele_curr']] ?? '');
            $total_file = $this->to_number($row[$col['total']] ?? '');

            [$room, $ambiguous] = $this->resolve_room($value, $section, $cfg, $by_name, $by_code, $bills, $alias_seen);

            if (! $room) {
                // แถวที่ไม่มียอด (มิเตอร์ชุดที่ 2 ของห้องร้านค้า, ห้องออฟฟิศ) ไม่ต้องรายงาน
                if ($total_file > 0) {
                    $skipped[] = ['line' => $line, 'value' => $value, 'reason' => $ambiguous ? 'ชื่อห้องนี้ตรงกับหลายห้องในสาขา' : 'ไม่พบห้องนี้ในสาขา'];
                }
                continue;
            }
            if (isset($seen[$room->id])) {
                $skipped[] = ['line' => $line, 'value' => $value, 'reason' => 'ห้อง '.$room->name.' ซ้ำกับแถว '.$seen[$room->id]];
                continue;
            }
            $seen[$room->id] = $line;

            $room_bills = $bills[$room->id] ?? collect();
            if ($room_bills->isEmpty()) {
                if ($total_file > 0) {   // ยอด 0 = ห้องว่าง ไม่มีบิลก็ถูกแล้ว
                    $skipped[] = ['line' => $line, 'value' => $room->name, 'reason' => "ไม่มีบิลเดือน $period ในระบบ (ยอดในไฟล์ ".number_format($total_file, 2).')'];
                }
                continue;
            }
            if ($room_bills->count() > 1) {
                $skipped[] = ['line' => $line, 'value' => $room->name, 'reason' => "มีบิลเดือน $period มากกว่า 1 ใบ"];
                continue;
            }

            $bill = $room_bills->first();
            if (! in_array($bill->ref_status_id, self::EDITABLE_STATUS) || isset($paid[$bill->id])) {
                $skipped[] = ['line' => $line, 'value' => $room->name, 'reason' => 'บิลนี้มีการชำระเงินแล้ว ไม่แก้'];
                continue;
            }

            // รายการในบิล: ค่าเช่า/ค่าน้ำ/ค่าไฟ ใช้รูปแบบ title เดียวกับที่ระบบสร้างเอง
            // เพราะหน้าบิลและ RentBill แยกประเภทรายการด้วยข้อความใน title
            $items = [];
            if ($rent > 0) {
                $items[] = ['title' => "ค่าเช่าห้อง (Room rate) {$room->name} เดือน $period", 'price' => $rent, 'unit' => 0];
            }
            if ($water > 0 || $water_curr > 0) {
                // title เป็นแค่ prefix เปิดวงเล็บ ส่วนตัวเลขหน่วย view จะ render ต่อเอง
                $items[] = ['title' => "ค่าน้ำ (Water rate) เดือน $month_txt (", 'price' => $water, 'unit' => $water_curr];
            }
            if ($ele > 0 || $ele_curr > 0) {
                $usage   = $ele_curr - $ele_prev;
                $items[] = ['title' => "ค่าไฟฟ้า (Electrical rate) เดือน $month_txt ($ele_curr - $ele_prev = $usage ยูนิต)", 'price' => $ele, 'unit' => $ele_curr];
            }
            foreach ($cfg['charges'] as [$c, $title, $sign]) {
                $price = $this->to_number($row[$c] ?? '');
                if ($price != 0) {
                    $items[] = ['title' => $title, 'price' => $price * $sign, 'unit' => 0];
                }
            }

            $total = round(array_sum(array_column($items, 'price')), 2);

            // ห้องที่ไฟล์กรอกค่าเช่าไว้แต่ไม่ได้รวมในช่อง "รวม" (ห้อง CP ALL / ห้องพนักงาน เก็บแค่ค่าน้ำค่าไฟ)
            // ยึดช่อง "รวม" เป็นยอดที่เรียกเก็บจริง จึงไม่ใส่ค่าเช่าในบิล
            if ($rent > 0 && round($total - $total_file, 2) == $rent) {
                array_shift($items);
                $total      = $total_file;
                $warnings[] = [
                    'line'  => $line,
                    'value' => $room->name,
                    'note'  => 'ช่อง "รวม" ในไฟล์ไม่รวมค่าเช่า '.number_format($rent, 2).' จึงไม่ใส่ค่าเช่าในบิล (ยอดบิล '.number_format($total, 2).')',
                ];
            }

            if ($total <= 0) {
                $skipped[] = ['line' => $line, 'value' => $room->name, 'reason' => 'ยอดในไฟล์เป็น 0 จึงไม่แก้บิลเดิม ('.number_format($bill->total, 2).')'];
                continue;
            }
            if ($total != $total_file) {
                $warnings[] = [
                    'line'  => $line,
                    'value' => $room->name,
                    'note'  => 'ยอดรวมของรายการ '.number_format($total, 2).' ไม่ตรงกับช่อง "รวม" ในไฟล์ '.number_format($total_file, 2).' — บันทึกตามยอดของรายการ',
                ];
            }

            foreach ($items as &$item) {
                $item['service_id'] = $services[$item['title']] ?? null;
            }
            unset($item);

            $ready[] = [
                'line'       => $line,
                'bill_id'    => $bill->id,
                'room'       => $room->name,
                'old_total'  => (float) $bill->total,
                'old_status' => $bill->ref_status_id,
                'total'      => $total,
                'water_prev' => $water_prev,
                'water_curr' => $water_curr,
                'water_amt'  => $water,
                'ele_prev'   => $ele_prev,
                'ele_curr'   => $ele_curr,
                'ele_amt'    => $ele,
                'items'      => $items,
            ];
        }

        // บิลเดือนนี้ที่ไฟล์ไม่ได้พูดถึง = คงไว้ตามเดิม แต่บอกให้รู้
        $ready_bills = array_flip(array_column($ready, 'bill_id'));
        $untouched   = [];
        foreach ($bills as $room_id => $room_bills) {
            if (! isset($seen[$room_id]) && ! isset($ready_bills[$room_bills->first()->id])) {
                $untouched[] = $room_name[$room_id];
            }
        }

        $preview = [];
        foreach (array_slice($ready, 0, 15) as $r) {
            $preview[] = ['line' => $r['line'], 'room' => $r['room'], 'old_total' => $r['old_total'], 'total' => $r['total'], 'items' => count($r['items'])];
        }

        return [
            'ready'      => $ready,
            'key'        => $key,
            'label'      => $cfg['label'],
            'file'       => $cfg['file'],
            'sheet'      => $sheet_title,
            'period'     => $period,
            'bill_count' => count($ready),
            'old_total'  => array_sum(array_column($ready, 'old_total')),
            'new_total'  => array_sum(array_column($ready, 'total')),
            'to_overdue' => count(array_filter($ready, fn ($r) => $r['old_status'] != self::STATUS_OVERDUE)),
            'skipped'    => $skipped,
            'warnings'   => $warnings,
            'untouched'  => $untouched,
            'preview'    => $preview,
        ];
    }
}
