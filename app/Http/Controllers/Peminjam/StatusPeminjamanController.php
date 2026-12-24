<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatusPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil ID pengguna yang sedang login
        $userId = Auth::id();

        // Mengambil pengajuan milik pengguna
        $query = Peminjaman::with([
            'detailPeminjamans.barang'
        ])->where('user_id', $userId);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Data tabel pengajuan
        $peminjamans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Total menunggu
        $totalMenunggu = Peminjaman::where('user_id', $userId)
            ->where('status', 'Menunggu')
            ->count();

        // Total disetujui dan dipinjam
        $totalDisetujui = Peminjaman::where('user_id', $userId)
            ->whereIn('status', ['Disetujui', 'Dipinjam'])
            ->count();

        // Total ditolak
        $totalDitolak = Peminjaman::where('user_id', $userId)
            ->where('status', 'Ditolak')
            ->count();

        // Kirim data ke halaman Blade
        return view('peminjam.status', compact(
            'peminjamans',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
    }
}
