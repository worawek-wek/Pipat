<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LeaveController;
use App\Models\User;
use App\Models\Position;
use App\Models\Branch;
use App\Models\RentBill;
use App\Models\Receipt;
use App\Models\Leave;
use App\Models\UserLeave;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as WriterXlsx;
use Carbon\Carbon;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $data['page_url'] = 'audit';

        return view('audit/index', $data);
    }
    public function invoice_datatable(Request $request)
    {
        $results = self::invoice_query($request);

        $limit = 15;
        if(@$request['limit']){
            $limit = $request['limit'];
        }

        $results = $results->paginate($limit);

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['list_data'] = $results;

        if(@$request->re){
            return $data['list_data'];
        }


        return view('audit/invoice-table', $data);
    }

    /** ใบแจ้งหนี้ ตาม filter ของหน้า (ค้นหา / ประเภท / สถานะ / ช่วงเดือน) — ใช้ร่วมกัน ตาราง + Excel */
    private static function invoice_query(Request $request)
    {
        $results = RentBill::orderBy('rent_bills.id','DESC')
                                ->join('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                ->join('renters', 'room_for_rents.ref_renter_id', '=', 'renters.id')
                                ->join('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
                                ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                                ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                                ->where('buildings.ref_branch_id', session("branch_id"))
                                // ->where('rent_bills.ref_status_id', '!=', 3)
                                ->distinct('rent_bills.id')
                                ->select('rent_bills.*', 'renters.prefix' , DB::raw('CONCAT(renters.name, " ", COALESCE(renters.surname, "")) as renter_name'), 'rooms.name as room_name', 'rooms.rent');
        
        if(@$request->search){
            $results = $results->Where(function ($query) use ($request) {
                                    $query->whereRaw("CONCAT(renters.prefix ,' ' , renters.name, ' ', renters.surname) LIKE ?", ["%{$request->search}%"])
                                        ->orWhere('rooms.name','LIKE','%'.$request->search.'%')
                                        ->orWhere('rent_bills.invoice_number','LIKE','%'.$request->search.'%');
                                });
        }
        if(@$request->ref_status_id && $request->ref_status_id != "all"){
            $results = $results->Where('rent_bills.ref_status_id', $request->ref_status_id);
        }
        if(@$request->ref_type_id && $request->ref_type_id != "all"){
            $results = $results->Where('rent_bills.ref_type_id', $request->ref_type_id);
        }
        if(@$request->month_from){

            $monthFrom = $request->month_from; // format: YYYY-MM
            $monthTo = $request->month_to ?: $request->month_from; // format: YYYY-MM

            // สร้างช่วงวันที่เต็ม (เริ่มต้นเดือน ถึง สิ้นเดือน)
            $startDate = Carbon::parse($monthFrom)->startOfMonth()->toDateString(); // 2025-06-01
            $endDate = Carbon::parse($monthTo)->endOfMonth()->toDateTimeString();   // 2025-06-30 23:59:59

            $results = $results->whereBetween('rent_bills.created_at', [$startDate, $endDate]);
        }

        return $results;
    }
    public function receipt_datatable(Request $request)
    {
        $results = self::receipt_query($request);

        $limit = 15;
        if(@$request['limit']){
            $limit = $request['limit'];
        }

        $results = $results->paginate($limit);

        $data['list_data'] = $results->appends(request()->query());
        $data['query'] = request()->query();
        $data['query']['limit'] = $limit;

        $data['list_data'] = $results;

        if(@$request->re){
            return $data['list_data'];
        }


        return view('audit/receipt-table', $data);
    }

    /** ใบเสร็จรับเงิน ตาม filter ของหน้า (ค้นหา / ประเภท / ช่วงเดือน) — ใช้ร่วมกัน ตาราง + Excel */
    private static function receipt_query(Request $request)
    {
        $results = Receipt::orderBy('receipts.id','DESC')
                                // ->join('room_for_rents', 'receipts.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                ->join('renters', 'receipts.ref_renter_id', '=', 'renters.id')
                                ->join('rooms', 'receipts.ref_room_id', '=', 'rooms.id')
                                ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                                ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                                ->where('buildings.ref_branch_id', session("branch_id"))
                                // ->where('receipts.ref_status_id', '!=', 3)
                                ->distinct('receipts.id')
                                ->with('bank') // คอลัมน์รายละเอียดการชำระเงิน (ธนาคารที่โอน)
                                ->select('receipts.*', 'renters.prefix' , DB::raw('CONCAT(renters.name, " ", COALESCE(renters.surname, "")) as renter_name'), 'rooms.name as room_name', 'rooms.rent');

        if(@$request->search){
            $results = $results->Where(function ($query) use ($request) {
                                    $query->whereRaw("CONCAT(renters.prefix ,' ' , renters.name, ' ', renters.surname) LIKE ?", ["%{$request->search}%"])
                                        ->orWhere('rooms.name','LIKE','%'.$request->search.'%')
                                        ->orWhere('receipts.receipt_number','LIKE','%'.$request->search.'%');
                                });
        }
        // if(@$request->ref_status_id != "all"){
        //     $results = $results->Where('receipts.ref_status_id', $request->ref_status_id);
        // }
        if(@$request->ref_type_id && $request->ref_type_id != "all"){
            $results = $results->Where('receipts.ref_type_id', $request->ref_type_id);
        }
        if(@$request->month_from){

            $monthFrom = $request->month_from; // format: YYYY-MM
            $monthTo = $request->month_to ?: $request->month_from; // format: YYYY-MM

            // สร้างช่วงวันที่เต็ม (เริ่มต้นเดือน ถึง สิ้นเดือน)
            $startDate = Carbon::parse($monthFrom)->startOfMonth()->toDateString(); // 2025-06-01
            $endDate = Carbon::parse($monthTo)->endOfMonth()->toDateTimeString();   // 2025-06-30 23:59:59

            $results = $results->whereBetween('receipts.created_at', [$startDate, $endDate]);
        }

        return $results;
    }
    public function invoice_export_excel(Request $request)
    {
        // ข้อมูลเดียวกับตาราง (filter ค้นหา / ประเภท / สถานะ / ช่วงเดือน) — ไม่แบ่งหน้า
        $results = self::invoice_query($request)->with(['receipt', 'status', 'payment_list'])->get();

        $branch = Branch::find(session("branch_id"));
        $type = [ 8 => "ย้ายห้อง(ใบเสร็จย้ายห้อง)", 7 => "ใบย้ายออก(สรุป)", 6 => "คืนเงินประกัน(ย้ายออก)", 5 => "หนี้สูญ", 4 => "ย้ายออก(ใบเสร็จย้ายออก)", 3 => "ค่าจองห้อง", 2 => "ค่าเงินประกันห้อง", 1 => "ค่าเช่ารายเดือน"];
        $status_names = [5 => 'ชำระเงินแล้ว', 2 => 'ยืนยันชำระเงินโดยพนักงาน', 3 => 'ค้างชำระ', 4 => 'ยกเลิกการชำระเงิน']; // ตามตัวเลือกในหน้า

        // ช่วงเดือน (ไม่เลือก = ทุกเดือน)
        $monthFrom = $request->month_from;
        $monthTo   = $request->month_to ?: $monthFrom;
        $period_label = $monthFrom
            ? date('d/m/Y', strtotime(Carbon::parse($monthFrom)->startOfMonth())) . ' - ' . date('d/m/Y', strtotime(Carbon::parse($monthTo)->endOfMonth()))
            : 'ทุกเดือน';

        // หมายเหตุ filter ที่ใช้ ให้ผู้เปิดไฟล์รู้ว่าข้อมูลคืออะไร
        $type_label   = (@$request->ref_type_id && $request->ref_type_id != "all") ? ($type[$request->ref_type_id] ?? $request->ref_type_id) : 'ทุกประเภท';
        $status_label = (@$request->ref_status_id && $request->ref_status_id != "all") ? ($status_names[$request->ref_status_id] ?? $request->ref_status_id) : 'ทุกสถานะ';
        $note = "หมายเหตุ: ประเภท {$type_label} | สถานะ {$status_label}" . (@$request->search ? " | ค้นหา: {$request->search}" : '');

        $data = [
            [$branch->name],
            ['รายงานใบแจ้งหนี้ วันที่ ' . $period_label],
            [$note],
            // คอลัมน์ตามหน้าตาราง
            ["วันที่", "เลขที่เอกสาร", "ประเภท", "ห้อง", "ชื่อลูกค้า", "รวม", "ภาษีมูลค่าเพิ่ม", "รวมสุทธิ", "สถานะ"],
        ];

        foreach ($results as $row) {
            // สถานะ: เหมือนหน้าตาราง (มีใบเสร็จแล้วแต่ยังค้าง = ค้างชำระ)
            $status = (count($row->receipt) > 0 && $row->ref_status_id == 3) ? "ค้างชำระ" : ($row->status->name ?? '');

            $data[] = [
                date('d/m/Y', strtotime($row->created_at)),
                $row->invoice_number,
                $type[$row->ref_type_id] ?? '',
                $row->room_name,
                $row->prefix . ' ' . $row->renter_name,
                (float) $row->total_amount,
                0,
                (float) $row->total_amount,
                $status,
            ];
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($data, null, 'A1', true);

        $lastRow = $sheet->getHighestRow();
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');
        $sheet->mergeCells('A3:I3');
        $sheet->getStyle("A4:I{$lastRow}")->getAlignment()
              ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("F5:H{$lastRow}")->getNumberFormat()->setFormatCode('#,##0.##');
        $sheet->getStyle('A4:I4')->getFont()->setBold(true);
        $sheet->getStyle('A4:I4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('CCE5FF');
        $sheet->getStyle("A4:I{$lastRow}")->getBorders()->getAllBorders()
              ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $file_name = 'รายงานใบแจ้งหนี้-' . str_replace(['/', ' '], ['-', ''], $period_label)
                   . ((@$request->ref_type_id && $request->ref_type_id != "all") ? '-' . $type_label : '')
                   . ((@$request->ref_status_id && $request->ref_status_id != "all") ? '-' . $status_label : '') . '.xlsx';
        $file_name = preg_replace('/[\\\\\/:*?"<>|]/', '-', $file_name); // กันอักขระต้องห้ามในชื่อไฟล์
        $file_path = "upload/export_excel/" . $file_name;

        $writer = new WriterXlsx($spreadsheet);
        $writer->save($file_path);
        return redirect($file_path);
    }
    public function receipt_export_excel(Request $request)
    {
        // ข้อมูลเดียวกับตาราง (filter ค้นหา / ประเภท / ช่วงเดือน) — ไม่แบ่งหน้า
        $results = self::receipt_query($request)->get();

        $branch = Branch::find(session("branch_id"));
        $type = [ 8 => "ย้ายห้อง(ใบเสร็จย้ายห้อง)", 7 => "ใบย้ายออก(สรุป)", 6 => "คืนเงินประกัน(ย้ายออก)", 5 => "หนี้สูญ", 4 => "ย้ายออก(ใบเสร็จย้ายออก)", 3 => "ค่าจองห้อง", 2 => "ค่าเงินประกันห้อง", 1 => "ค่าเช่ารายเดือน"];

        // ช่วงเดือน (ไม่เลือก = ทุกเดือน)
        $monthFrom = $request->month_from;
        $monthTo   = $request->month_to ?: $monthFrom;
        $period_label = $monthFrom
            ? date('d/m/Y', strtotime(Carbon::parse($monthFrom)->startOfMonth())) . ' - ' . date('d/m/Y', strtotime(Carbon::parse($monthTo)->endOfMonth()))
            : 'ทุกเดือน';

        // หมายเหตุ filter ที่ใช้ ให้ผู้เปิดไฟล์รู้ว่าข้อมูลคืออะไร
        $type_label = (@$request->ref_type_id && $request->ref_type_id != "all") ? ($type[$request->ref_type_id] ?? $request->ref_type_id) : 'ทุกประเภท';
        $note = "หมายเหตุ: ประเภท {$type_label}" . (@$request->search ? " | ค้นหา: {$request->search}" : '');

        $data = [
            [$branch->name],
            ['รายงานใบเสร็จรับเงิน วันที่ ' . $period_label],
            [$note],
            // คอลัมน์ตามหน้าตาราง
            ["วันที่", "เลขที่เอกสาร", "ประเภท", "ห้อง", "ชื่อลูกค้า", "รวม", "รายละเอียดการชำระเงิน", "รูปภาพ"],
        ];
        $images = []; // แถว => url รูป (ใส่ลิงก์ให้กดเปิดได้)

        foreach ($results as $row) {
            $pd = $row->paymentDetail();
            $detail = implode("\n", array_filter([
                $pd['channel'] ? $pd['channel'] . ($pd['split'] ? ' (แบ่งจ่าย)' : '') : null,
                $pd['date'],
                $pd['bank'],
            ])) ?: '-';

            if ($row->evidence_of_money_transfer) {
                $images[count($data) + 1] = url('/upload/receipt/' . $row->evidence_of_money_transfer);
            }

            $data[] = [
                date('d/m/Y', strtotime($row->created_at)),
                $row->receipt_number,
                $type[$row->ref_type_id] ?? '',
                $row->room_name,
                $row->prefix . ' ' . $row->renter_name,
                (float) $row->total_amount,
                $detail,
                $row->evidence_of_money_transfer ? 'ดูรูปภาพ' : '',
            ];
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($data, null, 'A1', true);

        $lastRow = $sheet->getHighestRow();
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->mergeCells('A3:H3');
        $sheet->getStyle("A4:H{$lastRow}")->getAlignment()
              ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
              ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle("G5:G{$lastRow}")->getAlignment()
              ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT)
              ->setWrapText(true); // รายละเอียดการชำระเงิน หลายบรรทัด
        $sheet->getStyle("F5:F{$lastRow}")->getNumberFormat()->setFormatCode('#,##0.##');
        $sheet->getStyle('A4:H4')->getFont()->setBold(true);
        $sheet->getStyle('A4:H4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('CCE5FF');
        $sheet->getStyle("A4:H{$lastRow}")->getBorders()->getAllBorders()
              ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        foreach ($images as $r => $link) {
            $sheet->getCell("H{$r}")->getHyperlink()->setUrl($link);
            $sheet->getStyle("H{$r}")->getFont()->setUnderline(true)->getColor()->setARGB('FF0563C1');
        }

        $file_name = 'รายงานใบเสร็จรับเงิน-' . str_replace(['/', ' '], ['-', ''], $period_label)
                   . ((@$request->ref_type_id && $request->ref_type_id != "all") ? '-' . $type_label : '') . '.xlsx';
        $file_name = preg_replace('/[\\\\\/:*?"<>|]/', '-', $file_name); // กันอักขระต้องห้ามในชื่อไฟล์
        $file_path = "upload/export_excel/" . $file_name;

        $writer = new WriterXlsx($spreadsheet);
        $writer->save($file_path);
        return redirect($file_path);
    }
}
