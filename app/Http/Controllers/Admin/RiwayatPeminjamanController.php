<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class RiwayatPeminjamanController extends Controller
{
    // Menampilkan seluruh riwayat transaksi
    public function index(Request $request)
    {
        $query = Peminjaman::with([
            'user',
            'detailPeminjamans.barang',
            'pengembalian'
        ]);

        // Pencarian nama peminjam
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $riwayat = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Mengambil status yang benar-benar tersedia di database
        $statuses = Peminjaman::query()
            ->select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');

        return view('admin.riwayat', compact(
            'riwayat',
            'statuses'
        ));
    }
}
