
@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h4 class="fw-bold" style="color: #102A43;">
            Tambah Kategori Barang
        </h4>
        <p class="text-muted mb-0">
            Masukkan informasi kategori barang inventaris.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input kamu:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf

        <div class="mb-3">
    <label class="form-label fw-semibold">
        Nama Kategori <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="nama_kategori"
        class="form-control @error('nama_kategori') is-invalid @enderror"
        value="{{ old('nama_kategori') }}"
        placeholder="Contoh: Elektronik"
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
                placeholder="Masukkan deskripsi kategori..."
            >{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn text-white"
                    style="background: #1769AA;">
                <i class="bi bi-save me-2"></i>
                Simpan Kategori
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
