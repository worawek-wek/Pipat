{{-- ฟอร์มแก้ไขข้อมูลการจองซ้อน (จองล่วงหน้า) — โหลดเข้า #bodyEditAdvanceBooking ผ่าน AJAX --}}
{{-- layout กลางไม่ได้โหลด CSS ของ flatpickr (ปิดไว้ใน inc_header) ต้องใส่เองเหมือนฟอร์มอื่น ไม่งั้นปฏิทินไม่แสดง --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@if (empty($renter))
    <div class="alert alert-danger mb-0">ไม่พบข้อมูลผู้จองที่ผูกกับการจองนี้ กรุณาติดต่อผู้ดูแลระบบ</div>
@else
<input type="hidden" name="room_for_rent_id" value="{{ $booking->id }}">

<div class="row g-3">

    <div class="col-12">
        <b class="text-black">ข้อมูลผู้จอง</b>
    </div>

    <div class="col-sm-3">
        <label class="form-label">คำนำหน้า</label>
        <select name="prefix" class="form-select">
            @foreach (['บริษัท', 'นาย', 'นางสาว', 'นาง'] as $prefix_option)
                <option value="{{ $prefix_option }}" {{ $renter->prefix == $prefix_option ? 'selected' : '' }}>{{ $prefix_option }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-sm-4">
        <label class="form-label">ชื่อ</label><span class="text-danger">*</span>
        <input type="text" name="name" class="form-control" value="{{ $renter->name }}" required>
    </div>

    <div class="col-sm-5">
        <label class="form-label">นามสกุล</label>
        <input type="text" name="surname" class="form-control" value="{{ $renter->surname }}">
    </div>

    <div class="col-sm-6">
        <label class="form-label">เบอร์โทร</label>
        <input type="text" name="phone" class="form-control" value="{{ $renter->phone }}"
               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
    </div>

    <div class="col-sm-6">
        <label class="form-label">เลขบัตรประชาชน/Passport</label><span class="text-danger">*</span>
        <input type="text" name="id_card_number" class="form-control" value="{{ $renter->id_card_number }}"
               oninput="this.value = this.value.replace(/[^0-9a-zA-Z฀-๿]/g, '').slice(0,13);" required>
    </div>

    <div class="col-12 mt-4">
        <b class="text-black">ที่อยู่ผู้จอง</b>
    </div>

    <div class="col-12">
        <label class="form-label">ที่อยู่ตามสำเนาทะเบียนบ้าน</label>
        <input type="text" name="address" class="form-control"
               placeholder="เลขที่ ซอย ถนน อาคาร ห้องเลขที่ หรือหมู่บ้าน" value="{{ $renter->address }}">
    </div>

    <div class="col-sm-4">
        <label class="form-label">จังหวัด</label>
        <select name="ref_province_id" class="form-select" id="advProvince">
            <option value="">เลือกจังหวัด</option>
            @foreach ($province as $pro)
                <option value="{{ $pro->id }}" {{ $renter->ref_province_id == $pro->id ? 'selected' : '' }}>{{ $pro->name_in_thai }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-sm-4">
        <label class="form-label">อำเภอ</label>
        <select name="ref_district_id" class="form-select" id="advDistrict">
            <option value="">เลือกอำเภอ</option>
            @foreach ($district as $dis)
                <option value="{{ $dis->id }}" {{ $renter->ref_district_id == $dis->id ? 'selected' : '' }}>{{ $dis->name_in_thai }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-sm-4">
        <label class="form-label">ตำบล</label>
        <select name="ref_subdistrict_id" class="form-select" id="advSubdistrict">
            <option value="">เลือกตำบล</option>
            @foreach ($subdistrict as $sub_dis)
                <option value="{{ $sub_dis->id }}" {{ $renter->ref_subdistrict_id == $sub_dis->id ? 'selected' : '' }}>{{ $sub_dis->name_in_thai }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-sm-6">
        <label class="form-label">รหัสไปรษณีย์</label>
        <input type="text" name="zipcode" class="form-control" id="advZipcode" value="{{ $renter->zipcode }}"
               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,5);">
    </div>

    <div class="col-12 mt-4">
        <b class="text-black">รายละเอียดการจอง</b>
    </div>

    {{-- ช่องทาง / ค่าจอง: แสดงอย่างเดียว (บันทึกการแก้ไขไม่ได้อัปเดตช่องเหล่านี้) --}}
    <div class="col-sm-6">
        <label class="form-label">วันที่จอง</label><span class="text-danger">*</span>
        <input type="text" name="booking_date" class="form-control" id="advBookingDate" autocomplete="off" required placeholder="เลือกวันที่" style="background-color: #fff; cursor: pointer;"
               value="{{ $renter->booking_date ? date('d/m/Y', strtotime($renter->booking_date)) : date('d/m/Y', strtotime($booking->created_at)) }}">
    </div>

    <div class="col-sm-6">
        <label class="form-label">วันที่เข้าพัก</label><span class="text-danger">*</span>
        <input type="text" name="date_stay" class="form-control" id="advDateStay" autocomplete="off" required placeholder="เลือกวันที่" style="background-color: #fff; cursor: pointer;"
               value="{{ $booking->date_stay ? date('d/m/Y', strtotime($booking->date_stay)) : '' }}">
        @if (!empty($current_contract_end))
            <small class="text-muted">ผู้เช่าปัจจุบันหมดสัญญาวันที่ {{ $current_contract_end->format('d/m/Y') }}</small>
        @endif
    </div>

    <div class="col-sm-6">
        <label class="form-label">ช่องทางการจอง</label>
        <input type="text" class="form-control" readonly value="{{ $renter->booking_channel ?: '-' }}">
    </div>

    <div class="col-sm-6">
        <label class="form-label">ค่าจอง (บาท)</label>
        <input type="text" class="form-control" readonly value="{{ number_format((float) $booking->deposit, 2) }}">
    </div>

</div>

{{-- ข้อมูลสำหรับ header ของ modal (ห้อง + วันที่เข้าพัก) --}}
<span id="advBookingHeaderData" class="d-none"
      data-room="{{ $room->name ?? '' }}"
      data-stay="{{ $booking->date_stay ? date('d/m/Y', strtotime($booking->date_stay)) : '-' }}"></span>

<script>
    // ใช้ select ธรรมดา (ไม่ใช่ TomSelect) เพราะ modal นี้ถูกโหลดใหม่ทุกครั้ง
    // ถ้าใช้ TomSelect ต้องคอย destroy ก่อน init ไม่งั้นจะซ้อนกันจนกดไม่ได้
    // guard ไว้: ถ้า flatpickr โหลดไม่ทัน อย่าให้ throw จนสคริปต์ผูก cascade ข้างล่างไม่ทำงาน
    if (typeof flatpickr === 'function') {
        // เลือกจากปฏิทินเท่านั้น (ไม่ให้พิมพ์เอง กันรูปแบบวันที่ผิด)
        flatpickr('#advDateStay', { dateFormat: 'd/m/Y', allowInput: false, disableMobile: true });
        flatpickr('#advBookingDate', { dateFormat: 'd/m/Y', allowInput: false, disableMobile: true });
    }

    // จังหวัด → อำเภอ (ล้างตำบล/รหัสไปรษณีย์ด้วย เพราะของเดิมไม่ใช่ของจังหวัดใหม่แล้ว)
    $('#advProvince').off('change').on('change', function () {
        var provinceId = $(this).val();
        $('#advDistrict').html('<option value="">เลือกอำเภอ</option>');
        $('#advSubdistrict').html('<option value="">เลือกตำบล</option>');
        $('#advZipcode').val('');
        if (!provinceId) return;
        $.get('/get-districts/' + provinceId, function (districts) {
            districts.forEach(function (d) {
                $('#advDistrict').append('<option value="' + d.id + '">' + d.name_in_thai + '</option>');
            });
        });
    });

    // อำเภอ → ตำบล
    $('#advDistrict').off('change').on('change', function () {
        var districtId = $(this).val();
        $('#advSubdistrict').html('<option value="">เลือกตำบล</option>');
        $('#advZipcode').val('');
        if (!districtId) return;
        $.get('/get-subdistricts/' + districtId, function (subdistricts) {
            subdistricts.forEach(function (s) {
                $('#advSubdistrict').append('<option value="' + s.id + '">' + s.name_in_thai + '</option>');
            });
        });
    });

    // ตำบล → รหัสไปรษณีย์
    $('#advSubdistrict').off('change').on('change', function () {
        var subdistrictId = $(this).val();
        if (!subdistrictId) return;
        $.get('/get-zipcode/' + subdistrictId, function (zip) {
            $('#advZipcode').val(zip);
        });
    });
</script>
@endif
