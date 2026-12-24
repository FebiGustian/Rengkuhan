<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Profil | Ranah Rengkuh</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #eaf4ff; color: #43396d; font-family: 'Segoe UI', Arial, sans-serif; }
        .main { min-height: 100vh; margin-left: 256px; }
        .topbar { height: 58px; padding: 0 28px; display: flex; align-items: center; justify-content: space-between; background: #7bbcf5; color: #3b2c68; font-size: 13px; font-weight: 600; }
        .content { max-width: 900px; padding: 30px 32px 50px; }
        .page-title { margin: 0 0 6px; color: #3b2c68; font-size: 26px; font-weight: 800; }
        .page-subtitle { margin: 0 0 22px; color: #71668f; font-size: 13px; }
        .card { padding: 24px; border: 1px solid #e1daf2; border-radius: 15px; background: #fff; box-shadow: 0 4px 18px rgba(60, 45, 110, .06); }
        .alert { margin-bottom: 16px; padding: 12px 15px; border-radius: 9px; font-size: 13px; }
        .alert-success { color: #17643a; background: #e4f6eb; }
        .alert-error { color: #a12b2b; background: #fff0ef; }
        .photo-row { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; margin-bottom: 24px; }
        .photo-preview { width: 100px; height: 100px; border: 3px solid #e8e2f6; border-radius: 50%; object-fit: cover; background: #f2effa; }
        .field-label { display: block; margin-bottom: 8px; color: #4b387e; font-size: 12px; font-weight: 700; }
        .field-help { display: block; margin-top: 6px; color: #857b99; font-size: 11px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 7px; }
        .form-group label { color: #4b387e; font-size: 12px; font-weight: 700; }
        .form-control { width: 100%; min-height: 43px; padding: 10px 12px; border: 1px solid #dcd3ee; border-radius: 9px; background: #fff; color: #3b2a68; font: inherit; font-size: 13px; }
        .form-control:focus { outline: 3px solid #e8e2f6; border-color: #867ab9; }
        .form-control:disabled { background: #f3f0fa; }
        .error { color: #b42318; font-size: 11px; }
        .btn-primary { margin-top: 22px; padding: 12px 18px; border: 0; border-radius: 9px; background: #6c54a3; color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-primary:hover { background: #553e8a; }
        @media (max-width: 860px) { .main { margin-left: 0; } .topbar { padding: 0 18px; } .content { padding: 22px 16px 36px; } }
        @media (max-width: 560px) { .form-grid { grid-template-columns: 1fr; } .card { padding: 18px; } }
    </style>
    @include('volunteer.partials.sidebar-styles')
</head>
<body>
@include('volunteer.partials.sidebar', ['activeMenu' => 'profile'])
<main class="main">
    <header class="topbar">
        <span>Ubah Profil</span>
        @include('partials.account-header-actions', ['role' => 'volunteer', 'photoOnlyAvatar' => true])
    </header>
    <section class="content">
        <h1 class="page-title">Ubah Profil Akun</h1>
        <p class="page-subtitle">Perbarui foto dan informasi akun volunteer.</p>
        @if (session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="alert alert-error" role="alert">{{ $errors->first() }}</div>@endif
        <div class="card">
            <form method="POST" action="{{ route('volunteer.profil.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="photo-row">
                    @if ($volunteer->Foto_Profil)
                        <img class="photo-preview" id="profile-photo-preview" src="{{ asset('storage/'.$volunteer->Foto_Profil) }}" alt="Foto profil saat ini">
                    @else
                        <img class="photo-preview" id="profile-photo-preview" src="" alt="Pratinjau foto profil" hidden>
                    @endif
                    <div>
                        <label class="field-label" for="foto_profil">Foto profil</label>
                        <input type="file" id="foto_profil" name="foto_profil" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <span class="field-help">JPG, JPEG, PNG, atau WEBP. Maksimal 3 MB.</span>
                        @error('foto_profil')<span class="error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama">Nama lengkap</label>
                        <input class="form-control" id="nama" name="nama" type="text" value="{{ old('nama', $volunteer->Nama) }}" required>
                        @error('nama')<span class="error">{{ $message }}</span>@enderror
                    </div>
<div class="form-group"><label class="" for="nama_panggilan">Nama panggilan</label><input class="form-control" id="nama_panggilan" name="nama_panggilan" maxlength="50" value="{{ old('nama_panggilan', $volunteer->Nama_Panggilan) }}" required>@error('nama_panggilan')<span class="error" style="color:#b42318;font-size:11px">{{ $message }}</span>@enderror</div>
<div class="form-group"><label class="" for="umur">Umur</label><input class="form-control" id="umur" name="umur" type="number" min="10" max="100" value="{{ old('umur', $volunteer->Umur) }}" required>@error('umur')<span class="error" style="color:#b42318;font-size:11px">{{ $message }}</span>@enderror</div>
<div class="form-group"><label class="" for="jenis_kelamin">Jenis kelamin</label><select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required><option value="">Pilih</option>@foreach (['Laki-laki', 'Perempuan'] as $jk)<option @selected(old('jenis_kelamin', $volunteer->Jenis_Kelamin) === $jk)>{{ $jk }}</option>@endforeach</select>@error('jenis_kelamin')<span class="error" style="color:#b42318;font-size:11px">{{ $message }}</span>@enderror</div>
                    <div class="form-group">
                        <label for="email">Email akun</label>
                        <input class="form-control" id="email" type="email" value="{{ $volunteer->Email }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="no_telpon">Nomor WhatsApp / telepon</label>
                        <input class="form-control" id="no_telpon" name="no_telpon" type="text" value="{{ old('no_telpon', $volunteer->No_Telpon) }}" required>
                        @error('no_telpon')<span class="error">{{ $message }}</span>@enderror
                    </div>
<div class="form-group"><label class="" for="instagram">Nama pengguna Instagram (opsional)</label><input class="form-control" id="instagram" name="instagram" maxlength="31" placeholder="contoh: ranahrengkuh" value="{{ old('instagram', $volunteer->Instagram) }}">@error('instagram')<span class="error" style="color:#b42318;font-size:11px">{{ $message }}</span>@enderror</div>
<div class="form-group"><label class="" for="alamat_domisili">Alamat domisili</label><input class="form-control" id="alamat_domisili" name="alamat_domisili" maxlength="255" value="{{ old('alamat_domisili', $volunteer->Alamat_Domisili) }}" required>@error('alamat_domisili')<span class="error" style="color:#b42318;font-size:11px">{{ $message }}</span>@enderror</div>
                </div>
                <button class="btn-primary" type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </section>
</main>
<script>
    document.getElementById('foto_profil').addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (!file) return;

        const photoPreview = document.getElementById('profile-photo-preview');
        photoPreview.src = URL.createObjectURL(file);
        photoPreview.hidden = false;

        const avatar = document.querySelector('.account-profile-avatar');
        if (!avatar) return;

        const preview = document.createElement('img');
        preview.src = URL.createObjectURL(file);
        preview.alt = 'Foto profil baru';
        avatar.replaceChildren(preview);
        avatar.hidden = false;
    });
</script>
@include('partials.custom-form-validation')
</body>
</html>
