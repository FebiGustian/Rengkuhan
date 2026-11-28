<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kegiatan | Ranah Rengkuh</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #eaf4ff; color: #43396d; }
        .main { min-height: 100vh; margin-left: 256px; }
        .topbar { height: 58px; display: flex; align-items: center; justify-content: space-between; padding: 0 28px; background: #7bbcf5; color: #3b2c68; font-size: 13px; font-weight: 600; }
        .topbar-profile { display: flex; align-items: center; gap: 9px; }
        .topbar-avatar { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 50%; background: #fff; color: #5d4692; }
        .content { padding: 22px 26px 48px; }
        .page-hero { display: flex; min-height: 170px; flex-direction: column; justify-content: center; gap: 8px; margin-bottom: 18px; padding: 26px 30px; border-radius: 16px; background: linear-gradient(115deg, #cbe5fb 0%, #a9d5fa 55%, #ded7f4 100%); }
        .page-hero h1 { margin: 0; color: #5d4692; font-size: 32px; }
        .page-hero p { max-width: 520px; margin: 0; color: #55447a; font-size: 14px; line-height: 1.6; }
        .filter-panel { display: flex; align-items: end; gap: 12px; margin-bottom: 22px; padding: 16px; border: 1px solid #e2dcf1; border-radius: 14px; background: #fff; }
        .filter-field { display: flex; flex: 1; flex-direction: column; gap: 7px; }
        .filter-field label { color: #55447a; font-size: 12px; font-weight: 700; }
        .filter-field input, .filter-field select { width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #d5cde8; border-radius: 9px; background: #fff; color: #43396d; font: inherit; font-size: 13px; }
        .filter-actions { display: flex; gap: 8px; }
        .filter-button, .reset-button { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; padding: 0 16px; border: 0; border-radius: 9px; background: #5d4692; color: white; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .reset-button { border: 1px solid #d5cde8; background: #f7f4ff; color: #5d4692; }
        .section-heading { display: flex; align-items: center; justify-content: space-between; margin: 0 0 12px; color: #493a80; font-size: 18px; }
        .result-count { color: #7d719d; font-size: 12px; font-weight: 600; }
        .event-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .event-card { overflow: hidden; border: 1px solid #ddd7e9; border-radius: 14px; background: #fff; box-shadow: 0 3px 10px rgba(58, 44, 104, .06); }
        .event-image { position: relative; height: 160px; background: linear-gradient(135deg, #d8eafa, #e8def7); }
        .event-image img { width: 100%; height: 100%; object-fit: cover; }
        .event-placeholder { display: grid; width: 100%; height: 100%; place-items: center; color: #867ab9; font-size: 42px; }
        .category-badge { position: absolute; top: 10px; left: 10px; max-width: calc(100% - 20px); overflow: hidden; padding: 5px 13px; border-radius: 999px; background: #ded7f4; color: #55447a; font-size: 11px; font-weight: 800; text-overflow: ellipsis; white-space: nowrap; }
        .event-body { display: flex; min-height: 220px; flex-direction: column; padding: 13px; }
        .event-title { margin: 0 0 9px; color: #493a80; font-size: 17px; font-weight: 800; }
        .event-meta { display: flex; align-items: center; gap: 8px; margin: 3px 0; color: #63578b; font-size: 12px; }
        .event-description { margin: 8px 0 12px; color: #746a92; font-size: 12px; line-height: 1.5; }
        .event-footer { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: auto; }
        .event-price { color: #55447a; font-size: 12px; font-weight: 700; }
        .detail-button { display: inline-flex; min-height: 34px; align-items: center; justify-content: center; padding: 0 13px; border-radius: 999px; background: #5d4692; color: #fff; font-size: 11px; font-weight: 700; text-decoration: none; }
        .detail-button.disabled { background: #c6c0d9; cursor: default; }
        .empty-state { grid-column: 1 / -1; padding: 34px 18px; border: 1px dashed #cfc6e3; border-radius: 14px; background: #fff; color: #7d719d; text-align: center; font-size: 13px; }
        .my-events { margin-top: 26px; }
        .my-event-list { display: grid; gap: 10px; }
        .my-event { display: flex; align-items: center; gap: 14px; padding: 12px; border-radius: 12px; background: #fff; box-shadow: 0 3px 10px rgba(58, 44, 104, .06); }
        .my-event-icon { display: grid; width: 54px; height: 54px; flex: 0 0 54px; place-items: center; border-radius: 10px; background: #e8e2f6; color: #5d4692; font-size: 22px; }
        .my-event-copy { flex: 1; }
        .my-event-copy strong { display: block; margin-bottom: 4px; color: #493a80; font-size: 14px; }
        .my-event-copy span { color: #746a92; font-size: 12px; }
        .my-event-status { padding: 6px 10px; border-radius: 999px; background: #d6f2d2; color: #317142; font-size: 11px; font-weight: 700; }
        @media (max-width: 1100px) { .event-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 700px) { .content { padding: 16px; } .filter-panel { flex-direction: column; align-items: stretch; } .filter-actions > * { flex: 1; } .event-grid { grid-template-columns: 1fr; } .page-hero { min-height: 140px; padding: 22px; } .page-hero h1 { font-size: 27px; } .topbar { padding: 0 16px; } .my-event { align-items: flex-start; flex-wrap: wrap; } }
    </style>
    @include('volunteer.partials.sidebar-styles')
</head>
<body>
    @include('volunteer.partials.sidebar', ['activeMenu' => 'kegiatan'])

    <main class="main">
        <header class="topbar">
            <span>Kegiatan</span>
            <div class="topbar-profile">
                <span class="topbar-avatar">{{ strtoupper(substr($nama, 0, 1)) }}</span>
                <span>{{ $nama }}</span>
            </div>
        </header>

        <div class="content">
            <section class="page-hero">
                <h1>Kegiatan</h1>
                <p>Temukan kegiatan yang sesuai dengan minat dan kontribusimu. Bersama kita bisa membuat dampak nyata!</p>
            </section>

            <form method="GET" action="{{ route('volunteer.kegiatan') }}" class="filter-panel">
                <div class="filter-field">
                    <label for="search">Cari kegiatan</label>
                    <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Cari nama kegiatan...">
                </div>
                <div class="filter-field">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori">
                        <option value="all">Semua kategori</option>
                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori }}" {{ $selectedCategory === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="filter-button">Cari</button>
                    <a href="{{ route('volunteer.kegiatan') }}" class="reset-button">Reset</a>
                </div>
            </form>

            <section aria-labelledby="available-heading">
                <h2 class="section-heading" id="available-heading">
                    <span>Kegiatan Tersedia</span>
                    <span class="result-count">{{ $kegiatanTersedia->count() }} kegiatan</span>
                </h2>

                <div class="event-grid">
                    @forelse($kegiatanTersedia as $kegiatan)
                        @php
                            $isRegistered = in_array($kegiatan->ID_Kegiatan, $registeredKegiatanIds);
                            $sisaKuota = max(0, $kegiatan->Kuota - $kegiatan->pendaftaran_count);
                            $isFull = $sisaKuota === 0;
                        @endphp
                        <article class="event-card">
                            <div class="event-image">
                                @if($kegiatan->Foto_Kegiatan)
                                    <img src="{{ asset('storage/' . $kegiatan->Foto_Kegiatan) }}" alt="{{ $kegiatan->Nama_Kegiatan }}">
                                @else
                                    <div class="event-placeholder" aria-hidden="true">🌱</div>
                                @endif
                                <span class="category-badge">{{ $kegiatan->Kategori ?: 'Umum' }}</span>
                            </div>
                            <div class="event-body">
                                <h3 class="event-title">{{ $kegiatan->Nama_Kegiatan }}</h3>
                                <div class="event-meta">📅 {{ \Carbon\Carbon::parse($kegiatan->Tanggal_Kegiatan)->translatedFormat('d F Y') }}</div>
                                <div class="event-meta">📍 {{ $kegiatan->Lokasi ?: 'Lokasi menyusul' }}</div>
                                <p class="event-description">{{ \Illuminate\Support\Str::limit($kegiatan->Deskripsi ?: 'Mari bergabung dan berkontribusi bersama.', 100) }}</p>
                                <div class="event-footer">
                                    <span class="event-price">Rp{{ number_format((float) ($kegiatan->Biaya ?? 0), 0, ',', '.') }} · {{ $isFull ? 'Kuota penuh' : 'Sisa ' . $sisaKuota . ' orang' }}</span>
                                    @if($isRegistered)
                                        <a href="{{ route('volunteer.kegiatan.detail', $kegiatan->ID_Kegiatan) }}" class="detail-button">Sudah terdaftar</a>
                                    @elseif($isFull)
                                        <span class="detail-button disabled">Kuota penuh</span>
                                    @else
                                        <a href="{{ route('volunteer.kegiatan.detail', $kegiatan->ID_Kegiatan) }}" class="detail-button">Lihat detail →</a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state">Tidak ada kegiatan yang cocok. Coba ubah kata kunci atau kategori.</div>
                    @endforelse
                </div>
            </section>

            <section class="my-events" aria-labelledby="my-events-heading">
                <h2 class="section-heading" id="my-events-heading">Kegiatan Saya</h2>
                <div class="my-event-list">
                    @forelse($pendaftaranList as $pendaftaran)
                        @if($pendaftaran->kegiatan)
                            <a href="{{ route('volunteer.kegiatan.detail', $pendaftaran->kegiatan->ID_Kegiatan) }}" class="my-event" style="text-decoration: none;">
                                <span class="my-event-icon" aria-hidden="true">▤</span>
                                <span class="my-event-copy">
                                    <strong>{{ $pendaftaran->kegiatan->Nama_Kegiatan }}</strong>
                                    <span>📅 {{ \Carbon\Carbon::parse($pendaftaran->kegiatan->Tanggal_Kegiatan)->translatedFormat('d F Y') }} · 📍 {{ $pendaftaran->kegiatan->Lokasi ?: 'Lokasi menyusul' }}</span>
                                </span>
                                <span class="my-event-status">Terdaftar</span>
                            </a>
                        @endif
                    @empty
                        <div class="empty-state">Kamu belum terdaftar di kegiatan mana pun.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
</body>
</html>
