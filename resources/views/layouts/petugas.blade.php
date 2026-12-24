
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Petugas Inventaris')</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>

        :root {
            --navy: #102A43;
            --navy-soft: #173B5E;
            --blue: #1769AA;
            --teal: #14B8A6;
            --page: #E8EEF5;
            --white: #FFFFFF;
            --text: #183247;
            --muted: #64788B;
            --border: #D8E2EC;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            padding: 25px 17px;
            background: linear-gradient(
                180deg,
                #102A43,
                #173B5E
            );
            color: white;
            overflow-y: auto;
            transition: .3s ease;
        }

        /* BRAND */

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: white;
            color: var(--blue);
            font-size: 23px;
        }

        .brand-text h5 {
            margin: 0;
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-text small {
            color: #B8CDE0;
            font-size: 8px;
            letter-spacing: 1px;
        }

        /* MENU TITLE */

        .menu-heading {
            padding: 0 12px;
            margin-bottom: 12px;
            color: #8FAAC1;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        /* MENU LINK */

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 6px;
            border-radius: 10px;
            color: #C5D5E3;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s ease;
        }

        .sidebar a i {
            width: 20px;
            font-size: 17px;
            text-align: center;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,.10);
            color: white;
            transform: translateX(3px);
        }

        .sidebar a.active {
            position: relative;
            background: #1769AA;
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,.15);
        }

        .sidebar a.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 9px;
            bottom: 9px;
            width: 3px;
            border-radius: 5px;
            background: #55D6C2;
        }

        .sidebar-divider {
            border-color: rgba(255,255,255,.15);
            margin: 20px 5px;
        }

        /* LOGOUT */

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar a.logout {
            color: #FFB4B4;
        }

        .sidebar a.logout:hover {
            background: rgba(220,53,69,.15);
            color: #FFFFFF;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 10px;
            margin-top: 15px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 12px;
            background: rgba(255,255,255,.06);
        }

        .sidebar-user-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #1769AA;
            color: white;
        }

        .sidebar-user strong {
            display: block;
            color: white;
            font-size: 11px;
        }

        .sidebar-user small {
            color: #B8CDE0;
            font-size: 9px;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main-content {
            min-height: 100vh;
            margin-left: 260px;
            padding: 25px 30px;
            transition: .3s ease;
        }

        /* TOPBAR */

        .topbar {
            min-height: 78px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 23px;
            margin-bottom: 25px;
            border: 1px solid #E4EAF0;
            border-radius: 14px;
            background: white;
            box-shadow: 0 3px 12px rgba(16,42,67,.04);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .topbar h5 {
            margin: 0 0 4px;
            color: var(--navy);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 17px;
            font-weight: 800;
        }

        .topbar small {
            color: var(--muted);
            font-size: 10px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-left: 15px;
            border-left: 1px solid var(--border);
        }

        .topbar-user-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #E8EEF5;
            color: var(--blue);
            font-size: 20px;
        }

        .topbar-user strong {
            display: block;
            color: var(--navy);
            font-size: 11px;
        }

        .topbar-user span {
            color: var(--muted);
            font-size: 9px;
        }

        /* MOBILE BUTTON */

        .sidebar-toggle {
            display: none;
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 9px;
            background: #E8EEF5;
            color: var(--navy);
            font-size: 19px;
        }

        /* =========================
           CONTENT CARD
        ========================= */

        .content-card {
            padding: 23px;
            border: 1px solid #E4EAF0;
            border-radius: 14px;
            background: white;
            box-shadow: 0 3px 12px rgba(16,42,67,.04);
        }

        .content-card h5,
        .content-card h4 {
            color: var(--navy);
        }

        /* TABLE */

        .table {
            color: var(--text);
            font-size: 12px;
        }

        .table thead th {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            background: #EAF0F6;
            color: var(--navy);
            font-weight: 700;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px;
            border-color: #EDF1F5;
        }

        /* BUTTON */

        .btn-primary {
            border-color: var(--blue);
            background: var(--blue);
        }

        .btn-primary:hover {
            border-color: var(--navy);
            background: var(--navy);
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 992px) {

            .sidebar {
                width: 250px;
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .sidebar-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                z-index: 999;
                background: rgba(16,42,67,.45);
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        @media(max-width: 576px) {

            .main-content {
                padding: 13px;
            }

            .topbar {
                padding: 13px;
            }

            .topbar h5 {
                font-size: 14px;
            }

            .topbar small {
                font-size: 9px;
            }

            .topbar-user {
                padding-left: 9px;
            }

            .topbar-user strong {
                font-size: 10px;
            }

            .topbar-user-icon {
                width: 34px;
                height: 34px;
            }

            .content-card {
                padding: 16px;
            }
        }

    </style>

    @stack('styles')

</head>

<body>

    <!-- OVERLAY MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <!-- BRAND -->
        <div class="sidebar-brand">

            <div class="brand-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div class="brand-text">
                <h5>INVENTARISKU</h5>
                <small>INVENTORY MANAGEMENT</small>
            </div>

        </div>

        <!-- MENU -->
        <div class="menu-heading">
            MENU PETUGAS
        </div>

        <a href="{{ url('/petugas/dashboard') }}"
           class="{{ request()->is('petugas/dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid"></i>
            <span>Dashboard</span>

        </a>

        <a href="{{ url('/petugas/kategori') }}"
           class="{{ request()->is('petugas/kategori*') ? 'active' : '' }}">

            <i class="bi bi-tags"></i>
            <span>Data Kategori</span>

        </a>

        <a href="{{ url('/petugas/barang') }}"
           class="{{ request()->is('petugas/barang*') ? 'active' : '' }}">

            <i class="bi bi-box-seam"></i>
            <span>Data Barang</span>

        </a>

        <a href="{{ url('/petugas/peminjam') }}"
           class="{{ request()->is('petugas/peminjam*') ? 'active' : '' }}">

            <i class="bi bi-people"></i>
            <span>Data Peminjam</span>

        </a>

        <a href="{{ url('/petugas/verifikasi') }}"
           class="{{ request()->is('petugas/verifikasi*') ? 'active' : '' }}">

            <i class="bi bi-clipboard-check"></i>
            <span>Verifikasi Peminjaman</span>

        </a>

        <a href="{{ url('/petugas/pengembalian') }}"
           class="{{ request()->is('petugas/pengembalian*') ? 'active' : '' }}">

            <i class="bi bi-arrow-return-left"></i>
            <span>Pengembalian</span>

        </a>

        <a href="{{ url('/petugas/riwayat') }}"
           class="{{ request()->is('petugas/riwayat*') ? 'active' : '' }}">

            <i class="bi bi-clock-history"></i>
            <span>Riwayat Transaksi</span>

        </a>

        <div class="sidebar-bottom">

            <hr class="sidebar-divider">

            <a href="{{ url('/logout') }}" class="logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>

            <div class="sidebar-user">

                <div class="sidebar-user-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <strong>Petugas Inventaris</strong>
                    <small>Panel Petugas</small>
                </div>

            </div>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div class="topbar-left">

                <button class="sidebar-toggle" id="sidebarToggle"
                        type="button" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h5>@yield('page-title', 'Dashboard Petugas')</h5>

                    <small>
                        Sistem Informasi Inventaris dan Peminjaman Barang
                    </small>
                </div>

            </div>

            <div class="topbar-user">

                <div class="topbar-user-icon">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>
                    <strong>Petugas</strong>
                    <span>Petugas Inventaris</span>
                </div>

            </div>

        </div>

        <!-- PAGE CONTENT -->
        @yield('content')

    </main>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SIDEBAR MOBILE -->
    <script>

        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });

    </script>

    @stack('scripts')

</body>
</html>
