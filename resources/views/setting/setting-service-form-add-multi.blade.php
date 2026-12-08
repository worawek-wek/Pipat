<div class="row g-3">
    <label for="">โปรดเลือกค่าบริการที่จะเพิ่ม</label>
    @foreach ($service as $item)
        <div class="col-sm-4">
            <div class="form-check custom-option custom-option-basic" id="addService{{ $item->id }}">
                <label class="form-check-label custom-option-content p-2 px-3" for="add_ref_service_id{{ $item->id }}">
                    <input name="ref_service_id[]" class="form-check-input" type="checkbox" value="{{ $item->id }}"
                        id="add_ref_service_id{{ $item->id }}"
                        onchange="handleAddServiceCheckbox(this,{{ $item->id }})">
                    <span class="custom-option-header">
                        <span class="h6 mb-0">{{ $item->name }}</span>
                    </span>
                    <input type="number" name="price[{{ $item->id }}]" class="form-control" value="{{ $item->price }}" />
                </label>
            </div>
        </div>
    @endforeach
</div>
<script>
    function handleAddServiceCheckbox(checkbox, id) {
        $('#addService'+id).css('background-color', checkbox.checked ? '#c0fafa' : 'unset');
    }
</script>
