<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PembinaanSiswaController;
use App\Http\Controllers\ProgressPembinaanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.submit');
    Route::get('/register', [UserController::class, 'showRegister'])->name('register');
    Route::post('/register', [UserController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/beranda', [DashboardController::class, 'index'])->name('beranda');
    Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

    // Halaman yang bisa diakses admin dan siswa (data difilter di controller)
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::get('/kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');

    Route::middleware('admin')->group(function () {
        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::get('/kelas/{id}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
        Route::put('/kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/import', [SiswaController::class, 'importForm'])->name('siswa.import.form');
        Route::post('/siswa/import/preview', [SiswaController::class, 'importPreview'])->name('siswa.import.preview');
        Route::post('/siswa/import/store', [SiswaController::class, 'importStore'])->name('siswa.import.store');
        Route::get('/siswa/import/template', [SiswaController::class, 'downloadTemplate'])->name('siswa.import.template');
        Route::get('/siswa/import/download-akun/{token}', [SiswaController::class, 'downloadAkun'])->name('siswa.import.download-akun');
        Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

        Route::get('/nilai/create', [NilaiController::class, 'create'])->name('nilai.create');
        Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
        Route::get('/nilai/{id}/edit', [NilaiController::class, 'edit'])->name('nilai.edit');
        Route::put('/nilai/{id}', [NilaiController::class, 'update'])->name('nilai.update');
        Route::delete('/nilai/{id}', [NilaiController::class, 'destroy'])->name('nilai.destroy');

        Route::get('/kehadiran/create', [KehadiranController::class, 'create'])->name('kehadiran.create');
        Route::post('/kehadiran', [KehadiranController::class, 'store'])->name('kehadiran.store');
        Route::get('/kehadiran/{id}/edit', [KehadiranController::class, 'edit'])->name('kehadiran.edit');
        Route::put('/kehadiran/{id}', [KehadiranController::class, 'update'])->name('kehadiran.update');
        Route::delete('/kehadiran/{id}', [KehadiranController::class, 'destroy'])->name('kehadiran.destroy');

        Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index'])->name('mapel.index');
        Route::get('/mata-pelajaran/create', [MataPelajaranController::class, 'create'])->name('mapel.create');
        Route::post('/mata-pelajaran', [MataPelajaranController::class, 'store'])->name('mapel.store');
        Route::get('/mata-pelajaran/{id}/edit', [MataPelajaranController::class, 'edit'])->name('mapel.edit');
        Route::put('/mata-pelajaran/{id}', [MataPelajaranController::class, 'update'])->name('mapel.update');
        Route::delete('/mata-pelajaran/{id}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy');

        Route::get('/pembinaan', [PembinaanSiswaController::class, 'index'])->name('pembinaan.index');
        Route::get('/pembinaan/create', [PembinaanSiswaController::class, 'create'])->name('pembinaan.create');
        Route::post('/pembinaan', [PembinaanSiswaController::class, 'store'])->name('pembinaan.store');
        Route::get('/pembinaan/{id}/edit', [PembinaanSiswaController::class, 'edit'])->name('pembinaan.edit');
        Route::put('/pembinaan/{id}', [PembinaanSiswaController::class, 'update'])->name('pembinaan.update');
        Route::delete('/pembinaan/{id}', [PembinaanSiswaController::class, 'destroy'])->name('pembinaan.destroy');

        Route::get('/progres-pembinaan', [ProgressPembinaanController::class, 'index'])->name('progress.index');
        Route::get('/progres-pembinaan/create', [ProgressPembinaanController::class, 'create'])->name('progress.create');
        Route::post('/progres-pembinaan', [ProgressPembinaanController::class, 'store'])->name('progress.store');
        Route::get('/progres-pembinaan/{id}', [ProgressPembinaanController::class, 'show'])->name('progress.show')->whereNumber('id');
        Route::get('/progres-pembinaan/{id}/edit', [ProgressPembinaanController::class, 'edit'])->name('progress.edit');
        Route::put('/progres-pembinaan/{id}', [ProgressPembinaanController::class, 'update'])->name('progress.update');
        Route::delete('/progres-pembinaan/{id}', [ProgressPembinaanController::class, 'destroy'])->name('progress.destroy');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/create', [LaporanController::class, 'create'])->name('laporan.create');
        Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan/{id}/edit', [LaporanController::class, 'edit'])->name('laporan.edit');
        Route::put('/laporan/{id}', [LaporanController::class, 'update'])->name('laporan.update');
        Route::delete('/laporan/{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
        Route::get('/laporan/{id}/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    });
});