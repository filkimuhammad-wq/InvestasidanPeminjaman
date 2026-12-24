
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Inventaris Barang</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #333;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #202b3c;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
            padding: 0 10px 30px;
        }

        .brand i {
            color: #60a5fa;
            margin-right: 8px;
        }

        .menu-title {
            font-size: 11px;
            color: #9ca3af;
            margin: 20px 10px 10px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 7px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #34445d;
            color: white;
        }

        .sidebar a i {
            margin-right: 10px;
            font-size: 17px;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px 30px;
        }

        .topbar {
            background: white;
            padding: 15px 22px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .topbar h5 {
            margin: 0;
            font-weight: bold;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .content-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                padding: 10px;
            }

            .brand i {
                font-size: 22px;
            }

            .sidebar a {
                text-align: center;
                font-size: 0;
            }

            .sidebar a i {
                font-size: 20px;
                margin: 0;
            }

            .menu-title {
                display: none;
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="brand">
            <i class="bi bi-box-seam"></i>
            INVENTARIS
        </div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ url('/admin/dashboard') }}"
           class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <div class="menu-title">Manajemen Data</div>

        <a href="{{ route('admin.pengguna.index') }}"
            class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Pengguna
        </a>

        <a href="{{ url('/admin/kategori') }}"
           class="{{ request()->is('admin/kategori') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Data Kategori
        </a>

        <a href="{{ url('/admin/barang') }}"
           class="{{ request()->is('admin/barang') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Data Barang
        </a>

        <a href="{{ route('admin.peminjaman.index') }}"
            class="{{ request()->is('admin/peminjaman*') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill"></i> Data Peminjam
        </a>

        <div class="menu-title">Transaksi</div>

        <a href="{{ route('admin.riwayat.index') }}"
            class="{{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Riwayat Peminjaman
        </a>

        <a href="{{ route('admin.laporan.index') }}"
            class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan Inventaris</span>
        </a>

        <div class="menu-title">Akun</div>

        <a href="{{ url('/login') }}">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>

    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <div class="topbar">
            <h5>@yield('page-title')</h5>

            <div class="profile">
                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <strong style="font-size: 13px;">Administrator</strong>
                    <div style="font-size: 11px; color: gray;">Admin</div>
                </div>
            </div>
        </div>

        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
