@php
    $color = '#7367f0';
    $req = request();
    $has_filter = filled($req->search)
        || (filled($req->ref_status_id) && $req->ref_status_id != 'all')
        || (filled($req->building) && $req->building != 'all')
        || (filled($req->floor) && $req->floor != 'all');
    $thai_months = ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'];
    $month_label = '';
    if ($req->month && str_contains($req->month, '-')) {
        [$y, $m] = explode('-', $req->month);
        $month_label = $thai_months[(int) $m - 1] . ' ' . $y;
    }
@endphp
<div class="text-center py-5 px-3" style="background-color: #f8f9fc;">
    <svg width="220" height="150" viewBox="0 0 220 150" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <ellipse cx="60" cy="105" rx="34" ry="14" fill="{{ $color }}" opacity=".08" transform="rotate(-25 60 105)"/>
        <ellipse cx="160" cy="105" rx="34" ry="14" fill="{{ $color }}" opacity=".08" transform="rotate(25 160 105)"/>
        <circle cx="110" cy="75" r="68" fill="{{ $color }}" opacity=".08"/>
        <circle cx="40" cy="20" r="5" fill="{{ $color }}" opacity=".15"/>
        <circle cx="176" cy="24" r="3" fill="{{ $color }}" opacity=".15"/>
        <circle cx="186" cy="84" r="6" fill="{{ $color }}" opacity=".12"/>
        {{-- ใบแจ้งหนี้ --}}
        <path d="M82 28 H138 V118 L131 113 L124 118 L117 113 L110 118 L103 113 L96 118 L89 113 L82 118 Z" fill="#fff" stroke="{{ $color }}" stroke-width="5" stroke-linejoin="round" opacity=".9"/>
        <rect x="93" y="42" width="34" height="5" rx="2.5" fill="{{ $color }}"/>
        <rect x="93" y="56" width="22" height="3.5" rx="1.75" fill="{{ $color }}" opacity=".5"/>
        <rect x="119" y="56" width="8" height="3.5" rx="1.75" fill="{{ $color }}" opacity=".5"/>
        <rect x="93" y="66" width="22" height="3.5" rx="1.75" fill="{{ $color }}" opacity=".5"/>
        <rect x="119" y="66" width="8" height="3.5" rx="1.75" fill="{{ $color }}" opacity=".5"/>
        <rect x="93" y="76" width="22" height="3.5" rx="1.75" fill="{{ $color }}" opacity=".5"/>
        <rect x="119" y="76" width="8" height="3.5" rx="1.75" fill="{{ $color }}" opacity=".5"/>
        <path d="M93 90 H127" stroke="{{ $color }}" stroke-width="2" stroke-dasharray="3 3"/>
        @if ($has_filter)
            <circle cx="152" cy="110" r="20" fill="{{ $color }}" stroke="#fff" stroke-width="4"/>
            <circle cx="149" cy="107" r="7" fill="none" stroke="#fff" stroke-width="3.5"/>
            <path d="M154 112 L160 118" stroke="#fff" stroke-width="3.5" stroke-linecap="round"/>
        @else
            <circle cx="152" cy="110" r="20" fill="{{ $color }}" stroke="#fff" stroke-width="4"/>
            <path d="M152 101 V119 M143 110 H161" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
        @endif
    </svg>

    @if ($has_filter)
        <h5 class="mt-4 mb-2 fw-bold">ไม่พบบิลค่าเช่าที่ตรงกับเงื่อนไข</h5>
        <p class="text-muted mb-0">ลองเปลี่ยนคำค้นหา สถานะ อาคาร หรือชั้น แล้วค้นหาอีกครั้ง</p>
    @else
        <h5 class="mt-4 mb-2 fw-bold">ยังไม่มีบิลค่าเช่า{{ $month_label ? 'ของเดือน'.$month_label : '' }}</h5>
        <p class="text-muted mb-0">ยังไม่มีการสร้างบิลค่าเช่าในเดือนที่เลือก</p>
    @endif
</div>
