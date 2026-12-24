
@extends('layouts.admin')

@section('title', 'Data Pengguna')
@section('page-title', 'Data Pengguna')

@section('content')

<div class="content-card">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <h5 class="fw-bold mb-0">Daftar Pengguna</h5>

        <a href="{{ route('admin.pengguna.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pengguna
        </a>

    </div>

    <!-- Pencarian dan Filter -->
    <form action="{{ route('admin.pengguna.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama atau email..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="role" class="form-select">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') == 'admin')>
                    Admin
                </option>
                <option value="petugas" @selected(request('role') == 'petugas')>
                    Petugas
                </option>
                <option value="peminjam" @selected(request('role') == 'peminjam')>
                    Peminjam
                </option>
            </select>
        </div>

        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('admin.pengguna.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>

    </form>

    <!-- Tabel Pengguna -->
    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Dibuat</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($penggunas as $pengguna)

                    <tr>
                        <td>{{ $penggunas->firstItem() + $loop->index }}</td>

                        <td>{{ $pengguna->name }}</td>

                        <td>{{ $pengguna->email }}</td>

                        <td>
                            <span class="badge bg-primary">
                                {{ ucfirst($pengguna->role) }}
                            </span>
                        </td>

                        <td>
                            {{ $pengguna->created_at?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>

                            <a href="{{ route('admin.pengguna.edit', $pengguna->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.pengguna.destroy', $pengguna->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            Data pengguna belum tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $penggunas->links() }}

</div>

@endsection
