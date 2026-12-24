<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'peminjam');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $totalPeminjam = User::where('role', 'peminjam')->count();

        $peminjams = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.peminjam', compact(
            'peminjams',
            'totalPeminjam'
        ));
    }
}
