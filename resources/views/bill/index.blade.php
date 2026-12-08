@php
    // หน้ารอคอนเฟิร์มรวมใบเสร็จทุกประเภท (ค่าเช่า / ค่าประกัน / ค่าจอง) ซ่อนปุ่มชำระเงินเมื่อไม่มีสิทธิ์ยืนยันเลยสักประเภท
    $permission_bill_confirm_payment = collect([
            \App\Models\Permission::BILL_CONFIRM_PAYMENT,
            \App\Models\Permission::DEPOSIT_CONFIRM_PAYMENT,
            \App\Models\Permission::BOOKING_CONFIRM_PAYMENT,
        ])->every(fn ($permission_id) => Gate::denies('permission', $permission_id));
@endphp

<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
    @include('layout/inc_header')
    <title>Dashboard - CRM | Vuexy - Bootstrap Admin Template</title>
</head>

<div id="loadingOverlay" style="display: none;">
    <div class="col">
        <!-- Chase -->
        <div class="sk-chase sk-primary m-auto">
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
        </div>
    </div>
</div>

<style>
  /* พื้นหลังทึบ */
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
    .new_box .col-md-6 {
        padding: 5px 12px;
    }
    .table th {
        font-size: 17px;
        font-weight: bold;
    }
    /* .table td {
        padding-top: 14px;
        padding-bottom: 14px;
    } */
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
{{-- ปุ่มลอยสร้างบิลใหม่ --}}
<style>

.floating-btn{

    position: fixed;
    right: 25px;
    bottom: 25px;

    z-index: 9999;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 12px 22px;
    border-radius: 50px;

    font-size: 16px;
    font-weight: 600;

    transition: 0.2s;

}

.floating-btn .badge{

    font-size: 15px;

}

</style>
<link rel="stylesheet" href="assets/vendor/libs/select2/select2.css" />
<link rel="stylesheet" href="assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
<link rel="stylesheet" href="assets/vendor/libs/spinkit/spinkit.css" />

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<!-- ก่อน </body> -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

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
                                        <div class="row g-3 justify-content-between align-items-center">
                                            <div class="col-md-3">
                                                <h4 class="mb-0">
                                                    <i class="tf-icons ti ti-sitemap text-main ti-xl" style="margin-right: 10px;"></i>
                                                    เลือกรอบบิล
                                                </h4>
                                            </div>
                                            {{-- ปุ่มนำเข้าจาก Excel: ซ่อนไว้ตามที่สั่ง ใช้งานผ่าน URL ตรงได้
                                                   bill/import              = เจริญใจ.xlsx
                                                   bill/receipt-import/7    = สถานะห้อง เดือน 7.xlsx
                                                   bill/import-monthly      = ค่าเช่า เดือน 8-2026.xlsx
                                                   bill/receipt-import/8    = สถานะห้อง เดือน 8.xlsx
                                                 เปิดกลับมาโดยเปลี่ยน $show_excel_import เป็น true --}}
                                            @php($show_excel_import = false)
                                            <div class="col-md-9 text-md-end" @if(! $show_excel_import) style="display: none;" @endif>
                                                <a href="{{ url('bill/import') }}"
                                                   class="btn btn-info waves-effect waves-light me-2 mb-1"
                                                   title="สร้างใบแจ้งหนี้ค่าเช่า + ใบแจ้งหนี้/ใบเสร็จเงินประกัน">
                                                    <i class="ti ti-file-import me-1"></i> เจริญใจ.xlsx
                                                </a>
                                                <a href="{{ url('bill/receipt-import/7') }}"
                                                   class="btn btn-secondary waves-effect waves-light me-2 mb-1"
                                                   title="สร้างใบเสร็จค่าเช่าห้อง">
                                                    <i class="ti ti-receipt me-1"></i> สถานะห้อง เดือน 7.xlsx
                                                </a>
                                                <a href="{{ url('bill/import-monthly') }}"
                                                   class="btn btn-primary waves-effect waves-light me-2 mb-1"
                                                   title="สร้างใบแจ้งหนี้ค่าเช่า">
                                                    <i class="ti ti-file-invoice me-1"></i> ค่าเช่า เดือน 8-2026.xlsx
                                                </a>
                                                <a href="{{ url('bill/receipt-import/8') }}"
                                                   class="btn btn-dark waves-effect waves-light mb-1"
                                                   title="สร้างใบเสร็จค่าเช่าห้อง">
                                                    <i class="ti ti-receipt me-1"></i> สถานะห้อง เดือน 8.xlsx
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-header row pt-0 g-3">
                                        <div class="col-sm-5 col-lg-5 text-warning">
                                            <div class="card card-border-shadow-warning">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center pb-1">
                                                        <h4 class="ms-1 mb-0 text-warning" id="confirm_by_employee">
                                                        </h4>
                                                    </div>
                                                    <h5 class="mb-0 d-flex">รอคอนเฟิร์ม
                                                        @can('permission', \App\Models\Permission::BILL_VIEW)
                                                        <button type="button"
                                                            class="btn btn-main btn-sm rounded-2 ms-auto change_status_all_check"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editserviceModal"
                                                            onclick="waitingForConfirmation()">
                                                            รายละเอียด
                                                        </button>
                                                        @endcan
                                                    </h5>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-5 col-lg-5">
                                            <div class="card card-border-shadow-success">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center pb-1">
                                                        <h4 class="ms-1 mb-0 text-success" id="confirm_by_ceo">
                                                        </h4>
                                                    </div>
                                                    <h5 class="mb-0 d-flex">ยอดในบัญชี
                                                        {{-- <button type="button"
                                                            class="btn btn-warning btn-sm rounded-2 mx-5 d-write"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#model-clear-balance"
                                                            onclick="getFormClearBalance()">
                                                            <i class="ti ti-refresh me-1"></i>
                                                            เคลียร์ยอด
                                                        </button> --}}
                                                        @can('permission', \App\Models\Permission::BILL_VIEW)
                                                        <button type="button"
                                                            class="btn btn-main btn-sm rounded-2 ms-auto"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#model-confirmation"
                                                            onclick="confirmation()">
                                                            รายละเอียด
                                                        </button>
                                                        @endcan
                                                    </h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-5 col-lg-5">
                                            <div class="card card-border-shadow-success">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center pb-1">
                                                        <h4 class="ms-1 mb-0 text-success" id="transfer_wait_for_confirm">
                                                            {{-- 0.00 บาท --}}
                                                        </h4>
                                                    </div>
                                                    <h5 class="mb-0">โอนเงิน</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-5 col-lg-5 text-warning">
                                            <div class="card card-border-shadow-warning">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center pb-1">
                                                        <h4 class="ms-1 mb-0 text-warning" id="cash_wait_for_confirm" >
                                                            {{-- 0.00 บาท --}}
                                                        </h4>
                                                    </div>
                                                    <h5 class="mb-0">เงินสด</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row border-bottom border-light p-3">
                                        <div class="row">
                                                <div class="col-md-3" style="padding-right: unset !important;">
                                                    <select onchange='searchTable()' name="ref_status_id" id="selectpickerStatus" class="select2 form-select form-select-lg p_search" data-style="btn-default">
                                                        <option value="all">สถานะบิล</option>
                                                        @foreach ($status_rent_bill as $sta_tus)
                                                            <option value="{{ $sta_tus->id }}">{{ $sta_tus->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3" style="padding-right: unset !important;">
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text" id="basic-addon-search31"><i class="ti ti-search"></i></span>
                                                        <input
                                                            name="room_name"
                                                            type="text"
                                                            class="form-control p_search"
                                                            placeholder="ค้นหาตามหมายเลขห้อง"
                                                            aria-label="ค้นหาตามหมายเลขห้อง"
                                                            oninput="searchTableDebounced()"
                                                            aria-describedby="basic-addon-search31" />
                                                    </div>
                                                </div>
                                                <!-- Group -->
                                                <div class="col-md-3" style="padding-right: unset !important;">
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text" id="basic-addon-search31"><i class="ti ti-search"></i></span>
                                                        <input
                                                            name="invoice_number"
                                                            type="text"
                                                            class="form-control p_search"
                                                            placeholder="ค้นหาตามใบแจ้งหนี้/ใบเสร็จรับเงิน"
                                                            aria-label="ค้นหาตามใบแจ้งหนี้/ใบเสร็จรับเงิน"
                                                            oninput="searchTableDebounced()"
                                                            aria-describedby="basic-addon-search31" />
                                                      </div>
                                                </div>
                                                <div class="col-md-3" style="padding-right: unset !important;">
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text" id="basic-addon-search31"><i class="ti ti-search"></i></span>
                                                        <input
                                                            name="room_rent"
                                                            type="text"
                                                            class="form-control p_search"
                                                            placeholder="ค้นหาตามยอดเงินรวม"
                                                            aria-label="ค้นหาตามยอดเงินรวม"
                                                            oninput="searchTableDebounced()"
                                                            aria-describedby="basic-addon-search31" />
                                                      </div>
                                                </div>
                                    </div>
                                    <div class="row border-top mt-3 border-light p-3">
                                            <div class="col-md-2" style="padding-right: unset !important;">
                                            <select onchange='searchTable()' name="building" id="selectpickerBuilding" class="select2 form-select form-select-lg p_search" data-style="btn-default">
                                                    <option value="all">ทุกตึก</option>
                                                    @foreach ($buildings as $b)
                                                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                                                    @endforeach
                                            </select>
                                            </div>
                                            <!-- Group -->
                                            <div class="col-md-2" style="padding-right: unset !important;">
                                            <select onchange='searchTable()' name="floor" id="selectpickerFloor" class="select2 form-select form-select-lg p_search" data-style="btn-default">
                                                    <option value="all">ทุกชั้น</option>
                                                    @foreach ($floors as $f)
                                                        <option value="{{ $f->id }}">{{ $f->name }}</option>
                                                    @endforeach
                                            </select>
                                            </div>
                                            {{-- ฟอนต์ใหญ่ขึ้นแล้วปุ่ม 5 ตัวไม่พอใน col-md-8 (ตกบรรทัดชิดกัน) → ย้ายลงแถวเต็มความกว้าง ถ้ายังไม่พอให้ขึ้นบรรทัดใหม่มีระยะห่าง --}}
                                            <div class="col-12 mt-3 d-flex flex-wrap justify-content-end row-gap-2" style="padding-right: unset !important;">
                                                {{-- ปุ่มทุกตัวในแถวนี้คุมด้วย Permission อย่างเดียว (ฝั่งเซิร์ฟเวอร์กันซ้ำที่ CheckPermission) --}}
                                                @can('permission', \App\Models\Permission::BILL_CONFIRM_PAYMENT)
                                                <button
                                                        class="btn btn-sm btn-primary buttons-collection waves-effect waves-light me-2"
                                                        tabindex="0" aria-controls="DataTables_Table_0"
                                                        type="button" aria-haspopup="dialog"
                                                        aria-expanded="false" data-bs-toggle="modal" data-bs-target="#modal-payment-bill-all"
                                                        >
                                                    <span><i class="ti ti-cash"></i> ชำระเงินหลายห้อง</span>
                                                </button>
                                                @endcan
                                                {{-- คอนเฟิร์มบิลทั้งหมด = ส่งบิล (bill/confirm-bill-all) ไม่ใช่ยืนยันการชำระเงิน --}}
                                                @can('permission', \App\Models\Permission::BILL_SEND)
                                                    <button
                                                            class="btn btn-sm btn-info buttons-collection waves-effect waves-light me-2"
                                                            tabindex="0" aria-controls="DataTables_Table_0"
                                                            type="button" aria-haspopup="dialog"
                                                            aria-expanded="false"
                                                            onclick="confirmBillAll()"
                                                            >
                                                        <span><i class="ti ti-send"></i> คอนเฟิร์มบิลทั้งหมด</span>
                                                    </button>
                                                @endcan
                                                @can('permission', \App\Models\Permission::BILL_VIEW)
                                                <button
                                                        style="padding-right: 14px;padding-left: 14px;"
                                                        class="btn btn-sm btn-success buttons-collection btn-warning waves-effect waves-light me-2"
                                                        tabindex="0" aria-controls="DataTables_Table_0"
                                                        type="button" aria-haspopup="dialog"
                                                        aria-expanded="false"
                                                        onclick="printExcel()">
                                                    <span>
                                                    <i class="ti ti-upload"></i> ดาวน์โหลด Excel</span>
                                                </button>
                                                <button
                                                        style="padding-right: 14px;padding-left: 14px;"
                                                        class="btn btn-sm btn-label-primary buttons-collection waves-effect waves-light me-2"
                                                        tabindex="0" aria-controls="DataTables_Table_0"
                                                        type="button" aria-haspopup="dialog"
                                                        aria-expanded="false"
                                                        onclick="printExcelSummary()"
                                                        {{-- onclick="printPdfBill()" --}}
                                                        >
                                                    <span>
                                                    <i class="ti ti-file-upload"></i> พิมพ์ใบสรุปบิล</span>
                                                </button>
                                                <button
                                                        style="padding-right: 14px;padding-left: 14px;"
                                                        class="btn btn-sm btn-label-danger buttons-collection waves-effect waves-light me-2"
                                                        tabindex="0" aria-controls="DataTables_Table_0"
                                                        type="button" aria-haspopup="dialog"
                                                        aria-expanded="false"
                                                        onclick="printPdfMany('all')"
                                                        >
                                                    <span>
                                                    <i class="ti ti-file-upload"></i> พิมพ์หลายห้อง</span>
                                                </button>
                                                @endcan
                                            </div>
                                </div>
                                <div class="row mt-4">
                                        <div class="col-lg-4">
                                            <div class="d-flex align-items-center mb-2 mb-md-0">
                                                <label class="">Show</label>
                                                <select onchange='searchTable()' name="limit" class="form-select ms-2 me-2 p_search" style="width:100px">
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="150">150</option>
                                                    <option value="999999">ทั้งหมด</option>
                                                </select>
                                                <ul class="nav nav-pills" id="pills-tablayout" role="tablist">
                                                    <li class="nav-item me-1" role="presentation">
                                                        <button type="button" onclick="ch_div('pills-home')"
                                                            class="btn btn-icon btn-sm btn-label-secondary waves-effect"
                                                            id="pills-home-tab" data-bs-toggle="pill"
                                                            data-bs-target="#pills-home" type="button" role="tab"
                                                            aria-controls="pills-home" aria-selected="true">
                                                            <span class="ti ti-layout-grid ti-md"></span>
                                                        </button>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <button type="button" onclick="ch_div('pills-profile')"
                                                            class="btn btn-icon btn-sm btn-label-secondary waves-effect active"
                                                            data-bs-toggle="pill" data-bs-target="#pills-profile"
                                                            type="button" role="tab" aria-controls="pills-profile"
                                                            aria-selected="false">
                                                            <span class="ti ti-list ti-md"></span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        {{-- ฟอนต์ใหญ่ขึ้นแล้ว col-md-2 แคบไป ชื่อเดือนตกบรรทัด/ปีในช่องเลือกเดือนถูกตัด → ขยายเป็น col-md-3 --}}
                                        <div class="col-md-3 mt-1" style="padding-right: unset !important;">
                                            <h4 id="thai-month-label" style="white-space: nowrap;">{{-- แสดงเดือนที่เลือก--}}</h4>
                                        </div>
                                        <div class="col-md-3" style="padding-right: unset !important;">
                                            <input onchange='setCreateBillLoading(); searchTable()' name="month" type="month" class="form-control p_search" id="exampleFormControlInput1" placeholder="" value="{{ session('month') ?? date('Y-m') }}" />
                                        </div>
                                        <div class="col-md-2 text-end" style="padding-right: unset !important;">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-body px-0 pt-0">
                                    <div class="tab-content p-0" id="pills-tabContent">
                                        
                                        {{-- table อยู่ตรงนี้ครับ --}}

                                    </div>
                                </div>
                                
                                <!-- Floating Button -->
                                <button
                                    type="button"
                                    id="btn-create-rent-bill"
                                    class="btn btn-secondary shadow floating-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#model-rooms-missing-invoices"
                                    onclick="getRoomsMissingInvoices_Onclick()"
                                    disabled
                                    >

                                    <span class="btn-loading spinner-border spinner-border-sm me-2" role="status"></span>
                                    <i class="btn-icon ti ti-plus me-1" style="display:none;"></i>
                                    <span class="btn-label-text">สร้างบิลค่าเช่า</span>
                                    <span class="badge bg-white text-warning ms-2" id="countMissingInvoices" style="display:none;">0</span>

                                </button>

                                <!-- Modal -->
                                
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
    
    <!--set rent Modal -->
    <div class="modal fade modalHeadDecor" id="invoice" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-0" id="viewInvoice">
                
            </div>
        </div>
    </div>
    {{-- <div class="modal fade modalHeadDecor" id="model-clear-balance" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-0">
                <div class="modal-header rounded-0">
                    <h5 class="modal-title" id="exampleModalLabel1">เคลียร์ยอด</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="get-form-clear-balance">
                    
                </div>
            </div>
        </div>
    </div> --}}
    <div class="modal fade modalHeadDecor" id="model-confirmation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-0">
                <div class="modal-header rounded-0">
                    <h5 class="modal-title" id="exampleModalLabel1">ยอดในบัญชี</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmation">
                    
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade modalHeadDecor" id="editserviceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content rounded-0">
                <div class="modal-header rounded-0">
                    <h5 class="modal-title" id="exampleModalLabel1">รอคอนเฟิร์ม</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detail">
                    
                </div>
                @if(!$permission_bill_confirm_payment)
                    <div class="modal-footer rounded-0 justify-content-center">
                        <button class="btn btn-success buttons-collection waves-effect waves-light change_status_all_check"
                                type="button"
                                onclick="changeStatusAllCheck()"
                                disabled
                                >
                            <span><i class="ti ti-check"></i> ชำระเงิน</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="modal fade modalHeadDecor" id="modal-payment-bill-all" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-0">
                <div class="modal-header rounded-0">
                    <h5 class="modal-title" id="exampleModalLabel1">ชำระค่าเช่าหลายห้อง</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="payment_bill_form_all" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                                <div class="p-2">
                                    <label class="h5 mb-1">เลือกข้อมูลจากผู้เช่า</label>
                                    <select name="ref_renter_id" id="select2Renter2" onchange="checkCheckInvoice(this.value)" required>
                                        <option selected hidden value="no">เลือกข้อมูลจากผู้เช่า</option>
                                        @foreach ($renter as $rent)
                                            <option {{$rent->contracts_id}} value="{{ $rent->id }}">{{ $rent->prefix.' '.$rent->name.' '.$rent->surname }}</option>
                                        @endforeach
                                    </select>
                                        
                                </div>
                        <div class="p-2"><label class="h5 mb-1 d-block">เลือกรายการจากใบแจ้งหนี้</label>
                            <div class="d-flex flex-wrap gap-4">


                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-checkbox" type="checkbox"
                                        value="payment_list_not_paid"
                                        id="payment_list_not_paid1"
                                        checked
                                        >
                                    <label class="form-check-label" for="payment_list_not_paid1">
                                        เต็มจำนวน
                                    </label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-checkbox list-check-box" type="checkbox"
                                        value="payment_rent_room_array"
                                        id="payment_rent_room_array1"
                                        >
                                    <label class="form-check-label" for="payment_rent_room_array1">
                                        ค่าเช่าห้อง
                                    </label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-checkbox list-check-box" type="checkbox"
                                        value="payment_meter_array"
                                        id="payment_meter_array1"
                                        >
                                    <label class="form-check-label" for="payment_meter_array1">
                                        ค่าน้ำ-ค่าไฟฟ้า
                                    </label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-checkbox list-check-box" type="checkbox"
                                        value="payment_parking_fee_array"
                                        id="payment_parking_fee_array1"
                                        >
                                    <label class="form-check-label" for="payment_parking_fee_array1">
                                        ค่าที่จอดรถ
                                    </label>
                                </div>
                                
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-checkbox list-check-box" type="checkbox"
                                        value="payment_other_array"
                                        id="payment_other_array1"
                                        >
                                    <label class="form-check-label" for="payment_other_array1">
                                        อื่น ๆ
                                    </label>
                                </div>

                            </div>
                        </div>
                        <div id="div-form-payment-rent-bill-all" class="p-2">
                            <div colspan="20" class="text-center text-muted py-4">
                                <i class="ti ti-file-search" style="font-size: 24px;"></i><br>
                                โปรดเลือกรายการ.!
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer rounded-0 justify-content-center">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">ปิด</button>
                        <button type="submit" id="submit_payment_bill_form_all" class="btn btn-main" disabled>บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade modalHeadDecor" id="model-rooms-missing-invoices" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content rounded-0">
                <div class="modal-header rounded-0">
                    <h5 class="modal-title" id="exampleModalLabel1">เลือกห้องที่ต้องการสร้างบิลค่าเช่า <span id="thaiMText" class="ms-2"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body mx-5" id="rooms-missing-invoices">
                    
                </div>
            </div>
        </div>
    </div>

    <iframe id="print-iframe" style="display: none;"></iframe>    
    <!-- / Layout wrapper -->
    @include('layout/inc_js')
    <script>

            setInterval(() => {
                loadData(page, true); // true = รีเฟรชเบื้องหลัง ไม่ต้องโชว์ loadingOverlay
            }, 60000);

            let renterTomSelect = new TomSelect("#select2Renter2", {
                            create: false,
                            maxItems: 1,
                            allowEmptyOption: true,
                            sortField: { field: "text", direction: "asc" }
                        });

            // ทุกครั้งที่เปิด modal ชำระค่าเช่าหลายห้อง ให้ดึงผู้เช่าล่าสุดมาทำ select
            $('#modal-payment-bill-all').on('show.bs.modal', function () {
                $.ajax({
                    type: "GET",
                    url: "{{ $page_url }}/get-renters-for-payment",
                    success: function(data) {
                        renterTomSelect.clear(true);        // ล้างค่าที่เลือก (เงียบ)
                        renterTomSelect.clearOptions();      // ล้าง options เดิม
                        renterTomSelect.addOption({ value: 'no', text: 'เลือกข้อมูลจากผู้เช่า' });
                        (data || []).forEach(function(r){
                            renterTomSelect.addOption({ value: r.value, text: r.text });
                        });
                        renterTomSelect.refreshOptions(false);
                        renterTomSelect.addItem('no', true); // ตั้ง placeholder โดยไม่ trigger onchange

                        // รีเซ็ตทุกอย่างกลับสู่สถานะยังไม่เลือกผู้เช่า
                        resetPaymentBillAll();
                    }
                });
            });
        // เมื่อเลือก "เต็มจำนวน"
            document.getElementById("payment_list_not_paid1").addEventListener("change", function () {
                if (this.checked) {
                    // ยกเลิกการเลือกอย่างอื่นทั้งหมด
                    document.querySelectorAll(".list-check-box").forEach(ch => ch.checked = false);
                }
                payMultipleRentBills();
            });

            // เมื่อเลือก option อื่น ๆ
            document.querySelectorAll(".list-check-box").forEach(ch => {
                ch.addEventListener("change", function () {
                    if (this.checked) {
                        document.getElementById("payment_list_not_paid1").checked = false; // ยกเลิก "เต็มจำนวน"
                    }
                    payMultipleRentBills();
                });
            });
        // new TomSelect(".select-room-payment-bill", {
        //     create: false,
        //     maxItems: 1,
        //     allowEmptyOption: true,
        //     sortField: { field: "text", direction: "desc" }
        // });
        let invoice_ids = [];
        // รีเซ็ตโมดัลชำระหลายห้องกลับสู่สถานะยังไม่เลือกผู้เช่า
        function resetPaymentBillAll()
        {
            invoice_ids = [];
            delete_list_id = [];
            document.getElementById('payment_list_not_paid1').checked = true; // กลับเป็น "เต็มจำนวน"
            document.querySelectorAll('.list-check-box').forEach(ch => ch.checked = false);
            // ยังไม่เลือกผู้เช่า → ห้ามติ๊ก "เลือกรายการจากใบแจ้งหนี้"
            document.querySelectorAll('.bill-list-checkbox').forEach(ch => ch.disabled = true);
            // ล้างรายการห้อง/ฟอร์มด้านล่าง
            $('#div-form-payment-rent-bill-all').html('<div class="text-center text-muted py-4"><i class="ti ti-file-search" style="font-size: 24px;"></i><br>โปรดเลือกรายการ.!</div>');
            $('#submit_payment_bill_form_all').prop('disabled', true);
        }
        function checkCheckInvoice(id) // modal ชำระเงินหลายห้อง
        {                               // ดึงห้องที่ ติ๊ก มาแสดง
            if(id == 'no'){
                // กลับมาเลือก placeholder → ล้างรายการห้องและปิดการติ๊กรายการ
                resetPaymentBillAll();
                return false;
            }
            // เลือกผู้เช่าแล้ว → เปิดให้ติ๊กรายการจากใบแจ้งหนี้ได้
            document.querySelectorAll('.bill-list-checkbox').forEach(ch => ch.disabled = false);
            $.ajax({
                type: "GET",
                url: "{{ $page_url }}/get-room-rent-bill/"+id,
                success: function(data) {
                    invoice_ids = data;
                    payMultipleRentBills('payment_list_not_paid')

                }
            });
            // alert(123)
            // var myModal = new bootstrap.Modal(document.getElementById('modal-payment-bill-all'));
            //     myModal.show();

        }
        let delete_list_id = [];
        function payMultipleRentBills() // modal ชำระเงินหลายห้อง
        {                               // ดึงห้องที่ ติ๊ก มาแสดง
            // let invoice_ids = [];
            // $('.ids_invoice:checked').each(function() {
            //     invoice_ids.push($(this).val());
            // });

            let list = [];
            $('.bill-list-checkbox:checked').each(function() {
                list.push($(this).val());
            });

            $.ajax({
                type: "GET",
                url: "{{$page_url}}/get-room-for-payment",
                data: {
                    invoice_ids: invoice_ids,
                    list: list,
                    delete_list_id: delete_list_id
                },
                success: function(data) {
                    // $("#div-form-payment-rent-bill-all").html(data.html);
                    $("#div-form-payment-rent-bill-all").html(data);
                    // if(data.have == 1){
                    //     $('#submit_payment_bill_form_all').prop('disabled', false);
                    // }else{
                    //     $('#submit_payment_bill_form_all').prop('disabled', true);
                    // }
                }
            });
        }
        function deleteBillRoom(id){
            if ($('.billReserveRoom').length > 1) {
                delete_list_id.push(id);
                $("#billReserveRoom"+id).remove();
                document.getElementById("check-table-"+id).checked = false; // ยกเลิก "เต็มจำนวน"
                payMultipleRentBills();
            } else {
                Swal.fire('ไม่สามารถลบได้', 'การชำระค่าจองต้องมีอย่างน้อย 1 ห้อง', 'warning');
            }
        }
        function printPdf(id) {
            $.ajax({
                url: '/pdf/invoice/'+id,
                type: 'GET',
                success: function(html) {
                    const iframe = document.getElementById('print-iframe');
                    const doc = iframe.contentWindow.document;
                    doc.open();
                    doc.write(html);
                    doc.close();

                    // รอโหลดก่อนค่อยพิมพ์
                    iframe.onload = function () {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    };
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
        function printPdfReceipt(id) {
            $.ajax({
                url: '/pdf/receipt/'+id,
                type: 'GET',
                success: function(html) {
                    const iframe = document.getElementById('print-iframe');
                    const doc = iframe.contentWindow.document;
                    doc.open();
                    doc.write(html);
                    doc.close();

                    // รอโหลดก่อนค่อยพิมพ์
                    iframe.onload = function () {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    };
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
        function printPdfMany(id) {
            let url = '/pdf/invoice/'+id;

            if(id == "all"){
                let ids = $('.ids_invoice:checked').map((i, el) => el.value).get();
                if (ids.length === 0){
                    return Swal.fire('โปรดเลือกรายการใบแจ้งหนี้', '', 'warning');
                }
                url = '/pdf/invoice_all/'+ids;
            }

            $.ajax({
                url: url,
                type: 'GET',
                success: function(html) {
                    const iframe = document.getElementById('print-iframe');
                    const doc = iframe.contentWindow.document;
                    doc.open();
                    doc.write(html);
                    doc.close();

                    // รอโหลดก่อนค่อยพิมพ์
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
        function printPdfBill() {
            $.ajax({
                url: '/pdf/invoice-bill-all/1',
                type: 'GET',
                success: function(html) {
                    const iframe = document.getElementById('print-iframe');
                    const doc = iframe.contentWindow.document;
                    doc.open();
                    doc.write(html);
                    doc.close();

                    // รอโหลดก่อนค่อยพิมพ์
                    iframe.onload = function () {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    };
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
        function printExcel(){

            searchData = {}; // reset ก่อน

            $('.p_search').each(function() {
                var inputName = $(this).attr('name');
                var inputValue = $(this).val();
                
                searchData[inputName] = inputValue;
            });

            var query = $.param(searchData);

            window.open('{{$page_url}}/export/excel?' + query, '_blank');
        }
        function printExcelSummary(){

            searchData = {}; // reset ก่อน

            $('.p_search').each(function() {
                var inputName = $(this).attr('name');
                var inputValue = $(this).val();
                
                searchData[inputName] = inputValue;
            });

            var query = $.param(searchData);

            window.open('{{$page_url}}/export/excel-summary?' + query, '_blank');
        }
        $(document).ready(function() {
            $('input[type="radio"]').click(function() {
                var inputValue = $(this).attr("value");
                var targetBox = $("." + inputValue);
                $(".box").not(targetBox).hide();
                $(targetBox).show();
            });
        });
        
        function view(id,de){

            loadData(page);
        
            if(de == 'table'){
                status_detail_waiting_confirm = 0;
            }else{
                status_detail_waiting_confirm = 1;
            }
            $.ajax({
                type: "GET",
                url: "{{ $page_url }}/"+id,
                success: function(data) {
                    $("#viewInvoice").html(data);
                }
            });
        }
        summary();
        function summary(silent){
            $.ajax({
                type: "GET",
                url: "{{ $page_url }}/summary",
                global: !silent, // silent = true → ไม่ trigger loadingOverlay (ใช้กับรีเฟรชเบื้องหลัง)
                success: function(data) {
                    $('#confirm_by_employee').html(data.confirm_by_employee);
                    $('.detail_confirm_by_employee').html(data.confirm_by_employee);
                    $('#confirm_by_ceo').html(data.confirm_by_ceo);
                    $('.confirm_by_ceo').html(data.confirm_by_ceo);
                    $('.confirm_by_employee_confirm_by_ceo').html(data.confirm_by_employee_confirm_by_ceo);
                    $('#transfer_wait_for_confirm').html(data.transfer_wait_for_confirm+' บาท');
                    $('#cash_wait_for_confirm').html(data.cash_wait_for_confirm+' บาท');

                    if(data.confirm_by_employee != "0 บาท"){
                        $('.change_status_all_check').prop("disabled", false)
                    }else{
                        $('.change_status_all_check').prop("disabled", true)
                    }
                    
                }
            });
        }
        // function incomplete(id){
        //     $.ajax({
        //         type: "GET",
        //         url: "{{ $page_url }}/incomplete/"+id,
        //         success: function(data) {
        //             $("#incompleteInvoice").html(data);
        //         }
        //     });
        // }
        function changeStatusBill(id, status, title){
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ '+title+' หรือไม่?',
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
                        type: "POST",
                        url: "{{ $page_url }}/change_status_bill/"+id,
                        data: {
                            _token: "{{ csrf_token() }}",
                            status: status
                        },
                        success: function(response) {
                            if(response == true){
                                $('#invoice').modal('hide');
                                loadData(page);
                                Swal.fire({
                                    title: title+' เรียบร้อยแล้ว',
                                    icon: 'success',
                                    timer: 1500, // ตั้งเวลาเป็น 1500 มิลลิวินาที (1.5 วินาที)
                                    timerProgressBar: true, 
                                    showConfirmButton: false,
                                    customClass: {
                                        title: 'custom-title', // กำหนดคลาสให้กับ title
                                    },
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
                } else if (result.isDismissed) {
                    // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
                }
            });
        }
        function changeDeleteReceipt(receipt_id, invoice_id){
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ ยกเลิก ใบเสร็จ หรือไม่?',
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
                        type: "POST",
                        url: "{{ $page_url }}/delete-receipt/"+receipt_id,
                        data: {
                            _token: "{{ csrf_token() }}",
                        },
                        success: function(response) {
                            if(response == true){
                                loadData(page);
                                Swal.fire({
                                    title: 'ยกเลิก ใบเสร็จ เรียบร้อยแล้ว',
                                    icon: 'success',
                                    timer: 1500, // ตั้งเวลาเป็น 1500 มิลลิวินาที (1.5 วินาที)
                                    timerProgressBar: true, 
                                    showConfirmButton: false,
                                    customClass: {
                                        title: 'custom-title', // กำหนดคลาสให้กับ title
                                    },
                                });
                                view(invoice_id,'table');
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

        // แสดง loadingOverlay อัตโนมัติทุกครั้งที่มีการโหลดข้อมูลผ่าน ajax
        // NOTE: ajax ในหน้านี้ไม่ได้ตั้ง timeout ถ้า request หลุด/ค้างกลางคัน (มือถือสลับเสา, เน็ตหลุด)
        // XHR จะ pending ค้างเป็นนาที ๆ ทำให้ ajaxStop ไม่ยิง overlay เต็มจอ (z-index 9999) ค้างถาวรจนต้อง reload
        // จึงมี "ตัวกันค้าง" (watchdog): ถ้าเงียบไปนานเกินไปโดยไม่มี request ใหม่/ไม่มีตัวไหนจบ ให้ปลด overlay เสมอ
        var __overlayWatchdog = null;
        function __hideOverlay() {
            var ov = document.getElementById('loadingOverlay');
            if (ov) ov.style.display = 'none';
            if (__overlayWatchdog) { clearTimeout(__overlayWatchdog); __overlayWatchdog = null; }
        }
        $(document).ajaxStart(function () {
            var ov = document.getElementById('loadingOverlay');
            if (ov) ov.style.display = 'flex';
        });
        // re-arm ตัวกันค้างทุกครั้งที่มี request ใหม่ (chain ปกติจะต่ออายุเรื่อย ๆ)
        // จะยิงก็ต่อเมื่อ "เงียบสนิท" 30 วิ = มี request ค้างไม่ได้ response จริง ๆ
        $(document).ajaxSend(function () {
            if (__overlayWatchdog) clearTimeout(__overlayWatchdog);
            __overlayWatchdog = setTimeout(function () {
                __hideOverlay();
                Swal.fire({
                    title: 'การเชื่อมต่อมีปัญหา',
                    text: 'โหลดข้อมูลไม่สำเร็จ (การเชื่อมต่ออาจหลุด) กรุณาตรวจสอบผลลัพธ์แล้วลองใหม่อีกครั้ง',
                    icon: 'warning'
                });
            }, 30000);
        });
        $(document).ajaxStop(__hideOverlay);
        // request ตัวใด error/timeout ก็ต้องปลด overlay เสมอ กันจอค้าง
        $(document).ajaxError(__hideOverlay);

        var page = "{{$page_url}}/datatable";
        var searchData = {};
        loadData(page);

        var ch = "pills-profile";
        function ch_div(id_ch){
            ch = id_ch;
        }
        // ค้นหา/กรอง → แสดง loading เฉพาะในตาราง ไม่บังทั้งจอ
        function searchTable(){
            clearTimeout(searchTimer); // กด dropdown/เปลี่ยนเดือน ระหว่างที่ยังรอ debounce → ยิงครั้งเดียว
            loadData("{{$page_url}}/datatable", false, true);
        }
        // ช่องพิมพ์ค้นหา: รอหยุดพิมพ์ 400ms แล้วค่อยยิง ไม่ยิงทุกตัวอักษร
        var searchTimer = null;
        function searchTableDebounced(){
            clearTimeout(searchTimer);
            searchTimer = setTimeout(searchTable, 400);
        }
        var loadDataXhr = null; // request ตารางที่ยังค้างอยู่ — มีอันใหม่ให้ยกเลิกอันเก่า กันผลเก่ามาทับผลใหม่
        var lastSummaryMonth = null; // เดือนล่าสุดที่อัปเดตยอดสรุป/จำนวนห้องค้างสร้างบิลแล้ว
        function loadData(pages, silent, inTable){
            if (loadDataXhr) {
                loadDataXhr.abort();
            }

            if (inTable) {
                var box = $("#pills-tabContent");
                box.css('min-height', box.outerHeight()); // กันหน้ากระตุก/หดตอนเปลี่ยนเนื้อหา
                box.html('<div class="d-flex justify-content-center align-items-center py-5">'
                        + '<div class="spinner-border spinner-border-sm me-2" role="status"></div>'
                        + '<span>กำลังโหลดข้อมูล...</span></div>');
            }

            $('.p_search').each(function() {
                var inputName = $(this).attr('name'); // ดึงชื่อ attribute 'name' ของ input
                var inputValue = $(this).val(); // ดึงค่า value ของ input

                searchData[inputName] = inputValue; // เก็บข้อมูลลงในออบเจ็กต์ searchData
            });

            // alert(page);
            page = pages;
            loadDataXhr = $.ajax({
                type: "GET",
                url: pages,
                data: searchData,
                global: !(silent || inTable), // silent/inTable → ไม่ trigger loadingOverlay เต็มจอ
                complete: function(xhr) {
                    if (loadDataXhr === xhr) loadDataXhr = null;
                },
                error: function(xhr, status) {
                    if (status === 'abort') return; // ถูกยกเลิกเพราะมี request ใหม่ ไม่ใช่โหลดไม่สำเร็จ
                    if (inTable) {
                        $("#pills-tabContent").css('min-height', '')
                            .html('<div class="text-center text-danger py-5">โหลดข้อมูลไม่สำเร็จ กรุณาลองใหม่อีกครั้ง</div>');
                    }
                },
                success: function(data) {
                    $("#pills-tabContent").css('min-height', '').html(data);
                    $('#'+ch).addClass('active');
                    let selectedMonth = $('#exampleFormControlInput1').val(); // เช่น "2024-05"
                    let thaiMonthText = formatThaiMonth(selectedMonth);        // ได้ "พฤษภาคม 2024"
                    // console.log(thaiMonthText);
                    $('#thai-month-label').html(thaiMonthText);

                    // ตารางขึ้นแล้ว → ยอดสรุป/จำนวนห้องค้างสร้างบิล ให้อัปเดตเบื้องหลังแบบ silent
                    // ไม่ต้องให้ loadingOverlay ค้างรอ (overlay ปิดตอน ajaxStop = รอทุก request ที่เป็น global)
                    // สองตัวนี้ขึ้นกับ "เดือน" เท่านั้น ไม่ขึ้นกับคำค้นหา/ตึก/ชั้น/สถานะ → ค้นหา/กรอง (inTable) ในเดือนเดิมไม่ต้องยิงซ้ำ
                    // (get-count-rooms-missing-invoices ใช้หลายวินาที ยิงทุกครั้งที่กรองทำให้การค้นหาครั้งต่อไปต้องรอคิว)
                    // โหลดครั้งแรก / หลังชำระเงิน-คอนเฟิร์ม (ไม่ใช่ inTable) / เปลี่ยนเดือน → ยิงเหมือนเดิม
                    if (!inTable || selectedMonth !== lastSummaryMonth) {
                        lastSummaryMonth = selectedMonth;
                        summary(true);
                        updateMissingInvoicesCount(true);
                    }

                    // let [year, month] = selectedMonth.split('-');
                    // getRoomsMissingInvoices(month, year);
                    // $("#table-data").html(data);
                }
            });
            // alert(page);
        }
        function formatThaiMonth(monthStr) {
            const months = [
                'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
                'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
            ];

            const parts = monthStr.split('-'); // ["2024", "05"]
            const year = parts[0];
            const monthIndex = parseInt(parts[1], 10) - 1;

            return `${months[monthIndex]} ${year}`;
        }


        var status_detail_waiting_confirm = 0;
        $('#invoice').on('hidden.bs.modal', function () {
            if(status_detail_waiting_confirm == 1){
                $('#editserviceModal').modal('show');
            };
        });
        function waitingForConfirmation() // Modal รอคอนเฟิร์ม
        {
            document.getElementById('loadingOverlay').style.display = 'flex';
            $.ajax({
                type: "GET",
                url: "{{$page_url}}/waiting-for-confirmation",
                // data: searchData,
                success: function(data) {
                    $("#detail").html(data);
                    summary();
                    document.getElementById('loadingOverlay').style.display = 'none';
                }
            });
            // alert(page);
        }
        // ปุ่มลอยสร้างบิล: loading เฉพาะโหลดครั้งแรก และตอนเปลี่ยนเดือน
        var countedMonth = null; // เดือนที่ปุ่มแสดงจำนวนห้องค้างอยู่ตอนนี้
        function setCreateBillLoading()
        {
            let btn = $('#btn-create-rent-bill');
            btn.prop('disabled', true).removeClass('btn-warning').addClass('btn-secondary');
            btn.find('.btn-loading').show();
            btn.find('.btn-icon').hide();
            btn.find('.btn-label-text').text('สร้างบิลค่าเช่า');
            $('#countMissingInvoices').hide();
        }
        function updateMissingInvoicesCount(silent) // อัปเดตจำนวนห้องที่ค้างสร้างบิลบนปุ่มลอย
        {
            let selectedMonth = $('#exampleFormControlInput1').val(); // เช่น "2026-05"
            if (!selectedMonth) return;
            let [year, month] = selectedMonth.split('-');

            let btn   = $('#btn-create-rent-bill');
            let badge = $('#countMissingInvoices');
            let label = btn.find('.btn-label-text');

            if (selectedMonth !== countedMonth) {
                setCreateBillLoading();
            }

            $.ajax({
                type: "GET",
                url: "{{$page_url}}/get-count-rooms-missing-invoices/"+month+"/"+year,
                global: !silent, // silent = true → ไม่ trigger loadingOverlay (ใช้กับรีเฟรชเบื้องหลัง)
                complete: function() {
                    // ผู้ใช้เปลี่ยนเดือนไปแล้วระหว่างรอ → ปล่อยให้ request ของเดือนใหม่ปิด loading เอง
                    if ($('#exampleFormControlInput1').val() !== selectedMonth) return;
                    btn.prop('disabled', false);
                    btn.find('.btn-loading').hide();
                    btn.find('.btn-icon').show();
                },
                error: function() {
                    if ($('#exampleFormControlInput1').val() !== selectedMonth) return;
                    label.text('สร้างบิลค่าเช่า');
                },
                success: function(res) {
                    if ($('#exampleFormControlInput1').val() !== selectedMonth) return;
                    countedMonth = selectedMonth;
                    let count = (res && res.count) ? res.count : 0;

                    if (count > 0) {
                        btn.removeClass('btn-secondary').addClass('btn-warning');
                        label.text('สร้างบิลค่าเช่า ('+count+' ห้องค้าง)');
                        badge.text(count).show();
                    } else {
                        btn.removeClass('btn-warning').addClass('btn-secondary');
                        label.text('สร้างบิลค่าเช่า');
                        badge.hide();
                    }
                }
            });
        }
        function getRoomsMissingInvoices_Onclick()
        {
            let selectedMonth = $('#exampleFormControlInput1').val(); // เช่น "2024-05"
            console.log(selectedMonth);
            let [year, month] = selectedMonth.split('-');
            console.log(year);
            console.log(month);
            getRoomsMissingInvoices(month, year);
        }
        function getRoomsMissingInvoices(m, Y) // เดือน, ปี // Modal แสดงบิลที่ต้องสร้างเอง
        {
            document.getElementById('loadingOverlay').style.display = 'flex';
            $.ajax({
                type: "GET",
                url: "{{$page_url}}/get-rooms-missing-invoices/"+m+"/"+Y,
                // data: searchData,
                success: function(data) {
                    $("#rooms-missing-invoices").html(data);
                    let thaiMText = formatThaiMonth(Y+"-"+m)
                    $('#thaiMText').html(thaiMText)
                    document.getElementById('loadingOverlay').style.display = 'none';
                }
            });
            // alert(page);
        }
        function getFormClearBalance(){ // Modal รอคอนเฟิร์ม
            $.ajax({
                type: "GET",
                url: "{{$page_url}}/get-form-clear-balance",
                // data: searchData,
                success: function(data) {
                    $("#get-form-clear-balance").html(data);
                }
            });
            // alert(page);
        }
        function confirmation(){ // Modal รอคอนเฟิร์ม
            $.ajax({
                type: "GET",
                url: "{{$page_url}}/confirmation",
                // data: searchData,
                success: function(data) {
                    $("#confirmation").html(data);
                }
            });
            // alert(page);
        }
        $('#payment_bill_form_all').on('submit', function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ

            if (!this.checkValidity()) {
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }

            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ ชำระเงิน ค่าเช่าห้อง หรือไม่?',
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
                    let form = document.getElementById('payment_bill_form_all');
                    let formData = new FormData(form);
                    formData.append('_token', '{{ csrf_token() }}'); // สำหรับ Laravel CSRF

                    $.ajax({
                        url: 'room/receipt/all',
                        type: 'POST',
                        data: formData,
                        contentType: false, // ต้องมีเพื่อให้ส่ง multipart/form-data ได้
                        processData: false,
                        success: function(response) {
                            if (response == true) {
                                var modalEl = document.getElementById('modal-payment-bill-all');
                                var modalInstance = bootstrap.Modal.getInstance(modalEl); // <-- ดึง instance ที่เปิดอยู่
                                if (modalInstance) {
                                    modalInstance.hide(); // <-- ซ่อน modal ที่เปิดอยู่จริง
                                }
                                // Swal.fire('ชำระเงิน ค่าเช่าห้อง เรียบร้อยแล้ว', '', 'success').then((result) => {
                                //     location.reload();
                                // });
                                Swal.fire({
                                    title: 'ชำระเงิน ค่าเช่าห้อง เรียบร้อยแล้ว',
                                    icon: 'success',
                                    timer: 1500, // ตั้งเวลาเป็น 1500 มิลลิวินาที (1.5 วินาที)
                                    timerProgressBar: true, 
                                    showConfirmButton: false,
                                    customClass: {
                                        title: 'custom-title', // กำหนดคลาสให้กับ title
                                    },
                                });
                                location.reload();
                                loadData(page);
                                summary()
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
        
        function changeStatusAllCheck(){
            let ids = [];
            $('.ids_receipt:checked').each(function() {
                ids.push($(this).val());
            });

            // ✅ ตรวจสอบก่อนส่ง
            if (ids.length === 0) {
                Swal.fire('กรุณาเลือกอย่างน้อย 1 รายการ', '', 'warning');
                return;
            }

            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ ชำระเงินทั้งหมด หรือไม่?',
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
                        type: "POST",
                        url: "{{ $page_url }}/change_status_bill_receipt",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: ids,
                            status: 5
                        },
                        success: function(response) {
                            if(response == true){
                                // Bootstrap 5 ไม่มี jQuery plugin (.modal()) — ต้องใช้ instance API
                                let invoiceEl = document.getElementById('invoice');
                                let invoiceModal = invoiceEl ? bootstrap.Modal.getInstance(invoiceEl) : null;
                                if (invoiceModal) invoiceModal.hide();
                                loadData(page);
                                Swal.fire({
                                    title: 'ชำระเงินทั้งหมด เรียบร้อยแล้ว',
                                    icon: 'success',
                                    timer: 1500,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                    customClass: {
                                        title: 'custom-title',
                                    },
                                }).then(() => {

                                    waitingForConfirmation();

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
                } else if (result.isDismissed) {
                    // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
                }
            });
            // var selectedValues = $('input.confirm-bill:checked').map(function() {
            //     return this.value;
            // }).get();

            // // แสดงผลลัพธ์
            // if (selectedValues.length === 0) {
            //     return 1;
            // } else {
            //     changeStatusBill(selectedValues, 2, "คอนเฟิร์มบิล");
            // }
        }
        function confirmBillAll(){
            let ids = [];
            $('.ids_invoice:checked').each(function() {
                ids.push($(this).val());
            });

            // // ✅ ตรวจสอบก่อนส่ง
            // if (ids.length === 0) {
            //     Swal.fire('กรุณาเลือกอย่างน้อย 1 รายการ', '', 'warning');
            //     return;
            // }

            // ถามก่อนว่าบิลที่เลือกมีใบที่เกินกำหนดชำระแล้วไหม → แจ้งจำนวนใบและยอดค่าปรับที่จะเพิ่ม
            $.ajax({
                type: "POST",
                url: "{{ $page_url }}/confirm-bill-all",
                data: { _token: "{{ csrf_token() }}", id: ids, preview: 1 },
            }).always(function (res) {
                let fineNote = '';
                if (res && res.count > 0) {
                    fineNote = '<div class="alert alert-warning text-start mt-3 mb-0" style="white-space: normal;">'
                        + '<i class="ti ti-alert-triangle me-1"></i>มีบิลที่เกินกำหนดชำระแล้ว <b>' + res.count + ' ใบ</b>'
                        + '<br>เมื่อคอนเฟิร์ม ระบบจะเพิ่มค่าปรับ เกินชำระ รวมเป็นเงิน <b>' + Number(res.total).toLocaleString() + ' บาท</b>'
                        + '<br>ยอดรวมหลังคอนเฟิร์มบิล (' + res.count + ' ใบนี้) <b class="text-danger fs-5">' + Number(res.total_after).toLocaleString() + ' บาท</b></div>';
                }
                confirmBillAllAsk(ids, fineNote);
            });
        }
        function confirmBillAllAsk(ids, fineNote){
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                html: 'คุณต้องการ คอนเฟิร์มบิล ทั้งหมด หรือไม่?' + fineNote,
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
                        type: "POST",
                        url: "{{ $page_url }}/confirm-bill-all",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: ids,
                            // building: $('#selectpickerBuilding').val(),
                            // floor: $('#selectpickerFloor').val(),
                            status: 7
                        },
                        success: function(response) {
                            if(response == true){
                                loadData(page);
                                Swal.fire({
                                    title: 'คอนเฟิร์มบิล ทั้งหมด เรียบร้อยแล้ว',
                                    icon: 'success',
                                    timer: 1500, // ตั้งเวลาเป็น 1500 มิลลิวินาที (1.5 วินาที)
                                    timerProgressBar: true, 
                                    showConfirmButton: false,
                                    customClass: {
                                        title: 'custom-title', // กำหนดคลาสให้กับ title
                                    },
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
                } else if (result.isDismissed) {
                    // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
                }
            });
            // var selectedValues = $('input.confirm-bill:checked').map(function() {
            //     return this.value;
            // }).get();

            // // แสดงผลลัพธ์
            // if (selectedValues.length === 0) {
            //     return 1;
            // } else {
            //     changeStatusBill(selectedValues, 2, "คอนเฟิร์มบิล");
            // }
        }
        function changeStatusByInvoiceCheck(){
            let ids = [];
            $('.ids_invoice:checked').each(function() {
                ids.push($(this).val());
            });

            // ✅ ตรวจสอบก่อนส่ง
            if (ids.length === 0) {
                Swal.fire('กรุณาเลือกอย่างน้อย 1 รายการ', '', 'warning');
                return;
            }

            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการ ชำระเงินทั้งหมด หรือไม่?',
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
                        type: "POST",
                        url: "{{ $page_url }}/change_status_bill_invoice",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: ids,
                            status: 5
                        },
                        success: function(response) {
                            if(response == true){
                                $('#invoice').modal('hide');
                                loadData(page);
                                waitingForConfirmation();
                                Swal.fire({
                                    title: 'ชำระเงินทั้งหมด เรียบร้อยแล้ว',
                                    icon: 'success',
                                    timer: 1500, // ตั้งเวลาเป็น 1500 มิลลิวินาที (1.5 วินาที)
                                    timerProgressBar: true, 
                                    showConfirmButton: false,
                                    customClass: {
                                        title: 'custom-title', // กำหนดคลาสให้กับ title
                                    },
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
                } else if (result.isDismissed) {
                    // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
                }
            });
            // var selectedValues = $('input.confirm-bill:checked').map(function() {
            //     return this.value;
            // }).get();

            // // แสดงผลลัพธ์
            // if (selectedValues.length === 0) {
            //     return 1;
            // } else {
            //     changeStatusBill(selectedValues, 2, "คอนเฟิร์มบิล");
            // }
        }
        
    </script>
    <script src="assets/vendor/libs/select2/select2.js"></script>
    <script src="assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="assets/js/forms-selects.js"></script>

</body>

</html>