@extends('layouts.admin')

@section('title', 'Data Pengguna')
@section('page-title', 'Data Pengguna')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Pengguna</h4>
            <p class="text-muted mb-0">Kelola data pengguna sistem.</p>
        </div>

        <a href="#" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pengguna
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" class="form-control"
                           placeholder="Cari nama atau email pengguna...">
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option value="">Semua Role</option>
                        <option>Admin</option>
                        <option>Petugas</option>
                        <option>Peminjam</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-primary w-100">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Administrator</td>
                            <td>admin@example.com</td>
                            <td><span class="badge bg-danger">Admin</span></td>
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
                            <td>Petugas Inventaris</td>
                            <td>petugas@example.com</td>
                            <td><span class="badge bg-primary">Petugas</span></td>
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
                            <td>Pengguna Contoh</td>
                            <td>peminjam@example.com</td>
                            <td><span class="badge bg-info text-dark">Peminjam</span></td>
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
    </div>
</div>
@endsection
