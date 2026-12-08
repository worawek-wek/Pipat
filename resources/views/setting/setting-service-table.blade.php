@foreach ($building as $build)
<h4 class="mb-0">{{ $build->name }}</h4>
@foreach ($build['floor'] as $floor)
    
<div class="card shadow-none border-bottom rounded-0">
    <div class="card-header px-0 px-md-4">
        <div
            class="d-flex justify-content-between align-items-center flex-md-row flex-column">
            <div class="d-flex align-items-center gap-3 mb-2 mb-md-0">
                <h4 class="mb-0">{{ $floor->name }}</h4>
                <button type="button"
                    class="floor-select-s btn btn-light-main"
                    data-floor="{{ $floor->id }}"
                    onclick="selectFloorService({{ $floor->id }})">เลือกทั้งชั้น</button>
            </div>
            <div>
                    <button class="edit-rent btn btn-main waves-effect waves-light me-md-2 mb-2 mb-md-0"
                            data-bs-toggle="modal"
                            data-bs-target="#addServiceMultiModal"
                            onclick="formAddServiceMulti()"
                            disabled>
                        <i class="ti ti-plus ti-xs"></i>เพิ่มค่าบริการหลายห้อง
                    </button>
                    <button class="edit-rent btn btn-danger waves-effect waves-light me-md-2 mb-2 mb-md-0"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteServiceModal"
                            onclick="formDeleteService()"
                            disabled>
                        <i class="ti ti-trash ti-xs"></i>ลบค่าบริการหลายห้อง
                    </button>
                    
                <button type="button" class="btn btn-label-warning"
                    data-bs-toggle="modal"
                    data-bs-target="#setServiceFeesModal"
                    onclick="getService()"
                    >กำหนดค่าบริการ</button>
            </div>
        </div>
    </div>
    <div class="card-body px-0 px-md-4">
        <div class="row g-3" id="floor-s-{{ $floor->id }}">
            {{-- ///////////////////////////////////////////// --}}
            @foreach ($floor['room'] as $room)
                <div class="col-md-6 col-lg-3">
                    <div class="card bg-lightGray card-check card-selected check-container"
                        id="card-{{ $room->id }}"
                        onclick="toggleCheckbox({{ $room->id }}, event)"
                        >
                        <div class="card-body text-center">
                            <input class="form-check-input ids_service" type="checkbox" value="{{ $room->id }}" id="room-{{ $room->id }}" onchange="toggleCheckbox({{ $room->id }}, event)">
                            <h5 class="card-title">{{ $room->name }}</h5>
                            <ul class="list-group list-group-flush mb-2">
                                @foreach ($room['room_has_service'] as $room_has_service)
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-0 py-0">
                                        <span><i class="ti ti-checkbox ti-xs text-main me-2"></i>{{ $room_has_service->service->name }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <!-- ปุ่มนี้จะไม่ทำให้ checkbox เปลี่ยนสถานะ -->
                            <button type="button"
                                class="btn btn-main btn-sm rounded-2"
                                data-bs-toggle="modal"
                                data-bs-target="#editserviceModal"
                                onclick="view_service({{ $room->id }}); event.stopPropagation();">
                                <i class="ti ti-plus ti-xs"></i> เพิ่มค่าบริการ
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
            {{-- ////////////////////////////////////////// --}}
        </div>
    </div>
</div>
<style>
    .bg-selected {
        background-color: #f5ecd1 !important; /* สีเขียวเมื่อเลือก */
    }
    .check-container {
        cursor: pointer; /* ทำให้รู้ว่าสามารถคลิกได้ */
    }
</style>
<script>
    function toggleCheckbox(roomId, event) {
        // ถ้าคลิกมาจากปุ่ม ให้หยุดการทำงานที่นี่เลย
        if (event.target.closest("button")) {
            return;
        }

        let checkbox = document.getElementById(`room-${roomId}`);
        let card = document.getElementById(`card-${roomId}`);

        checkbox.checked = !checkbox.checked; // Toggle ค่า checked

        if (checkbox.checked) {
            card.classList.add("bg-selected"); // เพิ่มคลาสเมื่อ checked
        } else {
            card.classList.remove("bg-selected"); // ลบคลาสเมื่อ unchecked
        }

        toggleButtonState(); // เรียกฟังก์ชันเดิมเพื่ออัปเดต UI
    }

    function toggleButtonState() {
        // ตรวจสอบว่า checkbox ทั้งหมดมีการติ๊กหรือไม่
        const checkboxes = document.querySelectorAll('.ids_service');
        const buttons = document.querySelectorAll('.edit-rent');
        
        // ถ้ามี checkbox อย่างน้อยหนึ่งตัวที่ถูกติ๊ก ให้เปิดปุ่ม
        const isAnyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);
        
        // เปิดหรือปิดปุ่มตามสถานะ
        buttons.forEach(button => {
            if (isAnyChecked) {
                button.disabled = false; // เปิดปุ่ม
            } else {
                button.disabled = true; // ปิดปุ่ม
            }
        });

        // ข้อความปุ่ม เลือกทั้งชั้น / ไม่เลือกทั้งชั้น ตามสถานะห้องในชั้นนั้น
        document.querySelectorAll('.floor-select-s').forEach(btn => {
            const boxes = document.querySelectorAll(`#floor-s-${btn.dataset.floor} .ids_service`);
            const allChecked = boxes.length > 0 && Array.from(boxes).every(c => c.checked);
            btn.textContent = allChecked ? 'ไม่เลือกทั้งชั้น' : 'เลือกทั้งชั้น';
        });
    }

    // เลือก/ไม่เลือก ทุกห้องในชั้น (ถ้าเลือกครบทั้งชั้นแล้ว → ยกเลิกทั้งชั้น)
    function selectFloorService(floorId) {
        const boxes = document.querySelectorAll(`#floor-s-${floorId} .ids_service`);
        const check = !Array.from(boxes).every(c => c.checked);
        boxes.forEach(c => {
            c.checked = check;
            document.getElementById(`card-${c.value}`).classList.toggle('bg-selected', check);
        });
        toggleButtonState();
    }

</script>
@endforeach
@endforeach