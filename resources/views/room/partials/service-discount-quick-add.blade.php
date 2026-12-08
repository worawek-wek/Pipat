{{-- ใช้ร่วมกันใน room-check-in-form และ room-form-contract
     - calculateTotal(): รวมค่าเช่า + ค่าบริการที่ติ๊ก - ส่วนลดที่ติ๊ก (ไล่จาก DOM จึงนับรายการที่เพิ่มใหม่ด้วย)
     - quickAddServiceDiscount(): ปุ่ม "+ เพิ่ม" สร้างรายการใหม่ของสาขาแล้วใส่เข้าฟอร์มทันที ติ๊กไว้ให้เลย
       ไม่ต้องออกไปเมนู ตั้งค่า > ค่าบริการ ส่วนลด --}}
<script>
    function calculateTotal() {
        const num = el => parseFloat(String(el ? el.value : '').replace(/,/g, '')) || 0;
        let total = num(document.getElementById('room-rent'));

        document.querySelectorAll('input[name="ref_service_id[]"]:checked').forEach(cb => {
            total += num(document.getElementById('service_price_' + cb.value));
        });
        document.querySelectorAll('input[name="ref_discount_id[]"]:checked').forEach(cb => {
            total -= num(document.getElementById('discount_price_' + cb.value));
        });

        const out = document.getElementById('total-price');
        if (out) { out.textContent = total.toLocaleString(); }
    }

    function quickAddServiceDiscount(type, btn) {
        const label = type === 'service' ? 'ค่าบริการ' : 'ส่วนลด';
        const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        Swal.fire({
            title: 'เพิ่ม' + label + 'ใหม่',
            html: '<input id="qa-name" class="swal2-input" placeholder="ชื่อ' + label + '">'
                + '<input id="qa-price" type="number" min="0" step="0.01" class="swal2-input" placeholder="ราคา (บาท)">'
                + '<div class="small text-muted mt-2">รายการนี้จะถูกเพิ่มในเมนูค่าบริการ ส่วนลด ของสาขาด้วย</div>',
            showCancelButton: true,
            confirmButtonText: 'เพิ่ม',
            cancelButtonText: 'ยกเลิก',
            showLoaderOnConfirm: true,
            didOpen: () => setTimeout(() => document.getElementById('qa-name').focus(), 60),
            preConfirm: () => {
                const name = document.getElementById('qa-name').value.trim();
                const price = document.getElementById('qa-price').value;
                if (!name) { Swal.showValidationMessage('กรุณากรอกชื่อ' + label); return false; }
                if (price === '' || Number(price) < 0) { Swal.showValidationMessage('กรุณากรอกราคา'); return false; }

                return $.ajax({
                    url: '{{ url("room/service-discount/quick-add") }}',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}', type: type, name: name, price: price }
                }).catch(xhr => {
                    const r = xhr.responseJSON || {};
                    const first = r.errors ? Object.values(r.errors)[0][0] : null;
                    Swal.showValidationMessage(first || r.message || 'เกิดข้อผิดพลาด (' + xhr.status + ')');
                    return false;
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then(result => {
            if (!result.isConfirmed || !result.value) return;
            const item = result.value;
            const table = btn.closest('table');

            table.querySelector('.js-sd-list-' + type).insertAdjacentHTML('beforeend',
                '<div class="col-sm-12">'
                + '<input name="ref_' + type + '_id[]" type="checkbox" class="form-check-input mb-3" id="' + type + '_checkbox_' + item.id + '"'
                + ' value="' + item.id + '" checked oninput="calculateTotal()">'
                + ' <label class="custom-option-header" for="' + type + '_checkbox_' + item.id + '"><span class="h6 mb-0">&nbsp;' + esc(item.name) + '</span></label>'
                + '</div>');
            table.querySelector('.js-sd-prices-' + type).insertAdjacentHTML('beforeend',
                '<input name="' + type + '_price[' + item.id + ']" type="number" class="form-control text-end" id="' + type + '_price_' + item.id + '"'
                + ' value="' + item.price + '" oninput="calculateTotal()">');

            calculateTotal();
            Swal.fire({ title: 'เพิ่ม' + label + 'เรียบร้อยแล้ว', icon: 'success', timer: 1200, showConfirmButton: false });
        });
    }

    // เรียกครั้งแรกตอนโหลดฟอร์ม
    calculateTotal();
</script>
