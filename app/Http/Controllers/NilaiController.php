<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'student') {
            $siswa = Siswa::where('user_id', $user->id)->first();
            $query = Nilai::with(['siswa.kelas', 'mataPelajaran']);

            if ($siswa) {
                $query->where('siswa_id', $siswa->id);
            } else {
                $query->whereRaw('1 = 0');
            }

            // Pencarian mata pelajaran / semester
            if ($request->q != '') {
                $kata = $request->q;
                $query->where(function ($q) use ($kata) {
                    $q->where('semester', 'like', '%' . $kata . '%')
                        ->orWhereHas('mataPelajaran', function ($q2) use ($kata) {
                            $q2->where('nama_mapel', 'like', '%' . $kata . '%');
                        });
                });
            }

            // Sorting nilai siswa
            if ($request->sort == 'nilai_desc') {
                $query->orderByRaw('nilai_akhir is null')->orderBy('nilai_akhir', 'desc');
            } elseif ($request->sort == 'nilai_asc') {
                $query->orderByRaw('nilai_akhir is null')->orderBy('nilai_akhir', 'asc');
            } else {
                $query->orderBy('semester');
            }

            $nilais = $query->get();

            return view('nilai.index', compact('nilais', 'siswa'));
        }

        $query = Nilai::with(['siswa.kelas', 'mataPelajaran']);

        // Pencarian nama siswa / mata pelajaran
        if ($request->q != '') {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->whereHas('siswa', function ($q2) use ($kata) {
                    $q2->where('nama', 'like', '%' . $kata . '%');
                })->orWhereHas('mataPelajaran', function ($q2) use ($kata) {
                    $q2->where('nama_mapel', 'like', '%' . $kata . '%');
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
        if ($request->sort == 'nilai_desc') {
            $query->orderByRaw('nilai_akhir is null')->orderBy('nilai_akhir', 'desc');
        } elseif ($request->sort == 'nilai_asc') {
            $query->orderByRaw('nilai_akhir is null')->orderBy('nilai_akhir', 'asc');
        } elseif ($request->sort == 'nama_az') {
            $query->leftJoin('siswas', 'nilais.siswa_id', '=', 'siswas.id')
                ->select('nilais.*')
                ->orderBy('siswas.nama', 'asc');
        } elseif ($request->sort == 'nama_za') {
            $query->leftJoin('siswas', 'nilais.siswa_id', '=', 'siswas.id')
                ->select('nilais.*')
                ->orderBy('siswas.nama', 'desc');
        } elseif ($request->sort == 'kelas') {
            $query->leftJoin('siswas', 'nilais.siswa_id', '=', 'siswas.id')
                ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->select('nilais.*')
                ->orderBy('kelas.nama_kelas', 'asc')
                ->orderBy('siswas.nama', 'asc');
        } else {
            $query->latest();
        }

        $nilais = $query->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('nilai.index', compact('nilais', 'kelas'));
    }

    public function create(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();

        $kelasId = $request->kelas_id;
        $mapelId = $request->mata_pelajaran_id;
        $semester = $request->semester;
        $jenis = $request->jenis_penilaian;

        $siswas = collect();
        $nilaiLama = collect();

        if ($kelasId && $mapelId && $semester && $jenis) {
            $siswas = Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get();
            $nilaiLama = Nilai::where('mata_pelajaran_id', $mapelId)
                ->where('semester', $semester)
                ->whereIn('siswa_id', $siswas->pluck('id'))
                ->get()
                ->keyBy('siswa_id');
        }

        return view('nilai.create', compact('kelas', 'mapels', 'siswas', 'nilaiLama', 'kelasId', 'mapelId', 'semester', 'jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'mata_pelajaran_id' => 'required',
            'semester' => 'required',
            'jenis_penilaian' => 'required|in:tugas,uts,uas',
            'nilai' => 'required|array',
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'mata_pelajaran_id.required' => 'Mata pelajaran wajib dipilih.',
            'semester.required' => 'Semester wajib diisi.',
            'jenis_penilaian.required' => 'Jenis penilaian wajib dipilih.',
        ]);

        $kolom = 'nilai_' . $request->jenis_penilaian; // nilai_tugas / nilai_uts / nilai_uas

        foreach ($request->nilai as $siswaId => $nilaiInput) {
            // Jika kosong, jangan dianggap 0 dan jangan timpa nilai lain
            if ($nilaiInput === null || $nilaiInput === '') {
                continue;
            }

            $nilaiAngka = floatval($nilaiInput);
            if ($nilaiAngka < 0) { $nilaiAngka = 0; }
            if ($nilaiAngka > 100) { $nilaiAngka = 100; }

            $nilai = Nilai::where('siswa_id', $siswaId)
                ->where('mata_pelajaran_id', $request->mata_pelajaran_id)
                ->where('semester', $request->semester)
                ->first();

            if (!$nilai) {
                $nilai = new Nilai();
                $nilai->siswa_id = $siswaId;
                $nilai->mata_pelajaran_id = $request->mata_pelajaran_id;
                $nilai->semester = $request->semester;
                // Komponen yang belum diinput tetap NULL (bukan 0)
                $nilai->nilai_tugas = null;
                $nilai->nilai_uts = null;
                $nilai->nilai_uas = null;
            }

            // Hanya ubah komponen yang dipilih
            $nilai->$kolom = $nilaiAngka;
            $nilai->nilai_akhir = $this->hitungNilaiAkhir($nilai->nilai_tugas, $nilai->nilai_uts, $nilai->nilai_uas);
            $nilai->save();
        }

        return redirect('/nilai')->with('success', 'Data nilai berhasil disimpan.');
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
        $nilai = Nilai::findOrFail($id);

        $validated = $request->validate([
            'siswa_id' => 'required',
            'mata_pelajaran_id' => 'required',
            'semester' => 'required',
            'nilai_tugas' => 'nullable|numeric|min:0|max:100',
            'nilai_uts' => 'nullable|numeric|min:0|max:100',
            'nilai_uas' => 'nullable|numeric|min:0|max:100',
        ]);

        // Input kosong tetap NULL (tidak dianggap 0)
        foreach (['nilai_tugas', 'nilai_uts', 'nilai_uas'] as $kolom) {
            if ($request->input($kolom) === '' || $request->input($kolom) === null) {
                $validated[$kolom] = null;
            }
        }

        $validated['nilai_akhir'] = $this->hitungNilaiAkhir(
            $validated['nilai_tugas'],
            $validated['nilai_uts'],
            $validated['nilai_uas']
        );

        $nilai->update($validated);
        return redirect('/nilai')->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();
        return redirect('/nilai')->with('success', 'Data nilai berhasil dihapus.');
    }

    private function hitungNilaiAkhir($tugas, $uts, $uas)
    {
        $nilaiTerisi = [];

        if ($tugas !== null && $tugas !== '') { $nilaiTerisi[] = floatval($tugas); }
        if ($uts !== null && $uts !== '') { $nilaiTerisi[] = floatval($uts); }
        if ($uas !== null && $uas !== '') { $nilaiTerisi[] = floatval($uas); }

        if (count($nilaiTerisi) === 0) {
            return null;
        }

        $total = array_sum($nilaiTerisi);
        return round($total / count($nilaiTerisi), 2);
    }
}
