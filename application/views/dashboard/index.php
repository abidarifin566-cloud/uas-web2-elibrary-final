<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1a274418;">
                <i class="bi bi-journal-richtext" style="color:#1a2744;"></i>
            </div>
            <div>
                <div class="stat-label">Total Buku</div>
                <div class="stat-value"><?= number_format($total_buku) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1a274418;">
                <i class="bi bi-people" style="color:#1a2744;"></i>
            </div>
            <div>
                <div class="stat-label">Total Anggota</div>
                <div class="stat-value"><?= number_format($total_anggota) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1a274418;">
                <i class="bi bi-arrow-left-right" style="color:#1a2744;"></i>
            </div>
            <div>
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-value"><?= number_format($total_peminjaman) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1a274418;">
                <i class="bi bi-clock-history" style="color:#1a2744;"></i>
            </div>
            <div>
                <div class="stat-label">Terlambat</div>
                <div class="stat-value"><?= number_format($total_terlambat) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Peminjaman Terbaru -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-clock-history me-2" style="color:#4a7fc1"></i>Peminjaman Terbaru</h6>
                <a href="<?= base_url('peminjaman') ?>" class="btn btn-sm" style="background:#f0f2f7; color:#1a2744; font-size:.8rem;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($peminjaman_baru)): ?>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">Anggota</th>
                                <th class="text-center">Buku</th>
                                <th class="text-center">Tanggal Pinjam</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($peminjaman_baru as $p): ?>
                            <tr>
                                <td class="text-center"><?= htmlspecialchars($p->nama_anggota ?? '-') ?></td>
                                <td class="text-center"><?= htmlspecialchars($p->judul ?? '-') ?></td>
                                <td class="text-center"><?= tgl_indo($p->tgl_pinjam) ?></td>
                                <td class="text-center">
                                    <?php
                                    $st = $p->status ?? '';
                                    $cls = $st === 'dipinjam' ? 'badge-dipinjam' : ($st === 'terlambat' ? 'badge-terlambat' : 'badge-dikembalikan');
                                    ?>
                                    <span class="badge <?= $cls ?> px-2 py-1 rounded-pill"><?= ucfirst($st) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data peminjaman
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Info Denda -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-cash-coin me-2" style="color:#c0392b"></i>Ringkasan Denda</h6>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-4">
                <div class="stat-icon mb-3" style="background:#c0392b18; width:64px; height:64px; border-radius:16px; font-size:1.8rem;">
                    <i class="bi bi-cash-stack" style="color:#c0392b;"></i>
                </div>
                <div class="text-muted small mb-1">Total Denda Belum Bayar</div>
                <div style="font-size:1.8rem; font-weight:700; color:#c0392b;">
                    Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?>
                </div>
                <a href="<?= base_url('denda') ?>" class="btn btn-sm mt-3" style="background:#1a2744; color:#fff; border-radius:8px; padding:8px 20px;">
                    <i class="bi bi-arrow-right me-1"></i>Kelola Denda
                </a>
            </div>
        </div>
    </div>
</div>
