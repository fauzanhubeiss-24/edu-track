<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with(['siswa.kelas', 'user'])->latest()->get();
        return view('laporan.index', compact('laporans'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        return view('laporan.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'judul' => 'required',
            'isi_laporan' => 'required',
            'tanggal_laporan' => 'required',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        Laporan::create($data);
        return redirect('/laporan')->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);
        $siswas = Siswa::orderBy('nama')->get();
        return view('laporan.edit', compact('laporan', 'siswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'judul' => 'required',
            'isi_laporan' => 'required',
            'tanggal_laporan' => 'required',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update($request->all());
        return redirect('/laporan')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->delete();
        return redirect('/laporan')->with('success', 'Laporan berhasil dihapus.');
    }

    public function exportPdf($id)
    {
        $laporan = Laporan::with(['siswa.kelas', 'user'])->findOrFail($id);
        $pdf = Pdf::loadView('laporan.pdf', compact('laporan'));
        return $pdf->download('laporan-' . $laporan->id . '.pdf');
    }
}
