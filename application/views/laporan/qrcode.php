<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow text-center">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-qr-code me-2" style="color:#1a2744"></i>QR Code E-Library</h6>
            </div>
            <div class="card-body py-4">
                <img src="<?= $qr_url ?>?t=<?= time() ?>" width="250" height="250" class="mb-3" style="border-radius:12px;" alt="QR Code E-Library">
                <p class="text-muted small mb-1">Scan QR Code ini untuk mengakses E-Library</p>
                <p class="mb-3"><code style="font-size:.75rem;"><?= $site_url ?></code></p>
                <a href="<?= $qr_url ?>" download="qr_elibrary.png" class="btn btn-sm" style="background:#1a2744; color:#fff;">
                    <i class="bi bi-download me-1"></i>Download QR Code
                </a>
            </div>
            <div class="card-footer bg-white">
                <a href="<?= base_url('laporan') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Laporan
                </a>
            </div>
        </div>
    </div>
</div>
