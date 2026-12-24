@extends('layouts.peminjam')

@section('title', 'Pengajuan Peminjaman')
@section('page-title', 'Pengajuan Peminjaman')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-1">Form Pengajuan Peminjaman</h5>
    <p class="text-muted mb-0">
        Lengkapi informasi berikut untuk mengajukan peminjaman barang.
    </p>
</div>

<div class="content-card">

    <form action="{{ route('peminjam.pengajuan.store') }}" method="POST">
        @csrf

        {{-- INFORMASI PEMINJAM --}}
        <h6 class="fw-bold mb-3">
            <i class="bi bi-person-circle me-2"></i>
            Informasi Peminjam
        </h6>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label">Nama Peminjam</label>
                <input type="text" class="form-control"
                    value="{{ Auth::user()->name }}" readonly>
            </div>

            <div class="col-md-6">
                <label>Nomor Telepon</label>
                <input
                    type="text"
                    class="form-control"
                    value="{{ Auth::user()->nomor_hp }}"
                    readonly
                >
            </div>

        </div>

        <hr class="my-4">

        {{-- INFORMASI BARANG --}}
        <h6 class="fw-bold mb-3">
            <i class="bi bi-box-seam me-2"></i>
            Informasi Barang
        </h6>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label">Pilih Barang</label>

                <select name="barang_id" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>

                    @foreach ($barangs as $barang)
                        <option value="{{ $barang->id }}"
                            {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                            {{ $barang->kode_barang }} -
                            {{ $barang->nama_barang }}
                            (Stok: {{ $barang->stok }})
                        </option>
                    @endforeach
                </select>

                @error('barang_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Jumlah Barang</label>

                <input type="number" name="jumlah"
                    class="form-control"
                    min="1"
                    value="{{ old('jumlah') }}"
                    placeholder="Masukkan jumlah barang"
                    required>

                @error('jumlah')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Peminjaman</label>

                <input type="date" name="tanggal_pinjam"
                    class="form-control"
                    min="{{ date('Y-m-d') }}"
                    value="{{ old('tanggal_pinjam') }}"
                    required>

                @error('tanggal_pinjam')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    Tanggal Rencana Pengembalian
                </label>

                <input type="date" name="tanggal_rencana_kembali"
                    class="form-control"
                    min="{{ date('Y-m-d') }}"
                    value="{{ old('tanggal_rencana_kembali') }}"
                    required>

                @error('tanggal_rencana_kembali')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Keperluan Peminjaman</label>

                <textarea name="keperluan" class="form-control"
                    rows="4"
                    placeholder="Jelaskan tujuan peminjaman barang..."
                    required>{{ old('keperluan') }}</textarea>

                @error('keperluan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <hr class="my-4">

        {{-- INFORMASI --}}
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Pengajuan peminjaman akan diperiksa dan diverifikasi
            oleh petugas inventaris. Pastikan informasi yang dimasukkan
            sudah benar.
        </div>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                Periksa kembali data pengajuan yang kamu masukkan.
            </div>
        @endif

        {{-- PESAN SUKSES --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- TOMBOL --}}
        <div class="d-flex justify-content-end flex-wrap gap-2">

            <a href="{{ url('/peminjam/barang') }}"
                class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <button type="reset" class="btn btn-outline-dark">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                Reset
            </button>

            <button type="submit" class="btn btn-dark">
                <i class="bi bi-send me-1"></i>
                Kirim Pengajuan
            </button>

        </div>

    </form>

</div>

@endsection
