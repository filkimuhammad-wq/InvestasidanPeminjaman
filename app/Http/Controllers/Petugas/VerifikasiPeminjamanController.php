<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class VerifikasiPeminjamanController extends Controller
{
    // Menampilkan pengajuan yang menunggu verifikasi
    public function index(Request $request)
    {
        $query = Peminjaman::with([
            'user',
            'detailPeminjamans.barang'
        ])->where('status', 'Menunggu');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $totalMenunggu = Peminjaman::where(
            'status',
            'Menunggu'
        )->count();

        $peminjamans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.verifikasi', compact(
            'peminjamans',
            'totalMenunggu'
        ));
    }

    // Menyetujui pengajuan
    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'Menunggu') {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        $peminjaman->update([
            'status' => 'Disetujui'
        ]);

        return redirect()
            ->route('petugas.verifikasi')
            ->with('success', 'Pengajuan berhasil disetujui.');
    }

    // Menolak pengajuan
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'Menunggu') {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        $validated = $request->validate([
            'catatan_petugas' => 'required|string|max:1000'
        ]);

        $peminjaman->update([
            'status' => 'Ditolak',
            'catatan_petugas' => $validated['catatan_petugas']
        ]);

        return redirect()
            ->route('petugas.verifikasi')
            ->with('success', 'Pengajuan berhasil ditolak.');
    }
}
