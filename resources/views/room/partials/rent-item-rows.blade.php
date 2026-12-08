{{-- แถว ค่าเช่าเฟอร์นิเจอร์ / ค่าเช่าแอร์ ในฟอร์มทำสัญญา (room-form-contract, room-check-in-form)
     ติ๊ก = เอารายการนี้ในบิลค่าเช่าทุกเดือนของผู้เช่ารายนี้ (contracts.use_*) ; ไม่ติ๊ก = ไม่ออกบิล แต่ยอดในเมนูตั้งค่าค่าเช่าห้องคงเดิม
     hidden 0 อยู่ก่อน checkbox → ไม่ติ๊กก็ส่ง 0 ไป ; ติ๊กแล้ว checkbox (1) ทับค่า
     ต้องมี <input id="room-rent" data-base="ค่าเช่าห้อง"> อยู่ก่อน — ยอดรวม (calculateTotal) นับเฉพาะรายการที่ติ๊ก --}}
@foreach (\App\Services\RoomRentLines::ITEMS as $rent_field => [$rent_title, $rent_use_column])
    <tr>
        <td>
            <input type="hidden" name="contract[{{ $contract_key }}][{{ $rent_use_column }}]" value="0">
            <input type="checkbox" class="form-check-input me-1 js-rent-item"
                   name="contract[{{ $contract_key }}][{{ $rent_use_column }}]" value="1"
                   id="{{ $rent_use_column }}_{{ $contract_key }}"
                   data-price="{{ (float) $room->{$rent_field} }}" checked
                   onchange="updateRoomRentTotal()">
            <label for="{{ $rent_use_column }}_{{ $contract_key }}">{{ $rent_title }} (บาท/เดือน)</label>
        </td>
        <td class="text-end">{{ number_format($room->{$rent_field}) }}</td>
    </tr>
@endforeach
<script>
    // ค่าเช่ารวม = ค่าเช่าห้อง + รายการเสริมที่ติ๊ก → เขียนลง #room-rent แล้วคิดยอดรวมใหม่
    function updateRoomRentTotal() {
        const rentInput = document.getElementById('room-rent');
        if (!rentInput) return;
        let total = parseFloat(rentInput.dataset.base) || 0;
        document.querySelectorAll('.js-rent-item:checked').forEach(cb => {
            total += parseFloat(cb.dataset.price) || 0;
        });
        rentInput.value = total;
        if (typeof calculateTotal === 'function') calculateTotal();
    }
</script>
