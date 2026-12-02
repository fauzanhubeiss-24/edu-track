@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
@php $indikatorOptions=['Kedisiplinan','Kejujuran','Tanggung Jawab','Sopan Santun','Kerapian','Kepedulian']; $statusOptions=['Membaik','Stabil','Menurun']; @endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Edit Progres Pembinaan','subtitle'=>'Perbarui data progres pembinaan.'])
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Form Edit Progres
                </h2>
                <a href="{{ route('progress.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            <div class="section-body">
                <form action="{{ route('progress.update',$progress->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="form-grid">
                        <div class="form-group full">
                            <label>
                                Pembinaan
                            </label>
                            <select name="pembinaan_id" class="form-control" required>
                                <option value="">
                                    Pilih Pembinaan
                                </option>
                                @foreach($pembinaans as $p)
                                <option value="{{ $p->id }}" {{ old('pembinaan_id',$progress->pembinaan_id)==$p->id?'selected':'' }}>
                                    {{ $p->siswa->nama ?? '-' }}
                                    - {{ $p->jenis_pembinaan }}
                                </option>
                                @endforeach
                            </select>
                            @error('pembinaan_id')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Tanggal Progress
                            </label>
                            <input type="date" name="tanggal_progress" class="form-control" value="{{ old('tanggal_progress',$progress->tanggal_progress) }}" required>
                            @error('tanggal_progress')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Indikator Sikap
                            </label>
                            <select name="indikator_sikap" class="form-control" required>
                                <option value="">
                                    Pilih Indikator
                                </option>
                                @foreach($indikatorOptions as $opt)
                                <option value="{{ $opt }}" {{ old('indikator_sikap',$progress->indikator_sikap)===$opt?'selected':'' }}>
                                    {{ $opt }}
                                </option>
                                @endforeach
                            </select>
                            @error('indikator_sikap')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Status Perubahan
                            </label>
                            <select name="status_perubahan" class="form-control" required>
                                <option value="">
                                    Pilih Status
                                </option>
                                @foreach($statusOptions as $opt)
                                <option value="{{ $opt }}" {{ old('status_perubahan',$progress->status_perubahan)===$opt?'selected':'' }}>
                                    {{ $opt }}
                                </option>
                                @endforeach
                            </select>
                            @error('status_perubahan')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Kondisi Sebelum
                            </label>
                            <textarea name="kondisi_sebelum" class="form-control" required>{{ old('kondisi_sebelum',$progress->kondisi_sebelum) }}</textarea>@error('kondisi_sebelum')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Kondisi Sesudah
                            </label>
                            <textarea name="kondisi_sesudah" class="form-control" required>{{ old('kondisi_sesudah',$progress->kondisi_sesudah) }}</textarea>@error('kondisi_sesudah')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Catatan Progress
                            </label>
                            <textarea name="catatan_progress" class="form-control" required>{{ old('catatan_progress',$progress->catatan_progress) }}</textarea>@error('catatan_progress')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label>
                                Hasil Evaluasi
                            </label>
                            <textarea name="hasil_evaluasi" class="form-control" required>{{ old('hasil_evaluasi',$progress->hasil_evaluasi) }}</textarea>@error('hasil_evaluasi')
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
                        <a href="{{ route('progress.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
