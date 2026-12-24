<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    // Menampilkan daftar pengembalian
    public function index(Request $request)
    {
        $query = Peminjaman::with([
            'user',
            'detailPeminjamans.barang',
            'pengembalian'
        ])
        ->where('status', 'Disetujui');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $peminjamans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalDisetujui = Peminjaman::where('status', 'Disetujui')->count();

        $totalDikembalikan = Peminjaman::whereNotNull(
            'tanggal_pengembalian'
        )->count();

        $menungguPengembalian = Peminjaman::where('status', 'Disetujui')
            ->whereNull('tanggal_pengembalian')
            ->count();

        return view('petugas.pengembalian', compact(
            'peminjamans',
            'totalDisetujui',
            'totalDikembalikan',
            'menungguPengembalian'
        ));
    }

    // Memproses pengembalian
    
public function update(Request $request, Peminjaman $peminjaman)
{
    if ($peminjaman->status !== 'Disetujui') {
        return back()->with('error', 'Transaksi tidak dapat diproses.');
    }

    if ($peminjaman->tanggal_pengembalian) {
        return back()->with('error', 'Barang sudah dikembalikan.');
    }

    $validated = $request->validate([
        'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        'catatan' => 'nullable|string|max:1000',
    ]);

    DB::transaction(function () use ($peminjaman, $validated) {

        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id' => auth()->id(),
            'tanggal_kembali' => now()->toDateString(),
            'kondisi_barang' => $validated['kondisi'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        $peminjaman->update([
            'tanggal_pengembalian' => now()->toDateString(),
            'status' => 'Dikembalikan',
        ]);
    });

    return redirect()
        ->route('petugas.pengembalian')
        ->with('success', 'Pengembalian barang berhasil diproses.');
}

}
