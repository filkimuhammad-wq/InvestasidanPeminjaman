
@extends('layouts.admin')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h4 class="fw-bold" style="color:#102A43;">
            Data Peminjaman Barang
        </h4>
        <p class="text-muted">
            Kelola pengajuan peminjaman barang inventaris.
        </p>
    </div>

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

    <form method="GET"
          action="{{ route('admin.peminjaman.index') }}"
          class="row g-2 mb-4">

        <div class="col-md-6">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama peminjam..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-4">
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
            <button class="btn btn-primary w-100">
                Cari
            </button>
        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Jumlah Jenis Barang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($peminjamans as $peminjaman)

                    <tr>
                        <td>
                            {{ $peminjamans->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $peminjaman->user->name ?? '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_pinjam?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->tanggal_rencana_kembali?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->detailPeminjamans->count() }} jenis
                        </td>

                        <td>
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

                            <span class="badge bg-{{ $warna }}">
                                {{ $peminjaman->status }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route(
                                'admin.peminjaman.show',
                                $peminjaman->id
                            ) }}"
                               class="btn btn-sm btn-info text-white">
                                <i class="bi bi-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            class="text-center py-4 text-muted">
                            Belum ada data peminjaman.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $peminjamans->links() }}
    </div>

</div>

@endsection
