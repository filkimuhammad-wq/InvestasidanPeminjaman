
@extends('layouts.peminjam')

@section('title', 'Dashboard Peminjam')
@section('page-title', 'Dashboard Peminjam')

@section('content')

{{-- Statistik --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card">
            <p class="text-muted mb-2">Total Peminjaman</p>
            <h3 class="fw-bold">{{ $totalPeminjaman }}</h3>
            <i class="bi bi-box-seam fs-2"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <p class="text-muted mb-2">Menunggu Persetujuan</p>
            <h3 class="fw-bold">{{ $peminjamanMenunggu }}</h3>
            <i class="bi bi-clock-history fs-2"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <p class="text-muted mb-2">Peminjaman Disetujui</p>
            <h3 class="fw-bold">{{ $peminjamanDisetujui }}</h3>
            <i class="bi bi-check-circle fs-2"></i>
        </div>
    </div>

</div>

{{-- Sambutan --}}
<div class="content-card mb-4">

    <h5 class="fw-bold mb-2">
        Selamat Datang di Sistem Inventaris!
    </h5>

    <p class="text-muted">
        Selamat datang di halaman peminjam.
        Melalui halaman ini, kamu dapat melihat barang yang tersedia,
        mengajukan peminjaman, dan memantau status peminjaman.
    </p>

    <a href="{{ url('/peminjam/barang') }}"
       class="btn btn-dark">

        <i class="bi bi-box-seam me-1"></i>
        Lihat Daftar Barang

    </a>

</div>

{{-- Aktivitas Terbaru --}}
<div class="content-card">

    <h5 class="fw-bold mb-3">Aktivitas Peminjaman Terbaru</h5>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($peminjamanTerbaru as $peminjaman)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @forelse ($peminjaman->detailPeminjamans as $detail)
                                <div>
                                    {{ $detail->barang->nama_barang ?? '-' }}
                                    ({{ $detail->jumlah }})
                                </div>
                            @empty
                                -
                            @endforelse
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_pinjam
                                ? $peminjaman->tanggal_pinjam->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_pengembalian
                                ? $peminjaman->tanggal_pengembalian->format('d-m-Y')
                                : ($peminjaman->tanggal_rencana_kembali
                                    ? $peminjaman->tanggal_rencana_kembali->format('d-m-Y')
                                    : '-') }}
                        </td>

                        <td>
                            @if ($peminjaman->status == 'Disetujui')
                                <span class="badge bg-success">Disetujui</span>

                            @elseif ($peminjaman->status == 'Menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>

                            @elseif ($peminjaman->status == 'Ditolak')
                                <span class="badge bg-danger">Ditolak</span>

                            @elseif ($peminjaman->status == 'Selesai')
                                <span class="badge bg-info text-dark">Selesai</span>

                            @else
                                <span class="badge bg-secondary">
                                    {{ $peminjaman->status }}
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada aktivitas peminjaman.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
