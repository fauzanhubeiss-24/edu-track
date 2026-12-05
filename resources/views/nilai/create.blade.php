@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Input Nilai Kelas','subtitle'=>'Pilih kelas, mapel, semester, dan jenis penilaian.'])
        <div class="content-card">
            <div class="section-head">
                <h2>Form Input Nilai</h2>
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="section-body">
                <form action="{{ route('nilai.create') }}" method="GET" style="margin-bottom:20px;">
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
                            <label>Mata Pelajaran</label>
                            <select name="mata_pelajaran_id" class="form-control" required>
                                <option value="">Pilih Mapel</option>
                                @foreach($mapels as $m)
                                <option value="{{ $m->id }}" {{ (string)$mapelId === (string)$m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Semester</label>
                            <input type="text" name="semester" class="form-control" value="{{ $semester }}" placeholder="Contoh: Ganjil 2026" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Penilaian</label>
                            <select name="jenis_penilaian" class="form-control" required>
                                <option value="">Pilih Jenis</option>
                                <option value="tugas" {{ $jenis=='tugas'?'selected':'' }}>Tugas</option>
                                <option value="uts" {{ $jenis=='uts'?'selected':'' }}>UTS</option>
                                <option value="uas" {{ $jenis=='uas'?'selected':'' }}>UAS</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-top:14px; display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">Tampilkan Siswa</button>
                    </div>
                </form>

                @if($kelasId && $mapelId && $semester && $jenis)
                <form action="{{ route('nilai.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                    <input type="hidden" name="mata_pelajaran_id" value="{{ $mapelId }}">
                    <input type="hidden" name="semester" value="{{ $semester }}">
                    <input type="hidden" name="jenis_penilaian" value="{{ $jenis }}">

                    @if($siswas->isEmpty())
                    <div class="empty">Tidak ada siswa di kelas ini.</div>
                    @else
                    <div class="alert alert-success" style="margin-bottom:14px;">
                        Isi hanya nilai <strong>{{ strtoupper($jenis) }}</strong>. Nilai yang dikosongkan tidak dianggap 0 dan tidak akan menimpa komponen lain.
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Tugas</th>
                                    <th>UTS</th>
                                    <th>UAS</th>
                                    <th>Input {{ strtoupper($jenis) }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswas as $siswa)
                                @php
                                    $lama = $nilaiLama->get($siswa->id);
                                    $nilaiKolom = $lama ? $lama->{'nilai_'.$jenis} : null;
                                @endphp
                                <tr>
                                    <td class="cell-main">{{ $siswa->nama }}</td>
                                    <td class="cell-muted">{{ $siswa->nis }}</td>
                                    <td>{{ $lama && $lama->nilai_tugas !== null ? $lama->nilai_tugas : '-' }}</td>
                                    <td>{{ $lama && $lama->nilai_uts !== null ? $lama->nilai_uts : '-' }}</td>
                                    <td>{{ $lama && $lama->nilai_uas !== null ? $lama->nilai_uas : '-' }}</td>
                                    <td>
                                        <input type="number" step="0.01" min="0" max="100" name="nilai[{{ $siswa->id }}]" class="form-control" value="{{ $nilaiKolom !== null ? $nilaiKolom : '' }}" placeholder="Kosongkan jika belum ada">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top:20px;display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                    @endif
                </form>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
