@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Edit Laporan','subtitle'=>'Perbarui data laporan.'])
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Form Edit Laporan
                </h2>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            <div class="section-body">
                <form action="{{ route('laporan.update',$laporan->id) }}" method="POST">
                    @csrf 
                    @method('PUT')
                    <div class="form-grid">
                        <div class="form-group">
                            <label>
                                Siswa
                            </label>
                            <select name="siswa_id" class="form-control" required>
                                <option value="">
                                    Pilih Siswa
                                </option>
                                @foreach($siswas as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id',$laporan->siswa_id)==$s->id?'selected':'' }}>
                                    {{ $s->nama }}
                                </option>
                                @endforeach
                            </select>
                            @error('siswa_id')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Tanggal Laporan
                            </label>
                            <input type="date" name="tanggal_laporan" class="form-control" value="{{ old('tanggal_laporan',$laporan->tanggal_laporan) }}" required>
                            @error('tanggal_laporan')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Judul Laporan
                            </label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul',$laporan->judul) }}" required>
                            @error('judul')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Isi Laporan
                            </label>
                            <textarea name="isi_laporan" class="form-control" required>{{ old('isi_laporan',$laporan->isi_laporan) }}</textarea>@error('isi_laporan')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div style="margin-top:20px;display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
