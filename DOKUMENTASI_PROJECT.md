# Dokumentasi Alur & Arsitektur Proyek — InvestasidanPeminjaman

> Dokumen ini merangkum seluruh struktur, skema database, relasi model, routing, alur bisnis per role, serta catatan teknis proyek **Sistem Informasi Inventarisasi dan Peminjaman Barang** agar dapat langsung dijadikan referensi tanpa perlu membaca ulang seluruh file kode.

---

## 1. Ringkasan Proyek & Tech Stack

- **Framework**: Laravel 10 (`laravel/framework: ^10.10`, PHP `^8.1`)
- **Database**: MySQL / MariaDB (via migrations Laravel)
- **Frontend**: Blade Templates + Bootstrap `5.3.3` & Bootstrap Icons `1.11.3` (CDN) + inline CSS di masing-masing layout (`resources/views/layouts/{admin,petugas,peminjam}.blade.php`)
- **Build Tool**: Vite `^5.0.0` (`package.json` tersedia, aset utama layout saat ini memakai CDN Bootstrap)
- **Autentikasi**: Session-based Laravel Auth (`App\Http\Controllers\Auth\LoginController` & `RegisterController`)

---

## 2. Struktur Direktori Utama

- **Routes**: `routes/web.php`
- **Models**: `app/Models/` (`User`, `Kategori`, `Barang`, `Peminjaman`, `DetailPeminjaman`, `Pengembalian`)
- **Controllers**:
  - `app/Http/Controllers/Auth/` (`LoginController`, `RegisterController`)
  - `app/Http/Controllers/Admin/` (`DashboardController`, `KategoriController`, `BarangController`, `PeminjamanController`, `PenggunaController`, `RiwayatPeminjamanController`, `LaporanController`)
  - `app/Http/Controllers/Petugas/` (`DashboardController`, `KategoriController`, `BarangController`, `PeminjamController`, `VerifikasiPeminjamanController`, `PengembalianController`, `RiwayatController`)
  - `app/Http/Controllers/Peminjam/` (`DashboardController`, `BarangController`, `PeminjamanController`, `StatusPeminjamanController`, `RiwayatPeminjamanController`, `ProfilController`)
- **Migrations**: `database/migrations/2026_12_22_*` dan `2026_12_23_142920_add_nomor_hp_and_alamat_to_users_table.php`
- **Views**: `resources/views/` (`auth/`, `layouts/`, `admin/`, `petugas/`, `peminjam/`)

---

## 3. Skema Database & Relasi Model

```
kategoris (1) ──< (N) barangs (1) ──< (N) detail_peminjamans (N) >── (1) peminjamans
                                                                            │ (1)
users (1) ──< (N) peminjamans                                               │
users (1) ──< (N) pengembalians (N) >───────────────────────────────────────┘ (1)
```

### Detail Tabel & Kolom

1. **`kategoris`** (`App\Models\Kategori`)
   - `id`, `nama_kategori` (varchar 100), `deskripsi` (text, nullable), `timestamps`
   - Relasi: `barangs()` (`hasMany`)

2. **`users`** (`App\Models\User`)
   - `id`, `name`, `email` (unique), `email_verified_at` (nullable), `password` (cast `hashed`), `role` (`enum: admin, petugas, peminjam`, default `peminjam`), `nomor_hp` (varchar 20, nullable), `alamat` (text, nullable), `remember_token`, `timestamps`
   - Relasi: `peminjamans()` (`hasMany`), `pengembalians()` (`hasMany`)

3. **`barangs`** (`App\Models\Barang`)
   - `id`, `kategori_id` (FK -> `kategoris.id`, `restrictOnDelete`), `kode_barang` (varchar 50, unique), `nama_barang` (varchar 150), `stok` (int, default 0), `kondisi` (`enum: Baik, Rusak Ringan, Rusak Berat`, default `Baik`), `lokasi` (varchar 150, nullable), `deskripsi` (text, nullable), `timestamps`
   - Relasi: `kategori()` (`belongsTo`), `detailPeminjamans()` (`hasMany`)

4. **`peminjamans`** (`App\Models\Peminjaman`)
   - `id`, `user_id` (FK -> `users.id`, `restrictOnDelete`), `tanggal_pinjam` (date), `tanggal_rencana_kembali` (date), `tanggal_pengembalian` (date, nullable), `status` (`enum: Menunggu, Disetujui, Ditolak, Dipinjam, Dikembalikan, Terlambat`, default `Menunggu`), `keperluan` (text, nullable), `catatan_petugas` (text, nullable), `timestamps`
   - Relasi: `user()` (`belongsTo`), `detailPeminjamans()` (`hasMany`), `pengembalian()` (`hasOne`)

5. **`detail_peminjamans`** (`App\Models\DetailPeminjaman`)
   - `id`, `peminjaman_id` (FK -> `peminjamans.id`, `cascadeOnDelete`), `barang_id` (FK -> `barangs.id`, `restrictOnDelete`), `jumlah` (unsignedInteger), `timestamps`
   - Constraint: `unique(['peminjaman_id', 'barang_id'])`
   - Relasi: `peminjaman()` (`belongsTo`), `barang()` (`belongsTo`)

6. **`pengembalians`** (`App\Models\Pengembalian`)
   - `id`, `peminjaman_id` (FK -> `peminjamans.id`, `restrictOnDelete`), `user_id` (FK -> `users.id`, `restrictOnDelete` — mencatat petugas yang memproses), `tanggal_kembali` (date), `kondisi_barang` (`enum: Baik, Rusak Ringan, Rusak Berat`, default `Baik`), `catatan` (text, nullable), `timestamps`
   - Relasi: `peminjaman()` (`belongsTo`), `user()` (`belongsTo`)

---

## 4. Alur Autentikasi & Hak Akses

- **Root (`/`)**: Redirect langsung ke `route('admin.dashboard')`.
- **Register (`GET/POST /register`)**:
  - `RegisterController@register` memvalidasi `name`, `email` (unique), `nomor_hp` (max 15), `alamat`, `password` (min 8, confirmed).
  - Role otomatis diisi `'peminjam'`, lalu redirect ke `/login`.
- **Login (`GET/POST /login`)**:
  - `LoginController@login` memvalidasi `role` (`admin|petugas|peminjam`), `email`, `password`, dan opsi `remember`.
  - `Auth::attempt` mencocokkan `email`, `password`, dan `role` sekaligus.
  - Redirect setelah login:
    - `admin` → `admin.dashboard` (`/admin/dashboard`)
    - `petugas` → `petugas.dashboard` (`/petugas/dashboard`)
    - `peminjam` → `peminjam.dashboard` (`/peminjam/dashboard`)
- **Logout (`POST /logout`)**: `Auth::logout()`, invalidate session, regenerate CSRF token, redirect ke `/login`.

---

## 5. Alur Bisnis End-to-End & Fitur per Role

### A. Siklus Hidup Transaksi Peminjaman

```
[Peminjam] Ajukan Peminjaman ──> status: "Menunggu"
                                      │
           ┌──────────────────────────┴──────────────────────────┐
           ▼ (Admin / Petugas: Reject)                           ▼ (Admin / Petugas: Approve)
    status: "Ditolak"                                     status: "Disetujui"
    (+ catatan_petugas)                                          │
                                                                 ▼ (Petugas: Proses Pengembalian)
                                                          status: "Dikembalikan"
                                                          + tanggal_pengembalian = today
                                                          + buat record di `pengembalians`
```

### B. Role: Peminjam (`/peminjam/*` — dilindungi middleware `auth`)

| Fitur | Route Name | Controller | Ringkasan Alur |
| :--- | :--- | :--- | :--- |
| Dashboard | `peminjam.dashboard` | `Peminjam\DashboardController@index` | Menampilkan total peminjaman, jumlah `Menunggu`, jumlah `Disetujui`, dan 5 peminjaman terbaru milik user. |
| Katalog Barang | `peminjam.barang` | `Peminjam\BarangController@index` | Menampilkan barang dengan `stok > 0`, pencarian nama/kode, filter kategori, paginasi 8 item. |
| Pengajuan Pinjam | `peminjam.pengajuan` / `.store` | `Peminjam\PeminjamanController@create,store` | Form memilih barang (`stok > 0` & `kondisi = 'Baik'`), `jumlah`, `tanggal_pinjam` (`>= today`), `tanggal_rencana_kembali` (`>= tanggal_pinjam`), `keperluan`. Di dalam `DB::transaction` + `lockForUpdate()`, memvalidasi stok & kondisi, membuat `Peminjaman` (`Menunggu`) dan `DetailPeminjaman`, lalu redirect ke `peminjam.status`. |
| Status Pengajuan | `peminjam.status` (juga `/status`) | `Peminjam\StatusPeminjamanController@index` | Menampilkan daftar pengajuan milik user dengan filter `status` serta counter `Menunggu`, `Disetujui`/`Dipinjam`, `Ditolak`. |
| Riwayat | `peminjam.riwayat` | `Peminjam\RiwayatPeminjamanController@index` | Menampilkan transaksi milik user berstatus `Dikembalikan` atau `Ditolak`, pencarian nama barang atau kode `PMJ-xxx` (berdasarkan `id`), filter status. |
| Profil | `peminjam.profil` / `.update` / `.password` | `Peminjam\ProfilController` | Update `name`, `email`, `nomor_hp`, `alamat`, serta ubah password (cek `password_lama` dengan `Hash::check`). |

### C. Role: Petugas Inventaris (`/petugas/*`)

| Fitur | Route Name | Controller | Ringkasan Alur |
| :--- | :--- | :--- | :--- |
| Dashboard | `petugas.dashboard` | `Petugas\DashboardController@index` | Statistik `totalBarang`, `peminjamanMenunggu`, `totalPengembalian`, dan 5 `peminjamanTerbaru`. |
| Data Kategori | `petugas.kategori` | `Petugas\KategoriController@index` | Read-only daftar kategori dengan jumlah barang (`withCount('barangs')`). |
| Data Barang | `petugas.barang` | `Petugas\BarangController@index` | Read-only daftar barang, pencarian nama/kode, dan statistik (`totalBarang`, `barangTersedia`, `barangDipinjam`). |
| Data Peminjam | `petugas.peminjam` | `Petugas\PeminjamController@index` | Read-only daftar user dengan `role = 'peminjam'` dan pencarian nama/email. |
| Verifikasi | `petugas.verifikasi` / `.approve` / `.reject` | `Petugas\VerifikasiPeminjamanController` | Daftar transaksi `Menunggu`. `approve` mengubah status ke `Disetujui`. `reject` mewajibkan `catatan_petugas` (`required\|string\|max:1000`) dan mengubah status ke `Ditolak`. |
| Pengembalian | `petugas.pengembalian` / `.update` | `Petugas\PengembalianController` | Daftar transaksi `Disetujui`. `update` memvalidasi status `Disetujui` dan `tanggal_pengembalian` masih kosong; dalam `DB::transaction`, membuat record `Pengembalian` (`user_id = auth()->id()`, `tanggal_kembali = today`, `kondisi_barang`, `catatan`) dan mengupdate `Peminjaman` (`tanggal_pengembalian = today`, `status = 'Dikembalikan'`). |
| Riwayat | `petugas.riwayat` | `Petugas\RiwayatController@index` | Semua transaksi dengan pencarian nama peminjam atau kode `PMJ-0001` (`id`), filter `tanggal_pinjam`, dan filter `status`. |

### D. Role: Admin (`/admin/*`)

| Fitur | Route Name | Controller | Ringkasan Alur |
| :--- | :--- | :--- | :--- |
| Dashboard | `admin.dashboard` | `Admin\DashboardController@index` | Statistik `totalBarang`, `totalKategori`, `totalPeminjaman`, `peminjamanMenunggu`, `totalPengembalian`, dan 5 `peminjamanTerbaru`. |
| CRUD Kategori | `admin.kategori.*` | `Admin\KategoriController` | Resource CRUD lengkap (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`). |
| CRUD Barang | `admin.barang.*` | `Admin\BarangController` | Resource CRUD lengkap dengan pencarian kode/nama & filter kategori. Penghapusan (`destroy`) dicegah jika barang sudah memiliki `detailPeminjamans`. |
| Peminjaman | `admin.peminjaman.*` | `Admin\PeminjamanController` | `index` (search nama peminjam, filter status), `show`, `approve` (`Menunggu` → `Disetujui`), `reject` (`Menunggu` → `Ditolak`, `catatan_petugas` opsional). |
| CRUD Pengguna | `admin.pengguna.*` | `Admin\PenggunaController` | CRUD user (`except show`), pencarian nama/email, filter `role`. Update password opsional. Penghapusan dicegah jika target adalah `admin` terakhir. |
| Riwayat | `admin.riwayat.index` | `Admin\RiwayatPeminjamanController@index` | Semua riwayat transaksi dengan pencarian nama/email peminjam dan filter `status` dinamis dari database. |
| Laporan | `admin.laporan.index` | `Admin\LaporanController@index` | Laporan inventaris barang (search, filter `kategori_id` & `kondisi`), statistik total jenis & stok, jumlah per kondisi, serta rekap jenis & stok per kategori. |

---

## 6. Catatan Teknis & Gap Kode Saat Ini

Beberapa hal penting yang perlu diketahui saat melakukan pengembangan atau perbaikan ke depan:

1. **Proteksi Middleware Route**:
   - Di `routes/web.php`, baru route group `peminjam.*` dan `/status` yang menggunakan `->middleware('auth')`.
   - Route group `admin.*` dan `petugas.*` belum dipasangi middleware `auth` maupun middleware pembatasan role.
2. **Manajemen Stok Barang**:
   - Pada `Peminjam\PeminjamanController@store`, stok barang divalidasi (`$barang->stok < $validated['jumlah']`) menggunakan `lockForUpdate()`, namun nilai kolom `barangs.stok` **belum dikurangi** saat pengajuan/approve dan **belum ditambah kembali** saat pengembalian diproses di `Petugas\PengembalianController@update`.
3. **Status Enum vs Query**:
   - Enum `peminjamans.status` memiliki nilai: `Menunggu`, `Disetujui`, `Ditolak`, `Dipinjam`, `Dikembalikan`, `Terlambat`.
   - `Petugas\RiwayatController@index` menghitung `$totalSelesai` dengan `where('status', 'Selesai')` (nilai `'Selesai'` tidak ada di enum; pengembalian menyetel status `'Dikembalikan'`).
   - Status `'Dipinjam'` dan `'Terlambat'` belum memiliki aksi/transisi otomatis di controller.
4. **View yang Belum Ada**:
   - `Admin\PeminjamanController@show` mengarah ke `view('admin.peminjaman.show')`, namun di `resources/views/admin/peminjaman/` saat ini hanya tersedia `index.blade.php`.
5. **Seeder**:
   - `database/seeders/DatabaseSeeder.php` masih kosong (belum ada seeder akun default `admin`, `petugas`, `peminjam`).
