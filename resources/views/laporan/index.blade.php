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
    .report-title {
        font-weight:600;
        color:var(--navy)
    }
    @media(max-width:760px) {
        .page-stats {
            grid-template-columns:1fr
        }
    }
</style>
@endpush
@section('content')
@php $total=$laporans->count(); $bulanIni=$laporans->filter(fn($l)=>\Illuminate\Support\Carbon::parse($l->tanggal_laporan)->isSameMonth(now()))->count(); $pembuat=$laporans->pluck('user_id')->filter()->unique()->count(); @endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Laporan','subtitle'=>'Kelola laporan siswa dan pembinaan.'])
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <div class="page-stats">
            <div class="mini-stat">
                <div class="label">
                    Total Laporan
                </div>
                <div class="value">
                    {{ $total }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Bulan Ini
                </div>
                <div class="value">
                    {{ $bulanIni }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Pembuat
                </div>
                <div class="value">
                    {{ $pembuat }}
                </div>
            </div>
        </div>
        <div class="content-card">
            <div class="section-head">
                <div>
                    <h2>
                        Daftar Laporan
                    </h2>
                    <div class="sub">
                        {{ $total }}
                        laporan tersimpan
                    </div>
                </div>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('laporan.create') }}" class="btn btn-primary">
                    + Buat Laporan
                </a>
                @endif
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Judul
                            </th>
                            <th>
                                Siswa
                            </th>
                            <th>
                                Kelas
                            </th>
                            <th>
                                Tanggal
                            </th>
                            <th>
                                Pembuat
                            </th>
                            <th>
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $item)
                        <tr>
                            <td class="report-title">
                                {{ $item->judul }}
                            </td>
                            <td class="cell-main">
                                {{ $item->siswa->nama ?? '-' }}
                            </td>
                            <td>
                                {{ $item->siswa->kelas->nama_kelas ?? '-' }}
                            </td>
                            <td class="cell-muted">
                                {{ $item->tanggal_laporan }}
                            </td>
                            <td>
                                {{ $item->user->nama ?? '-' }}
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('laporan.export-pdf', $item->id) }}" class="btn btn-secondary btn-sm">
                                        Export PDF
                                    </a>
                                    @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('laporan.edit', $item->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('laporan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada laporan.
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


