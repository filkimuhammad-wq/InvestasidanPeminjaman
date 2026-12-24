
@extends('layouts.petugas')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-1">Riwayat Transaksi Peminjaman</h5>
    <p class="text-muted mb-0">
        Informasi seluruh aktivitas transaksi inventaris.
    </p>
</div>

{{-- Statistik --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="content-card">
            <small class="text-muted">Total Transaksi</small>
            <h3 class="fw-bold mb-0">{{ $totalTransaksi }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card">
            <small class="text-muted">Disetujui</small>
            <h3 class="fw-bold mb-0">{{ $totalDisetujui }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card">
            <small class="text-muted">Ditolak</small>
            <h3 class="fw-bold mb-0">{{ $totalDitolak }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card">
            <small class="text-muted">Selesai</small>
            <h3 class="fw-bold mb-0">{{ $totalSelesai }}</h3>
        </div>
    </div>

</div>

<div class="content-card">

    <h5 class="fw-bold mb-3">Daftar Riwayat Transaksi</h5>

    {{-- Pencarian dan Filter --}}
    <form action="{{ route('petugas.riwayat') }}" method="GET">

        <div class="row g-2 mb-3">

            <div class="col-md-4">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari kode transaksi atau peminjam..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <input
                    type="date"
                    name="tanggal"
                    class="form-control"
                    value="{{ request('tanggal') }}">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>

                    <option value="Menunggu"
                        {{ request('status') == 'Menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="Disetujui"
                        {{ request('status') == 'Disetujui' ? 'selected' : '' }}>
                        Disetujui
                    </option>

                    <option value="Ditolak"
                        {{ request('status') == 'Ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>

                    <option value="Selesai"
                        {{ request('status') == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>

        </div>

        @if(request()->hasAny(['search', 'tanggal', 'status']))
            <div class="mb-3">
                <a href="{{ route('petugas.riwayat') }}"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset Filter
                </a>
            </div>
        @endif

    </form>

    {{-- Tabel Riwayat --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Nama Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($peminjamans as $peminjaman)

                    <tr>

                        <td>
                            {{ $peminjamans->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="fw-semibold">
                                PMJ-{{ str_pad($peminjaman->id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>

                        <td>
                            {{ $peminjaman->user->name ?? '-' }}
                        </td>

                        <td>
                            @foreach ($peminjaman->detailPeminjamans as $detail)
                                <div>
                                    {{ $detail->barang->nama_barang
                                        ?? $detail->barang->nama
                                        ?? $detail->barang->name
                                        ?? '-' }}
                                </div>
                            @endforeach
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_pinjam
                                ? $peminjaman->tanggal_pinjam->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            @php
                                $tanggalKembali = $peminjaman->tanggal_pengembalian
                                    ?? $peminjaman->tanggal_rencana_kembali;
                            @endphp

                            {{ $tanggalKembali
                                ? $tanggalKembali->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->detailPeminjamans->sum('jumlah') }}
                        </td>

                        <td>
                            @if ($peminjaman->status == 'Selesai')
                                <span class="badge bg-success">Selesai</span>

                            @elseif ($peminjaman->status == 'Disetujui')
                                <span class="badge bg-warning text-dark">Disetujui</span>

                            @elseif ($peminjaman->status == 'Ditolak')
                                <span class="badge bg-danger">Ditolak</span>

                            @elseif ($peminjaman->status == 'Menunggu')
                                <span class="badge bg-info text-dark">Menunggu</span>

                            @else
                                <span class="badge bg-secondary">
                                    {{ $peminjaman->status }}
                                </span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada data riwayat transaksi.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

        <small class="text-muted">
            Menampilkan {{ $peminjamans->count() }}
            dari {{ $peminjamans->total() }} transaksi
        </small>

        {{ $peminjamans->links() }}

    </div>

</div>

@endsection
