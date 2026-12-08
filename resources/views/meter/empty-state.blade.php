@php
    // $type = 'water' | 'electricity'
    $color = $type == 'water' ? '#3b82f6' : '#ea5455';
    $meter_label = $type == 'water' ? 'มิเตอร์น้ำ' : 'มิเตอร์ไฟ';
    $is_current_month = $search_month == date('m') && $search_year == date('Y');
@endphp
<div class="text-center py-5 px-3" style="background-color: #f8f9fc;">
    <svg width="220" height="150" viewBox="0 0 220 150" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <ellipse cx="60" cy="105" rx="34" ry="14" fill="{{ $color }}" opacity=".08" transform="rotate(-25 60 105)"/>
        <ellipse cx="160" cy="105" rx="34" ry="14" fill="{{ $color }}" opacity=".08" transform="rotate(25 160 105)"/>
        <circle cx="110" cy="75" r="68" fill="{{ $color }}" opacity=".08"/>
        <circle cx="40" cy="20" r="5" fill="{{ $color }}" opacity=".15"/>
        <circle cx="176" cy="24" r="3" fill="{{ $color }}" opacity=".15"/>
        <circle cx="186" cy="84" r="6" fill="{{ $color }}" opacity=".12"/>
        <circle cx="110" cy="75" r="46" fill="#fff" stroke="{{ $color }}" stroke-width="7" opacity=".9"/>
        @for ($i = 0; $i < 5; $i++)
            <rect x="{{ 85 + $i * 10.5 }}" y="54" width="8" height="11" rx="1.5" fill="none" stroke="{{ $color }}" stroke-width="1.8"/>
        @endfor
        @if ($type == 'water')
            <path d="M110 76 C104 84 101 89 101 93 a9 9 0 0 0 18 0 C119 89 116 84 110 76 Z" fill="{{ $color }}"/>
        @else
            <path d="M113 74 L102 91 H110 L107 104 L118 86 H110 Z" fill="{{ $color }}"/>
        @endif
        <circle cx="152" cy="110" r="20" fill="{{ $color }}" stroke="#fff" stroke-width="4"/>
        <path d="M152 101 V119 M143 110 H161" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
    </svg>

    @if ($is_current_month)
        <h5 class="mt-4 mb-2 fw-bold">ยังไม่มีมิเตอร์ของเดือนปัจจุบัน</h5>
        <p class="text-muted mb-4">กรุณากดปุ่ม "สร้างมิเตอร์เดือนปัจจุบัน" เพื่อสร้าง{{ $meter_label }}สำหรับเดือนนี้</p>
        <button type="button" class="btn btn-warning btn-lg waves-effect waves-light" onclick="createCurrentMonthMeter()">
            <i class="ti ti-circle-plus me-2"></i>
            สร้างมิเตอร์เดือนปัจจุบัน
        </button>
    @else
        <h5 class="mt-4 mb-2 fw-bold">ไม่มีข้อมูลมิเตอร์ของเดือนนี้</h5>
        <p class="text-muted mb-0">ปุ่มสร้างมิเตอร์ใช้ได้เฉพาะเดือนปัจจุบัน</p>
    @endif
</div>
