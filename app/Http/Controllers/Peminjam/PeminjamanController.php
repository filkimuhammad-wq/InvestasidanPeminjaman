<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    // 1. Menampilkan form pengajuan
    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)
            ->where('kondisi', 'Baik')
            ->orderBy('nama_barang')
            ->get();

        return view('peminjam.pengajuan', compact('barangs'));
    }

    // 2. Menyimpan pengajuan peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            $barang = Barang::where('id', $validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $barang->stok < $validated['jumlah'] ||
                $barang->kondisi !== 'Baik'
            ) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tidak mencukupi atau barang tidak dalam kondisi baik.',
                ]);
            }

            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                'status' => 'Menunggu',
                'keperluan' => $validated['keperluan'],
                'catatan_petugas' => null,
            ]);

            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'barang_id' => $barang->id,
                'jumlah' => $validated['jumlah'],
            ]);
        });

        return redirect()
            ->route('peminjam.status')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu verifikasi petugas.');
    }

    // 3. Menampilkan status peminjaman milik pengguna
    public function status()
    {
        $peminjamans = Peminjaman::with([
            'detailPeminjamans.barang',
            'pengembalian'
        ])
        ->where('user_id', Auth::id())
        ->latest()
        ->paginate(10);

        return view('peminjam.status', compact('peminjamans'));
    }
    

}
