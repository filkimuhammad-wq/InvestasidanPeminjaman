
@extends('layouts.admin')

@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')

<div class="content-card">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1">Riwayat Peminjaman</h5>
            <small class="text-muted">
                Seluruh catatan transaksi peminjaman barang.
            </small>
        </div>

        <span class="badge bg-primary fs-6">
            Total: {{ $riwayat->total() }} Transaksi
        </span>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Pencarian dan Filter -->
    <form action="{{ route('admin.riwayat.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama atau email peminjam..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>

                @foreach($statuses as $status)
                    <option value="{{ $status }}"
                        @selected(request('status') == $status)>
                        {{ $status }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('admin.riwayat.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>

    </form>

    <!-- Tabel Riwayat -->
    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Pengembalian Aktual</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($riwayat as $peminjaman)

                    <tr>
                        <td>
                            {{ $riwayat->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>
                                {{ $peminjaman->user->name ?? 'Pengguna tidak ditemukan' }}
                            </strong>
                            <br>
                            <small class="text-muted">
                                {{ $peminjaman->user->email ?? '-' }}
                            </small>
                        </td>

                        <td>
                            @forelse($peminjaman->detailPeminjamans as $detail)
                                <div>
                                    {{ $detail->barang->nama_barang ?? 'Barang tidak ditemukan' }}
                                </div>
                            @empty
                                <span class="text-muted">Tidak ada rincian barang</span>
                            @endforelse
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_pinjam
                                ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_rencana_kembali
                                ? \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            @if($peminjaman->tanggal_pengembalian)
                                <span class="text-success fw-semibold">
                                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d/m/Y') }}
                                </span>
                            @elseif($peminjaman->pengembalian)
                                <span class="text-info">
                                    Tercatat
                                </span>
                            @else
                                <span class="text-muted">Belum dikembalikan</span>
                            @endif
                        </td>

                        <td>
                            @php
                                $warna = match($peminjaman->status) {
                                    'Menunggu' => 'warning',
                                    'Disetujui' => 'primary',
                                    'Ditolak' => 'danger',
                                    'Dikembalikan', 'Selesai' => 'success',
                                    default => 'secondary',
                                };
                            @endphp

                            <span class="badge bg-{{ $warna }}">
                                {{ $peminjaman->status }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.peminjaman.show', $peminjaman->id) }}"
                               class="btn btn-info btn-sm text-white">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-4">

                            <i class="bi bi-clock-history fs-1 text-muted"></i>

                            <p class="fw-bold mt-2 mb-1">
                                Belum Ada Riwayat Peminjaman
                            </p>

                            <small class="text-muted">
                                Transaksi peminjaman belum tersedia
                                atau tidak ditemukan.
                            </small>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    {{ $riwayat->links() }}

</div>

@endsection
