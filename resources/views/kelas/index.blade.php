@extends('layouts.app')
@push('styles')
@include('partials.dashboard-style')
@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar', ['title' => 'Data Kelas', 'subtitle' => 'Kelola data kelas, tingkat, dan jurusan.'])
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Daftar Kelas
                </h2>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('kelas.create') }}" class="btn btn-primary">
                    + Tambah Kelas
                </a>
                @endif
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Nama Kelas
                            </th>
                            <th>
                                Tingkat
                            </th>
                            <th>
                                Jurusan
                            </th>
                            <th>
                                Jumlah Siswa
                            </th>
                            @if(auth()->user()->role === 'admin')
                            <th>
                                Aksi
                            </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelases as $item)
                        <tr>
                            <td>
                                {{ $item->nama_kelas }}
                            </td>
                            <td>
                                {{ $item->tingkat }}
                            </td>
                            <td>
                                {{ $item->jurusan }}
                            </td>
                            <td>
                                {{ $item->siswa_count }}
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('kelas.edit', $item->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('kelas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="empty">
                                Belum ada data kelas.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection


