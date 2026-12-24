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

@include('partials.mandala-sidebar')

<main class="main">

    <header class="topbar">
        <div class="breadcrumb">
            <span>Manajemen / </span> Profil & Akun Mandala
        </div>

        @include('partials.account-header-actions', ['role' => 'mandala'])
    </header>

    <div class="content">

        <h1 class="page-title">Ubah Profil & Akun Mandala</h1>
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
                        <img class="profile-photo-preview" id="profile-photo-preview" src="" alt="Pratinjau foto profil" hidden>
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
                        <label>Kata sandi Baru (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Kata sandi Baru</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
                    </div>
                </div>

                <button type="submit" class="btn-save">
                    Simpan Perubahan Akun
                </button>
            </form>
        </div>

        <div class="profile-card" style="margin-top: 24px;">
            <h2 style="margin: 0 0 6px; font-size: 18px; font-weight: 800; color: #3b2a68;">Data Mandala Terdaftar</h2>
            <p style="margin: 0 0 18px; font-size: 13px; color: #6a5c8e;">Daftar seluruh pengurus Mandala yang terdaftar di sistem.</p>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1.5px solid #ebe4f7; text-align: left; color: #6a5c8e;">
                            <th style="padding: 10px 12px;">No</th>
                            <th style="padding: 10px 12px;">Nama</th>
                            <th style="padding: 10px 12px;">Email</th>
                            <th style="padding: 10px 12px;">Jabatan</th>
                            <th style="padding: 10px 12px;">No. Telepon</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mandalaList ?? [] as $index => $item)
                            <tr style="border-bottom: 1px solid #f2eef9;">
                                <td style="padding: 10px 12px;">{{ $index + 1 }}</td>
                                <td style="padding: 10px 12px; font-weight: 700; color: #3b2a68;">
                                    {{ $item->Nama }}
                                    @if ($item->ID_Mandala === $mandala->ID_Mandala)
                                        <span style="margin-left: 6px; padding: 2px 8px; border-radius: 999px; background: #ede9fe; color: #5d4692; font-size: 11px; font-weight: 700;">Anda</span>
                                    @endif
                                </td>
                                <td style="padding: 10px 12px;">{{ $item->Email }}</td>
                                <td style="padding: 10px 12px;">{{ $item->Jabatan ?: '-' }}</td>
                                <td style="padding: 10px 12px;">{{ $item->No_Telpon ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 16px 12px; text-align: center; color: #8c80a8;">Belum ada data mandala terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
@include('partials.custom-form-validation')
</body>
</html>
