@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Edit Data Nilai','subtitle'=>'Perbarui data nilai.'])
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Form Edit Nilai
                </h2>
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
            <div class="section-body">
                <form action="{{ route('nilai.update',$nilai->id) }}" method="POST">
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
                                <option value="{{ $s->id }}" {{ old('siswa_id',$nilai->siswa_id)==$s->id?'selected':'' }}>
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
                                Mata Pelajaran
                            </label>
                            <select name="mata_pelajaran_id" class="form-control" required>
                                <option value="">
                                    Pilih Mapel
                                </option>
                                @foreach($mapels as $m)
                                <option value="{{ $m->id }}" {{ old('mata_pelajaran_id',$nilai->mata_pelajaran_id)==$m->id?'selected':'' }}>
                                    {{ $m->nama_mapel }}
                                </option>
                                @endforeach
                            </select>
                            @error('mata_pelajaran_id')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Semester
                            </label>
                            <input type="text" name="semester" class="form-control" value="{{ old('semester',$nilai->semester) }}" required>
                            @error('semester')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Nilai Tugas
                            </label>
                            <input type="number" step="0.01" min="0" max="100" name="nilai_tugas" id="nilai_tugas" class="form-control" value="{{ old('nilai_tugas',$nilai->nilai_tugas) }}" required>
                            @error('nilai_tugas')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Nilai UTS
                            </label>
                            <input type="number" step="0.01" min="0" max="100" name="nilai_uts" id="nilai_uts" class="form-control" value="{{ old('nilai_uts',$nilai->nilai_uts) }}" required>
                            @error('nilai_uts')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Nilai UAS
                            </label>
                            <input type="number" step="0.01" min="0" max="100" name="nilai_uas" id="nilai_uas" class="form-control" value="{{ old('nilai_uas',$nilai->nilai_uas) }}" required>
                            @error('nilai_uas')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>
                                Nilai Akhir
                            </label>
                            <input type="number" step="0.01" min="0" max="100" name="nilai_akhir" id="nilai_akhir" class="form-control" value="{{ old('nilai_akhir',$nilai->nilai_akhir) }}" readonly required>
                            @error('nilai_akhir')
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
                        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
@push('scripts')
<script>
(function () {
    const idNilai = ['nilai_tugas', 'nilai_uts', 'nilai_uas'];
    const nilaiAkhir = document.getElementById('nilai_akhir');

    function hitungNilaiAkhir() {
        const nilai = idNilai.map(function (id) {
            return parseFloat(document.getElementById(id).value);
        });

        if (nilai.some(function (n) { return isNaN(n); })) {
            nilaiAkhir.value = '';
            return;
        }

        nilaiAkhir.value = ((nilai[0] + nilai[1] + nilai[2]) / 3).toFixed(2).replace(/\.?0+$/, '');
    }

    idNilai.forEach(function (id) {
        const input = document.getElementById(id);

        if (input) {
            input.addEventListener('input', hitungNilaiAkhir);
        }
    });

    hitungNilaiAkhir();
})();
</script>
@endpush
