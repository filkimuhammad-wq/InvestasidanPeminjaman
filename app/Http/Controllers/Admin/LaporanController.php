<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil data barang beserta kategorinya
        $query = Barang::with('kategori');

        // Pencarian berdasarkan kode atau nama barang
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter kondisi barang
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $barangs = $query->orderBy('nama_barang')
            ->paginate(10)
            ->withQueryString();

        // Statistik inventaris
        $totalJenisBarang = Barang::count();
        $totalStok = Barang::sum('stok');

        $jumlahBaik = Barang::where('kondisi', 'Baik')->count();
        $jumlahRusakRingan = Barang::where('kondisi', 'Rusak Ringan')->count();
        $jumlahRusakBerat = Barang::where('kondisi', 'Rusak Berat')->count();

        // Rekap jumlah jenis barang dan stok berdasarkan kategori
        $rekapKategori = Kategori::leftJoin(
            'barangs',
            'kategoris.id',
            '=',
            'barangs.kategori_id'
        )
            ->select(
                'kategoris.id',
                'kategoris.nama_kategori',
                DB::raw('COUNT(barangs.id) as jumlah_jenis'),
                DB::raw('COALESCE(SUM(barangs.stok), 0) as total_stok')
            )
            ->groupBy('kategoris.id', 'kategoris.nama_kategori')
            ->orderBy('kategoris.nama_kategori')
            ->get();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.laporan', compact(
            'barangs',
            'totalJenisBarang',
            'totalStok',
            'jumlahBaik',
            'jumlahRusakRingan',
            'jumlahRusakBerat',
            'rekapKategori',
            'kategoris'
        ));
    }
}