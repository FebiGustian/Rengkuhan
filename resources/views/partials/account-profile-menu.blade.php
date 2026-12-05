@php
    $profileRoutePrefix = $role === 'mandala' ? 'pengurus' : 'volunteer';
    $profileName = $name ?? session('auth_name') ?? ($role === 'mandala' ? 'Mandala' : 'Volunteer');
    $profilePhoto = $profile?->Foto_Profil;
    $showAvatar = $showAvatar ?? true;
    $photoOnlyAvatar = $photoOnlyAvatar ?? false;
@endphp
<style>
.account-profile-menu { position:relative; }
.account-profile-menu summary { display:flex; align-items:center; gap:8px; list-style:none; cursor:pointer; color:inherit; }
.account-profile-menu summary::-webkit-details-marker { display:none; }
.account-profile-menu .account-profile-avatar { display:grid; width:30px; height:30px; flex:0 0 30px; place-items:center; overflow:hidden; border-radius:50%; background:#fff; color:#5d4692; font-size:13px; }
.account-profile-menu .account-profile-avatar img { width:100%; height:100%; object-fit:cover; }
.account-profile-menu .account-menu-arrow { font-size:10px; }
.account-profile-menu .account-dropdown { position:absolute; z-index:40; top:calc(100% + 10px); right:0; width:190px; overflow:hidden; padding:6px; border:1px solid #e7e0f2; border-radius:11px; background:#fff; color:#3b2f66; box-shadow:0 12px 32px #30204a26; }
.account-profile-menu .account-dropdown a,.account-profile-menu .account-dropdown button { display:flex; width:100%; align-items:center; margin:0; padding:10px 12px; border:0; border-radius:7px; background:transparent; color:inherit; font:inherit; font-size:12px; text-align:left; text-decoration:none; cursor:pointer; }
.account-profile-menu .account-dropdown a:hover,.account-profile-menu .account-dropdown button:hover { background:#f1edfa; }
.account-profile-menu .account-dropdown form { margin:0; }
</style>
<details class="account-profile-menu">
    <summary aria-label="Menu akun {{ $profileName }}" title="Menu akun">
        @if ($showAvatar)
            <span class="account-profile-avatar" @if ($photoOnlyAvatar && ! $profilePhoto) hidden @endif>
                @if ($profilePhoto)<img src="{{ asset('storage/'.$profilePhoto) }}" alt="Foto {{ $profileName }}">@else{{ strtoupper(substr($profileName, 0, 1)) }}@endif
            </span>
        @endif
        <span>{{ $profileName }}</span>
        <span class="account-menu-arrow" aria-hidden="true">▼</span>
    </summary>
    <div class="account-dropdown">
        <a href="{{ route($profileRoutePrefix.'.profil') }}">Profil Akun</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>
</details>
<script>
document.addEventListener('click', (event) => {
    document.querySelectorAll('.account-profile-menu[open]').forEach((menu) => {
        if (!menu.contains(event.target)) {
            menu.open = false;
        }
    });
});
</script>
