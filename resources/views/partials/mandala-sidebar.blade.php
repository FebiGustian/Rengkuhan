<aside class="sidebar">
    <div class="brand">
        <a href="{{ route('pengurus.dashboard') }}" aria-label="Dashboard Mandala"><img src="{{ asset('images/logo-aksiara.png') }}" alt="Ranah Rengkuh"></a>
        <span class="brand-label">MANAJEMEN · MANDALA</span>
    </div>

    <nav class="menu">
        <a href="{{ route('pengurus.dashboard') }}" class="{{ request()->routeIs('pengurus.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('pengurus.kegiatan.index') }}" class="{{ request()->routeIs('pengurus.kegiatan.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span>Kelola Kegiatan</span>
        </a>
        <a href="{{ route('pengurus.volunteer.index') }}" class="{{ request()->routeIs('pengurus.volunteer.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span>Kelola Volunteer</span>
        </a>
        <a href="{{ route('pengurus.mandala.index') }}" class="{{ request()->routeIs('pengurus.mandala.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l8 3v6c0 5-3.4 9.3-8 11-4.6-1.7-8-6-8-11V5z"></path><circle cx="12" cy="9.5" r="2.5"></circle><path d="M8 16.5c.6-2 2.1-3 4-3s3.4 1 4 3"></path></svg>
            <span>Data Mandala</span>
        </a>
        <a href="{{ route('pengurus.laporan.pendaftar') }}" class="{{ request()->routeIs('pengurus.laporan.*', 'pengurus.detail.pendaftar') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Laporan Pendaftar</span>
        </a>
        <a href="{{ route('pengurus.rekap.pembayaran') }}" class="{{ request()->routeIs('pengurus.rekap.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
            <span>Rekap Pembayaran</span>
        </a>
        <a href="{{ route('pengurus.generate.rab.ai') }}" class="{{ request()->routeIs('pengurus.generate.*', 'pengurus.rab.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 4l2 6 6 2-6 2-2 6-2-6-6-2 6-2z"></path><path d="M18 3v5M20.5 5.5h-5"></path></svg>
            <span>Buat RAB dengan AI</span>
        </a>
        <a href="{{ route('pengurus.coa.index') }}" class="{{ request()->routeIs('pengurus.coa.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            <span>Kelola Bagan Akun (COA)</span>
        </a>
        <a href="{{ route('pengurus.transaksi-lain.index') }}" class="{{ request()->routeIs('pengurus.transaksi-lain.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 18h7"></path></svg>
            <span>Transaksi Lain-Lain</span>
        </a>
        <a href="{{ route('pengurus.jurnal-umum.index') }}" class="{{ request()->routeIs('pengurus.jurnal-umum.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V2H6.5A2.5 2.5 0 0 0 4 4.5z"></path><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5M8 7h8M8 11h5"></path></svg>
            <span>Jurnal Umum</span>
        </a>
        <button type="button" class="menu-keluar" data-keluar>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 8V4H4v16h10v-4"></path><path d="M9 12h12M17 8l4 4-4 4"></path></svg>
            <span>Keluar</span>
        </button>
    </nav>
    <img class="sidebar-awan" src="{{ asset('images/masuk/awan.webp') }}" alt="">
</aside>
