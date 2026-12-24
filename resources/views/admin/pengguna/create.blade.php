@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Form Tambah Pengguna</h5>

    <form action="{{ route('admin.pengguna.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   placeholder="Masukkan nama lengkap">

            @error('name')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email">

            @error('email')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Role Pengguna</label>

            <select name="role" class="form-select">
                <option value="">Pilih Role</option>

                <option value="admin" @selected(old('role') == 'admin')>
                    Admin
                </option>

                <option value="petugas" @selected(old('role') == 'petugas')>
                    Petugas
                </option>

                <option value="peminjam" @selected(old('role') == 'peminjam')>
                    Peminjam
                </option>
            </select>

            @error('role')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Minimal 8 karakter">

            @error('password')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>

            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Pengguna
        </button>

        <a href="{{ route('admin.pengguna.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
