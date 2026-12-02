@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
<style>
    .page-stats {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:14px;
        margin-bottom:20px;
    }
    .mini-stat {
        background:var(--card);
        border:1px solid rgba(255,255,255,.72);
        border-radius:16px;
        padding:18px 20px;
        box-shadow:var(--shadow);
    }
    .mini-stat .label {
        font-size:12px;
        font-weight:700;
        letter-spacing:.04em;
        text-transform:uppercase;
        color:var(--muted);
        margin-bottom:8px;
    }
    .mini-stat .value {
        font-size:28px;
        font-weight:800;
        color:var(--navy);
        line-height:1;
        letter-spacing:-.03em;
    }
    .section-head .sub {
        font-size:13px;
        color:var(--muted);
        margin-top:4px;
        font-weight:500;
    }
    .student-name {
        display:flex;
        align-items:center;
        gap:12px;
    }
    .student-avatar {
        width:36px;
        height:36px;
        border-radius:11px;
        background:linear-gradient(135deg,#fff1e0,#ffd8ae);
        color:#d96808;
        display:grid;
        place-items:center;
        font-size:13px;
        font-weight:800;
        flex-shrink:0;
    }
    @media (max-width:760px) {
        .page-stats {
            grid-template-columns:1fr;
        }
    }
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
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <div class="page-stats">
            <div class="mini-stat">
                <div class="label">
                    Total Siswa
                </div>
                <div class="value">
                    {{ $total }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Laki-laki
                </div>
                <div class="value">
                    {{ $laki }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Perempuan
                </div>
                <div class="value">
                    {{ $perempuan }}
                </div>
            </div>
        </div>
        <div class="content-card table-card">
            <div class="section-head">
                <div>
                    <h2>
                        Daftar Siswa
                    </h2>
                    <div class="sub">
                        {{ $total }}
                        siswa terdaftar
                    </div>
                </div>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('siswa.create') }}" class="btn btn-primary">
                    + Tambah Siswa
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
                                NIS
                            </th>
                            <th>
                                Kelas
                            </th>
                            <th>
                                Tingkat
                            </th>
                            <th>
                                Jurusan
                            </th>
                            <th>
                                Jenis Kelamin
                            </th>
                            @if(auth()->user()->role === 'admin')
                            <th>
                                Aksi
                            </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $item)
                        <tr>
                            <td>
                                <div class="student-name">
                                    <div class="student-avatar">
                                        {{ strtoupper(substr($item->nama ?? 'S', 0, 1)) }}
                                    </div>
                                    <span class="cell-main">
                                        {{ $item->nama }}
                                    </span>
                                </div>
                            </td>
                            <td class="cell-muted">
                                {{ $item->nis }}
                            </td>
                            <td>
                                {{ $item->kelas->nama_kelas ?? '-' }}
                            </td>
                            <td>
                                {{ $item->kelas->tingkat ?? '-' }}
                            </td>
                            <td>
                                {{ $item->kelas->jurusan ?? '-' }}
                            </td>
                            <td>
                                <span class="badge-status {{ $item->jenis_kelamin == 'L' ? 'info' : 'warning' }}">
                                    {{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada data siswa.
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


