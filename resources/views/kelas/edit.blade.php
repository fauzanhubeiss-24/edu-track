@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Edit Data Kelas', 'subtitle' => 'Perbarui data kelas.'])
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Form Edit Kelas
                </h2>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            <div class="section-body">
                <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-grid">
                        <div class="form-group">
                            <label>
                                Nama Kelas
                            </label>
                            <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                            @error('nama_kelas')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Tingkat
                            </label>
                            <input type="text" name="tingkat" class="form-control" value="{{ old('tingkat', $kelas->tingkat) }}" required>
                            @error('tingkat')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Jurusan
                            </label>
                            <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $kelas->jurusan) }}" required>
                            @error('jurusan')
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
                        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
