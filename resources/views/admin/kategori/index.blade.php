
@extends('layouts.admin')

@section('title', 'Data Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')

<div class="content-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #102A43;">
                Data Kategori Barang
            </h4>
            <p class="text-muted mb-0">
                Kelola kategori barang inventaris.
            </p>
        </div>

        <a href="{{ route('admin.kategori.create') }}"
           class="btn text-white"
           style="background: #1769AA;">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Kategori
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

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead style="background: #E8EEF5;">
                <tr>
                    <th width="7%">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th width="15%">Jumlah Barang</th>
                    <th width="20%" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategoris as $kategori)
                    <tr>
                        <td>
                            {{ $kategoris->firstItem() + $loop->index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $kategori->nama_kategori }}
                        </td>

                        <td>
                            {{ $kategori->deskripsi ?? '-' }}
                        </td>

                        <td>
                            <span class="badge rounded-pill"
                                  style="background: #E8EEF5; color: #1769AA;">
                                {{ $kategori->barangs_count ?? $kategori->barangs->count() }}
                                Barang
                            </span>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('admin.kategori.show', $kategori->id) }}"
                               class="btn btn-sm btn-info text-white"
                               title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                               class="btn btn-sm btn-warning"
                               title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">
                                Belum ada data kategori.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $kategoris->links() }}
    </div>

</div>

@endsection
