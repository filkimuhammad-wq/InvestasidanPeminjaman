
@extends('layouts.admin')

@section('title', 'Detail Barang')
@section('page-title', 'Detail Barang Inventaris')

@section('content')

<div class="content-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color:#102A43;">
                Detail Barang
            </h4>
            <p class="text-muted mb-0">
                Informasi lengkap barang inventaris.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.barang.edit', $barang->id) }}"
               class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Barang
            </a>

            <a href="{{ route('admin.barang.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    {{-- Informasi Barang --}}
    <div class="row g-3">

        <div class="col-md-6">
            <label class="text-muted">Kode Barang</label>
            <div class="fw-semibold">
                {{ $barang->kode_barang }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Nama Barang</label>
            <div class="fw-semibold">
                {{ $barang->nama_barang }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Kategori</label>
            <div class="fw-semibold">
                {{ $barang->kategori->nama_kategori ?? '-' }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Stok</label>
            <div>
                <span class="badge bg-primary fs-6">
                    {{ $barang->stok }}
                </span>
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Kondisi</label>
            <div>
                @if($barang->kondisi == 'Baik')
                    <span class="badge bg-success">Baik</span>
                @elseif($barang->kondisi == 'Rusak Ringan')
                    <span class="badge bg-warning text-dark">
                        Rusak Ringan
                    </span>
                @else
                    <span class="badge bg-danger">
                        Rusak Berat
                    </span>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Lokasi</label>
            <div class="fw-semibold">
                {{ $barang->lokasi ?? '-' }}
            </div>
        </div>

        <div class="col-12">
            <label class="text-muted">Deskripsi</label>
            <div class="p-3 bg-light rounded">
                {{ $barang->deskripsi ?? 'Tidak ada deskripsi.' }}
            </div>
        </div>

    </div>

    <hr class="my-4">

    {{-- Informasi Waktu --}}
    <h5 class="fw-bold mb-3">Informasi Pencatatan</h5>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="text-muted">Tanggal Dibuat</label>
            <div>
                {{ $barang->created_at?->format('d-m-Y H:i') ?? '-' }}
            </div>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Terakhir Diperbarui</label>
            <div>
                {{ $barang->updated_at?->format('d-m-Y H:i') ?? '-' }}
            </div>
        </div>
    </div>

</div>

@endsection
