
<table class="datatables-basic table table-hover dataTable no-footer dtr-column"
id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info">
<thead class="border-top">
    <tr class=" table-info">
        <th class="text-center">
            วันที่
        </th>
        <th class="text-center">
            เลขที่ใบเสร็จ
        </th>
        <th class="text-center">
            รายละเอียด
        </th>
        <th class="text-center">
            ห้อง
        </th>
        {{-- <th class="text-center">
            หมวดหมู่
        </th> --}}
        <th class="text-center">
            จำนวนเงิน
        </th>
        <th class="text-center">
            รายละเอียดการชำระเงิน
        </th>
        <th class="text-center">
            โดย
        </th>
        {{-- แก้ไขได้เฉพาะรายจ่ายที่เพิ่มจากฟอร์มรายจ่าย (IncomeExpenses::isManualExpense) --}}
        @can('permission', \App\Models\Permission::EXPENSES_EDIT)
        <th class="text-center">
            แก้ไข
        </th>
        @endcan
    </tr>
</thead>
<tbody>
    @forelse ($list_data as $key => $row)
    {{-- ไม่ใช้ data-bs-toggle ที่แถว: Bootstrap จับคลิกแบบ capture ปุ่มแก้ไขในแถว stopPropagation ไม่ทัน → modal รายละเอียดเปิดซ้อน; view() เปิด modal เองแทน --}}
    <tr class="odd" style="cursor: pointer" onclick="view({{ $row->id }})">
        <td class="text-center">{{ date('d/m/Y', strtotime($row->date)) }}</td>
        {{-- <td class="text-center">RC202404000121</td> --}}
        <td class="text-center">{{ $row->receipt->receipt_number ?? '-' }}</td>
        <td class="text-center">{{ $row->label }}</td>
        <td class="text-center">{{ $row->room->name ?? "รายจ่ายของ Office" }}</td>
        {{-- <td class="text-center">{{ $row->category->name }}</td> --}}
        @if ($row->type == 1)
            <td class="text-center text-success">
        @else
            <td class="text-center text-danger">
            -
        @endif
        @if ($row->type == 2)
            {{ number_format($row->amount, 2) }}</td>            
        @else
            {{ number_format($row->income_amount, 2) }}</td>
        @endif
        {{-- รายละเอียดการชำระเงิน: IncomeExpenses::paymentDetail() (ใบเสร็จก่อน ไม่มีค่อยใช้ของรายการ) --}}
        <td class="text-start" style="white-space: nowrap;">
            @php
                $pd = $row->paymentDetail();
                // สีป้ายตามช่องทาง: เงินสด เขียว / โอนเงิน ฟ้า / หักจากเงินประกัน ส้ม
                $channel_color = ['เงินสด' => 'success', 'โอนเงิน' => 'info', 'หักจากเงินประกัน' => 'warning'][$pd['channel']] ?? 'secondary';
            @endphp
            @if ($pd['channel'])
                <div><span class="badge bg-label-{{ $channel_color }}">{{ $pd['channel'] }}</span>@if ($pd['split']) <span class="badge bg-label-danger ms-1">แบ่งจ่าย</span>@endif</div>
            @endif
            @if ($pd['date'])
                <div class="small text-muted">{{ $pd['date'] }}</div>
            @endif
            @if ($pd['bank'])
                <div class="small text-muted">{{ $pd['bank'] }}</div>
            @endif
            @if (!$pd['channel'] && !$pd['date'])
                -
            @endif
        </td>
        <td class="text-center">{{ $row->user->name }}</td>
        @can('permission', \App\Models\Permission::EXPENSES_EDIT)
        <td class="text-center">
            @if ($row->isManualExpense())
                {{-- event ส่งไปให้ stopPropagation: ไม่ให้คลิกทะลุไปเปิด modal รายละเอียดของแถว --}}
                <button type="button" class="btn btn-sm btn-icon btn-label-warning" title="แก้ไขรายจ่าย" onclick="editExpense({{ $row->id }}, event)">
                    <i class="ti ti-pencil"></i>
                </button>
            @endif
        </td>
        @endcan
    </tr>
    @empty
        <tr>
            <td colspan="20" class="p-0">
                @include('layout/empty-state', ['title' => 'ไม่พบรายการรายรับ-รายจ่าย'])
            </td>
        </tr>
    @endforelse
</tbody>
</table>
    @include('layout/pagination')