@extends('layouts.petugas')

@section('title', 'Data Peminjam')
@section('page-title', 'Data Peminjam')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <h5 class="fw-bold mb-1">Data Peminjam</h5>
    <p class="text-muted mb-0">
        Informasi pengguna yang terdaftar sebagai peminjam barang.
    </p>
</div>

{{-- Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-2">Total Peminjam</p>
                    <h2 class="fw-bold mb-0" style="color: #102A43;">
                        {{ $totalPeminjam }}
                    </h2>
                    <small class="text-muted">Pengguna terdaftar</small>
                </div>

                <div class="rounded-3 p-3"
                     style="background: #E8EEF5; color: #1769AA;">
                    <i class="bi bi-people fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Data Peminjam --}}
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1" style="color: #102A43;">
                Daftar Pengguna Peminjam
            </h5>
            <small class="text-muted">
                Data diambil dari pengguna dengan role peminjam.
            </small>
        </div>
    </div>

    {{-- Pencarian --}}
    <form action="{{ route('petugas.peminjam') }}" method="GET" class="mb-3">
        <div class="row g-2">
            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama atau email peminjam..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-search"></i> Cari
                </button>

                <a href="{{ route('petugas.peminjam') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr style="background: #E8EEF5;">
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Terdaftar</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($peminjams as $peminjam)
                    <tr>
                        <td>
                            {{ $peminjams->firstItem() + $loop->index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $peminjam->name }}
                        </td>

                        <td>
                            {{ $peminjam->email }}
                        </td>

                        <td>
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background: #E8EEF5; color: #1769AA;">
                                Peminjam
                            </span>
                        </td>

                        <td>
                            {{ $peminjam->created_at?->format('d-m-Y') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada data peminjam.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $peminjams->links() }}
    </div>

</div>

@endsection
