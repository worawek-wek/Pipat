{{-- ฟอร์มชำระบิล inline (เฉพาะส่วนชำระเงิน) ใช้ระบบเดียวกับหน้าบิลค่าเช่า — submit ไป /bill/payment_bill --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    /* เส้นตารางในฟอร์มชำระเงินเข้มขึ้น (ของเดิมจางเกินไป) */
    #bill-payment-form .table-bordered,
    #bill-payment-form .table-bordered th,
    #bill-payment-form .table-bordered td {
        border-color: #dbdade !important;
    }
</style>
<div id="bill-payment-form" class="mt-3 mb-4" style="display: none; border: 1px solid #dbdade;">
    <h5 class="border-bottom p-2 m-0" style="background-color: rgb(255, 248, 237);">
        <i class="tf-icons ti ti-report-money text-main" style="font-size: 25px;vertical-align: baseline;"></i>
        ชำระเงิน
    </h5>
    <form id="payment_bill" enctype="multipart/form-data" class="px-3 pt-3">
        @csrf
        <input name="ref_room_id" type="hidden" value="{{ $contract->ref_room_id }}">
        <input name="ref_rent_bill_id" type="hidden" value="{{ $invoice->id }}">
        <input name="ref_contract_id" type="hidden" value="{{ $contract->id }}">
        <input name="ref_renter_id" type="hidden" value="{{ $contract->ref_renter_id }}">
        <input name="ref_type_id" type="hidden" value="1">
        <input name="amount" class="total-price" type="hidden">
        <input type="hidden" name="id" value="{{ $invoice->id }}">

        <div class="mb-3 pb-4" style="border: 1px solid #dbdade;padding: 15px 2px;">
            <div class="d-flex">
                <div class="flex-grow-1 ms-3 g-3 row">
                    <b class="text-black">รูปแบบการชำระเงิน</b> <br>
                    <div class="col-sm-11">
                        <input name="payment_format" class="form-check-input" type="radio" id="payfull" value="1"
                            @if (count($invoice->receipt) == 0) checked @else disabled @endif>
                        <label class="form-check-label" for="payfull"> จ่ายเต็มจำนวน </label>
                    </div>
                    <div class="col-sm-11">
                        <input name="payment_format" class="form-check-input" type="radio" id="checksplit" value="2"
                            @if (count($invoice->receipt) > 0) checked @endif>
                        <label class="form-check-label" for="checksplit"> แบ่งจ่าย </label>
                    </div>

                    <div class="col-sm-11" id="divsplit" @if (count($invoice->receipt) == 0) style="display: none;" @endif>
                        <div class="p-2">
                            <label class="h5 mb-2 d-block">เลือกรายการจากใบแจ้งหนี้</label>
                            <div class="d-flex flex-wrap gap-4 mb-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-payment-checkbox" type="checkbox" value="installment_payment" id="installment_payment" checked>
                                    <label class="form-check-label" for="installment_payment">ระบุยอด</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-payment-checkbox list-payment-check-box" type="checkbox" value="payment_rent_room_array" id="payment_rent_room_array">
                                    <label class="form-check-label" for="payment_rent_room_array">ค่าเช่าห้อง</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-payment-checkbox list-payment-check-box" type="checkbox" value="payment_meter_array" id="payment_meter_array">
                                    <label class="form-check-label" for="payment_meter_array">ค่าน้ำ-ค่าไฟฟ้า</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-payment-checkbox list-payment-check-box" type="checkbox" value="payment_parking_fee_array" id="payment_parking_fee_array">
                                    <label class="form-check-label" for="payment_parking_fee_array">ค่าที่จอดรถ</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input bill-list-payment-checkbox list-payment-check-box" type="checkbox" value="payment_other_array" id="payment_other_array">
                                    <label class="form-check-label" for="payment_other_array">อื่น ๆ</label>
                                </div>
                            </div>
                        </div>

                        <div id="div-form-payment-rent-bill">
                            <table class="table table-bordered" id="discount-table2">
                                <thead>
                                    <tr>
                                        <th>รายการ</th>
                                        <th width="35%">จำนวนเงิน (บาท)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($fine_price > 0)
                                        <input type="hidden" name="fine_paid_at" value="1">
                                        <tr>
                                            <td style="display: flex; align-items: center;">
                                                ค่าปรับ เกินชำระ
                                                {{ date_diff(date_create(date('Y-m', strtotime($invoice->created_at)).'-'.str_pad($invoice->room_for_rent->room->start_fine_day, 2, '0', STR_PAD_LEFT)), date_create(date('Y-m-d')))->days }}
                                                วัน
                                                <input type="hidden" name="payment_list[title][]"
                                                    value="ค่าปรับ เกินชำระ {{ date_diff(date_create(date('Y-m', strtotime($invoice->created_at)).'-'.str_pad($invoice->room_for_rent->room->start_fine_day, 2, '0', STR_PAD_LEFT)), date_create(date('Y-m-d')))->days }} วัน">
                                            </td>
                                            <td class="text-end">
                                                {{ number_format($fine_price) }}
                                                <input type="hidden" name="payment_list[price][]" class="calculate_1_room" value="{{ $fine_price }}">
                                                <input type="hidden" name="payment_list[discount][]" value="0">
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td>
                                            <input name="payment_list[title][]" type="text" class="form-control payment_list_title" value="แบ่งจ่ายค่าห้อง {{ $invoice->room_for_rent->room->name }}" placeholder="หัวข้อรายการ">
                                        </td>
                                        <td class="text-end">
                                            <input type="number" name="payment_list[price][]" class="form-control calculate_1_room" value="{{ $invoice->total_amount - $receipt_total_amount - $fine_price }}" placeholder="จำนวนเงิน" max="" oninput="calculate_1_room_price()">
                                            <input type="hidden" name="payment_list[discount][]" value="0">
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>รวม</th>
                                        <th class="text-end mb-0 fw-bold total_1-room-price">0</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="col-sm-11 mt-3 mb-3">
                            <label>หมายเหตุ</label>
                            <input name="remark" type="text" class="form-control" placeholder="หมายเหตุ" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3 pb-4" style="border: 1px solid #dbdade;padding: 15px 2px;">
            <div class="d-flex">
                <div class="flex-grow-1 ms-3 g-3 row">
                    <b class="text-black">ช่องทางการชำระเงิน</b> <br>
                    <div class="col-sm-11">
                        <input name="payment_channel" class="form-check-input" type="radio" id="defaultRadio1" value="1" checked onclick="togglePaymentFields()">
                        <label class="form-check-label" for="defaultRadio1"> เงินสด </label>
                    </div>

                    <div id="paymentDetails2">
                        <div class="col-sm-6 mb-2">
                            <label for="payment_date">วันที่ชำระเงิน</label>
                            <input type="text" name="payment_date" class="form-control" placeholder="" id="payment_date" required autocomplete="off" value="{{ date('d/m/Y') }}" />
                        </div>
                    </div>
                    <div class="col-sm-11">
                        <input name="payment_channel" class="form-check-input" type="radio" id="defaultRadio2" value="2" onclick="togglePaymentFields()">
                        <label class="form-check-label" for="defaultRadio2"> โอนเงิน </label>
                    </div>

                    <!-- แสดงเมื่อเลือก โอนเงิน -->
                    <div id="paymentDetails" style="display:none;">
                        <div class="col-sm-6 mb-2">
                            <label>เลือกบัญชีธนาคาร</label>
                            <select class="select2 form-select mb-2" name="ref_bank_id" id="exampleFormControlSelect1">
                                @foreach ($bank as $r_bank)
                                    <option value="{{ $r_bank->id }}">{{ $r_bank->bank.' '.$r_bank->bank_account_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-3 mb-2">
                            <label for="transfer_time">เวลาโอนเงิน</label><span class="text-danger"> *</span>
                            <input type="time" name="transfer_time" class="form-control" placeholder="" id="transfer_time" autocomplete="off" required/>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <label for="payment_date2">วันที่โอนเงิน</label><span class="text-danger"> *</span>
                            <input type="text" name="payment_date2" class="form-control" placeholder="" id="payment_date2" autocomplete="off" value="{{ date('d/m/Y') }}" required/>
                        </div>
                        <div class="col-sm-10 mt-3">
                            <label for="paymentReceipt">แนบหลักฐานการโอน</label>
                            <input name="evidence_of_money_transfer" type="file" class="form-control mb-2" id="paymentReceipt" accept="image/*">
                            <div class="preview-container">
                                <img id="preview1" src="" alt="Preview 1" style="display: none; width:30%">
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-11 mt-2">
                        @if (count($invoice->receipt) == 0)
                            <b id="totalpayfull">ยอดชำระเงินทั้งหมด&nbsp; <span class="total-price">{{ number_format($invoice->total_amount - $receipt_total_amount) }}</span> &nbsp;บาท</b>
                        @endif
                        <b id="totalsplit" @if (count($invoice->receipt) == 0) style="display: none" @endif>ยอดชำระเงินทั้งหมด&nbsp; <span class="total_1-room-price">0</span> &nbsp;บาท</b>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="text-center text-danger">ยอดค้างชำระเงินทั้งหมด&nbsp; <span>{{ number_format($invoice->total_amount - $receipt_total_amount) }}</span> &nbsp;บาท</h4>

        <div class="modal-footer d-flex justify-content-end rounded-0">
            <button class="btn btn-info" type="submit" id="submit_payment">
                <span>
                    <i class="ti-md ti ti-report-money"></i>
                    <b class="dam">ชำระ</b>
                </span>
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    // หา element เฉพาะในฟอร์มชำระบิลนี้ — หน้าผังห้องมีฟอร์มอื่น (สัญญาเช่า/ย้ายออก/มัดจำ) ที่ใช้ id ซ้ำกัน
    function bpf(selector) {
        const root = document.getElementById('bill-payment-form');
        return selector ? root.querySelector(selector) : root;
    }

    // โหลดรายการแบ่งจ่ายตาม checkbox ที่เลือก (ใช้ endpoint เดียวกับหน้าบิล)
    function payPaymentMultipleRentBills() {
        let list = [];
        $('#bill-payment-form .bill-list-payment-checkbox:checked').each(function() {
            list.push($(this).val());
        });
        $.ajax({
            type: "GET",
            url: "{{ $page_url }}/get-list-payment-by-id",
            data: { invoice_id: {{ $invoice->id }}, list: list },
            success: function(data) {
                $('#bill-payment-form #div-form-payment-rent-bill').html(data);
            }
        });
    }

    // ระบุยอด (installment) กับรายการอื่น เลือกได้อย่างใดอย่างหนึ่ง
    bpf('#installment_payment').addEventListener("change", function () {
        if (this.checked) {
            document.querySelectorAll('#bill-payment-form .list-payment-check-box').forEach(ch => ch.checked = false);
        }
        payPaymentMultipleRentBills();
    });
    document.querySelectorAll('#bill-payment-form .list-payment-check-box').forEach(ch => {
        ch.addEventListener("change", function () {
            if (this.checked) {
                bpf('#installment_payment').checked = false;
            }
            payPaymentMultipleRentBills();
        });
    });

    function calculate_1_room_price() {
        const inputs = document.querySelectorAll('#bill-payment-form .calculate_1_room');
        let total = 0;
        inputs.forEach(input => {
            let value = input.value.replace(/,/g, '');
            if (value.trim() !== "" && !isNaN(value)) {
                if (input.classList.contains('discount_price_2')) {
                    total -= parseFloat(value.replace(/[^0-9.-]+/g, ""));
                } else {
                    total += parseFloat(value);
                }
            }
        });
        if (total > 0 || bpf('#payfull').checked) {
            $('#bill-payment-form #submit_payment').prop('disabled', false);
        } else {
            $('#bill-payment-form #submit_payment').prop('disabled', true);
        }
        $('#bill-payment-form .total_1-room-price').html(total.toLocaleString());
        $('#bill-payment-form .total_1-room-price').val(total);
    }

    function calculatePrice_2() {
        const inputs = document.querySelectorAll('#bill-payment-form .calculate_1_room');
        let total = 0;
        inputs.forEach(input => {
            let value = input.value.replace(/,/g, '');
            if (value.trim() !== "" && !isNaN(value)) {
                if (input.classList.contains('discount_price')) {
                    total -= parseFloat(value.replace(/[^0-9.-]+/g, ""));
                } else {
                    total += parseFloat(value);
                }
            }
        });
        if (total > 0 || bpf('#payfull').checked) {
            $('#bill-payment-form #submit_payment').prop('disabled', false);
        } else {
            $('#bill-payment-form #submit_payment').prop('disabled', true);
        }
        $('#bill-payment-form .total_1-room-price').html(total.toLocaleString());
    }

    bpf('#checksplit').addEventListener('change', function() {
        calculatePrice_2();
        bpf('#divsplit').style.display = this.checked ? 'block' : 'none';
        bpf('#totalsplit').style.display = this.checked ? 'block' : 'none';
        if (bpf('#totalpayfull')) bpf('#totalpayfull').style.display = this.checked ? 'none' : 'block';
        $('#bill-payment-form .payment_list_title').attr('required', true);
    });
    bpf('#payfull').addEventListener('change', function() {
        bpf('#divsplit').style.display = this.checked ? 'none' : 'block';
        bpf('#totalsplit').style.display = this.checked ? 'none' : 'block';
        if (bpf('#totalpayfull')) bpf('#totalpayfull').style.display = this.checked ? 'block' : 'none';
        $('#bill-payment-form .payment_list_title').removeAttr('required');
        if (this.checked) $('#bill-payment-form #submit_payment').prop('disabled', false);
    });

    function togglePaymentFields() {
        const paymentChannel = document.querySelector('#payment_bill input[name="payment_channel"]:checked').value;
        const paymentDetails = bpf('#paymentDetails');
        const paymentDetails2 = bpf('#paymentDetails2');
        if (paymentChannel == '2') {
            paymentDetails.style.display = 'block';
            paymentDetails2.style.display = 'none';
            $('#bill-payment-form #exampleFormControlSelect1').attr('required', true);
            $('#bill-payment-form #transfer_time').attr('required', true);
            $('#bill-payment-form #payment_date2').attr('required', true);
        } else {
            paymentDetails.style.display = 'none';
            paymentDetails2.style.display = 'block';
            $('#bill-payment-form #exampleFormControlSelect1').removeAttr('required');
            $('#bill-payment-form #transfer_time').removeAttr('required');
            $('#bill-payment-form #payment_date2').removeAttr('required');
        }
    }
    function billPaymentFileInput() {
        const fileInput = bpf('#paymentReceipt');
        const previewImage = bpf('#preview1');
        fileInput.addEventListener('change', function () {
            const file = fileInput.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                previewImage.style.display = 'none';
            }
        });
    }

    flatpickr('#bill-payment-form #payment_date', { dateFormat: 'd/m/Y', defaultDate: 'today', allowInput: true });
    flatpickr('#bill-payment-form #payment_date2', { dateFormat: 'd/m/Y', defaultDate: 'today', allowInput: true });
    billPaymentFileInput();
    togglePaymentFields();
    payPaymentMultipleRentBills();

    // เปิด/ปิดฟอร์มชำระบิล
    function openBillPayment() {
        const el = bpf('');
        el.style.display = (el.style.display === 'none') ? 'block' : 'none';
        if (el.style.display === 'block') el.scrollIntoView({ behavior: 'smooth' });
    }

    $('#payment_bill').on('submit', function(event) {
        event.preventDefault();
        if (!this.checkValidity()) {
            this.reportValidity();
            return;
        }
        // ตรวจสอบยอดชำระรวม ต้องมากกว่า 0
        let payTotal;
        if (bpf('#checksplit').checked) {
            payTotal = 0;
            document.querySelectorAll('#payment_bill .calculate_1_room').forEach(input => {
                let value = input.value.replace(/,/g, '');
                if (value.trim() !== "" && !isNaN(value)) {
                    if (input.classList.contains('discount_price') || input.classList.contains('discount_price_2')) {
                        payTotal -= parseFloat(value.replace(/[^0-9.-]+/g, ""));
                    } else {
                        payTotal += parseFloat(value);
                    }
                }
            });
        } else {
            payTotal = {{ $invoice->total_amount - $receipt_total_amount }};
        }
        if (payTotal <= 0) {
            Swal.fire({ title: 'โปรดตรวจสอบยอดชำระ', icon: 'warning' });
            return;
        }
        Swal.fire({
            title: 'ยืนยันการชำระเงิน?',
            text: 'คุณต้องการ ชำระเงิน หรือไม่?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'ตกลง',
            cancelButtonText: 'ยกเลิก',
            showDenyButton: false,
            didOpen: () => { Swal.getConfirmButton().focus(); }
        }).then((result) => {
            if (result.isConfirmed) {
                var formData = new FormData($('#payment_bill')[0]);
                $.ajax({
                    url: '{{ $page_url }}/payment_bill',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response == true) {
                            Swal.fire('ชำระเงินเรียบร้อยแล้ว', '', 'success').then(() => {
                                get_bill($('#select2month').val()); // โหลดรายการบิลของเดือนที่เลือกใหม่
                            });
                        } else {
                            Swal.fire('ชำระเงินไม่สำเร็จ', 'กรุณาลองใหม่อีกครั้ง', 'error');
                        }
                    },
                    error: function (xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let messages = '';
                            $.each(xhr.responseJSON.errors, function (key, value) { messages += value + '<br>'; });
                            Swal.fire({ title: 'เกิดข้อผิดพลาด', html: messages, icon: 'error' });
                        } else {
                            Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                            console.error('เกิดข้อผิดพลาด:', xhr);
                        }
                    }
                });
            }
        });
    });
</script>
