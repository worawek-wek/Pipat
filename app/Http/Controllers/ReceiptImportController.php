<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * นำเข้าใบเสร็จค่าเช่าห้องจากไฟล์ Excel "สถานะห้อง" (ภาพรวมบิลค่าเช่ารายเดือน)
 *
 * ทำงาน 2 ขั้นเหมือน BillImportController
 *   1) preview() - จับคู่ห้องกับบิลค่าเช่าของเดือนนั้น ตรวจยอด แล้วส่งผลกลับไปให้ยืนยัน
 *   2) store()   - สร้างใบเสร็จจริงใน transaction เดียว
 *
 * โครงไฟล์ 1 ห้องอาจกินหลายแถว
 *   - แถวหลัก (มีชื่อห้อง)              = ยอดเต็มของบิล + สถานะ
 *   - แถวย่อย "แบ่งจ่าย #n"             = การชำระ 1 ครั้ง (1 ใบเสร็จ)
 *   - แถวย่อย "ยอดค้างชำระ"             = ส่วนที่ยังไม่ได้จ่าย (ไม่สร้างใบเสร็จ)
 *   ถ้าแถวหลักไม่มีแถวย่อยแต่มีเลขที่ใบเสร็จ = จ่ายครั้งเดียวเต็มจำนวน
 *
 * เลขที่ใบเสร็จในไฟล์ (RC...) เป็นของระบบเดิม ไม่ได้นำมาใช้ ระบบออกเลข RE... ของตัวเองต่อจากเลขล่าสุด
 */
class ReceiptImportController extends Controller
{
    /** ตำแหน่งคอลัมน์ (index เริ่มที่ 0) */
    private const COL = [
        'room'    => 0,   // ห้อง
        'tag'     => 1,   // ยอดเต็ม / แบ่งจ่าย #n / ยอดค้างชำระ
        'status'  => 2,   // สถานะ (ชำระแล้ว / ค้างชำระ)
        'renter'  => 3,   // ผู้เช่า
        'invoice' => 4,   // เลขที่ใบแจ้งหนี้ (ของระบบเดิม)
        'receipt' => 5,   // เลขที่ใบเสร็จ (ของระบบเดิม)
        'date'    => 6,   // วันที่ชำระ
        'channel' => 7,   // ช่องทาง
        'by'      => 8,   // รับชำระโดย
        'total'   => 15,  // รวม (แถวหลัก = ยอดเต็ม, แถวย่อย = ยอดที่จ่ายครั้งนั้น)
    ];

    private const STATUS_PAID = 'ชำระแล้ว';

    /** ช่อง "สถานะ" ในไฟล์ -> ref_status_id ของ rent_bills ; นอกเหนือจากนี้ = 3 (บิลไม่สมบูรณ์) */
    private const STATUS_MAP = [
        'ชำระแล้ว'  => 5, // ชำระเงิน
        'ค้างชำระ'  => 7, // ค้างชำระ
    ];

    private const THAI_MONTHS = [
        'มกราคม' => 1, 'กุมภาพันธ์' => 2, 'มีนาคม' => 3, 'เมษายน' => 4,
        'พฤษภาคม' => 5, 'มิถุนายน' => 6, 'กรกฎาคม' => 7, 'สิงหาคม' => 8,
        'กันยายน' => 9, 'ตุลาคม' => 10, 'พฤศจิกายน' => 11, 'ธันวาคม' => 12,
    ];

    /**
     * ไฟล์ "สถานะห้อง" ของทุกเดือนหน้าตาเหมือนกันหมด หน้าเดียวรับได้ทั้งหมด
     * พารามิเตอร์ month ใช้แค่โชว์ชื่อไฟล์บนหัวหน้าจอให้ตรงกับปุ่มที่กดมา
     * (เดือน/ปีของรอบบิลจริงยังอ่านจากหัวรายงานในไฟล์)
     */
    public function index($month = null)
    {
        $data['page_url']   = 'bill';
        $data['branches']   = Branch::orderBy('id')->get();
        $data['file_label'] = 'สถานะห้อง เดือน '.((int) $month ?: date('n')).'.xlsx';

        return view('bill/receipt-import', $data);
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

        $token = $request->file('file')->store('receipt-import');

        try {
            $rows = $this->read_rows($token);
        } catch (\Throwable $e) {
            Storage::delete($token);

            return response()->json(['status' => false, 'message' => 'อ่านไฟล์ไม่สำเร็จ: '.$e->getMessage()], 422);
        }

        $header_row = $request->filled('header_row')
            ? (int) $request->header_row - 1
            : $this->detect_header_row($rows);

        $period = $this->detect_period($rows);
        $month  = (int) ($request->month ?: $period['month']);
        $year   = (int) ($request->year ?: $period['year']);

        $result = $this->analyse($rows, $header_row, (int) $request->ref_branch_id, $month, $year);
        unset($result['ready']);

        return response()->json([
            'status'     => true,
            'token'      => $token,
            'header_row' => $header_row + 1,
            'month'      => $month,
            'year'       => $year,
            'title'      => $this->clean($rows[1][0] ?? $rows[0][0] ?? ''),
        ] + $result);
    }

    /**
     * ขั้นที่ 2 - สร้างใบเสร็จจริง
     */
    public function store(Request $request)
    {
        $request->validate([
            'token'         => 'required|string',
            'ref_branch_id' => 'required|integer|exists:branchs,id',
            'header_row'    => 'required|integer|min:1',
            'month'         => 'required|integer|min:1|max:12',
            'year'          => 'required|integer|min:2000|max:2100',
        ]);

        if (! Storage::exists($request->token)) {
            return response()->json(['status' => false, 'message' => 'ไฟล์หมดอายุแล้ว กรุณาอัปโหลดใหม่'], 422);
        }

        $branch_id = (int) $request->ref_branch_id;
        $month     = (int) $request->month;
        $year      = (int) $request->year;

        $rows     = $this->read_rows($request->token);
        $analysis = $this->analyse($rows, (int) $request->header_row - 1, $branch_id, $month, $year);

        if (empty($analysis['ready'])) {
            return response()->json(['status' => false, 'message' => 'ไม่มีแถวที่นำเข้าได้'], 422);
        }

        $user_id = Auth::id() ?: 1;
        $counter = ['receipts' => 0, 'items' => 0, 'fines_removed' => 0,
                    'status_5' => 0, 'status_7' => 0, 'status_3' => 0, 'receipt_skipped' => 0];

        DB::beginTransaction();
        try {
            $re_prefix = 'RE'.date('Ym');
            $re_seq    = $this->max_receipt_sequence($re_prefix);

            foreach ($analysis['ready'] as $g) {
                // ค่าปรับที่ระบบคิดให้อัตโนมัติเกิดจากบิลถูกบันทึกย้อนหลัง ของจริงจ่ายตรงเวลาไม่มีค่าปรับ
                // ตัดออกเฉพาะตอนที่ออกใบเสร็จให้จริง ไม่งั้นยอดใบเสร็จจะไม่ตรงกับที่เก็บเงินได้
                if ($g['create_receipts'] && $g['status'] == 5 && $g['fine_ids']) {
                    DB::table('payment_lists')->whereIn('id', $g['fine_ids'])->delete();
                    $counter['fines_removed'] += count($g['fine_ids']);
                }

                foreach ($g['create_receipts'] ? $g['pays'] : [] as $p) {
                    $re_seq++;

                    $receipt_id = DB::table('receipts')->insertGetId([
                        'receipt_number'             => $re_prefix.str_pad($re_seq, 6, '0', STR_PAD_LEFT),
                        'ref_room_id'                => $g['room']['id'],
                        'ref_rent_bill_id'           => $g['bill']->id,
                        'ref_contract_id'            => $g['bill']->ref_contract_id,
                        'ref_renter_id'              => $g['renter_id'],
                        'payment_format'             => $p['full'] ? 1 : 2, // 1 = เต็มจำนวน, 2 = แบ่งจ่าย
                        'payment_channel'            => $p['channel'],      // 1 = เงินสด, 2 = โอนเงิน, 3 = หักจากเงินประกัน
                        'ref_bank_id'                => $p['bank_id'],
                        'payment_date'               => $p['date'],
                        'evidence_of_money_transfer' => '',
                        'amount'                     => $p['amount'],
                        'ref_status_id'              => 5, // 5 = ชำระเงิน
                        'ref_type_id'                => 1, // 1 = ค่าเช่ารายเดือน
                        'clear_balances'             => 1, // เงินที่เก็บไปแล้ว ไม่ต้องไปรวมในยอดเคลียร์รอบปัจจุบัน
                        'ref_user_id'                => $user_id,
                        'created_at'                 => now(),
                        'updated_at'                 => now(),
                    ]);
                    $counter['receipts']++;

                    foreach ($p['items'] as $item) {
                        DB::table('payment_lists')->insert([
                            'title'               => $item['title'],
                            'unit'                => $item['unit'],
                            'price'               => $item['price'],
                            'discount'            => $item['discount'],
                            'fine'                => $item['fine'],
                            'installment_payment' => $item['installment'],
                            'ref_payment_id'      => $receipt_id,
                            'document_type'       => 2, // 2 = ใบเสร็จ
                            'created_at'          => now(),
                            'updated_at'          => now(),
                        ]);
                        $counter['items']++;
                    }

                    DB::table('income_expenses')->insert([
                        'type'            => 1, // 1 = รายรับ
                        'label'           => 'ใบเสร็จค่าเช่าห้อง',
                        'amount'          => 0, // หน้ารายรับ-รายจ่ายอ่านยอดจากใบเสร็จ (receipt->total_amount)
                        'date'            => $p['date'],
                        'time'            => '00:00:00',
                        'name'            => $g['renter_name'],
                        'address'         => $g['renter_address'],
                        'id_card_number'  => $g['renter_id_card'],
                        'phone'           => $g['renter_phone'],
                        'ref_category_id' => 1,
                        'ref_room_id'     => $g['room']['id'],
                        'ref_receipt_id'  => $receipt_id,
                        'ref_branch_id'   => $branch_id,
                        'ref_user_id'     => $user_id,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }

                if ($g['create_receipts'] && $g['status'] == 5) {
                    DB::table('payment_lists')
                        ->where('ref_payment_id', $g['bill']->id)->where('document_type', 1)
                        ->update(['paid' => 1, 'updated_at' => now()]);
                }
                if (! $g['create_receipts'] && $g['pays']) {
                    $counter['receipt_skipped']++;   // บิลใบนี้มีใบเสร็จอยู่แล้ว อัปเดตแค่สถานะ
                }
                $counter['status_'.$g['status']]++;

                // งานหลักของขั้นนี้คือ "อัปเดตสถานะบิลตามช่องสถานะในไฟล์"
                // ส่วนยอดรวม/ช่องทางชำระแตะเฉพาะตอนที่ออกใบเสร็จให้ในรอบนี้
                $update = ['ref_status_id' => $g['status'], 'updated_at' => now()];

                if ($g['create_receipts']) {
                    $update['total'] = $g['status'] == 5 ? $g['bill_total_after_fine'] : $g['bill_total'];
                    if ($g['pays']) {
                        $update['payment_channel'] = (string) $g['pays'][0]['channel'];
                    }
                }

                DB::table('rent_bills')->where('id', $g['bill']->id)->update($update);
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

    private function purge_stale_uploads()
    {
        foreach (Storage::files('receipt-import') as $file) {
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

    private function to_number($v)
    {
        $v = str_replace([',', ' ', "\xC2\xA0"], '', (string) $v);

        return is_numeric($v) ? (float) $v : 0.0;
    }

    /** d/m/Y (รับทั้ง ค.ศ. และ พ.ศ.) -> Y-m-d ; คืน null ถ้าอ่านไม่ได้ */
    private function to_date($v)
    {
        $v = $this->clean($v);
        if ($v === '') {
            return null;
        }
        if (preg_match('#^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$#', $v, $m)) {
            $y = (int) $m[3];
            if ($y > 2400) {
                $y -= 543;
            }

            return sprintf('%04d-%02d-%02d', $y, $m[2], $m[1]);
        }
        if (preg_match('#^(\d{4})-(\d{2})-(\d{2})#', $v, $m)) {
            return "$m[1]-$m[2]-$m[3]";
        }

        return null;
    }

    /** หาแถวหัวตาราง: แถวแรกที่ช่องแรกเป็น "ห้อง" และมีคำว่า สถานะ อยู่ในแถวเดียวกัน */
    private function detect_header_row($rows)
    {
        foreach (array_slice($rows, 0, 20, true) as $i => $row) {
            if ($this->clean($row[0] ?? '') !== 'ห้อง') {
                continue;
            }
            foreach ($row as $cell) {
                if ($this->clean($cell) === 'สถานะ') {
                    return $i;
                }
            }
        }

        return 4;
    }

    /** อ่านเดือน/ปีจากหัวรายงาน เช่น "ภาพรวมบิลค่าเช่าเดือน กรกฎาคม/2026" */
    private function detect_period($rows)
    {
        foreach (array_slice($rows, 0, 10) as $row) {
            foreach ($row as $cell) {
                $text = $this->clean($cell);
                if ($text === '') {
                    continue;
                }
                foreach (self::THAI_MONTHS as $name => $num) {
                    if (mb_strpos($text, $name) === false) {
                        continue;
                    }
                    preg_match('/(\d{4})/', $text, $m);
                    $y = isset($m[1]) ? (int) $m[1] : (int) date('Y');

                    return ['month' => $num, 'year' => $y > 2400 ? $y - 543 : $y];
                }
            }
        }

        return ['month' => (int) date('n'), 'year' => (int) date('Y')];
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
     * แยกไฟล์เป็นกลุ่ม 1 กลุ่ม = 1 ห้อง พร้อมรายการชำระของห้องนั้น
     * (แยกออกมาจาก analyse เพื่อให้อ่านง่าย เพราะรูปแบบไฟล์เป็นแถวหลัก + แถวย่อย)
     */
    private function group_rows($rows, $header_row)
    {
        $groups = [];
        $k      = -1;

        foreach (array_slice($rows, $header_row + 1, null, true) as $i => $row) {
            $room = $this->clean($row[self::COL['room']] ?? '');
            $tag  = $this->clean($row[self::COL['tag']] ?? '');

            if (in_array($room, ['รวม', 'สรุป'], true)) {
                break;   // แถวสรุปท้ายตาราง
            }

            if ($room !== '') {
                // ตัดอักขระที่มองไม่เห็นหน้าชื่อห้อง (เช่นพินทุ์ ฺ ที่ติดมาจากการพิมพ์ผิด)
                $groups[] = [
                    'line'   => $i + 1,
                    'raw'    => $room,
                    'name'   => mb_strtoupper(preg_replace('/^[\x{0E3A}\x{0E4D}\x{200B}\s]+/u', '', $room)),
                    'status' => $this->clean($row[self::COL['status']] ?? ''),
                    'total'  => $this->to_number($row[self::COL['total']] ?? 0),
                    'pays'   => [],
                    'unpaid' => null,
                ];
                $k = count($groups) - 1;

                // แถวหลักที่ไม่มีแถวย่อย: ถ้ามีเลขที่ใบเสร็จ = จ่ายครั้งเดียวเต็มจำนวน
                if ($tag === '' && $this->clean($row[self::COL['receipt']] ?? '') !== '') {
                    $groups[$k]['pays'][] = $this->read_payment($row);
                }
                continue;
            }

            if ($k < 0) {
                continue;
            }
            if (mb_strpos($tag, 'แบ่งจ่าย') === 0) {
                $groups[$k]['pays'][] = $this->read_payment($row);
            } elseif ($tag === 'ยอดค้างชำระ') {
                $groups[$k]['unpaid'] = $this->to_number($row[self::COL['total']] ?? 0);
            }
        }

        return $groups;
    }

    private function read_payment($row)
    {
        return [
            'no'      => $this->clean($row[self::COL['receipt']] ?? ''),
            'date'    => $this->to_date($row[self::COL['date']] ?? ''),
            'channel' => $this->clean($row[self::COL['channel']] ?? ''),
            'by'      => $this->clean($row[self::COL['by']] ?? ''),
            'amount'  => $this->to_number($row[self::COL['total']] ?? 0),
        ];
    }

    /**
     * ตรวจทุกกลุ่มเทียบกับบิลในระบบ แล้วแยกเป็น พร้อมนำเข้า / ข้าม / เตือน
     * ใช้ทั้งตอน preview และตอน store เพื่อให้สิ่งที่ผู้ใช้ยืนยันกับสิ่งที่บันทึกจริงมาจากตรรกะเดียวกัน
     */
    private function analyse($rows, $header_row, $branch_id, $month, $year)
    {
        $month_txt = str_pad($month, 2, '0', STR_PAD_LEFT);

        $rooms = DB::table('rooms')
            ->join('floors', 'floors.id', '=', 'rooms.ref_floor_id')
            ->join('buildings', 'buildings.id', '=', 'floors.ref_building_id')
            ->where('buildings.ref_branch_id', $branch_id)
            ->whereNull('rooms.deleted_at') // ข้ามห้องที่ถูกลบแล้ว
            ->select('rooms.id', 'rooms.name')
            ->get();

        $room_map = [];
        foreach ($rooms as $r) {
            $room_map[$r->name] = (array) $r;
        }
        $room_ids = array_column($room_map, 'id') ?: [0];

        $bills = DB::table('rent_bills')
            ->where('ref_type_id', 1)->where('month', $month)->where('year', $year)
            ->whereIn('ref_room_id', $room_ids)
            ->get()->keyBy('ref_room_id');

        $bill_ids = $bills->pluck('id')->all() ?: [0];

        // รายการในบิลแต่ละใบ ใช้ทำรายการในใบเสร็จตอนจ่ายเต็มจำนวน
        $bill_items = DB::table('payment_lists')
            ->whereIn('ref_payment_id', $bill_ids)->where('document_type', 1)
            ->get()->groupBy('ref_payment_id');

        // บิลที่มีใบเสร็จอยู่แล้ว (ไม่นับใบที่ยกเลิก) = เคยนำเข้า/ชำระไปแล้ว
        $has_receipt = DB::table('receipts')
            ->whereIn('ref_rent_bill_id', $bill_ids)->where('ref_status_id', '!=', 6)
            ->pluck('ref_rent_bill_id')->flip();

        $renters = DB::table('room_for_rents as rfr')
            ->join('renters as r', 'r.id', '=', 'rfr.ref_renter_id')
            ->whereIn('rfr.id', $bills->pluck('ref_room_for_rent_id')->filter()->all() ?: [0])
            ->get(['rfr.id as rfr_id', 'r.id as renter_id', 'r.prefix', 'r.name', 'r.surname',
                   'r.address', 'r.phone', 'r.id_card_number'])
            ->keyBy('rfr_id');

        $banks = DB::table('banks')->where('ref_branch_id', $branch_id)->get();

        $ready = $skipped = $warnings = $preview = [];
        $unknown_collectors = [];

        foreach ($this->group_rows($rows, $header_row) as $g) {
            $has_pay = count($g['pays']) > 0;
            $blank   = ! $has_pay && $g['status'] === '' && $g['total'] == 0;

            // สถานะบิลยึดตามช่อง "สถานะ" ในไฟล์ ที่ไม่ใช่ ชำระแล้ว/ค้างชำระ ให้เป็นบิลไม่สมบูรณ์
            $status = self::STATUS_MAP[$g['status']] ?? 3;

            if (! isset($room_map[$g['name']])) {
                if ($blank) {
                    continue;   // แถวห้องว่างที่ไม่ใช่ห้องในระบบ ไม่ต้องรายงาน
                }
                $skipped[] = ['line' => $g['line'], 'value' => $g['raw'], 'reason' => 'ไม่พบห้องนี้ในสาขาที่เลือก'];
                continue;
            }
            $room = $room_map[$g['name']];

            if (! isset($bills[$room['id']])) {
                if ($blank) {
                    continue;   // ห้องว่างที่ยังไม่มีบิลของเดือนนี้ ไม่มีอะไรให้อัปเดต
                }
                $skipped[] = ['line' => $g['line'], 'value' => $room['name'], 'reason' => "ไม่พบบิลค่าเช่าเดือน $month_txt/$year ในระบบ"];
                continue;
            }
            $bill = $bills[$room['id']];

            // บิลที่มีใบเสร็จแล้วจะไม่ออกใบเสร็จซ้ำ แต่ยังอัปเดตสถานะให้ตรงกับไฟล์
            $create_receipts = $has_pay && ! isset($has_receipt[$bill->id]);

            $renter = $renters[$bill->ref_room_for_rent_id] ?? null;
            if ($create_receipts && ! $renter) {
                $skipped[] = ['line' => $g['line'], 'value' => $room['name'], 'reason' => 'ไม่พบผู้เช่าของบิลใบนี้'];
                continue;
            }
            if ($has_pay && ! $create_receipts) {
                $warnings[] = ['line' => $g['line'], 'value' => $room['name'], 'note' => 'บิลใบนี้มีใบเสร็จอยู่แล้ว จะอัปเดตแค่สถานะ ไม่ออกใบเสร็จซ้ำ'];
            }

            $items      = $bill_items[$bill->id] ?? collect();
            $fine_items = $items->where('fine', 1);
            $bill_total = $items->where('discount', 0)->sum('price') - $items->where('discount', 1)->sum('price');
            $after_fine = $bill_total - $fine_items->sum('price');

            $paid_sum = array_sum(array_column($g['pays'], 'amount'));

            // ยอดเงินในใบเสร็จยึดตามแถวการชำระในไฟล์ ถ้าไม่สอดคล้องกับช่องสถานะจะขึ้นคำเตือนให้ไปตรวจ
            $fully_paid = $status == 5;

            if ($status == 3) {
                $warnings[] = [
                    'line'  => $g['line'],
                    'value' => $room['name'],
                    'note'  => 'ช่องสถานะในไฟล์เป็น "'.($g['status'] ?: 'ว่าง').'" ไม่ใช่ ชำระแล้ว/ค้างชำระ จึงตั้งบิลเป็นไม่สมบูรณ์',
                ];
            }
            if ($status != 3 && round($g['total'], 2) != round($after_fine, 2)) {
                $warnings[] = [
                    'line'  => $g['line'],
                    'value' => $room['name'],
                    'note'  => 'ยอดเต็มในไฟล์ '.number_format($g['total'], 2).' ไม่ตรงกับยอดบิลในระบบ '.number_format($after_fine, 2).' — ควรแก้บิลให้ตรงก่อนนำเข้า',
                ];
            }
            if ($fully_paid && round($paid_sum, 2) != round($after_fine, 2)) {
                $warnings[] = [
                    'line'  => $g['line'],
                    'value' => $room['name'],
                    'note'  => 'ไฟล์ระบุ "ชำระแล้ว" และจะตั้งสถานะบิลเป็นชำระเงินตามไฟล์ แต่ยอดที่จ่าย '
                               .number_format($paid_sum, 2).' ไม่เท่ายอดบิล '.number_format($after_fine, 2).' บิลจะมียอดคงเหลือค้างอยู่',
                ];
            }
            if (! $fully_paid && $has_pay && round($paid_sum, 2) >= round($after_fine, 2)) {
                $warnings[] = [
                    'line'  => $g['line'],
                    'value' => $room['name'],
                    'note'  => 'ไฟล์ระบุ "'.($g['status'] ?: '-').'" จึงตั้งสถานะบิลเป็นค้างชำระตามไฟล์ ทั้งที่ยอดที่จ่าย '
                               .number_format($paid_sum, 2).' ครบยอดบิลแล้ว',
                ];
            }
            if ($fully_paid && $fine_items->count()) {
                $warnings[] = [
                    'line'  => $g['line'],
                    'value' => $room['name'],
                    'note'  => 'ตัดค่าปรับที่ระบบคิดย้อนหลังออก '.number_format($fine_items->sum('price'), 2).' บาท (ของจริงจ่ายตรงเวลา)',
                ];
            }

            // ลอกรายการจากบิลมาทั้งใบได้เฉพาะกรณีจ่ายครั้งเดียวเต็มยอดพอดี
            // กรณีอื่นออกใบเสร็จเป็นยอดรวมก้อนเดียวตามที่เก็บเงินได้จริง
            $single_full = count($g['pays']) === 1 && round($g['pays'][0]['amount'], 2) == round($after_fine, 2);
            $pays        = [];

            foreach ($g['pays'] as $n => $p) {
                if ($p['date'] === null) {
                    $warnings[] = ['line' => $g['line'], 'value' => $room['name'], 'note' => 'ไม่มีวันที่ชำระ ใช้วันสุดท้ายของเดือนบิลแทน'];
                    $p['date'] = date('Y-m-t', mktime(0, 0, 0, $month, 1, $year));
                }
                if ($p['by'] !== '') {
                    $unknown_collectors[$p['by']] = true;
                }

                [$channel, $bank_id] = $this->map_channel($p['channel'], $banks);

                if ($single_full) {
                    // จ่ายเต็มจำนวนครั้งเดียว: ลอกรายการจากบิลมาทั้งใบ (เหมือน BillController::payment_bill)
                    $lines = [];
                    foreach ($items as $it) {
                        if ($it->fine == 1) {
                            continue;   // ค่าปรับย้อนหลังถูกตัดออกแล้ว
                        }
                        $title = $it->title;
                        if (strpos($title, 'Water rate') !== false) {
                            // title ในบิลเป็นแค่ prefix เปิดวงเล็บ ต้องเติมเลขมิเตอร์ให้ครบเหมือนตอนชำระผ่านหน้าเว็บ
                            $title .= number_format($it->unit).' - '.$bill->previous_water_unit
                                     .' = '.($it->unit - $bill->previous_water_unit).' ยูนิต)';
                        }
                        $lines[] = ['title' => $title, 'unit' => $it->unit, 'price' => $it->price,
                                    'discount' => $it->discount, 'fine' => 0, 'installment' => 0];
                    }
                    $amount = $after_fine;
                } else {
                    $title = count($g['pays']) > 1
                        ? "แบ่งชำระค่าเช่าห้อง {$room['name']} เดือน $month_txt/$year ครั้งที่ ".($n + 1)
                        : "ชำระค่าเช่าห้อง {$room['name']} เดือน $month_txt/$year";
                    $lines = [[
                        'title'       => $title,
                        'unit'        => 0,
                        'price'       => $p['amount'],
                        'discount'    => 0,
                        'fine'        => 0,
                        'installment' => 1,
                    ]];
                    $amount = $p['amount'];
                }

                $pays[] = [
                    'no'      => $p['no'],
                    'date'    => $p['date'],
                    'channel' => $channel,
                    'bank_id' => $bank_id,
                    'amount'  => $amount,
                    'full'    => $single_full,
                    'items'   => $lines,
                ];
            }

            $ready[] = [
                'line'                 => $g['line'],
                'room'                 => $room,
                'bill'                 => $bill,
                'bill_total'           => $bill_total,
                'bill_total_after_fine' => $after_fine,
                'fine_ids'             => $fine_items->pluck('id')->all(),
                'status'               => $status,          // ref_status_id ที่จะตั้งให้บิล ตามช่องสถานะในไฟล์
                'create_receipts'      => $create_receipts, // บิลที่มีใบเสร็จอยู่แล้วจะอัปเดตแค่สถานะ
                'fully_paid'           => $fully_paid,
                'renter_id'            => $renter->renter_id ?? null,
                'renter_name'          => $renter ? trim($renter->prefix.' '.$renter->name.' '.$renter->surname) : '',
                'renter_address'       => $renter->address ?? null,
                'renter_phone'         => $renter->phone ?? null,
                'renter_id_card'       => $renter->id_card_number ?? null,
                'pays'                 => $pays,
                'paid_sum'             => array_sum(array_column($pays, 'amount')),
                'unpaid'               => $g['unpaid'],
            ];
        }

        if ($unknown_collectors) {
            $warnings[] = [
                'line'  => '-',
                'value' => 'รับชำระโดย',
                'note'  => 'ไม่มีผู้ใช้ชื่อ '.implode(', ', array_keys($unknown_collectors)).' ในระบบ ใบเสร็จจะบันทึกเป็นชื่อผู้ที่นำเข้า',
            ];
        }

        $label = [5 => 'ชำระเงิน', 7 => 'ค้างชำระ', 3 => 'ไม่สมบูรณ์'];

        foreach (array_slice($ready, 0, 20) as $r) {
            $preview[] = [
                'line'     => $r['line'],
                'room'     => $r['room']['name'],
                'invoice'  => $r['bill']->invoice_number,
                'renter'   => $r['renter_name'],
                'bill'     => $r['bill_total_after_fine'],
                'paid'     => $r['create_receipts'] ? $r['paid_sum'] : 0,
                'receipts' => $r['create_receipts'] ? count($r['pays']) : 0,
                'status'   => $label[$r['status']],
            ];
        }

        $count_by = fn ($s) => count(array_filter($ready, fn ($r) => $r['status'] === $s));

        return [
            'ready'         => $ready,
            'room_count'    => count($ready),
            'receipt_count' => array_sum(array_map(fn ($r) => $r['create_receipts'] ? count($r['pays']) : 0, $ready)),
            'paid_count'    => $count_by(5),
            'overdue_count' => $count_by(7),
            'incomplete_count' => $count_by(3),
            'paid_total'    => array_sum(array_map(fn ($r) => $r['create_receipts'] ? $r['paid_sum'] : 0, $ready)),
            'fine_removed'  => array_sum(array_map(fn ($r) => $r['create_receipts'] && $r['status'] === 5 ? count($r['fine_ids']) : 0, $ready)),
            'skipped'       => array_values($skipped),
            'warnings'      => array_values($warnings),
            'preview'       => $preview,
        ];
    }

    /** "เงินสด" / "ธนาคารกสิกรไทย(0668839762)" / "หักเงินประกัน" -> [payment_channel, ref_bank_id] */
    private function map_channel($text, $banks)
    {
        if ($text === '' || mb_strpos($text, 'เงินสด') !== false) {
            return [1, null];
        }
        if (mb_strpos($text, 'ประกัน') !== false) {
            return [3, null];
        }

        $name = trim(preg_split('/[(（]/u', $text)[0]);
        foreach ($banks as $b) {
            if ($b->bank === $name || mb_strpos($text, $b->bank) !== false) {
                return [2, $b->id];
            }
        }

        return [2, null];
    }
}
