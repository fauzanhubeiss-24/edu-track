<?php

namespace App\Http\Controllers;

use App\Models\PembinaanSiswa;
use App\Models\ProgressPembinaan;
use Illuminate\Http\Request;

class ProgressPembinaanController extends Controller
{
    public function index()
    {
        $progresses = ProgressPembinaan::with('pembinaan.siswa.kelas')->latest()->get();
        return view('progress-pembinaan.index', compact('progresses'));
    }

    public function show($id)
    {
        $progress = ProgressPembinaan::with('pembinaan.siswa.kelas')->findOrFail($id);
        return view('progress-pembinaan.show', compact('progress'));
    }

    public function create()
    {
        $pembinaans = PembinaanSiswa::with('siswa')->latest()->get();
        return view('progress-pembinaan.create', compact('pembinaans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pembinaan_id' => 'required',
            'tanggal_progress' => 'required',
            'indikator_sikap' => 'required',
            'kondisi_sebelum' => 'required',
            'kondisi_sesudah' => 'required',
            'catatan_progress' => 'required',
            'hasil_evaluasi' => 'required',
            'status_perubahan' => 'required',
        ]);

        ProgressPembinaan::create($request->all());
        return redirect('/progres-pembinaan')->with('success', 'Progres pembinaan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $progress = ProgressPembinaan::findOrFail($id);
        $pembinaans = PembinaanSiswa::with('siswa')->latest()->get();
        return view('progress-pembinaan.edit', compact('progress', 'pembinaans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pembinaan_id' => 'required',
            'tanggal_progress' => 'required',
            'indikator_sikap' => 'required',
            'kondisi_sebelum' => 'required',
            'kondisi_sesudah' => 'required',
            'catatan_progress' => 'required',
            'hasil_evaluasi' => 'required',
            'status_perubahan' => 'required',
        ]);

        $progress = ProgressPembinaan::findOrFail($id);
        $progress->update($request->all());
        return redirect('/progres-pembinaan')->with('success', 'Progres pembinaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $progress = ProgressPembinaan::findOrFail($id);
        $progress->delete();
        return redirect('/progres-pembinaan')->with('success', 'Progres pembinaan berhasil dihapus.');
    }
}
