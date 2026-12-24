@extends('layouts.admin')

@section('title', 'Laporan Inventaris')
@section('page-title', 'Laporan Inventaris')

@section('content')

<style>
    .report-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .report-label {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .report-number {
        font-size: 28px;
        font-weight: 700;
        color: #212529;
        margin: 0;
    }

    .report-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f3f5;
        font-size: 20px;
    }

    .table th {
        background: #f8f9fa;
        white-space: nowrap;
    }

    @media print {
        body {
            background: #fff !important;
        }

        .sidebar,
        .topbar,
        .no-print,
        nav,
        .pagination {
            display: none !important;
        }

        .main-content,
        .content,
        .container-fluid {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .report-card {
            break-inside: avoid;
            border: 1px solid #ddd !important;
        }

        table {
            width: 100% !important;
            font-size: 11px !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .table th,
        .table td {
            padding: 6px !important;
        }

        h4 {
            margin-top: 15px;
        }
    }
</style>

<div class="container-fluid">

    {{-- Judul dan tombol cetak --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Inventaris Barang</h4>
            <p class="text-muted mb-0">
                Ringkasan data dan kondisi barang inventaris.
            </p>
        </div>

        <button type="button" onclick="window.print()" class="btn btn-dark no-print">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>

    {{-- Tanggal laporan --}}
    <div class="mb-3 text-muted">
        Tanggal laporan: {{ now()->translatedFormat('d F Y') }}
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="report-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="report-label">Jumlah Jenis Barang</div>
                        <p class="report-number">{{ $totalJenisBarang }}</p>
                    </div>
                    <div class="report-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="report-label">Total Seluruh Stok</div>
                        <p class="report-number">{{ number_format($totalStok, 0, ',', '.') }}</p>
                    </div>
                    <div class="report-icon">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="report-label">Kondisi Baik</div>
                        <p class="report-number">{{ $jumlahBaik }}</p>
                    </div>
                    <div class="report-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="report-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="report-label">Kondisi Rusak Ringan</div>
                        <p class="report-number">{{ $jumlahRusakRingan }}</p>
                    </div>
                    <div class="report-icon">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="report-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="report-label">Kondisi Rusak Berat</div>
                        <p class="report-number">{{ $jumlahRusakBerat }}</p>
                    </div>
                    <div class="report-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Rekap kategori --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Rekap Inventaris Berdasarkan Kategori</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="60">No.</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Jenis Barang</th>
                            <th>Total Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapKategori as $index => $kategori)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $kategori->nama_kategori }}</td>
                                <td>{{ $kategori->jumlah_jenis }}</td>
                                <td>{{ number_format($kategori->total_stok, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Filter data barang --}}
    <div class="card border-0 shadow-sm mb-4 no-print">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Filter Data Inventaris</h5>

            <form action="{{ route('admin.laporan.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Cari Barang</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Kode atau nama barang"
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option
                                    value="{{ $kategori->id }}"
                                    {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}
                                >
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select">
                            <option value="">Semua Kondisi</option>
                            <option value="Baik" {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>
                                Baik
                            </option>
                            <option value="Rusak Ringan" {{ request('kondisi') == 'Rusak Ringan' ? 'selected' : '' }}>
                                Rusak Ringan
                            </option>
                            <option value="Rusak Berat" {{ request('kondisi') == 'Rusak Berat' ? 'selected' : '' }}>
                                Rusak Berat
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-dark w-100">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                    </div>

                </div>
            </form>

            <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-secondary mt-3">
                Reset Filter
            </a>
        </div>
    </div>

    {{-- Tabel seluruh barang --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Detail Data Inventaris</h5>
                <span class="text-muted small">
                    {{ $barangs->total() }} data barang
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="55">No.</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangs as $index => $barang)
                            <tr>
                                <td>{{ $barangs->firstItem() + $index }}</td>
                                <td>{{ $barang->kode_barang }}</td>
                                <td>{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $barang->stok }}</td>
                                <td>
                                    @if ($barang->kondisi == 'Baik')
                                        <span class="badge bg-success">Baik</span>
                                    @elseif ($barang->kondisi == 'Rusak Ringan')
                                        <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                    @else
                                        <span class="badge bg-danger">Rusak Berat</span>
                                    @endif
                                </td>
                                <td>{{ $barang->lokasi ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Data inventaris tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 no-print">
                {{ $barangs->links() }}
            </div>

        </div>
    </div>

</div>

@endsection