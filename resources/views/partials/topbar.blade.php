@php
$user = auth()->user();
$initial = strtoupper(substr($user->nama ?? $user->name ?? 'U', 0, 1));
@endphp
<header class="topbar">
    <div class="page-title">
        <h1>
            {{ $title ?? 'Beranda' }}
        </h1>
        <p>
            {{ $subtitle ?? 'Ringkasan sistem monitoring akademik EduTrack.' }}
        </p>
    </div>
    <div class="topbar-actions">
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-controls="appSidebar" aria-expanded="false">
            <svg viewBox="0 0 24 24">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div class="user-chip" title="{{ $user->nama ?? $user->name ?? 'Pengguna' }}">
            <div class="user-avatar">
                {{ $initial }}
            </div>
            <div class="meta">
                <strong>
                    {{ $user->nama ?? $user->name ?? 'Pengguna' }}
                </strong>
                <span>
                    {{ $user->role ?? 'user' }}
                </span>
            </div>
        </div>
    </div>
</header>
