<?php
namespace App\Http\Controllers;
use App\Models\Kehadiran; use App\Models\Laporan; use App\Models\MataPelajaran; use App\Models\Nilai; use App\Models\PembinaanSiswa; use App\Models\ProgressPembinaan; use App\Models\Siswa;
class DashboardController extends Controller {
    public function index() {
        $stats = ['siswa'=>Siswa::count(),'nilai'=>Nilai::count(),'kehadiran'=>Kehadiran::count(),'mapel'=>MataPelajaran::count(),'pembinaan'=>PembinaanSiswa::count(),'progress'=>ProgressPembinaan::count(),'laporan'=>Laporan::count()];
        $recentSiswa = Siswa::with('kelas')->latest()->take(5)->get();
        $recentPembinaan = PembinaanSiswa::with('siswa')->latest()->take(5)->get();
        return view('beranda.index', compact('stats','recentSiswa','recentPembinaan'));
    }
}
