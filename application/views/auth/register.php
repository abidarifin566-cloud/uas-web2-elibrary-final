<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi — E-Library</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #1a2744 0%, #243460 50%, #111b33 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 0;
        }
        .reg-card {
            background: #fff; border-radius: 20px; padding: 44px 40px;
            width: 520px; box-shadow: 0 20px 60px rgba(0,0,0,.35);
        }
        .reg-card h4 { font-weight: 700; color: #1a2744; }
        .form-control { border-radius: 10px; border-color: #dde3ec; padding: 11px 14px; font-size: .875rem; }
        .form-control:focus { border-color: #1a2744; box-shadow: 0 0 0 3px rgba(26,39,68,.12); }
        .form-label { font-weight: 500; font-size: .875rem; color: #444; }
        .btn-daftar {
            background: #1a2744; color: #fff; border: none;
            border-radius: 10px; padding: 12px; font-weight: 600; width: 100%;
        }
        .btn-daftar:hover { background: #243460; }
        .alert { border-radius: 10px; font-size: .85rem; border: none; }
    </style>
</head>
<body>
<div class="reg-card">
    <div class="text-center mb-4">
        <i class="bi bi-book-half" style="font-size:2.5rem;color:#1a2744;"></i>
        <h4 class="mt-2">Daftar Akun Baru</h4>
        <p class="text-muted small">Buat akun untuk mengakses E-Library</p>
    </div>

    <?php if (isset($error_form)): ?>
        <div class="alert alert-warning"><i class="bi bi-info-circle-fill me-2"></i><?= $error_form ?></div>
    <?php endif; ?>

    <?= form_open('register') ?>
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap Anda"
                   value="<?= set_value('nama_lengkap') ?>" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="username unik"
                       value="<?= set_value('username') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@domain.com"
                       value="<?= set_value('email') ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
            </div>
        </div>
        <button type="submit" class="btn-daftar">
            <i class="bi bi-person-plus me-2"></i>Buat Akun
        </button>
    <?= form_close() ?>

    <div class="text-center mt-3">
        <small class="text-muted">Sudah punya akun? <a href="<?= base_url('login') ?>" style="color:#1a2744;font-weight:600;">Login di sini</a></small>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
