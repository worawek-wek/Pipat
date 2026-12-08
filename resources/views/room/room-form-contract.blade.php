        {{-- อันนี้แหละ หน้า สัญญาเช่า -> Form ทำสัญญา --}}
        {{-- อันนี้แหละ หน้า สัญญาเช่า -> Form ทำสัญญา --}}
        {{-- อันนี้แหละ หน้า สัญญาเช่า -> Form ทำสัญญา --}}
        {{-- jQuery โหลดจาก parent แล้ว ห้าม include ซ้ำเพราะจะ reset global ajax handlers --}}
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <style>
            .flatpickr-wrapper{
                display:block !important; /* block = ช่องวันที่ลงบรรทัดใหม่ใต้ label และกว้างเต็ม (important กัน flatpickr.css ที่โหลดทีหลังทับเป็น inline-block) */
                width:100%;
            }
        </style>
        @if (@$check_in)
        <input type="hidden" name="room_id" value="{{ $room->id }}">
            <div class="col-sm-2">
                <label for="exampleFormControlSelect1" class="form-label">คำนำหน้า</label>
                <select name="prefix" class="form-select" id="exampleFormControlSelect1"
                    aria-label="Default select example">
                    <option value="บริษัท" selected>บริษัท</option>
                    <option value="นาย">นาย</option>
                    <option value="นางสาว">นางสาว</option>
                    <option value="นาง">นาง</option>
                </select>
            </div>
            <div class="col-sm-5">
                <label for="exampleFormControlInput1" class="form-label">ชื่อจริง</label> <span class="text-danger">*</span>
                <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="" value="" required/>
            </div>
            <div class="col-sm-5">
                <label for="exampleFormControlInput2" class="form-label">นามสกุล</label> <span class="text-danger">*</span>
                <input type="text" name="surname" class="form-control" id="exampleFormControlInput2" placeholder="" value="" />
            </div>
        @else
            <div class="col-sm-5">
                <label for="exampleFormControlInput1" class="form-label">ชื่อผู้เข้าพัก</label>
                <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="" value="{{ @$contract->full_name }}" />
            </div>
        @endif
        
        <div class="col-sm-7">
            <label for="exampleFormControlInput2" class="form-label">ที่อยู่ผู้เข้าพัก</label>
            <input type="text" name="address" class="form-control" id="exampleFormControlInput2" placeholder="" value="{{ @$address }}" />
        </div>
        <div class="col-sm-6">
            <label for="exampleFormControlInput3" class="form-label">เบอร์โทรผู้เข้าพัก</label> <span class="text-danger">*</span>
            <input type="text" name="phone" class="form-control" id="exampleFormControlInput3" value="{{ @$contract->phone }}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);" required />
        </div>
        <div class="col-sm-6">
            <label for="exampleFormControlInput4" class="form-label">หมายเลขบัตรประชาชนผู้เข้าพัก</label> <span class="text-danger">*</span>
            <input type="text" name="id_card_number" class="form-control" id="exampleFormControlInput4" placeholder="" value="{{ @$contract->id_card_number }}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,13);" required/>
        </div>
        <div class="col-sm-6">
            <label for="contract_date" class="form-label">วันที่ทำสัญญา</label> <span class="text-danger">*</span>
            <input type="text" name="contract_date" class="form-control" placeholder="" id="contract_date" required autocomplete="off" value="{{ @$contract->contract_date != null ? date('d/m/Y', strtotime($contract->contract_date)) : (@$contract->date_stay != null ? date('d/m/Y', strtotime($contract->date_stay)) : date('d/m/Y')); }}"/>
        </div>
        <div class="col-sm-6">
            <label class="form-label">ระยะเวลาสัญญา(เดือน)</label> <span class="text-danger">*</span>
            <input type="number" name="period" class="form-control" placeholder="" value="{{ @$contract->period }}" required id="period"/>
        </div>
        <div class="col-sm-6">
            <label for="contract_date_to" class="form-label">วันที่สิ้นสุดสัญญา </label> <span class="text-danger">*</span>
            <input type="text" name="contract_date_to" class="form-control" placeholder="" id="contract_date_to" required autocomplete="off" value=""/>
        </div>
        <div></div>
        @php
            $is_new_contract = @$room->status != 2;
            // แก้ไขสัญญา: แสดงช่องเงินประกันเมื่อยังไม่มีบิลค่าประกัน หรือ บิลยังไม่มีการชำระ (ใบเสร็จถูกยกเลิกหมดแล้ว)
            $show_deposit = $is_new_contract || !empty($can_edit_deposit);
            $deposit_required = $is_new_contract || !empty($deposit_bill);

            $deposit_rows = [];
            if (!$is_new_contract && !empty($deposit_bill)) {
                foreach ($deposit_bill->payment_list->where('discount', 0) as $d_item) {
                    $deposit_rows[] = ['title' => $d_item->title, 'price' => (float) $d_item->price];
                }
            }
            if (count($deposit_rows) == 0) {
                $deposit_rows[] = ['title' => 'เงินประกันห้อง', 'price' => (!$is_new_contract && @$contract->security_deposit > 0) ? (float) $contract->security_deposit : ''];
            }
            // ค่าคีย์การ์ด = ช่องคงที่ (ไม่บังคับ) มีให้เสมอทั้งสัญญาใหม่และแก้ไขสัญญา — บิลมีรายการนี้อยู่แล้วใช้ยอดเดิม, ไม่มีให้ช่องว่าง
            // (ว่าง/0 ไม่สร้างรายการในบิล ทั้ง insert_contract และ update_contract)
            $keycard_title = 'ค่าคีย์การ์ด';
            $has_keycard = false;
            foreach ($deposit_rows as $i => $d_row) {
                if ($i > 0 && $d_row['title'] === $keycard_title) {
                    $deposit_rows[$i]['fixed'] = true;
                    $has_keycard = true;
                }
            }
            if (!$has_keycard) {
                array_splice($deposit_rows, 1, 0, [['title' => $keycard_title, 'price' => '', 'fixed' => true]]);
            }
        @endphp
        @if ($is_new_contract)
        <table class="table table-detail table-bordered" id="discount-table">
            <tbody>
                {{-- แสดงค่าเช่าแยกแถวตาม setting ค่าเช่าห้อง (ค่าเช่าห้อง / เฟอร์นิเจอร์ / แอร์)
                     เฟอร์นิเจอร์/แอร์ ติ๊กเลือกได้ว่าจะเอาในบิลไหม (default ทุกเดือนของผู้เช่ารายนี้) ค่าเช่าห้องเอาเสมอ --}}
                <tr>
                    <td>ค่าเช่าห้อง (บาท/เดือน)</td>
                    <td class="text-end" width="18%">
                        {{ number_format($room->rent) }}
                        <input type="hidden" id="room-rent" data-base="{{ (float) $room->rent }}" value="{{ $room->rent+$room->furniture_rental+$room->air_rental }}">
                    </td>
                </tr>
                @include('room/partials/rent-item-rows', ['contract_key' => 1])
        
                <tr>
                    <td class="align-top">
                        <div class="row js-sd-list-service">
                            <div class="col-sm-12">
                                <label class="form-label" style="margin-bottom: 12px;">ค่าบริการ</label>
                            </div>
                            @foreach ($service as $ser)
                                <div class="col-sm-12">
                                    <input 
                                        name="ref_service_id[]"
                                        type="checkbox" 
                                        class="form-check-input mb-3" 
                                        id="service_checkbox_{{ $ser->id }}" 
                                        value="{{ $ser->id }}" 
                                        @if (in_array($ser->id, $room_has_service)) checked @endif
                                        oninput="calculateTotal()"
                                    >
                                    <label class="custom-option-header" for="service_checkbox_{{ $ser->id }}">
                                        <span class="h6 mb-0">&nbsp;{{ $ser->name }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="quickAddServiceDiscount('service', this)">
                            <i class="ti ti-plus me-1"></i> เพิ่มค่าบริการ
                        </button>
                    </td>

                    <td class="text-end js-sd-prices-service">
                        <label class="form-label"> &nbsp; </label>
                            @foreach ($service as $ser2)
                                {{-- <div class="col-sm-12"> --}}

                                    <input 
                                        name="service_price[{{$ser2->id}}]"
                                        type="number" 
                                        class="form-control text-end" 
                                        id="service_price_{{ $ser2->id }}" 
                                        value="{{ number_format($ser2->price) }}" 
                                        oninput="calculateTotal()"
                                    >
                                {{-- </div> --}}
                            @endforeach
                    </td>
                </tr>
                <tr>
                    <td class="align-top">
                        <div class="row js-sd-list-discount">
                            <div class="col-sm-12">
                                <label class="form-label" style="margin-bottom: 12px;">ส่วนลด</label>
                            </div>
                            @foreach ($discount as $dis)
                                <div class="col-sm-12">
                                    <input 
                                        name="ref_discount_id[]"
                                        type="checkbox" 
                                        class="form-check-input mb-3" 
                                        id="discount_checkbox_{{ $dis->id }}" 
                                        value="{{ $dis->id }}" 
                                        @if (in_array($dis->id, $room_has_discount)) checked @endif
                                        oninput="calculateTotal()"
                                    >
                                    <label class="custom-option-header" for="discount_checkbox_{{ $dis->id }}">
                                        <span class="h6 mb-0">&nbsp;{{ $dis->name }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="quickAddServiceDiscount('discount', this)">
                            <i class="ti ti-plus me-1"></i> เพิ่มส่วนลด
                        </button>
                    </td>

                    <td class="text-end js-sd-prices-discount">
                        <label class="form-label"> &nbsp; </label>
                            @foreach ($discount as $dis2)
                                {{-- <div class="col-sm-12"> --}}

                                    <input 
                                        name="discount_price[{{$dis2->id}}]"
                                        type="number" 
                                        class="form-control text-end" 
                                        id="discount_price_{{ $dis2->id }}" 
                                        value="{{ number_format($dis2->price) }}" 
                                        oninput="calculateTotal()"
                                    >
                                {{-- </div> --}}
                            @endforeach
                    </td>
                </tr>
            <tfoot>
                <tr>
                    <th>รวม</th>
                    <th class="text-end fw-bold" id="total-price">0</th>
                </tr>
            </tfoot>
        </table>
        @include('room/partials/service-discount-quick-add')
        <div></div>
        <div></div>
        {{-- <div class="col-sm-6">
            <label for="security_deposit" class="form-label">เงินประกันห้อง(บาท)</label>
            <input type="text" name="contract[1][security_deposit]" class="form-control" id="security_deposit" placeholder="" value="" required/>
        </div> --}}
        @endif
        @if (!$is_new_contract && isset($can_edit_deposit) && !$can_edit_deposit)
            <div class="col-sm-12">
                <small class="text-muted">บิลค่าประกัน {{ @$deposit_bill->invoice_number }} มีการชำระแล้ว หากต้องการแก้ไขยอดเงินประกัน ต้องยกเลิกใบเสร็จเงินประกันทั้งหมดก่อน</small>
            </div>
        @endif
        @if ($show_deposit)
        @if (!$is_new_contract)
            <div class="col-sm-12">
                <small class="text-muted">
                    @if (!empty($deposit_bill))
                        แก้ไขบิลค่าประกัน {{ $deposit_bill->invoice_number }} (ยังไม่มีการชำระ)
                    @else
                        ยังไม่มีบิลค่าประกัน — กรอกยอดเงินประกันเพื่อสร้างบิล
                    @endif
                </small>
            </div>
        @endif
        <div class="row" id="deposit-list">
            @foreach ($deposit_rows as $d_key => $d_row)
                @if ($d_key == 0 || !empty($d_row['fixed']))
                    @php $d_required = $d_key == 0 && $deposit_required; // ช่องคงที่อื่น (ค่าคีย์การ์ด) ไม่บังคับ @endphp
                    <div class="col-md-12 deposit-item mb-2">
                        <input type="hidden" name="contract[1][deposit][{{ $d_key }}][title]" class="form-control" required value="{{ $d_row['title'] }}" />
                        <div class="col-md-12">
                            <label class="form-label">{{ $d_row['title'] }} (บาท)</label> @if ($d_required)<span class="text-danger">*</span>@endif
                            <input type="number" name="contract[1][deposit][{{ $d_key }}][security_deposit]" class="form-control" placeholder="{{ $d_row['title'] }} (บาท)" value="{{ $d_row['price'] }}" @if ($d_required) required @endif />
                        </div>
                    </div>
                @else
                    <div class="col-md-12 deposit-item mb-2">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">ชื่อรายการ</label>
                                <input type="text" name="contract[1][deposit][{{ $d_key }}][title]" class="form-control" value="{{ $d_row['title'] }}" required />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">จำนวนเงิน (บาท)</label>
                                <input type="number" name="contract[1][deposit][{{ $d_key }}][security_deposit]" class="form-control" value="{{ $d_row['price'] }}" required />
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-sm remove-expense">
                                    ลบ
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
            <!-- ปุ่มเพิ่มรายการ -->
        <div class="col-sm-12 text-end mb-3">
            <button type="button" id="add_expenses" class="btn btn-sm btn-warning">
                <i class="ti ti-plus"></i> เพิ่มรายการอื่น
            </button>
        </div>
        <div></div>
{{-- jQuery โหลดจาก parent แล้ว ห้าม include ซ้ำ --}}
<script>
  $(document).ready(function () {
    let depositIndex = {{ count($deposit_rows) }};

    // กดเพิ่มรายการใหม่
    $('#add_expenses').on('click', function () {
      const html = `
        <div class="col-md-12 deposit-item mb-2">
          <div class="row">
            <div class="col-md-6">
              <label class="form-label">ชื่อรายการ</label>
              <input type="text" name="contract[1][deposit][${depositIndex}][title]" class="form-control" placeholder="เช่น เงินประกันคีย์การ์ด" required />
            </div>
            <div class="col-md-4">
              <label class="form-label">จำนวนเงิน (บาท)</label>
              <input type="number" name="contract[1][deposit][${depositIndex}][security_deposit]" class="form-control" required />
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <button type="button" class="btn btn-danger btn-sm remove-expense">
                ลบ
              </button>
            </div>
          </div>
        </div>
      `;
      $('#deposit-list').append(html);
      depositIndex++;
    });

    // กดลบ
    $('#deposit-list').on('click', '.remove-expense', function () {
      $(this).closest('.deposit-item').remove();
    });
  });
</script>
        @endif
        @if ($is_new_contract)

        <!-- Container where new items will be appended -->
        <div id="expenses-list"></div>

        <!-- Template for the new expense item (hidden by default) -->
        <div id="new-expense-template" style="display: none;">
            <div class="expense-row d-flex mb-2">
                <div class="col-sm-2">
                    <button
                        class="btn btn-sm buttons-collection btn-danger waves-effect waves-light me-2 remove-expense"
                        tabindex="0" aria-controls="DataTables_Table_0"
                        type="button" aria-haspopup="dialog"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-subtract"></i> ลบรายการ
                        </span>
                    </button>
                </div>
                <div class="col-sm-4 text-end me-2 d-flex align-items-center">
                    <input type="text" class="form-control" placeholder="รายละเอียด" />
                </div>
                <div class="col-sm-3 text-end me-2 d-flex align-items-center">
                    <input type="number" class="form-control" placeholder="จำนวนเงิน(บาท)" />
                </div>
                
            </div>
        </div>

        <div class="col-sm-6">
            <label for="deduction_booking_amount" class="form-label">ยอดยกจากค่าจองห้อง(บาท)</label>
            <input type="text" name="contract[1][deduction_booking_amount]" class="form-control" id="deduction_booking_amount" placeholder="" value="{{ @$contract->deposit }}" />
        </div>
        <div class="col-sm-6">
            <label for="deduction_booking_date" class="form-label">หักค่าจองห้องเมื่อวันที่</label>
            <input type="text" name="contract[1][deduction_booking_date]" class="form-control" id="deduction_booking_date" placeholder="" autocomplete="off" value="{{ @$contract->payment_received_date != null ? date('d/m/Y', strtotime($contract->payment_received_date)) : ''; }}"/>
        </div>
        <div class="col-sm-6">
            <label for="receipt_no" class="form-label">อ้างอิงจากใบเสร็จค่าจองเลขที่</label>
            <input type="text" name="contract[1][receipt_no]" class="form-control" id="receipt_no" placeholder="" value="{{ @$receipt->receipt_number }}"/>
        </div>
        @endif

        <div></div>
        <div class="col-sm-6">
            <label for="water_meter_start_living" class="form-label">เลขมิเตอร์น้ำประปา(เข้าพัก)</label> <span class="text-danger">*</span>
            <input type="text" name="contract[1][water_meter_start_living]" class="form-control" id="water_meter_start_living" placeholder="" value="{{ isset($contract->water_meter_start_living) ? (int) $contract->water_meter_start_living : (int) @$meter->water_unit }}" min="0" />
        </div>
        <div class="col-sm-6">
            <label for="electricity_meter_start_living" class="form-label">เลขมิเตอร์ค่าไฟ(เข้าพัก)</label> <span class="text-danger">*</span>
            <input type="text" name="contract[1][electricity_meter_start_living]" class="form-control" id="electricity_meter_start_living" placeholder="" required readonly style="background-color:#efeef0;color:#6f6b7d;cursor:not-allowed;" value="{{ isset($contract->electricity_meter_start_living) ? (int) $contract->electricity_meter_start_living : (int) @$meter->electricity_unit }}" min="0" />
        </div>
        <div class="col-sm-12">
            <label for="" class="form-label">หมายเหตุ</label>
            <textarea name="remark" class="form-control">{{ @$contract->contract_remark }}</textarea>
        </div>

        {{-- ชำระค่าประกันพร้อมทำสัญญา (แบบเดียวกับหน้าเข้าพัก) — insert_contract ออกใบเสร็จให้เมื่อมี payment_channel --}}
        @if ($is_new_contract && Gate::allows('permission', \App\Models\Permission::DEPOSIT_PAYMENT))
        <div class="col-sm-12" id="ct_payment_box">
            <div class="mt-2" style="border: 1px solid #dbdbdb;border-radius: 5px;">
                <h5 class="border-bottom p-2" style="background-color: rgb(255, 248, 237);">
                    <i class="tf-icons ti ti-device-ipad-dollar text-main" style="font-size: 25px;vertical-align: baseline;"></i>
                    รายละเอียดการชำระเงิน
                </h5>
                <div class="px-4 pt-2 pb-3">
                    <b class="text-black d-block mb-2">การชำระค่าประกัน</b>
                    <div class="form-check form-check-inline me-5">
                        <input name="ct_pay_status" class="form-check-input ct_pay_status" type="radio" id="ct_pay_status_1" value="1" checked>
                        <label class="form-check-label" for="ct_pay_status_1">ชำระค่าประกันเลย</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input name="ct_pay_status" class="form-check-input ct_pay_status" type="radio" id="ct_pay_status_2" value="2">
                        <label class="form-check-label" for="ct_pay_status_2">ยังไม่ชำระ</label>
                    </div>
                </div>
                <div class="px-4 pb-4" id="ctPaymentSection">
                    <div class="mt-2">
                        <b class="text-black d-block mb-2">รูปแบบการชำระเงิน</b>
                        <div class="form-check form-check-inline me-5">
                            <input name="payment_format" class="form-check-input ct_payment_format" type="radio" id="ct_payFull" value="1" checked>
                            <label class="form-check-label" for="ct_payFull">จ่ายเต็มจำนวน</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input name="payment_format" class="form-check-input ct_payment_format" type="radio" id="ct_paySplit" value="2">
                            <label class="form-check-label" for="ct_paySplit">แบ่งจ่าย</label>
                        </div>
                    </div>
                    <!-- แสดงเมื่อเลือก แบ่งจ่าย -->
                    <div class="col-sm-6 mt-3" id="ctSplitSection" style="display:none;">
                        <label for="ct_pay_amount" class="form-label">ยอดที่ชำระครั้งนี้ (บาท) <span class="text-danger">*</span></label>
                        <input type="number" name="pay_amount" class="form-control" id="ct_pay_amount" min="1" step="any" autocomplete="off"/>
                        <div class="form-text">ยอดที่เหลือไปชำระต่อได้ที่แท็บสัญญาเช่า (แก้ไขการชำระเงิน)</div>
                    </div>

                    <div class="mt-4">
                        <b class="text-black d-block mb-2">วิธีการชำระเงิน</b>
                        <div class="form-check form-check-inline me-5">
                            <input name="payment_channel" class="form-check-input ct_payment_channel" type="radio" id="ct_payByCash" value="1" checked>
                            <label class="form-check-label" for="ct_payByCash">เงินสด</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input name="payment_channel" class="form-check-input ct_payment_channel" type="radio" id="ct_payByTransfer" value="2">
                            <label class="form-check-label" for="ct_payByTransfer">โอนเงิน</label>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-sm-6">
                            <label for="ct_payment_date" class="form-label"><span id="ct_payment_date_label">วันที่ชำระเงิน</span> <span class="text-danger">*</span></label>
                            <input type="text" name="payment_date" class="form-control" id="ct_payment_date" autocomplete="off" value="{{ date('d/m/Y') }}" required/>
                        </div>
                    </div>
                    <!-- แสดงเมื่อเลือก โอนเงิน -->
                    <div class="row g-3 mt-0" id="ctTransferSection" style="display:none;">
                        <div class="col-sm-6">
                            <label for="ct_ref_bank_id" class="form-label">เลือกบัญชีธนาคาร <span class="text-danger">*</span></label>
                            <select class="form-select" name="ref_bank_id" id="ct_ref_bank_id">
                                @foreach (($bank ?? []) as $r_bank)
                                    <option value="{{ $r_bank->id }}">{{ $r_bank->bank.' '.$r_bank->bank_account_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label for="ct_transfer_time" class="form-label">เวลาโอนเงิน <span class="text-danger">*</span></label>
                            <input type="time" name="transfer_time" class="form-control" id="ct_transfer_time" autocomplete="off"/>
                        </div>
                        <div class="col-sm-9">
                            <label for="ct_evidence_of_money_transfer" class="form-label">แนบหลักฐานการโอน</label>
                            <input type="file" name="evidence_of_money_transfer" class="form-control" id="ct_evidence_of_money_transfer" accept="image/*">
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-center">
                        <div id="ctBookingSummary" class="mb-1" style="display:none;">
                            ค่าประกัน <b id="ct_deposit_gross">0</b> บาท &nbsp;−&nbsp; หักค่าจอง <b id="ct_booking_deduct">0</b> บาท
                        </div>
                        <h5 class="text-danger mb-1">ยอดชำระค่าประกันทั้งหมด&nbsp; <span id="ct_deposit_total">0</span> &nbsp;บาท</h5>
                        <div id="ctSplitSummary" style="display:none;">
                            ชำระครั้งนี้ <b class="text-success" id="ct_split_paid">0</b> บาท
                            &nbsp;|&nbsp; คงค้าง <b class="text-danger" id="ct_split_balance">0</b> บาท
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            // ฟอร์มนี้โหลดผ่าน ajax (view.blade.php edit_contract) → ผูก event กับ element ในฟอร์มนี้ตรง ๆ กัน handler ซ้อนเมื่อโหลดซ้ำ
            (function () {
                const $form = $('#ct_payment_box').closest('form');

                // ยอดชำระ = เงินประกันรวม − ยอดยกจากค่าจอง (insert_contract ใส่เป็นรายการหักในบิลค่าประกัน)
                function ctDepositTotal() {
                    let gross = 0;
                    $form.find('#deposit-list input[name$="[security_deposit]"]').each(function () {
                        gross += parseFloat(this.value) || 0;
                    });
                    const booking = parseFloat($form.find('#deduction_booking_amount').val()) || 0;
                    const total = Math.max(gross - booking, 0);
                    $('#ct_deposit_gross').text(gross.toLocaleString());
                    $('#ct_booking_deduct').text(booking.toLocaleString());
                    $('#ctBookingSummary').toggle(booking > 0);
                    $('#ct_deposit_total').text(total.toLocaleString());

                    const $amount = $('#ct_pay_amount').attr('max', total); // แบ่งจ่ายห้ามเกินยอดสุทธิ
                    const paid = parseFloat($amount.val()) || 0;
                    $('#ct_split_paid').text(paid.toLocaleString());
                    $('#ct_split_balance').text(Math.max(total - paid, 0).toLocaleString());
                }
                // ยังไม่ชำระ = disable ทั้งส่วน ไม่ส่ง payment_channel → ทำสัญญาอย่างเดียว
                function ctTogglePayment() {
                    const payNow = $('.ct_pay_status:checked').val() === '1';
                    const transfer = $('.ct_payment_channel:checked').val() === '2';
                    const split = $('.ct_payment_format:checked').val() === '2';
                    $('#ctPaymentSection').toggle(payNow).find('input, select').prop('disabled', !payNow);
                    $('#ctTransferSection').toggle(transfer).find('input, select').prop('disabled', !payNow || !transfer);
                    $('#ct_ref_bank_id, #ct_transfer_time').prop('required', payNow && transfer);
                    $('#ct_payment_date_label').text(transfer ? 'วันที่โอนเงิน' : 'วันที่ชำระเงิน');
                    $('#ctSplitSection, #ctSplitSummary').toggle(split);
                    $('#ct_pay_amount').prop('disabled', !payNow || !split).prop('required', payNow && split);
                }

                $('.ct_pay_status, .ct_payment_channel, .ct_payment_format').on('change', ctTogglePayment);
                $form.find('#deposit-list').on('input', 'input', ctDepositTotal)
                                           .on('click', '.remove-expense', function () { setTimeout(ctDepositTotal); });
                $form.find('#add_expenses').on('click', function () { setTimeout(ctDepositTotal); });
                $form.find('#deduction_booking_amount').on('input', ctDepositTotal);
                $('#ct_pay_amount').on('input', ctDepositTotal);
                flatpickr('#ct_payment_date', { dateFormat: 'd/m/Y', allowInput: true, static: true, disableMobile: true });
                ctTogglePayment();
                ctDepositTotal();
            })();
        </script>
        @endif

        <!-- JavaScript คำนวณรวม -->
        <script>
            // คำนวณวันที่เริ่มต้นเมื่อเอกสารโหลดเสร็จ
            // setTimeout(() => {
                
            // }, 1000);
            // updateContractDateTo();

        function updateContractDateTo() {
            const contractDate = $('#contract_date').val();
            const periodMonths = parseInt($('#period').val(), 10);

            if (contractDate && periodMonths && !isNaN(periodMonths)) {
                const dateParts = contractDate.split('/');
                const contractDateObject = new Date(dateParts[2], dateParts[1] - 1, dateParts[0]);
                contractDateObject.setMonth(contractDateObject.getMonth() + periodMonths);
                // เซ็ตผ่าน instance ของ flatpickr เพื่อให้ปฏิทิน (เดือนที่เปิด/วันที่เลือก) sync กับค่าในช่อง
                // false = ไม่ trigger onChange เพื่อกันการคำนวณวนกลับ
                if (window.fpContractDateTo) {
                    window.fpContractDateTo.setDate(contractDateObject, false);
                } else {
                    $('#contract_date_to').val(contractDateObject.toLocaleDateString('en-GB'));
                }
            }
        }

        // คำนวณ "ระยะเวลาสัญญา(เดือน)" ย้อนกลับ เมื่อแก้ไขวันที่สิ้นสุดสัญญา
        function updatePeriodFromDates() {
            const contractDate = $('#contract_date').val();
            const contractDateTo = $('#contract_date_to').val();

            if (contractDate && contractDateTo) {
                const s = contractDate.split('/');
                const e = contractDateTo.split('/');
                const start = new Date(s[2], s[1] - 1, s[0]);
                const end = new Date(e[2], e[1] - 1, e[0]);

                if (!isNaN(start.getTime()) && !isNaN(end.getTime())) {
                    let months = (end.getFullYear() - start.getFullYear()) * 12 + (end.getMonth() - start.getMonth());
                    if (end.getDate() < start.getDate()) {
                        months -= 1; // ยังไม่ครบเดือนสุดท้าย
                    }
                    if (months < 0) months = 0;
                    $('#period').val(months);
                }
            }
        }

        // ดึงเลขมิเตอร์ของห้อง ตามเดือน/ปี ของ "วันที่ทำสัญญา" มาใส่ช่องเลขมิเตอร์เข้าพัก
        // เรียกเฉพาะตอนผู้ใช้เปลี่ยนวันที่เอง (ตอนโหลดหน้าใช้ค่าที่บันทึกไว้ในสัญญา)
        function loadMeterByContractMonth() {
            const contractDate = $('#contract_date').val();
            if (!contractDate) return;

            const p = contractDate.split('/');
            if (p.length !== 3 || p[2].length !== 4) return; // ยังพิมพ์ไม่ครบ d/m/Y

            const month = parseInt(p[1], 10);
            const year  = parseInt(p[2], 10);
            if (!month || !year || month < 1 || month > 12) return;

            $.get('{{ url("room/get-meter-by-month/".$room->id) }}', { month: month, year: year })
                .done(function (res) {
                    if (!res || !res.status) return; // ไม่มีข้อมูลมิเตอร์ถึงเดือนนั้น -> คงค่าเดิมไว้
                    $('#water_meter_start_living').val(res.water_unit);
                    $('#electricity_meter_start_living').val(res.electricity_unit);
                });
        }

        function initContractFormScript() {
            $('#contract_date').on('input', updateContractDateTo);
            $('#contract_date').on('change', loadMeterByContractMonth);
            $('#period').on('input', updateContractDateTo);
            $('#contract_date_to').on('input', updatePeriodFromDates);
            updateContractDateTo(); // คำนวณครั้งแรก
        }

        // เรียกตอนโหลดเสร็จ
        $(document).ready(function(){
            initContractFormScript();
        });

        </script>
        
        <script>
            flatpickr('#deduction_booking_date', { dateFormat: 'd/m/Y', allowInput: true, static: true, disableMobile: true });
        </script>
        <script>
            flatpickr('#contract_date', {
                dateFormat: 'd/m/Y',
                allowInput: true,
                static: true,
                disableMobile: true,
                onChange: function() { updateContractDateTo(); loadMeterByContractMonth(); }
            });
            window.fpContractDateTo = flatpickr('#contract_date_to', {
                dateFormat: 'd/m/Y',
                allowInput: true,
                static: true,
                disableMobile: true,
                onChange: function() { updatePeriodFromDates(); }
            });
            // sync วันที่สิ้นสุดผ่าน instance อีกครั้ง เผื่อ updateContractDateTo() ครั้งแรกรันก่อน flatpickr init
            updateContractDateTo();
        </script>
        {{-- <script>
            $('#edit_asset').on('submit', function(event) {

                    event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
                    if(!this.checkValidity()) {
                        // ถ้าฟอร์มไม่ถูกต้อง
                        this.reportValidity();
                        return console.log('ฟอร์มไม่ถูกต้อง');
                    }
                    // return alert(123);
                    Swal.fire({
                        title: 'ยืนยันการดำเนินการ?',
                        text: 'คุณต้องการ แก้ไข ทรัพย์สิน หรือไม่?',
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
                                url: '{{$page_url}}/asset/{{$room->id}}', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                                type: 'POST',
                                data: $(this).serialize(),
                                success: function(response) {
                                    if(response == true){
                                        Swal.fire('แก้ไข ทรัพย์สิน เรียบร้อยแล้ว', '', 'success');
                                        loadData(page);
                                        view('{{$room->id}}');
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
                
        </script> --}}