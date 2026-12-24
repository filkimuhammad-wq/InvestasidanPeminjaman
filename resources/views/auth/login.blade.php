<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | InventarisKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102A43;
            --blue: #1769AA;
            --ink: #183247;
            --muted: #64788B;
            --line: #D8E2EC;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #E8EEF5;
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
        }

        h2 { font-family: 'Plus Jakarta Sans', sans-serif; }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            border-radius: 24px;
            background: white;
            box-shadow: 0 24px 60px rgba(16,42,67,.16);
        }

        /* FORM */
        .right-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 36px;
        }

        .right-panel h2 { color: var(--navy); font-size: 30px; font-weight: 800; }
        .brand-icon { font-size: 42px; color: var(--blue); }
        .subtitle { margin-bottom: 26px; color: var(--muted); font-size: 14px; }

        .form-label { color: var(--navy); font-size: 13px; font-weight: 700; }

        .custom-input {
            border: 1px solid var(--line);
            border-radius: 11px;
            background: #F7F9FC;
            overflow: hidden;
        }

        .custom-input:focus-within {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(23,105,170,.12);
        }

        .custom-input .input-group-text,
        .custom-input .form-control,
        .custom-input .form-select,
        .password-toggle {
            border: none;
            background-color: transparent;
            box-shadow: none;
        }

        .custom-input .form-control,
        .custom-input .form-select { min-height: 50px; font-size: 14px; }

        .custom-input .input-group-text,
        .password-toggle { color: var(--blue); }

        .password-toggle { padding: 0 16px; }

        .btn-login {
            width: 100%;
            min-height: 52px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(100deg, var(--blue), var(--navy));
            color: white;
            font-size: 14px;
            font-weight: 700;
        }

        .btn-login:hover { filter: brightness(1.12); }

        .right-footer {
            margin-top: 28px;
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 480px) {
            body { padding: 12px; }
            .right-panel { padding: 28px 22px; }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- FORM LOGIN -->
    <section class="right-panel">
        <div class="text-center">
            <i class="bi bi-box-seam brand-icon"></i>
            <h2>InventarisKu</h2>
            <p class="subtitle">Silakan masuk menggunakan akun Anda.</p>
        </div>

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="mb-3">
                <label for="role" class="form-label">Hak Akses Pengguna</label>
                <div class="input-group custom-input">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <select id="role" name="role" class="form-select" required>
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih hak akses Anda</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                        <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas Inventaris</option>
                        <option value="peminjam" {{ old('role') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group custom-input">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input id="email" type="email" name="email" class="form-control"
                        placeholder="Masukkan alamat email" autocomplete="username"
                        value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group custom-input">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input id="password" type="password" name="password" class="form-control"
                        placeholder="Masukkan password" autocomplete="current-password" required>
                    <button type="button" class="password-toggle" id="togglePassword"
                        aria-label="Tampilkan password">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                <label class="form-check-label small" for="remember">Ingat Saya</label>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>MASUK KE SISTEM
            </button>
            <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        </form>

        <div class="right-footer">Sistem Informasi Inventaris dan Peminjaman Barang</div>
    </section>

</div>

<script>
    const toggleButton = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    toggleButton.addEventListener('click', function () {
        const hidden = passwordInput.type === 'password';

        passwordInput.type = hidden ? 'text' : 'password';
        eyeIcon.classList.toggle('bi-eye', !hidden);
        eyeIcon.classList.toggle('bi-eye-slash', hidden);
        toggleButton.setAttribute('aria-label', hidden ? 'Sembunyikan password' : 'Tampilkan password');
    });
</script>

</body>
</html>