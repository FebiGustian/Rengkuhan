<script>
document.querySelectorAll('form [required]').forEach(function (el) {
    var labelEl = el.id ? document.querySelector('label[for="' + el.id + '"]') : null;
    if (!labelEl) {
        var group = el.closest('.form-group, .field, .input-group, .mb-3, .mb-4');
        labelEl = group ? group.querySelector('label') : null;
    }
    var labelText = labelEl
        ? labelEl.textContent.replace(/\*/g, '').trim()
        : (el.getAttribute('placeholder') || 'Kolom ini');

    el.addEventListener('invalid', function () {
        if (el.validity.valueMissing) {
            el.setCustomValidity(labelText + ' wajib diisi.');
        } else if (el.validity.typeMismatch) {
            el.setCustomValidity('Format ' + labelText + ' tidak valid.');
        } else if (el.validity.rangeUnderflow && el.min) {
            el.setCustomValidity(labelText + ' minimal ' + el.min + '.');
        } else if (el.validity.rangeOverflow && el.max) {
            el.setCustomValidity(labelText + ' maksimal ' + el.max + '.');
        }
    });

    el.addEventListener('input', function () {
        el.setCustomValidity('');
    });
    el.addEventListener('change', function () {
        el.setCustomValidity('');
    });
});
</script>
