@php
$menu = [
['route' => 'beranda', 'label' => 'Beranda', 'icon' => 'home'],
['route' => 'kelas.index', 'label' => 'Data Kelas', 'icon' => 'class'],
['route' => 'siswa.index', 'label' => 'Data Siswa', 'icon' => 'users'],
['route' => 'nilai.index', 'label' => 'Data Nilai', 'icon' => 'chart'],
['route' => 'kehadiran.index', 'label' => 'Kehadiran', 'icon' => 'calendar'],
['route' => 'mapel.index', 'label' => 'Mata Pelajaran', 'icon' => 'book'],
['route' => 'pembinaan.index', 'label' => 'Pembinaan Siswa', 'icon' => 'shield'],
['route' => 'progress.index', 'label' => 'Progres Pembinaan Siswa', 'icon' => 'trend'],
['route' => 'laporan.index', 'label' => 'Laporan', 'icon' => 'file'],
['route' => 'profile.edit', 'label' => 'Profil', 'icon' => 'user'],
];
@endphp
<div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true">
</div>
<aside class="sidebar" id="appSidebar">
    <a href="{{ route('beranda') }}" class="brand">
        <img src="{{ asset('images/edutrack-logo.png') }}" alt="Logo EduTrack">
        <span>
            Edu
            <b>
                Track.
            </b>
        </span>
    </a>
    <div class="sidebar-nav">
        <div class="nav-label">
            Menu Utama
        </div>
        @foreach ($menu as $item)
        @php
        $active = $item['route'] === 'profile.edit' ? request()->routeIs('profile.*') : request()->routeIs(str_replace('.index', '.*', $item['route']));
        @endphp
        <a href="{{ route($item['route']) }}" class="nav-item {{ $active ? 'active' : '' }}">
            @if($item['icon'] === 'home')
            <svg viewBox="0 0 24 24">
                <path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>
            </svg>
            @elseif($item['icon'] === 'users')
            <svg viewBox="0 0 24 24">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            @elseif($item['icon'] === 'chart')
            <svg viewBox="0 0 24 24">
                <path d="M3 3v18h18"/>
                <path d="M7 16l4-4 4 3 5-7"/>
            </svg>
            @elseif($item['icon'] === 'calendar')
            <svg viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
            @elseif($item['icon'] === 'book')
            <svg viewBox="0 0 24 24">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
            @elseif($item['icon'] === 'shield')
            <svg viewBox="0 0 24 24">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
            @elseif($item['icon'] === 'trend')
            <svg viewBox="0 0 24 24">
                <path d="M23 6l-9.5 9.5-5-5L1 18"/>
                <path d="M17 6h6v6"/>
            </svg>
            @elseif($item['icon'] === 'file')
            <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <path d="M14 2v6h6M9 15h6M9 18h6"/>
            </svg>
            @elseif($item['icon'] === 'class')
            <svg viewBox="0 0 24 24">
                <path d="M3 22V4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v18"/>
                <path d="M7 22v-4h4v4M15 7h2M15 11h2M15 15h2M7 7h4M7 11h4M7 15h4"/>
            </svg>
            @elseif($item['icon'] === 'user')
            <svg viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            @endif
            <span>
                {{ $item['label'] }}
            </span>
        </a>
        @endforeach
    </div>
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                </svg>
                <span>
                    Logout
                </span>
            </button>
        </form>
    </div>
</aside>
