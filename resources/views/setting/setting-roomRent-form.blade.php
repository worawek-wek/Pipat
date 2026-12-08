    {{-- หน้าต่างกำหนดค่าเช่า (setting/room-rent)
         - ห้องเดียว: กำหนดทุกรายการ + ห้องที่มีผู้เช่า มีช่อง "ออกบิล" เฟอร์นิเจอร์/แอร์ (เก็บที่สัญญาผู้เช่าปัจจุบัน)
         - หลายห้อง: เลือกรายการที่จะกำหนดก่อน รายการที่เลือกจึงขึ้นในตาราง รายการที่ไม่เลือกของแต่ละห้องคงยอดเดิม
         ไม่ออกบิล = ไม่มีรายการนั้นในบิล แต่ยอดในเมนูนี้คงเดิม (ไม่เป็น 0) --}}
    @php
        $rent_items = [
            'rent'             => ['title' => 'ค่าเช่าห้อง', 'use_column' => null],
            'furniture_rental' => ['title' => 'ค่าเช่าเฟอร์นิเจอร์', 'use_column' => 'use_furniture_rental'],
            'air_rental'       => ['title' => 'ค่าเช่าแอร์', 'use_column' => 'use_air_rental'],
        ];
        $show_use = $multi || $rent_contract; // คอลัมน์ "ออกบิล"
    @endphp
    <input type="hidden" name="multi" value="{{ $multi ? 1 : 0 }}">

    <h5 class="mb-3">ห้อง: <span class="text-main fw-bold" id="rent_room_name">{{ @$room_rent->name }}</span></h5>
    @if ($rent_contract)
        <div class="mb-2 text-muted small">
            ผู้เช่าปัจจุบัน: {{ trim(@$rent_contract->renter->prefix.' '.@$rent_contract->renter->name.' '.@$rent_contract->renter->surname) }}
        </div>
    @endif

    @if ($multi)
        <div class="border rounded p-3 mb-3">
            <label class="form-label fw-bold d-block mb-2">เลือกรายการที่จะกำหนด</label>
            @foreach ($rent_items as $field => $item)
                <div class="form-check form-check-inline">
                    <input class="form-check-input js-rent-pick" type="checkbox" name="items[]" value="{{ $field }}" id="pick_{{ $field }}">
                    <label class="form-check-label" for="pick_{{ $field }}">{{ $item['title'] }}</label>
                </div>
            @endforeach
            <small class="text-muted d-block mt-2">รายการที่ไม่เลือก ยอดของแต่ละห้องคงเดิม</small>
        </div>
    @endif

    <table class="table table-bordered" id="rent-item-table">
        <thead>
            <tr class="table-warning">
                <th>รายการ</th>
                <th>จำนวนเงิน (บาท)</th>
                @if ($show_use)
                    <th class="text-center" width="22%">ออกบิล</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($rent_items as $field => $item)
                <tr class="js-rent-row {{ $multi ? 'd-none' : '' }}" data-field="{{ $field }}">
                    <td>{{ $item['title'] }} (บาท/เดือน)</td>
                    <td><input name="{{ $field }}" type="number" class="form-control form-control-sm" min="0"
                            value="{{ $multi ? '' : @$room_rent->{$field} }}" oninput="updateTotal()" @disabled($multi)></td>
                    @if ($show_use)
                        <td class="text-center align-middle">
                            @if (!$item['use_column'])
                                <span class="text-muted">เสมอ</span>
                            @elseif ($multi)
                                {{-- หลายห้อง: ค่าว่าง = คงตามที่ผู้เช่าแต่ละห้องเลือกไว้ --}}
                                <select name="{{ $item['use_column'] }}" class="form-select form-select-sm js-rent-use" onchange="updateTotal()" disabled>
                                    <option value="">คงเดิม</option>
                                    <option value="1">ออกบิล</option>
                                    <option value="0">ไม่ออกบิล</option>
                                </select>
                            @else
                                <input type="hidden" name="{{ $item['use_column'] }}" value="0">
                                <input type="checkbox" class="form-check-input js-rent-use" name="{{ $item['use_column'] }}" value="1"
                                       @checked(\App\Services\RoomRentLines::uses($rent_contract, $item['use_column'])) onchange="updateTotal()">
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
        <tfoot class="{{ $multi ? 'd-none' : '' }}">
            <tr>
                <th>รวม{{ $rent_contract ? ' (เฉพาะที่ออกบิล)' : '' }}</th>
                <th class="text-end" @if ($show_use) colspan="2" @endif>
                    <h4 class="text-main mb-0 fw-bold" id="total"></h4>
                </th>
            </tr>
        </tfoot>
    </table>
    @if ($multi)
        <small class="text-muted d-block">ออกบิล/ไม่ออกบิล ใช้กับผู้เช่าปัจจุบันของห้องที่มีผู้เช่า</small>
    @endif
    <script>
        function updateTotal() {
            let total = 0;
            document.querySelectorAll('#rent-item-table .js-rent-row').forEach(row => {
                const input = row.querySelector('input[type="number"]');
                const use = row.querySelector('input.js-rent-use[type="checkbox"]');
                if (use && !use.checked) return; // ไม่ออกบิล → ไม่นับในยอดรวม
                total += parseFloat(input.value) || 0;
            });

            // ใช้ toLocaleString() เพื่อแสดงผลในรูปแบบที่มีการใส่เครื่องหมาย , (comma)
            document.querySelector('#total').textContent = total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        // หลายห้อง: เลือกรายการ → แสดงแถวในตาราง (แถวที่ไม่เลือก ปิด input ไม่ส่งไปบันทึก)
        document.querySelectorAll('.js-rent-pick').forEach(cb => {
            cb.addEventListener('change', function () {
                const row = document.querySelector('#rent-item-table .js-rent-row[data-field="' + this.value + '"]');
                row.classList.toggle('d-none', !this.checked);
                row.querySelectorAll('input, select').forEach(el => el.disabled = !this.checked);
            });
        });

        // โหมดกำหนดหลายห้อง: แสดงชื่อห้องที่ติ๊กเลือก
        if (!document.querySelector('#rent_room_name').textContent.trim()) {
            const names = $('input.ids:checked').map(function() {
                return $(this).closest('tr').find('td').eq(2).text().trim();
            }).get();
            document.querySelector('#rent_room_name').textContent = names.length ? names.join(', ') : '-';
        }

        // เรียกใช้ฟังก์ชันครั้งแรกเพื่อให้แสดงผลยอดรวมทันที
        updateTotal();
    </script>
