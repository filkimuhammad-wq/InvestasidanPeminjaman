<?php

use Illuminate\Support\Facades\Route;
// admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\RiwayatPeminjamanController;
use App\Http\Controllers\Admin\LaporanController;

// petugas 
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\KategoriController as PetugasKategoriController;
use App\Http\Controllers\Petugas\BarangController as PetugasBarangController;
use App\Http\Controllers\Petugas\PeminjamController;
use App\Http\Controllers\Petugas\VerifikasiPeminjamanController;
use App\Http\Controllers\Petugas\PengembalianController;
use App\Http\Controllers\Petugas\RiwayatController;

// peminjam
// Peminjam
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboardController;
use App\Http\Controllers\Peminjam\BarangController as PeminjamBarangController;
use App\Http\Controllers\Peminjam\PeminjamanController as PeminjamPeminjamanController;
use App\Http\Controllers\Peminjam\StatusPeminjamanController;
use App\Http\Controllers\Peminjam\RiwayatPeminjamanController as PeminjamRiwayatPeminjamanController;
use App\Http\Controllers\Peminjam\ProfilController;


// HALAMAN UTAMA
Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'peminjam' => redirect()->route('peminjam.dashboard'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
});

// login
use App\Http\Controllers\Auth\LoginController;



// ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Data Kategori (CRUD)
        Route::resource('kategori', KategoriController::class);

        // Data Barang (CRUD)
        Route::resource('barang', BarangController::class);

        // Data Peminjaman
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])
            ->name('peminjaman.show');

        Route::patch('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])
            ->name('peminjaman.approve');

        Route::patch('/peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])
            ->name('peminjaman.reject');

        Route::resource('pengguna', PenggunaController::class)
            ->except(['show']);

        Route::get('/riwayat', [RiwayatPeminjamanController::class, 'index'])
            ->name('riwayat.index');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');
    });


// PETUGAS INVENTARIS

Route::prefix('petugas')
    ->name('petugas.')
    ->middleware(['auth', 'role:petugas'])
    ->group(function () {

        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/kategori', [PetugasKategoriController::class, 'index'])
            ->name('kategori');
        Route::get('/barang', [PetugasBarangController::class, 'index'])
            ->name('barang');
        Route::get('/peminjam', [PeminjamController::class, 'index'])
            ->name('peminjam');
        Route::get('/verifikasi', [
            VerifikasiPeminjamanController::class,
            'index'
        ])->name('verifikasi');
        Route::patch('/verifikasi/{peminjaman}/approve', [
            VerifikasiPeminjamanController::class,
            'approve'
        ])->name('verifikasi.approve');
        Route::patch('/verifikasi/{peminjaman}/reject', [
            VerifikasiPeminjamanController::class,
            'reject'
        ])->name('verifikasi.reject');
        Route::get('/pengembalian', [PengembalianController::class, 'index'])
            ->name('pengembalian');

        Route::patch('/pengembalian/{peminjaman}', [PengembalianController::class, 'update'])
            ->name('pengembalian.update');
        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');

    });



// PEMINJAM
Route::prefix('peminjam')
    ->name('peminjam.')
    ->middleware(['auth', 'role:peminjam'])
    ->group(function () {

    Route::get('/dashboard', [PeminjamDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/barang', [PeminjamBarangController::class, 'index'])
        ->name('barang');

    // Pengajuan peminjaman
    Route::get('/pengajuan', [PeminjamPeminjamanController::class, 'create'])
        ->name('pengajuan');

    Route::post('/pengajuan', [PeminjamPeminjamanController::class, 'store'])
        ->name('pengajuan.store');

    // Status peminjaman
    Route::get('/status', [StatusPeminjamanController::class, 'index'])
        ->name('status');

    // Riwayat peminjaman
    Route::get('/riwayat', [
        PeminjamRiwayatPeminjamanController::class,
        'index'
    ])->name('riwayat');

    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
        ->name('profil.password');

});


// LOGIN
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/status', [
    StatusPeminjamanController::class,
    'index'
])->middleware(['auth', 'role:peminjam'])->name('status');

// REGISTER
Route::view('/register', 'auth.register')->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register'])
    ->name('register.process'); 