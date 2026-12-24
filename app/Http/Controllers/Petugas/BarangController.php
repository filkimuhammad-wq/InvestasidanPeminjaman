<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Pencarian barang
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $search . '%');
            });
        }

        // Mengambil data barang
        $barangs = $query->latest()->paginate(10)->withQueryString();

        // Mengambil data kategori
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        // Statistik barang
        $totalBarang = Barang::count();
        $barangTersedia = Barang::where('stok', '>', 0)->count();
        $barangDipinjam = Barang::whereHas('detailPeminjamans')
            ->count();

        return view('petugas.barang', compact(
            'barangs',
            'kategoris',
            'totalBarang',
            'barangTersedia',
            'barangDipinjam'
        ));
    }
}
