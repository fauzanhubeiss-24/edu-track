@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Edit Pembinaan Siswa','subtitle'=>'Perbarui data pembinaan.'])
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Form Edit Pembinaan
                </h2>
                <a href="{{ route('pembinaan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            <div class="section-body">
                <form action="{{ route('pembinaan.update',$pembinaan->id) }}" method="POST">
                    @csrf @method('PUT')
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
                                <option value="{{ $s->id }}" {{ old('siswa_id',$pembinaan->siswa_id)==$s->id?'selected':'' }}>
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
                                Tanggal Mulai
                            </label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai',$pembinaan->tanggal_mulai) }}" required>
                            @error('tanggal_mulai')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Jenis Pembinaan
                            </label>
                            <select name="jenis_pembinaan" class="form-control" required>
                                <option value="">
                                    Pilih Jenis Pembinaan
                                </option>
                                @foreach(['Akademik','Kedisiplinan','Sosial','Kehadiran','Lainnya'] as $jp)
                                <option value="{{ $jp }}" {{ old('jenis_pembinaan',$pembinaan->jenis_pembinaan)==$jp?'selected':'' }}>
                                    {{ $jp }}
                                </option>
                                @endforeach
                            </select>
                            @error('jenis_pembinaan')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Status Pembinaan
                            </label>
                            <select name="status_pembinaan" class="form-control" required>
                                <option value="">
                                    Pilih Status
                                </option>
                                @foreach(['Berlangsung','Selesai','Ditunda'] as $st)
                                <option value="{{ $st }}" {{ old('status_pembinaan',$pembinaan->status_pembinaan)==$st?'selected':'' }}>
                                    {{ $st }}
                                </option>
                                @endforeach
                            </select>
                            @error('status_pembinaan')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Masalah Awal
                            </label>
                            <textarea name="masalah_awal" class="form-control" required>{{ old('masalah_awal',$pembinaan->masalah_awal) }}</textarea>@error('masalah_awal')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Tujuan Pembinaan
                            </label>
                            <textarea name="tujuan_pembinaan" class="form-control" required>{{ old('tujuan_pembinaan',$pembinaan->tujuan_pembinaan) }}</textarea>@error('tujuan_pembinaan')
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
                        <a href="{{ route('pembinaan.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
