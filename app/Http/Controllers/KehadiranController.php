<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Jika siswa, tampilkan hanya kehadiran miliknya
        if ($user->role === 'student') {
            $siswa = Siswa::where('user_id', $user->id)->first();
            $query = Kehadiran::with('siswa.kelas');

            if ($siswa) {
                $query->where('siswa_id', $siswa->id);
            } else {
                $query->whereRaw('1 = 0');
            }

            // Pencarian status / keterangan
            if ($request->q != '') {
                $kata = $request->q;
                $query->where(function ($q) use ($kata) {
                    $q->where('status', 'like', '%' . $kata . '%')
                        ->orWhere('keterangan', 'like', '%' . $kata . '%')
                        ->orWhere('tanggal', 'like', '%' . $kata . '%');
                });
            }

            // Sorting
            if ($request->sort == 'tanggal_asc') {
                $query->orderBy('tanggal', 'asc');
            } else {
                $query->orderBy('tanggal', 'desc');
            }

            $kehadirans = $query->get();

            $total = $kehadirans->count();
            $hadir = $kehadirans->where('status', 'Hadir')->count();
            $sakit = $kehadirans->where('status', 'Sakit')->count();
            $izin = $kehadirans->where('status', 'Izin')->count();
            $alpa = $kehadirans->where('status', 'Alpa')->count();

            return view('kehadiran.index', compact('kehadirans', 'total', 'hadir', 'sakit', 'izin', 'alpa', 'siswa'));
        }

        $query = Kehadiran::with('siswa.kelas');

        // Pencarian nama siswa / status
        if ($request->q != '') {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->where('status', 'like', '%' . $kata . '%')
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
            $query->leftJoin('siswas', 'kehadirans.siswa_id', '=', 'siswas.id')
                ->select('kehadirans.*')
                ->orderBy('siswas.nama', 'asc');
        } elseif ($request->sort == 'nama_za') {
            $query->leftJoin('siswas', 'kehadirans.siswa_id', '=', 'siswas.id')
                ->select('kehadirans.*')
                ->orderBy('siswas.nama', 'desc');
        } elseif ($request->sort == 'kelas') {
            $query->leftJoin('siswas', 'kehadirans.siswa_id', '=', 'siswas.id')
                ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->select('kehadirans.*')
                ->orderBy('kelas.nama_kelas', 'asc')
                ->orderBy('siswas.nama', 'asc');
        } elseif ($request->sort == 'tanggal_asc') {
            $query->orderBy('tanggal', 'asc');
        } else {
            $query->latest();
        }

        $kehadirans = $query->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('kehadiran.index', compact('kehadirans', 'kelas'));
    }

    public function create(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $kelasId = $request->kelas_id;
        $tanggal = $request->tanggal;
        $siswas = collect();
        $kehadiranLama = collect();

        if ($kelasId && $tanggal) {
            $siswas = Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get();
            $kehadiranLama = Kehadiran::whereIn('siswa_id', $siswas->pluck('id'))
                ->where('tanggal', $tanggal)
                ->get()
                ->keyBy('siswa_id');
        }

        return view('kehadiran.create', compact('kelas', 'siswas', 'kelasId', 'tanggal', 'kehadiranLama'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'tanggal' => 'required|date',
            'kehadiran' => 'required|array',
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'kehadiran.required' => 'Data kehadiran wajib diisi.',
        ]);

        foreach ($request->kehadiran as $siswaId => $data) {
            $status = $data['status'] ?? 'Hadir';
            $keterangan = $data['keterangan'] ?? null;

            Kehadiran::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'status' => $status,
                    'keterangan' => $keterangan,
                ]
            );
        }

        return redirect('/kehadiran')->with('success', 'Data kehadiran berhasil disimpan.');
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
