@extends('layouts.petugas')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Daftar Inventaris Barang</h5>
        <p class="text-muted mb-0">Kelola informasi dan ketersediaan barang.</p>
    </div>
    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalBarang">
        <i class="bi bi-plus-lg"></i> Tambah Barang
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Total Barang</small>
            <h3 class="fw-bold mb-0">120</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Barang Tersedia</small>
            <h3 class="fw-bold mb-0">95</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Sedang Dipinjam</small>
            <h3 class="fw-bold mb-0">25</h3>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <input type="text" class="form-control mb-3" placeholder="Cari nama atau kode barang...">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>BRG001</td>
                        <td>Laptop</td>
                        <td>Elektronik</td>
                        <td>20</td>
                        <td>Baik</td>
                        <td><span class="badge bg-success">Tersedia</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>BRG002</td>
                        <td>Proyektor</td>
                        <td>Elektronik</td>
                        <td>5</td>
                        <td>Baik</td>
                        <td><span class="badge bg-warning text-dark">Dipinjam</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>BRG003</td>
                        <td>Meja</td>
                        <td>Furniture</td>
                        <td>15</td>
                        <td>Baik</td>
                        <td><span class="badge bg-success">Tersedia</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBarang" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" class="form-control" placeholder="Contoh: BRG004">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" placeholder="Nama barang">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <select class="form-select">
                            <option selected disabled>Pilih kategori</option>
                            <option>Elektronik</option>
                            <option>Peralatan Kantor</option>
                            <option>Furniture</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control" placeholder="Jumlah barang">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kondisi</label>
                        <select class="form-select">
                            <option>Baik</option>
                            <option>Rusak Ringan</option>
                            <option>Rusak Berat</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lokasi</label>
                        <input type="text" class="form-control" placeholder="Lokasi penyimpanan">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-dark" data-bs-dismiss="modal">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection