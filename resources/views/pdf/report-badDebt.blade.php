<style>
    @media print {
        body {
            font-size: 10px;
            margin: 10mm;
        }

        table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        th, td {
            font-size: 10px;
            word-wrap: break-word;
            border: 1px solid black;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
        }

        .text-truncate {
            white-space: normal !important;
        }

        @page {
            size: A4 landscape;
            margin: 10mm;
        }
    }
       
        .text-center {
            text-align: center;
        }
    </style>
<table class="datatables-products table dataTable no-footer dtr-column"
    id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info">
    <thead class="border-top">
        <tr class="text-center table-info">
            <th class="control  dtr-hidden" rowspan="1"
                colspan="1" style="width: 0px; display: none;"
                aria-label=""></th>
            {{-- ข้อมูลชุดเดียวกับตารางหน้ารายงานหนี้สูญ (ใบเสร็จย้ายออกแบบหนี้สูญ) — คอลัมน์แบบเดียวกับ Excel --}}
            <th class="text-center" style="width: 40px;">ลำดับ</th>
            <th class="text-center">ห้อง</th>
            <th class="text-center">วันที่</th>
            <th class="text-center">ยอดบิลค่าเช่าห้อง</th>
            <th class="text-center">ยอดใบเสร็จย้ายออก</th>
            <th class="text-center">ยอดเงินประกันคืนผู้เช่า</th>
            <th class="text-center">สรุปการย้ายออก</th>
            <!-- <th class="sorting_disabled" rowspan="1" colspan="1"
                style="width: 87px;" aria-label="Actions">จัดการ</th> -->
        </tr>
    </thead>
    <tbody>
        @forelse ($list_data as $key => $row)
            <tr class="even table-success" align="center">
                <td class="control" tabindex="0" style="display: none;">
                </td>
                <td>{{ $key + 1 }}</td>
                <td class="sorting_1">{{ $row->room->name ?? '-' }}</td>
                <td>{{ date('d/m/Y', strtotime($row->created_at)) }}</td>
                <td>{{ number_format($row->receipt_rent_bill_move_out->sum('total_amount') ?? 0) }}</td>
                <td>{{ isset($row->receipt_move_out) ? number_format($row->receipt_move_out->total_amount) : '-' }}</td>
                <td>{{ isset($row->deposit_move_out) ? number_format($row->deposit_move_out->total_amount) : '-' }}</td>
                <td>{{ $row->total_amount >= 0 ? 'ยอดเงินประกันคืนผู้เช่า '.number_format(abs($row->total_amount)) : 'เก็บเงินผู้เช่าเพิ่ม '.number_format(abs($row->total_amount)) }}</td>
            </tr>
            @empty

                <tr>
                    <td colspan="8" class="text-center text-muted py-4" style="padding-bottom:15px;">
                        <i class="ti ti-file-search" style="font-size: 24px;"></i><br>
                        ไม่พบข้อมูล
                    </td>
                </tr>

            @endforelse
    </tbody>
</table>