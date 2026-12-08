<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
    @include('layout/inc_header')
    <title>Dashboard - CRM | Vuexy - Bootstrap Admin Template</title>
</head>
<style>
    .modalHeadDecor .modal-header {
        padding: 0;
    }

    .modalHeadDecor .modal-title {
        padding: 1.25rem 1.5rem 1.25rem;
        color: white;
        background-color: #54BAB9;
        position: relative;
    }

    .modalHeadDecor .modal-title::after {
        position: absolute;
        top: 0;
        right: -65px;
        content: '';
        width: 0;
        height: 0;
        border-top: 65px solid #54BAB9;
        border-right: 65px solid transparent;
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
                                    <div class="card-header border-bottom border-light">
                                        <div class="row g-3 justify-content-between">
                                            <div class="col-sm-6">
                                                <h4 class="mb-0">
                                                    <i class="tf-icons ti ti-news text-main ti-md"></i>
                                                    สัญญาเช่า
                                                </h4>
                                            </div>
                                            <!-- <div class="col-sm-6 text-end">
                                                <button type="button" class="btn btn-main waves-effect waves-light"
                                                    data-bs-toggle="modal" data-bs-target="#addModal"><i
                                                        class="ti-xs ti ti-plus me-2"></i>เพิ่มบัญชี</button>
                                            </div> -->
                                            {{-- <div class="col-md-12 flex text-end" style="padding-right: unset !important;">
                                                <button
                                                        style="padding-right: 14px;padding-left: 14px;margin-right: 0px;"
                                                        class="btn btn-success buttons-collection  btn-info waves-effect waves-light"
                                                        tabindex="0" aria-controls="DataTables_Table_0"
                                                        type="button" aria-haspopup="dialog"
                                                        aria-expanded="false" data-bs-toggle="modal" data-bs-target="#addserviceModal">
                                                    <span><i class="ti ti-plus"></i> เพิ่มบริษัท</span>
                                                </button>
                                            </div> --}}
                                            {{-- <div class="col-sm-12">
                                                <label for="exampleFormControlInput1" class="form-label">ชื่อบริษัท</label>
                                                <input type="text" class="form-control" name="name" id="exampleFormControlInput1" placeholder="" value="{{ @$company['name'] ?? 'ORANGE TECHNOLOGY SOLUTION COMPANY LIMITED' }}" />
                                            </div>
                                            <div class="col-sm-12">
                                                <label for="exampleFormControlInput1" class="form-label">รายละเอียด</label>
                                                <input type="text" class="form-control" name="detail" id="exampleFormControlInput1" placeholder="" value="{{ @$company['detail'] ?? 'รับผิดชอบ ค่าเช่าห้อง' }} " />
                                            </div>
                                            <label class="form-label">เลือกรับผิดชอบ</label>
                                            <div class="d-flex gap-3 mt-0">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="period_type" id="daily" value="daily" checked>
                                                    <label class="form-check-label" for="daily">
                                                        ค่าเช่าห้อง
                                                    </label>
                                                </div>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="period_type" id="monthly" value="monthly">
                                                    <label class="form-check-label" for="monthly">
                                                        ค่านำค่าไฟ
                                                    </label>
                                                </div>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="period_type" id="yearly" value="yearly">
                                                    <label class="form-check-label" for="yearly">
                                                        ค่าบริการ
                                                    </label>
                                                </div>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <div class="card-body pt-4">
                                        <form id="form_submit">
                                        @csrf
                                            <h4>คลิกเพื่อใส่ข้อมูล</h4>
                                            <div class="mb-3 d-flex gap-2 flex-wrap">
                                                <button type="button" data-text="{ชื่อหอพัก}" class="btn btn-outline-secondary waves-effect addCondition">ชื่อหอพัก</button>
                                                <button type="button" data-text="{ที่อยู่หอพัก}" class="btn btn-outline-secondary waves-effect addCondition">ที่อยู่หอพัก</button>
                                                <button type="button" data-text="{เบอร์โทรติดต่อหอพัก}" class="btn btn-outline-secondary waves-effect addCondition">เบอร์โทรติดต่อหอพัก</button>
                                                <button type="button" data-text="{วันที่ปัจจุบัน}" class="btn btn-outline-secondary waves-effect addCondition">วันที่ปัจจุบัน</button>
                                                <button type="button" data-text="{เดือน/ปีปัจจุบัน}" class="btn btn-outline-secondary waves-effect addCondition">เดือน/ปีปัจจุบัน</button>
                                                <button type="button" data-text="{วัน}" class="btn btn-outline-secondary waves-effect addCondition">วัน (เลข)</button>
                                                <button type="button" data-text="{เดือน}" class="btn btn-outline-secondary waves-effect addCondition">เดือน (ชื่อไทย)</button>
                                                <button type="button" data-text="{ปีพ.ศ.}" class="btn btn-outline-secondary waves-effect addCondition">ปี พ.ศ.</button>
                                                <button type="button" data-text="{ชื่อผู้เช่า}" class="btn btn-outline-secondary waves-effect addCondition">ชื่อผู้เช่า</button>
                                                <button type="button" data-text="{หมายเลขบัตรประชาชนผู้เช่า}" class="btn btn-outline-secondary  waves-effect addCondition">หมายเลขบัตรประชาชนผู้เช่า</button>
                                                <button type="button" data-text="{เบอร์โทรผู้เช่า}" class="btn btn-outline-secondary  waves-effect addCondition">เบอร์โทรผู้เช่า</button>
                                                <button type="button" data-text="{หมายเลขห้องพัก}" class="btn btn-outline-secondary  waves-effect addCondition">หมายเลขห้องพัก</button>
                                                <button type="button" data-text="{หมายเลขชั้นของห้องพัก}" class="btn btn-outline-secondary  waves-effect addCondition">หมายเลขชั้นของห้องพัก</button>
                                                <button type="button" data-text="{ระยะเวลาสัญญา}" class="btn btn-outline-secondary  waves-effect addCondition">ระยะเวลาสัญญา</button>
                                                <button type="button" data-text="{วันที่เริ่มต้นสัญญา}" class="btn btn-outline-secondary  waves-effect addCondition">วันที่เริ่มต้นสัญญา</button>
                                                <button type="button" data-text="{วันที่สิ้นสุดสัญญา}" class="btn btn-outline-secondary  waves-effect addCondition">วันที่สิ้นสุดสัญญา</button>
                                                <button type="button" data-text="{เงินประกันห้อง}" class="btn btn-outline-secondary  waves-effect addCondition">เงินประกันห้อง</button>
                                                <button type="button" data-text="{เงินประกันห้อง(ตัวอักษร)}" class="btn btn-outline-secondary  waves-effect addCondition">เงินประกันห้อง (ตัวอักษร)</button>
                                                <button type="button" data-text="{ค่าเช่าห้อง}" class="btn btn-outline-secondary  waves-effect addCondition">ค่าเช่าห้อง</button>
                                                <button type="button" data-text="{ค่าเช่าเฟอร์นิเจอร์}" class="btn btn-outline-secondary  waves-effect addCondition">ค่าเช่าเฟอร์นิเจอร์</button>
                                                <button type="button" data-text="{ค่าเช่าห้องไม่รวมค่าเฟอร์นิเจอร์}" class="btn btn-outline-secondary  waves-effect addCondition">ค่าเช่าห้องไม่รวมค่าเฟอร์นิเจอร์</button>
                                                <button type="button" data-text="{วันที่สิ้นสุดการชำระเงิน}" class="btn btn-outline-secondary  waves-effect addCondition">วันที่สิ้นสุดการชำระเงิน</button>
                                                <button type="button" data-text="{เลขมิเตอร์ไฟฟ้าเข้าพัก}" class="btn btn-outline-secondary  waves-effect addCondition">เลขมิเตอร์ไฟฟ้าเข้าพัก</button>
                                                <button type="button" data-text="{เลขมิเตอร์น้ำเข้าพัก}" class="btn btn-outline-secondary  waves-effect addCondition">เลขมิเตอร์น้ำเข้าพัก</button>
                                                <button type="button" data-text="{ลายเซนต์ผู้เช่า}" class="btn btn-outline-secondary  waves-effect addCondition">ลายเซนต์ผู้เช่า</button>
                                            </div>
                                            {{-- ระยะขอบกระดาษ (mm) ใช้ทั้งในตัวแก้ไข, ตัวอย่างก่อนพิมพ์ และหน้าพิมพ์สัญญาจริง --}}
                                            <h4 class="mt-4">ระยะขอบกระดาษ (มม.)</h4>
                                            <div class="row g-3 mb-3">
                                                <div class="col-6 col-md-3">
                                                    <label for="margin_top" class="form-label">บน</label>
                                                    <input type="number" min="0" max="50" class="form-control" id="margin_top" name="margin_top" value="{{ @$data->margin_top ?? 20 }}" />
                                                </div>
                                                <div class="col-6 col-md-3">
                                                    <label for="margin_bottom" class="form-label">ล่าง</label>
                                                    <input type="number" min="0" max="50" class="form-control" id="margin_bottom" name="margin_bottom" value="{{ @$data->margin_bottom ?? 20 }}" />
                                                </div>
                                                <div class="col-6 col-md-3">
                                                    <label for="margin_left" class="form-label">ซ้าย</label>
                                                    <input type="number" min="0" max="50" class="form-control" id="margin_left" name="margin_left" value="{{ @$data->margin_left ?? 20 }}" />
                                                </div>
                                                <div class="col-6 col-md-3">
                                                    <label for="margin_right" class="form-label">ขวา</label>
                                                    <input type="number" min="0" max="50" class="form-control" id="margin_right" name="margin_right" value="{{ @$data->margin_right ?? 20 }}" />
                                                </div>
                                            </div>

                                            <textarea id="detail" name="detail">{{ @$data->detail }}</textarea>

                                            {{-- <div class="row">
                                                <div class="col-xs-12">
                                                  <button class="btn btn-blue" type="button" name="button" ng-click="printSampleContract(htmlString)">
                                                    <i class="fa fa-print"></i> พิมพ์ตัวอย่าง
                                                  </button>
                                                  <button class="btn btn-green pull-right" type="button" name="button" ng-click="saveContractHtml(htmlString)">
                                                    <i class="fa fa-print"></i> บันทึกสัญญา
                                                  </button>
                                                  <button class="btn btn-default pull-right" style="margin-right:5px" type="button" name="button" ng-click="resetContract()">
                                                    กลับสู่สัญญาเริ่มต้น
                                                  </button>
                                                </div>
                                              </div> --}}

                                            <div class="row mt-3">
                                                <div class="col-md-10"><button type="button" class="btn btn-warning" onclick="print_show();"><i class="fa fa-print me-2"></i>พิมพ์ตัวอย่าง</button></div>
                                                <div class="col-md-2 text-end">
                                                    {{-- ฝั่งเซิร์ฟเวอร์กันไว้ที่ CheckPermission (POST setting/rental-contract) --}}
                                                    @can('permission', \App\Models\Permission::CONTRACT_TEXT_EDIT)
                                                        <button type="button" class="btn btn-main" onclick="check_add();"><i class="ti-xs ti ti-device-floppy me-2"></i>บันทึกแก้ไข</button>
                                                    @else
                                                        <button type="button" class="btn btn-main" disabled title="ไม่มีสิทธิ์แก้ไขข้อความสัญญาเช่า"><i class="ti-xs ti ti-device-floppy me-2"></i>บันทึกแก้ไข</button>
                                                    @endcan
                                                </div>
                                            </div>
                                        </form>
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

        <!-- iframe ซ่อนไว้สำหรับพิมพ์ตัวอย่างสัญญาเช่า (พิมพ์ในแท็บเดิม ไม่เปิดหน้าต่างใหม่) -->
        <iframe id="printPreviewFrame" style="position:absolute; width:0; height:0; border:0; visibility:hidden;"></iframe>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>

    <!-- / Layout wrapper -->
    @include('layout/inc_js')
    <script src="assets/vendor/libs/tinymce/tinymce.min.js"></script>
    <script>

        var name = '';
        var address = '';
        var dormPhone = '';
        var toDay = '';
        var thisMonthYear = '';
        var day = '';
        var thaiMonth = '';
        var buddhistYear = '';
        var renter = '';
        var cartID = '';
        var tel = '';
        var roomName = '';
        var floorName = '';
        var contractPeriod = '';
        var contractDate = '';
        var contractEndDate = '';
        var deposit = '';
        var depositText = '';
        var allRoomRent = '';
        var furnitureRental = '';
        var roomRent = '';
        var paymentDueDate = '';
        var electricityStartUnit = '';
        var waterStartUnit = '';
        var tenant_signature = '';

        function generatePlaceholdersFromButtons() {
            const placeholders = {};
            document.querySelectorAll('.addCondition').forEach(button => {
                const key = button.getAttribute('data-text');
                placeholders[key] = getPlaceholderValue(key);
            });
            return placeholders;
        }
        function getPlaceholderValue(key) {
            switch (key) {
                case '{ชื่อหอพัก}': return name;
                case '{ที่อยู่หอพัก}': return address;
                case '{เบอร์โทรติดต่อหอพัก}': return dormPhone;
                case '{วันที่ปัจจุบัน}': return toDay;
                case '{เดือน/ปีปัจจุบัน}': return thisMonthYear;
                case '{วัน}': return day;
                case '{เดือน}': return thaiMonth;
                case '{ปีพ.ศ.}': return buddhistYear;
                case '{ชื่อผู้เช่า}': return renter;
                case '{หมายเลขบัตรประชาชนผู้เช่า}': return cartID;
                case '{เบอร์โทรผู้เช่า}': return tel;
                case '{หมายเลขห้องพัก}': return roomName;
                case '{หมายเลขชั้นของห้องพัก}': return floorName;
                case '{ระยะเวลาสัญญา}': return contractPeriod;
                case '{วันที่เริ่มต้นสัญญา}': return contractDate;
                case '{วันที่สิ้นสุดสัญญา}': return contractEndDate;
                case '{เงินประกันห้อง}': return deposit;
                case '{เงินประกันห้อง(ตัวอักษร)}': return depositText;
                case '{ค่าเช่าห้อง}': return allRoomRent;
                case '{ค่าเช่าเฟอร์นิเจอร์}': return furnitureRental;
                case '{ค่าเช่าห้องไม่รวมค่าเฟอร์นิเจอร์}': return roomRent;
                case '{วันที่สิ้นสุดการชำระเงิน}': return paymentDueDate;
                case '{เลขมิเตอร์ไฟฟ้าเข้าพัก}': return electricityStartUnit;
                case '{เลขมิเตอร์น้ำเข้าพัก}': return waterStartUnit;
                case '{ลายเซนต์ผู้เช่า}': return tenant_signature;
                default: return key; 
            }
        }
        function replacePlaceholders(content, map) {
            for (const key in map) {
                const regex = new RegExp(key.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'g');
                content = content.replace(regex, map[key]);
            }
            return content;
        }
        function print_show() {
            
            const now = new Date();
            const options = { year: 'numeric', month: '2-digit', day: '2-digit' };

            $.ajax({
                url: 'setting/get-contract-data', 
                type: 'GET',
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    // alert(123);
                        name = response.name;
                        address = response.address;
                        dormPhone = response.dormPhone;
                        toDay = now.toLocaleDateString('th-TH', options);
                        thisMonthYear = now.toLocaleDateString('th-TH', { year: 'numeric', month: 'long' });
                        day = now.toLocaleDateString('th-TH', { day: 'numeric' });
                        thaiMonth = now.toLocaleDateString('th-TH', { month: 'long' });
                        buddhistYear = now.toLocaleDateString('th-TH', { year: 'numeric' });
                        renter = response.renter;
                        cartID = response.cartID;
                        tel = response.tel;
                        roomName = response.roomName;
                        floorName = response.floorName;
                        contractPeriod = response.contractPeriod;
                        contractDate = response.contractDate;
                        contractEndDate = response.contractEndDate;
                        deposit = response.deposit;
                        depositText = response.depositText;
                        allRoomRent = response.allRoomRent;
                        furnitureRental = response.furnitureRental;
                        roomRent = response.roomRent;
                        paymentDueDate = response.paymentDueDate;
                        electricityStartUnit = response.electricityStartUnit;
                        waterStartUnit = response.waterStartUnit;
                        tenant_signature = response.tenant_signature;
                },
                error: function(error) {
                    Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                    console.error('เกิดข้อผิดพลาด:', error);
                }
            });
            setTimeout(() => {
                tinymce.triggerSave(); // ดึงเนื้อหาล่าสุดจากตัวแก้ไขลง textarea
                const content = document.getElementById('detail').value;
                const placeholders = generatePlaceholdersFromButtons();
                const replacedContent = replacePlaceholders(content, placeholders);

                const frame = document.getElementById('printPreviewFrame');
                const doc = frame.contentWindow.document;
                doc.open();
                doc.write(`
                    <html>
                        <head>
                            <title>พิมพ์ตัวอย่าง</title>
                            <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
                            <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap" rel="stylesheet">
                            <style>
                                @page {
                                    size: A4;
                                    margin: {{ $marginTop }}mm {{ $marginRight }}mm {{ $marginBottom }}mm {{ $marginLeft }}mm;
                                }
                                /* ให้ความกว้าง/ตัวหนาตรงกับหน้า editor (TinyMCE content_style) — ระยะขอบคุมด้วย @page ล้วน ๆ จึงตัด margin/padding ของ body ทิ้ง, โหลด Sarabun 700 ให้ตัวหนาจริง */
                                body {
                                    font-family: 'Sarabun', sans-serif;
                                    font-size: 10pt;
                                    margin: 0;
                                    padding: 0;
                                    line-height: 1.6;
                                }

                                .ql-align-center {
                                    text-align: center;
                                }
                                .ql-align-right {
                                    text-align: right;
                                }
                                .ql-align-left {
                                    text-align: left;
                                }

                                /* เพิ่ม margin ให้ element ภายใน */
                                p {
                                    margin: 0 0 10px;
                                }
                            </style>
                        </head>
                        <body>
                            ${replacedContent}
                        </body>
                    </html>
                `);
                doc.close();

                // รอให้ฟอนต์/สไตล์ใน iframe โหลดเสร็จ แล้วสั่งพิมพ์ในแท็บเดิม
                const frameWin = frame.contentWindow;
                setTimeout(() => {
                    frameWin.focus();
                    frameWin.print();
                }, 300);
            }, 1000);
        }
        function check_add() {
            tinymce.triggerSave(); // ดึงเนื้อหาล่าสุดจากตัวแก้ไขลง textarea ก่อนสร้าง FormData
            var formData = new FormData($("#form_submit")[0]);
            event.preventDefault(); 
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการแก้ไขค่าห้องหรือไม่?',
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
                    $.ajax({
                        url: 'setting/rental-contract', 
                        type: 'POST',
                        data: formData,
						processData: false,
						contentType: false,
						dataType: 'json',
                        success: function(response) {
                            location.href = "setting/rental-contract";
                        },
                        error: function(error) {
                            Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                            console.error('เกิดข้อผิดพลาด:', error);
                        }
                    });
                } else if (result.isDismissed) {
                }
            });
        }
        // ตัวแก้ไขสัญญาเช่า: TinyMCE 6 (MIT, self-host) แทน Quill — รองรับตาราง, ขนาดฟอนต์ pt, ระยะบรรทัด, ขึ้นหน้าใหม่, วางจาก Word
        tinymce.init({
            selector: '#detail',
            // ต้องเป็น URL เต็ม: TinyMCE ไม่อ่าน <base href> แต่ resolve จาก path ของหน้า (/setting/) -> theme/plugin โหลดไม่ขึ้น
            base_url: '{{ url('assets/vendor/libs/tinymce') }}',
            suffix: '.min',
            language: 'th_TH',
            language_url: '{{ url('assets/vendor/libs/tinymce/langs/th_TH.js') }}',
            height: 900,
            menubar: 'edit insert format table',
            plugins: 'lists advlist table pagebreak nonbreaking searchreplace code fullscreen preview charmap visualblocks',
            toolbar: 'undo redo | blocks fontfamily fontsize lineheight | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table pagebreak hr nonbreaking | removeformat searchreplace code preview fullscreen',
            toolbar_mode: 'wrap',
            font_family_formats: 'Sarabun=Sarabun,sans-serif; Tahoma=tahoma,sans-serif; Arial=arial,helvetica,sans-serif; Times New Roman=times new roman,times,serif',
            font_size_formats: '10pt 11pt 12pt 14pt 16pt 18pt 20pt 24pt 28pt',
            line_height_formats: '1 1.15 1.5 1.6 2',
            pagebreak_separator: '<div style="page-break-after: always;"></div>', // พิมพ์แล้วขึ้นหน้าใหม่จริง ไม่ต้องพึ่ง CSS เพิ่ม
            convert_urls: false,
            branding: false,
            promotion: false,
            content_css: 'https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap',
            // หน้าตาในตัวแก้ไขให้ใกล้เคียงตอนพิมพ์ (A4, ขอบตามค่าที่ตั้งไว้, Sarabun 10pt) — ให้ตรงกับ room-rental-contract-print.blade.php
            content_style: `
                html { background: #eceff1; }
                body { font-family: 'Sarabun', sans-serif; font-size: 10pt; line-height: 1.6; background: #fff;
                       box-sizing: border-box; max-width: 210mm; margin: 16px auto;
                       padding: {{ $marginTop }}mm {{ $marginRight }}mm {{ $marginBottom }}mm {{ $marginLeft }}mm;
                       box-shadow: 0 1px 4px rgba(0,0,0,.2); }
                p { margin: 0 0 10px; }
                table { border-collapse: collapse; }
            `,
            setup: function (editor) {
                // template เดิมบันทึกจาก Quill ใช้ class ql-align-* -> แปลงเป็น text-align ให้ปุ่มจัดตำแหน่งของ TinyMCE ใช้ได้
                editor.on('BeforeSetContent', function (e) {
                    e.content = e.content.replace(/class="ql-align-(center|right|justify)"/g, 'style="text-align: $1;"');
                });
            }
        });

        document.querySelectorAll('.addCondition').forEach(button => {
            button.addEventListener('click', function () {
                tinymce.get('detail').insertContent(this.getAttribute('data-text'));
            });
        });
    </script>

</body>

</html>