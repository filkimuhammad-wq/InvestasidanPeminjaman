
@extends('layouts.admin')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang Inventaris')

@section('content')

<div class="content-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color:#102A43;">
                Data Barang
            </h4>
            <p class="text-muted mb-0">
                Kelola seluruh barang inventaris.
            </p>
        </div>

        <a href="{{ route('admin.barang.create') }}"
           class="btn text-white"
           style="background:#1769AA;">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Barang
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pencarian dan Filter --}}
    <form action="{{ route('admin.barang.index') }}" method="GET"
          class="row g-2 mb-4">

        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari kode atau nama barang..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="kategori_id" class="form-select">
                <option value="">Semua Kategori</option>

                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        @selected(request('kategori_id') == $kategori->id)>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i> Cari
            </button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('admin.barang.index') }}"
               class="btn btn-secondary w-100">
                Reset
            </a>
        </div>

    </form>

    {{-- Tabel Barang --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead style="background:#102A43; color:white;">
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($barangs as $barang)

                    <tr>
                        <td>
                            {{ $barangs->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="fw-semibold">
                                {{ $barang->kode_barang }}
                            </span>
                        </td>

                        <td>{{ $barang->nama_barang }}</td>

                        <td>
                            {{ $barang->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $barang->stok }}
                            </span>
                        </td>

                        <td>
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
                        </td>

                        <td>{{ $barang->lokasi ?? '-' }}</td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">

                                <a href="{{ route('admin.barang.show', $barang->id) }}"
                                   class="btn btn-sm btn-info text-white"
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('admin.barang.edit', $barang->id) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.barang.destroy', $barang->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">
                                Belum ada data barang.
                            </p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $barangs->links() }}
    </div>

</div>

@endsection
