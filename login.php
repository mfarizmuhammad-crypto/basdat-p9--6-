<?php
require_once __DIR__ . '/config/db.php';

// Jika sudah login sebagai admin, langsung ke beranda
if (!empty($_SESSION['admin_logged_in']) && ($_SESSION['admin_role'] ?? '') === 'admin') {
    header('Location: index.php');
    exit;
}

// Konfigurasi akun admin (bisa diganti sesuai kebutuhan)
$adminUsername = 'admin';
$adminPasswordHash = password_hash('admin123', PASSWORD_DEFAULT);

$error = '';
$usernameInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    if ($usernameInput === '' || $passwordInput === '') {
        $error = 'Username dan password wajib diisi.';
    } elseif (
        hash_equals($adminUsername, $usernameInput) &&
        password_verify($passwordInput, $adminPasswordHash)
    ) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $adminUsername;
        $_SESSION['admin_role'] = 'admin';

        header('Location: index.php');
        exit;
    } else {
        $error = 'Login gagal! Hanya admin dengan username dan password yang valid yang diizinkan masuk.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — SIM-KEMA</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
        body {
            margin: 0;
            background: #f4f6f9;
            color: #1f2937;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 16px;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 8px;
            padding: 28px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        .login-card h1 {
            margin: 0 0 6px;
            font-size: 20px;
            color: #0f3d68;
        }
        .login-card p {
            margin: 0 0 20px;
            font-size: 13px;
            color: #4b5563;
        }
        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        input {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            background: #0f3d68;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-login:hover { background: #092947; }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>SIM-KEMA — Login Admin</h1>
        <p>Masukkan akun admin untuk mengakses manajemen pendaftaran dan kehadiran.</p>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Username Admin</label>
                <input type="text" name="username" id="username" value="<?= e($usernameInput) ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>
    </div>
</body>
</html>