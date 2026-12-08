<meta charset="utf-8" />
<meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />


<meta name="description" content="" />
<base href="{{ url('/') }}/">
<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="assets/img/illustrations/main.png" />

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
    rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@100;200;300;400;500;600;700&display=swap"
    rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="assets/vendor/fonts/fontawesome.css" />
<link rel="stylesheet" href="assets/vendor/fonts/tabler-icons.css" />
<link rel="stylesheet" href="assets/vendor/fonts/flag-icons.css" />

<!-- Core CSS -->
<link rel="stylesheet" href="assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
<link rel="stylesheet" href="assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
<link rel="stylesheet" href="assets/css/demo.css" />

<!-- Vendors CSS -->
<link rel="stylesheet" href="assets/vendor/libs/node-waves/node-waves.css" />
<link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
<link rel="stylesheet" href="assets/vendor/libs/typeahead-js/typeahead.css" />
{{-- <link rel="stylesheet" href="assets/vendor/libs/flatpickr/flatpickr.css" /> --}}
{{-- โหลด CSS flatpickr ไว้ที่ header กลาง: หน้าต่างที่โหลดผ่าน ajax (เช่น ชำระเงิน) ใส่ <link> ไว้ในเนื้อหาตัวเอง
     พอเนื้อหาถูกแทนที่ CSS หายแต่ปฏิทินที่ flatpickr ต่อไว้ท้าย body ยังค้าง → โผล่เป็นตัวเลข 1-30 เหมือน pagination เพี้ยน --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css" />
{{-- <link rel="stylesheet" href="assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css" /> --}}
<link rel="stylesheet" href="assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
{{-- <link rel="stylesheet" href="assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" /> --}}
<link rel="stylesheet" href="assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css" />
{{-- <link rel="stylesheet" href="assets/vendor/libs/select2/select2.css" />
<link rel="stylesheet" href="assets/vendor/libs/bootstrap-select/bootstrap-select.css" /> --}}
{{-- <link rel="stylesheet" href="assets/vendor/libs/sweetalert2/sweetalert2.css" /> --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="assets/vendor/fonts/tabler-icons.css" />

<link rel="stylesheet" href="assets/vendor/libs/select2/select2.css" />
<link rel="stylesheet" href="assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
    <style>
        .swal2-container {
            z-index: 9999 !important; /* ปรับ z-index ของ SweetAlert */
        }
    </style>
    <style>
        .custom-title {
            margin-bottom: 50px; /* ปรับค่าตามต้องการ */
        }
        
    </style>
    
<!-- Page CSS -->

<!-- Helpers -->
<script src="assets/vendor/js/helpers.js"></script>
<!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
<!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
<script src="assets/vendor/js/template-customizer.js"></script>
<!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
<script src="assets/js/config.js"></script>

<style>
    table.dataTable thead th {
        padding: 6px 10px !important;
        font-size: 15px;
        line-height: 2.5;
        white-space: nowrap;
    }

    .table-custom thead tr {
        background: #e8f4ff !important;
        border-bottom: 1px solid #d4e7f9;
    }
    .table-custom tbody td {
        padding: 6px 10px;
        font-size: 15px;
    }
    .table-custom tbody tr:hover {
        background: #f7fbff;
    }

    /* ป้ายชื่อผู้ใช้งานบน navbar */
    .user-chip,
    .user-chip * {
        /* ป้ายชื่อผู้ใช้เป็นข้อมูลแสดงผล กดไม่ได้ จึงต้องไม่ขึ้นเป็นรูปมือ */
        cursor: default;
    }
    .user-chip {
        background-color: #fff5eb;
        border: 1px solid #ffe0bf;
        border-radius: 50rem;
        padding: 0.25rem 1rem 0.25rem 0.3rem;
    }
    .user-chip .user-chip-name {
        font-size: 16.4px;
        font-weight: 600;
    }
    .user-chip .user-chip-position {
        font-size: 14px;
        margin-top: 1px;
    }

    /* ป้ายชื่อสาขาที่กำลังเข้าใช้งาน (คลิกเพื่อกลับไปหน้ารวมสาขา) */
    .branch-chip {
        background-color: #d3f0ec;
        border: 1px solid #54BAB9;
        border-radius: 6px;
        padding: 0.3rem 1rem 0.3rem 0.35rem;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .branch-chip:hover {
        background-color: #bde8e2;
        border-color: #3d9f9e;
    }
    /* ไอคอนทึบ ช่วยดึงน้ำหนักให้ป้ายไม่จม */
    .branch-chip .branch-chip-icon {
        background-color: #54BAB9 !important;
        color: #fff !important;
    }
    .branch-chip .branch-chip-name {
        font-size: 1.05rem;
        font-weight: 600;
        color: #226b6a;
    }
</style>
{{-- ทับสีธีมให้เข้มขึ้นทั้งระบบ (ตัวหนังสือเทา -> ดำ) ต้องอยู่หลัง CSS ธีมเสมอ --}}
@include('layout.inc_color_override')