<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Mengambil transaksi milik pengguna yang sudah selesai
        // atau ditolak oleh petugas.
        $query = Peminjaman::with([
            'detailPeminjamans.barang',
            'pengembalian'
        ])
        ->where('user_id', $userId)
        ->whereIn('status', ['Dikembalikan', 'Ditolak']);

        // Pencarian nama barang atau kode transaksi
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                // Mencari nama barang
                $q->whereHas('detailPeminjamans.barang', function ($barang) use ($search) {
                    $barang->where('nama_barang', 'like', "%{$search}%");
                });

                // Mencari kode transaksi PMJ-001 berdasarkan ID
                $kode = preg_replace('/\D/', '', $search);

                if ($kode !== '') {
                    $q->orWhere('id', (int) $kode);
                }
            });
        }

        // Filter status
        if ($request->filled('status') &&
            in_array($request->status, ['Dikembalikan', 'Ditolak'])) {

            $query->where('status', $request->status);
        }

        // Data riwayat dengan pagination
        $riwayats = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Menghitung total transaksi
        $totalTransaksi = Peminjaman::where('user_id', $userId)
            ->whereIn('status', ['Dikembalikan', 'Ditolak'])
            ->count();

        // Menghitung total dikembalikan
        $totalDikembalikan = Peminjaman::where('user_id', $userId)
            ->where('status', 'Dikembalikan')
            ->count();

        // Menghitung total ditolak
        $totalDitolak = Peminjaman::where('user_id', $userId)
            ->where('status', 'Ditolak')
            ->count();

        return view('peminjam.riwayat', compact(
            'riwayats',
            'totalTransaksi',
            'totalDikembalikan',
            'totalDitolak'
        ));
    }
}
