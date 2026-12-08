<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
    @include('layout/inc_header')
    <title>นำเข้าผู้เช่าจาก Excel</title>
</head>
<style>
    .table th { font-size: 17px; font-weight: bold; }
    .map-row td { vertical-align: middle; }
    .drop-zone {
        border: 2px dashed #d9dee3;
        border-radius: .5rem;
        padding: 2.5rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: .15s;
    }
    .drop-zone:hover, .drop-zone.dragover { border-color: #54BAB9; background: #f6fbfb; }
    .drop-zone.has-file { border-style: solid; border-color: #54BAB9; background: #f6fbfb; }
    .step-badge {
        width: 28px; height: 28px; line-height: 28px;
        border-radius: 50%; background: #54BAB9; color: #fff;
        display: inline-block; text-align: center; font-weight: bold; margin-right: .5rem;
    }
    .issue-list { max-height: 260px; overflow-y: auto; }
</style>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layout/inc_sidemenu')

            <div class="layout-page">
                @include('layout/inc_topmenu')

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card mb-3">
                                    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                                        <h4 class="mb-0">
                                            <i class="tf-icons ti ti-file-import text-main ti-md"></i>
                                            นำเข้าผู้เช่าจาก Excel
                                        </h4>
                                        <a href="{{ url('renter') }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="ti ti-arrow-left"></i> กลับหน้าผู้เช่า
                                        </a>
                                    </div>

                                    {{-- ---------------- ขั้นที่ 1 : เลือกไฟล์ + สาขา ---------------- --}}
                                    <div class="card-body">
                                        <h5><span class="step-badge">1</span> เลือกสาขาและไฟล์</h5>

                                        <div class="row g-3 mt-1">
                                            <div class="col-md-5">
                                                <label class="form-label">สาขาปลายทาง <span class="text-danger">*</span></label>
                                                <select id="ref_branch_id" class="form-select">
                                                    <option value="">-- เลือกสาขา --</option>
                                                    @foreach ($branches as $b)
                                                        <option value="{{ $b->id }}"
                                                            @if (session('branch_id') == $b->id) selected @endif>
                                                            {{ $b->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="form-text text-danger">
                                                    <i class="ti ti-alert-triangle"></i>
                                                    ชื่อห้องซ้ำกันได้ระหว่างสาขา ถ้าเลือกผิดผู้เช่าจะไปอยู่ห้องผิดสาขา
                                                </div>
                                            </div>

                                            <div class="col-md-7">
                                                <label class="form-label">ไฟล์ Excel <span class="text-danger">*</span></label>
                                                <div class="drop-zone" id="dropZone">
                                                    <i class="ti ti-cloud-upload ti-lg text-muted"></i>
                                                    <div id="dropText" class="mt-2 text-muted">
                                                        คลิกเพื่อเลือกไฟล์ หรือลากไฟล์มาวางตรงนี้<br>
                                                        <small>รองรับ .xlsx / .xls ขนาดไม่เกิน 10 MB</small>
                                                    </div>
                                                </div>
                                                <input type="file" id="file" accept=".xlsx,.xls" class="d-none">
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <button type="button" class="btn btn-main" id="btnPreview">
                                                <i class="ti ti-search"></i> ตรวจสอบไฟล์
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ---------------- ขั้นที่ 2 : จับคู่คอลัมน์ + ตรวจผล ---------------- --}}
                        <div class="row d-none" id="step2">
                            <div class="col-sm-12">
                                <div class="card mb-3">
                                    <div class="card-header border-bottom">
                                        <h5 class="mb-0"><span class="step-badge">2</span> จับคู่คอลัมน์</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">แถวหัวตาราง</label>
                                                <div class="input-group">
                                                    <input type="number" min="1" id="header_row" class="form-control">
                                                    <button class="btn btn-outline-secondary" type="button" id="btnRescan">
                                                        <i class="ti ti-refresh"></i> อ่านใหม่
                                                    </button>
                                                </div>
                                                <div class="form-text">แถวที่เป็นชื่อคอลัมน์ (ระบบเดาให้แล้ว)</div>
                                            </div>
                                            <div class="col-md-9">
                                                <label class="form-label">ตัวเลือกการนำเข้า</label>
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input" type="checkbox" id="with_contract" checked>
                                                    <label class="form-check-label" for="with_contract">
                                                        สร้างสัญญาเช่าด้วย (บันทึกวันทำสัญญา / อายุสัญญา / หมายเหตุ)
                                                    </label>
                                                </div>
                                                <div class="form-text">
                                                    ทุกแถวจะถูกบันทึกเป็น "เข้าพักแล้ว" และเปลี่ยนสถานะห้องเป็นมีผู้พักอาศัย
                                                    — ไม่มีการสร้างบิลค่าเช่า
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:30%">ข้อมูลในระบบ</th>
                                                        <th>คอลัมน์ในไฟล์ Excel</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="mappingBody"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="card mb-3">
                                    <div class="card-header border-bottom">
                                        <h5 class="mb-0"><span class="step-badge">3</span> ตรวจผลก่อนนำเข้า</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3 mb-3" id="summaryCards"></div>

                                        <ul class="nav nav-tabs" role="tablist">
                                            <li class="nav-item">
                                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabPreview" type="button">
                                                    ตัวอย่างข้อมูล
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSkipped" type="button">
                                                    แถวที่ข้าม <span class="badge bg-danger" id="cntSkipped">0</span>
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabWarn" type="button">
                                                    คำเตือน <span class="badge bg-warning" id="cntWarn">0</span>
                                                </button>
                                            </li>
                                        </ul>

                                        <div class="tab-content pt-3">
                                            <div class="tab-pane fade show active" id="tabPreview">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>แถว</th>
                                                                <th>ห้อง</th>
                                                                <th>ชื่อ-นามสกุล</th>
                                                                <th>เบอร์โทร</th>
                                                                <th>เลขบัตร</th>
                                                                <th>วันที่เข้าพัก</th>
                                                                <th>รถ</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="previewBody"></tbody>
                                                    </table>
                                                </div>
                                                <div class="text-muted"><small>แสดงตัวอย่าง 20 แถวแรกเท่านั้น</small></div>
                                            </div>

                                            <div class="tab-pane fade" id="tabSkipped">
                                                <div class="issue-list">
                                                    <table class="table table-sm table-bordered">
                                                        <thead class="table-light">
                                                            <tr><th style="width:100px">แถว</th><th>ข้อมูล</th><th>เหตุผล</th></tr>
                                                        </thead>
                                                        <tbody id="skippedBody"></tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="tabWarn">
                                                <div class="issue-list">
                                                    <table class="table table-sm table-bordered">
                                                        <thead class="table-light">
                                                            <tr><th style="width:100px">แถว</th><th>ข้อมูล</th><th>ระบบทำอะไรให้</th></tr>
                                                        </thead>
                                                        <tbody id="warnBody"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4 pt-3 border-top">
                                            <button type="button" class="btn btn-main btn-lg" id="btnImport">
                                                <i class="ti ti-database-import"></i>
                                                นำเข้าข้อมูล (<span id="btnImportCount">0</span> ราย)
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- / Content -->

                    @include('layout/inc_footer')
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
        <div class="drag-target"></div>
    </div>

    @include('layout/inc_js')

<script>
    const FIELDS = @json(collect($fields)->map(fn ($f) => ['label' => $f[0], 'required' => $f[1]]));
    let state = { token: null, headers: [], mapping: {} };

    // ---------- เลือกไฟล์ ----------
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('file');

    dropZone.addEventListener('click', () => fileInput.click());
    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            showFileName();
        }
    });
    fileInput.addEventListener('change', showFileName);

    function showFileName() {
        const f = fileInput.files[0];
        if (!f) return;
        dropZone.classList.add('has-file');
        document.getElementById('dropText').innerHTML =
            '<strong>' + f.name + '</strong><br><small>' + (f.size / 1024).toFixed(0) + ' KB — คลิกเพื่อเปลี่ยนไฟล์</small>';
    }

    // ---------- ขั้นที่ 1 : ตรวจสอบไฟล์ ----------
    $('#btnPreview').on('click', function () { runPreview(false); });
    $('#btnRescan').on('click', function () { runPreview(true); });

    function runPreview(keepSettings) {
        const branch = $('#ref_branch_id').val();
        if (!branch) { return Swal.fire('ยังไม่ได้เลือกสาขา', 'กรุณาเลือกสาขาปลายทางก่อน', 'warning'); }
        if (!fileInput.files.length) { return Swal.fire('ยังไม่ได้เลือกไฟล์', 'กรุณาเลือกไฟล์ Excel', 'warning'); }

        const fd = new FormData();
        fd.append('file', fileInput.files[0]);
        fd.append('ref_branch_id', branch);
        fd.append('_token', '{{ csrf_token() }}');

        // กด "อ่านใหม่" = ใช้แถวหัวตาราง/การจับคู่ที่ผู้ใช้ปรับเอง
        if (keepSettings) {
            fd.append('header_row', $('#header_row').val());
            $('[name^="map_"]').each(function () {
                fd.append('mapping[' + this.name.replace('map_', '') + ']', this.value);
            });
        }

        $('#btnPreview, #btnRescan').prop('disabled', true);
        Swal.fire({ title: 'กำลังอ่านไฟล์...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("renter/import/preview") }}',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                Swal.close();
                $('#btnPreview, #btnRescan').prop('disabled', false);
                state.token = res.token;
                state.headers = res.headers;
                state.mapping = res.mapping;
                $('#header_row').val(res.header_row);
                renderMapping();
                renderResult(res);
                $('#step2').removeClass('d-none');
                document.getElementById('step2').scrollIntoView({ behavior: 'smooth' });
            },
            error: function (xhr) {
                $('#btnPreview, #btnRescan').prop('disabled', false);
                Swal.fire({ title: 'อ่านไฟล์ไม่สำเร็จ', html: errorText(xhr), icon: 'error' });
            }
        });
    }

    // ---------- ตารางจับคู่คอลัมน์ ----------
    function renderMapping() {
        let html = '';
        for (const key in FIELDS) {
            const f = FIELDS[key];
            let opts = '<option value="">— ไม่นำเข้า —</option>';
            state.headers.forEach(function (h, i) {
                const label = h === '' ? ('คอลัมน์ ' + (i + 1)) : h;
                opts += '<option value="' + i + '"' + (state.mapping[key] == i ? ' selected' : '') + '>'
                     + (i + 1) + '. ' + escapeHtml(label) + '</option>';
            });
            html += '<tr class="map-row">'
                 + '<td>' + escapeHtml(f.label) + (f.required ? ' <span class="text-danger">*</span>' : '') + '</td>'
                 + '<td><select name="map_' + key + '" class="form-select form-select-sm">' + opts + '</select></td>'
                 + '</tr>';
        }
        $('#mappingBody').html(html);
    }

    // ---------- ผลตรวจ ----------
    function renderResult(res) {
        $('#summaryCards').html(
            card('พร้อมนำเข้า', res.ready_count + ' ราย', 'success', 'ti-user-check')
          + card('จำนวนห้อง', res.room_count + ' ห้อง', 'info', 'ti-door')
          + card('ยานพาหนะ', res.vehicle_count + ' คัน', 'secondary', 'ti-car')
          + card('ข้าม', res.skipped.length + ' แถว', 'danger', 'ti-alert-circle')
        );

        $('#previewBody').html(res.preview.length
            ? res.preview.map(r =>
                '<tr><td>' + r.line + '</td><td><strong>' + escapeHtml(r.room) + '</strong></td>'
              + '<td>' + escapeHtml(r.fullname) + '</td><td>' + escapeHtml(r.phone) + '</td>'
              + '<td>' + escapeHtml(r.id_card) + '</td><td>' + escapeHtml(r.date_stay) + '</td>'
              + '<td>' + (r.vehicles || '-') + '</td></tr>').join('')
            : '<tr><td colspan="7" class="text-center text-muted">ไม่มีข้อมูลที่นำเข้าได้</td></tr>');

        $('#skippedBody').html(res.skipped.length
            ? res.skipped.map(s =>
                '<tr><td>' + s.line + '</td><td>' + escapeHtml(s.value) + '</td>'
              + '<td class="text-danger">' + escapeHtml(s.reason) + '</td></tr>').join('')
            : '<tr><td colspan="3" class="text-center text-muted">ไม่มี</td></tr>');

        $('#warnBody').html(res.warnings.length
            ? res.warnings.map(w =>
                '<tr><td>' + w.line + '</td><td>' + escapeHtml(w.value) + '</td>'
              + '<td class="text-warning-emphasis">' + escapeHtml(w.note) + '</td></tr>').join('')
            : '<tr><td colspan="3" class="text-center text-muted">ไม่มี</td></tr>');

        $('#cntSkipped').text(res.skipped.length);
        $('#cntWarn').text(res.warnings.length);
        $('#btnImportCount').text(res.ready_count);
        $('#btnImport').prop('disabled', res.ready_count === 0);
    }

    function card(title, value, color, icon) {
        return '<div class="col-6 col-md-3"><div class="card border shadow-none h-100"><div class="card-body py-3">'
             + '<div class="text-muted small">' + title + '</div>'
             + '<div class="h4 mb-0 text-' + color + '"><i class="ti ' + icon + '"></i> ' + value + '</div>'
             + '</div></div></div>';
    }

    // ---------- ขั้นที่ 3 : นำเข้าจริง ----------
    $('#btnImport').on('click', function () {
        const count = $('#btnImportCount').text();
        const branchName = $('#ref_branch_id option:selected').text();

        Swal.fire({
            title: 'ยืนยันการนำเข้า?',
            html: 'จะเพิ่มผู้เช่า <strong>' + count + ' ราย</strong> เข้าสาขา <strong>' + escapeHtml(branchName) + '</strong>'
                + '<br><small class="text-muted">ถ้ามีข้อผิดพลาดระหว่างทาง ระบบจะยกเลิกทั้งหมดให้อัตโนมัติ</small>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'นำเข้าเลย',
            cancelButtonText: 'ยกเลิก'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            doImport();
        });
    });

    function doImport() {
        const data = {
            _token: '{{ csrf_token() }}',
            token: state.token,
            ref_branch_id: $('#ref_branch_id').val(),
            header_row: $('#header_row').val(),
            with_contract: $('#with_contract').is(':checked') ? 1 : 0,
            mapping: {}
        };
        $('[name^="map_"]').each(function () {
            data.mapping[this.name.replace('map_', '')] = this.value;
        });

        Swal.fire({ title: 'กำลังนำเข้า...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '{{ url("renter/import/store") }}',
            type: 'POST',
            data: data,
            success: function (res) {
                const c = res.counter;
                Swal.fire({
                    title: 'นำเข้าสำเร็จ',
                    icon: 'success',
                    html: '<div class="text-start">'
                        + 'ผู้เช่า <strong>' + c.renters + '</strong> ราย<br>'
                        + 'ห้องที่เข้าพัก <strong>' + c.rooms + '</strong> ห้อง<br>'
                        + 'สัญญาเช่า <strong>' + c.contracts + '</strong> ฉบับ<br>'
                        + 'ยานพาหนะ <strong>' + c.vehicles + '</strong> คัน<br>'
                        + (res.skipped.length ? '<hr>ข้ามไป <strong>' + res.skipped.length + '</strong> แถว' : '')
                        + '</div>',
                    confirmButtonText: 'ไปหน้าผู้เช่า',
                    showCancelButton: true,
                    cancelButtonText: 'นำเข้าไฟล์อื่น'
                }).then(function (r) {
                    if (r.isConfirmed) { window.location = '{{ url("renter") }}'; }
                    else { window.location.reload(); }
                });
            },
            error: function (xhr) {
                Swal.fire({ title: 'นำเข้าไม่สำเร็จ', html: errorText(xhr), icon: 'error' });
            }
        });
    }

    // ---------- utils ----------
    function errorText(xhr) {
        const r = xhr.responseJSON || {};
        if (r.message) return r.message;
        if (r.errors) return Object.values(r.errors).flat().join('<br>');
        return 'เกิดข้อผิดพลาด (' + xhr.status + ')';
    }

    function escapeHtml(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
</script>
</body>

</html>
