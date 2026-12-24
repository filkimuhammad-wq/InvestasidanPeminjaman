<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori')
            ->where('stok', '>', 0);

        // Pencarian barang
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $barangs = $query
            ->orderBy('nama_barang')
            ->paginate(8)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('peminjam.barang', compact(
            'barangs',
            'kategoris'
        ));
    }
}
