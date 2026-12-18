<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Kegiatan | Ranah Rengkuh</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

/* SIDEBAR FIGMA */
.sidebar { position: fixed; inset: 0 auto 0 0; width: 256px; background: #ded7f4; padding: 24px 16px; display: flex; flex-direction: column; z-index: 10; }
.brand { padding: 0 8px 8px; }
.brand img { width: 150px; max-height: 65px; object-fit: contain; }
.brand-label { display: block; font-size: 9px; font-weight: 800; letter-spacing: 1.5px; color: #55447a; margin: 6px 0 16px; text-transform: uppercase; }
.menu { display: flex; flex-direction: column; gap: 6px; }
.menu a { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 10px; color: #55447a; text-decoration: none; font-size: 13px; font-weight: 600; transition: all .2s; }
.menu a:hover, .menu a.active { background: #5d4692; color: white; }
.logout-box { margin-top: 24px; padding-top: 20px; border-top: 1px solid rgba(85, 68, 122, 0.15); margin-bottom: 8px; }
.logout-box button { width: 100%; border: none; background: transparent; color: #55447a; display: flex; align-items: center; gap: 12px; padding: 11px 14px; font-size: 13px; font-weight: 600; cursor: pointer; border-radius: 10px; }
.logout-box button:hover { background: rgba(93, 70, 146, 0.12); }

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

.form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 11px 14px;
    border-radius: 9px;
    border: 1px solid #dcd3ee;
    font-size: 13px;
    color: #3b2a68;
    background: #ffffff;
    outline: none;
    font-family: inherit;
}

.form-input:focus, .form-select:focus, .form-textarea:focus {
    border-color: #7b59bf;
}

.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid #f0eafb;
}

.btn-batal {
    padding: 11px 20px;
    border-radius: 9px;
    border: 1px solid #d4c9e8;
    background: transparent;
    color: #645585;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-simpan {
    padding: 11px 24px;
    border-radius: 9px;
    border: none;
    background: #867ab9;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s;
}

.btn-simpan:hover {
    background: #5d4692;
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
            <span>Manajemen / Kelola Kegiatan / </span> Edit Kegiatan
        </div>

        @include('partials.account-header-actions', ['role' => 'mandala'])
    </header>

    <div class="content">

        <h1 class="page-title">Edit Kegiatan</h1>
        <p class="page-subtitle">Perbarui rincian, jadwal, kuota, atau biaya pendaftaran kegiatan.</p>

        <div class="form-card">
            <form method="POST" action="{{ route('pengurus.kegiatan.update', $kegiatan->ID_Kegiatan) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" class="form-input" value="{{ old('nama_kegiatan', $kegiatan->Nama_Kegiatan) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Pendidikan" {{ old('kategori', $kegiatan->Kategori) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                            <option value="Lingkungan" {{ old('kategori', $kegiatan->Kategori) == 'Lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                            <option value="Sosial" {{ old('kategori', $kegiatan->Kategori) == 'Sosial' ? 'selected' : '' }}>Sosial</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal_kegiatan" class="form-input" value="{{ old('tanggal_kegiatan', date('Y-m-d', strtotime($kegiatan->Tanggal_Kegiatan))) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Waktu Kegiatan</label>
                        <input type="text" name="waktu" class="form-input" value="{{ old('waktu', $kegiatan->Waktu ?? '09.00 - 12.00 WIB') }}">
                    </div>

                    <div class="form-group">
                        <label>Lokasi Kegiatan</label>
                        <input type="text" name="lokasi" class="form-input" value="{{ old('lokasi', $kegiatan->Lokasi) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Penyelenggara</label>
                        <input type="text" name="penyelenggara" class="form-input" value="{{ old('penyelenggara', $kegiatan->Penyelenggara ?? 'Ranah Rengkuh') }}">
                    </div>

                    <div class="form-group">
                        <label>Kuota Relawan</label>
                        <input type="number" name="kuota" class="form-input" min="1" max="1000" value="{{ old('kuota', $kegiatan->Kuota) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Biaya Pendaftaran / Komitmen (Rp)</label>
                        <input type="number" name="biaya" class="form-input" min="0" value="{{ old('biaya', $kegiatan->Biaya) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Foto Poster / Dokumentasi Kegiatan (Biarkan kosong jika tidak ingin mengubah)</label>
                    <input type="file" name="foto_kegiatan" class="form-input" accept="image/*">
                    @if($kegiatan->Foto_Kegiatan)
                        <small style="color: #6a5c8e; margin-top: 4px;">Foto saat ini: {{ $kegiatan->Foto_Kegiatan }}</small>
                    @endif
                </div>

                <div class="form-group">
                    <label>Deskripsi Kegiatan</label>
                    <textarea name="deskripsi" rows="3" class="form-textarea">{{ old('deskripsi', $kegiatan->Deskripsi) }}</textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Tujuan Kegiatan</label>
                        <textarea name="tujuan" rows="2" class="form-textarea">{{ old('tujuan', $kegiatan->Tujuan) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Aktivitas Volunteer</label>
                        <textarea name="aktivitas" rows="2" class="form-textarea">{{ old('aktivitas', $kegiatan->Aktivitas) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Persyaratan Volunteer</label>
                        <textarea name="persyaratan" rows="2" class="form-textarea">{{ old('persyaratan', $kegiatan->Persyaratan) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Perlengkapan yang Dibawa</label>
                        <textarea name="perlengkapan" rows="2" class="form-textarea">{{ old('perlengkapan', $kegiatan->Perlengkapan) }}</textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('pengurus.kegiatan.index') }}" class="btn-batal">Batal</a>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>
        </div>

    </div>
</main>

@include('partials.custom-form-validation')
</body>
</html>



