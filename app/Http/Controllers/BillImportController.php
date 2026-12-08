<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\RentBill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * นำเข้าใบแจ้งหนี้ค่าเช่ารายเดือนจากไฟล์ Excel (ไฟล์สรุปบิลรายเดือนที่สาขาทำเอง)
 *
 * ทำงาน 2 ขั้น เหมือน RenterImportController คือดูผลก่อนแล้วค่อยเขียน DB
 *   1) preview() - อ่านไฟล์ จับคู่ห้อง ตรวจบิลซ้ำ แล้วส่งผลกลับไปให้ยืนยัน
 *   2) store()   - สร้างใบแจ้งหนี้จริงใน transaction เดียว
 *
 * รองรับ 2 เลย์เอาต์ (ตรวจจับจากหัวตารางให้เอง)
 *   A - ไฟล์สรุปบิลรายเดือนที่สาขาทำเอง (เช่น เจริญใจ.xlsx)
 *       หัวตารางซ้อน 2 แถว ค่าน้ำ/ค่าไฟ แตกเป็น ยูนิคเก่า-ยูนิคใหม่-หน่วย-@-ซ่อน-เป็นเงิน
 *       จึงอ้างตำแหน่งคอลัมน์คงที่ตาม self::COL_A
 *       ชื่อห้องเป็นตัวเลข 4 หลัก หลักแรกคือตึก (1 = A, 2 = B) เช่น 1101 = A101
 *   B - ไฟล์หน้าตาเดียวกับ "ดาวน์โหลด Excel" ของหน้าบิล (เช่น ค่าเช่า เดือน 8-2026.xlsx)
 *       หัวตารางแถวเดียว คอลัมน์ค่าบริการเปลี่ยนตามสาขา จึงจับคู่คอลัมน์จากข้อความหัวตาราง
 *       ชื่อห้องเป็นชื่อจริงอยู่แล้ว (A101) และไม่มีคอลัมน์เงินประกันยกมา
 */
class BillImportController extends Controller
{
    /** ตำแหน่งคอลัมน์ (index เริ่มที่ 0) ของเลย์เอาต์ A */
    private const COL_A = [
        'room'       => 0,   // ห้อง
        'room_type'  => 1,   // ประเภทห้อง
        'deposit_bf' => 2,   // เงินประกันยกมา
        'water_prev' => 7,   // ค่าน้ำ - ยูนิคเก่า
        'water_curr' => 8,   // ค่าน้ำ - ยูนิคใหม่
        'water_amt'  => 12,  // ค่าน้ำ - เป็นเงิน (คิดขั้นต่ำแล้ว ต่างจากคอลัมน์ "ซ่อน" ที่เป็นยอดดิบ)
        'ele_prev'   => 13,  // ค่าไฟ - ยูนิคเก่า
        'ele_curr'   => 14,  // ค่าไฟ - ยูนิคใหม่
        'ele_amt'    => 18,  // ค่าไฟ - เป็นเงิน
        'rent'       => 19,  // ค่าเช่า
        'park_car'   => 20,  // ค่าจอดรถ - รถยนต์
        'park_moto'  => 21,  // ค่าจอดรถ - มอไซต์
        'common'     => 22,  // ค่าส่วนกลาง
        'furniture'  => 23,  // ค่าเช่าเฟอร์นิเจอร์
        'internet'   => 24,  // Internet
        'cable'      => 25,  // ค่าเคเบิ้ล
        'fine'       => 26,  // ค่าปรับ
        'other'      => 27,  // อื่นๆ
        'total'      => 28,  // รวม (ใช้ทานยอดเท่านั้น ไม่ได้เอาไปบันทึก)
        'remark'     => 29,  // หมายเหตุ
    ];

    /**
     * เลย์เอาต์ B: คำในหัวตารางที่ใช้จับคู่คอลัมน์ => คีย์ภายใน
     * คอลัมน์ที่อยู่ระหว่าง "ค่าไฟฟ้า" กับ "รวม" ถือเป็นรายการเรียกเก็บอื่น ๆ (ค่าบริการของสาขา + ค่าปรับ)
     */
    private const HEADERS_B = [
        'ห้อง'            => 'room',
        'ค่าเช่าห้อง'      => 'rent',
        'ค่าน้ำประปา'      => 'water_amt',
        'ค่าไฟฟ้า'         => 'ele_amt',
        'รวม'             => 'total',
        'หมายเหตุ'        => 'remark',
        'มิเตอร์น้ำก่อน'    => 'water_prev',
        'มิเตอร์น้ำหลัง'    => 'water_curr',
        'มิเตอร์ไฟฟ้าก่อน'  => 'ele_prev',
        'มิเตอร์ไฟฟ้าหลัง'  => 'ele_curr',
    ];

    /**
     * เลย์เอาต์ A: รายการเรียกเก็บอื่น ๆ นอกจากค่าเช่า/ค่าน้ำ/ค่าไฟ => [คีย์คอลัมน์, ชื่อรายการในบิล]
     * ชื่อ "ค่าที่จอด..." ต้องคงคำว่า "ค่าที่จอด" ไว้ เพราะ RentBill แยกรายการค่าจอดด้วยคำนี้
     */
    private const CHARGES_A = [
        ['park_car',  'ค่าที่จอดรถยนต์'],
        ['park_moto', 'ค่าที่จอดมอเตอร์ไซค์'],
        ['common',    'ค่าส่วนกลาง'],
        ['furniture', 'ค่าเช่าเฟอร์นิเจอร์'],
        ['internet',  'ค่าอินเทอร์เน็ต'],
        ['cable',     'ค่าเคเบิ้ลทีวี'],
        ['fine',      'ค่าปรับ'],
        ['other',     'ค่าใช้จ่ายอื่นๆ'],
    ];

    /** ชื่อรายการเงินประกันที่ใช้ทั้งในใบแจ้งหนี้และใบเสร็จ */
    private const DEPOSIT_TITLE = 'เงินประกันห้อง';

    private const THAI_MONTHS = [
        'มกราคม' => 1, 'กุมภาพันธ์' => 2, 'มีนาคม' => 3, 'เมษายน' => 4,
        'พฤษภาคม' => 5, 'มิถุนายน' => 6, 'กรกฎาคม' => 7, 'สิงหาคม' => 8,
        'กันยายน' => 9, 'ตุลาคม' => 10, 'พฤศจิกายน' => 11, 'ธันวาคม' => 12,
    ];

    /**
     * ข้อความบนหน้าเว็บของแต่ละเลย์เอาต์ แยกคนละหน้าเพื่อให้ผู้ใช้เลือกได้ตรงกับไฟล์ที่ถืออยู่
     * (ตัวอ่านไฟล์ยังใช้ตัวเดียวกัน แค่บังคับว่าหน้าไหนรับไฟล์แบบไหน)
     */
    private const PAGES = [
        'A' => [
            'file' => 'เจริญใจ.xlsx',
            'desc' => 'สร้างใบแจ้งหนี้ค่าเช่า + ใบแจ้งหนี้/ใบเสร็จเงินประกัน',
            'hint' => 'ไฟล์สรุปบิลรายเดือนที่สาขาทำเอง หัวตารางซ้อน 2 แถว ชื่อห้องเป็นเลข 4 หลัก (1101 = A101, 2101 = B101) และมีคอลัมน์ "เงินประกันยกมา"',
        ],
        'B' => [
            'file' => 'ค่าเช่า เดือน 8-2026.xlsx',
            'desc' => 'สร้างใบแจ้งหนี้ค่าเช่า',
            'hint' => 'ไฟล์หน้าตาเดียวกับปุ่ม "ดาวน์โหลด Excel" ของหน้าบิล หัวตารางแถวเดียว ชื่อห้องเป็น A101 อยู่แล้ว ไม่มีคอลัมน์เงินประกัน',
        ],
    ];

    public function index()
    {
        return $this->page('A');
    }

    public function index_monthly()
    {
        return $this->page('B');
    }

    private function page($format)
    {
        $data['page_url'] = 'bill';
        $data['branches'] = Branch::orderBy('id')->get();
        $data['format']   = $format;
        $data['page']     = self::PAGES[$format];

        return view('bill/import', $data);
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

        $token = $request->file('file')->store('bill-import');

        try {
            $rows = $this->read_rows($token);
        } catch (\Throwable $e) {
            Storage::delete($token);

            return response()->json(['status' => false, 'message' => 'อ่านไฟล์ไม่สำเร็จ: '.$e->getMessage()], 422);
        }

        $header_row = $request->filled('header_row')
            ? (int) $request->header_row - 1
            : $this->detect_header_row($rows);

        if ($msg = $this->format_mismatch($request->format, $rows, $header_row)) {
            Storage::delete($token);

            return response()->json(['status' => false, 'message' => $msg], 422);
        }

        // เดือน/ปีของรอบบิล: ครั้งแรกอ่านจากหัวรายงาน ("เดือน กรกฎาคม 2569") ถ้าผู้ใช้เลือกเองแล้วใช้ของผู้ใช้
        $period = $this->detect_period($rows);
        $month  = (int) ($request->month ?: $period['month']);
        $year   = (int) ($request->year ?: $period['year']);

        $result = $this->analyse($rows, $header_row, (int) $request->ref_branch_id, $month, $year);
        unset($result['ready']);   // แถวเต็มไม่ต้องส่งกลับ หน้าเว็บใช้แค่ preview กับตัวเลขสรุป

        return response()->json([
            'status'     => true,
            'token'      => $token,
            'header_row' => $header_row + 1,
            'month'      => $month,
            'year'       => $year,
            'title'      => $this->clean($rows[0][0] ?? ''),
        ] + $result);
    }

    /**
     * ขั้นที่ 2 - สร้างใบแจ้งหนี้จริง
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
        $with_dep  = $request->boolean('with_deposit');

        $rows = $this->read_rows($request->token);

        if ($msg = $this->format_mismatch($request->format, $rows, (int) $request->header_row - 1)) {
            return response()->json(['status' => false, 'message' => $msg], 422);
        }

        $analysis = $this->analyse($rows, (int) $request->header_row - 1, $branch_id, $month, $year);

        if (empty($analysis['ready'])) {
            return response()->json(['status' => false, 'message' => 'ไม่มีแถวที่นำเข้าได้'], 422);
        }

        $user_id       = Auth::id() ?: 1;
        $month_txt     = str_pad($month, 2, '0', STR_PAD_LEFT);
        $fallback_date = date('Y-m-t', mktime(0, 0, 0, $month, 1, $year)); // วันสุดท้ายของรอบบิล
        $counter       = ['bills' => 0, 'items' => 0, 'deposit_bills' => 0, 'deposit_receipts' => 0];

        DB::beginTransaction();
        try {
            // ออกเลขเอกสารแบบเดียวกับ RoomController: อ่านเลขล่าสุดของ prefix ครั้งเดียวแล้วนับต่อ
            $inv_prefix = 'INV'.$year.$month_txt;
            $inv_seq    = RentBill::maxInvoiceSequence($inv_prefix);

            $re_prefix = 'RE'.date('Ym');
            $re_seq    = $this->max_receipt_sequence($re_prefix);

            foreach ($analysis['ready'] as $r) {
                if ($r['make_bill']) {
                    $inv_seq++;

                    $bill_id = DB::table('rent_bills')->insertGetId([
                        'invoice_number'            => $inv_prefix.str_pad($inv_seq, 6, '0', STR_PAD_LEFT),
                        'ref_room_id'               => $r['room']['id'],
                        'ref_contract_id'           => $r['contract_id'],
                        'ref_room_for_rent_id'      => $r['rfr_id'],
                        'previous_water_unit'       => $r['water_prev'],
                        'water_unit'                => $r['water_curr'],
                        'water_amount'              => $r['water_amt'],
                        'previous_electricity_unit' => $r['ele_prev'],
                        'electricity_unit'          => $r['ele_curr'],
                        'electricity_amount'        => $r['ele_amt'],
                        'total'                     => $r['total_calc'],
                        'month'                     => $month,
                        'year'                      => $year,
                        'remark'                    => $r['remark'] ?: null,
                        'ref_status_id'             => 3, // 3 = ไม่สมบูรณ์ (สถานะจริงมาทีหลังตอนนำเข้าไฟล์สถานะห้อง)
                        'ref_type_id'               => 1, // 1 = ค่าเช่าห้อง
                        'ref_user_id'               => $user_id,
                        'created_at'                => now(),
                        'updated_at'                => now(),
                    ]);
                    $counter['bills']++;

                    foreach ($r['items'] as $item) {
                        DB::table('payment_lists')->insert([
                            'title'          => $item['title'],
                            'unit'           => $item['unit'],
                            'price'          => $item['price'],
                            'ref_payment_id' => $bill_id,
                            'document_type'  => 1, // 1 = ใบแจ้งหนี้
                            'created_at'     => now(),
                            'updated_at'     => now(),
                        ]);
                        $counter['items']++;
                    }
                }

                if (! $with_dep || ! $r['make_deposit']) {
                    continue;
                }

                $inv_seq++;
                $dep_bill_id = DB::table('rent_bills')->insertGetId([
                    'invoice_number'       => $inv_prefix.str_pad($inv_seq, 6, '0', STR_PAD_LEFT),
                    'ref_room_id'          => $r['room']['id'],
                    'ref_contract_id'      => $r['contract_id'],
                    'ref_room_for_rent_id' => $r['rfr_id'],
                    'total'                => $r['deposit'],
                    'month'                => $month,
                    'year'                 => $year,
                    'ref_status_id'        => 5, // 5 = ชำระแล้ว (เงินประกันยกมา = เก็บไปแล้วก่อนรอบบิลนี้)
                    'ref_type_id'          => 2, // 2 = ค่าประกันห้อง
                    'ref_user_id'          => $user_id,
                    'created_at'           => now(),
                    'updated_at'           => now(),
                ]);
                $counter['deposit_bills']++;

                DB::table('payment_lists')->insert([
                    'title'          => self::DEPOSIT_TITLE,
                    'price'          => $r['deposit'],
                    'ref_payment_id' => $dep_bill_id,
                    'document_type'  => 1, // 1 = ใบแจ้งหนี้
                    'paid'           => 1, // ออกใบเสร็จให้พร้อมกันในรอบนี้แล้ว
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                $re_seq++;
                $receipt_id = DB::table('receipts')->insertGetId([
                    'receipt_number'             => $re_prefix.str_pad($re_seq, 6, '0', STR_PAD_LEFT),
                    'ref_room_id'                => $r['room']['id'],
                    'ref_rent_bill_id'           => $dep_bill_id,
                    'ref_contract_id'            => $r['contract_id'],
                    'ref_renter_id'              => $r['renter_id'],
                    'payment_format'             => 1,
                    'payment_channel'            => 1, // 1 = เงินสด
                    'payment_date'               => $r['date_stay'] ?: $fallback_date,
                    'evidence_of_money_transfer' => '',
                    'amount'                     => $r['deposit'],
                    'ref_status_id'              => 5, // 5 = ชำระเงิน
                    'ref_type_id'                => 2, // 2 = ค่าประกันห้อง
                    'clear_balances'             => 1, // เงินเก่า ไม่ต้องไปรวมในยอดเคลียร์รอบปัจจุบัน
                    'ref_user_id'                => $user_id,
                    'created_at'                 => now(),
                    'updated_at'                 => now(),
                ]);
                $counter['deposit_receipts']++;

                DB::table('payment_lists')->insert([
                    'title'          => self::DEPOSIT_TITLE,
                    'price'          => $r['deposit'],
                    'ref_payment_id' => $receipt_id,
                    'document_type'  => 2, // 2 = ใบเสร็จ
                    'paid'           => 1,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                // ใบเสร็จค่าประกันต้องมีรายรับด้วย (เหมือนชำระค่าประกันหน้าระบบ)
                $this->insert_deposit_income($receipt_id, $r['room']['id'], $r['renter_id'], $branch_id, $user_id, $r['date_stay'] ?: $fallback_date);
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

    /** ลบไฟล์ที่อัปโหลดไว้ตอน preview แต่ผู้ใช้ไม่ได้กดนำเข้าต่อ */
    private function purge_stale_uploads()
    {
        foreach (Storage::files('bill-import') as $file) {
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

    /** ตัวเลขในไฟล์อาจมี comma / ช่องว่าง ติดมา -> แปลงเป็น float (ว่าง = 0) */
    private function to_number($v)
    {
        $v = str_replace([',', ' ', "\xC2\xA0"], '', (string) $v);

        return is_numeric($v) ? (float) $v : 0.0;
    }

    /**
     * หน้านำเข้าแยกตามชนิดไฟล์ ถ้าผู้ใช้อัปไฟล์ผิดหน้าให้บอกไปเลยว่าต้องใช้ปุ่มไหน
     * คืนข้อความ error หรือ null ถ้าถูกต้อง
     */
    private function format_mismatch($format, $rows, $header_row)
    {
        $format = in_array($format, ['A', 'B'], true) ? $format : 'A';
        $found  = $this->build_column_map($rows, $header_row)['layout'];

        if ($found === $format) {
            return null;
        }

        return 'หน้านี้รับไฟล์แบบ <strong>'.self::PAGES[$format]['file'].'</strong>'
              .'<br>แต่ไฟล์ที่เลือกเป็นแบบ <strong>'.self::PAGES[$found]['file'].'</strong>'
              .'<br>กรุณากลับไปหน้าบิลแล้วกดปุ่ม "'.self::PAGES[$found]['file'].'" แทน';
    }

    /**
     * ดูจากหัวตารางว่าไฟล์เป็นเลย์เอาต์ไหน แล้วคืนตำแหน่งคอลัมน์ที่ใช้จริง
     * คืน ['layout' => 'A'|'B', คีย์ => index หรือ null, 'charges' => [[index, ชื่อรายการ], ...]]
     */
    private function build_column_map($rows, $header_row)
    {
        $header = array_map(fn ($h) => $this->clean($h), $rows[$header_row] ?? []);

        // เลย์เอาต์ B มีคอลัมน์ "ค่าน้ำประปา" ส่วน A แตกค่าน้ำเป็นหลายคอลัมน์ย่อยใต้หัว "ค่าน้ำ"
        if (! in_array('ค่าน้ำประปา', $header, true)) {
            $map = self::COL_A + ['layout' => 'A', 'charges' => []];
            foreach (self::CHARGES_A as [$key, $title]) {
                $map['charges'][] = [self::COL_A[$key], $title];
            }

            return $map;
        }

        $map = ['layout' => 'B', 'deposit_bf' => null, 'charges' => []];
        foreach (self::HEADERS_B as $text => $key) {
            $i         = array_search($text, $header, true);
            $map[$key] = $i === false ? null : $i;
        }

        // ทุกคอลัมน์ระหว่าง "ค่าไฟฟ้า" กับ "รวม" = ค่าบริการของสาขา (ค่าที่จอดรถ ฯลฯ) และค่าปรับ
        for ($i = ($map['ele_amt'] ?? -1) + 1; $i < ($map['total'] ?? 0); $i++) {
            $title = $header[$i] ?? '';
            if ($title === '' || $title === 'หน่วยที่ใช้') {
                continue;
            }
            $map['charges'][] = [$i, $title];
        }

        return $map;
    }

    /** อ่านค่าจากคอลัมน์ที่ map ไว้ (คอลัมน์ที่ไฟล์นี้ไม่มี คืนค่าว่าง) */
    private function cell($row, $index)
    {
        return $index === null ? '' : ($row[$index] ?? '');
    }

    /** หาแถวหัวตาราง: แถวแรกที่ช่องแรกเป็น "ห้อง" และมีคำว่า ค่าเช่า อยู่ในแถวเดียวกัน */
    private function detect_header_row($rows)
    {
        foreach (array_slice($rows, 0, 20, true) as $i => $row) {
            if ($this->clean($row[0] ?? '') !== 'ห้อง') {
                continue;
            }
            foreach ($row as $cell) {
                if (mb_strpos($this->clean($cell), 'ค่าเช่า') !== false) {
                    return $i;
                }
            }
        }

        return 2;
    }

    /** อ่านเดือน/ปีของรอบบิลจากหัวรายงาน เช่น "เดือน กรกฎาคม 2569" (พ.ศ. -> ค.ศ.) */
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

    /** เลขห้องในไฟล์ 4 หลัก หลักแรก = ตึก (1 = A, 2 = B ...) เช่น 1101 -> A101 ; ชื่อที่เป็นตัวอักษรอยู่แล้วส่งกลับตามเดิม */
    private function room_name_from_code($code)
    {
        // ตัดอักขระที่มองไม่เห็นหน้าชื่อห้อง (เช่นพินทุ์ ฺ ที่ติดมาจากการพิมพ์ผิด เช่น "ฺB101")
        $code = preg_replace('/^[\x{0E3A}\x{0E4D}\x{200B}\s]+/u', '', $code);

        if (preg_match('/^([1-9])(\d{3})$/', $code, $m)) {
            return chr(64 + (int) $m[1]).$m[2];
        }

        return mb_strtoupper($code);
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
     * ตรวจทุกแถวเทียบกับฐานข้อมูล แล้วแยกเป็น พร้อมนำเข้า / ข้าม / เตือน
     * ใช้ทั้งตอน preview และตอน store เพื่อให้สิ่งที่ผู้ใช้ยืนยันกับสิ่งที่บันทึกจริงมาจากตรรกะเดียวกัน
     */
    private function analyse($rows, $header_row, $branch_id, $month, $year)
    {
        $month_txt   = str_pad($month, 2, '0', STR_PAD_LEFT);
        $end_of_bill = date('Y-m-t', mktime(0, 0, 0, $month, 1, $year));

        $rooms = DB::table('rooms')
            ->join('floors', 'floors.id', '=', 'rooms.ref_floor_id')
            ->join('buildings', 'buildings.id', '=', 'floors.ref_building_id')
            ->where('buildings.ref_branch_id', $branch_id)
            ->whereNull('rooms.deleted_at') // ข้ามห้องที่ถูกลบแล้ว
            ->select('rooms.id', 'rooms.name', 'rooms.ref_floor_id', 'floors.ref_building_id')
            ->get();

        $room_map = [];
        foreach ($rooms as $r) {
            $room_map[$r->name] = (array) $r;
        }
        $room_ids = array_column($room_map, 'id') ?: [0];

        // ผู้เช่าปัจจุบันของแต่ละห้อง (เรียง id น้อย->มาก แล้ว keyBy ทับ = เหลือรายการล่าสุดของห้องนั้น)
        $rfr_map = DB::table('room_for_rents')
            ->where('ref_branch_id', $branch_id)
            ->where('is_advance_booking', 0)
            ->orderBy('id')
            ->get()
            ->keyBy('ref_room_id');

        // สัญญาล่าสุดที่ทำก่อนสิ้นรอบบิล (เกณฑ์เดียวกับ RoomController::create_rent_bill)
        $contract_map = DB::table('contracts')
            ->whereIn('ref_room_id', $room_ids)
            ->whereDate('contract_date', '<=', $end_of_bill)
            ->orderBy('contract_date')
            ->orderBy('id')
            ->get()
            ->keyBy('ref_room_id');

        // บิลค่าเช่าเดือน/ปีนี้ที่มีอยู่แล้ว (กันสร้างซ้ำ)
        $exist_bill = DB::table('rent_bills')
            ->where('ref_type_id', 1)->where('month', $month)->where('year', $year)
            ->whereIn('ref_room_id', $room_ids)
            ->pluck('ref_room_id')->flip();

        // บิลเงินประกันของรอบการเข้าพักปัจจุบัน (มีแล้วไม่สร้างซ้ำ ไม่ว่าจะเป็นเดือนไหน)
        $exist_deposit = DB::table('rent_bills')
            ->where('ref_type_id', 2)
            ->whereIn('ref_room_id', $room_ids)
            ->pluck('ref_room_for_rent_id')->flip();

        $map   = $this->build_column_map($rows, $header_row);
        $ready = $skipped = $warnings = $preview = [];

        foreach (array_slice($rows, $header_row + 1, null, true) as $i => $row) {
            $line = $i + 1;   // เลขแถวตามที่เห็นใน Excel
            $code = $this->clean($this->cell($row, $map['room']));

            if ($code === '' || $code === 'รวม') {
                continue;   // แถวว่าง หรือแถวรวมยอดท้ายตาราง
            }

            $room_name = $this->room_name_from_code($code);

            if (! isset($room_map[$room_name])) {
                if (mb_strpos($code, 'ตึก') === 0) {
                    continue;   // แถวคั่นตึก ("ตึก A") ไม่ใช่ข้อผิดพลาด
                }
                $skipped[] = ['line' => $line, 'value' => $code, 'reason' => 'ไม่พบห้องนี้ในสาขาที่เลือก'];
                continue;
            }

            $room = $room_map[$room_name];
            $rfr  = $rfr_map[$room['id']] ?? null;

            $rent    = $this->to_number($this->cell($row, $map['rent']));
            $water   = $this->to_number($this->cell($row, $map['water_amt']));
            $ele     = $this->to_number($this->cell($row, $map['ele_amt']));
            $deposit = $this->to_number($this->cell($row, $map['deposit_bf']));

            $water_prev = (int) $this->to_number($this->cell($row, $map['water_prev']));
            $water_curr = (int) $this->to_number($this->cell($row, $map['water_curr']));
            $ele_prev   = (int) $this->to_number($this->cell($row, $map['ele_prev']));
            $ele_curr   = (int) $this->to_number($this->cell($row, $map['ele_curr']));

            // รายการในบิล: ค่าเช่า/ค่าน้ำ/ค่าไฟ ใช้รูปแบบ title เดียวกับที่ระบบสร้างเอง
            // เพราะหน้าบิลและ RentBill แยกประเภทรายการด้วยข้อความใน title
            $items = [];
            if ($rent > 0) {
                $items[] = [
                    'title' => "ค่าเช่าห้อง (Room rate) {$room['name']} เดือน $month_txt/$year",
                    'price' => $rent,
                    'unit'  => 0,
                ];
            }
            if ($water > 0) {
                // title เป็นแค่ prefix เปิดวงเล็บ ส่วนตัวเลขหน่วย view จะ render ต่อเองพร้อมช่องแก้ไข
                $items[] = [
                    'title' => "ค่าน้ำ (Water rate) เดือน $month_txt (",
                    'price' => $water,
                    'unit'  => $water_curr,
                ];
            }
            if ($ele > 0) {
                $usage   = $ele_curr - $ele_prev;
                $items[] = [
                    'title' => "ค่าไฟฟ้า (Electrical rate) เดือน $month_txt ($ele_curr - $ele_prev = $usage ยูนิต)",
                    'price' => $ele,
                    'unit'  => $ele_curr,
                ];
            }
            foreach ($map['charges'] as [$col, $title]) {
                $price = $this->to_number($this->cell($row, $col));
                if ($price > 0) {
                    $items[] = ['title' => $title, 'price' => $price, 'unit' => 0];
                }
            }

            $total_calc = array_sum(array_column($items, 'price'));
            $total_file = $this->to_number($this->cell($row, $map['total']));

            $make_bill = $total_calc > 0;

            if ($make_bill && isset($exist_bill[$room['id']])) {
                $skipped[] = ['line' => $line, 'value' => $room['name'], 'reason' => "มีบิลค่าเช่าเดือน $month_txt/$year อยู่แล้ว"];
                $make_bill = false;
            }
            if ($make_bill && ! $rfr) {
                $skipped[] = ['line' => $line, 'value' => $room['name'], 'reason' => 'ห้องนี้ยังไม่มีผู้เช่าในระบบ'];
                $make_bill = false;
            }
            if ($make_bill && round($total_calc, 2) != round($total_file, 2)) {
                $warnings[] = [
                    'line'  => $line,
                    'value' => $room['name'],
                    'note'  => 'ยอดรวมที่คำนวณได้ '.number_format($total_calc, 2).' ไม่ตรงกับช่อง "รวม" ในไฟล์ '.number_format($total_file, 2).' — บันทึกตามยอดที่คำนวณจากรายการ',
                ];
            }

            $make_deposit = $deposit > 0;

            if ($make_deposit && ! $rfr) {
                $skipped[]    = ['line' => $line, 'value' => $room['name'], 'reason' => 'มีเงินประกันยกมา แต่ห้องนี้ยังไม่มีผู้เช่าในระบบ'];
                $make_deposit = false;
            }
            if ($make_deposit && isset($exist_deposit[$rfr->id])) {
                $warnings[]   = ['line' => $line, 'value' => $room['name'], 'note' => 'มีบิลเงินประกันของผู้เช่ารายนี้อยู่แล้ว ข้ามการสร้างเงินประกัน'];
                $make_deposit = false;
            }

            if (! $make_bill && ! $make_deposit) {
                continue;
            }

            $ready[] = [
                'line'         => $line,
                'room'         => $room,
                'rfr_id'       => $rfr->id ?? null,
                'renter_id'    => $rfr->ref_renter_id ?? null,
                'date_stay'    => $rfr->date_stay ?? null,
                'contract_id'  => $contract_map[$room['id']]->id ?? null,
                'water_prev'   => $water_prev,
                'water_curr'   => $water_curr,
                'water_amt'    => $water,
                'ele_prev'     => $ele_prev,
                'ele_curr'     => $ele_curr,
                'ele_amt'      => $ele,
                'items'        => $items,
                'total_calc'   => $total_calc,
                'total_file'   => $total_file,
                'remark'       => $this->clean($this->cell($row, $map['remark'])),
                'deposit'      => $deposit,
                'make_bill'    => $make_bill,
                'make_deposit' => $make_deposit,
            ];
        }

        foreach (array_slice($ready, 0, 20) as $r) {
            $preview[] = [
                'line'    => $r['line'],
                'room'    => $r['room']['name'],
                'rent'    => $r['make_bill'] ? ($r['items'][0]['price'] ?? 0) : 0,
                'water'   => $r['water_amt'],
                'ele'     => $r['ele_amt'],
                'items'   => count($r['items']),
                'total'   => $r['make_bill'] ? $r['total_calc'] : 0,
                'deposit' => $r['make_deposit'] ? $r['deposit'] : 0,
            ];
        }

        $bill_rows    = array_filter($ready, fn ($r) => $r['make_bill']);
        $deposit_rows = array_filter($ready, fn ($r) => $r['make_deposit']);

        return [
            'ready'         => $ready,
            'layout'        => $map['layout'],
            'has_deposit'   => $map['deposit_bf'] !== null,
            'bill_count'    => count($bill_rows),
            'bill_total'    => array_sum(array_column($bill_rows, 'total_calc')),
            'deposit_count' => count($deposit_rows),
            'deposit_total' => array_sum(array_column($deposit_rows, 'deposit')),
            'skipped'       => array_values($skipped),
            'warnings'      => array_values($warnings),
            'preview'       => $preview,
        ];
    }
}
