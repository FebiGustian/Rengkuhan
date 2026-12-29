{{-- Popup pesan error dan konfirmasi untuk semua halaman Mandala. Gayanya mengikuti popup keluar. --}}
@once
@php
    $daftarGalat = collect([session('error')])
        ->merge(collect($errors->getBags())->flatMap(fn ($tas) => $tas->all()))
        ->filter()->unique()->take(4)->values();
@endphp
<style>
.dialog-mandala { width:min(440px, calc(100vw - 32px)); margin:auto; padding:28px 32px 30px; border:1px solid #b9b3cc; border-radius:36px; background:#f4f1fd; color:#5b4796; font-family:Fredoka, 'Segoe UI', sans-serif; text-align:center; }
.dialog-mandala::backdrop { background:rgba(120, 118, 135, .55); }
.dialog-mandala[open] { animation:muncul-pesan .16s ease-out; }
.dialog-mandala .tanda-seru { width:58px; height:58px; margin:0 auto 14px; color:#b0524f; }
.dialog-mandala h2 { margin:0 auto 10px; color:#5b4796; font-size:23px; font-weight:600; line-height:1.4; overflow-wrap:anywhere; }
.dialog-mandala p { margin:0 0 6px; color:#544b70; font:400 15px/1.55 Nunito, 'Segoe UI', sans-serif; overflow-wrap:anywhere; }
.dialog-mandala .pilihan { display:flex; flex-wrap:wrap; justify-content:center; gap:12px 22px; margin-top:22px; }
.dialog-mandala button { min-height:50px; padding:0 22px; border:0; border-radius:20px; background:#4f7f3f; color:#fff; font:600 17px Fredoka, 'Segoe UI', sans-serif; cursor:pointer; }
.dialog-mandala button:hover { background:#416b33; }
.dialog-mandala button.bahaya { background:#b0524f; } .dialog-mandala button.bahaya:hover { background:#97413f; }
.dialog-mandala button.tutup { background:#5b4796; } .dialog-mandala button.tutup:hover { background:#493a80; }
.dialog-mandala button.batal-abu { background:#7b7490; } .dialog-mandala button.batal-abu:hover { background:#676079; }
.dialog-mandala button:focus-visible { outline:3px solid #5b4796; outline-offset:3px; }
.galat-isian { display:block; margin-top:5px; color:#a5302c; font:500 12.5px/1.4 Nunito, 'Segoe UI', sans-serif; white-space:normal; }
.main [aria-invalid=true] { border-color:#c4534f !important; background-color:#fff6f5 !important; }
@keyframes muncul-pesan { from { opacity:0; transform:scale(.95); } }
@media (max-width:460px) { .dialog-mandala { padding:24px 18px; border-radius:30px; } .dialog-mandala h2 { font-size:20px; } .dialog-mandala button { padding:0 16px; font-size:16px; } }
@media (prefers-reduced-motion:reduce) { .dialog-mandala[open] { animation:none; } }
</style>
<dialog class="dialog-mandala" id="dialog-galat" role="alertdialog" aria-labelledby="judul-galat" aria-describedby="isi-galat">
    <svg class="tanda-seru" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 7v6M12 16.5v.01"/></svg>
    <h2 id="judul-galat">Yah, belum berhasil</h2>
    <div id="isi-galat">@foreach ($daftarGalat as $galat)<p>{{ $galat }}</p>@endforeach</div>
    <div class="pilihan"><button type="button" class="tutup" autofocus>Oke, aku cek lagi</button></div>
</dialog>
<dialog class="dialog-mandala" id="dialog-tanya" role="alertdialog" aria-labelledby="judul-tanya" aria-describedby="isi-tanya">
    <h2 id="judul-tanya"></h2>
    <p id="isi-tanya"></p>
    <div class="pilihan"><button type="button" id="tanya-iya"></button><button type="button" id="tanya-batal" autofocus>Gak jadi deh</button></div>
</dialog>
<script>
(() => {
    const el = (id) => document.getElementById(id), galat = el('dialog-galat'), tanya = el('dialog-tanya');
    let jawab = null;

    window.galatMandala = (...pesan) => {
        el('isi-galat').replaceChildren(...pesan.map((teks) => Object.assign(document.createElement('p'), { textContent: teks })));
        if (!galat.open) galat.showModal();
    };
    window.tanyaMandala = ({ judul, isi = '', iya = 'Iya, lanjut', bahaya = false }) => new Promise((selesai) => {
        jawab = selesai;
        el('judul-tanya').textContent = judul;
        el('isi-tanya').textContent = isi;
        el('isi-tanya').hidden = !isi;
        el('tanya-iya').textContent = iya;
        el('tanya-iya').className = bahaya ? 'bahaya' : '';
        el('tanya-batal').className = bahaya ? '' : 'batal-abu';
        tanya.returnValue = '';
        tanya.showModal();
    });
    el('tanya-iya').onclick = () => tanya.close('iya');
    el('tanya-batal').onclick = () => tanya.close('');
    tanya.addEventListener('close', () => { jawab?.(tanya.returnValue === 'iya'); jawab = null; });
    galat.querySelector('.tutup').onclick = () => galat.close();
    [galat, tanya].forEach((d) => d.addEventListener('click', (e) => { if (e.target === d) d.close(''); }));

    // Formulir dengan data-konfirmasi baru dikirim setelah pengguna menjawab iya.
    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!form.dataset.konfirmasi || form.dataset.yakin) return;
        e.preventDefault();
        const tombol = e.submitter;
        if (await tanyaMandala({ judul: form.dataset.konfirmasi, isi: form.dataset.rincian, iya: form.dataset.iya, bahaya: 'bahaya' in form.dataset })) {
            form.dataset.yakin = '1';
            form.requestSubmit(tombol);
        }
    });
    window.addEventListener('pageshow', () => document.querySelectorAll('[data-yakin]').forEach((f) => delete f.dataset.yakin));

    // Ganti balon error bawaan browser dengan tulisan merah di bawah isian.
    const nama = (i) => ((i.id && document.querySelector(`label[for="${CSS.escape(i.id)}"]`)?.textContent) || i.getAttribute('aria-label') || i.closest('.field, .form-group')?.querySelector('label')?.textContent || 'Isian ini').replace(/\*/g, '').trim();
    const pesan = (i) => {
        const v = i.validity, n = nama(i);
        if (v.valueMissing) return n + ' wajib diisi.';
        if (v.typeMismatch || v.badInput || v.patternMismatch) return 'Format ' + n + ' tidak sesuai.';
        if (v.rangeUnderflow) return n + ' minimal ' + Number(i.min).toLocaleString('id-ID') + '.';
        if (v.rangeOverflow) return n + ' maksimal ' + Number(i.max).toLocaleString('id-ID') + '.';
        if (v.stepMismatch) return n + ' harus berupa angka bulat.';
        if (v.tooShort) return n + ' minimal ' + i.minLength + ' karakter.';
        return i.validationMessage;
    };
    const bersihkan = (i) => { if (!i.hasAttribute?.('aria-invalid')) return; i.removeAttribute('aria-invalid'); i.removeAttribute('aria-describedby'); i._galat?.remove(); i._galat = null; };
    let pertama = null;
    document.addEventListener('invalid', (e) => {
        const i = e.target;
        if (!i.closest('.main')) return;
        e.preventDefault();
        bersihkan(i);
        const teks = pesan(i);
        if (!i.getClientRects().length) { galatMandala(teks); return; }
        const catatan = document.createElement('span');
        catatan.className = 'galat-isian';
        catatan.id = 'galat-' + Math.random().toString(36).slice(2, 9);
        catatan.textContent = teks;
        (i.closest('.tgl, .jumlah') || i).after(catatan);
        i._galat = catatan;
        i.setAttribute('aria-invalid', 'true');
        i.setAttribute('aria-describedby', catatan.id);
        if (!pertama) { pertama = i; setTimeout(() => { pertama.focus({ preventScroll: true }); pertama.scrollIntoView({ block: 'center' }); pertama = null; }); }
    }, true);
    ['input', 'change'].forEach((j) => document.addEventListener(j, (e) => bersihkan(e.target.closest('.tgl')?.querySelector('input[type=text]') || e.target), true));

    if (@js($daftarGalat->isNotEmpty())) document.addEventListener('DOMContentLoaded', () => galat.showModal());
})();
</script>
@endonce
