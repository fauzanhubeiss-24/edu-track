@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')@endpush
@section('content')
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Mata Pelajaran','subtitle'=>'Kelola data mata pelajaran di EduTrack.'])
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <div class="content-card">
            <div class="section-head">
                <h2>
                    Daftar Mata Pelajaran
                </h2>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('mapel.create') }}" class="btn btn-primary">
                    + Tambah Data
                </a>
                @endif
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Nama Mapel
                            </th>
                            <th>
                                Kode Mapel
                            </th>
                            @if(auth()->user()->role === 'admin')
                            <th>
                                Aksi
                            </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mapels as $item)
                        <tr>
                            <td>
                                {{ $item->nama_mapel }}
                            </td>
                            <td>
                                {{ $item->kode_mapel }}
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('mapel.edit',$item->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('mapel.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 3 : 2 }}" class="empty">
                                Belum ada data mata pelajaran.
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


