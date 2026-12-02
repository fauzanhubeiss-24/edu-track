@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Edit Mata Pelajaran','subtitle'=>'Perbarui data mata pelajaran.'])
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Form Edit Mata Pelajaran
                </h2>
                <a href="{{ route('mapel.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            <div class="section-body">
                <form action="{{ route('mapel.update',$mapel->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="form-grid">
                        <div class="form-group full">
                            <label>
                                Nama Mata Pelajaran
                            </label>
                            <input type="text" name="nama_mapel" class="form-control" value="{{ old('nama_mapel',$mapel->nama_mapel) }}" required>
                            @error('nama_mapel')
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
                        <a href="{{ route('mapel.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
