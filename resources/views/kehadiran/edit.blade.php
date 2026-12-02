@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Edit Kehadiran','subtitle'=>'Perbarui data kehadiran.'])
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Form Edit Kehadiran
                </h2>
                <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            <div class="section-body">
                <form action="{{ route('kehadiran.update',$kehadiran->id) }}" method="POST">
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
                                <option value="{{ $s->id }}" {{ old('siswa_id',$kehadiran->siswa_id)==$s->id?'selected':'' }}>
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
                                Tanggal
                            </label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal',$kehadiran->tanggal) }}" required>
                            @error('tanggal')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Status
                            </label>
                            <select name="status" class="form-control" required>
                                <option value="">
                                    Pilih Status
                                </option>
                                @foreach(['Hadir','Sakit','Izin','Alpa'] as $st)
                                <option value="{{ $st }}" {{ old('status',$kehadiran->status)==$st?'selected':'' }}>
                                    {{ $st }}
                                </option>
                                @endforeach
                            </select>
                            @error('status')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Keterangan
                            </label>
                            <textarea name="keterangan" class="form-control">{{ old('keterangan',$kehadiran->keterangan) }}</textarea>@error('keterangan')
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
                        <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
