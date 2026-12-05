<?php

namespace App\Http\Controllers;

use App\Models\PembinaanSiswa;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembinaanSiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = PembinaanSiswa::with(['siswa.kelas', 'user']);

        // Pencarian nama siswa / jenis pembinaan
        if ($request->q != '') {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->where('jenis_pembinaan', 'like', '%' . $kata . '%')
                    ->orWhere('status_pembinaan', 'like', '%' . $kata . '%')
                    ->orWhereHas('siswa', function ($q2) use ($kata) {
                        $q2->where('nama', 'like', '%' . $kata . '%');
                    });
            });
        }

        // Filter per kelas
        if ($request->kelas_id != '') {
            $kelasId = $request->kelas_id;
            $query->whereHas('siswa', function ($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        // Sorting
        if ($request->sort == 'nama_az') {
            $query->leftJoin('siswas', 'pembinaan_siswas.siswa_id', '=', 'siswas.id')
                ->select('pembinaan_siswas.*')
                ->orderBy('siswas.nama', 'asc');
        } elseif ($request->sort == 'nama_za') {
            $query->leftJoin('siswas', 'pembinaan_siswas.siswa_id', '=', 'siswas.id')
                ->select('pembinaan_siswas.*')
                ->orderBy('siswas.nama', 'desc');
        } elseif ($request->sort == 'kelas') {
            $query->leftJoin('siswas', 'pembinaan_siswas.siswa_id', '=', 'siswas.id')
                ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->select('pembinaan_siswas.*')
                ->orderBy('kelas.nama_kelas', 'asc')
                ->orderBy('siswas.nama', 'asc');
        } else {
            $query->latest();
        }

        $pembinaans = $query->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('pembinaan.index', compact('pembinaans', 'kelas'));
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
