@php
    // @include('layout/empty-state', ['title' => '...', 'subtitle' => '...'])
    $color = $color ?? '#7367f0';
    $title = $title ?? 'ไม่พบข้อมูล';
    $subtitle = $subtitle ?? 'ลองเปลี่ยนเงื่อนไขการค้นหา หรือเลือกช่วงเวลาอื่น';
@endphp
<div class="text-center py-5 px-3" style="background-color: #f8f9fc;">
    <svg width="220" height="150" viewBox="0 0 220 150" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <ellipse cx="60" cy="105" rx="34" ry="14" fill="{{ $color }}" opacity=".08" transform="rotate(-25 60 105)"/>
        <ellipse cx="160" cy="105" rx="34" ry="14" fill="{{ $color }}" opacity=".08" transform="rotate(25 160 105)"/>
        <circle cx="110" cy="75" r="68" fill="{{ $color }}" opacity=".08"/>
        <circle cx="40" cy="20" r="5" fill="{{ $color }}" opacity=".15"/>
        <circle cx="176" cy="24" r="3" fill="{{ $color }}" opacity=".15"/>
        <circle cx="186" cy="84" r="6" fill="{{ $color }}" opacity=".12"/>
        {{-- เอกสาร --}}
        <path d="M82 28 H124 L138 42 V118 H82 Z" fill="#fff" stroke="{{ $color }}" stroke-width="5" stroke-linejoin="round" opacity=".9"/>
        <path d="M124 28 V42 H138" fill="none" stroke="{{ $color }}" stroke-width="4" stroke-linejoin="round"/>
        <rect x="93" y="52" width="34" height="4" rx="2" fill="{{ $color }}" opacity=".5"/>
        <rect x="93" y="64" width="34" height="4" rx="2" fill="{{ $color }}" opacity=".5"/>
        <rect x="93" y="76" width="22" height="4" rx="2" fill="{{ $color }}" opacity=".5"/>
        {{-- แว่นขยาย --}}
        <circle cx="152" cy="110" r="20" fill="{{ $color }}" stroke="#fff" stroke-width="4"/>
        <circle cx="149" cy="107" r="7" fill="none" stroke="#fff" stroke-width="3.5"/>
        <path d="M154 112 L160 118" stroke="#fff" stroke-width="3.5" stroke-linecap="round"/>
    </svg>

    <h5 class="mt-4 mb-2 fw-bold">{{ $title }}</h5>
    @if ($subtitle)
        <p class="text-muted mb-0">{{ $subtitle }}</p>
    @endif
</div>
