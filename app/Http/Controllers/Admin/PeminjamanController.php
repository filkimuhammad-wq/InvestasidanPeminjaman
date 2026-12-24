<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Menampilkan seluruh peminjaman
    public function index(Request $request)
    {
        $query = Peminjaman::with([
            'user',
            'detailPeminjamans.barang'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjamans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.peminjaman.index',
            compact('peminjamans')
        );
    }

    // Menampilkan detail peminjaman
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'user',
            'detailPeminjamans.barang',
            'pengembalian'
        ]);

        return view(
            'admin.peminjaman.show',
            compact('peminjaman')
        );
    }

    // Menyetujui peminjaman
    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'Menunggu') {
            return back()->with(
                'error',
                'Peminjaman ini sudah diproses.'
            );
        }

        $peminjaman->update([
            'status' => 'Disetujui'
        ]);

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil disetujui.');
    }

    // Menolak peminjaman
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'Menunggu') {
            return back()->with(
                'error',
                'Peminjaman ini sudah diproses.'
            );
        }

        $validated = $request->validate([
            'catatan_petugas' => 'nullable|string'
        ]);

        $peminjaman->update([
            'status' => 'Ditolak',
            'catatan_petugas' => $validated['catatan_petugas'] ?? null
        ]);

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditolak.');
    }
}
