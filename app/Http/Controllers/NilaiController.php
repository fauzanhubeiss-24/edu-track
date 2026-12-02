<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['siswa.kelas', 'mataPelajaran'])->latest()->get();
        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();
        return view('nilai.create', compact('siswas', 'mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required',
            'mata_pelajaran_id' => 'required',
            'semester' => 'required',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        $validated['nilai_akhir'] = round(($validated['nilai_tugas'] + $validated['nilai_uts'] + $validated['nilai_uas']) / 3, 2);

        Nilai::create($validated);
        return redirect('/nilai')->with('success', 'Data nilai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        $siswas = Siswa::orderBy('nama')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();
        return view('nilai.edit', compact('nilai', 'siswas', 'mapels'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'siswa_id' => 'required',
            'mata_pelajaran_id' => 'required',
            'semester' => 'required',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        $validated['nilai_akhir'] = round(($validated['nilai_tugas'] + $validated['nilai_uts'] + $validated['nilai_uas']) / 3, 2);

        $nilai = Nilai::findOrFail($id);
        $nilai->update($validated);
        return redirect('/nilai')->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();
        return redirect('/nilai')->with('success', 'Data nilai berhasil dihapus.');
    }
}
