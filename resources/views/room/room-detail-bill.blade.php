{{-- หน้าชำระเงิน --}}
<div class="alert alert-success text-black p-2 mt-4 px-2" role="alert" style="font-size: large;">บิลเดือน {{ $bill_month }}</div>
   @foreach ($receipt as $key => $item_receipt)
       
        <table class="table table-detail table-bordered">
            <thead>
                <tr>
                    <th width="40%" style="vertical-align: middle;font-weight: 500;">สถานะบิล</th>
                    <th style="vertical-align: middle; font-weight: 500;">
                        <div style="display: flex; align-items: center; gap: 4px;">
                            @if ($item_receipt->ref_status_id == 6) {{-- ใบเสร็จที่ยกเลิก --}}
                                <i class="ti ti-square-x text-danger" style="font-size: 34px"></i>
                                <div>
                                    <span class="text-danger">ยกเลิกใบเสร็จ</span><br>
                                    <span style="font-weight: 500; font-size: smaller;">
                                        ออกเมื่อ {{ date('d/m/Y , H:i น.', strtotime($item_receipt->created_at)) }} โดย {{ $item_receipt->user->name }}
                                    </span>
                                </div>
                            @else
                                <i class="ti ti-checkbox text-success" style="font-size: 34px"></i>
                                <div>
                                    <span class="text-success">ชำระเงิน (ผ่านเคาน์เตอร์หอพัก)</span><br>
                                    <span style="font-weight: 500; font-size: smaller;">
                                        เมื่อ {{ date('d/m/Y , H:i น.', strtotime($item_receipt->created_at)) }} โดย {{ $item_receipt->user->name }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </th>

                </tr>
            </thead>
            <tbody>
                <tr>
                    <td> วันที่รับชำระเงิน </td>
                    <td>
                    @php
                        // วันที่ชำระจริง (payment_date) — ถ้าไม่มีค่อยใช้วันที่ออกใบเสร็จ
                        $paid_at = strtotime($item_receipt->payment_date ?: $item_receipt->created_at);
                        $englishDay = date('l', $paid_at);
                        $payment_channel_name = [1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'];
                    @endphp
                        {!! $days[$englishDay].' &nbsp;'.date('d/m/Y', $paid_at) !!}</td>
                </tr>
                <tr>
                    <td> ช่องทางการชำระเงิน </td>
                    <td>{{ $payment_channel_name[$item_receipt->payment_channel] ?? '-' }}</td>
                </tr>
            </tbody>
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
                @foreach ($item_receipt->payment_list as $key => $item_payment_list)
                    <tr>
                        <td class="{{$item_payment_list->discount == 1 ? "text-danger fw-bold" : ""}}">
                            {{ $item_payment_list->title }}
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
        <div class="my-2 mx-2"><b>หมายเหตุ : </b>{!! filled($item_receipt->remark) ? nl2br(e($item_receipt->remark)) : '-' !!}</div>
        <div class="modal-footer rounded-0 justify-content-start mt-2 pb-0">
            <button type="button" class="btn btn-label-primary waves-effect" onclick="printPdf({{$item_receipt->id}})"><span
                    class="ti-sm ti ti-printer me-2"></span>พิมพ์ใบเสร็จรับเงิน</button>
        </div>
        @if(!$loop->last)
            <hr class="mb-4">
        @endif
@endforeach    
   @foreach ($invoice as $key => $item_invoice)
       
        <table class="table table-detail table-bordered">
            <thead>
                <tr>
                    <th width="40%" style="vertical-align: middle;font-weight: 500;">สถานะบิล </th>
                    <th style="vertical-align: middle; font-weight: 500;">
                        <div style="display: flex; align-items: center; gap: 4px;">
                            @if($item_invoice->ref_status_id == 7)
                                <span class="mx-2 badge bg-label-danger">ค้างชำระ</span>
                            @elseif($item_invoice->ref_status_id == 2)
                                <i class="ti ti-mail" style="font-size: 34px; color: #ff9f43;"></i>
                                <div>
                                    <span style="color: #ff9f43;">ชำระเงิน (โดยพนักงาน)</span><br>
                                    <span style="font-weight: 500; font-size: smaller;">
                                        เมื่อ {{ date('d/m/Y , H:i น.', strtotime($item_invoice->created_at)) }} โดย {{ $item_invoice->user->name }}
                                    </span>
                                </div>
                            @else
                                {{-- สถานะอื่น (เช่น รอคอนเฟิร์มบิล, บิลหนี้สูญ) ยังไม่ได้ชำระ แสดงชื่อสถานะตามจริง --}}
                                <span class="mx-2 badge bg-label-secondary">{{ $item_invoice->status->name ?? '-' }}</span>
                            @endif
                        </div>
                    </th>

                </tr>
            </thead>
            <tbody>

                @if($item_invoice->ref_status_id != 2)
                @else
                                    
                    <tr>
                        <td> วันที่รับชำระเงิน </td>
                        <td>
                        @php
                            $date = new DateTime(date('Y-m-d', strtotime($item_invoice->created_at)));
                            $englishDay = $date->format('l');
                            
                        @endphp
                            {!! $days[$englishDay].' &nbsp;'.date('d/m/Y', strtotime($item_invoice->created_at)) !!}</td>
                    </tr>
                    <tr>
                        <td> ช่องทางการชำระเงิน </td>
                        <td>{{ [1 => 'เงินสด', 2 => 'โอนเงิน', 3 => 'หักจากเงินประกัน'][$item_invoice->payment_channel] ?? '-' }}</td>
                    </tr>
                @endif
            </tbody>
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
                @foreach ($item_invoice->payment_list as $key => $item_payment_list)
                    <tr>
                        <td class="{{$item_payment_list->discount == 1 ? "text-danger fw-bold" : ""}}">
                            {{ $item_payment_list->title }}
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
                    <th class=" mb-0 fw-bold" style="color: #000 !important;">
                    {{ number_format($amount) }}
                    </th>
                </tr>
                <tr>
                    <th style="color: #28c76f !important;">ชำระมาแล้ว</th>
                    <th class="fw-bold" style="color: #28c76f !important;">{{ number_format($item_invoice->paid_amount) }}</th>
                </tr>
                <tr>
                    <th style="color: #ea5455 !important;">ยอดค้างชำระ</th>
                    <th class="fw-bold" style="color: #ea5455 !important;">{{ number_format($amount - $item_invoice->paid_amount) }}</th>
                </tr>
            </tfoot>
        </table>
        <div class="my-2 mx-2"><b>หมายเหตุ : </b>{!! filled($item_invoice->remark) ? nl2br(e($item_invoice->remark)) : '-' !!}</div>
        <div class="modal-footer rounded-0 justify-content-start mt-2 pb-0">
            <button type="button" class="btn btn-label-primary waves-effect" onclick="printPdfInvoice({{$item_invoice->id}})"><span
                    class="ti-sm ti ti-printer me-2"></span>พิมพ์ใบแจ้งหนี้</button>
            @if($item_invoice->ref_type_id == 1 && in_array($item_invoice->ref_status_id, [2, 7]) && ($amount - $item_invoice->paid_amount) > 0)
                <button type="button" class="btn btn-info waves-effect" onclick="openBillPayment()"><span
                        class="ti-sm ti ti-report-money me-2"></span>ชำระบิล</button>
            @endif
        </div>
        @if($item_invoice->ref_type_id == 1 && in_array($item_invoice->ref_status_id, [2, 7]) && ($amount - $item_invoice->paid_amount) > 0)
            @include('room.bill-payment-form', [
                'invoice' => $item_invoice,
                'contract' => $item_invoice->pay_contract,
                'bank' => $bank,
                'receipt_total_amount' => $item_invoice->paid_amount,
                'fine_price' => $item_invoice->fine_price,
            ])
        @endif
        @if(!$loop->last)
            <hr class="mb-4">
        @endif
@endforeach
<div class="mb-3"></div>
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
    function printPdfInvoice(id) {
        $.ajax({
            url: '/pdf/invoice/'+id,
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
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let messages = '';
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        messages += value + '<br>';
                    });

                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        html: messages,
                        icon: 'error',
                    });
                } else {
                    Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                    console.error('เกิดข้อผิดพลาด:', xhr);
                }
            }
        });
    }
</script>