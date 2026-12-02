@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
<style>
    .dash-hero {
        display:grid;
        grid-template-columns:1fr auto;
        gap:24px;
        align-items:end;
        padding:32px;
        margin-bottom:24px;
        border-radius:24px;
        color:#fff;
        background:linear-gradient(135deg,#102a4c 0%,#183f6b 100%);
        box-shadow:0 18px 45px rgba(16,42,76,.18);
        position:relative;
        overflow:hidden;
    }
    .dash-hero::after {
        content:"";
        position:absolute;
        right:-60px;
        top:-60px;
        width:220px;
        height:220px;
        border-radius:50%;
        background:rgba(245,130,22,.16);
        pointer-events:none;
    }
    .dash-kicker {
        font-size:12px;
        font-weight:700;
        letter-spacing:.08em;
        text-transform:uppercase;
        color:rgba(255,255,255,.62);
        margin-bottom:10px;
    }
    .dash-hero h2 {
        font-size:clamp(28px,3.4vw,40px);
        line-height:1.15;
        letter-spacing:-.03em;
        font-weight:800;
        margin-bottom:10px;
    }
    .dash-hero p {
        font-size:14px;
        line-height:1.7;
        color:rgba(255,255,255,.78);
        max-width:560px;
    }
    .dash-date {
        position:relative;
        padding:16px 20px;
        border-radius:16px;
        background:rgba(255,255,255,.08);
        border:1px solid rgba(255,255,255,.1);
        text-align:center;
        min-width:120px;
    }
    .dash-date .day {
        display:block;
        font-size:34px;
        line-height:1;
        font-weight:800;
        letter-spacing:-.03em;
    }
    .dash-date .month {
        display:block;
        margin-top:6px;
        font-size:12px;
        font-weight:600;
        letter-spacing:.06em;
        text-transform:uppercase;
        color:rgba(255,255,255,.72);
    }
    .stats-grid {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:16px;
        margin-bottom:24px;
    }
    .stat-card {
        background:var(--card);
        border:1px solid rgba(255,255,255,.7);
        border-radius:18px;
        padding:20px;
        box-shadow:var(--shadow);
    }
    .stat-head {
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:12px;
        margin-bottom:18px;
    }
    .stat-label {
        font-size:13px;
        font-weight:600;
        color:var(--muted);
        line-height:1.4;
    }
    .stat-icon {
        width:42px;
        height:42px;
        border-radius:12px;
        display:grid;
        place-items:center;
        background:var(--orange-soft);
        color:var(--orange);
        flex-shrink:0;
    }
    .stat-icon svg {
        width:20px;
        height:20px;
        stroke:currentColor;
        fill:none;
        stroke-width:1.8;
        stroke-linecap:round;
        stroke-linejoin:round;
    }
    .stat-value {
        font-size:32px;
        line-height:1;
        font-weight:800;
        letter-spacing:-.03em;
        color:var(--navy);
        margin-bottom:6px;
    }
    .stat-note {
        font-size:12px;
        color:#8497ad;
    }
    .dash-grid {
        display:grid;
        grid-template-columns:1.45fr 1fr;
        gap:20px;
        margin-bottom:20px;
    }
    .panel {
        padding:24px;
    }
    .panel-table {
        padding:0;
    }
    .panel-table .panel-head {
        padding:24px 24px 18px;
        margin-bottom:0;
    }
    .panel-table .dash-table th:first-child,
    .panel-table .dash-table td:first-child {
        padding-left:24px;
    }
    .panel-table .dash-table th:last-child,
    .panel-table .dash-table td:last-child {
        padding-right:24px;
    }
    .panel-head {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        margin-bottom:18px;
    }
    .panel-head h3 {
        font-size:17px;
        font-weight:800;
        color:var(--navy);
        letter-spacing:-.02em;
    }
    .panel-head span,
    .panel-head a {
        font-size:12px;
        font-weight:600;
        color:var(--muted);
    }
    .panel-head a {
        text-decoration:none;
        color:var(--orange);
    }
    .panel-head a:hover {
        color:#d96808;
    }
    .dash-table {
        width:100%;
        border-collapse:separate;
        border-spacing:0;
        min-width:520px;
    }
    .dash-table th,
    .dash-table td {
        padding:14px 0;
        text-align:left;
        font-size:13px;
        border-bottom:1px solid #edf2f7;
        vertical-align:middle;
    }
    .dash-table th {
        font-size:11px;
        font-weight:700;
        letter-spacing:.06em;
        text-transform:uppercase;
        color:#74879b;
    }
    .dash-table tr:last-child td {
        border-bottom:none;
        padding-bottom:0;
    }
    .empty-text {
        padding:28px 16px;
        text-align:center;
        font-size:13px;
        line-height:1.7;
        color:var(--muted);
        background:#fafcff;
        border:1px dashed #e2e8f0;
        border-radius:14px;
    }
    .quick-list {
        display:flex;
        flex-direction:column;
        gap:10px;
    }
    .quick-item {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:14px;
        padding:14px 16px;
        border-radius:14px;
        border:1px solid #edf2f7;
        background:#fbfdff;
        text-decoration:none;
        transition:border-color .2s, background .2s;
    }
    .quick-item:hover {
        background:#fff;
        border-color:rgba(245,130,22,.28);
    }
    .quick-item strong {
        display:block;
        font-size:14px;
        font-weight:700;
        color:var(--navy);
        margin-bottom:2px;
    }
    .quick-item span {
        font-size:12px;
        color:var(--muted);
    }
    .quick-arrow {
        width:30px;
        height:30px;
        border-radius:10px;
        display:grid;
        place-items:center;
        color:var(--orange);
        background:var(--orange-soft);
        flex-shrink:0;
    }
    .quick-arrow svg {
        width:15px;
        height:15px;
        stroke:currentColor;
        fill:none;
        stroke-width:2.2;
        stroke-linecap:round;
        stroke-linejoin:round;
    }
    @media (max-width:1100px) {
        .stats-grid {
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
        .dash-grid {
            grid-template-columns:1fr;
        }
    }
    @media (max-width:640px) {
        .dash-hero {
            grid-template-columns:1fr;
            padding:24px;
        }
        .dash-date {
            width:100%;
        }
        .stats-grid {
            grid-template-columns:1fr;
        }
        .panel {
            padding:20px;
        }
        .dash-table {
            min-width:480px;
        }
    }
</style>
@endpush
@section('content')
@php
$user = auth()->user();
$hour = now()->hour;
$greeting = $hour
< 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp 
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Beranda', 'subtitle' => 'Ringkasan data akademik dan aktivitas terbaru.'])
        <section class="dash-hero">
            <div>
                <div class="dash-kicker">
                    EduTrack
                </div>
                <h2>
                    {{ $greeting }}
                    , {{ $user->nama ?? $user->name ?? 'Pengguna' }}.
                </h2>
                <p>
                    Pantau siswa, nilai, kehadiran, pembinaan, dan laporan dari satu tempat.
                </p>
            </div>
            <div class="dash-date">
                <span class="day">
                    {{ now()->format('d') }}
                </span>
                <span class="month">
                    {{ now()->translatedFormat('M Y') }}
                </span>
            </div>
        </section>
        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-head">
                    <span class="stat-label">
                        Siswa
                    </span>
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="8.5" cy="7" r="4"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">
                    {{ $stats['siswa'] }}
                </div>
                <div class="stat-note">
                    Siswa terdaftar
                </div>
            </article>
            <article class="stat-card">
                <div class="stat-head">
                    <span class="stat-label">
                        Nilai
                    </span>
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 3v18h18"/>
                            <path d="M7 16l4-4 4 3 5-7"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">
                    {{ $stats['nilai'] }}
                </div>
                <div class="stat-note">
                    Nilai tersimpan
                </div>
            </article>
            <article class="stat-card">
                <div class="stat-head">
                    <span class="stat-label">
                        Kehadiran
                    </span>
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">
                    {{ $stats['kehadiran'] }}
                </div>
                <div class="stat-note">
                    Catatan kehadiran
                </div>
            </article>
            <article class="stat-card">
                <div class="stat-head">
                    <span class="stat-label">
                        Mata Pelajaran
                    </span>
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">
                    {{ $stats['mapel'] }}
                </div>
                <div class="stat-note">
                    Mapel terdaftar
                </div>
            </article>
            <article class="stat-card">
                <div class="stat-head">
                    <span class="stat-label">
                        Pembinaan
                    </span>
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">
                    {{ $stats['pembinaan'] }}
                </div>
                <div class="stat-note">
                    Catatan pembinaan
                </div>
            </article>
            <article class="stat-card">
                <div class="stat-head">
                    <span class="stat-label">
                        Progres Pembinaan
                    </span>
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M23 6l-9.5 9.5-5-5L1 18"/>
                            <path d="M17 6h6v6"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">
                    {{ $stats['progress'] }}
                </div>
                <div class="stat-note">
                    Progres tercatat
                </div>
            </article>
            <article class="stat-card">
                <div class="stat-head">
                    <span class="stat-label">
                        Laporan
                    </span>
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">
                    {{ $stats['laporan'] }}
                </div>
                <div class="stat-note">
                    Laporan dibuat
                </div>
            </article>
            <article class="stat-card">
                <div class="stat-head">
                    <span class="stat-label">
                        Sistem
                    </span>
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 6v6l4 2"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-value" style="color:#1f7a4d;font-size:28px;">
                    Aktif
                </div>
                <div class="stat-note">
                    Siap digunakan
                </div>
            </article>
        </section>
        <section class="dash-grid">
            <div class="content-card panel panel-table">
                <div class="panel-head">
                    <h3>
                        Siswa Terbaru
                    </h3>
                    <a href="{{ route('siswa.index') }}">
                        Lihat semua
                    </a>
                </div>
                @if($recentSiswa->isEmpty())
                <div class="empty-text">
                    Belum ada data siswa.
                </div>
                @else
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>
                                    Nama
                                </th>
                                <th>
                                    NIS
                                </th>
                                <th>
                                    Kelas
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSiswa as $siswa)
                            <tr>
                                <td class="cell-main">
                                    {{ $siswa->nama }}
                                </td>
                                <td class="cell-muted">
                                    {{ $siswa->nis }}
                                </td>
                                <td>
                                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
            <div class="content-card panel">
                <div class="panel-head">
                    <h3>
                        Akses Cepat
                    </h3>
                </div>
                <div class="quick-list">
                    <a href="{{ route('siswa.index') }}" class="quick-item">
                        <div>
                            <strong>
                                Data Siswa
                            </strong>
                            <span>
                                Kelola data siswa
                            </span>
                        </div>
                        <div class="quick-arrow">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </div>
                    </a>
                    <a href="{{ route('nilai.index') }}" class="quick-item">
                        <div>
                            <strong>
                                Data Nilai
                            </strong>
                            <span>
                                Catat dan tinjau nilai
                            </span>
                        </div>
                        <div class="quick-arrow">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </div>
                    </a>
                    <a href="{{ route('pembinaan.index') }}" class="quick-item">
                        <div>
                            <strong>
                                Pembinaan
                            </strong>
                            <span>
                                Catat pembinaan siswa
                            </span>
                        </div>
                        <div class="quick-arrow">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </div>
                    </a>
                    <a href="{{ route('laporan.index') }}" class="quick-item">
                        <div>
                            <strong>
                                Laporan
                            </strong>
                            <span>
                                Buka laporan
                            </span>
                        </div>
                        <div class="quick-arrow">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        </section>
        <section class="content-card panel panel-table">
            <div class="panel-head">
                <h3>
                    Pembinaan Terbaru
                </h3>
                <a href="{{ route('pembinaan.index') }}">
                    Lihat semua
                </a>
            </div>
            @if($recentPembinaan->isEmpty())
            <div class="empty-text">
                Belum ada data pembinaan.
            </div>
            @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Jenis Pembinaan</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPembinaan as $item)
                        @php
                        $status = strtolower(trim($item->status_pembinaan ?? ''));
                        $statusClass = match(true) { str_contains($status, 'selesai') => 'selesai', str_contains($status, 'proses') || str_contains($status, 'berlangsung') => 'berlangsung', str_contains($status, 'tunda') => 'ditunda', default => 'info' };
                        @endphp
                        <tr>
                            <td class="cell-main">
                                {{ $item->siswa->nama ?? '-' }}
                            </td>
                            <td>
                                {{ $item->jenis_pembinaan }}
                            </td>
                            <td class="cell-muted">
                                {{ $item->tanggal_mulai }}
                            </td>
                            <td>
                                <span class="badge-status {{ $statusClass }}">
                                    {{ $item->status_pembinaan }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </section>
    </main>
</div>
@endsection
