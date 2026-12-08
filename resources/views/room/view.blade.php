<link rel="stylesheet" href="assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css" />

<script src="assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js"></script>

<style>
    /* .select2-container--open {
        z-index: 9999;
    } */
    .swal2-container {
        z-index: 9999 !important;
    }
    .nav-pills .nav-link.active {
        border: 2px solid #007bff;
        border-width: 1px;
        border-style: solid;
    }
    .nav-item .nav-link {
        border: none; /* ป้องกันไม่ให้มีเส้นโดยตรงบน .nav-link */
    }
    .dam {
        color: rgb(23, 23, 23);
        font-weight: 500;
        font-size: medium;
    }
    .dam-l {
        font-size: unset;
        color: rgb(23, 23, 23);
        font-weight: 410;
    }
    .nav-pills {
        --bs-nav-pills-link-active-bg: #ffffff;
    }
</style>
{{-- keep-theme = ใช้สีธีมเดิม ไม่ใช้สีเข้มของทั้งระบบ (ดู layout/inc_color_override) --}}
<div class="modal-content rounded-0 keep-theme">
    <div class="modal-header rounded-0">
        <span class="modal-title">
            <span class="h5" style="color: white;">&nbsp;{{ @$room->name }}&nbsp;</span>
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="col-md-12 px-5">
        <div class="card shadow-none bg-transparent mb-3">
            <div class="card-body">
                <ul class="nav nav-pills" role="tablist" style="justify-content: space-between;padding: 0 35px;">
@php
    $permission_renter = \App\Models\PermissionGroupHasUserBranch::where('ref_user_id', Auth::id())->where('ref_branch_id', session('branch_id'))->where('ref_permission_id', 58)->where('status', 0)->first();
@endphp
                    <li class="nav-item" role="presentation"@if($permission_renter)
                                                            style="pointer-events: none;  /* ปิดคลิก */
                                                                    opacity: 0.6;          /* ให้ดูจางลง */
                                                                    cursor: not-allowed;   /* เปลี่ยนเมาส์เป็นรูปห้าม */"
                                                        @endif>
                    {{-- <button type="button" class="btn btn-outline-primary">Primary</button> --}}
                      <button class="btn btn-outline-info nav-link active" 
                        role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-edit" aria-controls="navs-pills-top-edit" aria-selected="false" tabindex="-1">
                        <span>
                          <i class="ti ti-users pe-1"></i>
                          <b class="dam">
                            ผู้เช่า
                          </b>
                        </span>
                      </button>
                    </li>
                    
@php
    $permission_contract = \App\Models\PermissionGroupHasUserBranch::where('ref_user_id', Auth::id())->where('ref_branch_id', session('branch_id'))->where('ref_permission_id', 46)->where('status', 0)->first();
@endphp
                    <li class="nav-item" role="presentation"@if($permission_contract)
                                                            style="pointer-events: none;  /* ปิดคลิก */
                                                                    opacity: 0.6;          /* ให้ดูจางลง */
                                                                    cursor: not-allowed;   /* เปลี่ยนเมาส์เป็นรูปห้าม */"
                                                        @endif>
                      <button class="btn btn-outline-warning nav-link"
                        role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-contract" aria-controls="navs-pills-top-contract" aria-selected="false" tabindex="-1">
                        <span>
                          <i class="ti ti-vocabulary pe-1"></i>
                          <b class="dam">
                          สัญญาเช่า
                          </b>
                        </span>
                      </button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="btn btn-outline-primary nav-link" 
                                role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-pills-top-payment"
                                aria-controls="navs-pills-top-payment"
                                aria-selected="false" tabindex="-1"
                                onclick="get_bill('default')"
                                >
                        <span>
                          <i class="ti ti-cash-banknote pe-1"></i>
                          <b class="dam">
                          ชำระเงิน
                          </b>
                        </span>
                      </button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="btn btn-outline-success nav-link" 
                        role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-assets" aria-controls="navs-pills-top-assets" aria-selected="false" tabindex="-1">
                        <span>
                          <i class="ti ti-building-warehouse pe-1"></i>
                          <b class="dam">
                          รายการทรัพย์สิน
                          </b>
                        </span>
                      </button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="btn btn-outline-danger nav-link"
                        role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-MoveOut" aria-controls="navs-pills-top-MoveOut" aria-selected="false" tabindex="-1"
                        onclick="get_move_out()"
                        >
                        <span>
                          <i class="ti ti-door-exit pe-1"></i>
                          <b class="dam">
                          ย้ายออก
                          </b>
                        </span>
                      </button>
                    </li>
                </ul>
            </div>
        </div>
        <div class="modal-body" style="padding: 0 3em;">
            <div class="nav-align-top mb-3">
                    <div class="tab-content" style="box-shadow: unset;padding:0px">
                        
{{-- ////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////

ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า
ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า ผู้เช่า

////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////// --}}
@php
    $permission_move = \App\Models\PermissionGroupHasUserBranch::where('ref_user_id', Auth::id())->where('ref_branch_id', session('branch_id'))->where('ref_permission_id', 42)->where('status', 0)->first();
@endphp
                      <div class="tab-pane fade active show mb-5" id="navs-pills-top-edit" role="tabpanel">
                        {{-- ย้ายห้อง ขั้นที่ 2: ฟอร์มใบเสร็จย้ายห้อง (โหลดจาก room/change-room-form) --}}
                        <div id="change-room-panel" class="card shadow-none bg-transparent" style="display: none;"></div>                        <div class="card shadow-none bg-transparent" id="renter-main">
                            <div class="card-body mb-4" style="background-color: #f5f5f5;border-radius: 1em;border: 1.6px solid #b5b5b56b;@if($permission_renter) display: none !important;@endif">
                                <div class="row mb-3" @if($permission_move)
                                                            style="pointer-events: none;  /* ปิดคลิก */
                                                                    opacity: 0.6;          /* ให้ดูจางลง */
                                                                    cursor: not-allowed;   /* เปลี่ยนเมาส์เป็นรูปห้าม */"
                                                        @endif>
                                    <div class="col-md-8" style="padding-right: unset !important;">
                                    </div>
                                    <div class="col-md-2" style="padding-right: 0">
                                        <select name="change_room" id="change_room" data-style="btn-default" onchange="change_room(this.val)">
                                                <option value="all">ย้ายห้อง</option>
                                                @foreach ($otherRooms as $or)
                                                    <option value="{{ $or->id }}">{{ $or->name }}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex justify-content-bottom align-items-bottom">
                                        <div class="text-end">
                                            <button type="button" id="change_room_btn" class="btn btn-warning waves-effect waves-light" disabled>ถัดไป <i class="ti ti-arrow-right ms-1"></i></button>
                                        </div>
                                    </div>
                                </div>
                                @foreach ($room->room_for_rent_all as $key => $rorc)
                                    
                                <div class="d-flex mb-2">
                                    <div class="col-sm-2">
                                        <img src="/main_picture/user-detail.png" width="100%" style="border-radius: 50%;">
                                    </div>
                                    <div class="col-sm-9 px-4">
                                        <b class="dam border-bottom border-light mb-2" style="display: block;">
                                            {{ $rorc->renter->fullName() }}
                                            <span class="text-main mx-2" style="cursor: pointer;" onclick="addRenter({{ $room->id }}, {{ $rorc->id }})"><i class="ti ti-search"></i></span>
                                            @if ($key > 0)
                                                <span class="text-danger" style="cursor: pointer;" onclick="deleteRenter({{ $room->id }}, {{ $rorc->ref_renter_id }})"><i class="ti ti-trash"></i></span>
                                            @endif
                                        </b>
                                            <b class="dam-l">
                                                เบอร์โทร :
                                            </b>
                                            <span>{{ $rorc->renter->phone }}</span>
                                            <br>
                                            <b class="dam-l">
                                                เลขบัตรประชาชน :
                                            </b>
                                            <span>{{ $rorc->renter->id_card_number }}</span>
                                            
                                    </div>
                                </div>
                                @endforeach

                            </div>
                            {{-- <button type="button" class="btn btn-success waves-effect waves-light mt-3 m-auto"></button> --}}
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <button class="btn btn-success waves-effect waves-light"
                                        type="button"
                                        @cannot('permission', \App\Models\Permission::RENTER_EDIT)
                                            disabled title="ไม่มีสิทธิ์แก้ไขข้อมูลผู้เช่า"
                                        @endcannot
                                        onclick="addRenter({{ $room->id }})">
                                    <span><i class="ti ti-plus"></i> เพิ่มข้อมูลผู้เช่า</span>
                                </button>
                                @if ($room->status == 1)
                                    <button class="btn btn-danger waves-effect waves-light"
                                            type="button"
                                            {{-- data-bs-toggle="modal"
                                            data-bs-target="#deleteReserve" --}}
                                            onclick="deleteReserve({{ $room->id }})">
                                        <span><i class="ti ti-x"></i> ยกเลิกการจอง</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    
{{-- <div class="modal fade modalHeadDecor" id="deleteReserve" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
                <h5 class="modal-title" id="exampleModalLabel1">ยกเลิกการจอง</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <label class="form-label">หมายเหตุ</label>
                        <textarea name="remark" class="form-control" placeholder="หมายเหตุ" id="check_out_remark" ></textarea>
                    </div>
                </div>
                <div class="modal-footer rounded-0 justify-content-center">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="button" id="submit_insert_contract" class="btn btn-main" onclick="deleteReserve()">ยกเลิกการจอง</button>
                </div>
        </div>
    </div>
</div> --}}
{{-- ////////////////////////////////////////////////////////////////////////////////////////////////////////

สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า
สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า สัญญาเช่า

//////////////////////////////////////////////////////////////////////////////////////////////////////// --}}

                        <div class="tab-pane fade" id="navs-pills-top-contract" role="tabpanel">
                        <form id="form_contract" @if ($room->status == 2) style="display:none;" @endif>
                            @csrf
                            <input type="hidden" name="ref_renter_id" value="{{ @$room_for_rent->renter_id }}">
                            <input type="hidden" name="contract[1][ref_room_id]" value="{{ @$room->id }}">
                            <div class="m-2" style="border: 1px solid #dbdbdb;border-radius: 5px;" id="">
                                <h5 class="border-bottom p-2" style="background-color: rgb(255, 248, 237);">
                                    <i class="tf-icons ti ti-vocabulary text-main" style="font-size: 25px;"></i>
                                    กรุณากรอกรายละเอียดสัญญาเช่า
                                </h5>
                                <div class="row g-2 p-4 pt-1">
                                    <div class="col-sm-12">
                                        <select name="ref_renter_id" id="select2RenterContract2" class="" onchange="get_reserve_room_by_renter(this.value)" required>
                                            <option disabled hidden value="">เลือกข้อมูลจากผู้เช่า</option>
                                            @foreach ($renter as $rent)
                                                <option value="{{ $rent->id }}" selected>{{ $rent->prefix.' '.$rent->name.' '.$rent->surname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="row col-sm-12 g-2" id="room-form-contract">
                                        @include('room/room-form-contract')
                                    </div>
                                </div>
                            <div class="modal-footer rounded-0 justify-content-center">
                                <button type="button" class="btn btn-label-secondary" onclick="get_contract()">ยกเลิก</button>
                                {{-- ห้องที่ทำสัญญาแล้ว (status 2) ฟอร์มนี้คือการแก้ไข ไม่งั้นคือการทำสัญญาใหม่ --}}
                                @can('permission', $room->status == 2 ? \App\Models\Permission::CONTRACT_EDIT : \App\Models\Permission::CONTRACT_CREATE)
                                    <button type="submit" class="btn btn-main">บันทึกสัญญา</button>
                                @else
                                    <button type="button" class="btn btn-main" disabled title="{{ $room->status == 2 ? 'ไม่มีสิทธิ์แก้ไขสัญญาเช่า' : 'ไม่มีสิทธิ์ทำสัญญาเช่า' }}">บันทึกสัญญา</button>
                                @endcan
                            </div>
                            </div>
                        </form>
                        
                        
                        <div class="m-2" id="room-detail-contract"
                            @if ($room->status != 2)
                                style="display:none;"
                            @endif
                        >
                            {{-- @include('room/room-detail-contract') --}}
                        </div>

                      </div>
<script>
    edit_contract();
    function edit_contract(contract_id = null){   // function ดึงข้อมูล แสดง form แก้ไขสัญญา
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/get-room-form-contract/{{$room->id}}",
            success: function(data) {
                if(contract_id != null){
                    url = "/room/update_contract/"+contract_id;
                }
                $("#room-form-contract").html(data);

                initContractFormScript();
            }
        });

        $('#form_contract').show(); // ซ่อน Form แก้ไขสัญญา
        $('#room-detail-contract').hide(); // แสดง ข้อมูลสัญญา
    }
    

    if("{{$room->status}}" == 2 ){   // ถ้าทำสัญญาแล้ว ให้เรียกใช้ funtion get_contract()
        get_contract();
    }


    function get_contract(){   // function ดึงข้อมูล แสดง ข้อมูลสัญญา
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/get-room-detail-contract/{{$room->id}}",
            success: function(data) {
                $("#room-detail-contract").html(data);
            }
        });

        $('#form_contract').hide(); // ซ่อน Form แก้ไขสัญญา
        $('#room-detail-contract').show(); // แสดง ข้อมูลสัญญา
    }
    
    document.getElementById('add_expenses').addEventListener('click', function() {
        var newExpense = document.getElementById('new-expense-template').cloneNode(true);
        newExpense.style.display = 'block';
        newExpense.removeAttribute('id');
        document.getElementById('expenses-list').appendChild(newExpense);
        newExpense.querySelector('.remove-expense').addEventListener('click', function() {
            newExpense.remove();
        });
    });
</script>




{{-- ////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////

ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน
ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน ชำระเงิน

////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////// --}}
                          
                      <div class="tab-pane fade" id="navs-pills-top-payment" role="tabpanel">
                            <style>
                                /* แถวที่ชี้อยู่พื้นฟ้า ให้ตัวสถานะเป็นสีขาวตามแถว จะได้อ่านออก */
                                .select2-results__option--highlighted .bill-month-status { color: inherit !important; }
                            </style>
                            <label class="mb-1">เลือกบิลย้อนหลัง</label>
                            <select name="month" id="select2month" class="select2 form-select form-select-lg" onchange="get_bill(this.value)" required>
                                @foreach ($month_year_bill as $month)
                                    @php
                                        $month_key = $month->year.'-'.$month->month;
                                        $month_status = in_array($month_key, $overdue_months ?? []) ? 'overdue'
                                                      : (in_array($month_key, $pending_months ?? []) ? 'pending' : '');
                                        $month_status_text = ['overdue' => ' (ค้างชำระ)', 'pending' => ' (ชำระโดยพนักงาน)'][$month_status] ?? '';
                                    @endphp
                                    <option value="{{ $month_key }}" data-status="{{ $month_status }}">{{ $month_thai[$month->month].'/'.$month->year.$month_status_text }}</option>
                                @endforeach
                            </select>
                        <div id="bill">
                            
                        </div>
                    </div>


{{-- ////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////

รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน
รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน รายการทรัพย์สิน

////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////// --}}

                        <div class="tab-pane fade mb-5 px-5" id="navs-pills-top-assets" role="tabpanel">
                          {{-- <label class="mb-2" style="font-weight: 500;font-size: large;color:black;margin-left:30px;" for="">รายการทรัพย์สินทั้งหมด</label> --}}
                              <table class="table table-detail table-bordered">
                                  <thead>
                                      <tr>
                                          <th style="vertical-align: middle;font-weight: 500;">รายการ</th>
                                          <th style="vertical-align: middle;font-weight: 500;">ค่าปรับ</th>
                                          <th width="30%" style="vertical-align: middle;font-weight: 500;">สถานะ</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                    @foreach ($asset as $asset_v)
                                      <tr>
                                          <td> {{ $asset_v->name }} </td>
                                          <td> {{number_format($asset_v->fine)}} </td>
                                          <td>
                                            @if (@$asset_has_room[$asset_v->id] == 1) {{-- ถ้า status = 1 ให้แสดงว่ามี --}}
                                                <span class="text-success">
                                                    <i class="ti ti-checkbox"></i>
                                                    มี
                                                </span>
                                            @endif
                                            <a href="javascript:void(0);" onclick="getDetailAsset({{ @$room->id}},{{$asset_v->id}})"><span class="badge bg-label-dark">ตั้งค่าข้อมูล</span></a>
                                          </td>
                                      </tr>
                                    @endforeach
                                      {{-- <tr>
                                          <td>ตู้เย็น</td>
                                          <td> {{number_format(2000)}} </td>
                                          <td>
                                            <span class="text-success">
                                                <i class="ti ti-checkbox"></i>
                                                มี
                                            </span>
                                          </td>
                                      </tr> --}}
                                  </tbody>
                              </table>
                              
                              
                          </div>


{{-- ////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////

ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก
ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก ย้ายออก

////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////// --}}

                            <div class="tab-pane fade" id="navs-pills-top-MoveOut" role="tabpanel">
                                @if($room->status == 2)
                                    {{-- @include('room/move-out') --}}
                                @else
                                
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
        </div>
        
    </div>
      
<script>
    
    function deleteReserve() 
    {
        // var deposit_reserve_refund = $('input[name="deposit_reserve_refund"]:checked').val();
        Swal.fire({
            title: 'ยืนยันการดำเนินการ?',
            text: 'คุณต้องการ ยกเลิก การจอง หรือไม่?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'ตกลง',
            cancelButtonText: 'ยกเลิก',
            showDenyButton: false,
            didOpen: () => {
                // โฟกัสที่ปุ่ม confirm
                Swal.getConfirmButton().focus();
            }
        }).then((result) => {
            if (result.isConfirmed) {
                //  Swal.fire('ยกเลิกการจองเรียบร้อยแล้ว', '', 'success').then((result) => {
                //                 return location.reload();
                //                 // window.location.href = '/room';
                //             });
                // return ;
                $.ajax({
                    url: "{{$page_url}}/delete-reserve/{{ $room->occupancy_id }}", // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                    type: 'POST',
                    data: {
                        _token : "{{ csrf_token() }}"
                        // deposit_reserve_refund : deposit_reserve_refund
                    },
                    success: function(response) {
                        if(response.message == null){
                            Swal.fire('ยกเลิกการจองเรียบร้อยแล้ว', '', 'success').then((result) => {
                                window.location.href = '/room';
                            });
                        }else{
                            Swal.fire({ html: `<div style="color:red; font-size: 20px;">${response.message}</div>`, icon: 'error'} );
                        }
                    },
                    error: function (xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let messages = '';
                            $.each(xhr.responseJSON.errors, function (key, value) {
                                messages += value + '<br>';
                            });

                            Swal.fire({
                                title: 'เกิดข้อผิดพลาด',
                                html: messages,
                                icon: 'error',
                            });
                        } else {
                            Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                            console.error('เกิดข้อผิดพลาด:', xhr);
                        }
                    }
                });
            } else if (result.isDismissed) {
                // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
            }
        });
    }

    get_bill($('#select2month').val());
    function editAssetModal(){
            var myModal = new bootstrap.Modal(document.getElementById('editAssetModal'));
                myModal.show();
        }
    // get_bill()
    function get_bill(month){
        if(month == 'default'){
            month = $('#select2month').val();
        }
        // ห้องที่ยังไม่มีบิล (เช่น ห้องจอง) ไม่มีเดือนให้เลือก ไม่ต้องยิงไปโหลดบิล
        if(!month){
            $("#bill").html('');
            return;
        }
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/get-bill/{{$room->id}}/"+month,
            success: function(data) {
                $("#bill").html(data);
            }
        });
    }
    function get_move_out(){
            document.getElementById('loadingOverlay').style.display = 'flex';
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/get-move-out/{{$room->id}}",
            success: function(data) {
                document.getElementById('loadingOverlay').style.display = 'none';
                $("#navs-pills-top-MoveOut").html(data.html);
                calculateTotal()
                // if(data.invoice_move_out == 0){
                //     // alert(111);
                //     editFormReceipt();   
                // }else{
                //     // alert(222);
                    get_move_out_detail_receipt();   
                // }
                new TomSelect("#select-renter", {
                    create: false,      // ไม่ให้พิมพ์เพิ่มเอง
                    maxItems: 1,        // จำกัดให้เลือกได้ 1 ค่า
                    allowEmptyOption: true, // แสดง option แรกที่ไม่มีค่า (เช่น "-- กรุณาเลือก --")
                    sortField: {
                        field: "text",
                        direction: "asc"
                    }
                });
            }
        });
    }
    function editFormReceipt(){  // ดึง Form ใบเสร็จย้ายออก
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/get-move-out-form-receipt/{{$room->id}}",
            success: function(data) {
                $("#form_moveout_receipt").html(data);
                // $(".move-out-summary").html(data.cal);
                calculateTotal()
                calculate_2Price()
            }
        });
    }
    function get_move_out_detail_receipt(){  // ดึง รายละเอียด ใบเสร็จย้ายออก
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/get-move-out-detail-receipt/{{$room->id}}",
            success: function(data) {
                calculateTotal()
                calculate_2Price()
                $("#form_moveout_receipt").html(data.move_out_receipt_bill);
                $(".move-out-summary").html(data.cal);
            }
        });
    }
    function editFormBadDebtBillt(){  // ดึง Form รายการหนี้สูญ
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/move-out-form-bad-debt-bill/{{$room->id}}",
            success: function(data) {
                $("#form_bad_debt_bill").html(data);
                calculateTotal()
                calculate_2Price()
            }
        });
    }
    function get_move_out_detail_bad_debt_bill(){  // ดึง รายละเอียด รายการหนี้สูญ
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/move-out-detail-bad-debt-bill/{{$room->id}}",
            success: function(data) {
                calculateTotal()
                calculate_2Price()
                $("#form_bad_debt_bill").html(data.bad_debt_bill);
                $(".move-out-summary").html(data.cal);
            }
        });
    }
    $('#pay2').on('submit', function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
            if(!this.checkValidity()) {
                // ถ้าฟอร์มไม่ถูกต้อง
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }
            // return alert(123);
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ หักจากเงินประกัน หรือไม่?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ตกลง',
                cancelButtonText: 'ยกเลิก',
                showDenyButton: false,
            didOpen: () => {
                // โฟกัสที่ปุ่ม confirm
                Swal.getConfirmButton().focus();
            }
            }).then((result) => {
                Swal.fire('หักจากเงินประกันเรียบร้อยแล้ว', '', 'success');

                // if (result.isConfirmed) {
                //     $.ajax({
                //         url: '{{$page_url}}/{{$room->id}}', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                //         type: 'POST',
                //         data: $(this).serialize(),
                //         success: function(response) {
                //             if(response == true){
                //                 Swal.fire('แก้ไขพนักงานเรียบร้อยแล้ว', '', 'success');
                //                 loadData(page);
                //                 view('{{$room->id}}');
                //             }
                //         },
                //         error: function(error) {
                //             Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                //             console.error('เกิดข้อผิดพลาด:', error);
                //         }
                //     });
                // } else if (result.isDismissed) {
                //     // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
                // }
            });
        });
    $('#edit_user').on('submit', function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
            if(!this.checkValidity()) {
                // ถ้าฟอร์มไม่ถูกต้อง
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }
            // return alert(123);
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ แก้ไข พนักงาน หรือไม่?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ตกลง',
                cancelButtonText: 'ยกเลิก',
                showDenyButton: false,
            didOpen: () => {
                // โฟกัสที่ปุ่ม confirm
                Swal.getConfirmButton().focus();
            }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{$page_url}}/{{$room->id}}', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            if(response == true){
                                Swal.fire('แก้ไขพนักงานเรียบร้อยแล้ว', '', 'success');
                                loadData(page);
                                view('{{$room->id}}');
                            }
                        },
                        error: function (xhr) {
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                let messages = '';
                                $.each(xhr.responseJSON.errors, function (key, value) {
                                    messages += value + '<br>';
                                });

                                Swal.fire({
                                    title: 'เกิดข้อผิดพลาด',
                                    html: messages,
                                    icon: 'error',
                                });
                            } else {
                                Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                                console.error('เกิดข้อผิดพลาด:', xhr);
                            }
                        }
                    });
                } else if (result.isDismissed) {
                    // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
                }
            });
        });
        $('#formAssetModal').on('submit', function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ

            if (!this.checkValidity()) {
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }

            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ แก้ไข ทรัพย์สิน หรือไม่?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ตกลง',
                cancelButtonText: 'ยกเลิก',
                showDenyButton: false,
                didOpen: () => {
                    Swal.getConfirmButton().focus();
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // ใช้ FormData แทน serialize เพื่อส่งไฟล์ได้
                    let form = document.getElementById('formAssetModal');
                    let formData = new FormData(form);
                    formData.append('_token', '{{ csrf_token() }}'); // สำหรับ Laravel CSRF

                    $.ajax({
                        url: '{{$page_url}}/asset/update_asset',
                        type: 'POST',
                        data: formData,
                        contentType: false, // ต้องมีเพื่อให้ส่ง multipart/form-data ได้
                        processData: false,
                        success: function(response) {
                            if (response == true) {
                                var modalEl = document.getElementById('editAssetModal');
                                var modalInstance = bootstrap.Modal.getInstance(modalEl); // <-- ดึง instance ที่เปิดอยู่
                                if (modalInstance) {
                                    modalInstance.hide(); // <-- ซ่อน modal ที่เปิดอยู่จริง
                                }
                                loadData(page);
                                view('{{$room->id}}');
                                Swal.fire('แก้ไข ทรัพย์สิน เรียบร้อยแล้ว', '', 'success').then((result) => {
                                    if (result.isConfirmed) {
                                        // สั่งให้เปิด Tap รายการทรัพย์สิน
                                        const targetTab = document.querySelector('button[data-bs-target="#navs-pills-top-assets"]');
                                        if (targetTab) {
                                            const tab = new bootstrap.Tab(targetTab);
                                            tab.show();
                                        }
                                    }
                                });

                            }
                        },
                        error: function (xhr) {
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                let messages = '';
                                $.each(xhr.responseJSON.errors, function (key, value) {
                                    messages += value + '<br>';
                                });

                                Swal.fire({
                                    title: 'เกิดข้อผิดพลาด',
                                    html: messages,
                                    icon: 'error',
                                });
                            } else {
                                Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                                console.error('เกิดข้อผิดพลาด:', xhr);
                            }
                        }
                    });
                }
            });
        });

    // ย้ายห้อง ขั้นที่ 1 -> 2: เลือกห้องปลายทางแล้วกด "ถัดไป" = เปิดฟอร์มใบเสร็จย้ายห้อง
    $('#change_room_btn').on('click', function(event) {
            event.preventDefault();
            var new_room_id = $("#change_room").val();
            if(!new_room_id || new_room_id == 'all'){
                return Swal.fire('กรุณาเลือกห้องที่ต้องการย้าย', '', 'warning');
            }
            $.ajax({
                url: '/room/change-room-form/{{$room->id}}/'+new_room_id,
                type: 'GET',
                success: function(html) {
                    $('#change-room-panel').html(html).show();
                    $('#renter-main').hide();
                },
                error: function (xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.overdue) {
                        return showChangeRoomOverdue(xhr.responseJSON.overdue);
                    }
                    Swal.fire((xhr.responseJSON && xhr.responseJSON.message) || 'เกิดข้อผิดพลาด', '', 'error');
                    console.error('เกิดข้อผิดพลาด:', xhr);
                }
            });
        });
    // popup ย้ายห้องไม่ได้ เพราะห้องเดิมมีบิลค่าเช่าค้างชำระ / บิลไม่สมบูรณ์ (ใช้ทั้งตอนกด "ถัดไป" และตอนกดชำระเงินในฟอร์มย้ายห้อง)
    function showChangeRoomOverdue(overdue){
        const esc = (t) => $('<div>').text(t).html();
        const badges = (list, cls) => (list || []).map(m => '<span class="badge ' + cls + ' fs-6 m-1">' + esc(m) + '</span>').join('');
        let html = '';
        if ((overdue.months || []).length) {
            html += '<div class="mb-1">ห้อง <b>' + esc(overdue.room) + '</b> มีบิลค่าเช่าค้างชำระ</div>'
                  + '<div class="mb-3">' + badges(overdue.months, 'bg-label-danger') + '</div>';
        }
        if ((overdue.incomplete_months || []).length) {
            html += '<div class="mb-1">ห้อง <b>' + esc(overdue.room) + '</b> มีบิลไม่สมบูรณ์ (ยังไม่คอนเฟิร์ม)</div>'
                  + '<div class="mb-3">' + badges(overdue.incomplete_months, 'bg-label-warning') + '</div>';
        }
        html += '<div>กรุณาจัดการบิลให้เรียบร้อยก่อนย้ายห้อง</div>';
        Swal.fire({
            icon: 'warning',
            title: 'ย้ายห้องไม่ได้',
            html: html,
            confirmButtonText: 'ตกลง',
        });
    }
    function closeChangeRoomForm(){ // ย้อนกลับไปหน้ารายชื่อผู้เช่า
        $('#change-room-panel').hide().html('');
        $('#renter-main').show();
    }
    function printChangeRoom(room_change_id){ // พิมพ์ใบย้ายห้อง (ใช้ทั้งหลังชำระเงิน และแท็บสัญญาเช่า)
        $.ajax({
            url: '/pdf/change-room/'+room_change_id,
            type: 'GET',
            success: function(html) {
                // iframe อยู่ใต้ body (ไม่อยู่ใน #view) — view() โหลดห้องใหม่แล้วจะไม่ลบ iframe ระหว่างพิมพ์
                let iframe = document.getElementById('change-room-print-iframe');
                if (!iframe) {
                    iframe = document.createElement('iframe');
                    iframe.id = 'change-room-print-iframe';
                    iframe.style.display = 'none';
                    document.body.appendChild(iframe);
                }
                const doc = iframe.contentWindow.document;
                doc.open();
                doc.write(html);
                doc.close();
                iframe.onload = function () {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                };
            },
            error: function(xhr) {
                Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                console.error(xhr.responseText);
            }
        });
    }
        $('#period, #contract_date').on('input', function() {
            var contractDate = $('#contract_date').val();
            var period = $('#period').val();

            // ตรวจสอบว่า contractDate และ period มีค่าหรือไม่
            if (contractDate && period && !isNaN(period)) {
                var dateParts = contractDate.split('/');
                var day = dateParts[0];
                var month = dateParts[1];
                var year = dateParts[2];

                // สร้างวันในรูปแบบปี, เดือน, วัน
                var date = new Date(year, month - 1, day);

                // เพิ่มเดือนตาม period ที่ใส่
                date.setMonth(date.getMonth() + parseInt(period));

                // แปลงวันที่กลับเป็นรูปแบบ day/month/year
                var newDate = ('0' + date.getDate()).slice(-2) + '/' + ('0' + (date.getMonth() + 1)).slice(-2) + '/' + date.getFullYear();

                // ใส่วันที่ที่คำนวณในฟิลด์ contract_date_to
                $('#contract_date_to').val(newDate);
            }
        });
        var url = "/room/insert_contract";

        $('#form_contract').on('submit', function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
            
            if(!this.checkValidity()) {
                // ถ้าฟอร์มไม่ถูกต้อง
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }

            
            if("{{$room->status}}" == 2 ){   // ถ้าทำสัญญาแล้ว ให้เรียกใช้ funtion get_contract()
                
                url = "/room/update_contract/{{ @$contract->id }}";
                
            }
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการเพิ่ม สัญญา หรือไม่?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ตกลง',
                cancelButtonText: 'ยกเลิก',
                showDenyButton: false,
                didOpen: () => {
                    // โฟกัสที่ปุ่ม confirm
                    Swal.getConfirmButton().focus();
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url, // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                        type: 'POST',
                        data: new FormData(this), // FormData เพื่อส่งสลิปโอนเงินได้ (ชำระค่าประกันพร้อมทำสัญญาในฟอร์มนี้แล้ว ไม่ต้องเปิด modal ชำระแยก)
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            if (response && response.success === false) {
                                return Swal.fire({ html: `<div style="color:red; font-size: 20px;">${response.message}</div>`, icon: 'error' });
                            }
                            // $('#form_contract')[0].reset();
                            loadData(page);
                            summary();
                            Swal.fire('เพิ่มสัญญาเรียบร้อยแล้ว', '', 'success').then((result) => {
                                // location.reload();
                                get_contract();

                            });
                                
                                // $('#room-rental-contract').html('');
                            // }
                        },
                        error: function (xhr) {
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                let messages = '';
                                $.each(xhr.responseJSON.errors, function (key, value) {
                                    messages += value + '<br>';
                                });

                                Swal.fire({
                                    title: 'เกิดข้อผิดพลาด',
                                    html: messages,
                                    icon: 'error',
                                });
                            } else {
                                Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                                console.error('เกิดข้อผิดพลาด:', xhr);
                            }
                        }
                    });
                } else if (result.isDismissed) {
                    // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
                }
            });
        });
        function change_room(){
            $('#change_room_btn').prop('disabled', false);
        }
        $(document).ready(function() {
            // $('#change_room').select2({
            //     placeholder: 'เลือกห้อง',
            //     dropdownParent: $('#insurance'),
            //     allowClear: true
            // });
        });
        $('#bs-datepicker-format2').datepicker({
            format: 'dd/mm/yyyy', // กำหนดรูปแบบวันที่
            autoclose: true,      // ปิด datepicker เมื่อเลือกวันที่
            todayHighlight: true  // ไฮไลต์วันที่ปัจจุบัน
        });
        $('#bs-datepicker-basic').datepicker({
            format: 'mm/dd/yyyy', // Set the date format
            autoclose: true        // Close the datepicker when a date is selected
        });
        // dropdownParent = modal ที่ครอบอยู่ ไม่งั้นรายการเดือนจะไปโผล่หลัง modal (เลือกไม่ได้)
        var select2monthModal = $('#select2month').closest('.modal');
        // แสดงวงเล็บสถานะบิลเป็นตัวอักษรสี: ค้างชำระ = แดง, ชำระโดยพนักงาน = เหลือง
        function formatBillMonth(opt) {
            if (!opt.id) return opt.text;
            var status = $(opt.element).data('status');
            var cls = { overdue: 'text-danger', pending: 'text-warning' }[status];
            if (!cls) return opt.text;
            var m = opt.text.match(/^(.*?)(\s*\(.*\))$/);
            if (!m) return opt.text;
            return $('<span>').text(m[1]).append($('<span class="bill-month-status">').addClass(cls).text(m[2]));
        }
        $('#select2month').select2({
            dropdownParent: select2monthModal.length ? select2monthModal : $(document.body),
            width: '100%',
            templateResult: formatBillMonth,
            templateSelection: formatBillMonth
        }); // ปัญหาเลื่อน modal ไม่ได้ตอนเปิด dropdown แก้รวมไว้ที่ layout/inc_js
        // $('#select2RenterDetail').select2();
        $('#select2RenterContract').select2();
        // $('#select2RenterContract2').select2();
        
        // function deleteReserve() 
        // {
        //     // var deposit_reserve_refund = $('input[name="deposit_reserve_refund"]:checked').val();
        //     Swal.fire({
        //         title: 'ยืนยันการดำเนินการ?',
        //         text: 'คุณต้องการ ยกเลิก การจอง หรือไม่?',
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonText: 'ตกลง',
        //         cancelButtonText: 'ยกเลิก',
        //         showDenyButton: false,
        //         didOpen: () => {
        //             // โฟกัสที่ปุ่ม confirm
        //             Swal.getConfirmButton().focus();
        //         }
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             $.ajax({
        //                 url: "{{$page_url}}/delete-reserve/{{ $room->occupancy_id }}", // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
        //                 type: 'POST',
        //                 data: {
        //                     _token : "{{ csrf_token() }}",
        //                     deposit_reserve_refund : 2
        //                 },
        //                 success: function(response) {
        //                     if(response.message == null){
        //                         Swal.fire('ยกเลิกการจองเรียบร้อยแล้ว', '', 'success').then((result) => {
        //                             window.location.href = '/room';
        //                         });
        //                     }else{
        //                         Swal.fire({ html: `<div style="color:red; font-size: 20px;">${response.message}</div>`, icon: 'error'} );
        //                     }
        //                 },
        //                 error: function (xhr) {
        //                     if (xhr.responseJSON && xhr.responseJSON.errors) {
        //                         let messages = '';
        //                         $.each(xhr.responseJSON.errors, function (key, value) {
        //                             messages += value + '<br>';
        //                         });

        //                         Swal.fire({
        //                             title: 'เกิดข้อผิดพลาด',
        //                             html: messages,
        //                             icon: 'error',
        //                         });
        //                     } else {
        //                         Swal.fire('เกิดข้อผิดพลาด', '', 'error');
        //                         console.error('เกิดข้อผิดพลาด:', xhr);
        //                     }
        //                 }
        //             });
        //         } else if (result.isDismissed) {
        //             // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
        //         }
        //     });
        // }

</script>