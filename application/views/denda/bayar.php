<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">Konfirmasi Pembayaran Denda</h5></div>
    <a href="<?= base_url('denda') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center"><div class="col-lg-6">
<div class="card border-0 shadow-sm">
    <div class="card-body py-5 text-center px-4">
        <div class="mb-3" style="font-size:4rem;">💰</div>
        <h4 class="fw-bold mb-1"><?= htmlspecialchars($denda->nama_anggota) ?></h4>
        <p class="text-muted mb-1"><?= htmlspecialchars($denda->judul) ?></p>
        <p class="text-muted small mb-4">
            Pinjam: <?= date('d M Y', strtotime($denda->tgl_pinjam)) ?>
            &nbsp;·&nbsp;
            Jatuh Tempo: <?= date('d M Y', strtotime($denda->tgl_due)) ?>
        </p>

        <div class="p-4 rounded-3 mb-4" style="background:#fff3cd;">
            <div class="text-muted small mb-1">Total Denda</div>
            <div style="font-size:2.5rem;font-weight:700;color:#e67e22;">
                Rp <?= number_format($denda->total_denda, 0, ',', '.') ?>
            </div>
            <small class="text-muted"><?= $denda->hari_terlambat ?> hari × Rp 1.000/hari</small>
        </div>

        <form action="<?= base_url('denda/proses_bayar/' . $denda->id) ?>" method="post"
              onsubmit="return confirm('Konfirmasi pembayaran denda ini sebagai LUNAS?')">
            <div class="d-flex gap-2 justify-content-center">
                <a href="<?= base_url('denda') ?>" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-check-circle me-1"></i>Konfirmasi Lunas
                </button>
            </div>
        </form>
    </div>
</div>
</div></div>
