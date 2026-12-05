@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')
<style>
.import-steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:20px}
.import-step{background:var(--card);border:1px solid rgba(255,255,255,.72);border-radius:14px;padding:14px 16px;box-shadow:var(--shadow)}
.import-step .num{width:28px;height:28px;border-radius:8px;background:var(--orange-soft);color:var(--orange);display:grid;place-items:center;font-weight:800;font-size:13px;margin-bottom:8px}
.import-step .title{font-size:13px;font-weight:700;color:var(--navy)}
.import-step .desc{font-size:12px;color:var(--muted);margin-top:2px}
.preview-table input,.preview-table select{width:100%;min-width:110px;padding:8px 10px;border:1px solid #dfe7f0;border-radius:8px;font:inherit;font-size:12px;background:#fbfdff}
.preview-table input:focus,.preview-table select:focus{outline:none;border-color:rgba(245,130,22,.55);box-shadow:0 0 0 3px rgba(245,130,22,.1);background:#fff}
.row-error td{background:#fff7f7}
.row-error-msg{font-size:11px;color:#dc3545;margin-top:4px;line-height:1.4}
.file-info{font-size:12px;color:var(--muted);margin-top:8px;line-height:1.6}
@media(max-width:760px){.import-steps{grid-template-columns:1fr}}
</style>
@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Import Data Siswa', 'subtitle' => 'Unggah file daftar siswa, periksa preview, lalu import sekaligus.'])
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert" style="background:#fff1f2;color:#b91c1c;border:1px solid #fecdd3;">{{ session('error') }}</div>@endif
        @if($errors->any() && !$importErrors)
        <div class="alert" style="background:#fff1f2;color:#b91c1c;border:1px solid #fecdd3;">
            <ul style="margin:0;padding-left:18px;">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
        @endif

        <div class="import-steps">
            <div class="import-step"><div class="num">1</div><div class="title">Pilih Kelas & File</div><div class="desc">Upload Excel, CSV, atau Word DOCX.</div></div>
            <div class="import-step"><div class="num">2</div><div class="title">Periksa Preview</div><div class="desc">Edit data yang belum sesuai.</div></div>
            <div class="import-step"><div class="num">3</div><div class="title">Import Semua</div><div class="desc">Simpan ke Data Siswa & buat akun.</div></div>
        </div>

        <div class="content-card" style="margin-bottom:20px;">
            <div class="section-head">
                <h2>Upload File</h2>
                <a href="{{ route('siswa.import.template') }}" class="btn btn-secondary">Download Template Excel</a>
            </div>
            <div class="section-body">
                <form action="{{ route('siswa.import.preview') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Kelas Tujuan</label>
                            <select name="kelas_id" class="form-control" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ (string)$kelasId === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }} - {{ $k->tingkat }} {{ $k->jurusan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>File Daftar Siswa</label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv,.docx" required>
                            <div class="file-info">Format: .xlsx, .xls, .csv, .docx. Maks 5MB. PDF/.doc lama tidak didukung.</div>
                        </div>
                    </div>
                    <div style="margin-top:16px;display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary">Baca File & Preview</button>
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>

        @if(count($previewRows) > 0)
        <div class="content-card">
            <div class="section-head">
                <div>
                    <h2>Preview Data Siswa</h2>
                    <div class="sub" style="font-size:13px;color:var(--muted);margin-top:4px;font-weight:500;">{{ count($previewRows) }} baris ditemukan. Periksa dan edit jika perlu.</div>
                </div>
            </div>
            <div class="section-body" style="padding-top:16px;">
                @if(count($importErrors) > 0)
                <div class="alert" style="background:#fff1f2;color:#b91c1c;border:1px solid #fecdd3;margin-bottom:16px;">
                    Ada {{ count($importErrors) }} baris dengan kesalahan. Perbaiki data lalu klik Import Semua lagi. Data tidak disimpan sebelum semua valid.
                </div>
                @endif
                <form action="{{ route('siswa.import.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                    <div class="table-wrap preview-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Email</th>
                                    <th>JK</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($previewRows as $i => $row)
                                @php $hasErr = isset($importErrors[$i]); @endphp
                                <tr class="{{ $hasErr ? 'row-error' : '' }}">
                                    <td>{{ $i + 1 }}
                                        @if($hasErr)
                                        <div class="row-error-msg">@foreach($importErrors[$i] as $e)<div>• {{ $e }}</div>@endforeach</div>
                                        @endif
                                    </td>
                                    <td><input type="text" name="rows[{{ $i }}][nis]" value="{{ old('rows.'.$i.'.nis', $row['nis'] ?? '') }}"></td>
                                    <td><input type="text" name="rows[{{ $i }}][nama]" value="{{ old('rows.'.$i.'.nama', $row['nama'] ?? '') }}"></td>
                                    <td><input type="email" name="rows[{{ $i }}][email]" value="{{ old('rows.'.$i.'.email', $row['email'] ?? '') }}"></td>
                                    <td>
                                        @php $jkVal = old('rows.'.$i.'.jenis_kelamin', $row['jenis_kelamin'] ?? ''); @endphp
                                        <select name="rows[{{ $i }}][jenis_kelamin]">
                                            <option value="">-</option>
                                            <option value="L" {{ $jkVal=='L'?'selected':'' }}>L</option>
                                            <option value="P" {{ $jkVal=='P'?'selected':'' }}>P</option>
                                        </select>
                                    </td>
                                    <td><input type="date" name="rows[{{ $i }}][tanggal_lahir]" value="{{ old('rows.'.$i.'.tanggal_lahir', $row['tanggal_lahir'] ?? '') }}"></td>
                                    <td><input type="text" name="rows[{{ $i }}][alamat]" value="{{ old('rows.'.$i.'.alamat', $row['alamat'] ?? '') }}"></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top:20px;display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary">Import Semua</button>
                        <a href="{{ route('siswa.import.form') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </main>
</div>
@endsection
