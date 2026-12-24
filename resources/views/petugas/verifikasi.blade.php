@extends('layouts.petugas')

@section('title', 'Verifikasi Peminjaman')
@section('page-title', 'Verifikasi Peminjaman')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-1">Verifikasi Peminjaman</h5>
    <p class="text-muted mb-0">
        Periksa dan tentukan persetujuan pengajuan peminjaman barang.
    </p>
</div>

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="content-card">
            <small class="text-muted">Menunggu Verifikasi</small>
            <h3 class="fw-bold mb-0">{{ $totalMenunggu }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-muted">Disetujui</small>
            <h3 class="fw-bold mb-0">
                {{ \App\Models\Peminjaman::where('status', 'Disetujui')->count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <small class="text-muted">Ditolak</small>
            <h3 class="fw-bold mb-0">
                {{ \App\Models\Peminjaman::where('status', 'Ditolak')->count() }}
            </h3>
        </div>
    </div>
</div>

{{-- Daftar Pengajuan --}}
<div class="content-card">

    <h5 class="fw-bold mb-3">Daftar Pengajuan Peminjaman</h5>

    {{-- Pencarian --}}
    <form action="{{ route('petugas.verifikasi') }}" method="GET"
        class="row g-2 mb-3">

        <div class="col-md-8">
            <input type="text"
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
            <a href="{{ route('petugas.verifikasi') }}"
                class="btn btn-outline-secondary w-100">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjamans as $index => $peminjaman)

                    <tr>
                        <td>
                            {{ $peminjamans->firstItem() + $index }}
                        </td>

                        <td>
                            {{ $peminjaman->user->name ?? '-' }}
                        </td>

                        <td>
                            @forelse($peminjaman->detailPeminjamans as $detail)
                                <div>{{ $detail->barang->nama_barang ?? $detail->barang->nama ?? '-' }}</div>
                            @empty
                                -
                            @endforelse
                        </td>

                        <td>
                            @forelse($peminjaman->detailPeminjamans as $detail)
                                <div>{{ $detail->jumlah ?? 0 }} Unit</div>
                            @empty
                                -
                            @endforelse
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
                            <span class="badge bg-warning text-dark">
                                {{ $peminjaman->status }}
                            </span>
                        </td>

                        <td>
                            <button class="btn btn-sm btn-dark"
                                data-bs-toggle="modal"
                                data-bs-target="#detail{{ $peminjaman->id }}">
                                <i class="bi bi-eye"></i> Periksa
                            </button>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada pengajuan peminjaman yang menunggu verifikasi.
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

{{-- Modal Detail dan Verifikasi --}}
@foreach($peminjamans as $peminjaman)

<div class="modal fade" id="detail{{ $peminjaman->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    Detail Pengajuan Peminjaman
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p>
                    <strong>Nama Peminjam:</strong>
                    {{ $peminjaman->user->name ?? '-' }}
                </p>

                <p>
                    <strong>Tanggal Pinjam:</strong>
                    {{ $peminjaman->tanggal_pinjam ?? '-' }}
                </p>

                <p>
                    <strong>Rencana Kembali:</strong>
                    {{ $peminjaman->tanggal_rencana_kembali ?? '-' }}
                </p>

                <p>
                    <strong>Keperluan:</strong>
                    {{ $peminjaman->keperluan ?? '-' }}
                </p>

                <hr>

                <h6 class="fw-bold">Barang yang Dipinjam</h6>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($peminjaman->detailPeminjamans as $detail)
                                <tr>
                                    <td>
                                        {{ $detail->barang->nama_barang ?? $detail->barang->nama ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $detail->jumlah ?? 0 }} Unit
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">
                                        Tidak ada detail barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <hr>

                {{-- Form Tolak --}}
                <form action="{{ route('petugas.verifikasi.reject', $peminjaman->id) }}"
                    method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Catatan Petugas jika Pengajuan Ditolak
                        </label>

                        <textarea name="catatan_petugas"
                            class="form-control"
                            rows="3"
                            placeholder="Tuliskan alasan penolakan..."
                            required></textarea>
                    </div>

                    <button type="submit"
                        class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menolak pengajuan ini?')">
                        <i class="bi bi-x-circle"></i> Tolak Pengajuan
                    </button>
                </form>

            </div>

            <div class="modal-footer">

                {{-- Form Setujui --}}
                <form action="{{ route('petugas.verifikasi.approve', $peminjaman->id) }}"
                    method="POST">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="btn btn-success"
                        onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')">
                        <i class="bi bi-check-circle"></i> Setujui Pengajuan
                    </button>

                </form>

                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Tutup
                </button>

            </div>

        </div>
    </div>
</div>

@endforeach

@endsection
