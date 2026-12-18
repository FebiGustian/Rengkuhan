<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kegiatan | Ranah Rengkuh</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

/* SIDEBAR FIGMA PENGURUS 256px */
.sidebar { position: fixed; inset: 0 auto 0 0; width: 256px; background: #ded7f4; padding: 24px 18px; display: flex; flex-direction: column; z-index: 10; }
.brand { padding: 0 8px 12px; text-align: left; }
.brand img { width: 145px; max-height: 52px; object-fit: contain; }
.brand-label { display: block; font-size: 10px; font-weight: 800; letter-spacing: 1.5px; color: #55447a; margin: 6px 0 16px; text-transform: uppercase; }
.menu { display: flex; flex-direction: column; gap: 6px; }
.menu a { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 10px; color: #55447a; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: all .2s; }
.menu a:hover { background: #e8e2f6; color: #55447a; }
.menu a.active { background: #867ab9; color: #ffffff; }
.menu a svg { width: 19px; height: 19px; flex-shrink: 0; }
.logout-box { margin-top: auto; padding-top: 16px; border-top: 1px solid #c9bee4; }
.logout-box button { width: 100%; border: none; background: transparent; color: #55447a; display: flex; align-items: center; gap: 12px; padding: 11px 14px; font-size: 13.5px; font-weight: 600; cursor: pointer; border-radius: 10px; transition: background .2s; }
.logout-box button:hover { background: #e8e2f6; }

/* MAIN */
.main { margin-left: 256px; min-height: 100vh; }
.topbar { height: 58px; background: #7bbcf5; display: flex; justify-content: space-between; align-items: center; padding: 0 32px; color: #2e2154; font-size: 13px; font-weight: 600; }
.breadcrumb { color: #2b1d56; }
.topbar-right { display: flex; align-items: center; gap: 16px; }
.user-profile { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; }
.user-avatar { width: 30px; height: 30px; background: #ffffff; border-radius: 50%; display: grid; place-items: center; font-size: 13px; color: #5d4692; }

.content { padding: 28px 32px 50px; }
.page-title { font-size: 26px; font-weight: 800; color: #3b2a68; margin: 0 0 6px; }
.page-subtitle { font-size: 13px; color: #6a5c8e; margin: 0 0 24px; }

/* FORM CARD FIGMA */
.form-card {
    background: #ffffff;
    border: 1px solid #ebe4f7;
    border-radius: 16px;
    padding: 28px 32px;
    max-width: 900px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.04);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-bottom: 18px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 16px;
}

.form-group label {
    font-size: 12px;
    font-weight: 700;
    color: #4b3977;
}

.required-indicator {
    color: #dc2626;
    font-weight: 800;
}

.required-indicator { margin-left: 3px; }

.form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 11px 14px;
    border-radius: 9px;
    border: 1px solid #dcd3ee;
    font-size: 13px;
    color: #3b2a68;
    background: #ffffff;
    outline: none;
    transition: border-color .2s;
}

.form-input:focus, .form-select:focus, .form-textarea:focus {
    border-color: #5d4692;
    box-shadow: 0 0 0 3px rgba(93, 70, 146, 0.12);
}

.form-actions {
    display: flex;
    gap: 14px;
    margin-top: 24px;
}

.btn-batal {
    padding: 12px 24px;
    border: 1px solid #d6cbe9;
    background: #ffffff;
    color: #55447a;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.btn-simpan {
    padding: 12px 28px;
    border: none;
    background: #5d4692;
    color: #ffffff;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(93, 70, 146, 0.2);
}

@media(max-width: 900px) {
    .form-grid { grid-template-columns: 1fr; }
    .sidebar { position: relative; width: 100%; }
    .main { margin-left: 0; }
}
</style>
    @include('partials.mandala-sidebar-consistency')
</head>

<body>

@include('partials.mandala-sidebar')

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Manajemen / Kelola Kegiatan / </span> Tambah Kegiatan
        </div>

        @include('partials.account-header-actions', ['role' => 'mandala'])
    </header>

    <div class="content">

        <h1 class="page-title">Tambah Kegiatan Baru</h1>
        <p class="page-subtitle">Lengkapi formulir untuk mempublikasikan program kerelawanan baru.</p>

        <div class="form-card">
            <form method="POST" action="{{ route('pengurus.kegiatan.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama_kegiatan">Nama Kegiatan <span class="required-indicator" aria-hidden="true">*</span></label>
                        <input id="nama_kegiatan" type="text" name="nama_kegiatan" class="form-input" placeholder="Contoh: Mengajar Anak Binaan" required>
                    </div>

                    <div class="form-group">
                        <label for="kategori">Program <span class="required-indicator" aria-hidden="true">*</span></label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <select id="kategori" name="kategori" class="form-select" style="flex: 1;" required>
                                <option value="Pendidikan">Pendidikan</option>
                                <option value="Lingkungan">Lingkungan</option>
                                <option value="Sosial">Sosial</option>
                            </select>
                            <button type="button" id="btn-tambah-program" onclick="toggleTambahProgram(true)" style="padding: 10px 14px; border-radius: 10px; border: 1px solid #d4cbe5; background: #f3effb; color: #5b3cc4; font-weight: 600; font-size: 13px; cursor: pointer; white-space: nowrap;">+ Tambah</button>
                            <button type="button" id="btn-hapus-program" onclick="hapusProgramTerpilih()" style="padding: 10px 14px; border-radius: 10px; border: 1px solid #f5c2c7; background: #fff5f5; color: #c92a2a; font-weight: 600; font-size: 13px; cursor: pointer; white-space: nowrap;">Hapus</button>
                        </div>
                        <div id="tambah-program-box" style="display: none; margin-top: 8px; gap: 8px; align-items: center;">
                            <input type="text" id="input-program-baru" class="form-input" placeholder="Nama program baru..." style="flex: 1;">
                            <button type="button" onclick="simpanProgramBaru()" style="padding: 10px 14px; border-radius: 10px; border: none; background: #5b3cc4; color: #fff; font-weight: 600; font-size: 13px; cursor: pointer; white-space: nowrap;">Simpan</button>
                            <button type="button" onclick="toggleTambahProgram(false)" style="padding: 10px 14px; border-radius: 10px; border: 1px solid #ddd; background: #fff; color: #555; font-weight: 600; font-size: 13px; cursor: pointer; white-space: nowrap;">Batal</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_kegiatan">Tanggal Pelaksanaan <span class="required-indicator" aria-hidden="true">*</span></label>
                        <input id="tanggal_kegiatan" type="date" name="tanggal_kegiatan" class="form-input" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_kegiatan') }}" required>
                        @error('tanggal_kegiatan')
                            <small style="color: #dc2626; font-size: 12px; display: block; margin-top: 4px;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Waktu Kegiatan</label>
                        <input type="text" name="waktu" class="form-input" placeholder="09.00 - 12.00 WIB" value="09.00 - 12.00 WIB">
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi Kegiatan <span class="required-indicator" aria-hidden="true">*</span></label>
                        <input id="lokasi" type="text" name="lokasi" class="form-input" placeholder="Semarang" required>
                    </div>

                    <div class="form-group">
                        <label>Penyelenggara</label>
                        <input type="text" name="penyelenggara" class="form-input" placeholder="Ranah Rengkuh" value="Ranah Rengkuh">
                    </div>

                    <div class="form-group">
                        <label for="kuota">Kuota Relawan <span class="required-indicator" aria-hidden="true">*</span></label>
                        <input id="kuota" type="number" name="kuota" class="form-input" min="1" max="1000" placeholder="20" required>
                    </div>

                    <div class="form-group">
                        <label for="biaya">Biaya Pendaftaran / Komitmen (Rp) <span class="required-indicator" aria-hidden="true">*</span></label>
                        <input id="biaya" type="number" name="biaya" class="form-input" min="0" placeholder="50000" value="50000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Foto Poster / Dokumentasi Kegiatan</label>
                    <input type="file" name="foto_kegiatan" class="form-input" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Deskripsi Kegiatan</label>
                    <textarea name="deskripsi" rows="3" class="form-textarea" placeholder="Jelaskan gambaran umum kegiatan..."></textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Tujuan Kegiatan</label>
                        <textarea name="tujuan" rows="2" class="form-textarea" placeholder="Tujuan yang ingin dicapai..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Aktivitas Volunteer</label>
                        <textarea name="aktivitas" rows="2" class="form-textarea" placeholder="Hal apa saja yang dilakukan volunteer..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Persyaratan Volunteer</label>
                        <textarea name="persyaratan" rows="2" class="form-textarea" placeholder="Syarat usia, komitmen, dll..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Perlengkapan yang Dibawa</label>
                        <textarea name="perlengkapan" rows="2" class="form-textarea" placeholder="Alat tulis, botol minum, pakaian..."></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('pengurus.kegiatan.index') }}" class="btn-batal">Batal</a>
                    <button type="submit" class="btn-simpan">Publikasikan Kegiatan</button>
                </div>
            </form>
        </div>

    </div>
</main>

<script>
document.querySelectorAll('form [required]').forEach(function (el) {
    var labelEl = el.id ? document.querySelector('label[for="' + el.id + '"]') : null;
    if (!labelEl) {
        var group = el.closest('.form-group');
        labelEl = group ? group.querySelector('label') : null;
    }
    var labelText = labelEl ? labelEl.textContent.replace(/\*/g, '').trim() : 'Kolom ini';

    el.addEventListener('invalid', function () {
        if (el.validity.valueMissing) {
            el.setCustomValidity(labelText + ' wajib diisi.');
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
<script>
const PROGRAM_STORAGE_KEY = 'rengkuhan_programs';

function loadProgramsFromStorage() {
    var select = document.getElementById('kategori');
    if (!select) return;
    try {
        var saved = localStorage.getItem(PROGRAM_STORAGE_KEY);
        if (!saved) return;
        var list = JSON.parse(saved);
        if (!Array.isArray(list) || list.length === 0) return;

        var currentVal = select.value;
        select.innerHTML = '';
        list.forEach(function (name) {
            var opt = document.createElement('option');
            opt.value = name;
            opt.textContent = name;
            select.appendChild(opt);
        });
        if (list.includes(currentVal)) {
            select.value = currentVal;
        }
    } catch (e) {}
}

function saveProgramsToStorage() {
    var select = document.getElementById('kategori');
    if (!select) return;
    try {
        var list = Array.from(select.options).map(function (opt) { return opt.value; });
        localStorage.setItem(PROGRAM_STORAGE_KEY, JSON.stringify(list));
    } catch (e) {}
}

document.addEventListener('DOMContentLoaded', loadProgramsFromStorage);

function toggleTambahProgram(show) {
    var box = document.getElementById('tambah-program-box');
    var input = document.getElementById('input-program-baru');
    if (!box) return;
    box.style.display = show ? 'flex' : 'none';
    if (show && input) {
        input.value = '';
        input.focus();
    }
}

function simpanProgramBaru() {
    var input = document.getElementById('input-program-baru');
    var select = document.getElementById('kategori');
    if (!input || !select) return;

    var nama = input.value.trim();
    if (!nama) {
        alert('Nama program baru wajib diisi.');
        input.focus();
        return;
    }

    var exists = Array.from(select.options).some(function (opt) {
        return opt.value.toLowerCase() === nama.toLowerCase();
    });

    if (!exists) {
        var option = document.createElement('option');
        option.value = nama;
        option.textContent = nama;
        select.appendChild(option);
    }

    select.value = Array.from(select.options).find(function (opt) {
        return opt.value.toLowerCase() === nama.toLowerCase();
    }).value;

    saveProgramsToStorage();
    toggleTambahProgram(false);
}

function hapusProgramTerpilih() {
    var select = document.getElementById('kategori');
    if (!select || select.selectedIndex < 0) return;

    if (select.options.length <= 1) {
        alert('Minimal harus ada 1 program.');
        return;
    }

    var selected = select.options[select.selectedIndex];
    if (confirm('Hapus program "' + selected.text + '" dari daftar?')) {
        select.remove(select.selectedIndex);
        saveProgramsToStorage();
    }
}
</script>
</body>
</html>



