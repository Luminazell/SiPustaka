
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers/auth.php';

if (isLoggedIn()) {
    header('Location: /index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id_user, username, password, nama_lengkap
             FROM users
             WHERE username = :username
             LIMIT 1"
        );

        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

            header('Location: /index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Administrator | SiPustaka</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #101D33;
            --sidebar: #1B3151;
            --primary: #426B9B;
            --background: #F3F6FA;
            --text: #263449;
            --muted: #8793A5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            min-height: 570px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(16, 29, 51, 0.10);
        }

        /* LEFT PANEL */

        .login-brand {
            background: linear-gradient(145deg, #101D33, #1E3C63);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            background: #426B9B;
            border-radius: 17px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .brand-name {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            color: #B7C7DB;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .brand-description {
            margin-top: 90px;
        }

        .brand-description h2 {
            font-size: 29px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 15px;
        }

        .brand-description p {
            color: #B7C7DB;
            font-size: 13px;
            line-height: 1.9;
            max-width: 350px;
        }

        .brand-footer {
            color: #AAB9CE;
            font-size: 11px;
            position: relative;
            z-index: 1;
        }

        .decor-circle {
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50%;
            right: -100px;
            bottom: -80px;
        }

        .decor-circle::after {
            content: '';
            position: absolute;
            inset: 30px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        /* RIGHT PANEL */

        .login-form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px 55px;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading h2 {
            font-size: 25px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            height: 49px;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(66,107,155,0.10) !important;
        }

        .password-input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: var(--primary);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-login {
            height: 49px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
        }

        .login-footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            margin-top: 35px;
        }

        .alert {
            font-size: 12px;
            border-radius: 9px;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .login-container {
                max-width: 440px;
                min-height: auto;
                grid-template-columns: 1fr;
            }

            .login-brand {
                padding: 30px;
                min-height: 210px;
            }

            .brand-logo {
                width: 45px;
                height: 45px;
                font-size: 23px;
                margin-bottom: 13px;
            }

            .brand-name {
                font-size: 22px;
            }

            .brand-description {
                display: none;
            }

            .brand-footer {
                margin-top: 25px;
            }

            .login-form-panel {
                padding: 38px 28px;
            }

            .form-heading h2 {
                font-size: 22px;
            }
        }

        @media (max-width: 380px) {
            .login-form-panel {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-container">

        <!-- PANEL IDENTITAS -->
        <div class="login-brand">

            <div class="brand-content">

                <div class="brand-logo">S</div>

                <h1 class="brand-name">SiPustaka</h1>

                <p class="brand-subtitle">
                    LIBRARY MANAGEMENT SYSTEM
                </p>

                <div class="brand-description">
                    <h2>
                        Kelola Perpustakaan
                        dengan Lebih Mudah.
                    </h2>

                    <p>
                        Sistem informasi perpustakaan kampus
                        untuk membantu pengelolaan koleksi buku,
                        anggota, dan aktivitas peminjaman.
                    </p>
                </div>

            </div>

            <div class="brand-footer">
                Sistem Informasi Perpustakaan Kampus
            </div>

            <div class="decor-circle"></div>

        </div>

        <!-- PANEL LOGIN -->
        <div class="login-form-panel">

            <div class="form-heading">
                <h2>Selamat Datang!</h2>
                <p>
                    Silakan masuk menggunakan akun administrator
                    untuk melanjutkan.
                </p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger mb-4">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-4">
                    <label class="form-label">Username</label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>

                    <div class="input-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control password-input"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            id="toggleText"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Masuk ke Dashboard
                </button>

            </form>

            <div class="login-footer">
                &copy; <?= date('Y') ?> SiPustaka.
                Semua hak dilindungi.
            </div>

        </div>

    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const toggleText = document.getElementById('toggleText');

    if (password.type === 'password') {
        password.type = 'text';
        toggleText.textContent = 'Sembunyikan';
    } else {
        password.type = 'password';
        toggleText.textContent = 'Lihat';
    }
}
</script>

</body>
</html>
