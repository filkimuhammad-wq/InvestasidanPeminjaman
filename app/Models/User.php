<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nomor_hp',
        'alamat',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relasi: satu pengguna memiliki banyak peminjaman
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'user_id');
    }

    // Relasi: satu pengguna dapat mencatat banyak pengembalian
    public function pengembalians()
    {
        return $this->hasMany(Pengembalian::class, 'user_id');
    }
}
