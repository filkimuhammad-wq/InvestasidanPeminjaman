<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    
    public function index(Request $request)
{
    $query = Barang::with('kategori');

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('kode_barang', 'like', "%{$search}%")
              ->orWhere('nama_barang', 'like', "%{$search}%");
        });
    }

    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    $barangs = $query->latest()
        ->paginate(10)
        ->withQueryString();

    $kategoris = Kategori::orderBy('nama_kategori')->get();

    return view('admin.barang.index', compact(
        'barangs',
        'kategoris'
    ));
}

    // Form tambah barang
    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.barang.create', compact('kategoris'));
    }

    // Menyimpan barang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_barang' => 'required|string|max:50|unique:barangs,kode_barang',
            'nama_barang' => 'required|string|max:150',
            'stok' => 'required|integer|min:0',
            'kondisi' => [
                'required',
                Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat']),
            ],
            'lokasi' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
        ]);

        Barang::create($validated);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // Detail barang
    public function show(Barang $barang)
    {
        $barang->load(['kategori', 'detailPeminjamans']);

        return view('admin.barang.show', compact('barang'));
    }

    // Form edit barang
    public function edit(Barang $barang)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.barang.edit', compact(
            'barang',
            'kategoris'
        ));
    }

    // Memperbarui barang
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_barang' => [
                'required',
                'string',
                'max:50',
                Rule::unique('barangs', 'kode_barang')
                    ->ignore($barang->id),
            ],
            'nama_barang' => 'required|string|max:150',
            'stok' => 'required|integer|min:0',
            'kondisi' => [
                'required',
                Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat']),
            ],
            'lokasi' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
        ]);

        $barang->update($validated);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    // Menghapus barang
    public function destroy(Barang $barang)
    {
        if ($barang->detailPeminjamans()->exists()) {
            return back()->with(
                'error',
                'Barang tidak dapat dihapus karena memiliki riwayat peminjaman.'
            );
        }

        $barang->delete();

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
