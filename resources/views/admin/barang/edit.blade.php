
@extends('layouts.admin')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang Inventaris')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h4 class="fw-bold" style="color:#102A43;">
            Edit Barang
        </h4>
        <p class="text-muted mb-0">
            Perbarui informasi barang inventaris.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.barang.update', $barang->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>

            <select name="kategori_id" class="form-select" required>
                <option value="">Pilih Kategori</option>

                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kode Barang</label>
            <input type="text"
                   name="kode_barang"
                   class="form-control"
                   value="{{ old('kode_barang', $barang->kode_barang) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Barang</label>
            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   value="{{ old('nama_barang', $barang->nama_barang) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Stok</label>
            <input type="number"
                   name="stok"
                   class="form-control"
                   min="0"
                   value="{{ old('stok', $barang->stok) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kondisi</label>

            <select name="kondisi" class="form-select" required>
                @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisi)
                    <option value="{{ $kondisi }}"
                        {{ old('kondisi', $barang->kondisi) == $kondisi ? 'selected' : '' }}>
                        {{ $kondisi }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Lokasi</label>
            <input type="text"
                   name="lokasi"
                   class="form-control"
                   value="{{ old('lokasi', $barang->lokasi) }}">
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="4">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
        </div>

        <button type="submit" class="btn text-white"
                style="background:#1769AA;">
            <i class="bi bi-save me-2"></i>
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.barang.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
