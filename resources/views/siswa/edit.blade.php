@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Edit Data Siswa', 'subtitle' => 'Perbarui data siswa.'])
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Form Edit Siswa
                </h2>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            <div class="section-body">
                <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="form-grid">
                        <div class="form-group">
                            <label>
                                User Akun
                            </label>
                            <select name="user_id" class="form-control" required>
                                <option value="">
                                    Pilih User
                                </option>
                                @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ old('user_id', $siswa->user_id)==$u->id?'selected':'' }}>
                                    {{ $u->nama }}
                                    ({{ $u->email }})
                                </option>
                                @endforeach
                            </select>
                            @error('user_id')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Kelas
                            </label>
                            <select name="kelas_id" class="form-control" required>
                                <option value="">
                                    Pilih Kelas
                                </option>
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id)==$k->id?'selected':'' }}>
                                    {{ $k->nama_kelas }}
                                    - {{ $k->tingkat }} {{ $k->jurusan }}
                                </option>
                                @endforeach
                            </select>
                            @error('kelas_id')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                NIS
                            </label>
                            <input type="text" name="nis" class="form-control" value="{{ old('nis', $siswa->nis) }}" required>
                            @error('nis')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Nama Siswa
                            </label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $siswa->nama) }}" required>
                            @error('nama')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Jenis Kelamin
                            </label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">
                                    Pilih
                                </option>
                                <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin)=='L'?'selected':'' }}>
                                    Laki-laki
                                </option>
                                <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin)=='P'?'selected':'' }}>
                                    Perempuan
                                </option>
                            </select>
                            @error('jenis_kelamin')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Tanggal Lahir
                            </label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}" required>
                            @error('tanggal_lahir')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Alamat
                            </label>
                            <textarea name="alamat" class="form-control" required>{{ old('alamat', $siswa->alamat) }}</textarea>@error('alamat')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div style="margin-top:20px; display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
