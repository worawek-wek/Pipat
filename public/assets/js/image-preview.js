// แสดงรูปตัวอย่างใต้ input[type=file] ทุกหน้า เมื่อไฟล์ที่เลือกเป็นรูปภาพ (ไฟล์ Excel/อื่น ๆ ไม่แสดง)
// ผูก event ที่ document → ครอบ input ที่โหลดผ่าน ajax / อยู่ใน modal ด้วย ไม่ต้องผูกรายหน้า
// input ที่มี preview ของตัวเองอยู่แล้ว ให้ใส่ data-no-preview เพื่อข้าม
(function () {
    if (window.__imagePreviewInit) return;
    window.__imagePreviewInit = true;

    var style = document.createElement('style');
    style.textContent =
        '.file-img-preview{position:relative;display:inline-block;margin-top:.5rem;max-width:100%}' +
        '.file-img-preview img{display:block;max-width:100%;max-height:180px;padding:2px;background:#fff;' +
            'border:1px solid #d9dee3;border-radius:.375rem;cursor:zoom-in}' +
        '.file-img-preview-remove{position:absolute;top:-8px;right:-8px;width:22px;height:22px;padding:0;' +
            'border:0;border-radius:50%;background:#ff3e1d;color:#fff;font-size:16px;line-height:22px;' +
            'cursor:pointer;box-shadow:0 1px 3px rgba(0,0,0,.3)}' +
        // หน้าที่มีรูปตัวอย่างของตัวเองอยู่แล้ว (preview-container / img#preview...) → ซ่อนของเดิม ให้เหลือรูปเดียว
        '.file-img-preview~.preview-container,.file-img-preview~img[id^="preview"]{display:none!important}';
    document.head.appendChild(style);

    function getBox(input) {
        var box = input.nextElementSibling;
        return box && box.classList.contains('file-img-preview') ? box : null;
    }

    function removeBox(box) {
        URL.revokeObjectURL(box.querySelector('img').src);
        box.remove();
    }

    document.addEventListener('change', function (e) {
        var input = e.target;
        if (!(input instanceof HTMLInputElement) || input.type !== 'file' || input.hasAttribute('data-no-preview')) return;

        var old = getBox(input);
        if (old) removeBox(old);

        var file = input.files && input.files[0];
        if (!file || file.type.indexOf('image/') !== 0) return;

        var box = document.createElement('div');
        box.className = 'file-img-preview';
        box.innerHTML = '<img alt="preview" title="คลิกเพื่อดูรูปเต็ม">' +
                        '<button type="button" class="file-img-preview-remove" title="ลบรูป">&times;</button>';
        box.querySelector('img').src = URL.createObjectURL(file);
        input.insertAdjacentElement('afterend', box);
    });

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.file-img-preview-remove');
        if (btn) {
            var box = btn.parentElement;
            box.previousElementSibling.value = ''; // ล้างไฟล์ที่เลือกด้วย ไม่ใช่แค่ซ่อนรูป
            removeBox(box);
            return;
        }

        var img = e.target.closest('.file-img-preview img');
        if (img) {
            if (window.Swal) {
                Swal.fire({ imageUrl: img.src, showConfirmButton: false, showCloseButton: true, width: 'auto' });
            } else {
                window.open(img.src, '_blank');
            }
        }
    });

    // form.reset() ล้างไฟล์แต่ไม่ยิง change → ลบ preview ในฟอร์มเองด้วย
    document.addEventListener('reset', function (e) {
        e.target.querySelectorAll('.file-img-preview').forEach(removeBox);
    }, true);
})();
