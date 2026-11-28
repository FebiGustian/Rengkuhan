

<aside class="sidebar volunteer-sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-aksiara.png') }}" alt="Ranah Rengkuh">
    </div>

    <nav class="menu volunteer-menu" aria-label="Navigasi volunteer">
        <a href="{{ route('volunteer.dashboard') }}" class="{{ $activeMenu === 'dashboard' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            Dashboard
        </a>

        <a href="{{ route('volunteer.kegiatan') }}" class="{{ $activeMenu === 'kegiatan' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            Kegiatan
        </a>

        <a href="{{ route('volunteer.pembayaran') }}" class="{{ $activeMenu === 'pembayaran' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line><line x1="6" y1="15" x2="10" y2="15"></line></svg>
            Pembayaran
        </a>

        <div class="volunteer-menu-dropdown {{ $activeMenu === 'riwayat' ? 'open' : '' }}" id="volunteerRiwayatDropdown">
            <button type="button" class="volunteer-menu-button {{ $activeMenu === 'riwayat' ? 'active' : '' }}" aria-expanded="{{ $activeMenu === 'riwayat' ? 'true' : 'false' }}" aria-controls="volunteerRiwayatItems" onclick="toggleVolunteerRiwayat(event)">
                <span class="volunteer-menu-button-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 3v5h5"></path><path d="M3.05 13a9 9 0 1 0 2.2-5.9L3 8"></path><path d="M12 7v5l3 2"></path></svg>
                    Riwayat
                </span>
                <span class="volunteer-menu-arrow" aria-hidden="true">▼</span>
            </button>
            <div class="volunteer-history-items" id="volunteerRiwayatItems">
                <a href="{{ route('volunteer.riwayat.pendaftaran') }}" class="{{ ($activeRiwayat ?? '') === 'pendaftaran' ? 'active' : '' }}">
                    Riwayat Pendaftaran
                </a>
                <a href="{{ route('volunteer.riwayat.pembayaran') }}" class="{{ ($activeRiwayat ?? '') === 'pembayaran' ? 'active' : '' }}">
                    Riwayat Pembayaran
                </a>
            </div>
        </div>
    </nav>

    <div class="logout volunteer-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Log Out
            </button>
        </form>
    </div>
</aside>

<script>
function toggleVolunteerRiwayat(event) {
    event.stopPropagation();

    const dropdown = document.getElementById('volunteerRiwayatDropdown');
    const isOpen = dropdown.classList.toggle('open');

    dropdown.querySelector('.volunteer-menu-button').setAttribute('aria-expanded', String(isOpen));
}

document.addEventListener('click', (event) => {
    const dropdown = document.getElementById('volunteerRiwayatDropdown');

    if (dropdown && !dropdown.contains(event.target)) {
        dropdown.classList.remove('open');
        dropdown.querySelector('.volunteer-menu-button').setAttribute('aria-expanded', 'false');
    }
});
</script>
