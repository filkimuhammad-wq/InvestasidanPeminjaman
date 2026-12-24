<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalians';

    protected $fillable = [
        'peminjaman_id',
        'user_id',
        'tanggal_kembali',
        'kondisi_barang',
        'catatan',
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
    ];

    // Relasi ke transaksi peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    // Relasi ke petugas yang mencatat pengembalian
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
