@extends('layouts.petugas')

@section('title', 'Pengembalian Barang')
@section('page-title', 'Pengembalian Barang')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-1">Pengembalian Barang</h5>
    <p class="text-muted mb-0">
        Kelola dan periksa barang yang dikembalikan oleh peminjam.
    </p>
</div>

{{-- Pesan Notifikasi --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Statistik --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-muted">Menunggu Pengembalian</small>
            <h3 class="fw-bold mb-0">
                {{ $menungguPengembalian }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-muted">Sudah Dikembalikan</small>
            <h3 class="fw-bold mb-0 text-success">
                {{ $totalDikembalikan }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-muted">Terlambat</small>
            <h3 class="fw-bold mb-0 text-danger">
                {{ $peminjamans->getCollection()->filter(function ($item) {
                    return $item->tanggal_rencana_kembali &&
                        \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->startOfDay()->lt(now()->startOfDay());
                })->count() }}
            </h3>
        </div>
    </div>

</div>

{{-- Daftar Pengembalian --}}
<div class="content-card">

    <h5 class="fw-bold mb-3">Daftar Pengembalian</h5>

    {{-- Pencarian --}}
    <form action="{{ route('petugas.pengembalian') }}" method="GET">
        <div class="row g-2 mb-3">

            <div class="col-md-8">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama peminjam..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>

            <div class="col-md-2">
                <a href="{{ route('petugas.pengembalian') }}"
                   class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>

        </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($peminjamans as $peminjaman)

                    @php
                        $terlambat = $peminjaman->tanggal_rencana_kembali &&
                            \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->startOfDay()->lt(now()->startOfDay());
                    @endphp

                    <tr>
                        <td>
                            {{ $peminjamans->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $peminjaman->user->name ?? '-' }}
                        </td>

                        <td>
                            @foreach ($peminjaman->detailPeminjamans as $detail)
                                <div>
                                    {{ $detail->barang->nama_barang ?? '-' }}
                                </div>
                            @endforeach
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_pinjam
                                ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_rencana_kembali
                                ? \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            @if ($terlambat)
                                <span class="badge bg-danger">Terlambat</span>
                            @else
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @endif
                        </td>

                        <td>
                            <button
                                class="btn btn-sm btn-dark"
                                data-bs-toggle="modal"
                                data-bs-target="#modalPengembalian{{ $peminjaman->id }}">

                                <i class="bi bi-clipboard-check"></i>
                                Periksa
                            </button>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada barang yang menunggu pengembalian.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $peminjamans->links() }}
    </div>

</div>


{{-- MODAL PEMERIKSAAN --}}
@foreach ($peminjamans as $peminjaman)

<div class="modal fade"
     id="modalPengembalian{{ $peminjaman->id }}"
     tabindex="-1">

    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('petugas.pengembalian.update', $peminjaman->id) }}"
                  method="POST">

                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        Pemeriksaan Pengembalian
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <p>
                        <strong>Nama Peminjam:</strong>
                        {{ $peminjaman->user->name ?? '-' }}
                    </p>

                    <p>
                        <strong>Tanggal Pinjam:</strong>
                        {{ $peminjaman->tanggal_pinjam
                            ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')
                            : '-' }}
                    </p>

                    <p>
                        <strong>Batas Kembali:</strong>
                        {{ $peminjaman->tanggal_rencana_kembali
                            ? \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->format('d-m-Y')
                            : '-' }}
                    </p>

                    <hr>

                    <strong>Daftar Barang:</strong>

                    @foreach ($peminjaman->detailPeminjamans as $detail)
                        <div class="mb-2">
                            <i class="bi bi-box-seam"></i>
                            {{ $detail->barang->nama_barang ?? '-' }}
                        </div>
                    @endforeach

                    <hr>

                    <div class="mb-3">
                        <label class="form-label">
                            Kondisi Barang Setelah Dikembalikan
                        </label>

                        <select name="kondisi" class="form-select" required>
                            <option value="">Pilih kondisi</option>
                            <option value="Baik">Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Catatan Pengembalian
                        </label>

                        <textarea
                            name="catatan"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan catatan pemeriksaan"></textarea>
                    </div>

                    <div class="alert alert-info mb-0">
                        <small>
                            Tanggal pengembalian akan dicatat otomatis
                            ketika petugas mengonfirmasi pengembalian.
                        </small>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i>
                        Konfirmasi Pengembalian
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endforeach

@endsection
