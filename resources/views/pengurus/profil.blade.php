<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil & Akun Mandala | Aksiara</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    background: #eaf3ff;
    color: #3b2f66;
}

/* SIDEBAR FIGMA PENGURUS 256px */
.sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    width: 256px;
    background: #ded7f4;
    padding: 24px 18px;
    display: flex;
    flex-direction: column;
    z-index: 10;
}

.brand {
    padding: 0 8px 12px;
    text-align: left;
}

.brand img {
    width: 145px;
    max-height: 52px;
    object-fit: contain;
}

.brand-label {
    display: block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #55447a;
    margin: 6px 0 16px;
    text-transform: uppercase;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 10px;
    color: #55447a;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 600;
    transition: all .2s;
}

.menu a:hover {
    background: #e8e2f6;
    color: #55447a;
}

.menu a.active {
    background: #867ab9;
    color: #ffffff;
}

.menu a svg {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
}

/* LOGOUT DI TENGAH (KONSISTEN) */
.logout-box {
    margin-top: 24px;
    padding-top: 16px;
    border-top: 1px solid rgba(85, 68, 122, 0.2);
}

.logout-box button {
    width: 100%;
    border: none;
    background: transparent;
    color: #55447a;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 10px;
    transition: background .2s;
}

.logout-box button:hover { background: #e8e2f6; }
.logout-box button svg { width: 18px; height: 18px; flex-shrink: 0; }

/* MAIN CONTENT */
.main {
    margin-left: 256px;
    min-height: 100vh;
}

.topbar {
    height: 58px;
    background: #7bbcf5;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 32px;
    color: #2e2154;
    font-size: 13px;
    font-weight: 600;
}

.breadcrumb { color: #2b1d56; }
.breadcrumb span { opacity: 0.7; }

.topbar-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
}

.user-avatar {
    width: 30px;
    height: 30px;
    background: #ffffff;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 13px;
    color: #5d4692;
    overflow: hidden;
}

.user-avatar img { width: 100%; height: 100%; object-fit: cover; }
.user-profile { color: inherit; text-decoration: none; }
.profile-photo-preview { width: 94px; height: 94px; border: 3px solid #e8e2f6; border-radius: 50%; object-fit: cover; background: #f3f0fa; }
.profile-photo-placeholder { width: 94px; height: 94px; font-size: 30px; }
.profile-photo-field { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; margin-bottom: 20px; }
.profile-photo-field label { display: block; color: #4b387e; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
.profile-photo-help { display: block; margin-top: 6px; color: #857b99; font-size: 11px;
}

.content {
    padding: 28px 32px 50px;
}

.page-title {
    font-size: 26px;
    font-weight: 800;
    color: #3b2a68;
    margin: 0 0 6px;
}

.page-subtitle {
    font-size: 13px;
    color: #6a5c8e;
    margin: 0 0 24px;
}

/* PROFILE CARD */
.profile-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 32px;
    max-width: 760px;
    box-shadow: 0 4px 18px rgba(60, 45, 110, 0.04);
    border: 1px solid #ebe4f7;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 12px;
    font-weight: 700;
    color: #4b3977;
}

.form-input {
    padding: 11px 14px;
    border-radius: 9px;
    border: 1px solid #dcd3ee;
    font-size: 13.5px;
    color: #3b2a68;
    background: #ffffff;
    outline: none;
    font-family: inherit;
}

.form-input:focus {
    border-color: #867ab9;
}

.btn-save {
    padding: 11px 24px;
    border-radius: 9px;
    border: none;
    background: #867ab9;
    color: white;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s;
}

.btn-save:hover {
    background: #5d4692;
}

.alert-success {
    background: #e2f7ec;
    color: #17834a;
    padding: 12px 18px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
}

.alert-error {
    background: #fde8e8;
    color: #c81e1e;
    padding: 12px 18px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 13px;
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

<aside class="sidebar">
    <div class="brand">
        <a href="{{ route('pengurus.dashboard') }}" aria-label="Dashboard Mandala"><img src="{{ asset('images/logo-aksiara.png') }}" alt="Aksiara"></a>
        <span class="brand-label">MANAJEMEN · MANDALA</span>
    </div>

    <nav class="menu">
        <a href="{{ route('pengurus.dashboard') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('pengurus.kegiatan.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span>Kelola Kegiatan</span>
        </a>
        <a href="{{ route('pengurus.volunteer.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span>Kelola Volunteer</span>
        </a>
        <a href="{{ route('pengurus.laporan.pendaftar') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Laporan Pendaftar</span>
        </a>
        <a href="{{ route('pengurus.rekap.pembayaran') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
            <span>Rekap Pembayaran</span>
        </a>
        <a href="{{ route('pengurus.generate.rab.ai') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            <span>Generate RAB AI</span>
        </a>
        <a href="{{ route('pengurus.coa.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            <span>Kelola Bagan Akun (COA)</span>
        </a>
        <a href="{{ route('pengurus.transaksi-lain.index') }}" class="{{ request()->routeIs('pengurus.transaksi-lain.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 18h7"></path></svg>
            <span>Transaksi Lain-Lain</span>
        </a>
    </nav>
</aside>

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Manajemen / </span> Profil & Akun Mandala
        </div>

        @include('partials.account-header-actions', ['role' => 'mandala'])
    </header>

    <div class="content">

        <h1 class="page-title">Edit Profil & Akun Mandala</h1>
        <p class="page-subtitle">Perbarui informasi profil dan kata sandi akun kepengurusan kamu.</p>

        @if(session('success'))
            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                ⚠ {{ $errors->first() }}
            </div>
        @endif

        <div class="profile-card">
            <form method="POST" action="{{ route('pengurus.profil.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="profile-photo-field">
                    @if ($mandala->Foto_Profil)
                        <img class="profile-photo-preview" id="profile-photo-preview" src="{{ asset('storage/'.$mandala->Foto_Profil) }}" alt="Foto profil saat ini">
                    @else
                        <img class="profile-photo-preview" id="profile-photo-preview" src="" alt="Preview foto profil" hidden>
                        <span class="user-avatar profile-photo-placeholder" id="profile-photo-placeholder">{{ strtoupper(substr($mandala->Nama, 0, 1)) }}</span>
                    @endif
                    <div>
                        <label for="foto_profil">Foto profil Mandala</label>
                        <input type="file" name="foto_profil" id="foto_profil" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <span class="profile-photo-help">JPG, JPEG, PNG, atau WEBP. Maksimal 3 MB.</span>
                        @error('foto_profil')<span class="alert-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $mandala->Nama) }}" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label>Email Akun</label>
                        <input type="email" name="email" value="{{ old('email', $mandala->Email) }}" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor WhatsApp / Telepon</label>
                        <input type="text" name="no_telpon" value="{{ old('no_telpon', $mandala->No_Telpon) }}" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label>Jabatan / Peran di Mandala</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $mandala->Jabatan) }}" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label>Password Baru (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
                    </div>
                </div>

                <button type="submit" class="btn-save">
                    Simpan Perubahan Akun
                </button>
            </form>
        </div>

    </div>
</main>

<script>
    document.getElementById('foto_profil').addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (!file) return;

        const preview = document.getElementById('profile-photo-preview');
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
        document.getElementById('profile-photo-placeholder')?.setAttribute('hidden', 'hidden');
    });
</script>
</body>
</html>
