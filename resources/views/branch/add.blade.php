<!doctype html>

<html
  lang="en"
  class="light-style layout-wide customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{url('')}}/assets/"
  data-template="vertical-menu-template">
  <head>
    @include('layout/inc_header')
    <title>Dashboard - CRM | Vuexy - Bootstrap Admin Template</title>
    <link rel="stylesheet" href="{{url('')}}/assets/vendor/css/pages/page-auth.css" />
    <link rel="stylesheet" href="assets/vendor/libs/leaflet/leaflet.css" />
  </head>

  <body>
    <!-- Content -->
    <div class="authentication-wrapper authentication-cover authentication-bg">
      <div class="authentication-inner row">
        <!-- /Left Text -->
        <div class="d-none d-lg-flex col-lg-4 p-0">
            <img style="height: 100%;object-fit: cover;"
              src="{{url('')}}/assets/img/illustrations/auth-login-illustration-light-add.png"
              alt="auth-login-cover"
              class="img-fluid auth-illustration"
              data-app-light-img="illustrations/auth-login-illustration-light-add.png"
              data-app-dark-img="illustrations/auth-login-illustration-dark.png" />
        </div>
        <!-- /Left Text -->
        <!-- Login -->
        
        <div class="d-flex col-12 col-lg-8 align-items-center px-sm-5">
          <form id="branchAdd" >
            {{-- action="{{ url('branch/manage') }}" --}}
            @csrf
            <div class="row g-3">
              
                <div class="col-sm-12">
                  <div class="app-brand mb-2">
                  <img src="{{url('')}}/assets/img/illustrations/main.png" alt="" style="margin: auto;">
                </div>
                  <div class="mb-3">
                      <a href="{{ url('branch/manage') }}" class="btn btn-outline-secondary waves-effect waves-light">
                          <i class="ti ti-arrow-left me-2"></i> กลับหน้ารวมสาขา
                      </a>
                      {{-- สร้างแถวมิเตอร์ย้อนหลังตั้งแต่ 07/2026 ให้ห้องทุกสาขาที่ยังไม่มี (MeterController::create_missing)
                           ซ่อนไว้ตามที่สั่ง (ใช้เสร็จแล้ว) เปิดกลับมาโดยเปลี่ยน $show_create_missing_meter เป็น true --}}
                      @php($show_create_missing_meter = false)
                      {{-- ไม่ render ปุ่มออกมาเลย (เคยซ่อนด้วย display:none แล้วปุ่มยังโผล่ในเบราว์เซอร์) --}}
                      @if ($show_create_missing_meter)
                      <button type="button" class="btn btn-main waves-effect waves-light text-white ms-1" id="btnCreateMissingMeter">
                          <i class="ti ti-circle-plus me-2"></i> สร้างมิเตอร์ที่ขาด (ตั้งแต่ 07/2026)
                      </button>
                      @endif
                      {{-- ลบแถวมิเตอร์ซ้ำ ห้อง+เดือนเดียวกันมีหลายแถว ทุกสาขา (MeterController::delete_duplicates)
                           ใช้เสร็จแล้วซ่อนโดยเปลี่ยน $show_delete_duplicate_meter เป็น false --}}
                      @php($show_delete_duplicate_meter = true)
                      @if ($show_delete_duplicate_meter)
                      <button type="button" class="btn btn-danger waves-effect waves-light ms-1" id="btnDeleteDuplicateMeter">
                          <i class="ti ti-trash me-2"></i> ลบมิเตอร์ที่ซ้ำ
                      </button>
                      @endif
                      {{-- เพิ่มสิทธิ์ใหม่ลงฐานข้อมูล: ทำสัญญาเช่า, ชำระเงินค่าประกัน (BranchController::create_new_permissions)
                           กดซ้ำได้ ซ่อนไว้แล้ว (ใช้เสร็จแล้ว) เปิดกลับมาโดยเปลี่ยน $show_create_new_permissions เป็น true --}}
                      @php($show_create_new_permissions = false)
                      @if ($show_create_new_permissions)
                      <button type="button" class="btn btn-main waves-effect waves-light text-white ms-1" id="btnCreateNewPermissions">
                          <i class="ti ti-shield-plus me-2"></i> สร้าง Permission ที่เพิ่มใหม่
                      </button>
                      @endif
                      {{-- คัดลอกค่าบริการ/ส่วนลดจากสาขาเจริญใจไปทุกสาขา (BranchController::copy_service_discount_*)
                           ใช้เสร็จแล้วซ่อนโดยเปลี่ยน $show_copy_service_discount เป็น false --}}
                      @php($show_copy_service_discount = false)
                      @if ($show_copy_service_discount)
                      <button type="button" class="btn btn-main waves-effect waves-light text-white ms-1" id="btnCopyServiceDiscount">
                          <i class="ti ti-copy me-2"></i> ใช้ค่าบริการ/ส่วนลด ตามสาขาเจริญใจ
                      </button>
                      @endif
                  </div>
              </div>
                {{-- ลบบิลค่าเช่าเดือนที่ทำสัญญา ตามชื่อห้องที่กรอก พร้อมใบเสร็จ/รายรับรายจ่าย (BranchController::first_month_bills_*)
                     ใช้กับผู้เช่าที่เข้าพักหลังวันทำบิล (บิลเดือนแรกต้องเป็นเดือนถัดไป) ; input ไม่มี name กันส่งไปกับฟอร์มเพิ่มสาขา
                     ใช้เสร็จแล้วซ่อนโดยเปลี่ยน $show_delete_first_month_bills เป็น false --}}
                @php($show_delete_first_month_bills = false)
                @if ($show_delete_first_month_bills)
                <div class="col-sm-12">
                    <div class="border border-danger rounded p-3 mb-2">
                        <label class="d-block mb-1">
                            <i class="ti ti-trash"></i> ลบบิลค่าเช่าเดือนแรก (เดือนที่ทำสัญญา) ตามชื่อห้อง
                        </label>
                        <small class="text-muted d-block mb-2">
                            ลบบิลค่าเช่าของเดือนที่ทำสัญญาของผู้เช่าปัจจุบัน พร้อมใบเสร็จและรายรับรายจ่ายของบิลนั้น (บิลค่าประกันไม่ถูกลบ)
                        </small>
                        <div class="row g-2">
                            <div class="col-sm-4">
                                <select class="form-select" id="delFirstBillBranch">
                                    @foreach (\App\Models\Branch::orderBy('id')->get(['id', 'name']) as $br)
                                        <option value="{{ $br->id }}" @selected($br->id == session('branch_id'))>{{ $br->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" id="delFirstBillRooms" placeholder="ชื่อห้อง คั่นด้วย , หรือเว้นวรรค เช่น A508, B104" />
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-danger w-100" id="btnDeleteFirstBills">
                                    <i class="ti ti-search me-1"></i> ตรวจสอบ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                {{-- อัปเดตบิลเดือน 9/2026 จากไฟล์ใน public/import-excel/บิลเดือน 9 (สาขาละ 1 ปุ่ม)
                     $show_bill_import = รายชื่อปุ่มที่ให้แสดง สาขาที่ใช้เสร็จแล้วเอาออกจากรายการเพื่อซ่อน ([] = ซ่อนทั้งกล่อง)
                     ที่ซ่อนไว้แล้ว: charoenjai, tamru, huachiew, praeksa, kingkaew, rewat, srinakarin --}}
                @php($show_bill_import = [])
                <div class="col-sm-12" @if(! $show_bill_import) style="display: none;" @endif>
                    <div class="border rounded p-3 mb-2">
                        <label class="d-block mb-1">
                            <i class="ti ti-file-import"></i> นำเข้าบิลเดือน 9/2026 จากไฟล์ Excel
                        </label>
                        <small class="text-muted d-block mb-2">
                            อ่านไฟล์จาก public/import-excel/บิลเดือน 9 แล้วอัปเดตบิลเดือน 9 ของสาขานั้นตามไฟล์ และตั้งสถานะเป็นค้างชำระ
                        </small>
                        @foreach (\App\Http\Controllers\BranchBillImportController::buttons() as $btn)
                            @continue(! in_array($btn['key'], $show_bill_import))
                            <button type="button" class="btn btn-outline-primary btn-sm me-1 mb-1 btnImportBill"
                                data-branch="{{ $btn['key'] }}" title="{{ $btn['file'] }}"
                                @if (! $btn['exists']) disabled @endif>
                                <i class="ti ti-file-spreadsheet me-1"></i> {{ $btn['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
                {{-- นำเข้าเงินประกันห้อง (ยกมา ณ เดือน 8/2026) จากไฟล์ใน public/import-excel/บิลค่าประกัน (สาขาละ 1 ปุ่ม)
                     สร้างบิลค่าประกัน + ใบเสร็จ สถานะชำระแล้ว ; ห้องที่มีบิลค่าประกันอยู่แล้วจะข้าม กดซ้ำได้
                     $show_deposit_import = รายชื่อปุ่มที่ให้แสดง สาขาที่ใช้เสร็จแล้วเอาออกจากรายการเพื่อซ่อน ([] = ซ่อนทั้งกล่อง)
                     ที่ซ่อนไว้แล้ว: charoenjai, tamru, huachiew, praeksa, srinakarin, rewat, kingkaew --}}
                @php($show_deposit_import = [])
                @if ($show_deposit_import)
                <div class="col-sm-12">
                    <div class="border rounded p-3 mb-2">
                        <label class="d-block mb-1">
                            <i class="ti ti-file-import"></i> นำเข้าบิลค่าประกันห้อง จากไฟล์ Excel
                        </label>
                        <small class="text-muted d-block mb-2">
                            อ่านไฟล์จาก public/import-excel/บิลค่าประกัน แล้วสร้างบิลค่าประกัน + ใบเสร็จ (ชำระแล้ว) ให้ผู้เช่าปัจจุบันของแต่ละห้อง
                        </small>
                        @foreach (\App\Http\Controllers\BranchDepositImportController::buttons() as $btn)
                            @continue(! in_array($btn['key'], $show_deposit_import))
                            <button type="button" class="btn btn-outline-primary btn-sm me-1 mb-1 btnImportDeposit"
                                data-branch="{{ $btn['key'] }}" title="{{ $btn['file'] }}"
                                @if (! $btn['exists']) disabled @endif>
                                <i class="ti ti-file-spreadsheet me-1"></i> {{ $btn['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="col-sm-12">
                    <label>ชื่อสาขา <span class="text-danger">*</span></label>
                    <input name="name" type="text" class="form-control"
                        placeholder="กรอกชื่อสาขา" required/>
                </div>
                <div class="col-sm-12">
                    <label>ที่อยู่สาขา <span class="text-danger">*</span></label>
                    <input name="address" type="text" class="form-control"
                        placeholder="บ้านเลขที่/ หมู่/ ซอย/ ถนน" required/>
                </div>
                <div class="col-sm-3">
                    <label>เลือกจังหวัด <span class="text-danger">*</span></label>
                    <select name="ref_province_id" id="select2Basic" class="select2 form-select form-select-lg" required>
                        <option selected>เลือกจังหวัด</option>
                        @foreach ($province as $pro)
                            <option value="{{ $pro->id }}">{{ $pro->name_in_thai }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3">
                    <label>เลือกอำเภอ <span class="text-danger">*</span></label>
                    <select name="ref_district_id" id="select2District" class="select2 form-select form-select-lg" required>
                        <option selected>เลือกอำเภอ</option>
                        @foreach ($district as $dis)
                            <option value="{{ $dis->id }}">{{ $dis->name_in_thai }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3">
                    <label>เลือกตำบล <span class="text-danger">*</span></label>
                    <select name="ref_subdistrict_id" id="select2Subdistrict" class="select2 form-select form-select-lg" required>
                        <option selected>เลือกตำบล</option>
                        @foreach ($subdistrict as $sub_dis)
                            <option value="{{ $sub_dis->id }}">{{ $sub_dis->name_in_thai }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3">
                    <label>รหัสไปรษณีย์ <span class="text-danger">*</span></label>
                    <input name="zipcode" type="text" class="form-control" id="zipcode"
                        placeholder="รหัสไปรษณีย์" required/>
                </div>
                <div class="col-sm-12">
                    <label>ระบุตำแหน่งสาขาของคุณ</label>
                    <div class="leaflet-map" id="dragMap"></div>
                </div>
                <div class="col-sm-6">
                    <label>เบอร์โทรติดต่อสาขา <span class="text-danger">*</span></label>
                    <input name="phone" type="tel" class="form-control" id="" placeholder="เบอร์โทรติดต่อสาขา" oninput="this.value=this.value.slice(0,10);" pattern="^\d{9,10}$" required/>
                </div>
                <div class="col-sm-6">
                    <label>อีเมลติดต่อสาขา </label>
                    <input name="email" type="email" class="form-control" id="" placeholder="อีเมลติดต่อสาขา" />
                </div>
                <div class="col-sm-6">
                    <label>สาขาของคุณทำบิลทุกวันที่เท่าไหร่?</label>
                    <select name="billing_date" id="select2Billing_date" class="select2 form-select form-select-lg">
                        @for ($i = 1; $i < 32; $i++)
                            <option value="{{$i}}">วันที่ {{$i}} ของทุกเดือน</option>
                        @endfor
                    </select>
                </div>
                <div class="col-sm-6">
                    <label for=""
                        class="form-label">กำหนดวันที่สิ้นสุดการชำระเงิน</label>
                    <select name="payment_end_date" id="select2Payment_end_date" class="select2 form-select form-select-lg">
                        @for ($e = 1; $e < 32; $e++)
                            <option value="{{$e}}">วันที่ {{$e}} ของทุกเดือน</option>
                        @endfor
                    </select>
                </div>
                    <button type="submit" class="btn btn-main mt-5" style="margin-bottom: 10%;">บันทึก</button>
            </div>
        </form>
        </div>
        <!-- /Login -->
      </div>
    </div>

    <!-- / Content -->

    @include('layout/inc_js')
    <script src="assets/vendor/libs/leaflet/leaflet.js"></script>
    
<script>
    $('#branchAdd').on('submit', function(event) {
        event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
        if(!this.checkValidity()) {
            // ถ้าฟอร์มไม่ถูกต้อง
            this.reportValidity();
            return console.log('ฟอร์มไม่ถูกต้อง');
        }
        // return alert(123);
        Swal.fire({
            title: 'ยืนยันการดำเนินการ?',
            text: 'คุณต้องการเพิ่มสาขาหรือไม่?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'ตกลง',
            cancelButtonText: 'ยกเลิก',
            showDenyButton: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{"branch/add"}}', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if(response == true){
                            $('#branchAdd')[0].reset();
                            Swal.fire('เพิ่มสาขาเรียบร้อยแล้ว', '', 'success');
                            setTimeout(function() {
                                window.location.href = '{{url("/branch/manage")}}';
                            }, 5000);
                        }
                    },
                    error: function(error) {
                        Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                        // setTimeout(() => {
                        //     window.location.href = '{{url("/branch/manage")}}';
                        // }, 5000);
                        // Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                        // console.error('เกิดข้อผิดพลาด:', error);
                    }
                });
            } else if (result.isDismissed) {
                // Swal.fire('ยกเลิกการดำเนินการ', '', 'info');
            }
        });
    });
    
    // ---------- เพิ่มสิทธิ์ใหม่ (ทำสัญญาเช่า, ชำระเงินค่าประกัน, เมนูบุคลากร) ลงฐานข้อมูล ----------
    $('#btnCreateNewPermissions').on('click', function () {
        Swal.fire({
            title: 'สร้าง Permission ที่เพิ่มใหม่?',
            text: 'เพิ่มสิทธิ์ "ทำสัญญาเช่า", "ชำระเงินค่าประกัน" และเมนู "บุคลากร" ให้บุคลากรทุกสาขา โดยทำสัญญาเช่า / ชำระเงินค่าประกัน ตั้งค่าเริ่มต้นตามสิทธิ์แก้ไขสัญญาเช่า / แก้ไขบิลค่าประกันของแต่ละคน ส่วนเมนูบุคลากรเปิดให้ทุกคน สิทธิ์ที่มีอยู่แล้วจะไม่ถูกแก้',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'ตกลง',
            cancelButtonText: 'ยกเลิก'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            Swal.fire({ title: 'กำลังสร้าง Permission...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            $.ajax({
                url: '{{ url("branch/create-new-permissions") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function (res) {
                    var created = res.permissions > 0 || res.user_rows > 0;
                    Swal.fire({
                        title: created ? 'สร้าง Permission เรียบร้อยแล้ว' : 'Permission มีครบอยู่แล้ว',
                        html: 'สิทธิ์ใหม่ ' + res.permissions + ' รายการ<br>เพิ่มให้บุคลากร ' + res.user_rows + ' แถว',
                        icon: created ? 'success' : 'info',
                        confirmButtonText: 'ตกลง'
                    });
                },
                error: function (xhr) {
                    Swal.fire({ title: 'เกิดข้อผิดพลาด', html: importBillError(xhr), icon: 'error' });
                }
            });
        });
    });
    // ---------- คัดลอกค่าบริการ/ส่วนลดจากสาขาเจริญใจไปทุกสาขา : ดูรายการ -> ยืนยัน -> บันทึก ----------
    $('#btnCopyServiceDiscount').on('click', function () {
        Swal.fire({ title: 'กำลังตรวจสอบ...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("branch/copy-service-discount/preview") }}',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                const total = res.insert + res.update + res.delete;
                if (!total) {
                    Swal.fire({ title: 'ทุกสาขาตรงกับเจริญใจแล้ว', icon: 'info', confirmButtonText: 'ตกลง' });
                    return;
                }
                const actionLabel = {
                    insert: '<span class="text-success">เพิ่ม</span>',
                    update: '<span class="text-warning">อัปเดต</span>',
                    delete: '<span class="text-danger">ลบ</span>'
                };
                Swal.fire({
                    title: 'ใช้ค่าบริการ/ส่วนลด ตามสาขาเจริญใจ?',
                    width: 860,
                    html: '<div class="text-start small">'
                        + 'เพิ่มใหม่ <strong>' + res.insert + '</strong>, อัปเดตราคา <strong>' + res.update + '</strong>, '
                        + '<span class="text-danger">ลบ <strong>' + res.delete + '</strong></span> รายการ (ตรงอยู่แล้ว ' + res.same + ')<br>'
                        + (res.delete ? '<span class="text-danger">รายการที่ลบจะถูกเอาออกจากห้อง ' + res.rooms + ' ห้อง-รายการ และจากบิลที่ยังไม่สมบูรณ์ด้วย</span><br>' : '')
                        + '<span class="text-muted">อัปเดตราคาจะไม่เปลี่ยนราคาที่ตั้งไว้รายห้อง</span>'
                        + '<div style="max-height:320px;overflow:auto" class="mt-2"><table class="table table-sm mb-0">'
                        + '<tr><th>สาขา</th><th>ประเภท</th><th>ชื่อ</th><th class="text-end">ราคาเดิม</th><th class="text-end">ราคาใหม่</th><th class="text-end">ห้องที่ใช้</th><th></th></tr>'
                        + res.rows.map(r => '<tr><td>' + escapeHtml(r.branch) + '</td><td>' + r.type + '</td><td>' + escapeHtml(r.name)
                            + '</td><td class="text-end">' + (r.old_price == null ? '-' : escapeHtml(r.old_price))
                            + '</td><td class="text-end">' + (r.price == null ? '-' : money(r.price))
                            + '</td><td class="text-end">' + (r.rooms ? '<span class="text-danger">' + r.rooms + '</span>' : '-')
                            + '</td><td>' + actionLabel[r.action] + '</td></tr>').join('')
                        + '</table></div></div>',
                    icon: res.delete ? 'warning' : 'question',
                    showCancelButton: true,
                    confirmButtonText: 'บันทึก ' + total + ' รายการ',
                    confirmButtonColor: res.delete ? '#d33' : undefined,
                    cancelButtonText: 'ยกเลิก'
                }).then(function (r) {
                    if (!r.isConfirmed) return;

                    Swal.fire({ title: 'กำลังบันทึก...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    $.ajax({
                        url: '{{ url("branch/copy-service-discount/store") }}',
                        type: 'POST',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function (s) {
                            Swal.fire({
                                title: 'บันทึกเรียบร้อยแล้ว',
                                html: '<div class="text-start">'
                                    + 'เพิ่มใหม่ ' + s.insert + ' รายการ<br>อัปเดตราคา ' + s.update + ' รายการ<br>'
                                    + 'ลบ ' + s.delete + ' รายการ (เอาออกจากห้อง ' + s.room_links + ' ห้อง-รายการ, ปรับบิลไม่สมบูรณ์ ' + s.bills + ' ใบ)'
                                    + (s.backup ? '<br><small class="text-muted">สำรองรายการที่ลบไว้ที่ ' + escapeHtml(s.backup) + '</small>' : '')
                                    + '</div>',
                                icon: 'success',
                                confirmButtonText: 'ตกลง'
                            });
                        },
                        error: function (xhr) {
                            Swal.fire({ title: 'เกิดข้อผิดพลาด', html: importBillError(xhr), icon: 'error' });
                        }
                    });
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'เกิดข้อผิดพลาด', html: importBillError(xhr), icon: 'error' });
            }
        });
    });
    // ---------- สร้างมิเตอร์ที่ขาด ตั้งแต่ 07/2026 ถึงเดือนปัจจุบัน ทุกสาขา ----------
    $('#btnCreateMissingMeter').on('click', function () {
        Swal.fire({
            title: 'สร้างมิเตอร์ที่ขาด ตั้งแต่ 07/2026 ถึง {{ date('m/Y') }}?',
            text: 'สร้างให้ห้องทุกสาขาที่ยังไม่มีมิเตอร์ของเดือนนั้น โดยใช้เลขของเดือนที่ใกล้ที่สุดเป็นค่าเริ่มต้น มิเตอร์ที่มีอยู่แล้วจะไม่ถูกแก้',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'ตกลง',
            cancelButtonText: 'ยกเลิก'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            Swal.fire({ title: 'กำลังสร้างมิเตอร์...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            $.ajax({
                url: '{{ url("branch/create-missing-meters") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function (res) {
                    Swal.fire({
                        title: res.created > 0
                            ? 'สร้างมิเตอร์ ' + res.created + ' รายการ เรียบร้อยแล้ว'
                            : 'ทุกห้องมีมิเตอร์ครบทุกเดือนแล้ว',
                        html: '<div class="text-start">'
                            + res.detail.map(d => 'เดือน ' + d.month + ' : ' + d.created + ' ห้อง').join('<br>')
                            + (res.branches.length ? '<hr class="my-2">' + res.branches.map(b => escapeHtml(b.branch) + ' : ' + b.created + ' รายการ').join('<br>') : '')
                            + '</div>',
                        icon: res.created > 0 ? 'success' : 'info',
                        confirmButtonText: 'ตกลง'
                    });
                },
                error: function (xhr) {
                    Swal.fire({ title: 'เกิดข้อผิดพลาด', html: importBillError(xhr), icon: 'error' });
                }
            });
        });
    });

    // ---------- ลบมิเตอร์ที่ซ้ำ ทุกสาขา : นับก่อน -> ยืนยัน -> ลบ ----------
    $('#btnDeleteDuplicateMeter').on('click', function () {
        const url = '{{ url("branch/delete-duplicate-meters") }}';
        const detailHtml = res => '<div class="text-start">'
            + res.detail.map(d => 'เดือน ' + d.month + ' : ' + d.deleted + ' แถว').join('<br>')
            + (res.water_moves > 0 ? '<hr class="my-2">ย้ายเลขน้ำที่กรอกในแถวซ้ำมาไว้แถวที่เก็บ ' + res.water_moves + ' ห้อง' : '')
            + '</div>';

        Swal.fire({ title: 'กำลังตรวจหามิเตอร์ที่ซ้ำ...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: url,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', preview: 1 },
            success: function (res) {
                if (res.deleted == 0) {
                    Swal.fire({ title: 'ไม่มีมิเตอร์ที่ซ้ำ', icon: 'info', confirmButtonText: 'ตกลง' });
                    return;
                }
                Swal.fire({
                    title: 'พบมิเตอร์ซ้ำ ' + res.rooms + ' ห้อง ลบ ' + res.deleted + ' แถว?',
                    html: detailHtml(res) + '<small class="text-muted d-block mt-2">เก็บแถวแรกของแต่ละห้องไว้ แถวที่ลบสำรองไว้ในตาราง meters_dup_backup</small>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'ลบ',
                    cancelButtonText: 'ยกเลิก'
                }).then(function (result) {
                    if (!result.isConfirmed) return;

                    Swal.fire({ title: 'กำลังลบมิเตอร์ที่ซ้ำ...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function (res) {
                            Swal.fire({
                                title: 'ลบมิเตอร์ที่ซ้ำ ' + res.deleted + ' แถว เรียบร้อยแล้ว',
                                html: detailHtml(res),
                                icon: 'success',
                                confirmButtonText: 'ตกลง'
                            });
                        },
                        error: function (xhr) {
                            Swal.fire({ title: 'เกิดข้อผิดพลาด', html: importBillError(xhr), icon: 'error' });
                        }
                    });
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'เกิดข้อผิดพลาด', html: importBillError(xhr), icon: 'error' });
            }
        });
    });

    // ---------- ลบบิลค่าเช่าเดือนแรก ตามชื่อห้องที่กรอก : ดูรายการ -> ยืนยัน -> ลบ ----------
    $('#btnDeleteFirstBills').on('click', function () {
        const params = {
            _token: '{{ csrf_token() }}',
            branch_id: $('#delFirstBillBranch').val(),
            rooms: $('#delFirstBillRooms').val()
        };
        if (!params.rooms.trim()) {
            Swal.fire({ title: 'กรุณากรอกชื่อห้อง', icon: 'warning', confirmButtonText: 'ตกลง' });
            return;
        }

        Swal.fire({ title: 'กำลังค้นหาบิล...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("branch/first-month-bills/preview") }}',
            type: 'POST',
            data: params,
            success: function (res) {
                const notes = (res.not_found.length ? '<div class="text-danger">ไม่พบห้องในสาขานี้ : ' + res.not_found.map(escapeHtml).join(', ') + '</div>' : '')
                            + (res.no_bill.length ? '<div class="text-muted">ไม่มีบิลค่าเช่าเดือนที่ทำสัญญา : ' + res.no_bill.map(escapeHtml).join(', ') + '</div>' : '');
                if (!res.bills) {
                    Swal.fire({ title: 'ไม่มีบิลที่ต้องลบ', html: '<div class="text-start small">' + notes + '</div>', icon: 'info', confirmButtonText: 'ตกลง' });
                    return;
                }
                Swal.fire({
                    title: 'ลบบิลค่าเช่า ' + res.bills + ' ใบ?',
                    width: 760,
                    html: '<div class="text-start small">'
                        + 'พร้อมใบเสร็จ ' + res.receipts + ' ใบ และรายรับรายจ่าย ' + res.incomes + ' รายการ (ลบแล้วกู้คืนไม่ได้)'
                        + notes
                        + '<div style="max-height:320px;overflow:auto" class="mt-2"><table class="table table-sm mb-0">'
                        + '<tr><th>ห้อง</th><th>วันที่ทำสัญญา</th><th>บิลเดือน</th><th>เลขบิล</th><th class="text-end">ยอด</th><th>ใบเสร็จ</th></tr>'
                        + res.rows.map(r => '<tr><td>' + escapeHtml(r.room) + '</td><td>' + escapeHtml(r.contract_date) + '</td><td>'
                            + r.month + '/' + r.year + '</td><td>' + escapeHtml(r.invoice_number) + '</td><td class="text-end">'
                            + money(r.total) + '</td><td>' + (r.receipts > 0 ? '<span class="text-danger">' + r.receipts + '</span>' : '-') + '</td></tr>').join('')
                        + '</table></div></div>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'ลบ ' + res.bills + ' ใบ',
                    confirmButtonColor: '#d33',
                    cancelButtonText: 'ยกเลิก'
                }).then(function (r) {
                    if (r.isConfirmed) { deleteFirstBills(params); }
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'เกิดข้อผิดพลาด', html: importBillError(xhr), icon: 'error' });
            }
        });
    });

    function deleteFirstBills(params) {
        Swal.fire({ title: 'กำลังลบบิล...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("branch/first-month-bills/delete") }}',
            type: 'POST',
            data: params,
            success: function (res) {
                const d = res.deleted;
                Swal.fire({
                    title: d ? 'ลบบิล ' + d.bills + ' ใบ เรียบร้อยแล้ว' : 'ไม่มีบิลที่ต้องลบแล้ว',
                    html: d ? '<div class="text-start">'
                        + 'รายการในบิล : ' + d.bill_lines + '<br>'
                        + 'ใบเสร็จ : ' + d.receipts + ' (รายการ ' + d.receipt_lines + ')<br>'
                        + 'รายรับรายจ่าย : ' + d.incomes + ' (รายการ ' + d.income_lists + ')<br>'
                        + 'ค่าใช้จ่ายเพิ่มเติม : ' + d.additional_costs
                        + '</div>' : '',
                    icon: d ? 'success' : 'info',
                    confirmButtonText: 'ตกลง'
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'เกิดข้อผิดพลาด', html: importBillError(xhr), icon: 'error' });
            }
        });
    }

    // ---------- นำเข้าบิลเดือน 9 จากไฟล์ Excel : ตรวจไฟล์ -> ยืนยัน -> อัปเดต ----------
    $('.btnImportBill').on('click', function () {
        const branch = $(this).data('branch');

        Swal.fire({ title: 'กำลังอ่านไฟล์...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("branch/import-bill/preview") }}',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', branch: branch },
            success: function (res) {
                Swal.fire({
                    title: 'อัปเดตบิลเดือน ' + res.period + ' สาขา' + escapeHtml(res.label) + '?',
                    width: 760,
                    html: importBillSummary(res),
                    icon: res.bill_count ? 'question' : 'warning',
                    showCancelButton: true,
                    showConfirmButton: res.bill_count > 0,
                    confirmButtonText: 'อัปเดต ' + res.bill_count + ' ใบ',
                    cancelButtonText: 'ยกเลิก'
                }).then(function (r) {
                    if (r.isConfirmed) { importBillStore(branch); }
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'อ่านไฟล์ไม่สำเร็จ', html: importBillError(xhr), icon: 'error' });
            }
        });
    });

    function importBillStore(branch) {
        Swal.fire({ title: 'กำลังอัปเดตบิล...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("branch/import-bill/store") }}',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', branch: branch },
            success: function (res) {
                Swal.fire({
                    title: 'อัปเดตสำเร็จ',
                    icon: 'success',
                    html: '<div class="text-start">'
                        + 'สาขา' + escapeHtml(res.label) + ' อัปเดตบิล <strong>' + res.counter.bills + '</strong> ใบ (' + res.counter.items + ' รายการ) เป็นสถานะค้างชำระ'
                        + (res.skipped.length ? '<br>ข้ามไป <strong>' + res.skipped.length + '</strong> แถว' : '')
                        + '<br><small class="text-muted">สำรองบิลเดิมไว้ที่ ' + escapeHtml(res.backup) + '</small>'
                        + '</div>'
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'อัปเดตไม่สำเร็จ', html: importBillError(xhr), icon: 'error' });
            }
        });
    }

    function importBillSummary(res) {
        let html = '<div class="text-start" style="font-size: 16.4px;">'
            + 'ไฟล์ <strong>' + escapeHtml(res.file) + '</strong> ชีต <strong>' + escapeHtml(res.sheet) + '</strong><br>'
            + 'บิลที่จะอัปเดต <strong>' + res.bill_count + '</strong> ใบ (เปลี่ยนเป็นค้างชำระ ' + res.to_overdue + ' ใบ)<br>'
            + 'ยอดรวม ' + money(res.old_total) + ' → <strong>' + money(res.new_total) + '</strong> บาท';

        html += importBillList('แถวที่ข้าม', res.skipped.map(s => 'แถว ' + s.line + ' ' + s.value + ' — ' + s.reason), 'text-danger');
        html += importBillList('คำเตือน', res.warnings.map(w => 'แถว ' + w.line + ' ' + w.value + ' — ' + w.note), 'text-warning');
        html += importBillList('บิลเดือนนี้ที่ไม่มีในไฟล์ (คงไว้ตามเดิม)', res.untouched, 'text-muted');

        return html + '</div>';
    }

    // ---------- นำเข้าบิลค่าประกันห้องจากไฟล์ Excel : ตรวจไฟล์ -> ยืนยัน -> สร้างบิล + ใบเสร็จ ----------
    $('.btnImportDeposit').on('click', function () {
        const branch = $(this).data('branch');

        Swal.fire({ title: 'กำลังอ่านไฟล์...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("branch/import-deposit/preview") }}',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', branch: branch },
            success: function (res) {
                Swal.fire({
                    title: 'นำเข้าบิลค่าประกัน สาขา' + escapeHtml(res.label) + '?',
                    width: 760,
                    html: importDepositSummary(res),
                    icon: res.count ? 'question' : 'warning',
                    showCancelButton: true,
                    showConfirmButton: res.count > 0,
                    confirmButtonText: 'นำเข้า ' + res.count + ' ห้อง',
                    cancelButtonText: 'ยกเลิก'
                }).then(function (r) {
                    if (r.isConfirmed) { importDepositStore(branch); }
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'อ่านไฟล์ไม่สำเร็จ', html: importBillError(xhr), icon: 'error' });
            }
        });
    });

    function importDepositStore(branch) {
        Swal.fire({ title: 'กำลังสร้างบิลค่าประกัน...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("branch/import-deposit/store") }}',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', branch: branch },
            success: function (res) {
                Swal.fire({
                    title: 'นำเข้าสำเร็จ',
                    icon: 'success',
                    html: '<div class="text-start">'
                        + 'สาขา' + escapeHtml(res.label) + ' สร้างบิลค่าประกัน <strong>' + res.counter.bills + '</strong> ใบ พร้อมใบเสร็จ ' + res.counter.receipts + ' ใบ'
                        + ' รวม <strong>' + money(res.total) + '</strong> บาท'
                        + '<br>ใส่ยอดเงินประกันในสัญญา ' + res.counter.contracts + ' ฉบับ'
                        + (res.skipped.length ? '<br>ข้ามไป <strong>' + res.skipped.length + '</strong> แถว' : '')
                        + '<br><small class="text-muted">จดรายการที่สร้างไว้ที่ ' + escapeHtml(res.log) + '</small>'
                        + '</div>'
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'นำเข้าไม่สำเร็จ', html: importBillError(xhr), icon: 'error' });
            }
        });
    }

    function importDepositSummary(res) {
        let html = '<div class="text-start" style="font-size: 16.4px;">'
            + 'ไฟล์ <strong>' + escapeHtml(res.file) + '</strong> (เงินประกันยกมา ณ เดือน ' + res.period + ')<br>'
            + 'ในไฟล์มีเงินประกัน ' + res.rows_with_deposit + ' ห้อง รวม ' + money(res.file_total) + ' บาท<br>'
            + 'จะสร้างบิลค่าประกัน + ใบเสร็จ (ชำระแล้ว) <strong>' + res.count + '</strong> ห้อง รวม <strong>' + money(res.total) + '</strong> บาท<br>'
            + 'ใส่ยอดเงินประกันในสัญญา ' + res.contract_count + ' ฉบับ';

        html += importBillList('แถวที่ข้าม', res.skipped.map(s => s.line + ' ' + s.value + ' — ' + s.reason), 'text-danger');
        html += importBillList('คำเตือน', res.warnings.map(w => w.line + ' ' + w.value + ' — ' + w.note), 'text-warning');

        return html + '</div>';
    }

    function importBillList(title, lines, cls) {
        if (!lines.length) { return ''; }

        return '<hr class="my-2"><strong class="' + cls + '">' + title + ' ' + lines.length + ' รายการ</strong>'
            + '<div style="max-height: 150px; overflow-y: auto;"><small>' + lines.map(escapeHtml).join('<br>') + '</small></div>';
    }

    function importBillError(xhr) {
        const r = xhr.responseJSON || {};

        return r.message || 'เกิดข้อผิดพลาด (' + xhr.status + ')';
    }

    function money(n) {
        return Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function escapeHtml(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

        $(document).ready(function() {
            $('#select2Basic').change(function() {
                var provinceId = $(this).val();
                
                // เคลียร์ dropdown สำหรับอำเภอและตำบล
                $('#select2District').empty().append('<option selected disabled hidden value="">เลือกอำเภอ</option>');
                $('#select2Subdistrict').empty().append('<option selected disabled hidden value="">เลือกตำบล</option>');

                if (provinceId) {
                    $.ajax({
                        url: '/get-districts/' + provinceId,
                        type: 'GET',
                        success: function(data) {
                            data.forEach(function(district) {
                                $('#select2District').append('<option value="' + district.id + '">' + district.name_in_thai + '</option>');
                            });
                        }
                    });
                }
            });

            $('#select2District').change(function() {
                var districtId = $(this).val();
                
                // เคลียร์ dropdown สำหรับตำบล
                $('#select2Subdistrict').empty().append('<option selected disabled hidden value="">เลือกตำบล</option>');

                if (districtId) {
                    $.ajax({
                        url: '/get-subdistricts/' + districtId,
                        type: 'GET',
                        success: function(data) {
                            data.forEach(function(subdistrict) {
                                $('#select2Subdistrict').append('<option value="' + subdistrict.id + '">' + subdistrict.name_in_thai + '</option>');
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
    $('#select2District').select2();
    $('#select2Subdistrict').select2();
    $('#select2Billing_date').select2();
    $('#select2Payment_end_date').select2();
    const draggableMap = L.map('dragMap').setView([13.7563, 100.5018], 12);
        const markerLocation = L.marker([13.7563, 100.5018], {
            draggable: 'true'
        }).addTo(draggableMap);
        markerLocation.bindPopup("<b>ที่ตั้งสาขา</b>").openPopup();
        L.tileLayer('https://{s}.tile.osm.org/{z}/{x}/{y}.png', {
            attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a>',
            maxZoom: 18
        }).addTo(draggableMap);
</script>
  </body>
</html>
