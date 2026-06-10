<?php defined('BASEPATH') OR exit('No direct script access allowed');
$role     = $session_user['role'];
$is_admin = ($role === 'admin');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0"><?= $is_admin ? 'Manajemen Denda' : 'Denda Saya' ?></h5>
        <small class="text-muted"><?= $is_admin ? 'Rekap denda keterlambatan pengembalian buku' : 'Riwayat denda keterlambatan Anda' ?></small>
    </div>
</div>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($is_admin): ?>
<!-- ======== STAT CARDS ADMIN ======== -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1a274418;"><i class="bi bi-receipt" style="color:#1a2744;"></i></div>
            <div><div class="stat-label">Total Kasus</div><div class="stat-value"><?= $total ?></div><div style="font-size:.72rem;color:transparent;">-</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#c0392b18;"><i class="bi bi-hourglass-split" style="color:#c0392b;"></i></div>
            <div>
                <div class="stat-label">Belum Lunas</div>
                <div class="stat-value"><?= $count_belum ?></div>
                <div style="font-size:.72rem;color:#9ca3af;">Rp <?= number_format($total_denda,0,',','.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#2d7d6f18;"><i class="bi bi-check-circle" style="color:#2d7d6f;"></i></div>
            <div>
                <div class="stat-label">Sudah Lunas</div>
                <div class="stat-value"><?= $count_lunas ?></div>
                <div style="font-size:.72rem;color:#9ca3af;">Rp <?= number_format($total_lunas,0,',','.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#4a7fc118;"><i class="bi bi-cash-stack" style="color:#4a7fc1;"></i></div>
            <div>
                <div class="stat-label">Total Terkumpul</div>
                <div class="stat-value"><?= $count_lunas ?></div>
                <div style="font-size:.72rem;color:#9ca3af;">Rp <?= number_format($total_lunas,0,',','.') ?></div>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- ======== INFO SISWA ======== -->
<div class="p-4 rounded-3 mb-4 d-flex align-items-center gap-4 flex-wrap"
     style="background:<?= $total_denda > 0 ? '#fff5f5' : '#f0fdf4' ?>;border:1.5px solid <?= $total_denda > 0 ? '#fecaca' : '#bbf7d0' ?>;">
    <div style="font-size:2.5rem;"><?= $total_denda > 0 ? '⚠️' : '✅' ?></div>
    <div>
        <div class="fw-bold" style="color:<?= $total_denda > 0 ? '#dc2626' : '#16a34a' ?>;font-size:1rem;">
            <?= $total_denda > 0 ? 'Anda memiliki denda yang belum dibayar' : 'Tidak ada denda yang belum dibayar' ?>
        </div>
        <?php if ($total_denda > 0): ?>
        <div class="mt-1" style="font-size:.875rem;color:#6b7280;">
            Total denda belum bayar: <strong style="color:#dc2626;">Rp <?= number_format($total_denda,0,',','.') ?></strong><br>
            Silakan hubungi petugas perpustakaan untuk melakukan pembayaran.
        </div>
        <?php else: ?>
        <div style="font-size:.875rem;color:#6b7280;">Semua denda Anda sudah lunas. Terima kasih!</div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="get" action="<?= base_url('denda') ?>">
            <div class="input-group" style="max-width:420px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="keyword" class="form-control border-start-0 ps-0"
                    placeholder="<?= $is_admin ? 'Cari nama, judul buku, status...' : 'Cari judul buku...' ?>"
                    value="<?= htmlspecialchars($keyword ?? '') ?>">
                <?php if ($keyword): ?>
                <a href="<?= base_url('denda') ?>" class="btn btn-outline-secondary">×</a>
                <?php endif; ?>
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <?php if ($is_admin): ?>
                        <th class="text-center">No. Anggota</th>
                        <th class="text-center">Anggota</th>
                        <?php endif; ?>
                        <th class="text-center">Buku</th>
                        <th class="text-center">Tanggal Pinjam</th>
                        <th class="text-center">Keterlambatan</th>
                        <th class="text-center">Total Denda</th>
                        <th class="text-center">Status</th>
                        <?php if ($is_admin): ?>
                        <th class="text-center" style="width:100px">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($denda)): ?>
                    <tr><td colspan="<?= $is_admin ? 8 : 5 ?>" class="text-center text-muted py-5">
                        <i class="bi bi-cash-coin fs-3 d-block mb-2"></i>Tidak ada data denda
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($denda as $d): ?>
                    <tr>
                        <?php if ($is_admin): ?>
                        <td class="text-center"><code><?= htmlspecialchars($d->no_anggota ?? '-') ?></code></td>
                        <td class="text-center fw-semibold"><?= htmlspecialchars($d->nama_anggota ?? '-') ?></td>
                        <?php endif; ?>
                        <td class="text-center"><?= htmlspecialchars($d->judul ?? '-') ?></td>
                        <td class="text-center"><?= date('d M Y', strtotime($d->tgl_pinjam)) ?></td>
                        <td class="text-center">
                            <span class="badge rounded-pill" style="background:#fdecea;color:#c0645a;font-size:.8rem;padding:.4em .75em;">
                                <i class="bi bi-clock me-1"></i><?= $d->hari_terlambat ?> hari
                            </span>
                        </td>
                        <td class="text-center"><strong class="text-danger">Rp <?= number_format($d->total_denda,0,',','.') ?></strong></td>
                        <td class="text-center">
                            <?php if ($d->status_bayar === 'sudah'): ?>
                                <span class="badge rounded-pill" style="background:#eaf7ef;color:#5aab78;font-size:.8rem;padding:.4em .75em;">
                                    <i class="bi bi-check-circle me-1"></i>Lunas
                                </span>
                            <?php else: ?>
                                <span class="badge rounded-pill" style="background:#fff8e1;color:#b8922a;font-size:.8rem;padding:.4em .75em;">
                                    <i class="bi bi-hourglass-split me-1"></i>Belum Bayar
                                </span>
                            <?php endif; ?>
                        </td>
                        <?php if ($is_admin): ?>
                        <td class="text-center">
                            <?php if ($d->status_bayar !== 'sudah'): ?>
                            <a href="<?= base_url('denda/bayar/'.$d->id) ?>" class="btn btn-sm btn-success">
                                <i class="bi bi-cash me-1"></i>Bayar
                            </a>
                            <?php else: ?>
                            <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if ($pagination): ?>
    <div class="card-footer bg-white py-3 d-flex justify-content-center"><?= $pagination ?></div>
    <?php endif; ?>
</div>
