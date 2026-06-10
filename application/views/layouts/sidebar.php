<?php
$role         = isset($session_user['role']) ? $session_user['role'] : '';
$nama         = isset($session_user['nama_lengkap']) ? $session_user['nama_lengkap'] : 'User';
$uri_current  = uri_string();
$initial      = strtoupper(substr($nama, 0, 1));

function is_active($segment) {
    $uri = uri_string();
    return (strpos($uri, $segment) !== FALSE) ? 'active' : '';
}
?>
<!-- SIDEBAR -->
<nav id="sidebar">
    <div class="brand">
        <h5><i class="bi bi-book-half me-2"></i>E-Library</h5>
        <small>Sistem Perpustakaan Digital</small>
    </div>

    <div class="mt-2">
        <div class="nav-section">Menu Utama</div>
        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (strpos($uri_current,'dashboard') !== FALSE || $uri_current == '') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section mt-2">Katalog</div>
        <a href="<?= base_url('buku') ?>" class="nav-link <?= (strpos($uri_current,'buku') !== FALSE && strpos($uri_current,'api') === FALSE) ? 'active' : '' ?>">
            <i class="bi bi-journal-richtext"></i> Data Buku
        </a>
        <a href="<?= base_url('kategori') ?>" class="nav-link <?= strpos($uri_current,'kategori') !== FALSE ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Kategori
        </a>

        <div class="nav-section mt-2">Sirkulasi</div>
        <a href="<?= base_url('peminjaman') ?>" class="nav-link <?= strpos($uri_current,'peminjaman') !== FALSE ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right"></i> Peminjaman
        </a>
        <a href="<?= base_url('denda') ?>" class="nav-link <?= strpos($uri_current,'denda') !== FALSE ? 'active' : '' ?>">
            <i class="bi bi-cash-coin"></i> Denda
        </a>

        <?php if ($role === 'admin'): ?>
        <div class="nav-section mt-2">Manajemen</div>
        <a href="<?= base_url('anggota') ?>" class="nav-link <?= strpos($uri_current,'anggota') !== FALSE ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Anggota
        </a>
        <a href="<?= base_url('laporan') ?>" class="nav-link <?= strpos($uri_current,'laporan') !== FALSE ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan
        </a>
        <a href="<?= base_url('qrcode') ?>" class="nav-link <?= ($uri_current === 'qrcode') ? 'active' : '' ?>">
            <i class="bi bi-qr-code-scan"></i> QR Code Akses E-Library
        </a>

        <div class="nav-section mt-2">Developer</div>
        <a href="<?= base_url('api/docs') ?>" class="nav-link <?= strpos($uri_current,'api') !== FALSE ? 'active' : '' ?>" target="_blank">
            <i class="bi bi-braces"></i> API Docs
        </a>
        <?php endif; ?>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <?php
            $foto = $this->session->userdata('foto');
            $foto_src = ($foto && file_exists(FCPATH.'uploads/foto/'.$foto))
                ? base_url('uploads/foto/'.$foto)
                : null;
            ?>
            <?php if ($foto_src): ?>
                <img src="<?= $foto_src ?>" class="user-avatar" style="object-fit:cover;" alt="foto">
            <?php else: ?>
                <div class="user-avatar"><?= $initial ?></div>
            <?php endif; ?>
            <div>
                <div class="user-name"><?= htmlspecialchars($nama) ?></div>
                <span class="user-role"><?= ucfirst($role) ?></span>
            </div>
        </div>
        <div class="d-flex gap-1 mt-2">
            <a href="<?= base_url('profile') ?>" class="btn btn-sm btn-outline-light flex-fill">
                <i class="bi bi-person-circle me-1"></i>Profil
            </a>
            <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light flex-fill">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>

<!-- MAIN -->
<div id="main">
    <!-- TOPBAR -->
    <div id="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light btn-sm sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h6><?= isset($title) ? htmlspecialchars($title) : 'Dashboard' ?></h6>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small"><?= date('d M Y') ?></span>
        </div>
    </div>

    <!-- FLASH MESSAGES -->
    <div id="content">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
