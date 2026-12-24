

<aside class="sidebar volunteer-sidebar">
    <div class="brand">
        <a href="{{ route('volunteer.dashboard') }}" aria-label="Dashboard Volunteer"><img src="{{ asset('images/logo-aksiara.png') }}" alt="Ranah Rengkuh"></a>
    </div>

    <nav class="menu volunteer-menu" aria-label="Navigasi volunteer">
        <a href="{{ route('volunteer.dashboard') }}" class="{{ $activeMenu === 'dashboard' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><path d="M9 22V12h6v10"></path></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('volunteer.kegiatan') }}" class="{{ $activeMenu === 'kegiatan' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"></path></svg>
            <span>Kegiatan</span>
        </a>
        <a href="{{ route('volunteer.pembayaran') }}" class="{{ $activeMenu === 'pembayaran' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="M2 9h20M15 13h3v3h-3z"></path></svg>
            <span>Pembayaran</span>
        </a>
        <a href="{{ route('volunteer.riwayat') }}" class="{{ $activeMenu === 'riwayat' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 4v5h5"></path><path d="M3.5 9A9 9 0 1 1 3 13"></path><path d="M12 7v5l3 2"></path></svg>
            <span>Riwayat</span>
        </a>
        <button type="button" class="menu-keluar" data-keluar>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 8V4H4v16h10v-4"></path><path d="M9 12h12M17 8l4 4-4 4"></path></svg>
            <span>Keluar</span>
        </button>
    </nav>
    <img class="sidebar-awan" src="{{ asset('images/masuk/awan.webp') }}" alt="">
</aside>
