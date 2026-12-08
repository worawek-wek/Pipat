    
            <div class="modal fade modalHeadDecor" id="insurance_2" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document" id="user_view">
                    
                </div>
            </div>

          <script>
                function user_view(id){
                    $.ajax({
                        type: "GET",
                        url: "/user/"+id,
                        success: function(data) {
                            $("#user_view").html(data);

                                $('#select2Position2').select2({
                                    placeholder: 'เลือกตำแหน่ง',
                                    allowClear: true,
                                    dropdownParent: $('#insurance_2'), // 💥 สำคัญมาก ถ้าอยู่ใน modal
                                    width: '100%'
                                });

                                // $('#insurance').modal('show');
                                // setTimeout(() => {
                                //     console.log($('#user_view').html());
                                // }, 300);
                        }
                    });  
                }
          </script>
    
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="assets/vendor/libs/hammer/hammer.js"></script>
    <script src="assets/vendor/libs/i18n/i18n.js"></script>
    <script src="assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="assets/vendor/libs/moment/moment.js"></script>
    <script src="assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <script src="assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js"></script>
    {{-- <script src="assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js"></script> --}}
    <script src="assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
    <script src="assets/vendor/libs/select2/select2.js"></script>
    <script>
        // select2 4.0.13: ตอนเปิด dropdown จะล็อก scroll ของกล่องที่เลื่อนได้ทุกชั้นที่ครอบอยู่ (เช่น modal) → เลื่อนไม่ได้ระหว่างเปิด
        // และตอนปิดถอดล็อกเฉพาะกล่องที่ "ยังเลื่อนได้ ณ ตอนนั้น" → ถ้าเนื้อหาหดก่อน ล็อกค้าง เลื่อนไม่ได้ต่อ
        // แก้ที่เดียวครอบทุก select2 ทุกหน้า (รวมที่โหลดผ่าน ajax): ถอดล็อก แล้วให้ dropdown ขยับตามแทนเวลาเลื่อน
        $(document).on('select2:open select2:close', function (e) {
            var s2 = $(e.target).data('select2');
            if (!s2 || !s2.id) return;
            var $parents = $(e.target).parents();
            $parents.off('scroll.' + s2.id + ' scroll.s2fix-' + s2.id); // ล็อกของ select2 + ตัวขยับของเรา (ถ้ามี)
            if (e.type === 'select2:open') {
                // dropdown ที่อยู่ในกล่องที่เลื่อน (dropdownParent = modal) เลื่อนตามเนื้อหาเองอยู่แล้ว ห้ามจัดตำแหน่งซ้ำ (สูตร select2 ไม่คิด scrollTop จะทับช่อง)
                // dropdown ที่อยู่นอกกล่อง (ค่าเริ่มต้น = body) ต้องจัดตำแหน่งใหม่ตามช่องที่เลื่อนไป
                $parents.filter(function () { return !s2.$dropdown || !$.contains(this, s2.$dropdown[0]); })
                    .on('scroll.s2fix-' + s2.id, function () {
                        $(window).triggerHandler('scroll.' + s2.id); // ใช้ตัวจัดตำแหน่ง dropdown ของ select2 เอง
                    });
            }
        });
    </script>
    <script src="assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="assets/js/ui-popover.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // โฟกัสปุ่มยืนยัน (OK) ของ SweetAlert ทุกอันอัตโนมัติ
        (function () {
            if (!window.Swal || Swal.__okFocusPatched) return;
            Swal.__okFocusPatched = true;

            // กัน Bootstrap modal (focus trap) แย่งโฟกัสกลับเข้า modal
            // เมื่อ Swal popup (อยู่นอก modal) ได้โฟกัส → หยุด event ในเฟส capture ก่อนถึง handler ของ Bootstrap
            document.addEventListener('focusin', function (e) {
                if (e.target.closest && e.target.closest('.swal2-container')) {
                    e.stopImmediatePropagation();
                }
            }, true);

            var _fire = Swal.fire.bind(Swal);
            Swal.fire = function () {
                // รองรับทั้งแบบ object และแบบย่อ (title, html, icon)
                var params = (typeof arguments[0] === 'object' && arguments[0] !== null)
                    ? arguments[0]
                    : { title: arguments[0], html: arguments[1], icon: arguments[2] };

                var userDidOpen = params.didOpen;
                params.didOpen = function (popup) {
                    if (typeof userDidOpen === 'function') userDidOpen(popup);
                    // หน่วงเล็กน้อยกัน Bootstrap modal แย่งโฟกัสกลับ
                    setTimeout(function () {
                        if (Swal.getInput && Swal.getInput()) return; // ถ้ามีช่อง input ให้โฟกัส input ตามเดิม
                        var btn = Swal.getConfirmButton();
                        if (btn) btn.focus();
                    }, 50);
                };

                return _fire(params);
            };
        })();
    </script>

    {{-- <script src="assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

    <script src="assets/js/extended-ui-sweetalert2.js"></script> --}}

    <script src="assets/js/image-preview.js?v=2"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>

    <!-- Page JS -->
    <!-- <script src="assets/js/dashboards-crm.js"></script> -->
    <script src="assets/js/forms-selects.js"></script>
    {{-- <script src="assets/js/forms-pickers.js"></script> --}}
    <script>
            get_summary_menu()
            function get_summary_menu(){
                $.ajax({
                    type: "GET",
                    url: "get-summary-menu",
                    success: function(data) {
                        $("#countBill").html(data.overdue_bill);
                        $("#countBookingRoom").html(data.booking_room);
                    }
                });
            }

    </script>
{{-- ปุ่มเฟือง (Template Customizer) ใช้เป็นปุ่มเปิด/ปิดโหมดสุ่มข้อมูลทดสอบ (session test_data_mode) แทนการเปิดแผงตั้งค่าธีม
     แก้ที่นี่แทน public/assets (deploy ไม่อัปโฟลเดอร์ public) --}}
<style>
    #template-customizer > :not(.template-customizer-open-btn) { display: none !important; }
    @if (session('test_data_mode'))
        #template-customizer .template-customizer-open-btn { background: #28c76f !important; }
    @endif
</style>
<script>
    (function () {
        var on = {{ session('test_data_mode') ? 'true' : 'false' }};
        document.addEventListener('click', function (e) {
            if (!e.target.closest || !e.target.closest('.template-customizer-open-btn')) return;
            e.preventDefault();
            e.stopImmediatePropagation();
            window.location.href = '/room/toggle-test-data';
        }, true);
        document.addEventListener('DOMContentLoaded', function () {
            var btn = document.querySelector('.template-customizer-open-btn');
            if (btn) btn.title = 'ข้อมูลทดสอบ: ' + (on ? 'เปิด (กดเพื่อปิด)' : 'ปิด (กดเพื่อเปิด)');
        });
    })();
</script>
