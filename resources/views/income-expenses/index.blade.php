<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
    @include('layout/inc_header')
    <title>Dashboard - CRM | Vuexy - Bootstrap Admin Template</title>
</head>
{{-- overlay ตอนกดบันทึกรายรับ/รายจ่าย (แบบเดียวกับหน้าบิล) --}}
<div id="loadingOverlay" style="display: none;">
    <div class="ie-spinner"></div>
</div>
<style>
    #loadingOverlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(234, 244, 255, 0.8);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .ie-spinner {
        border: 8px solid #f3f3f3;
        border-top: 8px solid #54BAB9;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        animation: ie-spin 1s linear infinite;
    }
    @keyframes ie-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
<style>
    .new_box .col-md-6 {
        padding: 5px 12px;
    }
    .table th {
        font-size: 17px;
        font-weight: bold;
    }
    .table td {
        padding-top: 14px;
        padding-bottom: 14px;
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

<link rel="stylesheet" href="assets/vendor/libs/select2/select2.css" />
<link rel="stylesheet" href="assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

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
                                        <div class="row g-3 justify-content-between">
                                            <div class="col-sm-12">
                                                <h4 class="mb-0">
                                                    <i class="tf-icons ti ti-calculator text-main ti-xl" style="margin-right: 10px;"></i>
                                                    รายรับ-รายจ่าย
                                                </h4>
                                            </div>
                                        </div>
                                </div>
                                    <div class="row border-bottom border-light p-3">

                                        <div class="row" id="summary">
                                            
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="input-group input-group-merge">
                                                    <span class="input-group-text" id="basic-addon-search31"><i class="ti ti-search"></i></span>
                                                    <input
                                                        name="search"
                                                        type="text"
                                                        class="form-control p_search"
                                                        placeholder="ค้นหาเลขที่/รายละเอียด"
                                                        aria-label="ค้นหาเลขที่/รายละเอียด"
                                                        oninput="loadData('{{$page_url}}/datatable')"
                                                        aria-describedby="basic-addon-search31" />
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <select onchange='loadData("{{$page_url}}/datatable")' name="ref_category_id" id="select2IEC2" class="select2 form-select form-select-lg p_search" data-allow-clear="true">
                                                    <option value="all">หมวดหมู่ทั้งหมด</option>
                                                    @foreach ($category as $cate)
                                                        {{-- ไม่แสดง "ย้ายออก" (id 4): ไม่มีใบเสร็จ ref_type_id 4 ในรายรับรายจ่าย เลือกแล้วไม่พบข้อมูล --}}
                                                        @continue($cate->id == 4)
                                                        <option value="{{$cate->id}}">{{$cate->name}}</option>
                                                    @endforeach
                                                    {{-- กรองตาม receipts.ref_type_id: 5 = ใบเสร็จผู้เช่าหนี, 7 = ใบย้ายออก --}}
                                                    <option value="5">ใบเสร็จผู้เช่าหนี</option>
                                                    <option value="7">ใบย้ายออก</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <select onchange='loadData("{{$page_url}}/datatable")' name="type" id="select2IE3" class="select2 form-select form-select-lg p_search" data-allow-clear="true">
                                                    {{-- ประเภทที่ไม่มีสิทธิ์ดู controller กรองออกให้อยู่แล้ว (IncomeExpenses::viewable) ตรงนี้แค่ไม่ให้เลือก --}}
                                                    <option value="all">รายรับ/รายจ่าย</option>
                                                    @can('permission', \App\Models\Permission::INCOME_VIEW)
                                                        <option value="1">รายรับ</option>
                                                    @endcan
                                                    @can('permission', \App\Models\Permission::EXPENSES_VIEW)
                                                        <option value="2">รายจ่าย</option>
                                                    @endcan
                                                </select>
                                            </div>
                                            {{-- ช่องทางการชำระ: กรองใน IncomeExpenses::scopeFilter (ช่องทาง 0 → ดูจากใบเสร็จ) --}}
                                            <div class="col-md-2">
                                                <select onchange='loadData("{{$page_url}}/datatable")' name="filter_payment_channel" id="select2IE4" class="select2 form-select form-select-lg p_search" data-allow-clear="true">
                                                    <option value="all">ชำระโดย: ทั้งหมด</option>
                                                    <option value="1">เงินสด</option>
                                                    <option value="2">โอนเงิน</option>
                                                    <option value="3">หักจากเงินประกัน</option>
                                                </select>
                                            </div>
                                        </div>
                                    {{-- ปุ่มชิดขวา ใช้ flex-wrap + gap: จอแคบตัดบรรทัดทั้งปุ่ม ไม่บีบใน col-md-7 --}}
                                    <div class="mt-3 py-3">
                                        <div class="d-flex flex-wrap justify-content-end gap-2">
                                            <button
                                                    style="padding-right: 14px;padding-left: 14px;"
                                                    class="btn btn-success buttons-collection btn-warning waves-effect waves-light"
                                                    tabindex="0" aria-controls="DataTables_Table_0"
                                                    type="button" aria-haspopup="dialog"
                                                    aria-expanded="false"
                                                    onclick="export_excel()"
                                                    >
                                                <span>
                                                <i class="ti ti-upload"></i> ดาวน์โหลด Excel</span>
                                            </button>
                                            <button
                                                    style="padding-right: 14px;padding-left: 14px;"
                                                    class="btn btn-success buttons-collection btn-primary waves-effect waves-light"
                                                    tabindex="0" aria-controls="DataTables_Table_0"
                                                    type="button" aria-haspopup="dialog"
                                                    aria-expanded="false"
                                                    onclick="printPdfBill()"
                                                    >
                                                <span>
                                                <i class="ti ti-file-upload"></i> พิมพ์ใบสรุปรายรับรายจ่าย</span>
                                            </button>
                                            {{-- เพิ่มรายรับ/รายจ่าย ฝั่งเซิร์ฟเวอร์กันไว้ที่ CheckPermission (POST income-expenses แยกตาม type) --}}
                                            <button style="padding-right: 14px;padding-left: 14px;@cannot('permission', \App\Models\Permission::EXPENSES_EDIT) display: none !important;@endcannot"
                                                    class="btn btn-success buttons-collection btn-danger waves-effect waves-light"
                                                    tabindex="0" aria-controls="DataTables_Table_0"
                                                    type="button" aria-haspopup="dialog" data-bs-toggle="modal" data-bs-target="#expenses"
                                                    aria-expanded="false">
                                                <span>
                                                <i class="ti ti-plus"></i> เพิ่มรายจ่าย</span>
                                            </button>
                                            <button
                                                    style="padding-right: 14px;padding-left: 14px;margin-right: 0px;@cannot('permission', \App\Models\Permission::INCOME_EDIT) display: none !important;@endcannot"
                                                    class="btn btn-success buttons-collection  btn-info waves-effect waves-light"
                                                    tabindex="0" aria-controls="DataTables_Table_0"
                                                    type="button" aria-haspopup="dialog"
                                                    aria-expanded="false" data-bs-toggle="modal" data-bs-target="#income">
                                                <span><i class="ti ti-plus"></i> เพิ่มรายรับ</span>
                                            </button>
                                        </div>
                                    </div>
                                    {{-- ตัวกรอง: แต่ละกลุ่ม (คำกำกับ + ช่องกรอก) ไม่แยกบรรทัดกัน, จอแคบตัดบรรทัดทั้งกลุ่ม --}}
                                    <div class="d-flex flex-wrap align-items-center gap-3">
                                        <div class="d-flex align-items-center gap-2 me-lg-auto">
                                                <label class="">Show</label>
                                                <select onchange='loadData("{{$page_url}}/datatable")' name="limit" class="form-select p_search" style="width:100px">
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="999999">ทั้งหมด</option>
                                                </select>
                                        </div>
                                        {{-- เลือกเดือน 1 เดือน แล้วเลือกช่วงวันที่ได้เฉพาะในเดือนนั้น (min/max ตั้งตามเดือนใน onMonthChange) --}}
                                        <div class="d-flex align-items-center gap-2">
                                            <span style="font-size: 16px;font-weight: 500;" class="text-nowrap">เดือน</span>
                                            <input name="month" id="filter_month" type="month" onchange="onMonthChange()" class="form-control p_search" style="width: 200px" value="{{ date('Y-m') }}" />
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span style="font-size: 16px;font-weight: 500;" class="text-nowrap">วันที่</span>
                                            <input name="from_date" id="filter_from_date" type="date" onchange="onDateChange()" class="form-control p_search" style="width: 170px"
                                                   value="{{ date('Y-m-01') }}" min="{{ date('Y-m-01') }}" max="{{ date('Y-m-t') }}" />
                                            <span style="font-size: 16px;font-weight: 500;" class="text-nowrap">ถึง</span>
                                            <input name="to_date" id="filter_to_date" type="date" onchange="onDateChange()" class="form-control p_search" style="width: 170px"
                                                   value="{{ date('Y-m-t') }}" min="{{ date('Y-m-01') }}" max="{{ date('Y-m-t') }}" />
                                        </div>
                                    </div>
                                    </div>
                                        <div class="card-body px-0 pt-0">
                                            <div class="tab-content p-0" id="pills-tabContent">
                                                <div class="tab-pane fade show active" id="pills-profile" role="tabpanel"
                                                    aria-labelledby="pills-profile-tab" tabindex="0">

                                                </div>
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
        <iframe id="print-iframe" style="display: none;"></iframe>        
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!--set rent Modal -->
    <div class="modal fade modalHeadDecor" id="expenses" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-0">
                <div class="modal-header rounded-0">
                    <span class="modal-title">
                        <span class="h5" style="color: white;" id="expenses_modal_title">เพิ่มรายจ่าย</span>
                    </span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="insert_expenses" enctype="multipart/form-data">		
                    @csrf
                    <input type="hidden" name="type" value="2">
                <div class="modal-body">      
                    <div class="row g-3">
                        <div class="col-sm-12">
                            <label for="exampleFormControlInput1" class="form-label">รายละเอียด <span class="text-danger">*</span></label>
                            <input name="label" type="text" class="form-control" id="exampleFormControlInput1" placeholder="รายละเอียด" />
                        </div>
                        <div class="col-sm-12">
                            <label for="exampleFormControlInput2" class="form-label">จำนวนเงิน (บาท) <span class="text-danger">*</span></label>
                            <input name="amount" type="number" class="form-control" id="exampleFormControlInput2" placeholder="จำนวนเงิน (บาท)" />
                        </div>
                        <b class="text-black">ช่องทางการชำระเงิน</b> <br>
                        <div class="col-sm-11">
                            <input name="payment_channel" class="form-check-input" type="radio" id="defaultRadio1" value="1" checked onclick="togglePaymentFields()">
                            <label class="form-check-label" for="defaultRadio1"> เงินสด </label>
                        </div>
                        <div class="col-sm-11">
                            <input name="payment_channel" class="form-check-input" type="radio" id="defaultRadio2" value="2" onclick="togglePaymentFields()"> 
                            <label class="form-check-label" for="defaultRadio2"> โอนเงิน </label>
                        </div>
                        <div class="col-sm-12">
                            <label for="bs-datepicker-format" class="form-label">เวลา <span class="text-danger">*</span></label>
                            @php
                                date_default_timezone_set('Asia/Bangkok');
                            @endphp
                            <input name="time" type="time" class="form-control" placeholder="เวลา" value="{{ date('H:i') }}" />
                        </div>
                        <div class="col-sm-12">
                            <label for="bs-datepicker-format" class="form-label">วันที่ <span class="text-danger">*</span></label>
                            @php
                                date_default_timezone_set('Asia/Bangkok');
                            @endphp
                            <input name="date" type="text" class="form-control" id="bs-datepicker-format" placeholder="วันที่" value="{{ date('d/m/Y') }}" />
                        </div>
                        {{-- <div class="col-sm-12">
                            <label for="select2IE1" class="form-label">หมวดหมู่ <span class="text-danger">*</span></label>
                            <select name="ref_category_id" id="select2IE1" class="select2 form-select form-select-lg" data-allow-clear="true">
                                @foreach ($category as $cate)
                                    @if ($cate->type == 2)
                                        <option value="{{$cate->id}}">{{$cate->name}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="col-sm-12">
                            <label for="selectRoom" class="form-label">รายจ่ายของห้อง <span class="text-danger">*</span></label>
                            <select name="ref_room_id" id="selectRoom" class="select2 form-select form-select-lg" data-allow-clear="true">
                                <option value="0">รายจ่ายของ Office</option>
                                <option value="888888888">รายจ่าย แม่บ้าน</option>
                                <option value="999999999">รายจ่าย ช่าง</option>
                                @foreach ($room as $r)
                                        <option value="{{$r->id}}">{{$r->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="exampleFormControlInput5" class="form-label">หลักฐานการจ่ายเงิน</label>
                            <input name="proof_of_payment" class="form-control" type="file" id="exampleFormControlInput5" accept="image/*" data-no-preview />
                            <img id="preview_proof" src="" style="display:none; margin-top:10px; max-width:80%;" class="mx-auto">
                        </div>

                        <div class="col-sm-6">
                            <label for="exampleFormControlInput6" class="form-label">ใบสำคัญจ่าย</label>
                            <input name="payment_voucher" class="form-control" type="file" id="exampleFormControlInput6" accept="image/*" data-no-preview />
                            <img id="preview_voucher" src="" style="display:none; margin-top:10px; max-width:80%;" class="mx-auto">
                        </div>
                    </div>
                </div>
                {{--  --}}
                <div class="modal-footer rounded-0 justify-content-center">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-main">บันทึก</button>
                </div>
                </form>
                {{--  --}}
            </div>
        </div>
    </div>
<script>
    function previewImage(input, previewId) {
        const file = input.files[0];
        const preview = document.getElementById(previewId);

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = "block";
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = "";
            preview.style.display = "none";
        }
    }

    document.getElementById("exampleFormControlInput5")
        .addEventListener("change", function () {
            previewImage(this, "preview_proof");
        });

    document.getElementById("exampleFormControlInput6")
        .addEventListener("change", function () {
            previewImage(this, "preview_voucher");
        });

    // modal รายรับอยู่ใต้ script นี้ และ jQuery ยังไม่โหลด → ผูก event แบบ delegate ด้วย JS ธรรมดา
    document.addEventListener("change", function (e) {
        if (e.target.id === "income_proof_of_payment") {
            previewImage(e.target, "preview_income_proof");
        }
    });
</script>
    <!--set rent Modal -->
    <div class="modal fade modalHeadDecor" id="income" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-0">
                <div class="modal-header rounded-0">
                    <span class="modal-title">
                        <span class="h5" style="color: white;">เพิ่มรายรับ</span>
                    </span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="insert_income" enctype="multipart/form-data">		
                    @csrf
                    <input type="hidden" name="type" value="1">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-sm-12">
                            <label for="exampleFormControlInput1" class="form-label">รายละเอียด <span class="text-danger">*</span></label>
                            <input name="label" type="text" class="form-control" id="exampleFormControlInput1" placeholder="รายละเอียด" required/>
                        </div>
                        {{-- <div class="col-sm-12">
                            <label for="exampleFormControlInput1" class="form-label">จำนวนเงิน (บาท) <span class="text-danger">*</span></label>
                            <input name="amount" type="text" class="form-control" id="exampleFormControlInput1" placeholder="จำนวนเงิน" />
                        </div> --}}
                        <div class="col-sm-2">
                            <label for="time" class="form-label">เวลา <span class="text-danger">*</span></label>
                            <input name="time" type="time" class="form-control" id="time" placeholder="เวลา" autocomplete="off" required/>
                        </div>
                        <div class="col-sm-6">
                            <label for="bs-datepicker-format-2" class="form-label">วันที่ <span class="text-danger">*</span></label>
                            <input name="date" type="text" class="form-control" id="bs-datepicker-format-2" placeholder="วันที่" autocomplete="off" required/>
                        </div>
                        <div class="col-sm-12">
                            <label class="form-label d-block">ช่องทางการชำระเงิน <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline mt-2">
                                <input name="payment_channel" class="form-check-input" type="radio" id="incomeRadio1" value="1" checked>
                                <label class="form-check-label" for="incomeRadio1"> เงินสด </label>
                            </div>
                            <div class="form-check form-check-inline mt-2">
                                <input name="payment_channel" class="form-check-input" type="radio" id="incomeRadio2" value="2">
                                <label class="form-check-label" for="incomeRadio2"> โอนเงิน </label>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="income_proof_of_payment" class="form-label">สลิป / หลักฐานการชำระเงิน</label>
                            <input name="proof_of_payment" class="form-control" type="file" id="income_proof_of_payment" accept="image/*" data-no-preview />
                            <img id="preview_income_proof" src="" style="display:none; margin-top:10px; max-width:80%;" class="mx-auto">
                        </div>
                        {{-- <div class="col-sm-6">
                            <label for="C" class="form-label">หมวดหมู่ <span class="text-danger">*</span></label>
                            <select name="ref_category_id" id="C" class="select2 form-select form-select-lg" data-allow-clear="true">
                                @foreach ($category as $cate)
                                    @if ($cate->type == 1)
                                        <option value="{{$cate->id}}">{{$cate->name}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="col-sm-12">
                            <label for="selectRoomIncome" class="form-label">รายรับของห้อง <span class="text-danger">*</span></label>
                            <select name="ref_room_id" id="selectRoomIncome" class="select2 form-select form-select-lg" onchange="get_room_rental(this.value)" data-allow-clear="true" required>
                                <option value="0">รายรับของ Office</option>
                                @foreach ($room as $r)
                                        <option value="{{$r->id}}">{{$r->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <b class="mt-4"><i class="tf-icons ti ti-calculator text-main ti-xl" style="margin-right: 10px;"></i>ใบเสร็จรับเงิน</b>
                        <div class="col-sm-12">
                            <label for="exampleFormControlInput1" class="form-label">ชื่อบริษัท/ชื่อลูกค้า</label>     
                            <input class="form-control" name="name" type="text" id="renter_name" placeholder="ชื่อบริษัท/ชื่อลูกค้า" />
                        </div>
                        <div class="col-sm-12">
                            <label for="exampleFormControlInput1" class="form-label">รายละเอียดที่อยู่</label>
                            <input class="form-control" name="address" type="text" id="renter_address" placeholder="รายละเอียดที่อยู่" />
                        </div>
                        <div class="col-sm-6">
                            <label for="exampleFormControlInput1" class="form-label">เลขประจำตัวผู้เสียภาษี</label>
                            <input class="form-control" name="id_card_number" type="text" id="renter_id_card_number" placeholder="เลขประจำตัวผู้เสียภาษี" />
                        </div>
                        <div class="col-sm-6">
                            <label for="exampleFormControlInput1" class="form-label">สำนักงาน/สาขาที่อยู่</label>
                            <input class="form-control" name="branch" type="text" placeholder="สำนักงาน/สาขาที่อยู่" />
                        </div>
                        <div class="col-sm-12">
                            <label for="exampleFormControlInput1" class="form-label">หมายเลขโทรศัพท์</label>
                            <input class="form-control" name="phone" type="text" id="renter_phone" placeholder="หมายเลขโทรศัพท์" />
                        </div>
                        <b class="mt-4"><i class="tf-icons ti ti-calculator text-main ti-xl" style="margin-right: 10px;"></i>รายการชำระเงิน</b>
                        <div class="col-sm-12">
                            <table class="table table-bordered" id="discount-table">
                                <thead>
                                    <tr>
                                        <th>รายการ</th>
                                        <th>จำนวนเงิน (บาท)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background-color: rgb(255, 240, 225);">
                                        <td><input class="form-control" name="payment_sd_list[title][]" type="text" placeholder="หัวข้อรายการ" required /></td>
                                        <td>
                                            <input class="form-control insert_calculate" name="payment_sd_list[price][]"  oninput="calculatePrice()" type="number" placeholder="จำนวนเงิน"/>
                                            <input type="hidden" name="payment_sd_list[discount][]" value='0'>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>รวม</th>
                                        <th class="text-end mb-0 fw-bold total-price">
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="col-sm-8">
                        </div>
                        <div class="mt-4 text-end col-12">
                            <button
                                    id="add_discount"
                                    style="padding-right: 14px;padding-left: 14px;"
                                    class="btn btn-sm buttons-collection btn-label-danger waves-effect waves-light me-2"
                                    tabindex="0" aria-controls="DataTables_Table_0"
                                    type="button" aria-haspopup="dialog"
                                    aria-expanded="false">
                                <span>
                                <i class="ti ti-plus"></i> เพิ่มส่วนลด</span>
                            </button>
                            <button
                                    id="add_expenses"
                                    style="padding-right: 14px;padding-left: 14px;"
                                    class="btn btn-sm buttons-collection btn-label-warning waves-effect waves-light me-2"
                                    tabindex="0" aria-controls="DataTables_Table_0"
                                    type="button" aria-haspopup="dialog"
                                    aria-expanded="false">
                                <span>
                                <i class="ti ti-plus"></i> เพิ่มรายการ</span>
                            </button>
                        </div>
                        <div class="col-sm-12">
                            <label for="exampleFormControlInput1" class="form-label">หมายเหตุ</label>
                            <textarea class="form-control" name="remark" type="text" placeholder="หมายเหตุ"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer rounded-0 justify-content-center">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-main">บันทึก</button>
                </div>
                </form>
            </div>
        </div>
    </div>


    <!--set rent Modal -->
    <div class="modal fade modalHeadDecor" id="insurance" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-0 pb-4" id="view">
                
            </div>
        </div>
    </div>


    <!-- / Layout wrapper -->
    @include('layout/inc_js')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        var page = "{{$page_url}}/datatable";
        var searchData = {};
        loadData(page);
        
        function loadData(pages){
            
            $('.p_search').each(function() {
                var inputName = $(this).attr('name'); // ดึงชื่อ attribute 'name' ของ input
                var inputValue = $(this).val(); // ดึงค่า value ของ input
                
                searchData[inputName] = inputValue; // เก็บข้อมูลลงในออบเจ็กต์ searchData
            });

            // alert(page);
            page = pages;
            $.ajax({
                type: "GET",
                url: pages,
                data: searchData,
                success: function(data) {
                    $("#pills-profile").html(data);
                    summary()
                }
            });
            // alert(page);
        }

        // เปลี่ยนเดือน → ช่วงวันที่เลือกได้เฉพาะในเดือนนั้น, ตั้งค่าเป็นวันที่ 1 ถึงวันสุดท้ายของเดือน
        function onMonthChange() {
            var month = $('#filter_month').val(); // YYYY-MM
            if (!month) return;
            var parts = month.split('-');
            var lastDay = new Date(parseInt(parts[0]), parseInt(parts[1]), 0).getDate();
            var first = month + '-01';
            var last  = month + '-' + String(lastDay).padStart(2, '0');
            $('#filter_from_date, #filter_to_date').attr('min', first).attr('max', last);
            $('#filter_from_date').val(first);
            $('#filter_to_date').val(last);
            loadData("{{$page_url}}/datatable");
        }

        // กันพิมพ์วันที่นอกเดือน / วันเริ่มเกินวันสิ้นสุด
        function onDateChange() {
            var $from = $('#filter_from_date'), $to = $('#filter_to_date');
            var min = $from.attr('min'), max = $from.attr('max');
            if (!$from.val() || $from.val() < min || $from.val() > max) $from.val(min);
            if (!$to.val() || $to.val() < min || $to.val() > max) $to.val(max);
            if ($from.val() > $to.val()) $to.val($from.val());
            loadData("{{$page_url}}/datatable");
        }

        function view(id){
            $('#insurance').modal('show'); // แถวในตารางไม่มี data-bs-toggle แล้ว (ดู table.blade)
            $.ajax({
                type: "GET",
                url: "{{ $page_url }}/"+id,
                success: function(data) {
                    $("#view").html(data);
                }
            });
        }
        get_room_rental("0")
        function get_room_rental(id){
            $.ajax({
                type: "GET",
                url: "room/get-room-rental-move-out/"+id,
                success: function(data) {
                    $("#renter_name").val(data.renter.prefix+' '+data.renter.name+' '+data.renter.surname)
                    $("#renter_address").val(data.renter_address)
                    $("#renter_phone").val(data.renter.phone)
                    $("#renter_id_card_number").val(data.renter.id_card_number)
                }
            });
        }

        function summary(){
            $.ajax({
                type: "GET",
                url: "{{ $page_url }}/summary",
                data: searchData, // ยอดสรุปตาม filter เดียวกับตาราง
                success: function(data) {
                    $("#summary").html(data);
                }
            });
        }

        // รีเซตฟอร์มรายรับ/รายจ่ายหลังบันทึก: form.reset() ล้างแค่ช่องกรอก ไม่ลบแถวที่กดเพิ่ม ไม่รีเซตยอดรวม/select2/รูปพรีวิว/วันที่ flatpickr
        function resetIEForm(formSelector) {
            var $form = $(formSelector);
            $form[0].reset();
            // แถวที่กดเพิ่มรายการ/เพิ่มส่วนลด (เหลือไว้แค่แถวแรก)
            $form.find('#discount-table tbody tr').not(':first').remove();
            if ($form.find('.total-price').length) { calculatePrice(); }
            // select2: อัปเดตเฉพาะหน้าตา ไม่ยิง onchange ของ select (เช่น get_room_rental)
            $form.find('select').trigger('change.select2');
            // รูปพรีวิวหลักฐาน
            $form.find('img[id^="preview_"]').attr('src', '').hide();
            // วันที่กลับเป็นวันนี้
            $form.find('input[name="date"]').each(function () {
                if (this._flatpickr) { this._flatpickr.setDate(new Date(), false); }
            });
        }
        // ---- แก้ไขรายจ่าย: ใช้ modal เดียวกับ "เพิ่มรายจ่าย" (ieEditId มีค่า = โหมดแก้ไข) ----
        var ieEditId = null;
        function setExpenseFormMode(id) {
            ieEditId = id;
            $('#expenses_modal_title').text(id ? 'แก้ไขรายจ่าย' : 'เพิ่มรายจ่าย');
        }
        function editExpense(id, ev) {
            if (ev) { ev.stopPropagation(); }
            $.ajax({
                type: 'GET',
                url: '{{ $page_url }}/' + id + '/edit-data',
                beforeSend: function() { document.getElementById('loadingOverlay').style.display = 'flex'; },
                complete: function() { document.getElementById('loadingOverlay').style.display = 'none'; },
                success: function(d) {
                    var $form = $('#insert_expenses');
                    resetIEForm('#insert_expenses');
                    setExpenseFormMode(d.id);
                    $form.find('[name="label"]').val(d.label);
                    $form.find('[name="amount"]').val(d.amount);
                    $form.find('[name="payment_channel"][value="' + d.payment_channel + '"]').prop('checked', true);
                    $form.find('[name="time"]').val(d.time);
                    var dateEl = $form.find('[name="date"]')[0];
                    if (dateEl._flatpickr) { dateEl._flatpickr.setDate(d.date, false, 'd/m/Y'); } else { dateEl.value = d.date; }
                    // ห้องที่ถูกลบแล้วไม่อยู่ในตัวเลือก → เติมให้ ไม่งั้นบันทึกแล้วห้องจะหาย
                    var $room = $('#selectRoom');
                    if (!$room.find('option').filter(function () { return this.value == d.ref_room_id; }).length) {
                        $room.append($('<option data-ie-temp="1">').val(d.ref_room_id).text(d.room_name || 'ห้องที่ถูกลบ'));
                    }
                    $room.val(d.ref_room_id).trigger('change.select2');
                    if (d.proof_of_payment) { $('#preview_proof').attr('src', d.proof_of_payment).show(); }
                    if (d.payment_voucher) { $('#preview_voucher').attr('src', d.payment_voucher).show(); }
                    $('#expenses').modal('show');
                },
                error: function() {
                    Swal.fire('รายการนี้แก้ไขไม่ได้', '', 'error');
                }
            });
        }
        // ปิด modal ตอนอยู่โหมดแก้ไข → ล้างฟอร์มกลับเป็นโหมดเพิ่ม (ไม่งั้นกด "เพิ่มรายจ่าย" แล้วเจอข้อมูลเก่า)
        $('#expenses').on('hidden.bs.modal', function () {
            if (ieEditId) {
                resetIEForm('#insert_expenses');
                $('#selectRoom option[data-ie-temp]').remove();
                setExpenseFormMode(null);
            }
        });

        $('#insert_expenses').submit(function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
            if(!this.checkValidity()) {
                // ถ้าฟอร์มไม่ถูกต้อง
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }
            var formData = new FormData(this);
            // return alert(123);
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: ieEditId ? 'คุณต้องการบันทึกการแก้ไขรายจ่ายหรือไม่?' : 'คุณต้องการเพิ่มรายจ่ายหรือไม่?',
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
                    var editingId = ieEditId; // โหมดแก้ไข → ยิงไป update ของรายการนั้น
                    $.ajax({
                        url: editingId ? '{{$page_url}}/' + editingId + '/update' : '{{$page_url}}',
                        type: 'POST',
                        data: formData,
                        contentType: false, // ไม่ต้องกำหนด contentType
                        processData: false, // ไม่ต้องแปลงข้อมูล FormData
                        // overlay ระหว่างรอบันทึก กันกดซ้ำ; ปิดเสมอทั้งสำเร็จและ error
                        beforeSend: function() { document.getElementById('loadingOverlay').style.display = 'flex'; },
                        complete: function() { document.getElementById('loadingOverlay').style.display = 'none'; },
                        success: function(response) {
                            if(response == true){
                                resetIEForm('#insert_expenses');
                                $('#selectRoom option[data-ie-temp]').remove();
                                setExpenseFormMode(null);
                                Swal.fire(editingId ? 'แก้ไขรายจ่ายเรียบร้อยแล้ว' : 'เพิ่มรายจ่ายเรียบร้อยแล้ว', '', 'success');
                                $('#expenses').modal('hide');
                                loadData(page);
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
        $('#insert_income').submit(function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
            if(!this.checkValidity()) {
                // ถ้าฟอร์มไม่ถูกต้อง
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }
            var formData = new FormData(this);
            // return alert(123);
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการเพิ่มรายจ่ายหรือไม่?',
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
                        url: '{{$page_url}}', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                        type: 'POST',
                        data: formData,
                        contentType: false, // ไม่ต้องกำหนด contentType
                        processData: false, // ไม่ต้องแปลงข้อมูล FormData
                        // overlay ระหว่างรอบันทึก กันกดซ้ำ; ปิดเสมอทั้งสำเร็จและ error
                        beforeSend: function() { document.getElementById('loadingOverlay').style.display = 'flex'; },
                        complete: function() { document.getElementById('loadingOverlay').style.display = 'none'; },
                        success: function(response) {
                            if(response == true){
                                resetIEForm('#insert_income');
                                Swal.fire('เพิ่มรายรับเรียบร้อยแล้ว', '', 'success');
                                $('#income').modal('hide');
                                loadData(page);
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
            $('input[type="radio"]').click(function() {
                var inputValue = $(this).attr("value");
                var targetBox = $("." + inputValue);
                $(".box").not(targetBox).hide();
                $(targetBox).show();
            });
        });
        
        flatpickr('#bs-datepicker-format', {
            dateFormat: 'd/m/Y',
            defaultDate: 'today',
            allowInput: true
        });
        flatpickr('#bs-datepicker-format-2', {
            dateFormat: 'd/m/Y',
            defaultDate: 'today',
            allowInput: true
        });
        $('#selectRoom').select2();
        $('#selectRoomIncome').select2();
        
        document.getElementById('add_discount').addEventListener('click', function() {
            const tableBody = document.querySelector('#discount-table tbody');
            const newRow = document.createElement('tr');
            newRow.style.backgroundColor = 'rgb(252 228 228)'; // Set background color
            
            newRow.innerHTML = `
                <td>
                    <input name="payment_sd_list[title][]" type="text" class="form-control" placeholder="หัวข้อส่วนลด" required />
                </td>
                <td class="text-end">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input name="payment_sd_list[price][]" type="number" class="form-control insert_calculate discount_price" oninput="calculatePrice()" placeholder="จำนวนเงิน" required style="flex: 1;" autocomplete=off/>
                        <input type="hidden" name="payment_sd_list[discount][]" value='1'>
                        <button type="button" class="btn btn-danger btn-sm remove-row">ลบ</button>
                    </div>
                </td>
            `;
            
            tableBody.appendChild(newRow);
            addRemoveEvent(newRow);
        });

        document.getElementById('add_expenses').addEventListener('click', function() {
            const tableBody = document.querySelector('#discount-table tbody');
            const newRow = document.createElement('tr');
            newRow.style.backgroundColor = 'rgb(255 240 225)'; // Set background color
            
            newRow.innerHTML = `
                <td>
                    <input name="payment_sd_list[title][]" type="text" class="form-control" placeholder="หัวข้อรายการ" required />
                </td>
                <td class="text-end">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input name="payment_sd_list[price][]" type="number" class="form-control insert_calculate add_expenses_price" oninput="calculatePrice()" placeholder="จำนวนเงิน" required style="flex: 1;" autocomplete=off/>
                        <input type="hidden" name="payment_sd_list[discount][]" value='0'>
                        <button type="button" class="btn btn-danger btn-sm remove-row">ลบ</button>
                    </div>
                </td>
            `;
            
            tableBody.appendChild(newRow);
            addRemoveEvent(newRow);
        });

        function addRemoveEvent(row) {
            row.querySelector('.remove-row').addEventListener('click', function() {
                row.remove();
                calculatePrice();
            });
        }

        function calculatePrice() { 
            // var water_amount = ($('#water_unit').val()-0)*18
            // $('#text_water_amount').html(water_amount.toLocaleString());
            // $('#water_amount').val(water_amount);
            const inputs = document.querySelectorAll('.insert_calculate');  // เลือกทุก input ที่มี class="calculate"
            let total = 0;

            inputs.forEach(input => {
                // ลบเครื่องหมายจุลภาคจากค่าที่รับมา
                let value = input.value.replace(/,/g, ''); 
                
                if (value.trim() !== "" && !isNaN(value)) {
                    // ตรวจสอบว่า input มี class="discount_price" หรือไม่
                    if (input.classList.contains('discount_price')) {
                        // ถ้ามี class="discount_price", ลบค่าออกจาก total
                        total -= parseFloat(value.replace(/[^0-9.-]+/g, ""));
                    } else {
                        // ถ้าไม่มี class="discount_price", เพิ่มค่าเข้าไปใน total
                        if (!isNaN(value) && value.trim() !== "") {
                            total += parseFloat(value);
                        }
                    }
                }
            });
            $('.total-price').html(total.toLocaleString());

            // อัปเดตค่า total ใน span#total-price
            // document.getElementById('total-price').innerText = total.toLocaleString();
        }

        function export_excel() {
            $('.p_search').each(function () {
                var inputName = $(this).attr('name');
                var inputValue = $(this).val();
                searchData[inputName] = inputValue;
            });

            // สร้าง query string
            const queryString = new URLSearchParams(searchData).toString();

            // เปิดลิงก์พร้อม query string ในแท็บใหม่
            window.open('{{$page_url}}/export/excel?' + queryString, '_blank');
        }
        function printPdfBill() {

            $('.p_search').each(function () {
                var inputName = $(this).attr('name');
                var inputValue = $(this).val();
                searchData[inputName] = inputValue;
            });

            // สร้าง query string
            const queryString = new URLSearchParams(searchData).toString();

            $.ajax({
                url: '/pdf/income-expenses-all/1?' + queryString,
                type: 'GET',
                success: function(html) {
                    const iframe = document.getElementById('print-iframe');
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
                    alert('เกิดข้อผิดพลาด');
                    console.error(xhr.responseText);
                }
            });
        }
        </script>
    {{-- <script src="assets/vendor/libs/select2/select2.js"></script>
    <script src="assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="assets/js/forms-selects.js"></script> --}}

</body>

</html>