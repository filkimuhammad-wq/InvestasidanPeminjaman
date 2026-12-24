<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik inventaris
        $totalBarang = Barang::count();

        // Statistik peminjaman
        $peminjamanMenunggu = Peminjaman::where(
            'status',
            'Menunggu'
        )->count();

        // Total data pengembalian
        $totalPengembalian = Pengembalian::count();

        // Aktivitas peminjaman terbaru
        $peminjamanTerbaru = Peminjaman::with([
            'user',
            'detailPeminjamans.barang'
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'totalBarang',
            'peminjamanMenunggu',
            'totalPengembalian',
            'peminjamanTerbaru'
        ));
    }
}