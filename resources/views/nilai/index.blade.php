@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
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
        line-height:1;
        letter-spacing:-.03em
    }
    .section-head .sub {
        font-size:13px;
        color:var(--muted);
        margin-top:4px;
        font-weight:500
    }
    .score {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-width:52px;
        padding:6px 12px;
        border-radius:10px;
        font-weight:800;
        font-size:13px
    }
    .score.good {
        background:#ecfdf3;
        color:#15803d
    }
    .score.mid {
        background:#fff7ed;
        color:#c2410c
    }
    .score.low {
        background:#fef2f2;
        color:#b91c1c
    }
    @media(max-width:760px) {
        .page-stats {
            grid-template-columns:1fr
        }
    }
</style>
@endpush
@section('content')
@php $total=$nilais->count(); $avg=$nilais->avg('nilai_akhir'); $lulus=$nilais->filter(fn($n)=>is_numeric($n->nilai_akhir)&&(float)$n->nilai_akhir>=75)->count(); @endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Data Nilai','subtitle'=>'Pantau nilai akademik siswa.'])
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <div class="page-stats">
            <div class="mini-stat">
                <div class="label">
                    Total Nilai
                </div>
                <div class="value">
                    {{ $total }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Rata-rata
                </div>
                <div class="value">
                    {{ $avg ? number_format($avg,1) : '-' }}
                </div>
            </div>
            <div class="mini-stat">
                <div class="label">
                    Nilai ? 75
                </div>
                <div class="value">
                    {{ $lulus }}
                </div>
            </div>
        </div>
        <div class="content-card">
            <div class="section-head">
                <div>
                    <h2>
                        Daftar Nilai
                    </h2>
                    <div class="sub">
                        {{ $total }}
                        data nilai tercatat
                    </div>
                </div>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('nilai.create') }}" class="btn btn-primary">
                    + Tambah Nilai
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
                                Mata Pelajaran
                            </th>
                            <th>
                                Semester
                            </th>
                            <th>
                                Tugas
                            </th>
                            <th>
                                UTS
                            </th>
                            <th>
                                UAS
                            </th>
                            <th>
                                Nilai Akhir
                            </th>
                            @if(auth()->user()->role === 'admin')
                            <th>
                                Aksi
                            </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nilais as $item)
                        @php $n=$item->nilai_akhir; $scoreClass=is_numeric($n)?((float)$n>=85?'good':((float)$n>=75?'mid':'low')):'mid'; @endphp
                        <tr>
                            <td class="cell-main">
                                {{ $item->siswa->nama ?? '-' }}
                            </td>
                            <td>
                                {{ $item->siswa->kelas->nama_kelas ?? '-' }}
                            </td>
                            <td>
                                {{ $item->mataPelajaran->nama_mapel ?? '-' }}
                            </td>
                            <td class="cell-muted">
                                {{ $item->semester }}
                            </td>
                            <td>
                                {{ $item->nilai_tugas }}
                            </td>
                            <td>
                                {{ $item->nilai_uts }}
                            </td>
                            <td>
                                {{ $item->nilai_uas }}
                            </td>
                            <td>
                                <span class="score {{ $scoreClass }}">
                                    {{ $n }}
                                </span>
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('nilai.edit',$item->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('nilai.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                            <td colspan="9" class="empty">
                                Belum ada data nilai.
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


