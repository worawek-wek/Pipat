<!-- Alert -->
<div class="alert alert-info d-flex align-items-center mb-4">

<i class="ti ti-info-circle me-2 fs-4"></i>

<div>
    กรุณาคลิกเลือกห้องที่ต้องการสร้างบิลค่าเช่า
    จากนั้นคลิกปุ่ม <b>สร้างบิลค่าเช่า</b>
</div>

</div>

<!-- Top Action -->
<div class="d-flex justify-content-end gap-2 mb-4">

<button
    type="button"
    class="btn btn-success btn-sm"
    onclick="checkAllRooms()">

    เลือกทั้งหมด

</button>

<button
    type="button"
    class="btn btn-danger btn-sm"
    onclick="uncheckAllRooms()">

    ไม่เลือกทั้งหมด

</button>

</div>

@foreach($contract_by_month as $key => $floor)
    <div class="mb-5">

        <div class="d-flex align-items-center mb-3">

            <h4 class="mb-0 fw-bold me-3">
                {{ $floor['name'] }}
            </h4>

            <button
                class="btn btn-primary btn-sm me-2"
                type="button"
                onclick="checkFloor({{ $key }})">

                เลือกทั้งชั้น

            </button>

            <button
                class="btn btn-outline-secondary btn-sm"
                type="button"
                onclick="uncheckFloor({{ $key }})">

                ไม่เลือกทั้งชั้น

            </button>

        </div>

        <div class="border rounded overflow-hidden">
        @foreach($floor['contract'] as $contract)

            <label class="room-item">

                <input
                    type="checkbox"
                    class="form-check-input room-checkbox floor-{{ $key }}"
                    value="{{ $contract->ref_room_id }}">

                <span>{{ $contract->room_by_occupancy_id->name }}</span>

            </label>
        @endforeach
        </div>

    </div>
@endforeach

@if(empty($contract_by_month))
    <div class="text-center text-muted py-5">
        ไม่มีห้องที่ค้างสร้างบิลค่าเช่าในเดือนนี้
    </div>
@else
    <div class="d-flex justify-content-end border-top pt-3 mt-2">
        <button
            type="button"
            class="btn btn-primary"
            onclick="submitSelectedRooms()">
            <i class="ti ti-file-invoice me-1"></i> สร้างบิลค่าเช่า
        </button>
    </div>
@endif
{{-- <div class="mb-2">

    <div class="d-flex align-items-center mb-3">

        <h4 class="mb-0 fw-bold me-3">
            ชั้นที่ 8
        </h4>

        <button
            class="btn btn-primary btn-sm me-2"
            type="button"
            onclick="checkFloor(8)">

            เลือกทั้งชั้น

        </button>

        <button
            class="btn btn-outline-secondary btn-sm"
            type="button"
            onclick="uncheckFloor(8)">

            ไม่เลือกทั้งชั้น

        </button>

    </div>

    <div class="border rounded overflow-hidden">

        <label class="room-item">

            <input
                type="checkbox"
                class="form-check-input room-checkbox floor-8"
                value="A803">

            <span>A803</span>

        </label>

        <label class="room-item">

            <input
                type="checkbox"
                class="form-check-input room-checkbox floor-8"
                value="A804">

            <span>A804</span>

        </label>

        <label class="room-item">

            <input
                type="checkbox"
                class="form-check-input room-checkbox floor-8"
                value="A805">

            <span>A805</span>

        </label>

        <label class="room-item">

            <input
                type="checkbox"
                class="form-check-input room-checkbox floor-8"
                value="A806">

            <span>A806</span>

        </label>

    </div>

</div> --}}

<style>

.room-item{

    display:flex;
    align-items:center;
    gap:12px;

    padding:18px 20px;

    border-bottom:1px solid #e9e9e9;

    cursor:pointer;

    transition:0.2s;

}

.room-item:last-child{

    border-bottom:none;

}

.room-item:hover{

    background:#f8f9fa;

}

.room-item input{

    transform:scale(1.2);

}

.room-item span{

    /* font-size:22px; */

}

</style>

<script>

function checkFloor(floor){

    $('.floor-' + floor).prop('checked', true);

}

function uncheckFloor(floor){

    $('.floor-' + floor).prop('checked', false);

}

function checkAllRooms(){

    $('.room-checkbox').prop('checked', true);

}

function uncheckAllRooms(){

    $('.room-checkbox').prop('checked', false);

}

function submitSelectedRooms(){

    let rooms = [];

    $('.room-checkbox:checked').each(function(){
        rooms.push($(this).val());
    });

    if (rooms.length === 0) {
        Swal.fire('กรุณาเลือกห้องอย่างน้อย 1 ห้อง', '', 'warning');
        return;
    }

    let selectedMonth = $('#exampleFormControlInput1').val(); // เช่น "2026-05"
    let [year, month] = selectedMonth.split('-');

    Swal.fire({
        title: 'ยืนยันการสร้างบิลค่าเช่า?',
        text: 'สร้างบิลค่าเช่า ' + rooms.length + ' ห้อง สำหรับเดือนที่เลือก',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ตกลง',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (!result.isConfirmed) {
            return;
        }

        document.getElementById('loadingOverlay').style.display = 'flex';

        $.ajax({
            type: "POST",
            url: "/room/create-rent-bills",
            data: {
                _token: "{{ csrf_token() }}",
                month: month,
                year: year,
                rooms: rooms
            },
            success: function(res){
                document.getElementById('loadingOverlay').style.display = 'none';
                Swal.fire(res.message || 'สร้างบิลค่าเช่าเรียบร้อยแล้ว', '', 'success');

                // ปิด modal
                let modalEl = document.getElementById('model-rooms-missing-invoices');
                let modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) { modal.hide(); }

                // รีโหลดตารางบิล + อัปเดตจำนวนห้องค้างบนปุ่มลอย
                if (typeof loadData === 'function') { loadData(page); }
                if (typeof updateMissingInvoicesCount === 'function') { updateMissingInvoicesCount(); }
            },
            error: function(xhr){
                document.getElementById('loadingOverlay').style.display = 'none';
                let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'เกิดข้อผิดพลาดในการสร้างบิล';
                Swal.fire('เกิดข้อผิดพลาด', msg, 'error');
            }
        });
    });

}

</script>