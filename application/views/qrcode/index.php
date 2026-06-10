<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow text-center">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-qr-code me-2" style="color:#1a2744"></i>Scan QR Code untuk Mengakses E-Library</h6>
            </div>
            <div class="card-body py-4">
                <img src="<?= $qr_image ?>?t=<?= time() ?>"
                     width="250" height="250"
                     class="mb-3"
                     style="border-radius:12px;"
                     alt="QR Code Akses E-Library">
                <p class="text-muted small mb-1">Arahkan kamera HP ke QR Code untuk membuka aplikasi</p>
                <p class="mb-0"><code style="font-size:.75rem;"><?= htmlspecialchars($app_url) ?></code></p>
            </div>
        </div>
    </div>
</div>
