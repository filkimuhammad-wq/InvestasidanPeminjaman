
@extends('layouts.admin')

@section('title', 'Data Kategori')
@section('page-title', 'Data Kategori')

@section('content')

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Kategori Barang</h4>
        <p class="text-muted mb-0">
            Kelola kategori barang inventaris.
        </p>
    </div>

    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Kategori
    </button>
</div>

<!-- STATISTIK KATEGORI -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-2">Total Kategori</p>
                    <h3 class="fw-bold">8</h3>
                </div>
                <i class="bi bi-tags fs-1 text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-2">Kategori Aktif</p>
                    <h3 class="fw-bold">7</h3>
                </div>
                <i class="bi bi-check-circle fs-1 text-success"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-2">Kategori Nonaktif</p>
                    <h3 class="fw-bold">1</h3>
                </div>
                <i class="bi bi-x-circle fs-1 text-danger"></i>
            </div>
        </div>
    </div>

</div>

<!-- TABEL KATEGORI -->
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Kategori</h5>
    </div>

    <div class="row mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control"
                       placeholder="Cari kategori barang...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th>Jumlah Barang</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>KTG001</td>
                    <td>Komputer</td>
                    <td>Perangkat komputer dan laptop</td>
                    <td>35 Barang</td>
                    <td><span class="badge bg-success">Aktif</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>KTG002</td>
                    <td>Elektronik</td>
                    <td>Peralatan elektronik</td>
                    <td>28 Barang</td>
                    <td><span class="badge bg-success">Aktif</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>KTG003</td>
                    <td>Alat Ukur</td>
                    <td>Peralatan pengukuran</td>
                    <td>22 Barang</td>
                    <td><span class="badge bg-success">Aktif</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>KTG004</td>
                    <td>Aksesori</td>
                    <td>Perlengkapan pendukung</td>
                    <td>15 Barang</td>
                    <td><span class="badge bg-success">Aktif</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning">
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

</div>

<!-- MODAL TAMBAH KATEGORI -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <label class="form-label">Kode Kategori</label>
                    <input type="text" class="form-control"
                           placeholder="Contoh: KTG005">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control"
                           placeholder="Masukkan nama kategori">
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea class="form-control" rows="3"
                              placeholder="Masukkan keterangan kategori"></textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-dark">
                    Simpan
                </button>
            </div>

        </div>
    </div>
</div>

@endsection
