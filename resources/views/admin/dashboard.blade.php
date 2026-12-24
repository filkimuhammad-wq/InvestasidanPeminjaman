
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="content-card">
            <p class="text-muted mb-2">Total Barang</p>
            <h3 class="fw-bold">{{ $totalBarang }}</h3>
            <i class="bi bi-box-seam fs-2 text-primary"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card">
            <p class="text-muted mb-2">Total Kategori</p>
            <h3 class="fw-bold">{{ $totalKategori }}</h3>
            <i class="bi bi-tags fs-2 text-success"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card">
            <p class="text-muted mb-2">Total Peminjaman</p>
            <h3 class="fw-bold">{{ $totalPeminjaman }}</h3>
            <i class="bi bi-arrow-left-right fs-2 text-warning"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card">
            <p class="text-muted mb-2">Menunggu Verifikasi</p>
            <h3 class="fw-bold">{{ $peminjamanMenunggu }}</h3>
            <i class="bi bi-clock fs-2 text-danger"></i>
        </div>
    </div>

</div>

<div class="content-card mb-4">

    <h5 class="fw-bold mb-3">Total Pengembalian</h5>

    <h3 class="fw-bold text-success">
        {{ $totalPengembalian }}
    </h3>

</div>

<div class="content-card">

    <h5 class="fw-bold mb-3">
        Aktivitas Peminjaman Terbaru
    </h5>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($peminjamanTerbaru as $peminjaman)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $peminjaman->user->name ?? '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_pinjam?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->status }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Belum ada aktivitas peminjaman.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
