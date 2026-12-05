<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapels = MataPelajaran::latest()->get();
        return view('mata-pelajaran.index', compact('mapels'));
    }

    public function create()
    {
        return view('mata-pelajaran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:255',
        ]);

        $validated['kode_mapel'] = $this->generateKode($validated['nama_mapel']);

        MataPelajaran::create($validated);
        return redirect('/mata-pelajaran')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        return view('mata-pelajaran.edit', compact('mapel'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:255',
        ]);

        $mapel = MataPelajaran::findOrFail($id);
        $validated['kode_mapel'] = $this->generateKode($validated['nama_mapel'], $mapel->id);
        $mapel->update($validated);
        return redirect('/mata-pelajaran')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    private function generateKode(string $nama, ?int $ignoreId = null): string // $ignoreId dipakai saat edit agar data sendiri tidak dianggap duplikat
    {
        $words = preg_split('/\s+/u', trim($nama), -1, PREG_SPLIT_NO_EMPTY); // pisah nama mapel menjadi kata-kata
        $parts = array_map(fn ($word) => preg_replace('/[^A-Za-z0-9]/', '', $word), $words); // buang karakter selain huruf/angka
        $parts = array_values(array_filter($parts, fn ($part) => $part !== '')); // hapus hasil kosong dan rapikan index array

        if (count($parts) <= 1) {
            $base = strtoupper(substr($parts[0] ?? 'MP', 0, 3));
        } else {
            $base = strtoupper(substr(implode('', array_map(fn ($part) => substr($part, 0, 1), $parts)), 0, 5));
        }

        if ($base === '') {
            $base = 'MP'; // jika nama tidak menghasilkan huruf/angka, pakai MP
        }

        $kode = $base;
        $counter = 2;
        while (MataPelajaran::where('kode_mapel', $kode)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $kode = $base . $counter; // jika kode sudah ada, tambah angka: MAT2, MAT3, dst.
            $counter++;
        }

        return $kode; // kembalikan kode yang belum dipakai
    }

    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();
        return redirect('/mata-pelajaran')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
