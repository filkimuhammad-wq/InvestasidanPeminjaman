@extends('layouts.peminjam')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-1">Profil Peminjam</h5>
    <p class="text-muted mb-0">
        Informasi identitas dan akun peminjam.
    </p>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan!</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">

    {{-- PROFIL SINGKAT --}}
    <div class="col-md-4">
        <div class="content-card text-center h-100">

            <i class="bi bi-person-circle display-1 text-secondary"></i>

            <h5 class="fw-bold mt-3">
                {{ $user->name }}
            </h5>

            <p class="text-muted mb-2">
                {{ ucfirst($user->role) }}
            </p>

            <span class="badge bg-success">Akun Aktif</span>

            <hr>

            <p class="small text-muted mb-1">ID Peminjam</p>

            <h6 class="fw-bold">
                PMJ{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}
            </h6>

            <p class="small text-muted mb-1 mt-3">
                Bergabung Sejak
            </p>

            <h6 class="fw-bold">
                {{ $user->created_at->format('d-m-Y') }}
            </h6>

        </div>
    </div>

    {{-- INFORMASI PROFIL --}}
    <div class="col-md-8">
        <div class="content-card">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-person-lines-fill me-2"></i>
                Informasi Pribadi
            </h5>

            <form action="{{ route('peminjam.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text"
                        name="nomor_hp"
                        class="form-control"
                        value="{{ old('nomor_hp', $user->nomor_hp) }}"
                        placeholder="Masukkan nomor telepon">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan alamat">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Bergabung</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $user->created_at->translatedFormat('d F Y') }}"
                        readonly>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection