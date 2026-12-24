
@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h4 class="fw-bold" style="color: #102A43;">
            Edit Kategori Barang
        </h4>
        <p class="text-muted mb-0">
            Perbarui informasi kategori barang inventaris.
        </p>
    </div>

    <form action="{{ route('admin.kategori.update', $kategori->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Kategori <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nama_kategori"
                class="form-control @error('nama_kategori') is-invalid @enderror"
                value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                placeholder="Masukkan nama kategori"
                required
            >

            @error('nama_kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi</label>

            <textarea
                name="deskripsi"
                rows="4"
                class="form-control @error('deskripsi') is-invalid @enderror"
                placeholder="Masukkan deskripsi kategori"
            >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit"
                    class="btn text-white"
                    style="background: #1769AA;">
                <i class="bi bi-save me-2"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.kategori.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
