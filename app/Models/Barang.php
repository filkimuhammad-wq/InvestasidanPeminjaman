<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';

    protected $fillable = [
        'kategori_id',
        'kode_barang',
        'nama_barang',
        'stok',
        'kondisi',
        'lokasi',
        'deskripsi',
    ];

    // Barang dimiliki satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Barang dapat muncul di banyak detail peminjaman
    public function detailPeminjamans()
    {
        return $this->hasMany(
            DetailPeminjaman::class,
            'barang_id'
        );
    }
    
}
