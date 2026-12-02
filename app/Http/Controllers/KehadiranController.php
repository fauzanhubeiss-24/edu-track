<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    public function index()
    {
        $kehadirans = Kehadiran::with('siswa.kelas')->latest()->get();
        return view('kehadiran.index', compact('kehadirans'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        return view('kehadiran.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tanggal' => 'required',
            'status' => 'required',
        ]);

        Kehadiran::create($request->all());
        return redirect('/kehadiran')->with('success', 'Data kehadiran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kehadiran = Kehadiran::findOrFail($id);
        $siswas = Siswa::orderBy('nama')->get();
        return view('kehadiran.edit', compact('kehadiran', 'siswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tanggal' => 'required',
            'status' => 'required',
        ]);

        $kehadiran = Kehadiran::findOrFail($id);
        $kehadiran->update($request->all());
        return redirect('/kehadiran')->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kehadiran = Kehadiran::findOrFail($id);
        $kehadiran->delete();
        return redirect('/kehadiran')->with('success', 'Data kehadiran berhasil dihapus.');
    }
}
