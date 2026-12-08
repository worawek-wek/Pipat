
                <style>
                    /* แถวที่แก้ชื่อห้องแล้วแต่ยังไม่กดบันทึก */
                    tr.room-unsaved > td { background-color: #fff3cd !important; }
                </style>
                <table class="table table-bordered">
                    <thead>
                        <tr class="table-warning text-center">
                            <th>ชื่อห้อง</th>
                            <th>ชื่อห้องที่ต้องการแก้ไข</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($floor['room'] as $key => $room)
                            <tr class="text-center">
                                <td id="roomName{{ $room->id }}">{{ $room->name }}</td>
                                <td>
                                    <input type="text" name="id_room[]" id="room{{ $room->id }}" class="form-control room{{ $key }}" value="{{ $room->name }}" onkeydown="handleInput(event,{{ $room->id }}, this.value, {{ $key }})" oninput="editRoom({{ $room->id }}, this.value)">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger" onclick="deleteRoom('{{ $room->id }}','{{ $room->ref_floor_id }}')">
                                        <i class="ti-xs ti ti-minus me-2"></i>ลบ
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
<script>
    function editRoom(id, v){
        // ชื่อไม่ตรงกับที่บันทึกไว้ = ยังไม่บันทึก → เปลี่ยนสีพื้นแถว
        $('#room' + id).closest('tr').toggleClass('room-unsaved', $('#roomName' + id).text() != v);
        if($('#roomName' + id).html() != v){
            $('#updateRoom' + id).prop('disabled', false);
            $('#updateRoom' + id).removeClass('btn-secondary').addClass('btn-success');
        }else{
            $('#updateRoom' + id).prop('disabled', true);
            $('#updateRoom' + id).removeClass('btn-success').addClass('btn-secondary');
        }
    }
    
    // focus_input_room(0);
    function focus_input_room(id){
        const input = document.querySelector(".room"+id);
        input.focus();
        input.setSelectionRange(input.value.length, input.value.length);
    }

    function handleInput(event, id, v, k) {
        if (event.key === 'Enter') {
            // if($('#water_unit' + id).val() != v){
            focus_input_room(1+k);
    // updateRoom(id)
                // const userInput = event.target.value;
            // }
        }
    }

    function updateRoom(){
        // ส่งเฉพาะห้องที่ชื่อเปลี่ยน — ถ้าส่งทั้งสาขา (500+ ห้อง) จะเกิน max_input_vars แล้วห้องท้าย ๆ ถูกตัดทิ้ง
        let data = [];
        $('input[name="id_room[]"]').each(function () {
            let id = $(this).attr('id').replace('room', ''); // ดึง room_id จาก id เช่น room4951
            if ($(this).val() != $('#roomName' + id).text()) {
                data.push({ id: id, value: $(this).val() });
            }
        });
        if (data.length == 0) return;
        $.ajax({
            url: '/setting/room-layout/room/all', // เปลี่ยน URL เป็นจุดหมายที่ต้องการ
            type: 'POST',
            data: {
                _token : "{{ csrf_token() }}",
                room: data,
            },
            success: function(response) {
                // controller คืน 1 เมื่อสำเร็จ / ค่าว่างเมื่อ QueryException แล้ว rollback
                if(response != 1){
                    Swal.fire('บันทึกชื่อห้องไม่สำเร็จ', '', 'error');
                    return;
                }
                data.forEach(r => {
                    $('#roomName' + r.id).text(r.value);
                    $('#room' + r.id).closest('tr').removeClass('room-unsaved'); // บันทึกแล้ว → คืนสีพื้นปกติ
                });
                    Swal.fire({
                        title: 'แก้ไข ชื่อห้อง เรียบร้อยแล้ว',
                        icon: 'success',
                        timer: 1500, // ตั้งเวลาเป็น 1500 มิลลิวินาที (1.5 วินาที)
                        timerProgressBar: true, 
                        showConfirmButton: false,
                        customClass: {
                            title: 'custom-title', // กำหนดคลาสให้กับ title
                        },
                    });
            },
            error: function(error) {
                Swal.fire('เกิดข้อผิดพลาด', '', 'error');
                console.error('เกิดข้อผิดพลาด:', error);
            }
        });
    }
    function deleteRoom(idRoom, idFloor){
            floor = idFloor;
            confirmLayoutDelete('room', idRoom, 'ห้อง', loadRoomData); // อยู่ใน setting-roomLayout.blade
    }
</script>