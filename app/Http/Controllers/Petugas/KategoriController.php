<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('barangs')
            ->latest()
            ->paginate(10);

        return view('petugas.kategori', compact('kategoris'));
    }
}