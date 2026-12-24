@extends('layouts.petugas')

@section('title', 'Data Kategori')
@section('page-title', 'Data Kategori')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Daftar Kategori Barang</h5>
        <p class="text-muted mb-0">
            Informasi kategori inventaris.
        </p>
    </div>
</div>

{{-- Tabel Kategori --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th>Jumlah Barang</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($kategoris as $kategori)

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
                                <span class="badge bg-primary">
                                    {{ $kategori->barangs_count }} Barang
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="text-center text-muted py-4">
                                Belum ada data kategori.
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
</div>

@endsection