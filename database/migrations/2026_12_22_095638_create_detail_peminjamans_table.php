<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_peminjamans', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel peminjamans
            $table->foreignId('peminjaman_id')
                ->constrained('peminjamans')
                ->cascadeOnDelete();

            // Relasi ke tabel barangs
            $table->foreignId('barang_id')
                ->constrained('barangs')
                ->restrictOnDelete();

            // Jumlah barang yang dipinjam
            $table->unsignedInteger('jumlah');

            $table->timestamps();

            // Satu barang hanya dicatat sekali dalam satu transaksi
            $table->unique(['peminjaman_id', 'barang_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjamans');
    }
};
