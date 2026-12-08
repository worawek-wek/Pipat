{{-- jQuery โหลดจาก parent แล้ว ห้าม include ซ้ำเพราะจะ reset global ajax handlers --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<input name="ref_room_id" type="hidden" value="{{ $contract->ref_room_id }}">
<input name="ref_rent_bill_id" type="hidden" value="{{ $rent_bill->id }}">
<input name="ref_contract_id" type="hidden" value="{{ $contract->contract_id }}">
<input name="ref_renter_id" type="hidden" value="{{ $contract->renter_id }}">
<input name="ref_type_id" type="hidden" value="2">
<input name="amount" class="total-price" type="hidden">

<h4 class="text-center text-danger">ยอดค้างชำระเงินทั้งหมด&nbsp; <span class="">
    {{ number_format($receipt_amount) }}
    {{-- {{ number_format($invoice->room_for_rent->room->rent + $invoice->water_amount+$invoice->electricity_amount) }} --}}
    </span> &nbsp;บาท
</h4>

        @php
        $permission_bill_deposit_confirm = \App\Models\PermissionGroupHasUserBranch::where('ref_user_id', Auth::id())->where('ref_branch_id', session('branch_id'))->where('ref_permission_id', 35)->where('status', 0)->first();
        @endphp

{{-- รวมเป็น style เดียว: ถ้าประกาศ style ซ้ำ เบราว์เซอร์จะทิ้งอันหลัง ทำให้การปิดสิทธิ์ไม่มีผล --}}
<div class="mb-3 pb-4" style="border: 1px solid #dbdade;padding: 15px 2px;@if($permission_bill_deposit_confirm) pointer-events: none; opacity: 0.6; cursor: not-allowed;@endif">
    <div class="d-flex">
        <div class="flex-grow-1 ms-3 g-3 row">
            <b class="text-black">รูปแบบการชำระเงิน</b> <br>
                    <div class="col-sm-11">
                        <input name="payment_format" class="form-check-input me-1" type="radio" id="payfull2" value="1" @if (count($receipt_security_deposit) == 0)
                        checked
                        @else
                        disabled
                        @endif 
                        {{-- @if ($contract[0]->payment_format == 2)
                        disabled
                        @endif  --}}
                        >
                        <label class="form-check-label" for="payfull2"> จ่ายเต็มจำนวน </label>
                    </div>
                    <div class="col-sm-11">
                        <input name="payment_format" class="form-check-input me-1" type="radio" id="checksplit2" value="2" @if (count($receipt_security_deposit) > 0)
                        checked
                        @endif> 
                        <label class="form-check-label" for="checksplit2"> แบ่งจ่าย </label>
                    </div>
                    <div class="col-sm-11" id="divsplit2"
                    @if (count($receipt_security_deposit) == 0)
                        style="display: none;"
                    @endif
                    >
                        
                        <div class="mb-3" style="border: 1px solid #dbdade;padding: 15px 2px;">
                            <div class="d-flex">
                                <div class="flex-grow-1 ms-3">
                                <b class="text-black">รายละเอียดหัวบิล</b> <br>
                                    {{ $contract->full_name }} <br>
                                    เลขประจำตัวผู้เสียภาษี {{ $contract->id_card_number }} <br>
                                    โทร {{ $contract->phone }}
                                </div>
                            </div>
                        </div>
                        <table class="table table-detail border-dbdade" id="discount-table22">
                            <thead>
                                <tr>
                                    <th>รายการ</th>
                                    <th width="35%">จำนวนเงิน (บาท)</th>
                                </tr>
                            </thead>
                            <tbody>
                            @php
                                // ยอดหักค่าจอง (ใช้ทั้งงวดแรกและงวดถัดไป เพื่อแสดงในหมายเหตุ)
                                $bookingDeduct = 0;
                                foreach ($rent_bill->payment_list as $bl) {
                                    if ($bl['discount'] == 1 && $bl['title'] === 'หักจากค่าจองห้องพัก') {
                                        $bookingDeduct += $bl['price'];
                                    }
                                }
                            @endphp
                            {{-- แต่ละรายการในบิล "ล็อก" ยอดที่ชำระไปแล้ว (รวมยอดหักค่าจอง) → ช่องกรอกได้ไม่เกินยอดคงเหลือของรายการนั้น
                                 รายการที่ชำระครบแล้วแสดงเป็นข้อมูล ไม่ส่งไปบันทึก / กรอก 0 = ไม่แสดงรายการนั้นในใบเสร็จ --}}
                            @foreach ($rent_bill->depositItemBreakdown() as $dep_item)
                                @php $dep_remaining = (int) $dep_item['remaining']; @endphp
                                <tr @if ($dep_remaining <= 0) style="background-color: #f6f6f6;" @endif>
                                    <td>
                                        {{ $dep_item['title'] }}
                                        @if ($dep_item['paid'] > 0)
                                            <br><small class="text-muted">
                                                ยอด {{ number_format($dep_item['price']) }} · ชำระแล้ว <span class="text-success">{{ number_format($dep_item['paid']) }}</span>
                                                · คงเหลือ <span class="{{ $dep_remaining > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($dep_remaining) }}</span>
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($dep_remaining > 0)
                                            <input name="payment_list[title][]" type="hidden" value="{{ $dep_item['title'] }}">
                                            <input type="number" name="payment_list[price][]" class="form-control calculateP" value="{{ $dep_remaining }}" placeholder="จำนวนเงิน" min="0" max="{{ $dep_remaining }}" oninput="limitDepositItem(this); calculatePPrice()">
                                            <input name="payment_list[discount][]" type="hidden" value="0">
                                            <input name="payment_list[id][]" type="hidden" value="{{ $dep_item['id'] }}">
                                        @else
                                            <span class="text-success fw-bold">ชำระครบแล้ว</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>รวม</th>
                                    <th class="text-end mb-0 fw-bold total-price">
                                        0
                                    </th>
                                </tr>
                            </tfoot>
                        </table>

                        {{-- ////////////////////////////////////////////////// --}}
                        <div class="mt-4 text-end col-12">
                            {{-- <button
                                    id="add_discount2"
                                    style="padding-right: 14px;padding-left: 14px;"
                                    class="btn btn-sm buttons-collection btn-label-danger waves-effect waves-light me-2"
                                    tabindex="0" aria-controls="DataTables_Table_0"
                                    type="button" aria-haspopup="dialog"
                                    aria-expanded="false">
                                <span>
                                <i class="ti ti-plus"></i> เพิ่มส่วนลด</span>
                            </button> --}}
                            <button
                                    id="add_expenses2"
                                    style="padding-right: 14px;padding-left: 14px;"
                                    class="btn btn-sm buttons-collection btn-label-warning waves-effect waves-light me-2"
                                    tabindex="0" aria-controls="DataTables_Table_0"
                                    type="button" aria-haspopup="dialog"
                                    aria-expanded="false">
                                <span>
                                <i class="ti ti-plus"></i> เพิ่มรายการ</span>
                            </button>
                        </div>

                        @if ($bookingDeduct > 0)
                            @php
                                $pi_gross      = $rent_bill->not_discount;          // ค่าประกันเต็ม
                                $pi_booking    = $bookingDeduct;                    // หักจากค่าจอง
                                $pi_items      = collect($rent_bill->depositItemBreakdown());
                                $pi_paid       = max(0, $pi_items->sum('paid') - $pi_booking); // ชำระแล้ว (แบ่งจ่าย) เฉพาะรายการในบิล
                                $pi_balance    = $pi_items->sum('remaining');      // ค้างชำระ
                                $pi_bookingPct = $pi_gross > 0 ? ($pi_booking / $pi_gross) * 100 : 0;
                                $pi_paidPct    = $pi_gross > 0 ? ($pi_paid / $pi_gross) * 100 : 0;
                            @endphp
                            <div class="mt-4" style="border: 1px solid #59d57a; border-radius: 6px; overflow: hidden;">
                                <div class="p-2 fw-bold" style="background-color: #eaf4ff; color: #566a7f; text-align: center; font-size: 16px;">
                                    ข้อมูลการชำระเงิน
                                </div>
                                <div class="p-4">
                                    <div class="text-center mb-3" style="font-size: 17px; color: #566a7f;">
                                        ค้างชำระ <span class="fw-bold text-danger" style="font-size: 24px;">{{ number_format($pi_balance) }}</span> บาท
                                    </div>
                                    <div class="progress" style="height: 50px; border-radius: 6px; background-color: #e9ecef;">
                                        <div class="progress-bar px-1" role="progressbar" style="width: {{ $pi_bookingPct }}%; background-color: #28c76f; font-size: 16px; line-height: 1.2; white-space: nowrap; overflow: visible; text-align: center;">
                                            จอง ฿{{ number_format($pi_booking) }}
                                        </div>
                                        @if ($pi_paid > 0)
                                            <div class="progress-bar px-1" role="progressbar" style="width: {{ $pi_paidPct }}%; background-color: #198754; font-size: 16px; line-height: 1.2; white-space: nowrap; overflow: visible; text-align: center;">
                                                ชำระเพิ่ม ฿{{ number_format($pi_paid) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-between mt-2" style="font-size: 15px; color: #566a7f;">
                                        <span>ค่าประกันห้อง {{ number_format($pi_gross) }} บาท</span>
                                        <span>ชำระ/หักแล้วรวม {{ number_format($pi_booking + $pi_paid) }} บาท</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- รายการใบเสร็จ (ประวัติการชำระเงินของบิลค่าประกัน) — พับเก็บได้ (collapse) --}}
                        @php $depositReceipts = $rent_bill->receipt->sortByDesc('id'); @endphp
                        @if ($depositReceipts->count() > 0)
                            <div class="mt-4">
                                <b class="text-black">ใบเสร็จการชำระเงิน</b>
                                @foreach ($depositReceipts as $key => $item_receipt)
                                    @if ($item_receipt->ref_status_id == 6)
                                        {{-- ใบเสร็จที่ถูกยกเลิก: พาเนลสีชมพูพับเก็บได้ --}}
                                        <div class="mt-2" style="border: 1px solid #f1aeb5; border-radius: 5px; overflow: hidden;">
                                            <div class="d-flex justify-content-between align-items-center p-3" style="background-color: #fdeaec; cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#dep-receipt-{{ $item_receipt->id }}" role="button" aria-expanded="false">
                                                <span class="text-danger" style="font-weight: 500;">
                                                    บิลยกเลิกแล้ว : {{ $item_receipt->receipt_number }} &nbsp;|&nbsp; เหตุผลการยกเลิก : {{ $item_receipt->cancel_remark }}
                                                </span>
                                                <span class="text-danger" style="white-space: nowrap;">
                                                    {{ optional($item_receipt->user)->name }} <i class="ti ti-chevron-down ms-2"></i>
                                                </span>
                                            </div>
                                            <div id="dep-receipt-{{ $item_receipt->id }}" class="collapse">
                                                <div class="p-4" style="background-color: #fdeaec;">
                                                    <table class="table table-detail table-bordered" style="background-color:#fff;">
                                                        <thead>
                                                            <tr>
                                                                <td width="50%" style="vertical-align: top;">
                                                                    <span style="color: black; font-weight: 500;">รายละเอียดหัวบิล</span> <br>
                                                                    {{ $contract->full_name }} <br>
                                                                    เลขประจำตัวผู้เสียภาษี {{ $contract->id_card_number }} <br>
                                                                    โทร {{ $contract->phone }}
                                                                </td>
                                                                <td style="color: black; vertical-align: top;">
                                                                    <span style="color: black; font-weight: 500;">วันที่รับชำระเงิน</span> &nbsp; &nbsp; &nbsp; {!! $days[(new DateTime(date('Y-m-d', strtotime($item_receipt->created_at))))->format('l')].' &nbsp;'.date('d/m/Y', strtotime($item_receipt->created_at)) !!}<br>
                                                                    <span style="color: black; font-weight: 500;">ช่องทางการชำระเงิน</span> &nbsp; &nbsp; &nbsp; {{ $item_receipt->payment_channel == 1 ? "เงินสด": "โอนเงิน" }}<br>
                                                                    <span style="color: black; font-weight: 500;">รับชำระโดย</span> &nbsp; &nbsp; &nbsp; {{ optional($item_receipt->user)->name }}<br>
                                                                </td>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                    <table class="table table-detail table-bordered mt-4" style="background-color:#fff;">
                                                        <thead>
                                                            <tr>
                                                                <th width="70%" style="vertical-align: middle;font-weight: 500;">รายการ</th>
                                                                <th style="vertical-align: middle;font-weight: 500;">จำนวนเงิน (บาท)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($item_receipt->payment_list as $c_payment_list)
                                                            <tr>
                                                                <td class="{{$c_payment_list->discount == 1 ? "text-danger fw-bold" : ""}}">{{ $c_payment_list->title }}</td>
                                                                @if ($c_payment_list->discount == 1)
                                                                    <td class="text-danger fw-bold">{{ number_format(0-$c_payment_list->price) }}</td>
                                                                @else
                                                                    <td>{{ number_format($c_payment_list->price) }}</td>
                                                                @endif
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th>รวม</th>
                                                                <th class="mb-0 fw-bold" style="color: #28c76f !important;">{{ number_format($item_receipt->total_amount) }}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                    <div class="mt-3" style="color: black;">หมายเหตุ : {{ $item_receipt->remark }}</div>
                                                    <div class="text-danger mt-2" style="font-weight: 500;">เหตุผลการยกเลิก : {{ $item_receipt->cancel_remark }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        {{-- ใบเสร็จปกติ: พับเก็บได้ (คลิกหัวเพื่อดูรายละเอียด) --}}
                                        <div class="mt-2" style="border: 1px solid #59d57a; border-radius: 5px; overflow: hidden;">
                                            <div class="d-flex justify-content-between align-items-center p-3" style="background-color: #eafaf0; cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#dep-receipt-{{ $item_receipt->id }}" role="button" aria-expanded="false">
                                                <span style="font-weight: 500;">
                                                    เลขที่ใบเสร็จ : <span class="text-success">{{ $item_receipt->receipt_number }}</span>
                                                    &nbsp;|&nbsp; {{ date('d/m/Y', strtotime($item_receipt->created_at)) }}
                                                    &nbsp;|&nbsp; รวม <span class="text-success">{{ number_format($item_receipt->total_amount) }}</span> บาท
                                                </span>
                                                <i class="ti ti-chevron-down"></i>
                                            </div>
                                            <div id="dep-receipt-{{ $item_receipt->id }}" class="collapse">
                                                <div class="p-4">
                                                    <table class="table table-detail table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <td width="50%">
                                                                    <span style="color: black; font-weight: 500;">รายละเอียดหัวบิล</span> <br>
                                                                    {{ $contract->full_name }} <br>
                                                                    เลขประจำตัวผู้เสียภาษี {{ $contract->id_card_number }} <br>
                                                                    โทร {{ $contract->phone }}
                                                                </td>
                                                                <td style="color: black;">
                                                                    <span style="color: black; font-weight: 500;">วันที่รับชำระเงิน</span> &nbsp; &nbsp; &nbsp; {!! $days[(new DateTime(date('Y-m-d', strtotime($item_receipt->created_at))))->format('l')].' &nbsp;'.date('d/m/Y', strtotime($item_receipt->created_at)) !!}<br>
                                                                    <span style="color: black; font-weight: 500;">ช่องทางการชำระเงิน</span> &nbsp; &nbsp; &nbsp; {{ $item_receipt->payment_channel == 1 ? "เงินสด": "โอนเงิน"; }}<br>
                                                                    <span style="color: black; font-weight: 500;">รับชำระโดย</span> &nbsp; &nbsp; &nbsp; {{ optional($item_receipt->user)->name }}<br>
                                                                    <span style="font-weight: 500;">สถานะ &nbsp; &nbsp; &nbsp; </span><span class="text-{{ optional($item_receipt->status)->color }}">{{ optional($item_receipt->status)->name }}</span>
                                                                </td>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                    <table class="table table-detail table-bordered mt-4">
                                                        <thead>
                                                            <tr>
                                                                <th width="70%" style="vertical-align: middle;font-weight: 500;">รายการ</th>
                                                                <th style="vertical-align: middle;font-weight: 500;">จำนวนเงิน (บาท)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($item_receipt->payment_list as $item_payment_list)
                                                            <tr>
                                                                <td class="{{$item_payment_list->discount == 1 ? "text-danger fw-bold" : ""}}">{{ $item_payment_list->title }}</td>
                                                                @if ($item_payment_list->discount == 1)
                                                                    <td class="text-danger fw-bold">{{ number_format(0-$item_payment_list->price) }}</td>
                                                                @else
                                                                    <td>{{ number_format($item_payment_list->price) }}</td>
                                                                @endif
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th>รวม</th>
                                                                <th class="mb-0 fw-bold" style="color: #28c76f !important;">{{ number_format($item_receipt->total_amount) }}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                    <div class="d-flex justify-content-between mt-2">
                                                        <button type="button" class="btn btn-label-primary waves-effect" onclick="printDepositReceipt({{ $item_receipt->id }})"><span class="ti-sm ti ti-printer me-2"></span>พิมพ์ใบเสร็จรับเงิน</button>
                                                        <button type="button" class="btn btn-danger waves-effect" onclick="cancelDepositReceipt({{ $item_receipt->id }})"><span class="ti-sm ti ti-x me-2"></span>ยกเลิกใบเสร็จ</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <iframe id="deposit-print-iframe" style="display: none;"></iframe>
                        @endif

                    {{-- <b>ยอดชำระเงินทั้งหมด&nbsp; <span class="total-price">{{ number_format($invoice->room_for_rent->room->rent + $invoice->water_amount+$invoice->electricity_amount) }}</span> &nbsp;บาท</b> --}}
                </div>
        </div>
    </div>
</div>

<div class="mb-3 pb-4" style="border: 1px solid #dbdade;padding: 15px 2px;">
    <div class="d-flex">
        <div class="flex-grow-1 ms-3 g-3 row">
            <b class="text-black">ช่องทางการชำระเงิน</b> <br>
            <div class="col-sm-11">
                <input name="payment_channel" class="form-check-input me-1 deposit_payment_channel" type="radio" id="payByCash" value="1" checked>
                <label class="form-check-label" for="payByCash"> เงินสด </label>
            </div>

            <div id="paymentChanel_2">
                <div class="col-sm-6 mb-2">
                    <label for="payment_date">วันที่ชำระเงิน</label>
                    <input type="text" name="payment_date" class="form-control" placeholder="" id="payment_date" autocomplete="off" value="{{date('d/m/Y')}}"/>
                </div>
            </div>

            <div class="col-sm-11">
                <input name="payment_channel" class="form-check-input me-1 deposit_payment_channel" type="radio" id="payByTransfer" value="2">
                <label class="form-check-label" for="payByTransfer"> โอนเงิน </label>
            </div>

            <!-- แสดงเมื่อเลือก โอนเงิน -->
            <div id="paymentChanel_" style="display:none;">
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
                    <input type="time" name="transfer_time" class="form-control" placeholder="" id="transfer_time" autocomplete="off"/>
                </div>
                <div class="col-sm-6 mb-2">
                    <label for="payment_date2">วันที่โอนเงิน</label><span class="text-danger"> *</span>
                    <input type="text" name="payment_date2" class="form-control" placeholder="" id="payment_date2" autocomplete="off" value="{{date('d/m/Y')}}" required/>
                </div>
                <div class="col-sm-10 mt-3">
                    <label for="evidence_of_money_transfer">แนบหลักฐานการโอน</label>
                    <input type="file" class="form-control mb-2" id="evidence_of_money_transfer" name="evidence_of_money_transfer" accept="image/*">
                    <div class="preview-container">
                        <img id="preview_evidence_of_money_transfer" src="" alt="Preview 1" style="display: none; width:30%">
                    </div>
                </div>
            </div>


            <div class="col-sm-11 mt-3">
                <b id="totalpayfull2">ยอดชำระเงินทั้งหมด&nbsp; <span class="total-price">
                    0
                </span> &nbsp;บาท</b>
                <b id="totalsplit" style="display: none">ยอดชำระเงินทั้งหมด&nbsp; <span class="total-price_2">0</span> &nbsp;บาท</b>
            </div>
        </div>
    </div>
</div>

  <div class="modal-footer rounded-0 justify-content-center">
      <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">ยกเลิก</button>
      <button class="btn btn-info" type="submit"
        @cannot('permission', \App\Models\Permission::DEPOSIT_PAYMENT)
            disabled title="ไม่มีสิทธิ์ชำระเงินค่าประกัน"
        @endcannot>
        <span>
        <i class="ti-sm ti ti-report-money"></i>
        <b class="dam">
          ชำระ
        </b>
      </span></button>
  </div>
  <script>
    
        ['#payment_date', '#payment_date2'].forEach(id => {

            let el = document.querySelector(id);

            if (el && el._flatpickr) {
                el._flatpickr.destroy();
            }

            flatpickr(id, {
                dateFormat: 'd/m/Y',
                allowInput: true,
                static: true,
                disableMobile: true
            });

        });
        $('#checksplit2').on('change', function () {
            if (this.checked) {
                $('#divsplit2').show();
                // $('#totalsplit').show();
                $('#totalpayfull2').show();
                calculatePPrice();
            }
        });
        $(document).ready(function() {
            $('.total-price').html("{{ number_format($receipt_amount) }}");
            $('.total-price').val("{{ $contract->security_deposit }}");
        });
        $('#payfull2').on('change', function () {
            if (this.checked) {
                $('#divsplit2').hide();
                // $('#totalsplit').hide();
                $('#totalpayfull2').show();
                $('.total-price').html("{{ number_format($receipt_amount) }}");
                $('.total-price').val("{{ $contract->security_deposit }}");
            }
        });
        $('.deposit_payment_channel').on('change', function() {
            const paymentChannel = $('.deposit_payment_channel:checked').val();

            if (paymentChannel === '2') {
                $('#paymentChanel_').show();
                $('#paymentChanel_2').hide();
                // ใส่ required
                $('#ref_bank_id').attr('required', true);
                $('#transfer_time').attr('required', true);
                $('#payment_date2').attr('required', true);
            } else {
                $('#paymentChanel_').hide();
                $('#paymentChanel_2').show();
                // เอา required ออก
                $('#ref_bank_id').removeAttr('required');
                $('#transfer_time').removeAttr('required');
                $('#payment_date2').removeAttr('required');
            }
        });
        
        function handleFileInput(fileInputId, previewId) {
            const fileInput = document.getElementById(fileInputId);
            const previewImage = document.getElementById(previewId);

            fileInput.addEventListener('change', function () {
                const file = fileInput.files[0];

                if (file) {
                    const reader = new FileReader();

                    reader.onload = function (e) {
                        previewImage.src = e.target.result;
                        previewImage.style.display = 'block';  // แสดงภาพพรีวิว
                    };

                    reader.readAsDataURL(file);
                } else {
                    previewImage.style.display = 'none'; // ซ่อนพรีวิวถ้าไม่ได้เลือกไฟล์
                }
            });
        }
        handleFileInput('evidence_of_money_transfer', 'preview_evidence_of_money_transfer');
        calculatePPrice();

        // พิมพ์ใบเสร็จค่าประกัน (โหลด PDF ใส่ iframe แล้วสั่งพิมพ์)
        function printDepositReceipt(id) {
            $.ajax({
                url: '/pdf/receipt/' + id,
                type: 'GET',
                success: function (html) {
                    const iframe = document.getElementById('deposit-print-iframe');
                    if (!iframe) return;
                    const doc = iframe.contentWindow.document;
                    doc.open(); doc.write(html); doc.close();
                    iframe.onload = function () {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    };
                },
                error: function (xhr) {
                    Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                    console.error(xhr.responseText);
                }
            });
        }

        // ยกเลิกใบเสร็จค่าประกัน แล้วรีเฟรชฟอร์ม
        function cancelDepositReceipt(receipt_id) {
            Swal.fire({
                title: 'ยืนยันการยกเลิกใบเสร็จ?',
                input: 'textarea',
                inputLabel: 'เหตุผลการยกเลิก',
                inputPlaceholder: 'กรอกเหตุผลการยกเลิก...',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ตกลง',
                cancelButtonText: 'ยกเลิก',
                inputValidator: (value) => {
                    if (!value || !value.trim()) {
                        return 'กรุณากรอกเหตุผลการยกเลิก';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: '/room/cancel-deposit-receipt/' + receipt_id,
                        data: { _token: '{{ csrf_token() }}', cancel_remark: result.value },
                        success: function (response) {
                            if (response == true) {
                                Swal.fire('ยกเลิก ใบเสร็จ เรียบร้อยแล้ว', '', 'success');
                                if (typeof openDe === 'function') {
                                    openDe({{ $rent_bill->id }}, {{ $contract->contract_id }}); // รีเฟรชฟอร์มค่าประกัน
                                }
                                if (typeof loadData === 'function' && typeof page !== 'undefined') {
                                    loadData(page);
                                }
                            } else {
                                Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                            }
                        },
                        error: function (xhr) {
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                let messages = '';
                                $.each(xhr.responseJSON.errors, function (key, value) {
                                    messages += value + '<br>';
                                });
                                Swal.fire({ title: 'เกิดข้อผิดพลาด', html: messages, icon: 'error' });
                            } else {
                                Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                                console.error(xhr);
                            }
                        }
                    });
                }
            });
        }

        document.getElementById('add_expenses2').addEventListener('click', function() {
            const tableBody = document.querySelector('#discount-table22 tbody');
            const newRow = document.createElement('tr');
            newRow.style.backgroundColor = 'rgb(255 240 225)'; // Set background color
            // console.log(newRow);
            newRow.innerHTML = `
                <td>
                    <input name="payment_list[title][]" type="text" class="form-control" placeholder="หัวข้อรายการ" required />
                </td>
                <td class="text-end">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input name="payment_list[price][]" type="number" class="form-control calculateP add_expenses2_price" oninput="calculatePPrice()" placeholder="จำนวนเงิน" required style="flex: 1;" autocomplete=off />
                        <button type="button" class="btn btn-danger btn-sm remove-row">ลบ</button>
                    </div>
                    <input name="payment_list[discount][]" type="hidden" value="0" />
                    <input name="payment_list[id][]" type="hidden" value="" />
                </td>
            `;
            
            tableBody.appendChild(newRow);
            addRemoveEvent(newRow);
        });
    
        function addRemoveEvent(row) {
            row.querySelector('.remove-row').addEventListener('click', function() {
                row.remove();
                calculatePPrice();
            });
        }
        
        // ช่องรายการในบิล: ห้ามเกินยอดคงเหลือของรายการนั้น และห้ามติดลบ
        function limitDepositItem(input) {
            const max = parseFloat(input.max);
            let v = parseFloat(input.value);
            if (isNaN(v)) return;
            if (v < 0) input.value = 0;
            else if (!isNaN(max) && v > max) {
                input.value = max;
                Swal.fire('ยอดเกินรายการ', 'รายการนี้คงเหลือ ' + max.toLocaleString() + ' บาท', 'warning');
            }
        }

        function calculatePPrice() {
            const inputs = document.querySelectorAll('.calculateP');
            let total = 0;

            // ไม่จำกัดยอดรวม: รายการในบิลถูกจำกัดรายแถวแล้ว (limitDepositItem) ส่วนแถวที่ "เพิ่มรายการ" เป็นค่าใช้จ่ายเพิ่ม ชำระเกินบิลได้
            inputs.forEach((input) => {
                let value = parseFloat(input.value.replace(/,/g, '')) || 0;

                if (input.classList.contains('discount_price')) {
                    total -= value;
                } else {
                    total += value;
                }
            });

            $('.total-price').html(total.toLocaleString());
            $('.total-price').val(total);
        }
        $('#select2RenterContract').select2();

        // เรียกใช้ฟังก์ชั่นเริ่มต้นเมื่อเพจโหลด
        // togglePaymentFields();
        

  </script>