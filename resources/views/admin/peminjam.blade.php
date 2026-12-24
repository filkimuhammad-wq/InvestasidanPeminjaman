
@extends('layouts.admin')

@section('title', 'Data Peminjam')
@section('page-title', 'Data Peminjam')

@section('content')

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Peminjam</h4>
        <p class="text-muted mb-0">
            Kelola informasi pengguna yang melakukan peminjaman barang.
        </p>
    </div>

    <button class="btn btn-dark" data-bs-toggle="modal"
        data-bs-target="#modalTambahPeminjam">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Peminjam
    </button>
</div>

<!-- STATISTIK -->
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="content-card p-3">
            <p class="text-muted mb-2">Total Peminjam</p>
            <h3 class="fw-bold mb-0">35</h3>
            <small class="text-primary">Seluruh peminjam</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card p-3">
            <p class="text-muted mb-2">Peminjam Aktif</p>
            <h3 class="fw-bold mb-0">25</h3>
            <small class="text-success">Terdaftar aktif</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card p-3">
            <p class="text-muted mb-2">Sedang Meminjam</p>
            <h3 class="fw-bold mb-0">12</h3>
            <small class="text-warning">Memiliki transaksi aktif</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card p-3">
            <p class="text-muted mb-2">Nonaktif</p>
            <h3 class="fw-bold mb-0">3</h3>
            <small class="text-danger">Akun nonaktif</small>
        </div>
    </div>

</div>

<!-- TABEL PEMINJAM -->
<div class="content-card p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Peminjam</h5>
    </div>

    <!-- PENCARIAN DAN FILTER -->
    <div class="row g-2 mb-3">

        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control"
                    placeholder="Cari nama atau NIM/NIP...">
            </div>
        </div>

        <div class="col-md-3">
            <select class="form-select">
                <option value="">Semua Status</option>
                <option>Aktif</option>
                <option>Nonaktif</option>
            </select>
        </div>

    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>NIM/NIP</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Jumlah Peminjaman</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>
                        <div class="fw-semibold">Andi Saputra</div>
                        <small class="text-muted">Mahasiswa</small>
                    </td>
                    <td>2024001</td>
                    <td>andi@example.com</td>
                    <td>081234567890</td>
                    <td>5 Kali</td>
                    <td>
                        <span class="badge bg-success">Aktif</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info text-white"
                            data-bs-toggle="modal"
                            data-bs-target="#modalDetailPeminjam">
                            <i class="bi bi-eye"></i>
                        </button>

                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditPeminjam">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>
                        <div class="fw-semibold">Budi Santoso</div>
                        <small class="text-muted">Mahasiswa</small>
                    </td>
                    <td>2024002</td>
                    <td>budi@example.com</td>
                    <td>081234567891</td>
                    <td>3 Kali</td>
                    <td>
                        <span class="badge bg-success">Aktif</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info text-white"
                            data-bs-toggle="modal"
                            data-bs-target="#modalDetailPeminjam">
                            <i class="bi bi-eye"></i>
                        </button>

                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditPeminjam">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>
                        <div class="fw-semibold">Siti Aminah</div>
                        <small class="text-muted">Mahasiswa</small>
                    </td>
                    <td>2024003</td>
                    <td>siti@example.com</td>
                    <td>081234567892</td>
                    <td>2 Kali</td>
                    <td>
                        <span class="badge bg-secondary">Nonaktif</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info text-white"
                            data-bs-toggle="modal"
                            data-bs-target="#modalDetailPeminjam">
                            <i class="bi bi-eye"></i>
                        </button>

                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditPeminjam">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

</div>

<!-- MODAL TAMBAH PEMINJAM -->
<div class="modal fade" id="modalTambahPeminjam" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Peminjam</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NIM/NIP</label>
                        <input type="text" class="form-control"
                            placeholder="Masukkan NIM/NIP">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control"
                            placeholder="Masukkan email">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control"
                            placeholder="Masukkan nomor telepon">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Peminjam</label>
                        <select class="form-select">
                            <option value="">Pilih jenis peminjam</option>
                            <option>Mahasiswa</option>
                            <option>Dosen</option>
                            <option>Staff</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option>Aktif</option>
                            <option>Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" rows="3"
                            placeholder="Masukkan alamat lengkap"></textarea>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary"
                    data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-dark">Simpan Peminjam</button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL DETAIL PEMINJAM -->
<div class="modal fade" id="modalDetailPeminjam" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Detail Peminjam</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="text-center mb-3">
                    <i class="bi bi-person-circle display-1 text-secondary"></i>
                    <h5 class="fw-bold mt-2">Andi Saputra</h5>
                    <span class="badge bg-success">Aktif</span>
                </div>

                <hr>

                <p><strong>NIM/NIP:</strong> 2024001</p>
                <p><strong>Email:</strong> andi@example.com</p>
                <p><strong>Telepon:</strong> 081234567890</p>
                <p><strong>Jenis:</strong> Mahasiswa</p>
                <p><strong>Alamat:</strong> Makassar</p>
                <p><strong>Total Peminjaman:</strong> 5 Kali</p>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary"
                    data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL EDIT PEMINJAM -->
<div class="modal fade" id="modalEditPeminjam" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Peminjam</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control"
                            value="Andi Saputra">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NIM/NIP</label>
                        <input type="text" class="form-control"
                            value="2024001">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control"
                            value="andi@example.com">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control"
                            value="081234567890">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Peminjam</label>
                        <select class="form-select">
                            <option>Mahasiswa</option>
                            <option>Dosen</option>
                            <option>Staff</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option>Aktif</option>
                            <option>Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" rows="3">Makassar</textarea>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary"
                    data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-dark">Simpan Perubahan</button>
            </div>

        </div>
    </div>
</div>

@endsection
    