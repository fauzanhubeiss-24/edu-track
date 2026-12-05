@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Tambah Data Siswa', 'subtitle' => 'Pilih kelas sekali, lalu isi data beberapa siswa.'])
        <div class="content-card">
            <div class="section-head">
                <h2>Form Data Siswa</h2>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="section-body">
                @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom:16px; background:#fff1f2; color:#b91c1c; padding:12px 14px; border-radius:10px;">
                    <strong>Periksa kembali data siswa:</strong>
                    <ul style="margin:6px 0 0; padding-left:18px;">
                        @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('siswa.store') }}" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group full">
                            <label>Kelas</label>
                            <select name="kelas_id" class="form-control" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id')==$k->id?'selected':'' }}>
                                    {{ $k->nama_kelas }} - {{ $k->tingkat }} {{ $k->jurusan }}
                                </option>
                                @endforeach
                            </select>
                            @error('kelas_id')<div class="error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div style="margin-top:20px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
                        <div>
                            <strong style="color:var(--navy);">Daftar Siswa</strong>
                            <div style="font-size:12px; color:var(--muted); margin-top:4px;">Setiap baris akan dibuatkan akun siswa otomatis dengan password sementara acak.</div>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" id="btnTambahBaris">+ Tambah Baris</button>
                    </div>

                    <div class="table-wrap">
                        <table id="tabelSiswa">
                            <thead>
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Email Akun</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $oldSiswas = old('siswas', [
                                        ['nis'=>'','nama'=>'','email'=>'','jenis_kelamin'=>'','tanggal_lahir'=>'','alamat'=>'']
                                    ]);
                                @endphp
                                @foreach($oldSiswas as $i => $row)
                                <tr>
                                    <td><input type="text" name="siswas[{{ $i }}][nis]" class="form-control" value="{{ $row['nis'] ?? '' }}" required></td>
                                    <td><input type="text" name="siswas[{{ $i }}][nama]" class="form-control" value="{{ $row['nama'] ?? '' }}" required></td>
                                    <td><input type="email" name="siswas[{{ $i }}][email]" class="form-control" value="{{ $row['email'] ?? '' }}" required></td>
                                    <td>
                                        <select name="siswas[{{ $i }}][jenis_kelamin]" class="form-control" required>
                                            <option value="">Pilih</option>
                                            <option value="L" {{ ($row['jenis_kelamin'] ?? '')=='L'?'selected':'' }}>Laki-laki</option>
                                            <option value="P" {{ ($row['jenis_kelamin'] ?? '')=='P'?'selected':'' }}>Perempuan</option>
                                        </select>
                                    </td>
                                    <td><input type="date" name="siswas[{{ $i }}][tanggal_lahir]" class="form-control" value="{{ $row['tanggal_lahir'] ?? '' }}" required></td>
                                    <td><input type="text" name="siswas[{{ $i }}][alamat]" class="form-control" value="{{ $row['alamat'] ?? '' }}" required></td>
                                    <td><button type="button" class="btn btn-danger btn-sm btn-hapus-baris">Hapus</button></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top:20px; display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">Simpan Semua</button>
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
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
    const tabel = document.getElementById('tabelSiswa').getElementsByTagName('tbody')[0];
    const btnTambah = document.getElementById('btnTambahBaris');
    let indexBaris = {{ count($oldSiswas) }};

    function buatBaris(index) {
        return '<tr>' +
            '<td><input type="text" name="siswas[' + index + '][nis]" class="form-control" required></td>' +
            '<td><input type="text" name="siswas[' + index + '][nama]" class="form-control" required></td>' +
            '<td><input type="email" name="siswas[' + index + '][email]" class="form-control" required></td>' +
            '<td><select name="siswas[' + index + '][jenis_kelamin]" class="form-control" required><option value="">Pilih</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></td>' +
            '<td><input type="date" name="siswas[' + index + '][tanggal_lahir]" class="form-control" required></td>' +
            '<td><input type="text" name="siswas[' + index + '][alamat]" class="form-control" required></td>' +
            '<td><button type="button" class="btn btn-danger btn-sm btn-hapus-baris">Hapus</button></td>' +
        '</tr>';
    }

    btnTambah.addEventListener('click', function () {
        tabel.insertAdjacentHTML('beforeend', buatBaris(indexBaris));
        indexBaris++;
    });

    tabel.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-hapus-baris')) {
            const baris = tabel.querySelectorAll('tr');
            if (baris.length === 1) {
                alert('Minimal harus ada satu baris siswa.');
                return;
            }
            e.target.closest('tr').remove();
        }
    });
})();
</script>
@endpush
