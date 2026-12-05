@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')
<style>
    .page-stats {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:14px;
        margin-bottom:20px
    }
    .mini-stat {
        background:var(--card);
        border:1px solid rgba(255,255,255,.72);
        border-radius:16px;
        padding:18px 20px;
        box-shadow:var(--shadow)
    }
    .mini-stat .label {
        font-size:12px;
        font-weight:700;
        letter-spacing:.04em;
        text-transform:uppercase;
        color:var(--muted);
        margin-bottom:8px
    }
    .mini-stat .value {
        font-size:28px;
        font-weight:800;
        color:var(--navy);
        line-height:1
    }
    .section-head .sub {
        font-size:13px;
        color:var(--muted);
        margin-top:4px;
        font-weight:500
    }
    .filter-bar { display:flex; gap:10px; flex-wrap:wrap; padding:0; margin-bottom:16px; align-items:flex-end; }
    .filter-bar .fg { display:flex; flex-direction:column; gap:4px; }
    .filter-bar label { font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.04em; }
    .filter-bar .fc { padding:9px 12px; border:1px solid #dfe7f0; border-radius:10px; font:inherit; font-size:13px; color:var(--text); background:#fbfdff; min-width:160px; }
    .filter-bar .fc:focus { outline:none; border-color:rgba(245,130,22,.55); box-shadow:0 0 0 3px rgba(245,130,22,.1); }
    .filter-bar .fa { display:flex; gap:8px; align-items:flex-end; }
    @media(max-width:760px) {
        .page-stats {
            grid-template-columns:1fr
        }
        .filter-bar .fc { min-width:0; width:100%; }
        .filter-bar .fg { flex:1 1 100%; }
    }
</style>
@endpush
@section('content')
@php $total=$pembinaans->count(); $berlangsung=$pembinaans->filter(fn($p)=>str_contains(strtolower($p->status_pembinaan??''),'berlangsung')||str_contains(strtolower($p->status_pembinaan??''),'proses'))->count(); $selesai=$pembinaans->filter(fn($p)=>str_contains(strtolower($p->status_pembinaan??''),'selesai'))->count(); @endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Pembinaan Siswa','subtitle'=>'Catat dan pantau pembinaan siswa.'])
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <div class="page-stats">
            <div class="mini-stat">
                <div class="label">
                    Total Pembinaan
                </div>
                <div class="value">
                    {{ $total }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Berlangsung
                </div>
                <div class="value" style="color:#c2410c;">
                    {{ $berlangsung }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Selesai
                </div>
                <div class="value" style="color:#15803d;">
                    {{ $selesai }}
                </div>
            </div>
        </div>
        <form method="GET" action="{{ route('pembinaan.index') }}" class="filter-bar">
            <div class="fg">
                <label>Cari</label>
                <input type="text" name="q" class="fc" placeholder="Nama siswa / jenis..." value="{{ request('q') }}">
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
                <a href="{{ route('pembinaan.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="content-card">
            <div class="section-head">
                <div>
                    <h2>
                        Daftar Pembinaan
                    </h2>
                    <div class="sub">
                        {{ $total }}
                        catatan pembinaan
                    </div>
                </div>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('pembinaan.create') }}" class="btn btn-primary">
                    + Tambah Pembinaan
                </a>
                @endif
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Siswa
                            </th>
                            <th>
                                Kelas
                            </th>
                            <th>
                                Jenis Pembinaan
                            </th>
                            <th>
                                Tanggal Mulai
                            </th>
                            <th>
                                Status
                            </th>
                            @if(auth()->user()->role === 'admin')
                            <th>
                                Aksi
                            </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembinaans as $item)
                        @php $status=strtolower(trim($item->status_pembinaan??'')); $statusClass=match(true){str_contains($status,'selesai')=>'selesai',str_contains($status,'proses')||str_contains($status,'berlangsung')=>'berlangsung',str_contains($status,'tunda')=>'ditunda',default=>'info'}; @endphp
                        <tr>
                            <td class="cell-main">
                                {{ $item->siswa->nama ?? '-' }}
                            </td>
                            <td>
                                {{ $item->siswa->kelas->nama_kelas ?? '-' }}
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
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('pembinaan.edit',$item->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('pembinaan.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="empty">
                                Belum ada data pembinaan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection


