        {{-- อันนี้แหละ หน้า สัญญาเช่า -> แสดงข้อมูลสัญญา --}}
        {{-- อันนี้แหละ หน้า สัญญาเช่า -> แสดงข้อมูลสัญญา --}}
        {{-- อันนี้แหละ หน้า สัญญาเช่า -> แสดงข้อมูลสัญญา --}}

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0" style="color: black;">ข้อมูลสัญญา</h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-primary" onclick="printRentalContract()">
                    <span>
                        <i class="ti ti-printer"></i> พิมพ์สัญญาเช่า
                    </span>
                </button>
                @can('permission', \App\Models\Permission::CONTRACT_EDIT)
                    <button type="button" class="btn btn-warning" onclick="edit_contract({{ $contract->contract_id }})">
                        <span>
                            <i class="ti ti-pencil"></i> แก้ไขข้อมูลสัญญา
                        </span>
                    </button>
                @else
                    <button type="button" class="btn btn-warning" disabled title="ไม่มีสิทธิ์แก้ไขสัญญาเช่า">
                        <span>
                            <i class="ti ti-pencil"></i> แก้ไขข้อมูลสัญญา
                        </span>
                    </button>
                @endcan
            </div>
        </div>

        {{-- iframe ซ่อนไว้สำหรับพิมพ์สัญญาเช่า (พิมพ์ในแท็บเดิม ไม่เปิดหน้าต่างใหม่) --}}
        <iframe id="rentalContractPrintFrame" style="position:absolute; width:0; height:0; border:0; visibility:hidden;"></iframe>
        <script>
            function printRentalContract() {
                var frame = document.getElementById('rentalContractPrintFrame');
                frame.onload = function () {
                    frame.contentWindow.focus();
                    frame.contentWindow.print();
                };
                frame.src = "{{ route('room.print-rental-contract', $room->id) }}";
            }
        </script>
        <style>
        .table-detail td, .table-detail th {
            color: black;
        }
        </style>
            <table class="table table-detail table-bordered mb-4">
                <tbody>
                    <tr>
                        <td width="70%">ชื่อผู้เข้าพัก</td>
                        <td>{{ @$contract->renter->prefix.' '.@$contract->renter->name.' '.@$contract->renter->surname }}</td>
                    </tr>
                    <tr>
                        <td>เลขบัตรประชาชน/Passport</td>
                        <td>{{ @$contract->id_card_number }}</td>
                    </tr>
                    <tr>
                        <td>เบอร์โทร</td>
                        <td>{{ @$contract->phone }}</td>
                    </tr>
                    <tr>
                        <td>วันที่ทำสัญญา</td>
                        <td>{{ date('d/m/Y', strtotime(@$contract->contract_date)) }}</td>
                    </tr>
                    <tr>
                        <td>ระยะเวลาสัญญา</td>
                        <td>{{ @$contract->period }} เดือน</td>
                    </tr>
                    <tr>
                        <td>วันที่สิ้นสุดสัญญา</td>
                        <td>{{ @$contract_date_to }}</td>
                    </tr>
                    <tr>
                        <td>ค่าเช่าห้อง</td>
                        {{-- ค่าเช่าห้อง + เฟอร์นิเจอร์/แอร์ เฉพาะที่สัญญาเลือกเอา --}}
                        <td>{{ @number_format(\App\Services\RoomRentLines::total($room, @$contract ?: null)) }}</td>
                    </tr>
                    <tr>
                        <td>เลขมิเตอร์น้ำประปา (เข้าพัก)</td>
                        <td>{{ isset($contract->water_meter_start_living) ? (int) $contract->water_meter_start_living.' หน่วย' : '-' }}</td>
                    </tr>
                    <tr>
                        <td>เลขมิเตอร์ค่าไฟ (เข้าพัก)</td>
                        <td>{{ isset($contract->electricity_meter_start_living) ? (int) $contract->electricity_meter_start_living.' หน่วย' : '-' }}</td>
                    </tr>
                    <tr>
                        <td>หมายเหตุ</td>
                        <td>{{ $contract->remark }}</td>
                    </tr>
                </tbody>
            </table>

        @if (count($room_changes) > 0)
            <h5 class="mb-3" style="color: black;">ข้อมูลย้ายห้อง</h5>
            <table class="table table-detail table-bordered mb-4">
                <thead>
                    <tr>
                        <th>ห้องเดิม</th>
                        <th>ห้องที่ย้าย</th>
                        <th>วันที่ย้ายห้อง</th>
                        <th width="1%"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($room_changes as $room_change)
                        <tr>
                            <td>{{ @$room_change->old_room->name }}</td>
                            <td>{{ @$room_change->new_room->name }}</td>
                            <td>{{ date('d/m/Y', strtotime($room_change->change_date)) }}</td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-sm btn-label-primary waves-effect" onclick="printChangeRoom({{ $room_change->id }})">
                                    <i class="ti ti-printer me-1"></i> พิมพ์ใบย้ายห้อง
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        
        @php
            // ยอดชำระจริงของเงินประกัน+ค่าจอง: ไม่นับใบเสร็จที่ถูกยกเลิก (status 6)
            $paid_deposit_and_jong = $receipt_deposit_and_jong->where('ref_status_id', '!=', 6)->sum->total_amount;

            // ค่าคีย์การ์ด/รายการอื่นในบิลค่าประกัน (ไม่ใช่ "เงินประกันห้อง"): นับในยอดค้าง แต่ไม่แสดงเป็นยอดเงินประกัน/ยอดที่ชำระ (สีเขียว)
            // ส่วนที่ชำระเกินยอดเงินประกัน (รวมหักค่าจอง) ถือว่าเป็นรายการอื่น
            // แถวที่ "เพิ่มรายการ" ตอนชำระ = ค่าใช้จ่ายเพิ่ม เหมือนค่าคีย์การ์ด: ไม่นับเป็นเงินประกัน และไม่ลดยอดค้าง
            $pi_dep_items = @$rent_bill ? collect($rent_bill->depositItemBreakdown())->filter(fn ($i) => !\App\Models\PaymentList::isDepositExtra($i['title'])) : collect();
            $pi_deposit_only = $pi_dep_items->sum('price');
            $pi_dep_paid_by_receipt = $pi_dep_items->sum('paid') - $pi_dep_items->sum('from_booking'); // เงินประกันที่ชำระผ่านใบเสร็จ
            $pi_keycard_paid = @$rent_bill ? max(0, $rent_bill->total_paid_amount - $pi_dep_paid_by_receipt) : 0; // ยอดที่ชำระแต่ไม่ใช่เงินประกัน (ค่าคีย์การ์ด/รายการอื่น/รายการที่เพิ่ม)
            $pi_added_paid = @$rent_bill ? $rent_bill->depositAddedRowsPaid() : 0;
            $paid_for_bills = $paid_deposit_and_jong - $pi_added_paid; // ยอดที่ชำระเข้าบิล (ไม่รวมรายการที่เพิ่มตอนชำระ) ใช้คิดยอดค้าง
        @endphp
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0" style="color: black;">ข้อมูลเงินประกันห้อง</h5>
            <button class="btn btn-warning" onclick="openDe({{ @$rent_bill->id }} , {{ $contract->contract_id }})"
                role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-contract-edit" aria-controls="navs-pills-top-contract-edit" aria-selected="false" tabindex="-1"
                @if(($invoice_deposit_and_jong->sum->total_amount) <= $paid_for_bills)
                    disabled
                @elsecannot('permission', \App\Models\Permission::DEPOSIT_PAYMENT)
                    disabled title="ไม่มีสิทธิ์ชำระเงินค่าประกัน"
                @endif
                >
                <span>
                    <i class="ti ti-pencil"></i> แก้ไขการชำระเงิน
                </span>
            </button>
        </div>

        {{-- การ์ดข้อมูลการชำระเงิน (แบบเดียวกับ form ชำระค่าประกัน room-deposit-form) --}}
        @if (@$rent_bill)
            @php
                $pi_booking = 0; // หักจากค่าจอง
                foreach ($rent_bill->payment_list as $bl) {
                    if ($bl['discount'] == 1 && $bl['title'] === 'หักจากค่าจองห้องพัก') {
                        $pi_booking += $bl['price'];
                    }
                }
                $pi_gross      = $pi_deposit_only;                  // ค่าประกันเต็ม (ไม่รวมค่าคีย์การ์ด)
                $pi_paid       = $rent_bill->total_paid_amount - $pi_keycard_paid; // ชำระแล้ว เฉพาะส่วนเงินประกัน
                $pi_balance    = collect($rent_bill->depositItemBreakdown())->sum('remaining'); // ค้างชำระ (รวมค่าคีย์การ์ด ไม่นับรายการที่เพิ่มตอนชำระ)
                $pi_bookingPct = $pi_gross > 0 ? ($pi_booking / $pi_gross) * 100 : 0;
                $pi_paidPct    = $pi_gross > 0 ? ($pi_paid / $pi_gross) * 100 : 0;
            @endphp
            <div class="mb-4" style="border: 1px solid #59d57a; border-radius: 6px; overflow: hidden;">
                <div class="p-2 fw-bold" style="background-color: #eaf4ff; color: #566a7f; text-align: center; font-size: 16px;">
                    ข้อมูลการชำระเงิน
                </div>
                <div class="p-4">
                    <div class="text-center mb-3" style="font-size: 17px; color: #566a7f;">
                        ค้างชำระ <span class="fw-bold text-danger" style="font-size: 24px;">{{ number_format($pi_balance) }}</span> บาท
                    </div>
                    <div class="progress" style="height: 50px; border-radius: 6px; background-color: #e9ecef;">
                        @if ($pi_booking > 0)
                            <div class="progress-bar px-1" role="progressbar" style="width: {{ $pi_bookingPct }}%; background-color: #28c76f; font-size: 16px; line-height: 1.2; white-space: nowrap; overflow: visible; text-align: center;">
                                จอง ฿{{ number_format($pi_booking) }}
                            </div>
                        @endif
                        @if ($pi_paid > 0)
                            <div class="progress-bar px-1" role="progressbar" style="width: {{ $pi_paidPct }}%; background-color: #198754; font-size: 16px; line-height: 1.2; white-space: nowrap; overflow: visible; text-align: center;">
                                {{ $pi_booking > 0 ? 'ชำระเพิ่ม' : 'ชำระ' }} ฿{{ number_format($pi_paid) }}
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

{{--  --}}
            @if($paid_deposit_and_jong > 0)
                <h5 class="text-center text-success">ชำระเงินแล้ว&nbsp; <span>
                    {{ number_format($paid_deposit_and_jong - $pi_keycard_paid) }}
                    {{-- {{ number_format($invoice->room_for_rent->room->rent + $invoice->water_amount+$invoice->electricity_amount) }} --}}
                    </span> &nbsp;บาท
                </h5>
            @endif
            @if($receipt_wait_for_confirm->sum->total_amount > 0)
                <h5 class="text-center text-warning">ยอดรอคอนเฟิร์มบิล&nbsp; <span>
                    {{ number_format($receipt_wait_for_confirm->sum->total_amount) }}
                    {{-- {{ number_format($invoice->room_for_rent->room->rent + $invoice->water_amount+$invoice->electricity_amount) }} --}}
                    </span> &nbsp;บาท
                </h5>
            @endif
            @if(($invoice_deposit_and_jong->sum->total_amount) > $paid_for_bills)
                <h5 class="text-center text-danger">ยอดค้างชำระเงินทั้งหมด&nbsp; <span>
                    {{ number_format(($invoice_deposit_and_jong->sum->total_amount) - $paid_for_bills) }}
                    {{-- {{ number_format($invoice->room_for_rent->room->rent + $invoice->water_amount+$invoice->electricity_amount) }} --}}
                    </span> &nbsp;บาท
                </h5>
            @endif

        {{-- @else

        <h5 class="text-center text-success">ชำระเงินแล้ว&nbsp;
            {{ number_format($contract->security_deposit) }} &nbsp;บาท
        </h5> --}}
        
{{--  --}}

    @foreach ($receipt as $key => $item_receipt)
        @if ($item_receipt->ref_status_id == 6)
        {{-- ใบเสร็จที่ถูกยกเลิก: พาเนลสีชมพูพับเก็บได้ --}}
        <div class="mb-3" style="border: 1px solid #f1aeb5; border-radius: 5px; overflow: hidden;">
            <div class="d-flex justify-content-between align-items-center p-3" style="background-color: #fdeaec; cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#canceled-receipt-{{ $item_receipt->id }}" role="button" aria-expanded="false">
                <span class="text-danger" style="font-weight: 500;">
                    บิลยกเลิกแล้ว : {{ $item_receipt->receipt_number }} &nbsp;|&nbsp; เหตุผลการยกเลิก : {{ $item_receipt->cancel_remark }}
                </span>
                <span class="text-danger" style="white-space: nowrap;">
                    {{ $item_receipt->user->name }} <i class="ti ti-chevron-down ms-2"></i>
                </span>
            </div>
            <div id="canceled-receipt-{{ $item_receipt->id }}" class="collapse">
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
                                    <span style="color: black; font-weight: 500;">รับชำระโดย</span> &nbsp; &nbsp; &nbsp; {{ $item_receipt->user->name }}<br>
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
                            @php $c_amount = 0; @endphp
                            @foreach ($item_receipt->payment_list as $c_payment_list)
                            <tr>
                                <td class="{{$c_payment_list->discount == 1 ? "text-danger fw-bold" : ""}}">{{ $c_payment_list->title }}</td>
                                @if ($c_payment_list->discount == 1)
                                    @php $c_amount -= $c_payment_list->price; @endphp
                                    <td class="text-danger fw-bold">{{ number_format(0-$c_payment_list->price) }}</td>
                                @else
                                    @php $c_amount += $c_payment_list->price; @endphp
                                    <td>{{ number_format($c_payment_list->price) }}</td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>รวม</th>
                                <th class="mb-0 fw-bold" style="color: #28c76f !important;">{{ number_format($c_amount) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="mt-3" style="color: black;">หมายเหตุ : {{ $item_receipt->remark }}</div>
                    <div class="text-danger mt-2" style="font-weight: 500;">เหตุผลการยกเลิก : {{ $item_receipt->cancel_remark }}</div>
                </div>
            </div>
        </div>
        @else
        <div class="p-4 mb-2" style="border: 1px solid #59d57a;border-radius: 5px;">
        <p align="right" style="color: black; font-weight: 500;">เลขที่ใบเสร็จ: &nbsp; <span class="text-success">{{ $item_receipt->receipt_number }}</span></p>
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
                                    @php
                                        $date = new DateTime(date('Y-m-d', strtotime($item_receipt->created_at)));
                                        $englishDay = $date->format('l');
                                        
                                    @endphp
                                        <span style="color: black; font-weight: 500;">วันที่รับชำระเงิน</span> &nbsp; &nbsp; &nbsp; {!! $days[$englishDay].' &nbsp;'.date('d/m/Y', strtotime($item_receipt->created_at)) !!}<br>
                                        <span style="color: black; font-weight: 500;">ช่องทางการชำระเงิน</span> &nbsp; &nbsp; &nbsp; {{ $item_receipt->payment_channel == 1 ? "เงินสด": "โอนเงิน"; }}<br>
                                        <span style="color: black; font-weight: 500;">รับชำระโดย</span> &nbsp; &nbsp; &nbsp; {{ $item_receipt->user->name }}<br>
                                        <span style="font-weight: 500;">สถานะ &nbsp; &nbsp; &nbsp; </span><span class="text-{{ $item_receipt->status->color }}">{{ $item_receipt->status->name }}</span>
                                        &nbsp;
                        </td>
                        
                    </tr>
                </thead>
            </table>
            <table class="table table-detail table-bordered mt-4">
                <thead>
                    <tr>
                        <th width="70%" style="vertical-align: middle;font-weight: 500;">รายการ</th>
                        <th style="vertical-align: middle;font-weight: 500;">
                            จำนวนเงิน (บาท)
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $amount = 0;
                    @endphp
                    @foreach ($item_receipt->payment_list as $item_payment_list)
                    <tr>
                        <td class="{{$item_payment_list->discount == 1 ? "text-danger fw-bold" : ""}}">
                            {{ $item_payment_list->title }}
                            @if($item_payment_list->unit > 0 && $key == 1)    
                                {{ number_format($item_payment_list->unit) }} = {{ $item_payment_list->unit - 0 }} ยูนิต)
                            @endif
                        </td>

                            @if ($item_payment_list->discount == 1)
                                @php
                                    $amount -= $item_payment_list->price;
                                @endphp
                                <td class="text-danger fw-bold">{{ number_format(0-$item_payment_list->price) }}</td>

                            @else
                                @php    
                                $amount += $item_payment_list->price;
                                @endphp
                                <td>{{ number_format($item_payment_list->price) }}</td>
                            @endif
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th>รวม</th>
                        <th class=" mb-0 fw-bold" style="color: #28c76f !important;">
                        {{ number_format($amount) }}
                        </th>
                    </tr>
                </tfoot>
            </table>
            @if ($item_receipt->remark)
                <div class="mt-3" style="color: black;"><b>หมายเหตุ :</b> {{ $item_receipt->remark }}</div>
            @endif
            {{--  --}}
            <div class="modal-footer rounded-0 justify-content-between mt-2 pb-0">
                <button type="button" class="btn btn-label-primary waves-effect" onclick="printPdf({{$item_receipt->id}})"><span
                        class="ti-sm ti ti-printer me-2"></span>พิมพ์ใบเสร็จรับเงิน</button>
                @if ($item_receipt->ref_status_id != 6)
                    <button type="button" class="btn btn-danger waves-effect" onclick="cancelDepositReceipt({{$item_receipt->id}})"><span
                            class="ti-sm ti ti-x me-2"></span>ยกเลิกใบเสร็จ</button>
                @endif
            </div>
            {{--  --}}
            @if ($key+1 < count($receipt) ?? 0)
                <hr class="mb-4">
            @endif
            {{--  --}}
        </div>
        @endif

    @endforeach
    @if (@$receipt_jong && Gate::allows('permission', \App\Models\Permission::BOOKING_VIEW))

        <h5 class="my-4" style="color: black;">ข้อมูลค่าจองห้อง</h5>
        <div class="p-4" style="border: 1px solid #59d57a;border-radius: 5px;">
        <p align="right" style="color: black; font-weight: 500;">เลขที่ใบเสร็จ: &nbsp; <span class="text-success">{{ $receipt_jong->receipt_number }}</span></p>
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
                                    @php
                                        $date = new DateTime(date('Y-m-d', strtotime($receipt_jong->created_at)));
                                        $englishDay = $date->format('l');
                                        
                                    @endphp
                                        <span style="color: black; font-weight: 500;">วันที่รับชำระเงิน</span> &nbsp; &nbsp; &nbsp; {!! $days[$englishDay].' &nbsp;'.date('d/m/Y', strtotime($receipt_jong->created_at)) !!}<br>
                                        <span style="color: black; font-weight: 500;">ช่องทางการชำระเงิน</span> &nbsp; &nbsp; &nbsp; {{ $receipt_jong->payment_channel == 1 ? "เงินสด": "โอนเงิน"; }}<br>
                                        <span style="color: black; font-weight: 500;">รับชำระโดย</span> &nbsp; &nbsp; &nbsp; {{ $receipt_jong->user->name }}<br>
                                        &nbsp;
                        </td>
                        
                    </tr>
                </thead>
            </table>
            <table class="table table-detail table-bordered mt-4">
                <thead>
                    <tr>
                        <th width="70%" style="vertical-align: middle;font-weight: 500;">รายการ</th>
                        <th style="vertical-align: middle;font-weight: 500;">
                            จำนวนเงิน (บาท)
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $amount = 0;
                    @endphp
                    @foreach ($receipt_jong->payment_list as $item_payment_list)
                    <tr>
                        <td class="{{$item_payment_list->discount == 1 ? "text-danger fw-bold" : ""}}">
                            {{ $item_payment_list->title }}
                            @if($item_payment_list->unit > 0 && $key == 1)    
                                {{ number_format($item_payment_list->unit) }} = {{ $item_payment_list->unit - 0 }} ยูนิต)
                            @endif
                        </td>

                            @if ($item_payment_list->discount == 1)
                                @php
                                    $amount -= $item_payment_list->price;
                                @endphp
                                <td class="text-danger fw-bold">{{ number_format(0-$item_payment_list->price) }}</td>

                            @else
                                @php    
                                $amount += $item_payment_list->price;
                                @endphp
                                <td>{{ number_format($item_payment_list->price) }}</td>
                            @endif
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th>รวม</th>
                        <th class=" mb-0 fw-bold" style="color: #28c76f !important;">
                        {{ number_format($amount) }}
                        </th>
                    </tr>
                </tfoot>
            </table>
            {{--  --}}
            <div class="modal-footer rounded-0 justify-content-start mt-2 pb-0">
                <button type="button" class="btn btn-label-primary waves-effect" onclick="printPdf({{$receipt_jong->id}})"><span
                        class="ti-sm ti ti-printer me-2"></span>พิมพ์ใบเสร็จรับเงิน</button>
            </div>
            {{--  --}}
            {{-- @if ($key+1 < count($receipt))
                <hr class="mb-4">
            @endif --}}
            {{--  --}}
        </div>
    @endif
<iframe id="print-iframe" style="display: none;"></iframe>                   
<script>
    function printPdf(id) {
        $.ajax({
            url: '/pdf/receipt/'+id,
            type: 'GET',
            success: function(html) {
                const iframe = document.getElementById('print-iframe');
                const doc = iframe.contentWindow.document;
                doc.open();
                doc.write(html);
                doc.close();

                // รอโหลดก่อนค่อยพิมพ์
                iframe.onload = function () {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                };
            },
            error: function(xhr) {
                alert('เกิดข้อผิดพลาด');
                console.error(xhr.responseText);
            }
        });
    }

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
                    success: function(response) {
                        if (response == true) {
                            Swal.fire('ยกเลิก ใบเสร็จ เรียบร้อยแล้ว', '', 'success');
                            if (typeof get_contract === 'function') {
                                get_contract(); // รีเฟรชข้อมูลสัญญา
                            }
                        } else {
                            Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let messages = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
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
</script>