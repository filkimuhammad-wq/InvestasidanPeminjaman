@extends('layouts.peminjam')

@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-1">Riwayat Peminjaman</h5>
    <p class="text-muted mb-0">
        Lihat seluruh riwayat transaksi peminjaman barang.
    </p>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- RINGKASAN --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card h-100">
            <small class="text-muted">Total Transaksi</small>
            <h3 class="fw-bold mb-0">{{ $totalTransaksi }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card h-100">
            <small class="text-muted">Dikembalikan</small>
            <h3 class="fw-bold text-success mb-0">
                {{ $totalDikembalikan }}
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

{{-- DAFTAR RIWAYAT --}}
<div class="content-card">

    <h5 class="fw-bold mb-3">Daftar Riwayat Transaksi</h5>

    {{-- PENCARIAN DAN FILTER --}}
    <form action="{{ route('peminjam.riwayat') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ request('search') }}"
                   placeholder="Cari nama barang atau kode transaksi...">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>

                <option value="Dikembalikan"
                    @selected(request('status') == 'Dikembalikan')>
                    Dikembalikan
                </option>

                <option value="Ditolak"
                    @selected(request('status') == 'Ditolak')>
                    Ditolak
                </option>
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-dark w-100">
                <i class="bi bi-search me-1"></i>
                Cari
            </button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('peminjam.riwayat') }}"
               class="btn btn-outline-secondary w-100">
                Reset
            </a>
        </div>

    </form>

    {{-- TABEL RIWAYAT --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($riwayats as $riwayat)

                    @php
                        $warna = $riwayat->status == 'Dikembalikan'
                            ? 'success'
                            : 'danger';
                    @endphp

                    <tr>

                        <td>
                            {{ $riwayats->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="fw-semibold">
                                PMJ-{{ str_pad($riwayat->id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>

                        <td>
                            @foreach($riwayat->detailPeminjamans as $detail)
                                <div class="mb-1">
                                    {{ $detail->barang->nama_barang ?? 'Barang tidak ditemukan' }}
                                </div>
                            @endforeach
                        </td>

                        <td>
                            @foreach($riwayat->detailPeminjamans as $detail)
                                <div class="mb-1">
                                    {{ $detail->jumlah }} Unit
                                </div>
                            @endforeach
                        </td>

                        <td>
                            {{ $riwayat->tanggal_pinjam
                                ? \Carbon\Carbon::parse($riwayat->tanggal_pinjam)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $riwayat->tanggal_pengembalian
                                ? \Carbon\Carbon::parse($riwayat->tanggal_pengembalian)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            <span class="badge bg-{{ $warna }}">
                                {{ $riwayat->status }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-5">

                            <i class="bi bi-inbox text-muted"
                               style="font-size: 45px;"></i>

                            <h6 class="fw-bold mt-3">
                                Belum Ada Riwayat Peminjaman
                            </h6>

                            <p class="text-muted mb-3">
                                Belum terdapat transaksi peminjaman
                                yang selesai atau ditolak.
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
        {{ $riwayats->links() }}
    </div>

</div>

@endsection
