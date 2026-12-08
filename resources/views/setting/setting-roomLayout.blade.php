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
                                                    <i class="tf-icons ti ti-layout-board-split text-main ti-md"></i>
                                                    ตั้งค่าผังห้อง
                                                </h4>
                                            </div>
                                            <!-- <div class="col-sm-6 text-end">
                                                <button type="button" class="btn btn-main waves-effect waves-light"
                                                    data-bs-toggle="modal" data-bs-target="#addModal"><i
                                                        class="ti-xs ti ti-plus me-2"></i>เพิ่มบัญชี</button>
                                            </div> -->
                                        </div>
                                    </div>
                                    <div class="card-body pt-4">
                                        {{-- <h2>ฟอร์มอัปโหลดไฟล์</h2>
                                        <form action="/insert_all" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <label for="file">เลือกไฟล์:</label>
                                            <input type="file" id="file" name="file">
                                            <br><br>
                                            <button type="submit">อัปโหลดไฟล์</button>
                                        </form> --}}
                                        {{-- <form> --}}
                                            <form id="inser_building">
                                                @csrf
                                                <div class="row mt-4">
                                                    <div class="col-sm-3"></div>
                                                    <div class="col-sm-4">
                                                        <input name="name" type="text" class="form-control" placeholder="เพิ่มตึก" required />
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <div class="addFloor">
                                                            <button type="submit" class="btn btn-light-main me-2">
                                                                <i class="ti-xs ti ti-plus me-2"></i>เพิ่มตึก</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                            <div id="building">

                                            </div>
                                        {{-- </form> --}}
                                            <div id="QRCode">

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

    <!-- / Layout wrapper -->
    @include('layout/inc_js')
    <script>

        loadData();
        
        function loadData(){
            // alert(page);
            $.ajax({
                type: "GET",
                url: "/setting/room-layout/building",
                success: function(data) {
                    $("#building").html(data);
                }
            });
            // alert(page);
        }

        QRCode();
        function QRCode(){
            // alert(page);
            $.ajax({
                type: "GET",
                url: "/setting/room-layout/qr-code",
                success: function(data) {
                    $("#QRCode").html(data);
                }
            });
            // alert(page);
        }

        $('#inser_building').on('submit', function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
            if(!this.checkValidity()) {
                // ถ้าฟอร์มไม่ถูกต้อง
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }
            // return alert(123);
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'คุณต้องการเพิ่มตึกหรือไม่?',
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
                        url: '/setting/room-layout/building', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            if(response == true){
                                $('#inser_building')[0].reset();
                                Swal.fire('เพิ่มตึกเรียบร้อยแล้ว', '', 'success');
                                $('#addserviceModal').modal('hide');
                                loadData();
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

        // ยืนยันก่อนลบห้อง/ชั้น/ตึก: แสดงจำนวน + รายชื่อห้องที่จะถูกลบไปด้วย และเตือนห้องที่ยังมีผู้เช่า/ผู้จอง
        // ใช้ร่วมกับ setting-roomLayout-building / -floor / -room (โหลดซ้อนเข้ามาในหน้านี้)
        // type = 'building' | 'floor' | 'room', label = 'ตึก' | 'ชั้น' | 'ห้อง', onDeleted = เรียกหลังลบสำเร็จ (โหลดรายการใหม่)
        function confirmLayoutDelete(type, id, label, onDeleted){
            $.get('/setting/room-layout/'+type+'/'+id+'/delete-info', function(info) {
                let html = '';
                if (type == 'room') {
                    let name = escapeHtml(info.rooms[0] ?? '');
                    let history = Object.entries(info.history).map(([k, v]) => k+' '+v+' รายการ').join(' · ');
                    html = '<div class="text-start">'
                         +   '<div>ห้อง <b>'+name+'</b> <span class="text-muted">('+escapeHtml(info.location)+')</span></div>'
                         +   '<div class="mt-2"><b>ถ้าลบห้องนี้:</b><ul class="mb-0 ps-3">'
                         +     '<li>ห้องจะหายจากผังห้อง, หน้าห้องพัก, มิเตอร์ และจะไม่สร้างบิลรายเดือนให้ห้องนี้อีก</li>'
                         +     '<li>ประวัติยังเก็บไว้: '+escapeHtml(history)+' — ชื่อห้องจะขึ้นว่า '+name+' (ห้องถูกลบแล้ว)</li>';
                    // ห้องที่ยังมีผู้เช่า/ผู้จอง ลบได้ แต่เตือนผลที่ตามมา
                    if (info.occupied.length > 0) {
                        html += '<li class="text-danger">ห้องนี้ยัง'+escapeHtml(info.occupied[0].replace(/^.*\((.*)\)$/, '$1'))+'อยู่ '
                             +  '— ผู้เช่า/ผู้จองจะยังค้างสถานะในระบบ แต่ไม่มีห้องให้ทำรายการต่อ (ย้ายออก, จดมิเตอร์, ออกบิลเดือนถัดไป) ควรทำย้ายออก/ยกเลิกการจองก่อน</li>';
                    }
                    if (info.unpaid_bills > 0) {
                        html += '<li class="text-danger">มีบิลที่ยังไม่ชำระครบ '+info.unpaid_bills+' ใบ — บิลยังอยู่ในหน้าบิล ต้องตามเก็บเงินตามปกติ</li>';
                    }
                    html += '</ul></div></div>';
                } else if (info.rooms.length > 0) {
                    html += '<div class="text-start">ห้องที่จะถูกลบไปด้วย <b>'+info.rooms.length+' ห้อง</b>:'
                         +  '<div class="border rounded p-2 mt-1" style="max-height:150px;overflow-y:auto">'+info.rooms.map(escapeHtml).join(', ')+'</div>';
                    if (info.occupied.length > 0) {
                        html += '<div class="text-danger mt-2">⚠ มีห้องที่ยังมีผู้เช่า/ผู้จองอยู่ '+info.occupied.length+' ห้อง:<br>'
                             +  info.occupied.map(escapeHtml).join(', ')+'</div>';
                    }
                    html += '<div class="text-muted small mt-2">ข้อมูลบิล/ใบเสร็จ/สัญญา ของห้องยังเก็บไว้ ชื่อห้องจะขึ้นว่า (ห้องถูกลบแล้ว)</div></div>';
                } else {
                    html = label+'นี้ไม่มีห้อง';
                }

                Swal.fire({
                    title: 'ยืนยันการลบ'+label+'?',
                    html: html,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'ลบ'+label,
                    cancelButtonText: 'ยกเลิก',
                    focusCancel: true, // ลบแล้วห้องหายหลายห้อง → โฟกัสปุ่มยกเลิกไว้ก่อน
                }).then((result) => {
                    if (!result.isConfirmed) return;
                    $.ajax({
                        url: '/setting/room-layout/'+type+'/'+id,
                        type: 'DELETE',
                        data: {
                            _token : "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if(response.status){
                                onDeleted();
                                Swal.fire('ลบ'+label+'เรียบร้อยแล้ว', '', 'success');
                            }else{
                                Swal.fire('ลบ'+label+'ไม่ได้', response.message, 'warning');
                            }
                        },
                        error: function(error) {
                            Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                            console.error('เกิดข้อผิดพลาด:', error);
                        }
                    });
                });
            }).fail(function(error) {
                Swal.fire('เกิดข้อผิดพลาด', 'ดึงรายชื่อห้องไม่สำเร็จ', 'error');
                console.error('เกิดข้อผิดพลาด:', error);
            });
        }
        function escapeHtml(text){
            return $('<div>').text(text).html();
        }
    </script>
</body>

</html>