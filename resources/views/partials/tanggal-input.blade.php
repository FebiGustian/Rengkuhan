{{-- Membuat semua input tanggal tampil dd/mm/yyyy di setiap browser. Nilai yang dikirim tetap yyyy-mm-dd. --}}
<style>
.tgl { position:relative; display:block; width:100%; }
.tgl > input[type=text] { width:100% !important; padding-right:42px !important; }
.tgl > svg { position:absolute; top:50%; right:12px; width:18px; height:18px; transform:translateY(-50%); color:#6c54a3; pointer-events:none; }
.tgl > input[type=date] { position:absolute !important; top:0; right:0; width:42px !important; min-width:0 !important; height:100%; min-height:0 !important; margin:0; padding:0 !important; border:0 !important; opacity:0; cursor:pointer; }
.tgl > input[type=date]::-webkit-calendar-picker-indicator { position:absolute; inset:0; width:100%; height:100%; margin:0; padding:0; cursor:pointer; }
</style>
<script>
document.querySelectorAll('input[type=date]').forEach((asli) => {
    const bungkus = document.createElement('span');
    bungkus.className = 'tgl';
    const teks = document.createElement('input');
    teks.type = 'text';
    teks.className = asli.className;
    teks.placeholder = 'dd/mm/yyyy';
    teks.inputMode = 'numeric';
    teks.maxLength = 10;
    teks.autocomplete = 'off';
    teks.required = asli.required;
    if (asli.id) {
        teks.id = asli.id;
        asli.id += '-kalender';
    } else {
        teks.setAttribute('aria-label', asli.title || asli.closest('.filter-group, .form-group, .field')?.querySelector('label')?.textContent.trim() || 'Tanggal');
    }
    asli.required = false;
    asli.tabIndex = -1;
    asli.setAttribute('aria-label', 'Buka kalender');
    asli.parentNode.insertBefore(bungkus, asli);
    bungkus.append(teks);
    bungkus.insertAdjacentHTML('beforeend', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>');
    bungkus.append(asli);

    const keTeks = () => { teks.value = asli.value ? asli.value.split('-').reverse().join('/') : ''; teks.setCustomValidity(''); };
    const keAsli = () => {
        teks.setCustomValidity('');
        if (!teks.value) { asli.value = ''; if (teks.required) teks.setCustomValidity('Tanggal wajib diisi.'); return; }
        const cocok = teks.value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
        asli.value = cocok ? `${cocok[3]}-${cocok[2]}-${cocok[1]}` : '';
        if (!asli.value) teks.setCustomValidity('Isi tanggal dengan format dd/mm/yyyy, misalnya 31/01/2027.');
        else if (asli.min && asli.value < asli.min) teks.setCustomValidity('Tanggal paling awal ' + asli.min.split('-').reverse().join('/') + '.');
    };
    teks.addEventListener('input', (e) => {
        if (!e.inputType?.startsWith('delete')) {
            const angka = teks.value.replace(/\D/g, '').slice(0, 8);
            teks.value = [angka.slice(0, 2), angka.slice(2, 4), angka.slice(4)].filter(Boolean).join('/');
        }
        keAsli();
    });
    asli.addEventListener('change', keTeks);
    asli.addEventListener('click', () => { try { asli.showPicker(); } catch (e) {} });
    keTeks();
    if (teks.required && !teks.value) teks.setCustomValidity('Tanggal wajib diisi.');
});
</script>
