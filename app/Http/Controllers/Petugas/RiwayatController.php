<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil seluruh data transaksi beserta relasinya
        $query = Peminjaman::with([
            'user',
            'detailPeminjamans.barang'
        ]);

        // Pencarian berdasarkan kode transaksi atau nama peminjam
        if ($request->filled('search')) {
            $search = trim($request->search);

            // Kode transaksi ditampilkan menggunakan format PMJ-0001
            $kode = preg_replace('/^PMJ-/i', '', $search);
            $idTransaksi = ltrim($kode, '0');

            $query->where(function ($q) use ($search, $idTransaksi) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                });

                if (is_numeric($idTransaksi) && $idTransaksi !== '') {
                    $q->orWhere('id', $idTransaksi);
                }
            });
        }

        // Filter berdasarkan tanggal peminjaman
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_pinjam', $request->tanggal);
        }

        // Filter berdasarkan status transaksi
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Data statistik
        $totalTransaksi = Peminjaman::count();
        $totalDisetujui = Peminjaman::where('status', 'Disetujui')->count();
        $totalDitolak = Peminjaman::where('status', 'Ditolak')->count();
        $totalSelesai = Peminjaman::where('status', 'Selesai')->count();

        // Data riwayat transaksi
        $peminjamans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.riwayat', compact(
            'peminjamans',
            'totalTransaksi',
            'totalDisetujui',
            'totalDitolak',
            'totalSelesai'
        ));
    }
}