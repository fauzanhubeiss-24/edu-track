@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Input Kehadiran Kelas','subtitle'=>'Pilih kelas dan tanggal, lalu isi kehadiran seluruh siswa.'])
        <div class="content-card">
            <div class="section-head">
                <h2>Form Kehadiran Kelas</h2>
                <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="section-body">
                <form action="{{ route('kehadiran.create') }}" method="GET" style="margin-bottom:20px;">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Kelas</label>
                            <select name="kelas_id" class="form-control" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ (string)$kelasId === (string)$k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} - {{ $k->tingkat }} {{ $k->jurusan }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" required>
                        </div>
                    </div>
                    <div style="margin-top:14px; display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">Tampilkan Siswa</button>
                    </div>
                </form>

                @if($kelasId && $tanggal)
                <form action="{{ route('kehadiran.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                    @if($siswas->isEmpty())
                    <div class="empty">Tidak ada siswa di kelas ini.</div>
                    @else
                    <div class="alert alert-success" style="margin-bottom:14px;">
                        Status default adalah <strong>Hadir</strong>. Jika tanggal ini sudah pernah diisi, data akan diperbarui tanpa duplikat.
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswas as $siswa)
                                @php
                                    $dataLama = $kehadiranLama->get($siswa->id);
                                    $statusLama = $dataLama->status ?? 'Hadir';
                                    $ketLama = $dataLama->keterangan ?? '';
                                @endphp
                                <tr>
                                    <td class="cell-main">{{ $siswa->nama }}</td>
                                    <td class="cell-muted">{{ $siswa->nis }}</td>
                                    <td>
                                        <select name="kehadiran[{{ $siswa->id }}][status]" class="form-control">
                                            @foreach(['Hadir','Sakit','Izin','Alpa'] as $st)
                                            <option value="{{ $st }}" {{ $statusLama == $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="kehadiran[{{ $siswa->id }}][keterangan]" class="form-control" value="{{ $ketLama }}" placeholder="Opsional">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top:20px;display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary">Simpan Kehadiran</button>
                        <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                    @endif
                </form>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
