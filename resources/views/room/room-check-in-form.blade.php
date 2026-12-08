<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
    @include('layout/inc_header')
    <title>Dashboard - CRM | Vuexy - Bootstrap Admin Template</title>
</head>

<div id="loadingOverlay" style="display: none;">
  <div class="spinner"></div>
</div>

{{-- jQuery โหลดจาก parent แล้ว ห้าม include ซ้ำเพราะจะ reset global ajax handlers --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
  /* พื้นหลังทึบ */
  #loadingOverlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.8);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* สปินเนอร์หมุน */
  .spinner {
    border: 8px solid #f3f3f3;
    border-top: 8px solid #28c76f;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
</style>
<style>
    .bootstrap-tagsinput {
      width: 100%;
    }
    .bootstrap-tagsinput .tag.invalid {
      background-color: #dc3545 !important;
      color: white;
    }

    .bootstrap-tagsinput .tag {
        color: white !important; 
        background-color: #007bff !important; 
        padding: 5px;
        border-radius: 4px;
        margin-right: 2px;
    }

    .bootstrap-tagsinput .tag.invalid {
        background-color: #dc3545 !important; /* สีแดง */
        color: white !important;
    }
    select#selectAllRooms + .ts-wrapper .ts-control .item {
        background-color: #0d6efd !important; /* ฟ้าแบบ Bootstrap Primary */
        color: #fff !important;               /* ตัวหนังสือขาว */
        border-radius: 12px;                  /* มุมโค้ง */
        padding: 4px 10px;
        margin: 2px;
        font-weight: 500;
    }
    select#selectAllRooms + .ts-wrapper .ts-control .item:hover {
        background-color: #0e5ed7 !important; /* เขียวเข้มขึ้น */
    }
  </style>
  
<style>
    .table-detail {
        border-collapse: collapse; /* รวมเส้นขอบของตาราง */
        border-radius: 5px;
        overflow: hidden;
    }
    .table-detail th, .table-detail td {
        border: 1px solid #d9d9d9 !important; /* กำหนดเส้นขอบของ th และ td */
    }
    .table-detail th {
        vertical-align: middle;
        font-weight: 500;
        font-size: 16px;
        color: black !important;
    }
    .new_box .col-md-6 {
        padding: 5px 12px;
    }
    .table th {
        font-size: 17px;
        font-weight: bold;
        border: 1px solid #dbdade
    }
    .border-dbdade th {
        border: 1px solid #dbdade
    }
    .border-dbdade td {
        border: 1px solid #dbdade
    }
    .modalHeadDecor .modal-header {
        padding: 0;
    }

    .modalHeadDecor .modal-title {
        padding: 1.25rem 0.5rem 1.25rem 1.25rem;
        color: white;
        background-color: #54BAB9;
        position: relative;
    }

    .modalHeadDecor .modal-title::after {
        position: absolute;
        top: 0;
        right: -64px;
        content: '';
        width: 0;
        height: 0;
        border-top: 67px solid #54BAB9;
        border-right: 65px solid transparent;
    }

    #pills-tablayout button {
        background: transparent;
    }

    #pills-tablayout button.active {
        color: #54BAB9 !important;
    }

    .select-floor {
        width: 100px;
    }

    .box {
        display: none;
    }

    @media screen and (min-width:1024px) {
        .col-lg5 {
            width: calc(100%/5);
        }
    }


    @media screen and (max-width:767px) {
        .select-floor {
            width: 100%;
        }
    }
</style>
<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('layout/inc_sidemenu')
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                @include('layout/inc_topmenu')

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row ">
                            <div class="col-sm-12">
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <div class="col-sm-12">
                                            <h4 class="mb-0">
                                                <i class="tf-icons ti ti-sitemap text-main ti-xl me-2"></i>
                                                ทำสัญญาเข้าพัก ห้อง
                                                {{ $room->name ?? '' }}
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="card-body"> 
                                        {{-- insert_renter --}}
                                    <form id="insert_check_in">
                                    <div class="tab-content p-0" id="pills-tabContent">
                                        @csrf
                                        @php
                                            // ข้อมูลทดสอบ (สุ่ม) เหมือนหน้าจอง — ถ้าปิดโหมด ค่าทั้งหมดเป็นค่าว่าง
                                            $td = \App\Services\TestData::values();
                                            $t_name           = $td['name'];
                                            $t_surname        = $td['surname'];
                                            $t_phone          = $td['phone'];
                                            $t_id_code_number = $td['id_card_number'];
                                            $t_address        = $td['address'];

                                            // ฟิลด์ที่มีเฉพาะหน้าเข้าพัก เติมให้กดบันทึกได้เลยตอนเปิดโหมดข้อมูลทดสอบ
                                            $t_period = session('test_data_mode') ? 12 : '';
                                            $t_security_deposit = session('test_data_mode') ? (int) $room->rent : '';
                                        @endphp
                                            {{-- อันนี้แหละ หน้า สัญญาเช่า -> Form ทำสัญญา --}}
                                            {{-- อันนี้แหละ หน้า สัญญาเช่า -> Form ทำสัญญา --}}
                                            {{-- อันนี้แหละ หน้า สัญญาเช่า -> Form ทำสัญญา --}}
                                            
                                        <div class="m-2" style="border: 1px solid #dbdbdb;border-radius: 5px;">
                                            <h5 class="border-bottom p-2" style="background-color: rgb(255, 248, 237);;">
                                                <i class="tf-icons ti ti-user text-main" style="font-size: 25px;vertical-align: baseline;"></i>
                                                ข้อมูลส่วนตัว
                                            </h5>

                                            @if (@$check_in)
                                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                                            <div class="row g-3 p-4 pt-1">
                                                <div class="col-sm-2">
                                                    <label for="exampleFormControlSelect1" class="form-label">คำนำหน้า</label>
                                                    <select name="prefix" class="form-select" id="exampleFormControlSelect1"
                                                        aria-label="Default select example">
                                                        <option value="บริษัท" selected>บริษัท</option>
                                                        <option value="นาย">นาย</option>
                                                        <option value="นางสาว">นางสาว</option>
                                                        <option value="นาง">นาง</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-5">
                                                    <label for="exampleFormControlInput1" class="form-label">ชื่อจริง</label><span class="text-danger">*</span></label>
                                                    <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="" value="{{ $t_name }}" required/>
                                                </div>
                                                <div class="col-sm-5">
                                                    <label for="exampleFormControlInput2" class="form-label">นามสกุล</label><span class="text-danger">*</span>
                                                    <input type="text" name="surname" class="form-control" id="exampleFormControlInput2" placeholder="" value="{{ $t_surname }}" required/>
                                                </div>
                                            @else
                                                <div class="col-sm-5">
                                                    <label for="exampleFormControlInput1" class="form-label">ชื่อผู้เข้าพัก</label>
                                                    <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="" value="{{ @$contract->full_name }}" />
                                                </div>
                                            @endif
                                            
                                            <div class="col-sm-7">
                                                <label for="exampleFormControlInput2" class="form-label">ที่อยู่ผู้เข้าพัก</label>
                                                <input type="text" name="address" class="form-control" id="exampleFormControlInput2" placeholder="" value="{{ @$contract->address ?: $t_address }}" />
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="exampleFormControlInput3" class="form-label">เบอร์โทรผู้เข้าพัก<span class="text-danger">*</span></label>
                                                <input type="text" name="phone" class="form-control" id="exampleFormControlInput3" placeholder="" oninput="this.value=this.value.slice(0,10);" value="{{ @$contract->phone ?: $t_phone }}" pattern="^\d{9,10}$" required />
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="exampleFormControlInput4" class="form-label">เลขบัตรประชาชน/Passport<span class="text-danger">*</span></label>
                                                <input type="text" name="id_card_number" class="form-control" id="exampleFormControlInput4" placeholder="" oninput="this.value = this.value.replace(/[^0-9a-zA-Z฀-๿]/g, '').slice(0,13);" value="{{ @$contract->id_card_number ?: $t_id_code_number }}" required/>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="contract_date" class="form-label">วันที่ทำสัญญา</label>
                                                <input type="text" name="contract_date" class="form-control" placeholder="" id="contract_date" required autocomplete="off" value="{{ @$contract->contract_date != null ? date('d/m/Y', strtotime($contract->contract_date)) : date('d/m/Y'); }}"/>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label">ระยะเวลาสัญญา(เดือน)</label>
                                                <input type="number" name="period" class="form-control" placeholder="" value="{{ @$contract->period ?: $t_period }}" required id="period"/>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="contract_date_to" class="form-label">วันที่สิ้นสุดสัญญา </label>
                                                <input type="text" name="contract_date_to" class="form-control" placeholder="" id="contract_date_to" required autocomplete="off" value=""/>
                                            </div>
                                            <div></div>
                                            @if (@$room->status != 2)
                                            <table class="table table-detail table-bordered" id="discount-table">
                                                <tbody>
                                                    {{-- แสดงค่าเช่าแยกแถวตาม setting ค่าเช่าห้อง (ค่าเช่าห้อง / เฟอร์นิเจอร์ / แอร์)
                                                         เฟอร์นิเจอร์/แอร์ ติ๊กเลือกได้ว่าจะเอาในบิลไหม (default ทุกเดือนของผู้เช่ารายนี้) ค่าเช่าห้องเอาเสมอ --}}
                                                    <tr>
                                                        <td>ค่าเช่าห้อง (บาท/เดือน)</td>
                                                        <td class="text-end" width="18%">
                                                            {{ number_format($room->rent) }}
                                                            <input type="hidden" id="room-rent" data-base="{{ (float) $room->rent }}" value="{{ $room->rent+$room->furniture_rental+$room->air_rental }}">
                                                        </td>
                                                    </tr>
                                                    @include('room/partials/rent-item-rows', ['contract_key' => 1])
                                            
                                                    <tr>
                                                        <td class="align-top">
                                                            <div class="row js-sd-list-service">
                                                                <div class="col-sm-12">
                                                                    <label class="form-label" style="margin-bottom: 12px;">ค่าบริการ</label>
                                                                </div>
                                                                @foreach ($service as $ser)
                                                                    <div class="col-sm-12">
                                                                        <input 
                                                                            name="ref_service_id[]"
                                                                            type="checkbox" 
                                                                            class="form-check-input mb-3" 
                                                                            id="service_checkbox_{{ $ser->id }}" 
                                                                            value="{{ $ser->id }}" 
                                                                            @if (in_array($ser->id, $room_has_service)) checked @endif
                                                                            oninput="calculateTotal()"
                                                                        >
                                                                        <label class="custom-option-header" for="service_checkbox_{{ $ser->id }}">
                                                                            <span class="h6 mb-0">&nbsp;{{ $ser->name }}</span>
                                                                        </label>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="quickAddServiceDiscount('service', this)">
                                                                <i class="ti ti-plus me-1"></i> เพิ่มค่าบริการ
                                                            </button>
                                                        </td>

                                                        <td class="text-end js-sd-prices-service">
                                                            <label class="form-label"> &nbsp; </label>
                                                                @foreach ($service as $ser2)
                                                                    {{-- <div class="col-sm-12"> --}}

                                                                        <input 
                                                                            name="service_price[{{$ser2->id}}]"
                                                                            type="number" 
                                                                            class="form-control text-end" 
                                                                            id="service_price_{{ $ser2->id }}" 
                                                                            value="{{ number_format($ser2->price) }}" 
                                                                            oninput="calculateTotal()"
                                                                        >
                                                                    {{-- </div> --}}
                                                                @endforeach
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="align-top">
                                                            <div class="row js-sd-list-discount">
                                                                <div class="col-sm-12">
                                                                    <label class="form-label" style="margin-bottom: 12px;">ส่วนลด</label>
                                                                </div>
                                                                @foreach ($discount as $dis)
                                                                    <div class="col-sm-12">
                                                                        <input 
                                                                            name="ref_discount_id[]"
                                                                            type="checkbox" 
                                                                            class="form-check-input mb-3" 
                                                                            id="discount_checkbox_{{ $dis->id }}" 
                                                                            value="{{ $dis->id }}" 
                                                                            @if (in_array($dis->id, $room_has_discount)) checked @endif
                                                                            oninput="calculateTotal()"
                                                                        >
                                                                        <label class="custom-option-header" for="discount_checkbox_{{ $dis->id }}">
                                                                            <span class="h6 mb-0">&nbsp;{{ $dis->name }}</span>
                                                                        </label>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="quickAddServiceDiscount('discount', this)">
                                                                <i class="ti ti-plus me-1"></i> เพิ่มส่วนลด
                                                            </button>
                                                        </td>

                                                        <td class="text-end js-sd-prices-discount">
                                                            <label class="form-label"> &nbsp; </label>
                                                                @foreach ($discount as $dis2)
                                                                    {{-- <div class="col-sm-12"> --}}

                                                                        <input 
                                                                            name="discount_price[{{$dis2->id}}]"
                                                                            type="number" 
                                                                            class="form-control text-end" 
                                                                            id="discount_price_{{ $dis2->id }}" 
                                                                            value="{{ number_format($dis2->price) }}" 
                                                                            oninput="calculateTotal()"
                                                                        >
                                                                    {{-- </div> --}}
                                                                @endforeach
                                                        </td>
                                                    </tr>
                                                <tfoot>
                                                    <tr>
                                                        <th>รวม</th>
                                                        <th class="text-end fw-bold" id="total-price">0</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            @include('room/partials/service-discount-quick-add')
                                            <div></div>
                                            <div></div>
                                            {{-- <div class="col-sm-6">
                                                <label for="security_deposit" class="form-label">เงินประกันห้อง(บาท)</label>
                                                <input type="text" name="contract[1][security_deposit]" class="form-control" id="security_deposit" placeholder="" value="" required/>
                                            </div> --}}
                                            <div class="row" id="deposit-list">
                                                <div class="col-md-12 deposit-item mb-2">
                                                    <input type="hidden" name="contract[1][deposit][0][title]" class="form-control" required value="เงินประกันห้อง" />
                                                    <div class="col-md-12">
                                                        <label class="form-label">เงินประกันห้อง (บาท)</label>
                                                        <input type="number" name="contract[1][deposit][0][security_deposit]" class="form-control" placeholder="เงินประกันห้อง (บาท)" value="{{ $t_security_deposit }}" required />
                                                    </div>
                                                </div>
                                                {{-- ค่าคีย์การ์ด ไม่บังคับ — ว่าง/0 ไม่สร้างรายการในบิล (insert_contract) --}}
                                                <div class="col-md-12 deposit-item mb-2">
                                                    <input type="hidden" name="contract[1][deposit][1][title]" class="form-control" required value="ค่าคีย์การ์ด" />
                                                    <div class="col-md-12">
                                                        <label class="form-label">ค่าคีย์การ์ด (บาท)</label>
                                                        <input type="number" name="contract[1][deposit][1][security_deposit]" class="form-control" placeholder="ค่าคีย์การ์ด (บาท)" value="" />
                                                    </div>
                                                </div>
                                            </div>
                                                <!-- ปุ่มเพิ่มรายการ -->
                                            <div class="col-sm-12 text-end mb-3">
                                                <button type="button" id="add_expenses" class="btn btn-sm btn-warning">
                                                    <i class="ti ti-plus"></i> เพิ่มรายการอื่น
                                                </button>
                                            </div>
                                            <div></div>
                                    {{-- jQuery โหลดจาก parent แล้ว ห้าม include ซ้ำ --}}
                                    <script>
                                    // jQuery โหลดท้ายหน้า (layout/inc_js) → รอ DOMContentLoaded ก่อนใช้ $
                                    document.addEventListener('DOMContentLoaded', function () {
                                        let depositIndex = 2; // 0 = เงินประกันห้อง, 1 = ค่าคีย์การ์ด

                                        // กดเพิ่มรายการใหม่
                                        $('#add_expenses').on('click', function () {
                                        const html = `
                                            <div class="col-md-12 deposit-item mb-2">
                                            <div class="row">
                                                <div class="col-md-6">
                                                <label class="form-label">ชื่อรายการ</label>
                                                <input type="text" name="contract[1][deposit][${depositIndex}][title]" class="form-control" placeholder="เช่น เงินประกันคีย์การ์ด" required />
                                                </div>
                                                <div class="col-md-4">
                                                <label class="form-label">จำนวนเงิน (บาท)</label>
                                                <input type="number" name="contract[1][deposit][${depositIndex}][security_deposit]" class="form-control" required />
                                                </div>
                                                <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-expense">
                                                    ลบ
                                                </button>
                                                </div>
                                            </div>
                                            </div>
                                        `;
                                        $('#deposit-list').append(html);
                                        depositIndex++;
                                        });

                                        // กดลบ
                                        $('#deposit-list').on('click', '.remove-expense', function () {
                                        $(this).closest('.deposit-item').remove();
                                        });
                                    });
                                    </script>

                                            <!-- Container where new items will be appended -->
                                            <div id="expenses-list"></div>

                                            <!-- Template for the new expense item (hidden by default) -->
                                            <div id="new-expense-template" style="display: none;">
                                                <div class="expense-row d-flex mb-2">
                                                    <div class="col-sm-2">
                                                        <button
                                                            class="btn btn-sm buttons-collection btn-danger waves-effect waves-light me-2 remove-expense"
                                                            tabindex="0" aria-controls="DataTables_Table_0"
                                                            type="button" aria-haspopup="dialog"
                                                            aria-expanded="false">
                                                            <span>
                                                                <i class="ti ti-subtract"></i> ลบรายการ
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div class="col-sm-4 text-end me-2 d-flex align-items-center">
                                                        <input type="text" class="form-control" placeholder="รายละเอียด" />
                                                    </div>
                                                    <div class="col-sm-3 text-end me-2 d-flex align-items-center">
                                                        <input type="number" class="form-control" placeholder="จำนวนเงิน(บาท)" />
                                                    </div>
                                                    
                                                </div>
                                            </div>

                                            {{-- <div class="col-sm-6">
                                                <label for="deduction_booking_amount" class="form-label">ยอดยกจากค่าจองห้อง(บาท)</label>
                                                <input type="text" name="contract[1][deduction_booking_amount]" class="form-control" id="deduction_booking_amount" placeholder="" value="{{ @$contract->deposit }}" />
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="deduction_booking_date" class="form-label">หักค่าจองห้องเมื่อวันที่</label>
                                                <input type="text" name="contract[1][deduction_booking_date]" class="form-control" id="deduction_booking_date" placeholder="" autocomplete="off" value="{{ @$contract->payment_received_date != null ? date('d/m/Y', strtotime($contract->payment_received_date)) : ''; }}"/>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="receipt_no" class="form-label">อ้างอิงจากใบเสร็จค่าจองเลขที่</label>
                                                <input type="text" name="contract[1][receipt_no]" class="form-control" id="receipt_no" placeholder="" value="{{ @$receipt->receipt_number }}"/>
                                            </div> --}}
                                            @endif

                                            <div></div>
                                            <div class="col-sm-6">
                                                <label for="water_meter_start_living" class="form-label">เลขมิเตอร์น้ำประปา(เข้าพัก)*</label>
                                                <input type="text" name="contract[1][water_meter_start_living]" class="form-control" id="water_meter_start_living" placeholder="" value="{{ @$contract->water_meter_start_living ?? $meter->water_unit }}"/>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="electricity_meter_start_living" class="form-label">เลขมิเตอร์ค่าไฟ(เข้าพัก)*</label>
                                                <input type="text" name="contract[1][electricity_meter_start_living]" class="form-control" placeholder="" required readonly style="background-color:#efeef0;color:#6f6b7d;cursor:not-allowed;" value="{{ @$contract->electricity_meter_start_living ?? $meter->electricity_unit }}"/>
                                            </div>
                                            <div class="col-sm-12">
                                                <label for="" class="form-label">หมายเหตุ</label>
                                                <textarea name="remark" class="form-control"></textarea>
                                            </div>
                                            
                                            <!-- JavaScript คำนวณวันสิ้นสุดสัญญาอัตโนมัติ -->
                                            <script>
                                            // ใช้ vanilla JS ไม่พึ่ง jQuery (กัน race condition กับ inc_js)
                                            function updateContractDateTo() {
                                                const cdEl = document.getElementById('contract_date');
                                                const pdEl = document.getElementById('period');
                                                const toEl = document.getElementById('contract_date_to');
                                                if (!cdEl || !pdEl || !toEl) return;

                                                const dateStr = cdEl.value;
                                                const periodMonths = parseInt(pdEl.value, 10);
                                                if (!dateStr || !periodMonths || isNaN(periodMonths)) return;

                                                const parts = dateStr.split('/');
                                                if (parts.length !== 3) return;
                                                const day = parseInt(parts[0], 10);
                                                const mon = parseInt(parts[1], 10) - 1;
                                                const yr  = parseInt(parts[2], 10);
                                                const d = new Date(yr, mon, day);
                                                d.setMonth(d.getMonth() + periodMonths);

                                                const dd = String(d.getDate()).padStart(2, '0');
                                                const mm = String(d.getMonth() + 1).padStart(2, '0');
                                                const yyyy = d.getFullYear();
                                                toEl.value = `${dd}/${mm}/${yyyy}`;
                                            }

                                            function initContractFormScript() {
                                                const cdEl = document.getElementById('contract_date');
                                                const pdEl = document.getElementById('period');
                                                if (cdEl) cdEl.addEventListener('input', updateContractDateTo);
                                                if (pdEl) pdEl.addEventListener('input', updateContractDateTo);
                                                updateContractDateTo(); // คำนวณครั้งแรก
                                            }

                                            if (document.readyState === 'loading') {
                                                document.addEventListener('DOMContentLoaded', initContractFormScript);
                                            } else {
                                                initContractFormScript();
                                            }
                                            </script>
                                            
                                            <script>
                                                // $('#deduction_booking_date').datepicker({
                                                //     format: 'dd/mm/yyyy', // กำหนดรูปแบบวันที่
                                                //     autoclose: true,      // ปิด datepicker เมื่อเลือกวันที่
                                                //     todayHighlight: true  // ไฮไลต์วันที่ปัจจุบัน
                                                // });
                                            </script>
                                            <script>
                                                flatpickr('#contract_date', {
                                                    dateFormat: 'd/m/Y',
                                                    allowInput: true,
                                                    onChange: function() { updateContractDateTo(); }
                                                });
                                            </script>
                                            {{-- <script>
                                                $('#edit_asset').on('submit', function(event) {

                                                        event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
                                                        if(!this.checkValidity()) {
                                                            // ถ้าฟอร์มไม่ถูกต้อง
                                                            this.reportValidity();
                                                            return console.log('ฟอร์มไม่ถูกต้อง');
                                                        }
                                                        // return alert(123);
                                                        Swal.fire({
                                                            title: 'ยืนยันการดำเนินการ?',
                                                            text: 'คุณต้องการ แก้ไข ทรัพย์สิน หรือไม่?',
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
                                                                    url: '{{$page_url}}/asset/{{$room->id}}', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                                                                    type: 'POST',
                                                                    data: $(this).serialize(),
                                                                    success: function(response) {
                                                                        if(response == true){
                                                                            Swal.fire('แก้ไข ทรัพย์สิน เรียบร้อยแล้ว', '', 'success');
                                                                            loadData(page);
                                                                            view('{{$room->id}}');
                                                                        }
                                                                    },
                                                                    error: function(error) {
                                                                        Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                                                                        console.error('เกิดข้อผิดพลาด:', error);
                                                                    }
                                                                });
                                                            } else if (result.isDismissed) {
                                                                // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
                                                            }
                                                        });
                                                    });
                                                    
                                            </script> --}}
                                            {{-- ชำระค่าประกันพร้อมทำสัญญา (แบบเดียวกับหน้าจอง) — insert_contract ออกใบเสร็จให้เมื่อมี payment_channel --}}
                                            @if (@$room->status != 2 && Gate::allows('permission', \App\Models\Permission::DEPOSIT_PAYMENT))
                                            <div class="col-sm-12">
                                            <div class="mt-2" style="border: 1px solid #dbdbdb;border-radius: 5px;">
                                                <h5 class="border-bottom p-2" style="background-color: rgb(255, 248, 237);">
                                                    <i class="tf-icons ti ti-device-ipad-dollar text-main" style="font-size: 25px;vertical-align: baseline;"></i>
                                                    รายละเอียดการชำระเงิน
                                                </h5>
                                                <div class="px-4 pt-2 pb-3">
                                                    <b class="text-black d-block mb-2">การชำระค่าประกัน</b>
                                                    <div class="form-check form-check-inline me-5">
                                                        <input name="checkin_pay_status" class="form-check-input checkin_pay_status" type="radio" id="checkin_pay_status_1" value="1" checked>
                                                        <label class="form-check-label" for="checkin_pay_status_1">ชำระค่าประกันเลย</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input name="checkin_pay_status" class="form-check-input checkin_pay_status" type="radio" id="checkin_pay_status_2" value="2">
                                                        <label class="form-check-label" for="checkin_pay_status_2">ยังไม่ชำระ</label>
                                                    </div>
                                                </div>
                                                <div class="px-4 pb-4" id="checkinPaymentSection">
                                                    <div>
                                                        <div class="mt-2">
                                                            <b class="text-black d-block mb-2">รูปแบบการชำระเงิน</b>
                                                            <div class="form-check form-check-inline me-5">
                                                                <input name="payment_format" class="form-check-input checkin_payment_format" type="radio" id="checkin_payFull" value="1" checked>
                                                                <label class="form-check-label" for="checkin_payFull">จ่ายเต็มจำนวน</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input name="payment_format" class="form-check-input checkin_payment_format" type="radio" id="checkin_paySplit" value="2">
                                                                <label class="form-check-label" for="checkin_paySplit">แบ่งจ่าย</label>
                                                            </div>
                                                        </div>
                                                        <!-- แสดงเมื่อเลือก แบ่งจ่าย -->
                                                        <div class="col-sm-6 mt-3" id="checkinSplitSection" style="display:none;">
                                                            <label for="checkin_pay_amount" class="form-label">ยอดที่ชำระครั้งนี้ (บาท) <span class="text-danger">*</span></label>
                                                            <input type="number" name="pay_amount" class="form-control" id="checkin_pay_amount" min="1" step="any" autocomplete="off"/>
                                                            <div class="form-text">ยอดที่เหลือไปชำระต่อได้ที่หน้าห้องพัก (แก้ไขการชำระเงิน)</div>
                                                        </div>

                                                        <div class="mt-4">
                                                            <b class="text-black d-block mb-2">วิธีการชำระเงิน</b>
                                                            <div class="form-check form-check-inline me-5">
                                                                <input name="payment_channel" class="form-check-input checkin_payment_channel" type="radio" id="checkin_payByCash" value="1" checked>
                                                                <label class="form-check-label" for="checkin_payByCash">เงินสด</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input name="payment_channel" class="form-check-input checkin_payment_channel" type="radio" id="checkin_payByTransfer" value="2">
                                                                <label class="form-check-label" for="checkin_payByTransfer">โอนเงิน</label>
                                                            </div>
                                                        </div>

                                                        <div class="row g-3 mt-1">
                                                            <div class="col-sm-6">
                                                                <label for="checkin_payment_date" class="form-label"><span id="checkin_payment_date_label">วันที่ชำระเงิน</span> <span class="text-danger">*</span></label>
                                                                <input type="text" name="payment_date" class="form-control" id="checkin_payment_date" autocomplete="off" value="{{ date('d/m/Y') }}" required/>
                                                            </div>
                                                        </div>
                                                        <!-- แสดงเมื่อเลือก โอนเงิน -->
                                                        <div class="row g-3 mt-0" id="checkinTransferSection" style="display:none;">
                                                            <div class="col-sm-6">
                                                                <label for="checkin_ref_bank_id" class="form-label">เลือกบัญชีธนาคาร <span class="text-danger">*</span></label>
                                                                <select class="form-select" name="ref_bank_id" id="checkin_ref_bank_id">
                                                                    @foreach ($bank as $r_bank)
                                                                        <option value="{{ $r_bank->id }}">{{ $r_bank->bank.' '.$r_bank->bank_account_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <label for="checkin_transfer_time" class="form-label">เวลาโอนเงิน <span class="text-danger">*</span></label>
                                                                <input type="time" name="transfer_time" class="form-control" id="checkin_transfer_time" autocomplete="off"/>
                                                            </div>
                                                            <div class="col-sm-9">
                                                                <label for="checkin_evidence_of_money_transfer" class="form-label">แนบหลักฐานการโอน</label>
                                                                <input type="file" name="evidence_of_money_transfer" class="form-control" id="checkin_evidence_of_money_transfer" accept="image/*">
                                                            </div>
                                                        </div>

                                                        <div class="mt-4 pt-3 border-top text-center">
                                                            <h5 class="text-danger mb-1">ยอดชำระค่าประกันทั้งหมด&nbsp; <span id="checkin_deposit_total">0</span> &nbsp;บาท</h5>
                                                            <div id="checkinSplitSummary" style="display:none;">
                                                                ชำระครั้งนี้ <b class="text-success" id="checkin_split_paid">0</b> บาท
                                                                &nbsp;|&nbsp; คงค้าง <b class="text-danger" id="checkin_split_balance">0</b> บาท
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                            <script>
                                                // ยอดชำระ = ผลรวมรายการเงินประกันทั้งหมด / แบ่งจ่าย = ยอดที่กรอก (insert_contract ไล่ตัดรายการให้)
                                                function checkinDepositTotal() {
                                                    let total = 0;
                                                    document.querySelectorAll('#deposit-list input[name$="[security_deposit]"]').forEach(function (el) {
                                                        total += parseFloat(el.value) || 0;
                                                    });
                                                    document.getElementById('checkin_deposit_total').textContent = total.toLocaleString();

                                                    const amountEl = document.getElementById('checkin_pay_amount');
                                                    amountEl.max = total; // แบ่งจ่ายห้ามเกินยอดค่าประกัน
                                                    const paid = parseFloat(amountEl.value) || 0;
                                                    document.getElementById('checkin_split_paid').textContent = paid.toLocaleString();
                                                    document.getElementById('checkin_split_balance').textContent = Math.max(total - paid, 0).toLocaleString();
                                                }
                                                // ยังไม่ชำระ = disable ทั้งส่วน ไม่ส่ง payment_channel → ทำสัญญาอย่างเดียว (ชำระภายหลังที่หน้าห้องพัก)
                                                function checkinTogglePayment() {
                                                    const payNow = $('.checkin_pay_status:checked').val() === '1';
                                                    const transfer = $('.checkin_payment_channel:checked').val() === '2';
                                                    $('#checkinPaymentSection').toggle(payNow).find('input, select').prop('disabled', !payNow);
                                                    $('#checkinTransferSection').toggle(transfer).find('input, select').prop('disabled', !payNow || !transfer);
                                                    $('#checkin_ref_bank_id, #checkin_transfer_time').prop('required', payNow && transfer);
                                                    $('#checkin_payment_date_label').text(transfer ? 'วันที่โอนเงิน' : 'วันที่ชำระเงิน');

                                                    const split = $('.checkin_payment_format:checked').val() === '2';
                                                    $('#checkinSplitSection, #checkinSplitSummary').toggle(split);
                                                    $('#checkin_pay_amount').prop('disabled', !payNow || !split).prop('required', payNow && split);
                                                }
                                                // jQuery โหลดท้ายหน้า (layout/inc_js) → ต้องรอ DOMContentLoaded ก่อนใช้ $
                                                document.addEventListener('DOMContentLoaded', function () {
                                                    $(document).on('change', '.checkin_pay_status, .checkin_payment_channel, .checkin_payment_format', checkinTogglePayment);
                                                    $(document).on('input', '#deposit-list input, #checkin_pay_amount', checkinDepositTotal);
                                                    $(document).on('click', '#add_expenses, #deposit-list .remove-expense', function () { setTimeout(checkinDepositTotal); });
                                                    flatpickr('#checkin_payment_date', { dateFormat: 'd/m/Y', allowInput: true });
                                                    checkinTogglePayment();
                                                    checkinDepositTotal();
                                                });
                                            </script>
                                            @endif
                                                <div class="modal-footer rounded-0 justify-content-center">
                                                    {{-- <button type="button" class="btn btn-label-secondary me-2">ปิด</button> --}}
                                                    <button type="submit" class="btn btn-main">บันทึก</button>
                                                </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- / Content -->

                    <!-- Footer -->
                    @include('layout/inc_footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    
    {{-- ///////////////////////////////////////////////////////////// --}}
    {{-- @include('room/add-renter') --}}
    {{-- ///////////////////////////////////////////////////////////// --}}

    <!-- / Layout wrapper -->
    @include('layout/inc_js')
</body>

</html>
<iframe id="print-iframe" style="display: none;"></iframe>
<script>
    
        const fpOpts = { dateFormat: 'd/m/Y', allowInput: true };
        flatpickr('#contract_date', { ...fpOpts, onChange: function() { updateContractDateTo(); } });
        flatpickr('#contract_date_to', fpOpts);
        // $('#exampleFormControlInput33').datepicker({
        //     format: 'dd/mm/yyyy', // กำหนดรูปแบบของวันที่
        //     todayBtn: "linked",   // เพิ่มปุ่มวันนี้
        //     clearBtn: true,       // เพิ่มปุ่มล้างข้อมูล
        //     autoclose: true       // เมื่อเลือกวันที่แล้วจะปิดปฏิทิน
        // })
        
        $('#insert_check_in').on('submit', function(event) {  // อันนี้คือ เพิ่มการจอง
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
            if(!this.checkValidity()) {
                // ถ้าฟอร์มไม่ถูกต้อง
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
                
            }
            
            var reserve_deposit = $('#reserve_deposit').val();
            if(reserve_deposit < 1){
                return Swal.fire('กรุณากรอก ค่ามัดจำ', '', 'warning');
            }

            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ เข้าพัก หรือไม่?',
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
                        url: '/room/check-in', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                        type: 'POST',
                        data: new FormData(this), // FormData เพื่อส่งสลิปโอนเงินได้ (ชำระค่าประกันพร้อมทำสัญญา)
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            if(response.message == null){
                                Swal.fire('เข้าพักเรียบร้อยแล้ว', '', 'success').then((result) => {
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
        });
    $(document).ready(function() {
        $('#select2Basic').on('change', function () {
            const provinceId = $(this).val();
            if (provinceId) {
            
                document.getElementById('loadingOverlay').style.display = 'flex';

            if (tomDistrict) {
                tomDistrict.destroy();
            }
            $('#select2District99').html('<option selected disabled hidden value="">เลือกอำเภอ</option>');

                $.ajax({
                    url: '/get-districts/' + provinceId,
                    type: 'GET',
                    success: function (data) {
                        data.forEach(function (district) {
                            $('#select2District99').append(
                                `<option value="${district.id}">${district.name_in_thai}</option>`
                            );
                        });

                        tomDistrict = new TomSelect("#select2District99", {
                            create: false,
                            maxItems: 1,
                            allowEmptyOption: true,
                            sortField: { field: "text", direction: "asc" }
                        });
                        document.getElementById('loadingOverlay').style.display = 'none';
                    }
                });
            }
        });

        $('#select2District99').on('change', function () {
            var districtId = $(this).val();
            
            if (districtId) {
            
                document.getElementById('loadingOverlay').style.display = 'flex';

            if (tomSubdistrict) {
                tomSubdistrict.destroy();
            }
            $('#select2Subdistrict').html('<option selected disabled hidden value="">เลือกตำบล</option>');

                $.ajax({
                    url: '/get-subdistricts/' + districtId,
                    type: 'GET',
                    success: function (data) {
                        data.forEach(function (subdistrict) {
                            $('#select2Subdistrict').append(
                                `<option value="${subdistrict.id}">${subdistrict.name_in_thai}</option>`
                            );
                        });

                        tomSubdistrict = new TomSelect("#select2Subdistrict", {
                            create: false,
                            maxItems: 1,
                            allowEmptyOption: true,
                            sortField: { field: "text", direction: "asc" }
                        });
                        document.getElementById('loadingOverlay').style.display = 'none';
                    }
                });
            }
        });

        $('#selectpickerBuilding').change(function() {
            var building = $(this).val();
            
            // เคลียร์ dropdown สำหรับตำบล
            $('#selectpickerFloor').empty().append('<option value="all">ทุกชั้น</option>');

            if(building == 'all'){
                $('#selectpickerFloor').prop('disabled', true);
                return;
            }
            if (building) {
                $.ajax({
                    url: '/get-floors/' + building,
                    type: 'GET',
                    success: function(data) {
                        $('#selectpickerFloor').prop('disabled', false);
                        data.forEach(function(floor) {
                            $('#selectpickerFloor').append('<option value="' + floor.id + '">' + floor.name + '</option>');
                        });
                    }
                });
            }
        });
        
        $('#select2Subdistrict').change(function() {
            var subdistrictsid = $(this).val();
            if (subdistrictsid) {
                $.ajax({
                    url: '/get-zipcode/' + subdistrictsid,
                    type: 'GET',
                    success: function(data) {
                        $('#zipcode').val(data);
                    }
                });
            }
        });
    });

    $(document).ready(function() {
        $('.user-tags').on('itemAdded', function (event) {
            const value = event.item;
            $.ajax({
            url: 'room/reserve/chec-user',
            method: 'POST',
            data: {
                keyword: value,
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                if (!res.found) {
                let tags = $('.bootstrap-tagsinput span.tag');
                    tags.each(function () {
                        if ($(this).text().trim() === value) {
                            $(this).addClass('invalid');
                        }
                    });
                }
            },
            error: function () {
                alert("เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์");
            }
            });
        });
    });

</script>