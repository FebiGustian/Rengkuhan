

<aside class="sidebar volunteer-sidebar">
    <div class="brand">
        <a href="{{ route('volunteer.dashboard') }}" aria-label="Dashboard Volunteer"><img src="{{ asset('images/logo-aksiara.png') }}" alt="Ranah Rengkuh"></a>
    </div>

    @php
        $isKegiatanMenuActive = in_array($activeMenu, ['kegiatan', 'riwayat'], true)
            && (($activeRiwayat ?? '') !== 'pembayaran');
        $isPembayaranMenuActive = $activeMenu === 'pembayaran'
            || ($activeMenu === 'riwayat' && ($activeRiwayat ?? '') === 'pembayaran');
    @endphp

    <nav class="menu volunteer-menu" aria-label="Navigasi volunteer">
        <a href="{{ route('volunteer.dashboard') }}" class="{{ $activeMenu === 'dashboard' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            Dashboard
        </a>

        <div class="volunteer-menu-dropdown {{ $isKegiatanMenuActive ? 'open' : '' }}" id="volunteerKegiatanDropdown">
            <button type="button" class="volunteer-menu-button {{ $isKegiatanMenuActive ? 'active' : '' }}" aria-expanded="{{ $isKegiatanMenuActive ? 'true' : 'false' }}" aria-controls="volunteerKegiatanItems" onclick="toggleVolunteerDropdown(event, 'volunteerKegiatanDropdown')">
                <span class="volunteer-menu-button-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    Kegiatan
                </span>
                <span class="volunteer-menu-arrow" aria-hidden="true">▼</span>
            </button>
            <div class="volunteer-submenu" id="volunteerKegiatanItems">
                <a href="{{ route('volunteer.kegiatan') }}" class="{{ in_array($activeMenu, ['kegiatan', 'riwayat'], true) && (($activeRiwayat ?? '') !== 'pembayaran') && request()->routeIs('volunteer.kegiatan*') ? 'active' : '' }}">
                    Kegiatan
                </a>
                <a href="{{ route('volunteer.riwayat.pendaftaran') }}" class="{{ ($activeMenu === 'riwayat' && ($activeRiwayat ?? '') === 'pendaftaran') ? 'active' : '' }}">
                    Riwayat Pendaftaran
                </a>
            </div>
        </div>

        <div class="volunteer-menu-dropdown {{ $isPembayaranMenuActive ? 'open' : '' }}" id="volunteerPembayaranDropdown">
            <button type="button" class="volunteer-menu-button {{ $isPembayaranMenuActive ? 'active' : '' }}" aria-expanded="{{ $isPembayaranMenuActive ? 'true' : 'false' }}" aria-controls="volunteerPembayaranItems" onclick="toggleVolunteerDropdown(event, 'volunteerPembayaranDropdown')">
                <span class="volunteer-menu-button-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line><line x1="6" y1="15" x2="10" y2="15"></line></svg>
                    Pembayaran
                </span>
                <span class="volunteer-menu-arrow" aria-hidden="true">▼</span>
            </button>
            <div class="volunteer-submenu" id="volunteerPembayaranItems">
                <a href="{{ route('volunteer.pembayaran') }}" class="{{ $activeMenu === 'pembayaran' ? 'active' : '' }}">
                    Pembayaran
                </a>
                <a href="{{ route('volunteer.riwayat.pembayaran') }}" class="{{ $activeMenu === 'riwayat' && ($activeRiwayat ?? '') === 'pembayaran' ? 'active' : '' }}">
                    Riwayat Pembayaran
                </a>
            </div>
        </div>
        <button type="button" class="menu-keluar" data-keluar>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 8V4H4v16h10v-4"></path><path d="M9 12h12M17 8l4 4-4 4"></path></svg>
            <span>Keluar</span>
        </button>
    </nav>
    <img class="sidebar-awan" src="{{ asset('images/masuk/awan.webp') }}" alt="">
</aside>

<script>
if (window.matchMedia('(max-width: 860px)').matches) {
    document.querySelectorAll('.volunteer-menu-dropdown.open').forEach((item) => {
        item.classList.remove('open');
        item.querySelector('.volunteer-menu-button').setAttribute('aria-expanded', 'false');
    });
}

function toggleVolunteerDropdown(event, dropdownId) {
    event.stopPropagation();

    const dropdown = document.getElementById(dropdownId);
    const isOpen = dropdown.classList.toggle('open');

    dropdown.querySelector('.volunteer-menu-button').setAttribute('aria-expanded', String(isOpen));

    document.querySelectorAll('.volunteer-menu-dropdown').forEach((item) => {
        if (item !== dropdown) {
            item.classList.remove('open');
            item.querySelector('.volunteer-menu-button').setAttribute('aria-expanded', 'false');
        }
    });
}

document.addEventListener('click', (event) => {
    document.querySelectorAll('.volunteer-menu-dropdown').forEach((dropdown) => {
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove('open');
            dropdown.querySelector('.volunteer-menu-button').setAttribute('aria-expanded', 'false');
        }
    });
});
</script>
