{{-- ย้ายห้อง ขั้นที่ 2: ใบเสร็จย้ายห้อง (โหลดเข้า #change-room-panel ในแท็บผู้เช่า ของ room/view) --}}
<div class="card-body mb-4" style="background-color: #f5f5f5;border-radius: 1em;border: 1.6px solid #b5b5b56b;">

    {{-- ===================== ฟอร์มใบเสร็จย้ายห้อง ===================== --}}
    <div id="cr-form-wrap">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 text-black">
                <i class="ti ti-arrows-exchange text-main"></i>
                ใบเสร็จย้ายห้อง
                <span class="badge bg-label-secondary ms-2">{{ $room->name }}</span>
                <i class="ti ti-arrow-right"></i>
                <span class="badge bg-label-success">{{ $new_room->name }}</span>
            </h5>
            <button type="button" class="btn btn-label-secondary btn-sm" onclick="closeChangeRoomForm()">
                <i class="ti ti-arrow-left me-1"></i> ย้อนกลับ
            </button>
        </div>

        <form id="cr-form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="old_room_id" value="{{ $room->id }}">
            <input type="hidden" name="new_room_id" value="{{ $new_room->id }}">

            <div class="row g-2">
                <div class="col-sm-12">
                    <label class="mb-1 text-black"><i class="ti ti-license text-main mb-1"></i> รายละเอียดหัวบิล</label>
                    <select name="ref_room_for_rent_id" id="cr-renter" class="form-select" onchange="crFillRenter()" required>
                        @foreach ($renter as $rfr)
                            <option value="{{ $rfr->id }}"
                                    data-name="{{ @$rfr->renter->fullName() }}"
                                    data-address="{{ @$rfr->renter->fullThaiAddress() }}"
                                    data-phone="{{ @$rfr->renter->phone }}"
                                    data-id-card="{{ @$rfr->renter->id_card_number }}"
                                    @if ($loop->first) selected @endif>
                                {{ @$rfr->renter->fullName() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6">
                    <label for="cr-name" class="form-label">ชื่อผู้เข้าพัก</label>
                    <input type="text" name="name" class="form-control" id="cr-name" placeholder="ชื่อผู้เข้าพัก" />
                </div>
                <div class="col-sm-6">
                    <label for="cr-phone" class="form-label">เบอร์โทรผู้เข้าพัก</label>
                    <input type="text" name="phone" class="form-control" id="cr-phone" placeholder="เบอร์โทรผู้เข้าพัก" />
                </div>
                <div class="col-sm-6">
                    <label for="cr-address" class="form-label">ที่อยู่ผู้เข้าพัก</label>
                    <input type="text" name="homeland" class="form-control" id="cr-address" placeholder="ที่อยู่ผู้เข้าพัก" />
                </div>
                <div class="col-sm-6">
                    <label for="cr-id-card" class="form-label">หมายเลขบัตรประชาชนผู้เข้าพัก</label>
                    <input type="text" name="id_card_number" class="form-control" id="cr-id-card" placeholder="หมายเลขบัตรประชาชนผู้เข้าพัก" />
                </div>
            </div>

            {{-- เลขมิเตอร์เข้าพักห้องใหม่: บันทึกลงสัญญา ใช้เป็นเลขตั้งต้นของบิลแรกห้องใหม่ --}}
            <label class="mt-4 text-black" style="font-weight: 500;font-size: large;">เลขมิเตอร์เข้าพัก ห้อง {{ $new_room->name }}</label>
            <div class="row g-2 mt-1">
                <div class="col-sm-6">
                    <label for="cr-water-start" class="form-label">เลขมิเตอร์น้ำประปา (เข้าพัก)</label> <span class="text-danger">*</span>
                    <input type="number" name="water_meter_start_living" class="form-control" id="cr-water-start" min="0" step="1" value="{{ isset($new_meter->water_unit) ? (int) $new_meter->water_unit : '' }}" required />
                </div>
                <div class="col-sm-6">
                    <label for="cr-electricity-start" class="form-label">เลขมิเตอร์ค่าไฟ (เข้าพัก)</label> <span class="text-danger">*</span>
                    <input type="number" name="electricity_meter_start_living" class="form-control" id="cr-electricity-start" min="0" step="1" value="{{ isset($new_meter->electricity_unit) ? (int) $new_meter->electricity_unit : '' }}" required />
                </div>
            </div>

            <label class="mt-4 text-black" style="font-weight: 500;font-size: large;">รายการชำระเงิน</label>
            <table class="table table-bordered mt-2 table-detail bg-white" id="cr-items">
                <thead>
                    <tr>
                        <th>รายการ</th>
                        <th width="35%">จำนวนเงิน (บาท)</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- ค่าย้ายห้อง: แก้ยอดไม่ได้ (server คิดยอดเอง) แต่ลบออกได้ --}}
                    <tr class="cr-fee-row">
                        <td>
                            <input type="text" class="form-control" value="ค่าย้ายห้อง" readonly>
                        </td>
                        <td>
                            <div class="d-flex">
                                <input type="hidden" name="move_fee" value="1">
                                <input type="number" class="form-control me-2 cr-price" data-discount="0" value="{{ $move_fee }}" readonly>
                                <button type="button" class="btn btn-sm btn-danger cr-remove-row">ลบ</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th>รวม</th>
                        <th class="text-end fw-bold" id="cr-total">0</th>
                    </tr>
                </tfoot>
            </table>

            <div class="text-end mt-3">
                <button type="button" class="btn btn-sm btn-info waves-effect waves-light me-2" onclick="crOpenMeter()">
                    <i class="ti ti-plus"></i> ค่าน้ำ-ค่าไฟฟ้าสุดท้าย
                </button>
                <button type="button" class="btn btn-sm btn-danger waves-effect waves-light me-2" onclick="crAddRow('ส่วนลด', '', 1)">
                    <i class="ti ti-plus"></i> เพิ่มส่วนลด
                </button>
                <button type="button" class="btn btn-sm btn-warning waves-effect waves-light" onclick="crAddRow('', '', 0)">
                    <i class="ti ti-plus"></i> เพิ่มรายการ
                </button>
            </div>

            <div class="col-sm-12 mt-3">
                <label for="cr-remark" class="form-label">หมายเหตุ</label>
                <textarea name="remark" class="form-control" id="cr-remark" placeholder="หมายเหตุ"></textarea>
            </div>

            {{-- ===================== ชำระเงิน ===================== --}}
            <div class="mt-4 p-4 bg-white" style="border: 1px solid #dbdade;">
                <b class="text-black">ช่องทางการชำระเงิน</b>
                {{-- กล่องใน: ตัวเลือกช่องทาง + ช่องกรอก --}}
                <div class="mt-2 p-3">
                <div>
                    <input name="receipt_payment_channel" class="form-check-input" type="radio" id="cr-channel-1" value="1" checked onchange="crToggleChannel()">
                    <label class="form-check-label" for="cr-channel-1"> เงินสด </label>
                </div>
                <div id="cr-cash-fields" class="row ps-4 mt-2">
                    <div class="col-sm-6 my-2">
                        <label for="cr-payment-date">วันที่ชำระเงิน / วันที่ย้ายห้อง</label>
                        <input type="text" name="payment_date" class="form-control cr-datepicker" id="cr-payment-date" autocomplete="off" value="{{ date('d/m/Y') }}" required/>
                    </div>
                </div>
                <div class="mt-2">
                    <input name="receipt_payment_channel" class="form-check-input" type="radio" id="cr-channel-2" value="2" onchange="crToggleChannel()">
                    <label class="form-check-label" for="cr-channel-2"> โอนเงิน </label>
                </div>
                <div id="cr-transfer-fields" class="row" style="display: none;">
                    <div class="col-sm-6 my-2">
                        <label>เลือกบัญชีธนาคาร</label>
                        <select class="form-select" name="ref_bank_id" id="cr-bank">
                            @foreach ($move_bank as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->bank.' '.$bank->bank_account_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-3 my-2">
                        <label for="cr-transfer-time">เวลาโอนเงิน</label><span class="text-danger"> *</span>
                        <input type="time" name="transfer_time" class="form-control" id="cr-transfer-time" autocomplete="off"/>
                    </div>
                    <div class="col-sm-3 my-2">
                        <label for="cr-payment-date2">วันที่โอนเงิน</label><span class="text-danger"> *</span>
                        <input type="text" name="payment_date2" class="form-control cr-datepicker" id="cr-payment-date2" autocomplete="off" value="{{ date('d/m/Y') }}"/>
                    </div>
                    <div class="col-sm-8 my-2">
                        <label for="cr-evidence">แนบหลักฐานการโอน</label>
                        <input name="evidence_of_money_transfer" type="file" class="form-control" id="cr-evidence" accept="image/*">
                    </div>
                </div>
                </div>
                <h5 class="text-center text-danger mt-3 mb-0">
                    ยอดชำระเงินทั้งหมด&nbsp; <span id="cr-total-pay">0</span> &nbsp;บาท
                </h5>
            </div>

            <div class="text-center mt-4">
                <button class="btn btn-info waves-effect waves-light" type="submit">
                    <i class="ti ti-report-money me-1"></i> ชำระเงินและย้ายห้อง
                </button>
            </div>
        </form>
    </div>

</div>

{{-- modal ค่าน้ำ-ค่าไฟสุดท้าย ของห้องเดิม (ย้ายไปไว้ใต้ body ตอนโหลด กันซ้อนใน modal ห้อง) --}}
<div class="modal fade modalHeadDecor" id="cr-meter-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
                <h5 class="modal-title">ค่าน้ำ-ค่าไฟฟ้าสุดท้าย (ห้อง {{ $room->name }})</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-5">
                <table class="table table-detail table-bordered">
                    <thead>
                        <tr align="center">
                            <th width="30%">รายการ</th>
                            <th>หน่วยก่อนหน้า</th>
                            <th>หน่วยล่าสุด</th>
                            <th width="25%">หน่วยที่ใช้</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr align="center" style="background: #ecfcff;">
                            <td>มิเตอร์น้ำ</td>
                            <td><input type="number" class="form-control" id="cr-water-old" oninput="crCalcUsed()" readonly/></td>
                            <td><input type="number" class="form-control" id="cr-water-new" oninput="crCalcUsed()"/></td>
                            <td><input type="number" class="form-control" id="cr-water-used" readonly/></td>
                        </tr>
                        <tr align="center" style="background: #ffeeec;">
                            <td>มิเตอร์ไฟ</td>
                            <td><input type="number" class="form-control" id="cr-electric-old" oninput="crCalcUsed()" readonly/></td>
                            <td><input type="number" class="form-control" id="cr-electric-new" oninput="crCalcUsed()" readonly/></td>
                            <td><input type="number" class="form-control" id="cr-electric-used" readonly/></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer rounded-0 justify-content-center">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">ปิด</button>
                <button type="button" class="btn btn-main" onclick="crAddWaterElectric()">คำนวณ</button>
            </div>
        </div>
    </div>
</div>

<style>
    #cr-items .bg-lob, #cr-items .bg-lob td { background-color: rgb(252 228 228); }
</style>
<script>
    (function () {
        // modal มิเตอร์: เอาไปไว้ใต้ body (ลบอันเก่าที่ค้างจากการเปิดครั้งก่อน)
        $('body > #cr-meter-modal').remove();
        $('#cr-meter-modal').appendTo('body');

        $('#cr-items').on('click', '.cr-remove-row', function () {
            $(this).closest('tr').remove();
            crCalcTotal();
        });
        $('#cr-items').on('input', '.cr-price', crCalcTotal);

        $('#cr-form .cr-datepicker').datepicker({ format: 'dd/mm/yyyy', autoclose: true, todayHighlight: true });

        crFillRenter();
        crToggleChannel();
        crCalcTotal();
    })();

    function crEscape(text) {
        return $('<div>').text(text).html().replace(/"/g, '&quot;');
    }

    function crFillRenter() {
        const opt = $('#cr-renter option:selected');
        $('#cr-name').val(opt.data('name') || '');
        $('#cr-address').val(opt.data('address') || '');
        $('#cr-phone').val(opt.data('phone') || '');
        $('#cr-id-card').val(opt.data('id-card') || '');
    }

    function crAddRow(title = '', price = '', isDiscount = 0) {
        const html = `
            <tr class="${isDiscount ? 'bg-lob' : ''}">
                <td>
                    <input name="payment_list[title][]" type="text" class="form-control" placeholder="หัวข้อรายการ" value="${crEscape(title)}" required>
                </td>
                <td>
                    <div class="d-flex">
                        <input type="number" step="0.01" min="0" name="payment_list[price][]" class="form-control me-2 cr-price" data-discount="${isDiscount}" value="${price}" placeholder="จำนวนเงิน" required>
                        <input type="hidden" name="payment_list[discount][]" value="${isDiscount}">
                        <button type="button" class="btn btn-sm btn-danger cr-remove-row">ลบ</button>
                    </div>
                </td>
            </tr>`;
        $('#cr-items tbody').append(html);
        crCalcTotal();
    }

    function crCalcTotal() {
        let total = 0;
        $('#cr-items .cr-price').each(function () {
            const price = parseFloat($(this).val()) || 0;
            total += $(this).data('discount') == 1 ? -price : price;
        });
        const text = total.toLocaleString('th-TH', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
        $('#cr-total').text(text);
        $('#cr-total-pay').text(text);
        return total;
    }

    function crToggleChannel() {
        const transfer = $('input[name="receipt_payment_channel"]:checked').val() == '2';
        $('#cr-transfer-fields').toggle(transfer);
        $('#cr-cash-fields').toggle(!transfer);
        $('#cr-payment-date').prop('required', !transfer);
        $('#cr-transfer-time, #cr-payment-date2').prop('required', transfer);
    }

    function crCalcUsed() {
        const used = (oldId, newId) => Math.max((parseFloat($(newId).val()) || 0) - (parseFloat($(oldId).val()) || 0), 0);
        $('#cr-water-used').val(used('#cr-water-old', '#cr-water-new'));
        $('#cr-electric-used').val(used('#cr-electric-old', '#cr-electric-new'));
    }

    function crOpenMeter() {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('cr-meter-modal')).show();
        $.ajax({
            url: '/room/get-last-meter/{{ $room->id }}',
            type: 'GET',
            success: function (response) {
                $('#cr-water-old').val(response.old_water_unit);
                $('#cr-electric-old').val(response.old_electricity_unit);
                $('#cr-water-new').val(response.water_unit);
                $('#cr-electric-new').val(response.electricity_unit);
                crCalcUsed();
            },
            error: function () {
                // ห้องที่ยังไม่มีบิล/มิเตอร์ → ให้กรอกเลขเอง
                $('#cr-meter-modal input[type=number]').not('[id$="-used"]').prop('readonly', false);
            }
        });
    }

    function crAddWaterElectric() {
        const waterOld = parseFloat($('#cr-water-old').val()) || 0;
        const waterNew = parseFloat($('#cr-water-new').val()) || 0;
        const waterUsed = Math.max(waterNew - waterOld, 0);
        const electricOld = parseFloat($('#cr-electric-old').val()) || 0;
        const electricNew = parseFloat($('#cr-electric-new').val()) || 0;
        const electricUsed = Math.max(electricNew - electricOld, 0);

        $.ajax({
            url: '/meter/unit-rate/{{ $room->id }}',
            type: 'GET',
            success: function (response) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('cr-meter-modal')).hide();
                if (waterUsed > 0) {
                    crAddRow(`ค่าน้ำ (${waterNew} - ${waterOld} = ${waterUsed} ยูนิต)`, (waterUsed * response.water_baht_per_unit).toFixed(2), 0);
                }
                if (electricUsed > 0) {
                    crAddRow(`ค่าไฟฟ้า (${electricNew} - ${electricOld} = ${electricUsed} ยูนิต)`, (electricUsed * response.ele_baht_per_unit).toFixed(2), 0);
                }
            },
            error: function () {
                Swal.fire('ไม่พบอัตราค่าน้ำ-ค่าไฟของห้องนี้', '', 'error');
            }
        });
    }

    $('#cr-form').on('submit', function (event) {
        event.preventDefault();
        if (!this.checkValidity()) {
            this.reportValidity();
            return;
        }
        if (crCalcTotal() < 0) {
            Swal.fire('ยอดส่วนลดเกินยอดรวม', '', 'warning');
            return;
        }
        const form = this;
        Swal.fire({
            title: 'ยืนยันการดำเนินการ?',
            html: 'ชำระเงิน <b>' + $('#cr-total-pay').text() + '</b> บาท และย้ายไปห้อง &nbsp;<span class="text-success">{{ $new_room->name }}</span>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'ตกลง',
            cancelButtonText: 'ยกเลิก',
        }).then((result) => {
            if (!result.isConfirmed) return;
            $.ajax({
                url: '/room/change-room-submit',
                type: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.status) {
                        loadData(page);
                        // popup หลังชำระเงิน: มีแค่ปุ่มพิมพ์ใบย้ายห้อง (คลิกข้างนอก/Esc ปิดได้ ไม่ล็อค)
                        Swal.fire({
                            title: 'ย้ายห้องเรียบร้อยแล้ว',
                            html: '<span class="badge bg-label-secondary">{{ $room->name }}</span> <i class="ti ti-arrow-right"></i> <span class="badge bg-label-success">{{ $new_room->name }}</span>',
                            icon: 'success',
                            confirmButtonText: '<i class="ti ti-printer me-1"></i> พิมพ์ใบย้ายห้อง',
                            showCancelButton: false,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                printChangeRoom(response.room_change_id);
                            }
                            view(response.new_room_id); // ปิด popup แบบไหนก็เปิดข้อมูลห้องใหม่ (ฟอร์มเดิมใช้ต่อไม่ได้แล้ว)
                        });
                    } else {
                        Swal.fire(response.message || 'เกิดข้อผิดพลาด', '', 'error');
                    }
                },
                error: function (xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.overdue) {
                        showChangeRoomOverdue(xhr.responseJSON.overdue);
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let messages = '';
                        $.each(xhr.responseJSON.errors, function (key, value) {
                            messages += value + '<br>';
                        });
                        Swal.fire({ title: 'เกิดข้อผิดพลาด', html: messages, icon: 'error' });
                    } else {
                        Swal.fire((xhr.responseJSON && xhr.responseJSON.message) || 'เกิดข้อผิดพลาด', '', 'error');
                        console.error(xhr);
                    }
                }
            });
        });
    });
</script>
