@php
    $headerRole = $role;
    $headerRoutePrefix = $headerRole === 'mandala' ? 'pengurus' : 'volunteer';
    $headerName = $nama ?? session('auth_name') ?? ($headerRole === 'mandala' ? 'Mandala' : 'Volunteer');
@endphp
<style>
.account-header-actions { display:flex; align-items:center; gap:16px; }
.account-header-actions .notification-menu { position:relative; }
.account-header-actions .notification-menu summary { position:relative; list-style:none; cursor:pointer; display:flex; align-items:center; color:inherit; }
.account-header-actions .notification-menu summary::-webkit-details-marker { display:none; }
.account-header-actions .notification-menu summary svg { width:20px; height:20px; }
.account-header-actions .notification-count { position:absolute; top:-7px; right:-9px; min-width:17px; height:17px; padding:0 4px; border-radius:99px; background:#e5484d; color:white; font-size:10px; line-height:17px; text-align:center; }
.account-header-actions .notification-panel { position:absolute; z-index:30; top:32px; right:-8px; width:min(340px, calc(100vw - 32px)); max-height:380px; overflow:auto; padding:12px; border:1px solid #e7e0f2; border-radius:12px; background:white; color:#3b2f66; box-shadow:0 12px 32px #30204a26; }
.account-header-actions .notification-panel h3 { margin:0 0 8px; font-size:14px; }
.account-header-actions .notification-item { width:100%; display:flex; flex-direction:column; gap:4px; padding:10px; border:0; border-radius:8px; background:white; color:inherit; text-align:left; cursor:pointer; }
.account-header-actions .notification-item:hover,.account-header-actions .notification-item.unread { background:#f1edfa; }
.account-header-actions .notification-item strong { font-size:12px; }
.account-header-actions .notification-item span,.account-header-actions .notification-item time { font-size:11px; }
.account-header-actions .notification-empty { padding:10px; color:#766b8d; font-size:12px; }
</style>
<div class="topbar-right account-header-actions">
    <details class="notification-menu">
        <summary aria-label="Notifikasi" title="Notifikasi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></svg>
            @if (($headerUnreadCount ?? 0) > 0)<span class="notification-count">{{ $headerUnreadCount > 9 ? '9+' : $headerUnreadCount }}</span>@endif
        </summary>
        <div class="notification-panel">
            <h3>Notifikasi</h3>
            @forelse (($headerNotifications ?? collect()) as $notifikasi)
                <form method="POST" action="{{ route($headerRoutePrefix.'.notifikasi.buka', $notifikasi->ID_Notifikasi) }}">
                    @csrf
                    <button type="submit" class="notification-item {{ $notifikasi->Dibaca_Pada ? '' : 'unread' }}">
                        <strong>{{ $notifikasi->Judul }}</strong><span>{{ $notifikasi->Pesan }}</span><time>{{ $notifikasi->created_at->diffForHumans() }}</time>
                    </button>
                </form>
            @empty
                <div class="notification-empty">Belum ada notifikasi.</div>
            @endforelse
        </div>
    </details>
    @include('partials.account-profile-menu', ['role' => $headerRole, 'name' => $headerName, 'profile' => $headerProfile ?? null, 'photoOnlyAvatar' => $photoOnlyAvatar ?? false])
    @if ($headerRole === 'mandala')@include('partials.pesan-mandala')@endif
</div>
