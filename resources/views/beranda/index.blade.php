@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
<style>
    .dash-hero { display:grid; grid-template-columns:1fr auto; gap:24px; align-items:end; padding:32px; margin-bottom:24px; border-radius:24px; color:#fff; background:linear-gradient(135deg,#102a4c 0%,#183f6b 100%); box-shadow:0 18px 45px rgba(16,42,76,.18); }
    .dash-kicker { font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:rgba(255,255,255,.62); margin-bottom:10px; }
    .dash-hero h2 { font-size:clamp(28px,3.4vw,40px); line-height:1.15; letter-spacing:-.03em; font-weight:800; margin-bottom:10px; }
    .dash-hero p { font-size:14px; line-height:1.7; color:rgba(255,255,255,.78); max-width:560px; }
    .dash-date { padding:16px 20px; border-radius:16px; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.1); text-align:center; min-width:120px; }
    .dash-date .day { display:block; font-size:34px; line-height:1; font-weight:800; }
    .dash-date .month { display:block; margin-top:6px; font-size:12px; font-weight:600; letter-spacing:.06em; text-transform:uppercase; color:rgba(255,255,255,.72); }
    .stats-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:24px; }
    .stat-card { background:var(--card); border:1px solid rgba(255,255,255,.7); border-radius:18px; padding:20px; box-shadow:var(--shadow); }
    .stat-label { font-size:13px; font-weight:600; color:var(--muted); }
    .stat-value { font-size:32px; line-height:1; font-weight:800; letter-spacing:-.03em; color:var(--navy); margin:12px 0 6px; }
    .stat-note { font-size:12px; color:#8497ad; }
    @media (max-width:1100px){ .stats-grid{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width:640px){ .stats-grid{ grid-template-columns:1fr; } .dash-hero{ grid-template-columns:1fr; padding:24px; } }
</style>
@endpush
@section('content')
@php
$user = auth()->user();
$isStudent = $user->role === 'student';
$hour = now()->hour;
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Beranda', 'subtitle' => $isStudent ? 'Informasi akademik milik Anda.' : 'Ringkasan data akademik dan aktivitas terbaru.'])
        <section class="dash-hero">
            <div>
                <div class="dash-kicker">EduTrack</div>
                <h2>{{ $greeting }}, {{ $user->nama ?? 'Pengguna' }}.</h2>
                <p>{{ $isStudent ? 'Berikut informasi akademik Anda.' : 'Pantau siswa, nilai, kehadiran, pembinaan, dan laporan dari satu tempat.' }}</p>
            </div>
            <div class="dash-date">
                <span class="day">{{ now()->format('d') }}</span>
                <span class="month">{{ now()->translatedFormat('M Y') }}</span>
            </div>
        </section>

        @if($isStudent)
            @if(!$siswa)
            <div class="content-card"><div class="section-body"><div class="empty">Data siswa belum terhubung dengan akun Anda. Hubungi admin.</div></div></div>
            @else
            <section class="stats-grid">
                <article class="stat-card"><div class="stat-label">Nilai Tercatat</div><div class="stat-value">{{ $nilaiCount }}</div><div class="stat-note">Data nilai Anda</div></article>
                <article class="stat-card"><div class="stat-label">Rata-rata Nilai</div><div class="stat-value">{{ $rataNilai !== null ? $rataNilai : '-' }}</div><div class="stat-note">Dari nilai akhir</div></article>
                <article class="stat-card"><div class="stat-label">Kehadiran Hadir</div><div class="stat-value">{{ $hadir }}</div><div class="stat-note">Total hadir</div></article>
                <article class="stat-card"><div class="stat-label">Pembinaan Aktif</div><div class="stat-value">{{ $pembinaanAktif }}</div><div class="stat-note">Status berlangsung/proses</div></article>
            </section>
            <section class="content-card panel" style="padding:24px; margin-bottom:20px;">
                <div class="panel-head" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;"><h3>Profil Singkat</h3></div>
                <p style="margin:0 0 6px;"><strong>Nama:</strong> {{ $siswa->nama }}</p>
                <p style="margin:0 0 6px;"><strong>NIS:</strong> {{ $siswa->nis }}</p>
                <p style="margin:0;"><strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas ?? '-' }} {{ $siswa->kelas ? '('.$siswa->kelas->tingkat.' '.$siswa->kelas->jurusan.')' : '' }}</p>
            </section>
            <section class="content-card panel" style="padding:24px; margin-bottom:20px;">
                <div class="panel-head" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;"><h3>Nilai Terbaru</h3><a href="{{ route('nilai.index') }}">Lihat semua</a></div>
                @if($nilaiTerbaru->isEmpty())
                <div class="empty-text">Belum ada data nilai.</div>
                @else
                <div class="table-wrap"><table class="dash-table"><thead><tr><th>Mapel</th><th>Semester</th><th>Nilai Akhir</th></tr></thead><tbody>
                @foreach($nilaiTerbaru as $n)
                <tr><td>{{ $n->mataPelajaran->nama_mapel ?? '-' }}</td><td>{{ $n->semester }}</td><td>{{ $n->nilai_akhir !== null ? $n->nilai_akhir : '-' }}</td></tr>
                @endforeach
                </tbody></table></div>
                @endif
            </section>
            <section class="content-card panel" style="padding:24px;">
                <div class="panel-head" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;"><h3>Kehadiran Terbaru</h3><a href="{{ route('kehadiran.index') }}">Lihat semua</a></div>
                @if($kehadiranTerbaru->isEmpty())
                <div class="empty-text">Belum ada data kehadiran.</div>
                @else
                <div class="table-wrap"><table class="dash-table"><thead><tr><th>Tanggal</th><th>Status</th></tr></thead><tbody>
                @foreach($kehadiranTerbaru as $k)
                <tr><td>{{ $k->tanggal }}</td><td>{{ $k->status }}</td></tr>
                @endforeach
                </tbody></table></div>
                @endif
            </section>
            @endif
        @else
            <section class="stats-grid">
                <article class="stat-card"><div class="stat-label">Siswa</div><div class="stat-value">{{ $stats['siswa'] }}</div><div class="stat-note">Siswa terdaftar</div></article>
                <article class="stat-card"><div class="stat-label">Nilai</div><div class="stat-value">{{ $stats['nilai'] }}</div><div class="stat-note">Nilai tersimpan</div></article>
                <article class="stat-card"><div class="stat-label">Kehadiran</div><div class="stat-value">{{ $stats['kehadiran'] }}</div><div class="stat-note">Catatan kehadiran</div></article>
                <article class="stat-card"><div class="stat-label">Mata Pelajaran</div><div class="stat-value">{{ $stats['mapel'] }}</div><div class="stat-note">Mapel terdaftar</div></article>
            </section>
            <section class="content-card panel" style="padding:24px;">
                <div class="panel-head" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;"><h3>Siswa Terbaru</h3><a href="{{ route('siswa.index') }}">Lihat semua</a></div>
                @if($recentSiswa->isEmpty())<div class="empty-text">Belum ada data siswa.</div>
                @else
                <div class="table-wrap"><table class="dash-table"><thead><tr><th>Nama</th><th>NIS</th><th>Kelas</th></tr></thead><tbody>
                @foreach($recentSiswa as $siswa)
                <tr><td>{{ $siswa->nama }}</td><td>{{ $siswa->nis }}</td><td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td></tr>
                @endforeach
                </tbody></table></div>
                @endif
            </section>
        @endif
    </main>
</div>
@endsection
