@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
<style>
    .page-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; margin-bottom:20px; }
    .mini-stat { background:var(--card); border:1px solid rgba(255,255,255,.72); border-radius:16px; padding:18px 20px; box-shadow:var(--shadow); }
    .mini-stat .label { font-size:12px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:var(--muted); margin-bottom:8px; }
    .mini-stat .value { font-size:28px; font-weight:800; color:var(--navy); line-height:1; letter-spacing:-.03em; }
    .section-head .sub { font-size:13px; color:var(--muted); margin-top:4px; font-weight:500; }
    .student-name { display:flex; align-items:center; gap:12px; }
    .student-avatar { width:36px; height:36px; border-radius:11px; background:linear-gradient(135deg,#fff1e0,#ffd8ae); color:#d96808; display:grid; place-items:center; font-size:13px; font-weight:800; flex-shrink:0; }
    .head-actions { display:flex; gap:10px; flex-wrap:wrap; }
    .filter-bar { display:flex; gap:10px; flex-wrap:wrap; padding:0; margin-bottom:16px; align-items:flex-end; }
    .filter-bar .fg { display:flex; flex-direction:column; gap:4px; }
    .filter-bar label { font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.04em; }
    .filter-bar .fc { padding:9px 12px; border:1px solid #dfe7f0; border-radius:10px; font:inherit; font-size:13px; color:var(--text); background:#fbfdff; min-width:160px; }
    .filter-bar .fc:focus { outline:none; border-color:rgba(245,130,22,.55); box-shadow:0 0 0 3px rgba(245,130,22,.1); }
    .filter-bar .fa { display:flex; gap:8px; align-items:flex-end; }
    @media (max-width:760px) { .page-stats { grid-template-columns:1fr; } .filter-bar .fc { min-width:0; width:100%; } .filter-bar .fg { flex:1 1 100%; } }
</style>
@endpush
@section('content')
@php
$total = $siswas instanceof \Illuminate\Pagination\AbstractPaginator ? $siswas->total() : $siswas->count();
$laki = $siswas->where('jenis_kelamin','L')->count();
$perempuan = $siswas->where('jenis_kelamin','P')->count();
@endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Data Siswa', 'subtitle' => 'Kelola dan pantau data siswa.'])
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('download_akun_url'))
        <div class="alert" style="background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <span>File akun siswa (email & password sementara) siap diunduh. <strong>Hanya bisa diunduh 1 kali.</strong></span>
            <a href="{{ session('download_akun_url') }}" class="btn btn-primary btn-sm">Download CSV Akun</a>
        </div>
        @endif
        <div class="page-stats">
            <div class="mini-stat"><div class="label">Total Siswa</div><div class="value">{{ $total }}</div></div>
            <div class="mini-stat"><div class="label">Laki-laki</div><div class="value">{{ $laki }}</div></div>
            <div class="mini-stat"><div class="label">Perempuan</div><div class="value">{{ $perempuan }}</div></div>
        </div>
        <form method="GET" action="{{ route('siswa.index') }}" class="filter-bar">
            <div class="fg">
                <label>Cari</label>
                <input type="text" name="q" class="fc" placeholder="Nama atau NIS..." value="{{ request('q') }}">
            </div>
            <div class="fg">
                <label>Kelas</label>
                <select name="kelas_id" class="fc">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="fg">
                <label>Urutkan</label>
                <select name="sort" class="fc">
                    <option value="">Terbaru</option>
                    <option value="nama_az" {{ request('sort') == 'nama_az' ? 'selected' : '' }}>Nama A-Z</option>
                    <option value="nama_za" {{ request('sort') == 'nama_za' ? 'selected' : '' }}>Nama Z-A</option>
                    <option value="kelas" {{ request('sort') == 'kelas' ? 'selected' : '' }}>Per Kelas</option>
                </select>
            </div>
            <div class="fa">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="content-card table-card">
            <div class="section-head">
                <div>
                    <h2>Daftar Siswa</h2>
                    <div class="sub">{{ $total }} siswa terdaftar</div>
                </div>
                @if(auth()->user()->role === 'admin')
                <div class="head-actions">
                    <a href="{{ route('siswa.import.form') }}" class="btn btn-secondary">Import Data Siswa</a>
                    <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
                </div>
                @endif
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Tingkat</th>
                            <th>Jurusan</th>
                            <th>Jenis Kelamin</th>
                            @if(auth()->user()->role === 'admin')<th>Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $item)
                        <tr>
                            <td><div class="student-name"><div class="student-avatar">{{ strtoupper(substr($item->nama ?? 'S', 0, 1)) }}</div><span class="cell-main">{{ $item->nama }}</span></div></td>
                            <td class="cell-muted">{{ $item->nis }}</td>
                            <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $item->kelas->tingkat ?? '-' }}</td>
                            <td>{{ $item->kelas->jurusan ?? '-' }}</td>
                            <td><span class="badge-status {{ $item->jenis_kelamin == 'L' ? 'info' : 'warning' }}">{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span></td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr><td colspan="7" class="empty">Belum ada data siswa.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection
