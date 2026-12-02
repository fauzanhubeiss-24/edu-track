<?php

namespace App\Http\Controllers;

use App\Models\PembinaanSiswa;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembinaanSiswaController extends Controller
{
    public function index()
    {
        $pembinaans = PembinaanSiswa::with(['siswa.kelas', 'user'])->latest()->get();
        return view('pembinaan.index', compact('pembinaans'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        return view('pembinaan.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tanggal_mulai' => 'required',
            'jenis_pembinaan' => 'required',
            'masalah_awal' => 'required',
            'tujuan_pembinaan' => 'required',
            'status_pembinaan' => 'required',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        PembinaanSiswa::create($data);
        return redirect('/pembinaan')->with('success', 'Pembinaan siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pembinaan = PembinaanSiswa::findOrFail($id);
        $siswas = Siswa::orderBy('nama')->get();
        return view('pembinaan.edit', compact('pembinaan', 'siswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tanggal_mulai' => 'required',
            'jenis_pembinaan' => 'required',
            'masalah_awal' => 'required',
            'tujuan_pembinaan' => 'required',
            'status_pembinaan' => 'required',
        ]);

        $pembinaan = PembinaanSiswa::findOrFail($id);
        $pembinaan->update($request->all());
        return redirect('/pembinaan')->with('success', 'Pembinaan siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pembinaan = PembinaanSiswa::findOrFail($id);
        $pembinaan->delete();
        return redirect('/pembinaan')->with('success', 'Pembinaan siswa berhasil dihapus.');
    }
}
