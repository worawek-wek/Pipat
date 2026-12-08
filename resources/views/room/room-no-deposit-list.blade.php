@php
    $groups = [
        ['title' => 'ไม่มีบิล',        'color' => 'danger',  'rows' => $rooms->where('has_deposit_bill', 0)->values()],
        ['title' => 'มีบิล ยังไม่ชำระ', 'color' => 'warning', 'rows' => $rooms->where('has_deposit_bill', 1)->values()],
    ];
@endphp
<div class="d-flex justify-content-end mb-3">
    <div class="input-group input-group-merge" style="max-width: 260px;">
        <span class="input-group-text"><i class="ti ti-search"></i></span>
        <input type="text" class="form-control" placeholder="ค้นหาห้อง / ผู้เช่า" oninput="filterNoDeposit(this.value)">
    </div>
</div>
@foreach ($groups as $g)
    <h5 class="mb-2 @if (!$loop->first) mt-4 @endif">
        <span class="badge bg-label-{{ $g['color'] }}">{{ $g['title'] }}</span>
        <span class="ms-1">{{ count($g['rows']) }} ห้อง</span>
    </h5>
    <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0 no-deposit-table">
            <thead class="table-light">
                <tr align="center">
                    <th width="5%">#</th>
                    <th>ตึก</th>
                    <th>ห้อง</th>
                    <th>ผู้เช่า</th>
                    <th>วันที่เข้าพัก</th>
                    <th>เงินประกันในสัญญา</th>
                    <th width="8%"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($g['rows'] as $i => $row)
                    <tr>
                        <td align="center">{{ $i + 1 }}</td>
                        <td>{{ $row->building_name }}</td>
                        <td align="center">{{ $row->room_name }}</td>
                        <td>{{ trim($row->renter_name ?? '') ?: '-' }}</td>
                        <td align="center">{{ $row->date_stay ? date('d/m/Y', strtotime($row->date_stay)) : '-' }}</td>
                        <td align="right">{{ (float) $row->security_deposit > 0 ? number_format($row->security_deposit) : '-' }}</td>
                        <td align="center">
                            <button type="button" class="btn btn-sm btn-label-info"
                                data-bs-toggle="modal" data-bs-target="#insurance"
                                onclick="bootstrap.Modal.getOrCreateInstance(document.getElementById('noDepositModal')).hide(); view({{ $row->id }})">
                                ดูห้อง
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" align="center" class="text-success">ไม่มีห้องในกลุ่มนี้</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endforeach
<script>
    function filterNoDeposit(text) {
        text = text.trim().toLowerCase();
        document.querySelectorAll('.no-deposit-table tbody tr').forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().includes(text) ? '' : 'none';
        });
    }
</script>
