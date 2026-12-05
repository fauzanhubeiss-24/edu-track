@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')
<style>
    .page-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:20px }
    .mini-stat { background:var(--card); border:1px solid rgba(255,255,255,.72); border-radius:16px; padding:18px 20px; box-shadow:var(--shadow) }
    .mini-stat .label { font-size:12px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:var(--muted); margin-bottom:8px }
    .mini-stat .value { font-size:28px; font-weight:800; color:var(--navy); line-height:1 }
    .section-head .sub { font-size:13px; color:var(--muted); margin-top:4px; font-weight:500 }
    .filter-bar { display:flex; gap:10px; flex-wrap:wrap; padding:0; margin-bottom:16px; align-items:flex-end; }
    .filter-bar .fg { display:flex; flex-direction:column; gap:4px; }
    .filter-bar label { font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.04em; }
    .filter-bar .fc { padding:9px 12px; border:1px solid #dfe7f0; border-radius:10px; font:inherit; font-size:13px; color:var(--text); background:#fbfdff; min-width:160px; }
    .filter-bar .fc:focus { outline:none; border-color:rgba(245,130,22,.55); box-shadow:0 0 0 3px rgba(245,130,22,.1); }
    .filter-bar .fa { display:flex; gap:8px; align-items:flex-end; }
    @media(max-width:900px) { .page-stats { grid-template-columns:repeat(2,1fr) } }
    @media(max-width:520px) { .page-stats { grid-template-columns:1fr } .filter-bar .fc { min-width:0; width:100%; } .filter-bar .fg { flex:1 1 100%; } }
</style>
@endpush
@section('content')
@php
    $isStudent = auth()->user()->role === 'student';
    if ($isStudent) {
        $total = $total ?? $kehadirans->count();
        $hadirCount = $hadir ?? $kehadirans->where('status','Hadir')->count();
        $izinCount = ($izin ?? 0) + ($sakit ?? 0);
        $alpaCount = $alpa ?? $kehadirans->where('status','Alpa')->count();
    } else {
        $total = $kehadirans->count();
        $hadirCount = $kehadirans->filter(fn($k)=>strtolower($k->status??'')==='hadir')->count();
        $izinCount = $kehadirans->filter(fn($k)=>in_array(strtolower($k->status??''),['izin','sakit']))->count();
        $alpaCount = $kehadirans->filter(fn($k)=>strtolower($k->status??'')==='alpa')->count();
    }
@endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=> $isStudent ? 'Kehadiran Saya' : 'Kehadiran','subtitle'=> $isStudent ? 'Lihat riwayat dan rekap kehadiran Anda.' : 'Pantau kehadiran siswa setiap hari.'])
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($isStudent && !$siswa)
        <div class="content-card"><div class="section-body"><div class="empty">Data siswa belum terhubung dengan akun Anda. Hubungi admin.</div></div></div>
        @else
        <div class="page-stats">
            <div class="mini-stat"><div class="label">Total Catatan</div><div class="value">{{ $total }}</div></div>
            <div class="mini-stat"><div class="label">Hadir</div><div class="value" style="color:#15803d;">{{ $hadirCount }}</div></div>
            <div class="mini-stat"><div class="label">Izin / Sakit</div><div class="value" style="color:#c2410c;">{{ $izinCount }}</div></div>
            <div class="mini-stat"><div class="label">Alpa</div><div class="value" style="color:#b91c1c;">{{ $alpaCount }}</div></div>
        </div>

        <form method="GET" action="{{ route('kehadiran.index') }}" class="filter-bar">
            <div class="fg">
                <label>Cari</label>
                <input type="text" name="q" class="fc" placeholder="{{ $isStudent ? 'Status / keterangan...' : 'Nama siswa / status...' }}" value="{{ request('q') }}">
            </div>
            @if(!$isStudent)
            <div class="fg">
                <label>Kelas</label>
                <select name="kelas_id" class="fc">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="fg">
                <label>Urutkan</label>
                <select name="sort" class="fc">
                    <option value="">{{ $isStudent ? 'Tanggal Terbaru' : 'Terbaru' }}</option>
                    <option value="tanggal_asc" {{ request('sort') == 'tanggal_asc' ? 'selected' : '' }}>Tanggal Terlama</option>
                    @if(!$isStudent)
                    <option value="nama_az" {{ request('sort') == 'nama_az' ? 'selected' : '' }}>Nama A-Z</option>
                    <option value="nama_za" {{ request('sort') == 'nama_za' ? 'selected' : '' }}>Nama Z-A</option>
                    <option value="kelas" {{ request('sort') == 'kelas' ? 'selected' : '' }}>Per Kelas</option>
                    @endif
                </select>
            </div>
            <div class="fa">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="content-card">
            <div class="section-head">
                <div>
                    <h2>{{ $isStudent ? 'Riwayat Kehadiran' : 'Daftar Kehadiran' }}</h2>
                    <div class="sub">{{ $total }} catatan kehadiran</div>
                </div>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('kehadiran.create') }}" class="btn btn-primary">+ Input Kehadiran Kelas</a>
                @endif
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            @if(!$isStudent)<th>Siswa</th><th>Kelas</th>@endif
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            @if(auth()->user()->role === 'admin')<th>Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kehadirans as $item)
                        @php $status=strtolower($item->status??''); @endphp
                        <tr>
                            @if(!$isStudent)
                            <td class="cell-main">{{ $item->siswa->nama ?? '-' }}</td>
                            <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                            @endif
                            <td class="cell-muted">{{ $item->tanggal }}</td>
                            <td><span class="badge-status {{ $status }}">{{ $item->status }}</span></td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('kehadiran.edit',$item->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('kehadiran.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr><td colspan="{{ $isStudent ? 3 : (auth()->user()->role === 'admin' ? 6 : 5) }}" class="empty">Belum ada data kehadiran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </main>
</div>
@endsection
