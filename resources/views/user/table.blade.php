    {{-- {{dd($list_data['to'])}} --}}
    <table class="datatables-basic table dataTable no-footer dtr-column" id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info">
        <thead class="border-top">
            <tr class=" table-info">
                <th class="text-center" tabindex="0" style="width: 40px;">
                    ลำดับ
                </th>
                <th class="text-center">
                    ชื่อพนักงาน
                </th>
                <th class="text-center">
                    เงินเดือน</th>
                <th class="text-center">
                    เบอร์</th>
                <th class="text-center">
                    อีเมล
                </th>
                <th class="text-center">
                    วันที่เข้าทำงาน
                </th>
                <th class="text-center">
                    ตำแหน่ง
                </th>
                <th class="text-center">
                    หมายเหตุ
                </th>
                <th class="text-center">
                    ดำเนินการ
                </th>
            </tr>
        </thead>
        <tbody>
            @php
                // ตำแหน่งของคนที่ล็อกอิน ในสาขาปัจจุบัน (ค่าเดียวกันทุกแถว ดึงครั้งเดียวพอ)
                $ref_position_id_edit = 2;
                $branch_check = \App\Models\UserHasBranch::where(["ref_branch_id"=>session("branch_id"), "ref_user_id"=>Auth::id()])->first();
                if(@$branch_check){
                    $ref_position_id_edit = $branch_check->ref_position_id;
                }
                // เปิด modal รายละเอียดได้เฉพาะเจ้าของหอพัก (ให้ตรงกับสิทธิ์ฝั่ง UserController::edit)
                $can_view_detail = $ref_position_id_edit == 1;
            @endphp
            @forelse ($list_data as $key => $row)
            <tr class="odd"
                @if (@$row->user_has_branch->ref_position_id == 1)
                    style="background-color: #d2ffd2;"
                @else
                    style="background-color: #fefced;"
                @endif
                
                >
                <td class="text-center" @if($can_view_detail) style="cursor: pointer" onclick="view({{ $row->id }})" @endif>
                    {{ $list_data->firstItem()+$key }}
                </td>
                <td class="text-center" @if($can_view_detail) style="cursor: pointer" onclick="view({{ $row->id }})" @endif>
                    {{ $row->name }}
                </td>
                <td class="text-center" @if($can_view_detail) style="cursor: pointer" onclick="view({{ $row->id }})" @endif>
                    {{ number_format($row->salary) }}
                </td>
                <td class="text-center" @if($can_view_detail) style="cursor: pointer" onclick="view({{ $row->id }})" @endif>
                    {{ $row->phone }}
                </td>
                <td class="text-center" @if($can_view_detail) style="cursor: pointer" onclick="view({{ $row->id }})" @endif>
                    {{ $row->email }}
                </td>
                <td class="text-center" @if($can_view_detail) style="cursor: pointer" onclick="view({{ $row->id }})" @endif>
                    {{ $row->work_start_date ? date('d/m/Y', strtotime($row->work_start_date)) : '-' }}
                </td>
                <td class="text-center d-write">
                    @if ($row->id == Auth::id())
                        {{ $row->user_has_branch->position->position_name }}
                    @else
                        @if(@$ref_position_id_edit == 1)
                            <select name="ref_position_id" class="select2 form-select form-select-lg select2Position2" onchange="change_position(this.value, {{ $row->user_has_branch->id }})">
                                @foreach ($position as $pos)
                                    <option @if ($row->user_has_branch->ref_position_id == $pos->id)
                                        selected
                                    @endif value="{{$pos->id}}">{{$pos->position_name}}</option>
                                @endforeach
                            </select>
                        @else
                        {{ $row->user_has_branch->position->position_name }}
                        @endif
                    @endif
                </td>
               
                <td class="text-center" @if($can_view_detail) style="cursor: pointer" onclick="view({{ $row->id }})" @endif>
                    {{ $row->remark }}
                </td>
                <td class="table-report__action text-center d-write" style="font-size: 14px;">
                    <div class="flex justify-center items-center">
                        <a class="flex items-center text-danger" href="javascript:;" onclick='Delete({{$row->user_has_branch->id}})'>
                            <i class="fa fa-trash" aria-hidden="true"></i>&nbsp; ลบ
                        </a>
                    </div>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="20" class="p-0">
                        @include('layout/empty-state', ['title' => 'ไม่พบข้อมูลพนักงาน'])
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
<!-- END: Data List -->
<!-- BEGIN: Pagination -->
@include('layout/pagination')