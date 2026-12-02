@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .detail-item {
        padding: 14px 0;
        border-bottom: 1px solid #eef2f7;
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .detail-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 14px;
        color: var(--navy);
        line-height: 1.6;
        white-space: pre-line;
    }

    @media (max-width: 760px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Detail Progres Pembinaan', 'subtitle' => 'Lihat detail progres pembinaan siswa.'])
        <div class="content-card">
            <div class="section-head">
                <h2>Detail Progres Pembinaan</h2>
                <a href="{{ route('progress.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="section-body">
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Siswa</div>
                        <div class="detail-value">{{ $progress->pembinaan->siswa->nama ?? '-' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Kelas</div>
                        <div class="detail-value">{{ $progress->pembinaan->siswa->kelas->nama_kelas ?? '-' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Tanggal Progress</div>
                        <div class="detail-value">{{ $progress->tanggal_progress }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Indikator Sikap</div>
                        <div class="detail-value">{{ $progress->indikator_sikap }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Kondisi Sebelum</div>
                        <div class="detail-value">{{ $progress->kondisi_sebelum }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Kondisi Sesudah</div>
                        <div class="detail-value">{{ $progress->kondisi_sesudah }}</div>
                    </div>
                    <div class="detail-item full">
                        <div class="detail-label">Catatan Progress</div>
                        <div class="detail-value">{{ $progress->catatan_progress }}</div>
                    </div>
                    <div class="detail-item full">
                        <div class="detail-label">Hasil Evaluasi</div>
                        <div class="detail-value">{{ $progress->hasil_evaluasi }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Status Perubahan</div>
                        <div class="detail-value">{{ $progress->status_perubahan }}</div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
