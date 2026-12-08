
<div class="tab-pane fade show" id="pills-home" role="tabpanel"
aria-labelledby="pills-home-tab" tabindex="0">
    <div class="card card-body shadow-none" style="padding: 10px;line-height: 5px;">
        <div class="row g-3 new_box" style="padding: 0px 30px;">
            
            @forelse ($list_data as $key => $row)
            
            <div class="col-md-6 col-lg5" 
                    @if($row->status == 1 && $row->status_name == "ค้างชำระ")
                        style="cursor: pointer" onclick="openReservation({{ $row->rent_bill_id }})"
                    {{-- @elseif($row->status == 1 && $row->receipt_status_id != 5)
                            style="cursor: pointer"
                            data-bs-toggle="modal"
                            data-bs-target="#reserveData"
                            onclick="openReservData({{ $row->id }}, '{{ $row->room_name}}')" --}}
                    @else
                        style="cursor: pointer"
                        @if ($row->status == 0)
                            data-bs-toggle="modal"
                            {{-- data-bs-target="#reserveOneRoomModal" --}}
                            {{-- onclick="reserveOneRoom({{ $row->id }}, '{{ $row->room_name}} ')" --}}
                            onclick="window.location.href='/room/reserve/{{ $row->id }}'"
                        @else
                            {{-- เปิด modal ห้องด้วย JS (ไม่ใช้ data-bs-toggle) เพราะ Bootstrap ดักคลิกแบบ capture
                                 ทำให้กดป้าย/ปุ่มจองล่วงหน้าแล้ว modal ห้องเปิดซ้อนขึ้นมาด้วย --}}
                            onclick="if(!event.target.closest('.advance-booking-btn')){ view({{ $row->id }}); bootstrap.Modal.getOrCreateInstance(document.getElementById('insurance')).show(); }"
                        @endif
                    @endif
                >
                <div class="
                        @if($row->status == 1 && $row->status_name == "ค้างชำระ")
                        card bg-label-info

                        @else
                        card bg-label-{{ $status_room[$row->status_name] }} 
                        @endif

                        card-check shadow-sm h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="color: black"><b>{{ $row->room_name }}</b></h5>
                            <p style="color: rgb(40, 40, 40); font-weight: 430; 
                                        white-space: normal; 
                                        word-break: keep-all; 
                                        overflow-wrap: anywhere; 
                                        line-height: 1.2;">
                                @php
                                    $renter_name = $row->renter_prefix.' '.$row->renter_name;
                                    if (strlen($renter_name) > 40) {
                                        // echo substr($renter_name, 0, 40) . '...'; // ตัดให้เหลือ 10 ตัวอักษรแล้วเพิ่ม "..."
                                    }else{
                                        // echo $renter_name;
                                    }
                                    echo $renter_name;

                                @endphp
                        </p>
                        {{-- -{{$row->rent_bill_status}}- --}}
                        @if($row->status == 1 && !in_array($row->rent_bill_status,[5,null]))
                            ห้องจอง<span class="text-danger">(ค้างชำระ)</span></td>
                        @elseif($row->status == 1 && !in_array($row->receipt_status_id,[5,null]))
                            ห้องจอง<span class="text-warning">(รอคอนเฟิร์มบิล)</span></td>
                        @else
                            {{ $row->status_name }}</td>
                        @endif

                        {{-- จองล่วงหน้า: เฉพาะห้องที่มีผู้พักอาศัยอยู่ (ปัจจุบันซ้อนได้ชั้นเดียว) --}}
                        @if($row->status == 2)
                            <div class="mt-3">
                                @if($row->has_advance_booking)
                                    {{-- กดเพื่อดู/แก้ไข/ยกเลิกการจองล่วงหน้า (class advance-booking-btn กันไม่ให้เปิด popup ห้อง) --}}
                                    <button type="button"
                                            class="badge bg-label-warning border-0 advance-booking-btn"
                                            style="font-size: 13.2px; cursor: pointer;"
                                            title="ดูรายละเอียดการจองล่วงหน้า"
                                            onclick="event.stopPropagation(); openAdvanceBooking({{ (int) $row->advance_booking_id }});">
                                        <i class="ti ti-calendar-check"></i> มีผู้จองล่วงหน้าแล้ว
                                    </button>
                                @else
                                    <button type="button"
                                            class="btn btn-primary btn-sm advance-booking-btn"
                                            style="font-size: 13.52px; padding: 0.18rem 0.6rem; line-height: 1.2;"
                                            onclick="event.stopPropagation(); window.location.href='/room/reserve/{{ $row->id }}?is_advance=1';">
                                        <i class="ti ti-calendar-plus me-2" style="font-size: 15.6px;"></i>จองล่วงหน้า
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12" style="line-height: normal;">
                    @include('layout/empty-state', ['title' => 'ไม่พบข้อมูลห้อง'])
                </div>
            @endforelse
            
            {{-- <div class="col-md-6 col-lg5">
                <div class="card bg-label-success card-check shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="color: black"><b>A104</b></h5>
                            <p style="color: rgb(40, 40, 40);font-weight: 430;">นางสาว มาลินี ประเทศา</p>
                        <div class="text-success h5 text-center" style="margin-top: 0;margin-bottom: 0;">
                            ชำระเงินแล้ว
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg5">
                <div class="card bg-label-success card-check shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="color: black"><b>A105</b></h5>
                            <p style="color: rgb(40, 40, 40);font-weight: 430;">นางสาว มาลินี ประเทศา</p>
                        <div class="text-success h5 text-center" style="margin-top: 0;margin-bottom: 0;">
                            ชำระเงินแล้ว
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg5">
                <div class="card bg-lightGray card-check shadow-sm h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="color: black"><b>A106</b></h5>
                            <p>ไม่มีผู้เช่า</p>
                        <div class="h5 text-center" style="margin-top: 0;margin-bottom: 0;">
                            ห้องว่าง
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg5">
                <div class="card bg-label-danger card-check shadow-sm h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="color: black"><b>A110</b></h5>
                            <p style="color: rgb(40, 40, 40);font-weight: 430;">นางสาว มาลินี ประเทศา</p>
                        <div class="text-danger h5 text-center" style="margin-top: 0;margin-bottom: 0;">
                            ค้างชำระ
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</div>
<div class="tab-pane fade" id="pills-profile" role="tabpanel"
aria-labelledby="pills-profile-tab" tabindex="0">
<table class="datatables-basic table dataTable no-footer dtr-column"
    id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info">
    <thead class="border-top">
        <tr class=" table-info">
            <th class="control sorting_disabled dtr-hidden" rowspan="1"
                colspan="1" style="width: 0px; display: none;"
                aria-label=""></th>
            <th class="sorting_disabled dt-checkboxes-cell dt-checkboxes-select-all"
                rowspan="1" colspan="1" style="width: 18px;"
                data-col="1" aria-label="">
            </th>
            <th class="text-center" tabindex="0" style="width: 40px;">
                ห้อง
            </th>
            <th class="text-center">
                ผู้เช่า</th>
            <th class="text-center">
                สถานะห้อง
            </th>
        </tr>
    </thead>
    <tbody>
        @forelse ($list_data as $key => $row2)
        @php
            $onclick = '';
                if ($row2->status != 0){
                    if($row2->status == 1 && $row2->rent_bill_status != 5){
                        $onclick = 'style="cursor: pointer" onclick="openReservation('.$row2->rent_bill_id.')"';
                    // }else if($row2->status == 1 && $row2->receipt_status_id != 5){

                    }else{
                        $onclick = 'style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#insurance" onclick="view('.$row2->id.')"';
                    }
                }
        @endphp
        <tr class="odd">

            <td class="control" tabindex="0" style="display: none;">
            </td>
            <td class="dt-checkboxes-cell"><input type="checkbox"
                    class="dt-checkboxes form-check-input check-list-td"></td>
            <td class="text-center" {!! $onclick !!} >
                {{ $row2->room_name }}
            </td>
            <td class="text-center"  {!! $onclick !!} >
                @if ($row2->status_name != "ห้องว่าง")
                    <span class="text-truncate">{{ $row2->prefix.' '.$row2->renter_name }}</span>
                @endif
            </td>
            <td class="text-center"  {!! $onclick !!}>
                {{-- ฅ{{$row2->rent_bill_status}}ฅ --}}
                @if($row2->status == 1 && $row2->rent_bill_status != 5)
                    <span class="badge bg-info" style="font-size: unset;" text-capitalized="">ห้องจอง<span class="text-danger">(ค้างชำระ)</span></span></td>
                @elseif($row2->status == 1 && $row2->receipt_status_id != 5)
                    <span class="badge bg-info" style="font-size: unset;" text-capitalized="">ห้องจอง<span class="text-warning">(รอคอนเฟิร์มบิล)</span></span></td>
                @else
                    <span class="badge bg-{{ $status_room[$row2->status_name] }}" style="font-size: unset;" text-capitalized="">{{ $row2->status_name }}</span></td>
                @endif
        </tr>
        @empty
            <tr>
                <td colspan="20" class="p-0">
                    @include('layout/empty-state', ['title' => 'ไม่พบข้อมูลห้อง'])
                </td>
            </tr>
        @endforelse

    </tbody>
</table>
<!-- END: Data List -->
<!-- BEGIN: Pagination -->

</div>
@include('layout/pagination')

<script>
    $('#checkAll').change(function() {
        $('.check-list-td').prop('checked', this.checked);
    });
    $('.check-list-td').on('change', function() {
        // ตรวจสอบสถานะของ checkbox ทั้งหมดที่มี class="check-list-td"
        const totalCheckboxes = $('.check-list-td').length;
        const checkedCheckboxes = $('.check-list-td:checked').length;

        // ถ้าทุก checkbox ถูกเลือก ให้เลือก checkAll
        $('#checkAll').prop('checked', checkedCheckboxes === totalCheckboxes);

        // ถ้าไม่มี checkbox ที่ถูกเลือกเลย จะทำให้ checkAll ถูกยกเลิก
        if (checkedCheckboxes === 0) {
            $('#checkAll').prop('checked', false);
        }
    });
</script>
