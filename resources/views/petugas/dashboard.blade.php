@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas')

@section('content')

{{-- Sambutan --}}
<div class="content-card mb-4"
     style="background: linear-gradient(120deg, #102A43, #1769AA); color: white; border: none;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-2" style="color: #FFFFFF ">Selamat Datang, Petugas!</h4>
            <p class="mb-0" style="color: #FFFFFF;">
                Kelola inventaris, verifikasi peminjaman, dan pengembalian barang
                dengan mudah melalui dashboard ini.
            </p>
        </div>
        <i class="bi bi-person-workspace" style="font-size: 55px; opacity: .8;"></i>
    </div>
</div>

{{-- Statistik --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-2">Total Barang</p>
                    <h2 class="fw-bold mb-1" style="color: #102A43;">
                        {{ $totalBarang }}
                    </h2>
                    <small class="text-muted">Barang inventaris</small>
                </div>
                <div class="rounded-3 p-3"
                     style="background: #E8EEF5; color: #1769AA;">
                    <i class="bi bi-box-seam fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-2">Menunggu Verifikasi</p>
                    <h2 class="fw-bold mb-1" style="color: #1769AA;">
                        {{ $peminjamanMenunggu }}
                    </h2>
                    <small class="text-muted">Pengajuan peminjaman</small>
                </div>
                <div class="rounded-3 p-3"
                     style="background: #EAF3FC; color: #1769AA;">
                    <i class="bi bi-clock-history fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-2">Total Pengembalian</p>
                    <h2 class="fw-bold mb-1" style="color: #14B8A6;">
                        {{ $totalPengembalian }}
                    </h2>
                    <small class="text-muted">Data pengembalian barang</small>
                </div>
                <div class="rounded-3 p-3"
                     style="background: #E6F8F5; color: #14B8A6;">
                    <i class="bi bi-arrow-return-left fs-2"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Aktivitas Terbaru --}}
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1" style="color: #102A43;">
                Aktivitas Peminjaman Terbaru
            </h5>
            <small class="text-muted">Ringkasan pengajuan peminjaman barang</small>
        </div>
        <span class="badge rounded-pill px-3 py-2"
              style="background: #E8EEF5; color: #1769AA;">
            {{ $peminjamanTerbaru->count() }} Aktivitas
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr style="background: #E8EEF5;">
                    <th class="py-3">No</th>
                    <th class="py-3">Nama Peminjam</th>
                    <th class="py-3">Nama Barang</th>
                    <th class="py-3">Tanggal Pengajuan</th>
                    <th class="py-3">Status</th>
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
                            @forelse ($peminjaman->detailPeminjamans as $detail)
                                <div>
                                    {{ $detail->barang->nama_barang ?? '-' }}
                                </div>
                            @empty
                                -
                            @endforelse
                        </td>

                        <td>
                            {{ $peminjaman->created_at
                                ? $peminjaman->created_at->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            @php
                                $warna = match ($peminjaman->status) {
                                    'Menunggu' => ['#FFF3CD', '#856404'],
                                    'Disetujui' => ['#D1F2EB', '#0F766E'],
                                    'Ditolak' => ['#F8D7DA', '#842029'],
                                    'Dikembalikan', 'Selesai' => ['#D1E7DD', '#0F5132'],
                                    default => ['#E8EEF5', '#1769AA'],
                                };
                            @endphp

                            <span class="badge rounded-pill px-3 py-2"
                                  style="background: {{ $warna[0] }}; color: {{ $warna[1] }};">
                                {{ $peminjaman->status }}
                            </span>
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