<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php
$p = $peminjaman;
$today = date('Y-m-d');
$selisih = (strtotime($today) - strtotime($p->tgl_due)) / 86400;
$terlambat = $selisih > 0;
$denda = $terlambat ? (int)$selisih * 1000 : 0;
$durasi_pinjam = round((strtotime($today) - strtotime($p->tgl_pinjam)) / 86400);
?>

<style>
/* ── Timeline ── */
.tl-wrap { position: relative; padding-left: 1.5rem; }
.tl-wrap::before {
    content: '';
    position: absolute;
    left: 7px; top: 8px; bottom: 8px;
    width: 2px;
    background: #e8ecf0;
    border-radius: 2px;
}
.tl-item { position: relative; margin-bottom: 1.25rem; }
.tl-item:last-child { margin-bottom: 0; }
.tl-dot {
    position: absolute;
    left: -1.5rem; top: 3px;
    width: 14px; height: 14px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #d1d5db;
    background: #fff;
}
.tl-dot.done { background: #1a2744; box-shadow: 0 0 0 2px #1a2744; }
.tl-dot.warn { background: #e74c3c; box-shadow: 0 0 0 2px #e74c3c; }
.tl-dot.now  { background: #4a90d9; box-shadow: 0 0 0 2px #4a90d9; }
.tl-label { font-size: .72rem; color: #9ca3af; margin-bottom: .15rem; font-weight: 500; }
.tl-value { font-size: .9rem; font-weight: 600; color: #2c3e50; }
.tl-note  { font-size: .78rem; margin-top: .1rem; }

/* ── Info cell ── */
.info-cell { background: #f8fafc; border-radius: 10px; padding: 1rem 1.1rem; height: 100%; }
.info-cell .ic-label { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: #9ca3af; margin-bottom: .35rem; }
.info-cell .ic-value { font-size: .95rem; font-weight: 600; color: #1f2937; }
.info-cell .ic-sub   { font-size: .8rem; color: #6b7280; margin-top: .15rem; }

/* ── Denda ── */
.denda-row {
    display: flex; justify-content: space-between; align-items: center;
    font-size: .875rem; color: #555;
    padding: .45rem 0;
    border-bottom: 1px solid #f0f0f0;
}
.denda-row:last-child { border-bottom: none; }
</style>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h5 class="fw-bold mb-1">Proses Pengembalian</h5>
        <small class="text-muted">Periksa detail peminjaman sebelum mengkonfirmasi pengembalian</small>
    </div>
    <a href="<?= base_url('peminjaman') ?>" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-4">

<!-- ── Kolom Kiri ── -->
<div class="col-lg-7">

    <!-- Info Anggota & Buku -->
    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <div class="info-cell">
                <div class="ic-label"><i class="bi bi-person me-1"></i>Anggota</div>
                <div class="ic-value"><?= htmlspecialchars($p->nama_anggota) ?></div>
                <div class="ic-sub"><?= htmlspecialchars($p->no_anggota) ?></div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="info-cell">
                <div class="ic-label"><i class="bi bi-book me-1"></i>Buku</div>
                <div class="ic-value"><?= htmlspecialchars($p->judul) ?></div>
                <div class="ic-sub"><?= htmlspecialchars($p->pengarang) ?></div>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6><i class="bi bi-clock-history me-2 text-muted"></i>Kronologi Peminjaman</h6>
            <span class="badge bg-light text-muted fw-normal" style="font-size:.75rem;"><?= $durasi_pinjam ?> hari dipinjam</span>
        </div>
        <div class="card-body py-3">
            <div class="tl-wrap">
                <div class="tl-item">
                    <div class="tl-dot done"></div>
                    <div class="tl-label">Tanggal Pinjam</div>
                    <div class="tl-value"><?= date('d M Y', strtotime($p->tgl_pinjam)) ?></div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot <?= $terlambat ? 'warn' : 'done' ?>"></div>
                    <div class="tl-label">Batas Pengembalian</div>
                    <div class="tl-value"><?= date('d M Y', strtotime($p->tgl_due)) ?></div>
                    <?php if ($terlambat): ?>
                        <div class="tl-note text-danger"><i class="bi bi-exclamation-circle me-1"></i>Terlewat <?= (int)$selisih ?> hari</div>
                    <?php else: ?>
                        <div class="tl-note text-success"><i class="bi bi-check-circle me-1"></i>Masih dalam batas waktu</div>
                    <?php endif; ?>
                </div>
                <div class="tl-item">
                    <div class="tl-dot now"></div>
                    <div class="tl-label">Dikembalikan Hari Ini</div>
                    <div class="tl-value"><?= date('d M Y') ?></div>
                    <div class="tl-note text-muted">Tanggal pengembalian aktual</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ── Kolom Kanan ── -->
<div class="col-lg-5 d-flex flex-column gap-3">

    <!-- Denda -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <?php if ($terlambat): ?>
                    <i class="bi bi-calculator me-2 text-warning"></i>Kalkulasi Denda
                <?php else: ?>
                    <i class="bi bi-check-circle me-2 text-success"></i>Status Denda
                <?php endif; ?>
            </h6>
        </div>
        <div class="card-body">
            <?php if ($terlambat): ?>
                <div class="denda-row">
                    <span>Hari terlambat</span>
                    <span class="fw-semibold"><?= (int)$selisih ?> hari</span>
                </div>
                <div class="denda-row">
                    <span>Tarif per hari</span>
                    <span class="fw-semibold">Rp 1.000</span>
                </div>
                <div class="denda-row mt-1">
                    <span class="fw-bold">Total Denda</span>
                    <span class="fw-bold text-danger fs-6">Rp <?= number_format($denda, 0, ',', '.') ?></span>
                </div>
            <?php else: ?>
                <div class="d-flex align-items-center gap-3">
                    <div style="width:42px;height:42px;border-radius:10px;background:#2ecc7122;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-check-lg text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-success" style="font-size:.9rem;">Tidak Ada Denda</div>
                        <div class="text-muted" style="font-size:.8rem;">Buku dikembalikan tepat waktu</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Konfirmasi -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-shield-check me-2 text-muted"></i>Konfirmasi Pengembalian</h6>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3" style="font-size:.85rem;">
                Dengan mengklik <strong>Konfirmasi</strong>, status peminjaman akan diubah menjadi
                <em>Dikembalikan</em><?= $terlambat
                    ? ' dan denda sebesar <strong>Rp '.number_format($denda,0,',','.').'</strong> akan dicatat.'
                    : ' tanpa denda.' ?>
            </p>
            <form action="<?= base_url('peminjaman/proses_kembali/' . $p->id) ?>" method="post">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="<?= base_url('peminjaman') ?>" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-arrow-return-left me-1"></i>Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
</div>
