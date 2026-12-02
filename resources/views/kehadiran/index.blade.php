@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')
<style>
    .page-stats {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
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
    @media(max-width:900px) {
        .page-stats {
            grid-template-columns:repeat(2,1fr)
        }
    }
    @media(max-width:520px) {
        .page-stats {
            grid-template-columns:1fr
        }
    }
</style>
@endpush
@section('content')
@php $total=$kehadirans->count(); $hadir=$kehadirans->filter(fn($k)=>strtolower($k->status??'')==='hadir')->count(); $izin=$kehadirans->filter(fn($k)=>in_array(strtolower($k->status??''),['izin','sakit']))->count(); $alpa=$kehadirans->filter(fn($k)=>strtolower($k->status??'')==='alpa')->count(); @endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Kehadiran','subtitle'=>'Pantau kehadiran siswa setiap hari.'])
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <div class="page-stats">
            <div class="mini-stat">
                <div class="label">
                    Total Catatan
                </div>
                <div class="value">
                    {{ $total }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Hadir
                </div>
                <div class="value" style="color:#15803d;">
                    {{ $hadir }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Izin / Sakit
                </div>
                <div class="value" style="color:#c2410c;">
                    {{ $izin }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Alpa
                </div>
                <div class="value" style="color:#b91c1c;">
                    {{ $alpa }}
                </div>
            </div>
        </div>
        <div class="content-card">
            <div class="section-head">
                <div>
                    <h2>
                        Daftar Kehadiran
                    </h2>
                    <div class="sub">
                        {{ $total }}
                        catatan kehadiran
                    </div>
                </div>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('kehadiran.create') }}" class="btn btn-primary">
                    + Tambah Kehadiran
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
                                Tanggal
                            </th>
                            <th>
                                Status
                            </th>
                            <th>
                                Keterangan
                            </th>
                            @if(auth()->user()->role === 'admin')
                            <th>
                                Aksi
                            </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kehadirans as $item)
                        @php $status=strtolower($item->status??''); @endphp
                        <tr>
                            <td class="cell-main">
                                {{ $item->siswa->nama ?? '-' }}
                            </td>
                            <td>
                                {{ $item->siswa->kelas->nama_kelas ?? '-' }}
                            </td>
                            <td class="cell-muted">
                                {{ $item->tanggal }}
                            </td>
                            <td>
                                <span class="badge-status {{ $status }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                {{ $item->keterangan ?? '-' }}
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('kehadiran.edit',$item->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('kehadiran.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                                Belum ada data kehadiran.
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


