@extends('layouts.peminjam')

@section('title', 'Status Peminjaman')
@section('page-title', 'Status Peminjaman')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-1">Status Peminjaman</h5>
    <p class="text-muted mb-0">
        Pantau perkembangan pengajuan peminjaman barang inventaris kampus.
    </p>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- RINGKASAN STATUS --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card h-100">
            <small class="text-muted">Menunggu Verifikasi</small>
            <h3 class="fw-bold text-warning mb-0">
                {{ $totalMenunggu }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card h-100">
            <small class="text-muted">Disetujui / Dipinjam</small>
            <h3 class="fw-bold text-primary mb-0">
                {{ $totalDisetujui }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card h-100">
            <small class="text-muted">Ditolak</small>
            <h3 class="fw-bold text-danger mb-0">
                {{ $totalDitolak }}
            </h3>
        </div>
    </div>

</div>

{{-- DAFTAR PENGAJUAN --}}
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Daftar Pengajuan</h5>
            <small class="text-muted">
                Informasi pengajuan peminjaman barang kamu.
            </small>
        </div>
    </div>

    {{-- FILTER --}}
    <form action="{{ route('peminjam.status') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-8">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>

                @foreach([
                    'Menunggu',
                    'Disetujui',
                    'Ditolak',
                    'Dipinjam',
                    'Dikembalikan',
                    'Terlambat'
                ] as $status)
                    <option value="{{ $status }}"
                        @selected(request('status') == $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-dark w-100">
                <i class="bi bi-search me-1"></i>
                Filter
            </button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('peminjam.status') }}"
               class="btn btn-outline-secondary w-100">
                Reset
            </a>
        </div>

    </form>

    {{-- TABEL --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status</th>
                    <th>Catatan Petugas</th>
                </tr>
            </thead>

            <tbody>

                @forelse($peminjamans as $peminjaman)

                    @php
                        $warna = match($peminjaman->status) {
                            'Menunggu' => 'warning',
                            'Disetujui' => 'info',
                            'Dipinjam' => 'primary',
                            'Dikembalikan' => 'success',
                            'Ditolak' => 'danger',
                            'Terlambat' => 'danger',
                            default => 'secondary'
                        };
                    @endphp

                    <tr>

                        <td>
                            {{ $peminjamans->firstItem() + $loop->index }}
                        </td>

                        <td>
                            PMJ-{{ str_pad($peminjaman->id, 3, '0', STR_PAD_LEFT) }}
                        </td>

                        <td>
                            @foreach($peminjaman->detailPeminjamans as $detail)
                                <div class="mb-1">
                                    {{ $detail->barang->nama_barang ?? 'Barang tidak ditemukan' }}
                                </div>
                            @endforeach
                        </td>

                        <td>
                            @foreach($peminjaman->detailPeminjamans as $detail)
                                <div class="mb-1">
                                    {{ $detail->jumlah }} Unit
                                </div>
                            @endforeach
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_pinjam
                                ? $peminjaman->tanggal_pinjam->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_rencana_kembali
                                ? $peminjaman->tanggal_rencana_kembali->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            <span class="badge bg-{{ $warna }}">
                                {{ $peminjaman->status }}
                            </span>
                        </td>

                        <td>
                            {{ $peminjaman->catatan_petugas ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-5">

                            <i class="bi bi-inbox text-muted"
                               style="font-size: 45px;"></i>

                            <h6 class="fw-bold mt-3">
                                Belum Ada Pengajuan
                            </h6>

                            <p class="text-muted mb-3">
                                Kamu belum memiliki pengajuan peminjaman.
                            </p>

                            <a href="{{ route('peminjam.barang') }}"
                               class="btn btn-dark">
                                <i class="bi bi-box-seam me-1"></i>
                                Lihat Daftar Barang
                            </a>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-3">
        {{ $peminjamans->links() }}
    </div>

</div>

@endsection
