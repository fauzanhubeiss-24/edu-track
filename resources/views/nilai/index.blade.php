@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
<style>
    .page-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; margin-bottom:20px }
    .mini-stat { background:var(--card); border:1px solid rgba(255,255,255,.72); border-radius:16px; padding:18px 20px; box-shadow:var(--shadow) }
    .mini-stat .label { font-size:12px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:var(--muted); margin-bottom:8px }
    .mini-stat .value { font-size:28px; font-weight:800; color:var(--navy); line-height:1; letter-spacing:-.03em }
    .section-head .sub { font-size:13px; color:var(--muted); margin-top:4px; font-weight:500 }
    .score { display:inline-flex; align-items:center; justify-content:center; min-width:52px; padding:6px 12px; border-radius:10px; font-weight:800; font-size:13px }
    .score.good { background:#ecfdf3; color:#15803d }
    .score.mid { background:#fff7ed; color:#c2410c }
    .score.low { background:#fef2f2; color:#b91c1c }
    .filter-bar { display:flex; gap:10px; flex-wrap:wrap; padding:0; margin-bottom:16px; align-items:flex-end; }
    .filter-bar .fg { display:flex; flex-direction:column; gap:4px; }
    .filter-bar label { font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.04em; }
    .filter-bar .fc { padding:9px 12px; border:1px solid #dfe7f0; border-radius:10px; font:inherit; font-size:13px; color:var(--text); background:#fbfdff; min-width:160px; }
    .filter-bar .fc:focus { outline:none; border-color:rgba(245,130,22,.55); box-shadow:0 0 0 3px rgba(245,130,22,.1); }
    .filter-bar .fa { display:flex; gap:8px; align-items:flex-end; }
    @media(max-width:760px) { .page-stats { grid-template-columns:1fr } .filter-bar .fc { min-width:0; width:100%; } .filter-bar .fg { flex:1 1 100%; } }
</style>
@endpush
@section('content')
@php
    $isStudent = auth()->user()->role === 'student';
    $total = $nilais->count();
    $nilaiAda = $nilais->filter(fn($n) => $n->nilai_akhir !== null);
    $avg = $nilaiAda->avg('nilai_akhir');
    $lulus = $nilaiAda->filter(fn($n)=> (float)$n->nilai_akhir>=75)->count();
@endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=> $isStudent ? 'Nilai Saya' : 'Data Nilai','subtitle'=> $isStudent ? 'Lihat nilai Anda per mata pelajaran.' : 'Pantau nilai akademik siswa.'])
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($isStudent && !isset($siswa))
        <div class="content-card"><div class="section-body"><div class="empty">Data siswa belum terhubung dengan akun Anda. Hubungi admin.</div></div></div>
        @elseif($isStudent && !$siswa)
        <div class="content-card"><div class="section-body"><div class="empty">Data siswa belum terhubung dengan akun Anda. Hubungi admin.</div></div></div>
        @else
        <div class="page-stats">
            <div class="mini-stat"><div class="label">Total Nilai</div><div class="value">{{ $total }}</div></div>
            <div class="mini-stat"><div class="label">Rata-rata</div><div class="value">{{ $avg !== null ? number_format($avg,1) : '-' }}</div></div>
            <div class="mini-stat"><div class="label">Nilai ≥ 75</div><div class="value">{{ $lulus }}</div></div>
        </div>

        <form method="GET" action="{{ route('nilai.index') }}" class="filter-bar">
            <div class="fg">
                <label>Cari</label>
                <input type="text" name="q" class="fc" placeholder="{{ $isStudent ? 'Mata pelajaran / semester...' : 'Nama siswa / mapel...' }}" value="{{ request('q') }}">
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
                    <option value="">Terbaru</option>
                    <option value="nilai_desc" {{ request('sort') == 'nilai_desc' ? 'selected' : '' }}>Nilai Tertinggi</option>
                    <option value="nilai_asc" {{ request('sort') == 'nilai_asc' ? 'selected' : '' }}>Nilai Terendah</option>
                    @if(!$isStudent)
                    <option value="nama_az" {{ request('sort') == 'nama_az' ? 'selected' : '' }}>Nama A-Z</option>
                    <option value="nama_za" {{ request('sort') == 'nama_za' ? 'selected' : '' }}>Nama Z-A</option>
                    <option value="kelas" {{ request('sort') == 'kelas' ? 'selected' : '' }}>Per Kelas</option>
                    @endif
                </select>
            </div>
            <div class="fa">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="content-card">
            <div class="section-head">
                <div>
                    <h2>{{ $isStudent ? 'Daftar Nilai Saya' : 'Daftar Nilai' }}</h2>
                    <div class="sub">{{ $total }} data nilai tercatat</div>
                </div>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('nilai.create') }}" class="btn btn-primary">+ Input Nilai Kelas</a>
                @endif
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            @if(!$isStudent)<th>Siswa</th><th>Kelas</th>@endif
                            <th>Mata Pelajaran</th>
                            <th>Semester</th>
                            <th>Tugas</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            @if(auth()->user()->role === 'admin')<th>Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nilais as $item)
                        @php
                            $n = $item->nilai_akhir;
                            $scoreClass = $n !== null ? ((float)$n>=85?'good':((float)$n>=75?'mid':'low')) : 'mid';
                        @endphp
                        <tr>
                            @if(!$isStudent)
                            <td class="cell-main">{{ $item->siswa->nama ?? '-' }}</td>
                            <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                            @endif
                            <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td class="cell-muted">{{ $item->semester }}</td>
                            <td>{{ $item->nilai_tugas !== null ? $item->nilai_tugas : '-' }}</td>
                            <td>{{ $item->nilai_uts !== null ? $item->nilai_uts : '-' }}</td>
                            <td>{{ $item->nilai_uas !== null ? $item->nilai_uas : '-' }}</td>
                            <td>
                                @if($n !== null)
                                <span class="score {{ $scoreClass }}">{{ $n }}</span>
                                @else
                                -
                                @endif
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('nilai.edit',$item->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('nilai.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr><td colspan="{{ $isStudent ? 6 : (auth()->user()->role === 'admin' ? 9 : 8) }}" class="empty">Belum ada data nilai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </main>
</div>
@endsection
