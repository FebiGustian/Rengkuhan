<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah {{ ucfirst($tipe) }} | Transaksi Lain-Lain</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; background: #eaf3ff; color: #3b2f66; }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 256px; background: #ded7f4; padding: 24px 18px; display: flex; flex-direction: column; z-index: 10; overflow-y: auto; }
        .brand { padding: 0 8px 12px; }
        .brand img { width: 145px; max-height: 52px; object-fit: contain; }
        .brand-label { display: block; font-size: 10px; font-weight: 800; letter-spacing: 1.5px; color: #55447a; margin: 6px 0 16px; text-transform: uppercase; }
        .menu { display: flex; flex-direction: column; gap: 6px; }
        .menu a { display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 10px; color: #55447a; text-decoration: none; font-size: 13px; font-weight: 600; }
        .menu a:hover { background: #e8e2f6; }
        .menu a.active { background: #867ab9; color: #fff; }
        .logout-box { margin-top: auto; padding-top: 16px; border-top: 1px solid #c9bee4; }
        .logout-box form { display: flex; justify-content: center; }
        .logout-box button { width: 100%; border: none; background: transparent; color: #55447a; display: flex; align-items: center; justify-content: center; gap: 12px; padding: 11px 14px; font-size: 13.5px; font-weight: 600; cursor: pointer; border-radius: 10px; transition: background .2s; }
        .logout-box button svg { width: 18px; height: 18px; }
        .menu svg { width: 18px; height: 18px; flex: 0 0 auto; }
        .main { margin-left: 256px; min-height: 100vh; }
        .topbar { min-height: 58px; background: #7bbcf5; display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 10px 32px; color: #2e2154; font-size: 13px; font-weight: 600; }
        .user-profile { display: flex; align-items: center; gap: 8px; }
        .user-avatar { width: 30px; height: 30px; background: #fff; border-radius: 50%; display: grid; place-items: center; color: #5d4692; }
        .content { padding: 28px 32px 50px; max-width: 1080px; margin: auto; }
        .back-link { display: inline-block; margin-bottom: 14px; color: #5d4692; font-size: 13px; font-weight: 700; text-decoration: none; }
        .page-title { font-size: 26px; font-weight: 800; color: #3b2a68; margin: 0 0 6px; }
        .subtitle { font-size: 13px; color: #6a5c8e; margin: 0 0 22px; }
        .card { background: #fff; border: 1px solid #ebe4f7; border-radius: 16px; padding: 24px; box-shadow: 0 4px 18px #3c2d6e08; }
        .tracker { display: grid; grid-template-columns: repeat(3, 1fr); margin-bottom: 24px; }
        .tracker-step { position: relative; display: flex; align-items: center; gap: 10px; color: #8b829e; font-size: 12px; font-weight: 700; }
        .tracker-step:not(:last-child)::after { content: ''; height: 2px; background: #e6e0f0; flex: 1; margin: 0 12px; }
        .tracker-number { width: 30px; height: 30px; flex: 0 0 auto; border-radius: 50%; display: grid; place-items: center; background: #eeeaf6; color: #786d91; }
        .tracker-step.active { color: #4b387e; }
        .tracker-step.active .tracker-number, .tracker-step.complete .tracker-number { background: #867ab9; color: #fff; }
        .panel[hidden] { display: none; }
        .panel { border: 0; padding: 0; margin: 0; min-width: 0; }
        .panel h2 { color: #3b2a68; font-size: 17px; margin: 0 0 6px; }
        .panel-note { color: #75698e; font-size: 13px; margin: 0 0 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .item-details { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .item-details[hidden], .field[hidden] { display: none; }
        .item-list { grid-column: 1 / -1; display: grid; gap: 12px; }
        .item-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; padding: 14px; border: 1px solid #e6e0f0; border-radius: 12px; }
        .item-row-title { grid-column: 1 / -1; display: flex; align-items: center; justify-content: space-between; gap: 12px; color: #4b387e; font-size: 13px; font-weight: 700; }
        .field { display: flex; flex-direction: column; gap: 7px; }
        .field-full { grid-column: 1 / -1; }
        .field label { font-size: 12px; font-weight: 700; color: #4b387e; }
        .input, .select, .textarea { width: 100%; min-height: 44px; padding: 11px 13px; border: 1px solid #dcd3ee; border-radius: 9px; background: #fff; color: #3b2a68; font: inherit; font-size: 13px; }
        .textarea { min-height: 105px; resize: vertical; }
        .input:focus, .select:focus, .textarea:focus { outline: 3px solid #e8e2f6; border-color: #867ab9; }
        .help { color: #857b99; font-size: 12px; line-height: 1.5; }
        .error { color: #b42318; font-size: 12px; }
        .error-summary { border-radius: 10px; padding: 12px 15px; margin-bottom: 18px; color: #9b1c1c; background: #fff0ef; font-size: 13px; }
        .empty-coa { border-radius: 10px; padding: 13px; color: #8a4b00; background: #fff7e5; font-size: 13px; }
        .actions { display: flex; justify-content: space-between; gap: 12px; margin-top: 24px; }
        .actions-right { margin-left: auto; display: flex; gap: 10px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 17px; border: 0; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #867ab9; color: #fff; }
        .btn-secondary { background: #f1eef8; color: #5d4e81; }
        .preview { display: none; margin-top: 14px; }
        .preview img { display: block; max-width: 100%; max-height: 280px; border: 1px solid #e5deef; border-radius: 12px; object-fit: contain; background: #faf9fc; }
        .preview-name { color: #6a5c8e; font-size: 12px; margin-top: 7px; }
        @media (max-width: 760px) { .sidebar { position: relative; width: 100%; max-height: none; } .menu { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); } .main { margin-left: 0; } .topbar { padding: 10px 18px; } .content { padding: 22px 16px 36px; } .card { padding: 18px; } .form-grid, .item-details, .item-row { grid-template-columns: 1fr; } .field-full, .item-list { grid-column: auto; } .tracker-step { align-items: flex-start; flex-direction: column; gap: 6px; } .tracker-step:not(:last-child)::after { position: absolute; left: 31px; right: 0; top: 15px; margin: 0; } }
    </style>
    @include('partials.mandala-sidebar-consistency')
</head>
<body>
<aside class="sidebar">
    <div class="brand"><a href="{{ route('pengurus.dashboard') }}" aria-label="Dashboard Mandala"><img src="{{ asset('images/logo-aksiara.png') }}" alt="Ranah Rengkuh"></a><span class="brand-label">MANAJEMEN · MANDALA</span></div>
    <nav class="menu" aria-label="Navigasi Mandala">
        <a href="{{ route('pengurus.dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><path d="M9 22V12h6v10"></path></svg><span>Dashboard</span></a>
        <a href="{{ route('pengurus.kegiatan.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18"></path></svg><span>Kelola Kegiatan</span></a>
        <a href="{{ route('pengurus.volunteer.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg><span>Kelola Volunteer</span></a>
        <a href="{{ route('pengurus.laporan.pendaftar') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6M8 13h8M8 17h8"></path></svg><span>Laporan Pendaftar</span></a>
        <a href="{{ route('pengurus.rekap.pembayaran') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2"></rect><path d="M1 10h22"></path></svg><span>Rekap Pembayaran</span></a>
        <a href="{{ route('pengurus.generate.rab.ai') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8l-6.2 3.2L7 14.2 2 9.3l6.9-1L12 2z"></path></svg><span>Generate RAB AI</span></a>
        <a href="{{ route('pengurus.coa.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg><span>Kelola Bagan Akun (COA)</span></a>
        <a href="{{ route('pengurus.transaksi-lain.index') }}" class="active" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 18h7"></path></svg><span>Transaksi Lain-Lain</span></a>
    </nav>
</aside>
<main class="main">
    <header class="topbar"><span>Manajemen / Transaksi Lain-Lain / {{ ucfirst($tipe) }}</span>@include('partials.account-header-actions', ['role' => 'mandala'])</header>
    <section class="content">
        <a class="back-link" href="{{ route('pengurus.transaksi-lain.index') }}">← Kembali ke Transaksi Lain-Lain</a>
        <h1 class="page-title">Tambah {{ ucfirst($tipe) }}</h1>
        <p class="subtitle">Lengkapi informasi, akun jurnal, dan bukti transaksi.</p>
        <div class="card">
            @if ($errors->any())
                <div class="error-summary" role="alert">Periksa kembali isian berikut: {{ $errors->first() }}</div>
            @endif
            <div class="tracker" aria-label="Tahapan transaksi">
                <div class="tracker-step active" data-step-indicator="0"><span class="tracker-number">1</span><span>Informasi Dasar</span></div>
                <div class="tracker-step" data-step-indicator="1"><span class="tracker-number">2</span><span>Akun COA & Jurnal</span></div>
                <div class="tracker-step" data-step-indicator="2"><span class="tracker-number">3</span><span>Upload Nota</span></div>
            </div>
            <form method="POST" action="{{ route('pengurus.transaksi-lain.store', $tipe) }}" enctype="multipart/form-data" id="transaction-form">
                @csrf
                <fieldset class="panel" data-step-panel="0">
                    <h2>Informasi dasar {{ $tipe }}</h2>
                    <p class="panel-note">Pilih jenis transaksi atau tambahkan jenis baru. Jenis baru tersimpan saat transaksi disimpan.</p>
                    <div class="form-grid">
                        <div class="field">
                            <label for="tanggal">Tanggal transaksi <span aria-hidden="true">*</span></label>
                            <input class="input" id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', now()->toDateString()) }}" required>
                            @error('tanggal')<span class="error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="jenis">Jenis {{ $tipe }} <span aria-hidden="true">*</span></label>
                            <select class="select" id="jenis" name="jenis" required>
                                <option value="">Pilih jenis transaksi</option>
                                @foreach ($jenisList as $jenis)
                                    <option value="{{ $jenis }}" @selected(old('jenis') === $jenis)>{{ $jenis }}</option>
                                @endforeach
                                <option value="__tambah__" @selected(old('jenis') === '__tambah__')>+ Tambah jenis baru</option>
                            </select>
                            @error('jenis')<span class="error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field field-full" id="jenis-baru-field" hidden>
                            <label for="jenis_baru">Nama jenis baru <span aria-hidden="true">*</span></label>
                            <input class="input" id="jenis_baru" type="text" maxlength="50" placeholder="Masukkan nama jenis">
                            <button class="btn btn-secondary" id="simpan-jenis" type="button">Tambah jenis</button>
                            <span class="help" id="jenis-status" role="status" aria-live="polite"></span>
                        </div>
                        @if ($tipe === 'pengeluaran')
                            <div class="item-details" id="item-details" hidden>
                                <div class="item-list" id="items-list"></div>
                                <button class="btn btn-secondary" id="tambah-barang" type="button">+ Tambah barang</button>
                                @error('items')<span class="error field-full">{{ $message }}</span>@enderror
                            </div>
                            <div class="field field-full" id="acara-total-field" hidden>
                                <label for="nominal-acara">Total (Rp)</label>
                                <input class="input" id="nominal-acara" name="nominal" type="number" readonly value="{{ old('nominal') }}" placeholder="Jumlah seluruh subtotal barang">
                                <span class="help">Total transaksi adalah jumlah dari subtotal setiap barang.</span>
                            </div>
                            <template id="item-template">
                                <div class="item-row">
                                    <div class="item-row-title"><span data-item-title></span><button class="btn btn-secondary" type="button" data-remove-item>Hapus</button></div>
                                    <div class="field">
                                        <label for="item-nama-__INDEX__">Nama barang <span aria-hidden="true">*</span></label>
                                        <input class="input" id="item-nama-__INDEX__" data-item-field="nama" name="items[__INDEX__][nama]" type="text" maxlength="150" placeholder="Contoh: Konsumsi acara" required>
                                    </div>
                                    <div class="field">
                                        <label for="item-harga-__INDEX__">Harga barang (Rp) <span aria-hidden="true">*</span></label>
                                        <input class="input" id="item-harga-__INDEX__" data-item-field="harga" name="items[__INDEX__][harga]" type="number" min="0.01" step="0.01" placeholder="Contoh: 25000" required>
                                    </div>
                                    <div class="field">
                                        <label for="item-qty-__INDEX__">Qty <span aria-hidden="true">*</span></label>
                                        <input class="input" id="item-qty-__INDEX__" data-item-field="qty" name="items[__INDEX__][qty]" type="number" min="1" step="1" placeholder="Contoh: 10" required>
                                    </div>
                                    <div class="field">
                                        <label for="item-total-__INDEX__">Total item (Rp)</label>
                                        <input class="input" id="item-total-__INDEX__" data-item-total type="number" readonly placeholder="Harga × qty">
                                    </div>
                                </div>
                            </template>
                        @endif
                        <div class="field" id="nominal-field">
                            <label for="nominal">Total (Rp) <span aria-hidden="true">*</span></label>
                            <input class="input" id="nominal" name="nominal" type="number" min="0.01" step="0.01" value="{{ old('nominal') }}" placeholder="Contoh: 250000" required>
                            @error('nominal')<span class="error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field field-full" id="note-step1">
                            <label for="deskripsi-step1">Catatan transaksi</label>
                            <textarea class="textarea" id="deskripsi-step1" name="deskripsi" maxlength="1000" placeholder="Tuliskan keterangan singkat jika diperlukan">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="actions"><span></span><button class="btn btn-primary" type="button" data-next>Berikutnya: Pilih Akun</button></div>
                </fieldset>
                <fieldset class="panel" data-step-panel="1" disabled hidden>
                    <h2>Pemetaan akun COA dan jurnal</h2>
                    <p class="panel-note">{{ ucfirst($tipe) }} dicatat pada posisi <strong>{{ strtoupper($posisi) }}</strong>. Akun di bawah sudah disaring sesuai posisi tersebut.</p>
                    <div class="form-grid">
                        <div class="field field-full" id="note-step2" hidden>
                            <label for="deskripsi-step2">Catatan transaksi</label>
                            <textarea class="textarea" id="deskripsi-step2" name="deskripsi" maxlength="1000" placeholder="Tuliskan keterangan singkat jika diperlukan" disabled>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<span class="error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field field-full">
                            <label for="id_akun">Akun COA <span aria-hidden="true">*</span></label>
                            @if ($coaList->isEmpty())
                                <div class="empty-coa">Belum ada akun COA dengan posisi {{ $posisi }}. Tambahkan akun tersebut melalui menu Kelola Bagan Akun (COA) terlebih dahulu.</div>
                                <select class="select" id="id_akun" name="id_akun" required disabled>
                                    <option value="">Akun COA belum tersedia</option>
                                </select>
                            @else
                                <select class="select" id="id_akun" name="id_akun" required>
                                    <option value="">Pilih akun COA</option>
                                    @foreach ($coaList as $coa)
                                        <option value="{{ $coa->ID_Akun }}" @selected((string) old('id_akun') === (string) $coa->ID_Akun)>{{ $coa->ID_Akun }} — {{ $coa->Nama_Akun }} ({{ $coa->Jenis_Akun }})</option>
                                    @endforeach
                                </select>
                            @endif
                            <span class="help">Posisi jurnal yang akan disimpan: {{ strtoupper($posisi) }}.</span>
                            @error('id_akun')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="actions"><button class="btn btn-secondary" type="button" data-back>Kembali</button><div class="actions-right"><button class="btn btn-primary" type="button" data-next @disabled($coaList->isEmpty())>Berikutnya: Unggah Nota</button></div></div>
                </fieldset>
                <fieldset class="panel" data-step-panel="2" disabled hidden>
                    <h2>Unggah nota transaksi</h2>
                    <p class="panel-note">Unggah foto atau scan nota sebagai bukti transaksi sebelum menyimpan.</p>
                    <div class="form-grid">
                        <div class="field field-full">
                            <label for="bukti_nota">Gambar bukti transaksi <span aria-hidden="true">*</span></label>
                            <input class="input" id="bukti_nota" name="bukti_nota" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                            <span class="help">Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 5 MB.</span>
                            @error('bukti_nota')<span class="error">{{ $message }}</span>@enderror
                            <div class="preview" id="image-preview"><img id="preview-image" alt="Preview bukti transaksi"><div class="preview-name" id="preview-name"></div></div>
                        </div>
                    </div>
                    <div class="actions"><button class="btn btn-secondary" type="button" data-back>Kembali</button><div class="actions-right"><button class="btn btn-primary" type="submit">Simpan Transaksi</button></div></div>
                </fieldset>
            </form>
        </div>
    </section>
</main>
<script>
    const panels = [...document.querySelectorAll('[data-step-panel]')];
    const indicators = [...document.querySelectorAll('[data-step-indicator]')];
    let activeStep = 0;

    const jenisSelect = document.getElementById('jenis');
    const jenisBaruField = document.getElementById('jenis-baru-field');
    const jenisBaruInput = document.getElementById('jenis_baru');
    const simpanJenisButton = document.getElementById('simpan-jenis');
    const jenisStatus = document.getElementById('jenis-status');
    const nominalField = document.getElementById('nominal-field');
    const nominalInput = document.getElementById('nominal');
    const itemDetails = document.getElementById('item-details');
    const itemsList = document.getElementById('items-list');
    const tambahBarangButton = document.getElementById('tambah-barang');
    const acaraTotalField = document.getElementById('acara-total-field');
    const acaraTotalInput = document.getElementById('nominal-acara');
    const noteStep1 = document.getElementById('note-step1');
    const noteStep2 = document.getElementById('note-step2');
    const noteInputStep1 = document.getElementById('deskripsi-step1');
    const noteInputStep2 = document.getElementById('deskripsi-step2');
    const oldItems = @json($oldItems);

    function renumberItemRows() {
        itemsList.querySelectorAll('.item-row').forEach((row, index) => {
            row.querySelector('[data-item-title]').textContent = `Barang ${index + 1}`;
            ['nama', 'harga', 'qty'].forEach((fieldName) => {
                const input = row.querySelector(`[data-item-field="${fieldName}"]`);
                const inputId = `item-${fieldName}-${index}`;
                input.name = `items[${index}][${fieldName}]`;
                input.id = inputId;
                row.querySelector(`label[for^="item-${fieldName}-"]`).htmlFor = inputId;
            });
            const totalInput = row.querySelector('[data-item-total]');
            totalInput.id = `item-total-${index}`;
            row.querySelector('label[for^="item-total-"]').htmlFor = totalInput.id;
            row.querySelector('[data-remove-item]').disabled = itemsList.children.length === 1;
        });
        tambahBarangButton.disabled = itemsList.children.length >= 50 || !jenisAcaraSelected();
    }

    function jenisAcaraSelected() {
        return jenisSelect.value.toLocaleLowerCase('id') === 'acara';
    }

    function addItemRow(item = {}) {
        const template = document.getElementById('item-template').innerHTML;
        const index = itemsList.children.length;
        const rowContainer = document.createElement('div');
        rowContainer.innerHTML = template.replaceAll('__INDEX__', index);
        const row = rowContainer.firstElementChild;
        row.querySelector('[data-item-title]').textContent = `Barang ${index + 1}`;
        row.querySelector('[data-item-field="nama"]').value = item.nama ?? '';
        row.querySelector('[data-item-field="harga"]').value = item.harga ?? '';
        row.querySelector('[data-item-field="qty"]').value = item.qty ?? '';
        itemsList.append(row);
        renumberItemRows();
        updateAcaraTotal();
    }

    function updateAcaraTotal() {
        if (!itemDetails || itemDetails.hidden) {
            return;
        }

        let totalSemuaBarang = 0;
        itemsList.querySelectorAll('.item-row').forEach((row) => {
            const harga = Number(row.querySelector('[data-item-field="harga"]').value);
            const qty = Number(row.querySelector('[data-item-field="qty"]').value);
            const totalItem = harga > 0 && qty > 0 ? Math.round(harga * qty * 100) / 100 : 0;
            row.querySelector('[data-item-total]').value = totalItem > 0 ? totalItem.toFixed(2) : '';
            totalSemuaBarang += totalItem;
        });

        acaraTotalInput.value = totalSemuaBarang > 0 ? totalSemuaBarang.toFixed(2) : '';
    }

    function updateJenisFields() {
        const isJenisBaru = jenisSelect.value === '__tambah__';
        jenisBaruField.hidden = !isJenisBaru;
        jenisBaruInput.disabled = !isJenisBaru;
        jenisBaruInput.required = isJenisBaru;

        const jenisAcara = Boolean(itemDetails) && (jenisSelect.value === 'Acara'
            || (isJenisBaru && jenisBaruInput.value.trim().toLocaleLowerCase('id') === 'acara'));
        noteStep1.hidden = jenisAcara;
        noteStep2.hidden = !jenisAcara;
        noteInputStep1.disabled = jenisAcara;
        noteInputStep2.disabled = !jenisAcara;

        if (!itemDetails) {
            return;
        }

        itemDetails.hidden = !jenisAcara;
        acaraTotalField.hidden = !jenisAcara;
        itemsList.querySelectorAll('[data-item-field]').forEach((field) => {
            field.disabled = !jenisAcara;
            field.required = jenisAcara;
        });
        acaraTotalInput.disabled = !jenisAcara;
        tambahBarangButton.disabled = !jenisAcara || itemsList.children.length >= 50;
        nominalField.hidden = jenisAcara;
        nominalInput.disabled = jenisAcara;
        nominalInput.required = !jenisAcara;
        updateAcaraTotal();
    }

    jenisSelect.addEventListener('change', updateJenisFields);
    if (itemDetails) {
        (Array.isArray(oldItems) && oldItems.length ? oldItems : [{}]).forEach((item) => addItemRow(item));
        tambahBarangButton.addEventListener('click', () => {
            if (itemsList.children.length < 50) {
                addItemRow();
            }
        });
        itemsList.addEventListener('input', updateAcaraTotal);
        itemsList.addEventListener('click', (event) => {
            if (!event.target.matches('[data-remove-item]') || itemsList.children.length <= 1) {
                return;
            }

            event.target.closest('.item-row').remove();
            renumberItemRows();
            updateAcaraTotal();
        });
    }
    simpanJenisButton.addEventListener('click', async () => {
        const nama = jenisBaruInput.value.trim();
        jenisStatus.textContent = '';

        if (!nama) {
            jenisStatus.textContent = 'Nama jenis wajib diisi.';
            jenisBaruInput.focus();
            return;
        }

        simpanJenisButton.disabled = true;
        simpanJenisButton.textContent = 'Menyimpan…';

        try {
            const response = await fetch(@json(route('pengurus.transaksi-lain.jenis.store', $tipe)), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('#transaction-form input[name="_token"]').value,
                },
                body: JSON.stringify({ nama }),
            });
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Jenis baru gagal ditambahkan.');
            }

            let option = [...jenisSelect.options].find((item) => item.value === result.nama);
            if (!option) {
                option = new Option(result.nama, result.nama);
                jenisSelect.add(option, jenisSelect.options[jenisSelect.options.length - 1]);
            }
            jenisSelect.value = result.nama;
            jenisBaruInput.value = '';
            jenisStatus.textContent = result.sudah_ada ? 'Jenis tersebut sudah tersedia.' : 'Jenis berhasil ditambahkan.';
            updateJenisFields();
        } catch (error) {
            jenisStatus.textContent = error.message;
        } finally {
            simpanJenisButton.disabled = false;
            simpanJenisButton.textContent = 'Tambah jenis';
        }
    });
    noteInputStep1.addEventListener('input', () => { noteInputStep2.value = noteInputStep1.value; });
    noteInputStep2.addEventListener('input', () => { noteInputStep1.value = noteInputStep2.value; });
    updateJenisFields();

    function showStep(step) {
        activeStep = step;
        panels.forEach((panel, index) => {
            panel.hidden = index !== step;
            panel.disabled = index > step;
        });
        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === step);
            indicator.classList.toggle('complete', index < step);
        });
    }

    document.querySelectorAll('[data-next]').forEach((button) => {
        button.addEventListener('click', () => {
            const fields = [...panels[activeStep].querySelectorAll('input, select, textarea')]
                .filter((field) => !field.disabled);
            const firstInvalid = fields.find((field) => !field.checkValidity());

            if (firstInvalid) {
                firstInvalid.reportValidity();
                return;
            }

            showStep(Math.min(activeStep + 1, panels.length - 1));
        });
    });

    document.querySelectorAll('[data-back]').forEach((button) => {
        button.addEventListener('click', () => showStep(Math.max(activeStep - 1, 0)));
    });

    document.getElementById('bukti_nota').addEventListener('change', (event) => {
        const file = event.target.files[0];
        const preview = document.getElementById('image-preview');

        if (!file) {
            preview.style.display = 'none';
            return;
        }

        document.getElementById('preview-image').src = URL.createObjectURL(file);
        document.getElementById('preview-name').textContent = file.name;
        preview.style.display = 'block';
    });
</script>
</body>
</html>
