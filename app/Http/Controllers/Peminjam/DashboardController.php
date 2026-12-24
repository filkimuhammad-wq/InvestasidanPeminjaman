<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil ID pengguna yang sedang login
        $userId = auth()->id();

        // Query peminjaman milik pengguna
        $query = Peminjaman::where('user_id', $userId);

        // Statistik peminjaman
        $totalPeminjaman = (clone $query)->count();

        $peminjamanMenunggu = (clone $query)
            ->where('status', 'Menunggu')
            ->count();

        $peminjamanDisetujui = (clone $query)
            ->where('status', 'Disetujui')
            ->count();

        // Aktivitas peminjaman terbaru
        $peminjamanTerbaru = (clone $query)
            ->with('detailPeminjamans.barang')
            ->latest()
            ->take(5)
            ->get();

        return view('peminjam.dashboard', compact(
            'totalPeminjaman',
            'peminjamanMenunggu',
            'peminjamanDisetujui',
            'peminjamanTerbaru'
        ));
    }
}