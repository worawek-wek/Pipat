
@php
    $permission_bill_edit = \App\Models\PermissionGroupHasUserBranch::where('ref_user_id', Auth::id())->where('ref_branch_id', session('branch_id'))->where('ref_permission_id', 26)->where('status', 0)->first();

    // แถบ "คอนเฟิร์มบิล" ท้าย modal: ตามสิทธิ์ส่งบิลอย่างเดียว
    // ตัดสินที่นี่ครั้งเดียว เพราะ modal-body ต้องรู้ว่าจะมี footer ต่อท้ายไหม (ไม่มี footer = body ต้องเว้นล่างเอง)
    $show_confirm_footer = Gate::allows('permission', \App\Models\Permission::BILL_SEND);
@endphp
<div class="modal-header rounded-0">
    <span class="modal-title">
        <span class="h5" style="color: rgb(232, 255, 226);">ห้อง {{ $invoice->room_for_rent->room->name }}</span>
        <span class="ms-2">
            {{-- {{ date('m/Y', strtotime($invoice->month.' '.$invoice->year)) }} --}}
            @php
            $monthNames = [
                            '1' => 'มกราคม', '2' => 'กุมภาพันธ์', '3' => 'มีนาคม', '4' => 'เมษายน',
                            '5' => 'พฤษภาคม', '6' => 'มิถุนายน', '7' => 'กรกฎาคม', '8' => 'สิงหาคม',
                            '9' => 'กันยายน', '10' => 'ตุลาคม', '11' => 'พฤศจิกายน', '12' => 'ธันวาคม'
                        ];
                        echo $monthNames[$invoice->month].' '.$invoice->year;
            @endphp

        </span>
        <span class="ms-2" style="border: 1px solid #69c2c1;padding: 7px 12px;border-radius: 5px;font-size: smaller;">{{ $invoice->invoice_number }}</span>
    </span>
    <span class="badge bg-label-{{ $invoice->status->color }} m-auto" text-capitalized="" style="font-size: unset;" >
        <span class="ti-md ti {{ $invoice->status->icon }} me-2"></span>{{ $invoice->status->name }}
    </span>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="incomplete_update">
    @csrf
    
    <input name="ref_room_id" type="hidden" value="{{ $contract->ref_room_id }}">
    <input name="ref_rent_bill_id" type="hidden" value="{{ $invoice->id }}">
    <input name="ref_contract_id" type="hidden" value="{{ $contract->id }}">
    <input name="ref_renter_id" type="hidden" value="{{ $contract->ref_renter_id }}">
    <input name="ref_type_id" type="hidden" value="1">
    <input name="amount" class="total-price" type="hidden">

    <input type="hidden" name="id" value="{{$invoice->id}}">
    <div class="modal-body {{ $show_confirm_footer ? 'pb-1' : 'pb-4' }}">
        {{-- บิลที่เคยคอนเฟิร์มแล้วถูกยกเลิกใบแจ้งหนี้ (confirm_locked) → IncompleteBillSync ล็อกเฉพาะค่าไฟ รายการอื่นอัปเดตตามปกติ --}}
        @if ($invoice->confirm_locked)
            <div class="alert alert-info d-flex align-items-center mb-2" role="alert">
                <i class="ti ti-lock me-2"></i>
                <span class="me-auto">บิลนี้เคยคอนเฟิร์มแล้ว<br>ค่าไฟ (เลขมิเตอร์และยอด) คงตามที่คอนเฟิร์มไว้ ไม่อัพเดทตามการตั้งค่า/เลขมิเตอร์ปัจจุบัน</span>
                @can('permission', \App\Models\Permission::BILL_EDIT)
                    <button type="button" class="btn btn-sm btn-info text-nowrap ms-2" onclick="unlockBillSync({{ $invoice->id }})">
                        <i class="ti ti-refresh me-1"></i>อัพเดทตามปัจจุบัน
                    </button>
                @endcan
            </div>
        @endif
        @foreach ($meter_warnings ?? [] as $meter_warning)
            <div class="alert alert-warning d-flex align-items-center mb-2" role="alert">
                <i class="ti ti-alert-triangle me-2"></i>{{ $meter_warning }}
            </div>
        @endforeach
        {{-- ////////////////////////////////////////////////// --}}
        
        <div class="card shadow-none bg-transparent ms-auto mb-4">
                <ul class="nav nav-pills" role="tablist" style="">
                    <li class="nav-item" role="presentation">
                      <button type="button" class="btn btn-outline-primary nav-link active" 
                        role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-edit" aria-controls="navs-pills-top-edit" aria-selected="false" tabindex="-1">
                        <span>
                          <i class="ti-md ti ti-file"></i>
                          <b class="dam">
                            รายละเอียด
                          </b>
                        </span>
                      </button>
                    </li>
                    {{-- <li class="nav-item" role="presentation">
                      <button type="button" class="btn btn-outline-info nav-link" 
                        role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-contract" aria-controls="navs-pills-top-contract" aria-selected="false" tabindex="-1">
                        <span>
                          <i class="ti-md ti ti-report-money"></i>
                          <b class="dam">
                            คอนเฟิร์มบิล
                          </b>
                        </span>
                      </button>
                    </li> --}}
                </ul>
        </div>
        <div class="tab-content" style="box-shadow: unset;padding:0px">
            <div class="tab-pane fade active show" id="navs-pills-top-edit" role="tabpanel">
              
                <div class="mb-3" style="border: 1px solid #dbdade;padding: 15px 2px;">
                    <div class="d-flex">
                        <div class="flex-grow-1 ms-3">
                        <b class="text-black">รายละเอียดหัวบิล</b> <br>
                            {{ $invoice->room_for_rent->renter->prefix.' '.$invoice->room_for_rent->renter->name.' '.$invoice->room_for_rent->renter->surname }} <br>
                            เลขประจำตัวผู้เสียภาษี {{ $invoice->room_for_rent->renter->id_card_number }} <br>
                            โทร {{ $invoice->room_for_rent->renter->phone }}
                        </div>
                    </div>
                </div>
                <table class="table table-bordered" id="discount-table">
                    <thead>
                        <tr>
                            <th>รายการ</th>
                            <th>จำนวนเงิน (บาท)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->payment_list as $key => $payment_list_item)
                            @if ($payment_list_item->new_list_from_incomplate == 0)
                                <tr>
                                    <td class="{{$payment_list_item->discount == 1 ? "text-danger fw-bold" : ""}}" style="display: flex; align-items: center;">

                                        {{-- ค่าไฟฟ้าแก้ไม่ได้ แสดงตามรายการ (title มีเลขมิเตอร์เต็มอยู่แล้ว) --}}
                                        {{ $payment_list_item->title }}

                                        @if (strpos($payment_list_item->title, 'Water rate') !== false)
                                            <input type="hidden" name="payment_list_id" value="{{ $payment_list_item->id }}">
                                            <input name="water_unit" style="width: 25%;background-color: #d6f7fb;border-color: #00bad1;" @if($permission_bill_edit) readonly @endif
                                                type="number" class="form-control" id="water_unit" oninput="calculatePrice()" placeholder="จำนวนเงิน" value="{{ (int)$payment_list_item->unit }}" required />
                                                &nbsp;- &nbsp;{{ (int)($invoice->previous_water_unit ?? 0) }}
                                            {{-- เลขก่อนหน้าแก้ไม่ได้ (ไม่มี name = ไม่ส่งไป controller) เก็บไว้ให้ JS คำนวณหน่วย --}}
                                            <input type="hidden" id="water_prev_unit" value="{{ (int)($invoice->previous_water_unit ?? 0) }}">
                                                &nbsp;= &nbsp;<span id="calculate_unit">{{ $payment_list_item->unit-$invoice->previous_water_unit }}</span>&nbsp; ยูนิต)
                                        @endif
                                    </td>
                                    <td class="text-end {{$payment_list_item->discount == 1 ? "text-danger fw-bold" : ""}}">
                                    @if (strpos($payment_list_item->title, 'Water rate') !== false)
                                        <input type="hidden" class="calculate" name="water_amount" id="water_amount" value="{{ $payment_list_item->price }}">
                                            <span id="text_water_amount">
                                                {{ money_format_th($payment_list_item->price) }}
                                            </span>
                                    @elseif (strpos($payment_list_item->title, 'Electrical rate') !== false)
                                        {{-- TEMP แก้เลขไฟในบิล --}}
                                        <input type="hidden" class="calculate" name="ele_amount" id="ele_amount" value="{{ $payment_list_item->price }}">
                                            <span id="text_ele_amount">
                                                {{ money_format_th($payment_list_item->price) }}
                                            </span>
                                    @else
                                        @if ($payment_list_item->discount == 1)
                                            {{ money_format_th(0-$payment_list_item->price) }}
                                            <input type="hidden" class="calculate" value="{{0-$payment_list_item->price}}">
                                        @else
                                            {{ money_format_th($payment_list_item->price) }}
                                            <input type="hidden" class="calculate" value="{{$payment_list_item->price}}">
                                        @endif
                                    @endif
                                    
                                    </td>
                                </tr>
                            @else
                                @if ($payment_list_item->discount == 0)
                                    {{-- รายกการเพิ่ม --}}
                                    <tr style="background-color: rgb(255 240 225)">
                                        <td>
                                            <input name="payment_sd_list[title][]" type="text" class="form-control" value="{{ $payment_list_item->title }}" placeholder="หัวข้อรายการ" required />
                                        </td>
                                        <td class="text-end">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <input name="payment_sd_list[price][]" type="number" step="0.01" class="form-control calculate add_expenses_price" value="{{ $payment_list_item->price }}" oninput="calculatePrice()" placeholder="จำนวนเงิน" required style="flex: 1;" autocomplete=off/>
                                                <input type="hidden" name="payment_sd_list[discount][]" value='0'>
                                                <button type="button" class="btn btn-danger btn-sm remove-off-row">ลบ</button>
                                            </div>
                                        </td>
                                    </tr>
                                @else
                                    {{-- รายกการลบ --}}
                                    <tr style="background-color: rgb(252 228 228)">
                                        <td>
                                            <input name="payment_sd_list[title][]" type="text" class="form-control" value="{{ $payment_list_item->title }}" placeholder="หัวข้อส่วนลด" required />
                                        </td>
                                        <td class="text-end">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <input name="payment_sd_list[price][]" type="number" step="0.01" class="form-control calculate discount_price" value="{{ $payment_list_item->price }}" oninput="calculatePrice()" placeholder="จำนวนเงิน" required style="flex: 1;" autocomplete=off/>
                                                <input type="hidden" name="payment_sd_list[discount][]" value='1'>
                                                <button type="button" class="btn btn-danger btn-sm remove-off-row">ลบ</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endif
                        @endforeach

                        {{-- <tr>
                            <td style="display: flex; align-items: center;">ค่าน้ำ (Water rate) เดือน {{ $invoice->month.'/'.$invoice->year }} ( 0 - 
                                <input name="water_unit" style="width: 18%;background-color: #d6f7fb;border-color: #00bad1;" type="number" class="form-control" id="water_unit" oninput="calculatePrice()" placeholder="จำนวนเงิน" value="{{ $invoice->water_unit }}" required />
                                = {{ $invoice->water_unit-0 }} ยูนิต)
                            </td>
                            <td class="text-end">
                                <input type="hidden" class="calculate" name="water_amount" id="water_amount" value="{{ $invoice->water_amount }}">
                                <span id="text_water_amount">
                                    {{ $invoice->water_amount }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>ค่าไฟฟ้า (Electrical rate) เดือน {{ $invoice->month.'/'.$invoice->year }} ( 7194 - {{ $invoice->electricity_unit }} = 98 ยูนิต)</td>
                            <td class="text-end">
                                {{ $invoice->electricity_amount }}
                            </td>
                        </tr> --}}
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>รวม</th>
                            <th class="text-end mb-0 fw-bold total-price">
                                {{-- ยอดรวมจากรายการในฐานข้อมูล (ตรงกับ rent_bills.total ที่ตารางหน้าบิลแสดง) --}}
                                {{ money_format_th($invoice->total_amount) }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
                
        {{-- ////////////////////////////////////////////////// --}}
        <div class="mt-4 text-end col-12" @if ($permission_bill_edit) style="display: none;" @endif>
            <button
                    id="add_discount"
                    style="padding-right: 14px;padding-left: 14px;"
                    class="btn btn-sm buttons-collection btn-label-danger waves-effect waves-light me-2"
                    tabindex="0" aria-controls="DataTables_Table_0"
                    type="button" aria-haspopup="dialog"
                    aria-expanded="false">
                <span>
                <i class="ti ti-plus"></i> เพิ่มส่วนลด</span>
            </button>
            <button
                    id="add_expenses"
                    style="padding-right: 14px;padding-left: 14px;"
                    class="btn btn-sm buttons-collection btn-label-warning waves-effect waves-light me-2"
                    tabindex="0" aria-controls="DataTables_Table_0"
                    type="button" aria-haspopup="dialog"
                    aria-expanded="false">
                <span>
                <i class="ti ti-plus"></i> เพิ่มรายการ</span>
            </button>
                <button type="submit" class="btn btn-sm btn-warning waves-effect" value="save">
                    <span class="fa fa-save me-2" style="font-size: large;"></span>บันทึกรายการ</button>
        </div>
        
        <div class="col-sm-11 mt-3">
            <label>หมายเหตุ</label>
            <input type="text" name="remark" class="form-control" placeholder="หมายเหตุ" value="{{ $invoice->remark }}" />
        {{-- </div>
          </div> --}}
        </div>
        
    </div>
    @if($show_confirm_footer)
        <div class="modal-footer rounded-0 justify-content-start">
            {{-- <button type="button" class="btn btn-primary waves-effect"><span
                    class="ti-md ti ti-printer me-2"></span>พิมพ์ใบแจ้งหนี้</button> --}}
            <button type="submit" class="btn btn-info waves-effect" value="approve">
                <span class="fas fa-paper-plane me-2" style="font-size: x-large;"></span>คอนเฟิร์มบิล</button>
        </div>
    @endif
</form>
<script>
    
        $('#transfer_date').datepicker({
            format: 'dd/mm/yyyy', // กำหนดรูปแบบของวันที่
            todayBtn: "linked",   // เพิ่มปุ่มวันนี้
            clearBtn: true,       // เพิ่มปุ่มล้างข้อมูล
            autoclose: true       // เมื่อเลือกวันที่แล้วจะปิดปฏิทิน
        })
        $('#transfer_date2').datepicker({
            format: 'dd/mm/yyyy', // กำหนดรูปแบบของวันที่
            todayBtn: "linked",   // เพิ่มปุ่มวันนี้
            clearBtn: true,       // เพิ่มปุ่มล้างข้อมูล
            autoclose: true       // เมื่อเลือกวันที่แล้วจะปิดปฏิทิน
        })
        // ตอนเปิดหน้า แสดงยอดตามฐานข้อมูล (ไม่คิดค่าน้ำใหม่) — คิดใหม่เฉพาะตอนผู้ใช้แก้เลขมิเตอร์/รายการ
        document.getElementById('add_discount').addEventListener('click', function() {
            const tableBody = document.querySelector('#discount-table tbody');
            const newRow = document.createElement('tr');
            newRow.style.backgroundColor = 'rgb(252 228 228)'; // Set background color
            
            newRow.innerHTML = `
                <td>
                    <input name="payment_sd_list[title][]" type="text" class="form-control" placeholder="หัวข้อส่วนลด" required />
                </td>
                <td class="text-end">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input name="payment_sd_list[price][]" type="number" step="0.01" class="form-control calculate discount_price" oninput="calculatePrice()" placeholder="จำนวนเงิน" required style="flex: 1;" autocomplete=off/>
                        <input type="hidden" name="payment_sd_list[discount][]" value='1'>
                        <button type="button" class="btn btn-danger btn-sm remove-row">ลบ</button>
                    </div>
                </td>
            `;
            
            tableBody.appendChild(newRow);
            addRemoveEvent(newRow);
        });

        document.getElementById('add_expenses').addEventListener('click', function() {
            const tableBody = document.querySelector('#discount-table tbody');
            const newRow = document.createElement('tr');
            newRow.style.backgroundColor = 'rgb(255 240 225)'; // Set background color
            
            newRow.innerHTML = `
                <td>
                    <input name="payment_sd_list[title][]" type="text" class="form-control" placeholder="หัวข้อรายการ" required />
                </td>
                <td class="text-end">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input name="payment_sd_list[price][]" type="number" step="0.01" class="form-control calculate add_expenses_price" oninput="calculatePrice()" placeholder="จำนวนเงิน" required style="flex: 1;" autocomplete=off/>
                        <input type="hidden" name="payment_sd_list[discount][]" value='0'>
                        <button type="button" class="btn btn-danger btn-sm remove-row">ลบ</button>
                    </div>
                </td>
            `;
            
            tableBody.appendChild(newRow);
            addRemoveEvent(newRow);
        });

        function addRemoveEvent(row) {
            row.querySelector('.remove-row').addEventListener('click', function() {
                row.remove();
                calculatePrice();
            });
        }
        
        $(document).on('click', '.remove-off-row', function () {
            $(this).closest('tr').remove();

            // ถ้ามีการคำนวณใหม่
            calculatePrice();
        });

        
        function paymentChannel(i) {
            $('#payment_channel').val(i);
        }
        function calculatePrice() { 
            var currentUnit = parseFloat($('#water_unit').val());
            var previousUnit = parseFloat($('#water_prev_unit').val()) || 0;
            var waterRate = parseFloat("{{ (int)$invoice->room_for_rent->room->water_baht_per_unit ?? 0 }}");
            
            // let price = Number("{{ $water_list->price }}");
            let minimum = Number("{{ $invoice->room->minimum_water_bill }}");
            let calType = Number("{{ $invoice->room->how_to_cal_water }}");
            // console.log(price, );
            // หน่วยติดลบ (ยังไม่กรอกมิเตอร์/มิเตอร์ผิด) → ยอดเงินขั้นต่ำเป็น 0 ไม่ติดลบ (ตัวเลขหน่วยยังแสดงติดลบสีแดงตามเดิม)
            var water_amount = Math.max(0, (currentUnit - previousUnit) * waterRate);

            if (water_amount < minimum && calType === 4) {
                water_amount = minimum;
            }

            $('#text_water_amount').html(water_amount.toLocaleString());
            $('#water_amount').val(water_amount);
            $('#calculate_unit').html(currentUnit - previousUnit);

            // TEMP แก้เลขไฟในบิล: ค่าไฟ = หน่วย × ราคาค่าไฟของห้อง (+ ขั้นต่ำ แบบ 3) เหมือน IncompleteBillSync
            if ($('#ele_unit').length) {
                var eleCurrent = parseFloat($('#ele_unit').val());
                var elePrevious = parseFloat($('#ele_prev_unit').val()) || 0;
                var eleRate = parseFloat("{{ (float)($invoice->room->ele_baht_per_unit ?? 0) }}");
                let eleMinimum = Number("{{ (float)($invoice->room->minimum_ele_bill ?? 0) }}");
                let eleCalType = Number("{{ $invoice->room->how_to_cal_ele }}");
                var ele_amount = Math.max(0, (eleCurrent - elePrevious) * eleRate);
                if (ele_amount < eleMinimum && eleCalType === 3) {
                    ele_amount = eleMinimum;
                }
                $('#text_ele_amount').html(ele_amount.toLocaleString());
                $('#ele_amount').val(ele_amount);
                $('#calculate_ele_unit').html(eleCurrent - elePrevious);
            }
            const inputs = document.querySelectorAll('.calculate');  // เลือกทุก input ที่มี class="calculate"
            let total = 0;

            inputs.forEach(input => {
                // ลบเครื่องหมายจุลภาคจากค่าที่รับมา
                let value = input.value.replace(/,/g, ''); 
                
                if (value.trim() !== "" && !isNaN(value)) {
                    // ตรวจสอบว่า input มี class="discount_price" หรือไม่
                    if (input.classList.contains('discount_price')) {
                        // ถ้ามี class="discount_price", ลบค่าออกจาก total
                        total -= parseFloat(value.replace(/[^0-9.-]+/g, ""));
                    } else {
                        // ถ้าไม่มี class="discount_price", เพิ่มค่าเข้าไปใน total
                        if (!isNaN(value) && value.trim() !== "") {
                            total += parseFloat(value);
                        }
                    }
                }
            });
            $('.total-price').html(total.toLocaleString());

            // อัปเดตค่า total ใน span#total-price
            // document.getElementById('total-price').innerText = total.toLocaleString();
        }
        function calculatePrice_2() { 
            const inputs = document.querySelectorAll('.calculate_2');  // เลือกทุก input ที่มี class="calculate"
            let total = 0;

            inputs.forEach(input => {
                // ลบเครื่องหมายจุลภาคจากค่าที่รับมา
                let value = input.value.replace(/,/g, ''); 
                
                if (value.trim() !== "" && !isNaN(value)) {
                    // ตรวจสอบว่า input มี class="discount_price" หรือไม่
                    if (input.classList.contains('discount_price')) {
                        // ถ้ามี class="discount_price", ลบค่าออกจาก total
                        total -= parseFloat(value.replace(/[^0-9.-]+/g, ""));
                    } else {
                        // ถ้าไม่มี class="discount_price", เพิ่มค่าเข้าไปใน total
                        if (!isNaN(value) && value.trim() !== "") {
                            total += parseFloat(value);
                        }
                    }
                }
            });
            $('.total-price_2').html(total.toLocaleString());

            // อัปเดตค่า total ใน span#total-price
            // document.getElementById('total-price').innerText = total.toLocaleString();
        }
        
        $('#incomplete_update').on('submit', function(event) {
            event.preventDefault(); // ป้องกันการส่งฟอร์มปกติ
            // ดึงค่าจากปุ่มที่กด
            const action = $(this).find('button[type=submit][clicked=true]').val();

            // เลือก URL ตามปุ่ม
            let title = '';
            if (action === 'save') {
                title = 'บันทึกรายการ';
            } else if (action === 'approve') {
                title = 'คอนเฟิร์มบิล';
            }

            // คอนเฟิร์มบิลไม่ได้ ถ้าหน่วยน้ำ/ไฟ คำนวณแล้วติดลบ (เลขมิเตอร์ผิด)
            if (action === 'approve') {
                let waterUsage = 0;
                let $waterInput = $('#water_unit');
                if ($waterInput.length) {
                    let cur = parseFloat($waterInput.val());
                    let prevWater = parseFloat($('#water_prev_unit').val()) || 0;
                    waterUsage = (isNaN(cur) ? 0 : cur) - prevWater;
                }
                let eleUsage = {{ (int)$invoice->electricity_unit - (int)($invoice->previous_electricity_unit ?? 0) }};
                // TEMP แก้เลขไฟในบิล: ใช้เลขที่กรอกในช่อง
                let $eleInput = $('#ele_unit');
                if ($eleInput.length) {
                    let curEle = parseFloat($eleInput.val());
                    eleUsage = (isNaN(curEle) ? 0 : curEle) - (parseFloat($('#ele_prev_unit').val()) || 0);
                }

                if (waterUsage < 0 || eleUsage < 0) {
                    Swal.fire('ไม่สามารถคอนเฟิร์มบิลได้', 'กรุณาตรวจสอบเลขมิเตอร์ก่อนคอนเฟิร์ม', 'warning');
                    return;
                }
            }

            if(!this.checkValidity()) {
                // ถ้าฟอร์มไม่ถูกต้อง
                this.reportValidity();
                return console.log('ฟอร์มไม่ถูกต้อง');
            }
            // return alert(123);
            // คอนเฟิร์มบิลที่เลยวันนัดจ่ายแล้ว → แจ้งว่าจะมีค่าปรับเพิ่มกี่วัน กี่บาท (คิดแบบเดียวกับตอนคอนเฟิร์มจริง)
            @php $fine_preview = \App\Services\RentBillFineUpdater::preview($invoice); @endphp
            let fineNote = '';
            @if ($fine_preview['price'] > 0)
                if (action === 'approve') {
                    // ยอดรวมหลังคอนเฟิร์ม = ยอดรวมที่แสดงในบิลตอนนี้ (รวมรายการที่เพิ่ง เพิ่ม/แก้ ในหน้านี้) + ค่าปรับ
                    let shownTotal = parseFloat($('th.total-price').first().text().replace(/,/g, ''));
                    if (isNaN(shownTotal)) { shownTotal = {{ (float) $invoice->total_amount }}; }
                    let totalAfter = shownTotal + {{ (float) $fine_preview['price'] }};
                    fineNote ='<div class="alert alert-warning text-start mt-3 mb-0" style="white-space: normal;">'
                        + '<i class="ti ti-alert-triangle me-1"></i>บิลนี้เกินกำหนดชำระแล้ว (วันนัดจ่าย {{ date('d/m/Y', strtotime($fine_preview['due_date'])) }})'
                        + '<br>เมื่อคอนเฟิร์ม ระบบจะเพิ่มค่าปรับ เกินชำระ <b>{{ $fine_preview['days'] }} วัน</b> เป็นเงิน <b>{{ money_format_th($fine_preview['price']) }} บาท</b>'
                        + '<br>ยอดรวมหลังคอนเฟิร์มบิล <b class="text-danger fs-5">' + totalAfter.toLocaleString() + ' บาท</b></div>';
                }
            @endif
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                html: 'คุณต้องการ '+title+' หรือไม่?' + fineNote,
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
                        url: '{{ $page_url }}/incomplete_update/'+action, // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            if(response == true){
                                $('#invoice').modal('hide');
                                summary();
                                loadData(page);
                                Swal.fire('' + title + ' เรียบร้อยแล้ว','','success').then(() => {
                                                                                                view('{{ $invoice->id }}', 'table');
                                                                                                $('#invoice').modal('show');
                                                                                            });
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
        // ปลดล็อกบิลที่เคยคอนเฟิร์ม → อัปเดตรายการ/ยอดตามเลขมิเตอร์ + การตั้งค่าปัจจุบัน แล้วโหลด modal ใหม่
        function unlockBillSync(id){
            Swal.fire({
                title: 'ยืนยันการดำเนินการ?',
                text: 'รายการและยอดที่คอนเฟิร์มไว้จะถูกคิดใหม่ตามเลขมิเตอร์และการตั้งค่าปัจจุบัน ย้อนกลับไม่ได้',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ตกลง',
                cancelButtonText: 'ยกเลิก',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ $page_url }}/unlock-bill-sync/'+id,
                        type: 'POST',
                        data: { _token: "{{ csrf_token() }}" },
                        success: function(response) {
                            if(response == true){
                                Swal.fire('อัพเดทตามปัจจุบัน เรียบร้อยแล้ว','','success');
                                view(id, 'table');
                            }else{
                                Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                            }
                        },
                        error: function(error) {
                            Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                            console.error('เกิดข้อผิดพลาด:', error);
                        }
                    });
                }
            });
        }
        // จับปุ่มที่ถูกคลิกก่อน submit
        $('#incomplete_update button[type=submit]').on('click', function() {
            $('button[type=submit]', $(this).parents('form')).removeAttr('clicked');
            $(this).attr('clicked', 'true');
        });
</script>