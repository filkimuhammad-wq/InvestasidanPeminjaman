@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Form Edit Pengguna</h5>

    <form action="{{ route('admin.pengguna.update', $pengguna->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $pengguna->name) }}">

            @error('name')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $pengguna->email) }}">

            @error('email')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Role Pengguna</label>

            <select name="role" class="form-select">

                <option value="admin" @selected(old('role', $pengguna->role) == 'admin')>
                    Admin
                </option>

                <option value="petugas" @selected(old('role', $pengguna->role) == 'petugas')>
                    Petugas
                </option>

                <option value="peminjam" @selected(old('role', $pengguna->role) == 'peminjam')>
                    Peminjam
                </option>

            </select>

            @error('role')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password Baru</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Kosongkan jika tidak ingin mengganti password">

            @error('password')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password Baru</label>

            <input type="password"
                   name="password_confirmation"
                   class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Perbarui Pengguna
        </button>

        <a href="{{ route('admin.pengguna.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
