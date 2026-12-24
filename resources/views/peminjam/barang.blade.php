@extends('layouts.peminjam')

@section('title', 'Daftar Barang')
@section('page-title', 'Daftar Barang')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-1">Daftar Inventaris Barang</h5>
    <p class="text-muted mb-0">
        Lihat dan pilih barang inventaris yang tersedia untuk dipinjam.
    </p>
</div>

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Pencarian dan Filter --}}
<div class="content-card mb-4">
    <form action="{{ route('peminjam.barang') }}" method="GET">
        <div class="row g-3">

            <div class="col-md-6">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama atau kode barang..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>

                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            @selected(request('kategori') == $kategori->id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
            </div>

        </div>
    </form>
</div>

{{-- Daftar Barang --}}
<div class="row g-3">

    @forelse($barangs as $barang)

        @php
            $stok = (int) $barang->stok;
        @endphp

        <div class="col-md-4">
            <div class="content-card h-100 d-flex flex-column">

                {{-- Ikon Barang --}}
                <div class="text-center mb-3 py-3"
                     style="background:#F1F5F9; border-radius:10px;">

                    <i class="bi bi-box-seam"
                       style="font-size:55px; color:#1769AA;"></i>

                </div>

                {{-- Nama Barang --}}
                <h5 class="fw-bold mb-1">
                    {{ $barang->nama_barang }}
                </h5>

                <p class="text-muted small mb-3">
                    Kode: {{ $barang->kode_barang }}
                </p>

                {{-- Kategori --}}
                <p class="mb-2">
                    <strong>Kategori:</strong>
                    {{ $barang->kategori->nama_kategori ?? '-' }}
                </p>

                {{-- Stok dari database --}}
                <p class="mb-2">
                    <strong>Jumlah tersedia:</strong>

                    <span class="fw-bold">
                        {{ $stok }} Unit
                    </span>
                </p>

                {{-- Kondisi --}}
                <p class="mb-2">
                    <strong>Kondisi:</strong>
                    {{ $barang->kondisi ?? '-' }}
                </p>

                {{-- Lokasi --}}
                <p class="mb-3">
                    <strong>Lokasi:</strong>
                    {{ $barang->lokasi ?? '-' }}
                </p>

                {{-- Status Ketersediaan --}}
                @if($stok > 0 && $barang->kondisi == 'Baik')

                    <span class="badge bg-success mb-3 align-self-start">
                        Tersedia
                    </span>

                    <a href="{{ route('peminjam.pengajuan') }}"
                       class="btn btn-dark w-100 mt-auto">

                        <i class="bi bi-plus-circle me-1"></i>
                        Ajukan Peminjaman

                    </a>

                @elseif($stok > 0)

                    <span class="badge bg-warning text-dark mb-3 align-self-start">
                        Perlu Pemeriksaan
                    </span>

                    <button class="btn btn-secondary w-100 mt-auto"
                            disabled>
                        Barang Tidak Dapat Dipinjam
                    </button>

                @else

                    <span class="badge bg-danger mb-3 align-self-start">
                        Tidak Tersedia
                    </span>

                    <button class="btn btn-secondary w-100 mt-auto"
                            disabled>
                        Stok Habis
                    </button>

                @endif

            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="content-card text-center py-5">

                <i class="bi bi-inbox text-muted"
                   style="font-size:50px;"></i>

                <h5 class="fw-bold mt-3">
                    Barang Tidak Ditemukan
                </h5>

                <p class="text-muted mb-0">
                    Belum ada barang yang tersedia sesuai pencarian.
                </p>

            </div>
        </div>

    @endforelse

</div>

{{-- Pagination --}}
@if($barangs->hasPages())
    <div class="mt-4">
        {{ $barangs->links() }}
    </div>
@endif

@endsection
