<?php

namespace App\Http\Controllers;

use App\Models\RentBill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * นำเข้าเงินประกันห้อง (ยกมา ณ เดือน 8/2026) ของ 7 สาขา จากไฟล์ Excel ที่วางไว้ใน public/import-excel/บิลค่าประกัน
 * (ปุ่มอยู่ที่หน้า branch/add สาขาละ 1 ปุ่ม อ่านไฟล์จากโฟลเดอร์ตรง ๆ ไม่ต้องอัปโหลด)
 *
 * ไฟล์ทุกสาขาหน้าตาเดียวกัน: คอลัมน์ A = ห้อง, B = เงินประกัน หัวตารางแถว 3 ข้อมูลเริ่มแถว 5
 * เงินประกันในไฟล์คือเงินที่เก็บไปแล้ว จึงสร้างให้ครบชุดเหมือนผู้เช่าที่จ่ายค่าประกันผ่านระบบ
 *   - บิลค่าประกันห้อง (ref_type_id 2) สถานะ ชำระเงิน
 *   - ใบเสร็จค่าประกันห้อง เงินสด วันที่ = วันเข้าพัก (clear_balances = 1 ไม่ไปรวมในยอดเคลียร์รอบปัจจุบัน)
 *   - ยอดเงินประกันในสัญญา (contracts.security_deposit) ถ้ายังว่างอยู่
 * ห้องที่ผู้เช่ามีบิลค่าประกันอยู่แล้วจะข้าม จึงกดซ้ำได้โดยไม่เกิดบิลซ้ำ
 *
 * ทำงาน 2 ขั้นเหมือนตัวนำเข้าอื่น: preview() ดูผลก่อน แล้ว store() เขียนจริงใน transaction เดียว
 */
class BranchDepositImportController extends Controller
{
    private const FOLDER = 'import-excel/บิลค่าประกัน';
    private const MONTH  = 8;
    private const YEAR   = 2026;

    /** คำที่ต้องเจอในหัวรายงานของชีต กันหยิบไฟล์ผิดเดือน */
    private const PERIOD_KEYWORD = 'สิงหาคม';

    private const HEADER_ROW = 3;
    private const FIRST_ROW  = 5;
    private const COL_ROOM    = 0;
    private const COL_DEPOSIT = 1;

    /** ชื่อรายการเงินประกันที่ระบบใช้ทั้งในใบแจ้งหนี้และใบเสร็จ */
    private const DEPOSIT_TITLE = 'เงินประกันห้อง';

    /** 2 = ชำระเงิน(โดยพนักงาน) สถานะเดียวกับที่ RoomController::insert_receipt ตั้งให้บิล/ใบเสร็จค่าประกัน */
    private const STATUS_PAID = 2;

    /**
     * ตั้งค่ารายสาขา
     *   digit_building เลขห้องในไฟล์เป็น 4 หลัก หลักแรกคือตึก (1101 = A101, 2101 = B101)
     *   alias          ชื่อในไฟล์ => ชื่อห้องในระบบ
     */
    private const BRANCHES = [
        'charoenjai' => [
            'label'          => 'เจริญใจ',
            'file'           => 'เจริญใจ.xlsx',
            'branch_id'      => 1,
            'digit_building' => true,
        ],
        'tamru' => [
            'label'     => 'ตำหรุ',
            'file'      => 'ตำหรุ.xlsx',
            'branch_id' => 33,
            // ชื่อห้องในตาราง rooms ของสาขานี้พิมพ์ตกหล่น
            'alias'     => [
                'A309'  => 'A09',
                'C109'  => 'C09',
                'C311'  => 'C3111',
                'C411'  => 'C4111',
                'C511'  => 'C5111',
                'C513'  => 'C13',
                'C611'  => 'C6111',
                'D4603' => 'D603',
                'D4611' => 'D46111',
            ],
        ],
        'huachiew' => [
            'label'     => 'หัวเฉียว',
            'file'      => 'หัวเฉียว.xlsx',   // 2 ชีต: ตึก 1,2 กับ ตึก 3,4
            'branch_id' => 39,
        ],
        'praeksa' => [
            'label'          => 'แพรกษา',
            'file'           => 'แพรกษา.xlsx',
            'branch_id'      => 40,
            'digit_building' => true,
        ],
        'srinakarin' => [
            'label'          => 'ศรีนครินทร์',
            'file'           => 'ศรีนครินทร์.xlsx',
            'branch_id'      => 41,
            'digit_building' => true,
        ],
        'rewat' => [
            'label'     => 'เรวัติ',
            'file'      => 'เรวัติ.xlsx',
            'branch_id' => 42,
        ],
        'kingkaew' => [
            'label'     => 'กิ่งแก้ว',
            'file'      => 'กิ่งแก้ว.xlsx',
            'branch_id' => 43,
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
     * ขั้นที่ 1 - อ่านไฟล์ จับคู่ห้อง/ผู้เช่า แล้วส่งผลกลับไปให้ยืนยัน (ยังไม่เขียน DB)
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
        unset($result['ready']);   // แถวเต็มไม่ต้องส่งกลับ หน้าเว็บใช้แค่ตัวเลขสรุป

        return response()->json(['status' => true] + $result);
    }

    /**
     * ขั้นที่ 2 - สร้างบิล + ใบเสร็จค่าประกันจริง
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
            return response()->json(['status' => false, 'message' => 'ไม่มีห้องที่นำเข้าได้'], 422);
        }

        $user_id   = Auth::id() ?: 1;
        $month_txt = str_pad(self::MONTH, 2, '0', STR_PAD_LEFT);
        $counter   = ['bills' => 0, 'receipts' => 0, 'contracts' => 0];
        $created   = ['rent_bills' => [], 'receipts' => [], 'income_expenses' => [], 'contracts' => []];

        DB::beginTransaction();
        try {
            // ออกเลขเอกสารแบบเดียวกับ BillImportController: อ่านเลขล่าสุดของ prefix ครั้งเดียวแล้วนับต่อ
            $inv_prefix = 'INV'.self::YEAR.$month_txt;
            $inv_seq    = RentBill::maxInvoiceSequence($inv_prefix);

            $re_prefix = 'RE'.date('Ym');
            $re_seq    = $this->max_receipt_sequence($re_prefix);

            foreach ($analysis['ready'] as $r) {
                $inv_seq++;
                $bill_id = DB::table('rent_bills')->insertGetId([
                    'invoice_number'       => $inv_prefix.str_pad($inv_seq, 6, '0', STR_PAD_LEFT),
                    'ref_room_id'          => $r['room_id'],
                    'ref_contract_id'      => $r['contract_id'],
                    'ref_room_for_rent_id' => $r['rfr_id'],
                    'electricity_unit'     => 0,
                    'electricity_amount'   => 0,
                    'water_unit'           => 0,
                    'water_amount'         => 0,
                    'total'                => $r['deposit'],
                    'month'                => self::MONTH,
                    'year'                 => self::YEAR,
                    'ref_status_id'        => self::STATUS_PAID,
                    'ref_type_id'          => 2, // 2 = ค่าประกันห้อง
                    'ref_user_id'          => $user_id,
                    'created_at'           => now(),
                    'updated_at'           => now(),
                ]);
                $created['rent_bills'][] = $bill_id;
                $counter['bills']++;

                DB::table('payment_lists')->insert([
                    'title'          => self::DEPOSIT_TITLE,
                    'price'          => $r['deposit'],
                    'ref_payment_id' => $bill_id,
                    'document_type'  => 1, // 1 = ใบแจ้งหนี้
                    'paid'           => 1, // ออกใบเสร็จให้พร้อมกันในรอบนี้แล้ว
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                $re_seq++;
                $amount_txt = number_format($r['deposit']);
                $receipt_id = DB::table('receipts')->insertGetId([
                    'receipt_number'             => $re_prefix.str_pad($re_seq, 6, '0', STR_PAD_LEFT),
                    'ref_room_id'                => $r['room_id'],
                    'ref_rent_bill_id'           => $bill_id,
                    'ref_contract_id'            => $r['contract_id'],
                    'ref_renter_id'              => $r['renter_id'],
                    'payment_format'             => 1,
                    'payment_channel'            => 1, // 1 = เงินสด
                    'payment_date'               => $r['payment_date'],
                    'evidence_of_money_transfer' => '',
                    'amount'                     => $r['deposit'],
                    'ref_status_id'              => self::STATUS_PAID,
                    'ref_type_id'                => 2, // 2 = ค่าประกันห้อง
                    'clear_balances'             => 1, // เงินเก่า ไม่ต้องไปรวมในยอดเคลียร์รอบปัจจุบัน
                    'remark'                     => "ประกัน $amount_txt บาท ยอดจ่ายสุทธิ ณ ปัจจุบัน $amount_txt บาท ค้างจ่าย 0 บาท",
                    'ref_user_id'                => $user_id,
                    'created_at'                 => now(),
                    'updated_at'                 => now(),
                ]);
                $created['receipts'][] = $receipt_id;
                $counter['receipts']++;

                DB::table('payment_lists')->insert([
                    'title'          => self::DEPOSIT_TITLE,
                    'price'          => $r['deposit'],
                    'ref_payment_id' => $receipt_id,
                    'document_type'  => 2, // 2 = ใบเสร็จ
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                // ใบเสร็จค่าประกันต้องมีรายรับด้วย (เหมือนชำระค่าประกันหน้าระบบ)
                $created['income_expenses'][] = $this->insert_deposit_income($receipt_id, $r['room_id'], $r['renter_id'], self::BRANCHES[$key]['branch_id'], $user_id, $r['payment_date']);

                if ($r['set_contract']) {
                    DB::table('contracts')->where('id', $r['contract_id'])->update([
                        'security_deposit' => $r['deposit'],
                        'updated_at'       => now(),
                    ]);
                    $created['contracts'][] = $r['contract_id'];
                    $counter['contracts']++;
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'นำเข้าไม่สำเร็จ ยกเลิกการเปลี่ยนแปลงทั้งหมดแล้ว<br><small>'.$e->getMessage().'</small>',
            ], 500);
        }

        // จดเลข id ที่สร้างในรอบนี้ไว้ เผื่อต้องย้อน (สัญญาในรายการนี้เดิมยอดเงินประกันว่าง)
        $log = 'deposit-import-log/'.$key.'-'.date('Ymd-His').'.json';
        Storage::put($log, json_encode($created));

        return response()->json([
            'status'  => true,
            'label'   => $analysis['label'],
            'counter' => $counter,
            'total'   => $analysis['total'],
            'skipped' => $analysis['skipped'],
            'log'     => 'storage/app/'.$log,
        ]);
    }

    // ---------------------------------------------------------------- helpers

    /** อ่านทุกชีตของไฟล์ (หัวเฉียวแยกตึกคนละชีต) คืน [[ชื่อชีต, แถวทั้งหมด], ...] */
    private function read_sheets($cfg)
    {
        $path = public_path(self::FOLDER.'/'.$cfg['file']);
        if (! is_file($path)) {
            throw new \RuntimeException('ไม่พบไฟล์ '.$cfg['file'].' ในโฟลเดอร์ public/'.self::FOLDER);
        }

        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);

        $sheets = [];
        foreach ($reader->load($path)->getAllSheets() as $sheet) {
            $rows  = $sheet->toArray(null, true, false, false);
            $title = trim($sheet->getTitle());

            if ($this->clean($rows[self::HEADER_ROW - 1][self::COL_ROOM] ?? '') !== 'ห้อง'
                || mb_strpos($this->clean($rows[self::HEADER_ROW - 1][self::COL_DEPOSIT] ?? ''), 'เงินประกัน') !== 0) {
                throw new \RuntimeException('หัวตารางของไฟล์ '.$cfg['file'].' ชีต "'.$title.'" ไม่ใช่ ห้อง / เงินประกัน ที่แถว '.self::HEADER_ROW.' (รูปแบบไฟล์เปลี่ยน)');
            }

            $head = '';
            foreach (array_slice($rows, 0, self::HEADER_ROW) as $row) {
                $head .= ' '.implode(' ', array_map(fn ($v) => $this->clean($v), $row));
            }
            if (mb_strpos($head, self::PERIOD_KEYWORD) === false) {
                throw new \RuntimeException('หัวรายงานของไฟล์ '.$cfg['file'].' ชีต "'.$title.'" ไม่ใช่เดือน'.self::PERIOD_KEYWORD);
            }

            $sheets[] = [$title, $rows];
        }

        return $sheets;
    }

    private function clean($v)
    {
        return trim(preg_replace('/\s+/u', ' ', (string) $v));
    }

    /** ตัวเลขในไฟล์อาจมี comma / ช่องว่าง ติดมา -> แปลงเป็น float (ว่าง หรือ "-" = 0) */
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

    private function max_receipt_sequence($prefix)
    {
        $latest = DB::table('receipts')
            ->where('receipt_number', 'like', $prefix.'%')
            ->orderByRaw('CAST(SUBSTRING(receipt_number, -6) AS UNSIGNED) DESC')
            ->value('receipt_number');

        return $latest ? (int) substr($latest, -6) : 0;
    }

    /**
     * หาห้องของแถวนี้ คืน [ห้อง|null, กำกวม?]
     * ถ้ามีห้องเข้าข่ายหลายห้อง (ชื่อซ้ำ / ห้องที่สร้างซ้อนภายหลัง) เลือกห้องที่มีผู้เช่า
     */
    private function resolve_room($value, $cfg, $by_name, $by_code, $tenants)
    {
        if (isset($cfg['alias'][$value])) {
            $candidates = $by_name[$cfg['alias'][$value]] ?? [];
        } else {
            $name = $value;
            if (! empty($cfg['digit_building']) && preg_match('/^([1-9])(\d{3})$/', $value, $m)) {
                $name = chr(64 + (int) $m[1]).$m[2];
            }

            $candidates = $by_name[$name] ?? [];
            $code       = $this->room_code($name);
            if ($code !== null) {
                foreach ($by_code[$code] ?? [] as $room) {
                    $candidates[$room->id] = $room;
                }
            }
        }

        $candidates  = array_values($candidates);   // key เป็น room id อยู่แล้ว จึงไม่ซ้ำ
        $with_tenant = array_values(array_filter($candidates, fn ($room) => isset($tenants[$room->id])));

        if (count($with_tenant) === 1) {
            return [$with_tenant[0], false];
        }
        if (count($with_tenant) > 1) {
            return [null, true];
        }

        return [$candidates[0] ?? null, false];
    }

    /**
     * อ่านไฟล์ของสาขา แล้วแยกแต่ละแถวเป็น พร้อมนำเข้า / ข้าม / เตือน
     * ใช้ทั้งตอน preview และตอน store เพื่อให้สิ่งที่ผู้ใช้ยืนยันกับสิ่งที่บันทึกจริงมาจากตรรกะเดียวกัน
     */
    private function analyse($key)
    {
        $cfg    = self::BRANCHES[$key];
        $sheets = $this->read_sheets($cfg);

        $period     = str_pad(self::MONTH, 2, '0', STR_PAD_LEFT).'/'.self::YEAR;
        $period_end = date('Y-m-t', mktime(0, 0, 0, self::MONTH, 1, self::YEAR));

        $rooms = DB::table('rooms')
            ->join('floors', 'floors.id', '=', 'rooms.ref_floor_id')
            ->join('buildings', 'buildings.id', '=', 'floors.ref_building_id')
            ->where('buildings.ref_branch_id', $cfg['branch_id'])
            ->whereNull('rooms.deleted_at') // ข้ามห้องที่ถูกลบแล้ว
            ->select('rooms.id', 'rooms.name')
            ->get();

        $by_name = $by_code = [];
        foreach ($rooms as $room) {
            $by_name[$room->name][$room->id] = $room;
            if (($code = $this->room_code($room->name)) !== null) {
                $by_code[$code][$room->id] = $room;
            }
        }
        $room_ids = $rooms->pluck('id')->all() ?: [0];

        // ผู้เช่าปัจจุบันของแต่ละห้อง = รอบการเข้าพัก (occupancy_id) ล่าสุดของห้อง
        // ห้องที่เช่าร่วมกันหลายคนมีหลายแถวใน occupancy เดียวกัน ผูกบิลกับคนแรก
        $tenants = [];
        $rfrs    = DB::table('room_for_rents')
            ->where('ref_branch_id', $cfg['branch_id'])
            ->where('is_advance_booking', 0)
            ->orderBy('id')
            ->get();
        foreach ($rfrs->groupBy('ref_room_id') as $room_id => $list) {
            $occupancy = $list->last()->occupancy_id;
            $same      = $list->where('occupancy_id', $occupancy)->values();

            $tenants[$room_id] = ['rfr' => $same->first(), 'rfr_ids' => $same->pluck('id')->all()];
        }

        $contracts = DB::table('contracts')->whereIn('ref_room_id', $room_ids)->orderBy('id')->get()->groupBy('ref_room_id');

        // บิลค่าประกันที่มีอยู่แล้ว (มีแล้วไม่สร้างซ้ำ ไม่ว่าจะเป็นเดือนไหน)
        $exist_deposit = DB::table('rent_bills')
            ->where('ref_type_id', 2)
            ->whereIn('ref_room_id', $room_ids)
            ->pluck('ref_room_for_rent_id')->flip();

        $ready = $skipped = $warnings = [];
        $seen  = [];
        $rows_with_deposit = 0;
        $file_total        = 0;

        foreach ($sheets as [$sheet_title, $rows]) {
            $where = count($sheets) > 1 ? $sheet_title.' ' : '';

            foreach (array_slice($rows, self::FIRST_ROW - 1, null, true) as $i => $row) {
                $line    = $where.'แถว '.($i + 1);   // เลขแถวตามที่เห็นใน Excel
                $value   = $this->clean($row[self::COL_ROOM] ?? '');
                $deposit = $this->to_number($row[self::COL_DEPOSIT] ?? '');

                if ($value === '' || $value === 'รวม' || mb_strpos($value, 'ตึก') === 0) {
                    continue;   // แถวว่าง แถวรวมยอดท้ายตาราง หรือแถวคั่นตึก
                }
                if ($deposit <= 0) {
                    continue;   // ห้องว่าง / ห้องที่ไม่ได้เก็บเงินประกัน
                }
                $rows_with_deposit++;
                $file_total += $deposit;

                [$room, $ambiguous] = $this->resolve_room($value, $cfg, $by_name, $by_code, $tenants);
                $amount = ' (เงินประกันในไฟล์ '.number_format($deposit).')';

                if (! $room) {
                    $skipped[] = ['line' => $line, 'value' => $value, 'reason' => ($ambiguous ? 'ชื่อห้องนี้ตรงกับหลายห้องในสาขา' : 'ไม่พบห้องนี้ในสาขา').$amount];
                    continue;
                }
                if (isset($seen[$room->id])) {
                    $skipped[] = ['line' => $line, 'value' => $value, 'reason' => 'ห้อง '.$room->name.' ซ้ำกับ'.$seen[$room->id].$amount];
                    continue;
                }
                $seen[$room->id] = $line;

                $tenant = $tenants[$room->id] ?? null;
                if (! $tenant) {
                    $skipped[] = ['line' => $line, 'value' => $room->name, 'reason' => 'ห้องนี้ยังไม่มีผู้เช่าในระบบ'.$amount];
                    continue;
                }
                $rfr = $tenant['rfr'];

                if (array_filter($tenant['rfr_ids'], fn ($id) => isset($exist_deposit[$id]))) {
                    $skipped[] = ['line' => $line, 'value' => $room->name, 'reason' => 'ผู้เช่ารายนี้มีบิลค่าประกันอยู่แล้ว'.$amount];
                    continue;
                }
                // ยอดในไฟล์เป็นของผู้เช่า ณ สิ้นเดือน 8 ถ้าผู้เช่าปัจจุบันเข้าพักหลังจากนั้น = คนละคนกัน
                if ($rfr->date_stay && $rfr->date_stay > $period_end) {
                    $skipped[] = ['line' => $line, 'value' => $room->name, 'reason' => 'ผู้เช่าปัจจุบันเข้าพัก '.date('d/m/Y', strtotime($rfr->date_stay))." หลังเดือน $period".$amount];
                    continue;
                }

                // สัญญาของผู้เช่ารายนี้ในรอบการเข้าพักเดียวกัน
                $contract = collect($contracts[$room->id] ?? [])
                    ->where('occupancy_id', $rfr->occupancy_id)
                    ->where('ref_renter_id', $rfr->ref_renter_id)
                    ->last();
                if (! $contract) {
                    $skipped[] = ['line' => $line, 'value' => $room->name, 'reason' => 'ผู้เช่ารายนี้ยังไม่มีสัญญาเช่าในระบบ'.$amount];
                    continue;
                }

                $old_deposit  = (float) $contract->security_deposit;
                $set_contract = $old_deposit == 0;
                if (! $set_contract && $old_deposit != $deposit) {
                    $warnings[] = [
                        'line'  => $line,
                        'value' => $room->name,
                        'note'  => 'ยอดเงินประกันในสัญญาเดิม '.number_format($old_deposit).' ไม่ตรงกับไฟล์ '.number_format($deposit).' — สร้างบิลตามไฟล์ ไม่แก้ยอดในสัญญา',
                    ];
                }

                $ready[] = [
                    'line'         => $line,
                    'room'         => $room->name,
                    'room_id'      => $room->id,
                    'rfr_id'       => $rfr->id,
                    'renter_id'    => $rfr->ref_renter_id,
                    'contract_id'  => $contract->id,
                    'deposit'      => $deposit,
                    'payment_date' => $rfr->date_stay ?: $period_end,
                    'set_contract' => $set_contract,
                ];
            }
        }

        return [
            'ready'             => $ready,
            'key'               => $key,
            'label'             => $cfg['label'],
            'file'              => $cfg['file'],
            'period'            => $period,
            'rows_with_deposit' => $rows_with_deposit,
            'file_total'        => $file_total,
            'count'             => count($ready),
            'total'             => array_sum(array_column($ready, 'deposit')),
            'contract_count'    => count(array_filter($ready, fn ($r) => $r['set_contract'])),
            'skipped'           => $skipped,
            'warnings'          => $warnings,
        ];
    }
}
