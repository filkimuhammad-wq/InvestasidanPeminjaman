<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik inventaris
        $totalBarang = Barang::count();

        $totalKategori = Kategori::count();

        // Statistik peminjaman
        $totalPeminjaman = Peminjaman::count();

        $peminjamanMenunggu = Peminjaman::where(
            'status',
            'Menunggu'
        )->count();

        // Statistik pengembalian
        $totalPengembalian = Pengembalian::count();

        // Aktivitas peminjaman terbaru
        $peminjamanTerbaru = Peminjaman::with([
            'user',
            'detailPeminjamans.barang'
        ])
        ->latest()
        ->take(5)
        ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalKategori',
            'totalPeminjaman',
            'peminjamanMenunggu',
            'totalPengembalian',
            'peminjamanTerbaru'
        ));
    }
}
