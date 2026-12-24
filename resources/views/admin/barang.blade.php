@extends('layouts.admin')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')

<div class="container-fluid">

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="content-card p-3">
                <div class="text-muted small">Total Jenis Barang</div>
                <h3 class="fw-bold mb-0">120</h3>
                <small class="text-primary">Seluruh inventaris</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="content-card p-3">
                <div class="text-muted small">Total Stok</div>
                <h3 class="fw-bold mb-0">450</h3>
                <small class="text-success">Unit barang</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="content-card p-3">
                <div class="text-muted small">Barang Tersedia</div>
                <h3 class="fw-bold mb-0">380</h3>
                <small class="text-success">Siap dipinjam</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="content-card p-3">
                <div class="text-muted small">Barang Dipinjam</div>
                <h3 class="fw-bold mb-0">70</h3>
                <small class="text-warning">Sedang digunakan</small>
            </div>
        </div>

    </div>

    {{-- Tabel Barang --}}
    <div class="content-card p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">Daftar Barang Inventaris</h5>
                <p class="text-muted small mb-0">
                    Kelola seluruh data barang inventaris.
                </p>
            </div>

            <button class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#modalTambahBarang">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Barang
            </button>

        </div>

        {{-- Pencarian dan Filter --}}
        <div class="row g-2 mb-3">

            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control"
                        placeholder="Cari nama atau kode barang...">
                </div>
            </div>

            <div class="col-md-3">
                <select class="form-select">
                    <option value="">Semua Kategori</option>
                    <option>Elektronik</option>
                    <option>Peralatan Kantor</option>
                    <option>Furniture</option>
                </select>
            </div>

            <div class="col-md-3">
                <select class="form-select">
                    <option value="">Semua Kondisi</option>
                    <option>Baik</option>
                    <option>Rusak Ringan</option>
                    <option>Rusak Berat</option>
                </select>
            </div>

        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Total Stok</th>
                        <th>Tersedia</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>1</td>
                        <td>BRG-001</td>
                        <td>Laptop Lenovo</td>
                        <td>Elektronik</td>
                        <td>20</td>
                        <td>15</td>
                        <td>
                            <span class="badge bg-success">Baik</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditBarang">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>BRG-002</td>
                        <td>Proyektor Epson</td>
                        <td>Elektronik</td>
                        <td>10</td>
                        <td>7</td>
                        <td>
                            <span class="badge bg-success">Baik</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditBarang">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>BRG-003</td>
                        <td>Kursi Kantor</td>
                        <td>Furniture</td>
                        <td>50</td>
                        <td>45</td>
                        <td>
                            <span class="badge bg-success">Baik</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditBarang">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>BRG-004</td>
                        <td>Printer Canon</td>
                        <td>Elektronik</td>
                        <td>8</td>
                        <td>5</td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                Rusak Ringan
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditBarang">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">Menampilkan 4 dari 120 data</small>

            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled">
                        <a class="page-link">Sebelumnya</a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link">1</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link">Selanjutnya</a>
                    </li>
                </ul>
            </nav>
        </div>

    </div>
</div>

{{-- Modal Tambah Barang --}}
<div class="modal fade" id="modalTambahBarang" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Barang</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" class="form-control"
                            placeholder="Contoh: BRG-005">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" class="form-control"
                            placeholder="Masukkan nama barang">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <select class="form-select">
                            <option value="">Pilih kategori</option>
                            <option>Elektronik</option>
                            <option>Peralatan Kantor</option>
                            <option>Furniture</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jumlah Stok</label>
                        <input type="number" class="form-control"
                            placeholder="Masukkan jumlah stok">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kondisi Barang</label>
                        <select class="form-select">
                            <option value="">Pilih kondisi</option>
                            <option>Baik</option>
                            <option>Rusak Ringan</option>
                            <option>Rusak Berat</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Lokasi Penyimpanan</label>
                        <input type="text" class="form-control"
                            placeholder="Contoh: Ruang Inventaris">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" rows="3"
                            placeholder="Keterangan barang"></textarea>
                    </div>

                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" class="btn btn-primary">
                    Simpan Barang
                </button>
            </div>

        </div>
    </div>
</div>

{{-- Modal Edit Barang --}}
<div class="modal fade" id="modalEditBarang" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Barang</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" class="form-control"
                            value="BRG-001">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" class="form-control"
                            value="Laptop Lenovo">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <select class="form-select">
                            <option>Elektronik</option>
                            <option>Peralatan Kantor</option>
                            <option>Furniture</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jumlah Stok</label>
                        <input type="number" class="form-control" value="20">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kondisi Barang</label>
                        <select class="form-select">
                            <option>Baik</option>
                            <option>Rusak Ringan</option>
                            <option>Rusak Berat</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Lokasi Penyimpanan</label>
                        <input type="text" class="form-control"
                            value="Ruang Inventaris">
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>

        </div>
    </div>
</div>

@endsection