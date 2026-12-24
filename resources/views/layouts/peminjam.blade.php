
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Peminjam')</title>

    <!-- Bootstrap -->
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
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #171717;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            z-index: 1000;
        }

        .sidebar h5 {
            font-weight: bold;
            padding: 0 10px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #bdbdbd;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 6px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: white;
            color: #171717;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .sidebar .menu-label {
            color: #888;
            font-size: 12px;
            padding: 0 15px;
            margin-bottom: 12px;
            margin-top: 20px;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 25px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 17px 22px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .topbar h5 {
            font-weight: bold;
            margin-bottom: 4px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-profile i {
            font-size: 30px;
        }

        /* CONTENT CARD */
        .content-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        /* BUTTON */
        .btn-dark {
            background: #171717;
            border-color: #171717;
        }

        .btn-dark:hover {
            background: #333;
            border-color: #333;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {

            .sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .sidebar h5,
            .sidebar .menu-text,
            .sidebar .menu-label {
                display: none;
            }

            .sidebar a {
                text-align: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                margin: 0;
                font-size: 20px;
            }

            .main-content {
                margin-left: 75px;
                padding: 15px;
            }

            .topbar {
                padding: 15px;
            }

            .user-profile span {
                display: none;
            }
        }

    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h5>
            <i class="bi bi-box-seam me-2"></i>
            INVENTARIS
        </h5>

        <p class="menu-label">MENU PEMINJAM</p>

        <!-- DASHBOARD -->
        <a href="{{ url('/peminjam/dashboard') }}"
           class="{{ request()->is('peminjam/dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <!-- DAFTAR BARANG -->
        <a href="{{ url('/peminjam/barang') }}"
           class="{{ request()->is('peminjam/barang') ? 'active' : '' }}">

            <i class="bi bi-box-seam"></i>
            <span class="menu-text">Daftar Barang</span>
        </a>

        <!-- PENGAJUAN PEMINJAMAN -->
        <a href="{{ url('/peminjam/pengajuan') }}"
           class="{{ request()->is('peminjam/pengajuan') ? 'active' : '' }}">

            <i class="bi bi-plus-square"></i>
            <span class="menu-text">Ajukan Peminjaman</span>
        </a>

        <!-- STATUS PEMINJAMAN -->
        <a href="{{ url('/peminjam/status') }}"
           class="{{ request()->is('peminjam/status') ? 'active' : '' }}">

            <i class="bi bi-clipboard-check"></i>
            <span class="menu-text">Status Peminjaman</span>
        </a>

        <!-- RIWAYAT -->
        <a href="{{ url('/peminjam/riwayat') }}"
           class="{{ request()->is('peminjam/riwayat') ? 'active' : '' }}">

            <i class="bi bi-clock-history"></i>
            <span class="menu-text">Riwayat Peminjaman</span>
        </a>

        <hr class="border-secondary">

        <!-- PROFIL -->
        <a href="{{ url('/peminjam/profil') }}"
           class="{{ request()->is('peminjam/profil') ? 'active' : '' }}">

            <i class="bi bi-person-circle"></i>
            <span class="menu-text">Profil Saya</span>
        </a>

        <!-- LOGOUT -->
        <a href="{{ url('/logout') }}">
            <i class="bi bi-box-arrow-right"></i>
            <span class="menu-text">Logout</span>
        </a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <h5>@yield('page-title', 'Dashboard Peminjam')</h5>

                <small class="text-muted">
                    Sistem Informasi Inventaris dan Peminjaman Barang
                </small>
            </div>

            <div class="user-profile">
                <i class="bi bi-person-circle"></i>

                <div>
                    <span class="fw-semibold">Peminjam</span>
                    <br>
                    <small class="text-muted">Pengguna</small>
                </div>
            </div>

        </div>

        <!-- CONTENT -->
        @yield('content')

    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
