
@extends('layouts.admin')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #102A43;">
                Detail Kategori
            </h4>
            <p class="text-muted mb-0">
                Informasi kategori barang inventaris.
            </p>
        </div>

        <a href="{{ route('admin.kategori.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <label class="text-muted mb-1">Nama Kategori</label>
            <h5 class="fw-bold">
                {{ $kategori->nama_kategori }}
            </h5>
        </div>

        <div class="col-md-6">
            <label class="text-muted mb-1">Jumlah Barang</label>
            <h5 class="fw-bold">
                {{ $kategori->barangs->count() }} Barang
            </h5>
        </div>

        <div class="col-12">
            <label class="text-muted mb-1">Deskripsi</label>
            <p>
                {{ $kategori->deskripsi ?? 'Tidak ada deskripsi.' }}
            </p>
        </div>

    </div>

    <hr>

    <h5 class="fw-bold mb-3">Daftar Barang dalam Kategori</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead style="background: #E8EEF5;">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kode Barang</th>
                    <th>Stok</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategori->barangs as $barang)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->kode_barang ?? '-' }}</td>
                        <td>{{ $barang->stok ?? 0 }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            Belum ada barang dalam kategori ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
           class="btn btn-warning">
            <i class="bi bi-pencil-square me-2"></i>
            Edit Kategori
        </a>
    </div>

</div>

@endsection
