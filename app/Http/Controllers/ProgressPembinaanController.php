<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\PembinaanSiswa;
use App\Models\ProgressPembinaan;
use Illuminate\Http\Request;

class ProgressPembinaanController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgressPembinaan::with('pembinaan.siswa.kelas');

        // Pencarian nama siswa / indikator / status
        if ($request->q != '') {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->where('indikator_sikap', 'like', '%' . $kata . '%')
                    ->orWhere('status_perubahan', 'like', '%' . $kata . '%')
                    ->orWhereHas('pembinaan.siswa', function ($q2) use ($kata) {
                        $q2->where('nama', 'like', '%' . $kata . '%');
                    });
            });
        }

        // Filter per kelas
        if ($request->kelas_id != '') {
            $kelasId = $request->kelas_id;
            $query->whereHas('pembinaan.siswa', function ($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        // Sorting
        if ($request->sort == 'nama_az') {
            $query->leftJoin('pembinaan_siswas', 'progress_pembinaans.pembinaan_id', '=', 'pembinaan_siswas.id')
                ->leftJoin('siswas', 'pembinaan_siswas.siswa_id', '=', 'siswas.id')
                ->select('progress_pembinaans.*')
                ->orderBy('siswas.nama', 'asc');
        } elseif ($request->sort == 'nama_za') {
            $query->leftJoin('pembinaan_siswas', 'progress_pembinaans.pembinaan_id', '=', 'pembinaan_siswas.id')
                ->leftJoin('siswas', 'pembinaan_siswas.siswa_id', '=', 'siswas.id')
                ->select('progress_pembinaans.*')
                ->orderBy('siswas.nama', 'desc');
        } elseif ($request->sort == 'kelas') {
            $query->leftJoin('pembinaan_siswas', 'progress_pembinaans.pembinaan_id', '=', 'pembinaan_siswas.id')
                ->leftJoin('siswas', 'pembinaan_siswas.siswa_id', '=', 'siswas.id')
                ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->select('progress_pembinaans.*')
                ->orderBy('kelas.nama_kelas', 'asc')
                ->orderBy('siswas.nama', 'asc');
        } else {
            $query->latest();
        }

        $progresses = $query->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('progress-pembinaan.index', compact('progresses', 'kelas'));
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
