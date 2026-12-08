{{-- ใบย้ายห้อง: ตามแบบ public/หนังสือย้ายห้องพักระหว่างสัญญาเช่า.docx --}}
@php
    $date = strtotime($room_change->change_date);
    $buildingName = fn ($b) => trim(preg_replace('/^ตึก\s*/u', '', (string) @$b->name)); // ชื่อตึกในฐานมีคำว่า "ตึก" นำหน้าอยู่แล้ว
    $money = fn ($v) => number_format((float) $v, 2);
    $total = $receipt ? $receipt->total_amount : 0;
@endphp
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ใบย้ายห้อง</title>
    <style>
        body {
            font-family: "Angsana New", "AngsanaUPC", "TH SarabunPSK", "TH Sarabun New", serif;
            font-size: 15pt;
            color: #000;
            margin: 0;
        }
        .page { padding: 10px 20px; }
        .title {
            text-align: center;
            color: #e00000;
            font-size: 20pt;
            font-weight: bold;
            margin: 0;
        }
        .subtitle {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            margin: 4px 0 6px;
        }
        .center { text-align: center; }
        p { margin: 1px 0; line-height: 1.35; }
        .fill {
            display: inline-block;
            border-bottom: 1px dotted #000;
            text-align: center;
            padding: 0 4px;
            min-width: 60px;
            line-height: 1.1;
        }
        ol { margin: 4px 0 4px 10px; padding-left: 30px; }
        ol li { line-height: 1.35; }
        .red { color: #e00000; }
        .u { text-decoration: underline; }
        .big-fee { color: #e00000; font-size: 20pt; font-weight: bold; font-family: Arial, sans-serif; }
        .indent { text-indent: 40px; }
        .bottom { display: flex; align-items: flex-end; gap: 20px; margin-top: 10px; }
        .box { border: 1px solid #000; padding: 6px 14px; width: 62%; box-sizing: border-box; }
        .box-row { display: flex; line-height: 1.3; }
        .box-row .label { flex: 1; border-bottom: 1px dotted #000; white-space: nowrap; overflow: hidden; }
        .box-row .amount { width: 175px; white-space: nowrap; text-align: right; flex-shrink: 0; }
        .box-row .amount span { display: inline-block; min-width: 80px; border-bottom: 1px dotted #000; text-align: right; }
        .sign { flex: 1; text-align: center; line-height: 2.2; padding-bottom: 20px; white-space: nowrap; }
        @media print {
            @page { size: A4 portrait; margin: 12mm 15mm; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .page { padding: 0; }
        }
    </style>
</head>
<body>
<div class="page">
    <p class="title">เอกสารเพิ่มเติมการโยกย้ายห้อง {{ @$branch->name }}</p>
    <p class="subtitle">(กรณีเปลี่ยนแปลงห้องเช่าระหว่างสัญญาเช่า)</p>
    <p class="center">
        วันที่ <span class="fill" style="min-width: 40px;">{{ date('j', $date) }}</span>
        เดือน <span class="fill" style="min-width: 110px;">{{ $month_thai[(int) date('n', $date)] }}</span>
        พ.ศ. <span class="fill" style="min-width: 60px;">{{ date('Y', $date) + 543 }}</span>
    </p>

    <p>
        ข้าพเจ้า <span class="fill" style="min-width: 220px;">{{ @$renter->prefix }} {{ @$renter->name }} {{ @$renter->surname }}</span>
        หมายเลขบัตรประชาชน <span class="fill" style="min-width: 150px;">{{ @$renter->id_card_number }}</span>
    </p>
    <p>
        สัญญาเช่าห้องเดิมเลขที่ <span class="fill">{{ @$room_change->old_room->name }}</span>
        ตึก <span class="fill" style="min-width: 40px;">{{ $buildingName($old_building) }}</span>
        เงินประกันจำนวน <span class="fill" style="min-width: 70px;">{{ $deposit !== null ? number_format($deposit) : '' }}</span>
        บาท มีความประสงค์แจ้งเปลี่ยนห้อง
    </p>
    <p>
        ย้ายห้องเช่าจากห้องเดิม ไปห้องใหม่ เลขที่ <span class="fill" style="min-width: 110px;">{{ @$room_change->new_room->name }}</span>
        ตึก <span class="fill" style="min-width: 100px;">{{ $buildingName($new_building) }}</span>
    </p>

    <p><b>ต้องปฏิบัติดังนี้</b></p>
    <ol>
        <li>ยินยอมชำระค่าธรรมเนียมย้ายห้อง จำนวนเงิน <span class="big-fee">1,000</span> <b>บาท ( หนึ่งพันบาทถ้วน ) ไม่เกี่ยวกับค่าเสียหาย</b></li>
        <li>ต้องจ่ายค่าเสียหายภายในห้องอย่างเช่น ทาสีเมื่อฝาผนังเปื้อนรอยกระดาษกาวหรืออย่างอื่นที่ชำรุด ต่างหาก</li>
        <li>ชำระค่าน้ำ-ไฟ ตามมิเตอร์ที่ใช้ คิดตามหน่วย</li>
        <li>ยินยอมให้ทางผู้ให้เช่าเริ่มต้นนับสัญญาเช่าใหม่นับตั้งแต่วันที่ เปลี่ยน / ย้ายห้อง</li>
        <li>ต้องเปลี่ยนสัญญาใหม่ทุกครั้งที่มีการเปลี่ยนห้องหรือเปลี่ยนตึก</li>
        <li class="red"><b><span class="u">( เมื่อผู้เช่าย้ายมาห้องใหม่แล้ว ต้องอยู่ให้ครบ…….…. เดือน จึงจะสามารถแจ้งย้ายออกได้ตามสัญญาเช่าและต้องแจ้งย้ายล่วงหน้า 1 เดือน )</span> <span class="u" style="color:#000;">และต้องแจ้งเป็นลายลักษณ์อักษรเท่านั้น</span></b></li>
        <li class="red"><b class="u">อยู่ไม่ครบสัญญายึดเงินประกันและต้องจ่ายค่าห้องต่างหากเต็มเดือน</b></li>
    </ol>
    <p class="indent">ทั้งนี้ เอกสารฉบับนี้เป็นสัญญาเพิ่มเติมการเช่า รายละเอียด และหลักเกณฑ์การเช่าอื่นๆ ให้ถือตามสัญญาเช่าหลักที่ได้ทำไว้ในตอนแรก</p>
    <p class="indent">ข้าพเจ้าได้อ่านและทำความเข้าใจเอกสารเพิ่มเติมสัญญาเช่าเรียบร้อยแล้ว ข้าพเจ้ายินยอมปฏิบัติตามสัญญาเช่าโดยไม่มีข้อโต้แย้งใดๆทั้งสินจึงได้ลงลายมือไว้เป็นหลักฐาน</p>

    <div class="bottom">
        <div class="box">
            <div class="box-row red" style="font-weight: bold;">
                <div style="flex: 1;">ค่าย้าย</div>
                <div class="amount"><b style="font-family: Arial, sans-serif; font-size: 13pt;">{{ $fee ? number_format($fee->price) : '-' }}</b> บาท</div>
            </div>
            <div class="box-row"><b>รายการค่าเสียหาย</b></div>
            <div class="box-row"><div class="label">ค่าห้อง</div></div>
            <div class="box-row">
                <div class="label">{{ $water ? $water->title : 'ค่าน้ำ' }}</div>
                <div class="amount">คิดเป็นเงิน<span>{{ $water ? $money($water->price) : '' }}</span>บาท</div>
            </div>
            <div class="box-row">
                <div class="label">{{ $electric ? $electric->title : 'ค่าไฟ' }}</div>
                <div class="amount">คิดเป็นเงิน<span>{{ $electric ? $money($electric->price) : '' }}</span>บาท</div>
            </div>
            @for ($i = 0; $i < max(5, count($others)); $i++)
                @php $item = $others[$i] ?? null; @endphp
                <div class="box-row">
                    <div class="label">{{ $i + 1 }}. {{ @$item->title }}</div>
                    <div class="amount">คิดเป็นเงิน<span>{{ $item ? ($item->discount == 1 ? '-' : '').$money($item->price) : '' }}</span>บาท</div>
                </div>
            @endfor
            <div class="box-row">
                <b>รวมค่าใช้จ่าย <span class="fill" style="min-width: 140px;">{{ $money($total) }}</span> บาท</b>
            </div>
        </div>
        <div class="sign">
            ลงชื่อ <span class="fill" style="min-width: 150px;"></span> ผู้เช่า<br>
            ( <span class="fill" style="min-width: 160px;">{{ @$renter->prefix }} {{ @$renter->name }} {{ @$renter->surname }}</span> )
        </div>
    </div>
</div>
</body>
</html>
