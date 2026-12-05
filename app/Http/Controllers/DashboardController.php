<?php
namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Laporan;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\PembinaanSiswa;
use App\Models\ProgressPembinaan;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'student') {
            $siswa = Siswa::with('kelas')->where('user_id', $user->id)->first();

            $nilaiQuery = Nilai::query();
            $kehadiranQuery = Kehadiran::query();
            $pembinaanQuery = PembinaanSiswa::query();

            if ($siswa) {
                $nilaiQuery->where('siswa_id', $siswa->id);
                $kehadiranQuery->where('siswa_id', $siswa->id);
                $pembinaanQuery->where('siswa_id', $siswa->id);
            } else {
                $nilaiQuery->whereRaw('1 = 0');
                $kehadiranQuery->whereRaw('1 = 0');
                $pembinaanQuery->whereRaw('1 = 0');
            }

            $nilaiCount = (clone $nilaiQuery)->count();
            $nilaiAda = (clone $nilaiQuery)->whereNotNull('nilai_akhir')->get();
            $rataNilai = $nilaiAda->count() > 0 ? round($nilaiAda->avg('nilai_akhir'), 2) : null;

            $kehadiranAll = (clone $kehadiranQuery)->get();
            $hadir = $kehadiranAll->where('status', 'Hadir')->count();
            $sakit = $kehadiranAll->where('status', 'Sakit')->count();
            $izin = $kehadiranAll->where('status', 'Izin')->count();
            $alpa = $kehadiranAll->where('status', 'Alpa')->count();

            $pembinaanAktif = (clone $pembinaanQuery)
                ->where(function ($q) {
                    $q->where('status_pembinaan', 'like', '%proses%')
                      ->orWhere('status_pembinaan', 'like', '%berlangsung%');
                })->count();

            $nilaiTerbaru = (clone $nilaiQuery)->with('mataPelajaran')->latest()->limit(5)->get();
            $kehadiranTerbaru = (clone $kehadiranQuery)->orderBy('tanggal', 'desc')->limit(5)->get();

            return view('beranda.index', compact(
                'siswa', 'nilaiCount', 'rataNilai', 'hadir', 'sakit', 'izin', 'alpa', 'pembinaanAktif', 'nilaiTerbaru', 'kehadiranTerbaru'
            ));
        }

        $stats = [
            'siswa' => Siswa::count(),
            'nilai' => Nilai::count(),
            'kehadiran' => Kehadiran::count(),
            'mapel' => MataPelajaran::count(),
            'pembinaan' => PembinaanSiswa::count(),
            'progress' => ProgressPembinaan::count(),
            'laporan' => Laporan::count()
        ];
        $recentSiswa = Siswa::with('kelas')->latest()->limit(5)->get();
        $recentPembinaan = PembinaanSiswa::with('siswa')->latest()->limit(5)->get();

        return view('beranda.index', compact('stats', 'recentSiswa', 'recentPembinaan'));
    }
}
