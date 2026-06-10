<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — E-Library</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #1a2744 0%, #243460 50%, #111b33 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .login-wrap {
            display: flex; width: 900px; min-height: 520px;
            border-radius: 20px; overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.4);
        }
        .login-left {
            width: 42%; background: rgba(255,255,255,.08);
            backdrop-filter: blur(10px);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 40px; color: #fff;
        }
        .login-left .logo { font-size: 3.5rem; margin-bottom: 12px; }
        .login-left h3 { font-weight: 700; margin-bottom: 8px; }
        .login-left p { font-size: .875rem; color: rgba(255,255,255,.7); text-align: center; }
        .login-right {
            flex: 1; background: #fff; padding: 48px 40px; display: flex;
            flex-direction: column; justify-content: center;
        }
        .login-right h4 { font-weight: 700; color: #1a2744; margin-bottom: 6px; }
        .login-right p.sub { font-size: .85rem; color: #888; margin-bottom: 28px; }
        .form-control {
            border-radius: 10px; border-color: #dde3ec;
            padding: 11px 14px; font-size: .875rem;
        }
        .form-control:focus { border-color: #1a2744; box-shadow: 0 0 0 3px rgba(26,39,68,.12); }
        .form-label { font-weight: 500; font-size: .875rem; color: #444; }
        .btn-login {
            background: #1a2744; color: #fff; border: none;
            border-radius: 10px; padding: 12px; font-weight: 600;
            font-size: .9rem; width: 100%; transition: .2s;
        }
        .btn-login:hover { background: #243460; }
        .input-group-text {
            background: #f8fafc; border-color: #dde3ec; border-radius: 10px 0 0 10px;
            color: #888;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .alert { border-radius: 10px; font-size: .85rem; border: none; }
        @media (max-width: 640px) {
            .login-left { display: none; }
            .login-wrap { width: 95%; }
        }
    </style>
</head>
<body>
<div class="login-wrap">
    <!-- Left panel -->
    <div class="login-left">
        <div class="logo"><i class="bi bi-book-half"></i></div>
        <h3>E-Library</h3>
        <p>Sistem Manajemen Perpustakaan Digital — Kelola koleksi, anggota, dan sirkulasi buku dengan mudah.</p>
        <hr style="border-color:rgba(255,255,255,.2);width:60%;">
        <small style="color:rgba(255,255,255,.5);">Pemrograman Web 2 — UAS Project</small>
    </div>
    <!-- Right panel -->
    <div class="login-right">
        <h4>Selamat Datang!</h4>
        <p class="sub">Masukkan kredensial Anda untuk melanjutkan.</p>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?></div>
        <?php endif; ?>
        <?php if (isset($error_form)): ?>
            <div class="alert alert-warning"><i class="bi bi-info-circle-fill me-2"></i><?= $error_form ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>

        <?= form_open('login') ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                           value="<?= set_value('username') ?>" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
        <?= form_close() ?>

        <div class="text-center mt-4">
            <small class="text-muted">Belum punya akun? <a href="<?= base_url('register') ?>" style="color:#1a2744;font-weight:600;">Daftar di sini</a></small>
        </div>
        <div class="mt-4 p-3 rounded-3" style="background:#f8fafc;font-size:.78rem;color:#888;">
            <strong>Demo Login:</strong><br>
            Admin: <code>admin</code> / <code>password</code><br>
            Siswa: <code>siswa</code> / <code>password</code>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
