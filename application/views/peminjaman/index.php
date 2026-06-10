<?php defined('BASEPATH') OR exit('No direct script access allowed');
$role     = $session_user['role'];
$is_admin = ($role === 'admin');
?>

<style>
.badge-dipinjam     { background:#e8f2fd; color:#1a6fa3; }
.badge-dikembalikan { background:#f0fdf4; color:#16a34a; }
.badge-terlambat    { background:#fff1f2; color:#dc2626; }

.pm-table-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e8ecf3;
    overflow: hidden;
}
.pm-table-card table thead th {
    background: #f8fafd;
    font-size: .78rem;
    font-weight: 600;
    color: #6b7280;
    padding: 11px 16px;
    border-bottom: 1px solid #e8ecf3;
    white-space: nowrap;
    text-transform: none !important;
    letter-spacing: 0 !important;
}
.pm-table-card table tbody td {
    padding: 13px 16px;
    vertical-align: middle;
    font-size: .855rem;
    border-bottom: 1px solid #f3f4f6;
    color: #374151;
}
.pm-table-card table tbody tr:last-child td { border-bottom: none; }
.pm-table-card table tbody tr:hover td { background: #fafbff; }

.avatar-init {
    width: 30px; height: 30px; border-radius: 8px;
    background: #eef2fb; color: #1a2744;
    display: inline-flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: .75rem; flex-shrink: 0;
}

/* Siswa cards */
.pinjam-card {
    background: #fff;
    border: 1px solid #e8ecf3;
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 8px;
}
.pinjam-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 8px;
}
.pinjam-card-title  { font-weight: 600; font-size: .9rem; color: #1a2744; }
.pinjam-card-author { font-size: .75rem; color: #9ca3af; margin-top: 2px; }
.pinjam-card-meta {
    display: flex; flex-wrap: wrap; gap: 14px;
    font-size: .78rem; color: #6b7280;
}
.pinjam-card-meta span { display: flex; align-items: center; gap: 5px; }
.text-late { color: #dc2626; font-weight: 600; }
.text-warn { color: #d97706; font-weight: 500; }
</style>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0" style="font-size:1.05rem; color:#1a2744;">
            <?= $is_admin ? 'Manajemen Peminjaman' : 'Riwayat Peminjaman Saya' ?>
        </h5>
        <small class="text-muted"><?= number_format($total) ?> transaksi</small>
    </div>
    <?php if ($is_admin): ?>
    <a href="<?= base_url('peminjaman/tambah') ?>" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Catat Peminjaman
    </a>
    <?php endif; ?>
</div>

<!-- Search -->
<div class="mb-3">
    <form method="get" action="<?= base_url('peminjaman') ?>">
        <div class="input-group" style="max-width:400px;">
            <span class="input-group-text bg-white border-end-0">
                <i class="bi bi-search text-muted" style="font-size:.85rem;"></i>
            </span>
            <input type="text" name="keyword" class="form-control border-start-0 ps-1"
                style="font-size:.85rem;"
                placeholder="Cari <?= $is_admin ? 'anggota atau judul buku' : 'judul buku' ?>..."
                value="<?= htmlspecialchars($keyword ?? '') ?>">
            <?php if ($keyword): ?>
            <a href="<?= base_url('peminjaman') ?>" class="btn btn-outline-secondary" style="font-size:.85rem;">×</a>
            <?php endif; ?>
            <button class="btn btn-primary" type="submit" style="font-size:.85rem;">Cari</button>
        </div>
    </form>
</div>

<?php if ($is_admin): ?>
<!-- ===== TABEL ADMIN ===== -->
<div class="pm-table-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="text-center">No. Anggota</th>
                    <th class="text-center">Anggota</th>
                    <th class="text-center">Buku</th>
                    <th class="text-center">Tanggal Pinjam</th>
                    <th class="text-center">Jatuh Tempo</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width:110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($peminjaman)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-arrow-left-right d-block fs-3 mb-2"></i>
                        Tidak ada data peminjaman
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($peminjaman as $p):
                    $today     = strtotime(date('Y-m-d'));
                    $terlambat = ($p->status === 'dipinjam' && strtotime($p->tgl_due) < $today);
                    $st        = $terlambat ? 'terlambat' : $p->status;
                    $cls       = ['dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan','terlambat'=>'badge-terlambat'][$st] ?? '';
                    $hari_telat= $terlambat ? (int)ceil((strtotime(date('Y-m-d')) - strtotime($p->tgl_due)) / 86400) : 0;
                    $initial   = mb_strtoupper(mb_substr($p->nama_anggota ?? 'A', 0, 1));
                ?>
                <tr>
                    <td class="text-center">
                        <code style="font-size:.75rem;"><?= htmlspecialchars($p->no_anggota ?? '-') ?></code>
                    </td>
                    <td class="text-center" style="font-weight:600; font-size:.855rem; color:#1a2744;"><?= htmlspecialchars($p->nama_anggota ?? '-') ?></td>
                    <td class="text-center">
                        <div style="font-weight:500;"><?= htmlspecialchars($p->judul ?? '-') ?></div>
                        <?php if (!empty($p->pengarang)): ?>
                        <div style="font-size:.75rem; color:#9ca3af;"><?= htmlspecialchars($p->pengarang) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-center"><?= tgl_indo($p->tgl_pinjam) ?></td>
                    <td class="text-center">
                        <div><?= tgl_indo($p->tgl_due) ?></div>
                        <?php if ($terlambat): ?>
                        <div style="font-size:.72rem; color:#dc2626; font-weight:600;"><?= $hari_telat ?> hari terlambat</div>
                        <?php elseif ($st === 'dikembalikan' && $p->tgl_kembali): ?>
                        <div style="font-size:.72rem; color:#9ca3af;">Kembali <?= tgl_indo($p->tgl_kembali) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <span class="badge <?= $cls ?> rounded-pill px-2 py-1" style="font-size:.74rem;"><?= ucfirst($st) ?></span>
                    </td>
                    <td class="text-center">
                        <?php if ($p->status !== 'dikembalikan'): ?>
                        <a href="<?= base_url('peminjaman/kembali/'.$p->id) ?>" class="btn btn-sm btn-success" style="font-size:.78rem;">
                            <i class="bi bi-arrow-return-left me-1"></i>Kembalikan
                        </a>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pagination): ?>
    <div class="px-4 py-3 border-top d-flex justify-content-center"><?= $pagination ?></div>
    <?php endif; ?>
</div>

<?php else: ?>
<!-- ===== CARD SISWA ===== -->
<?php if (empty($peminjaman)): ?>
<div class="text-center py-5 text-muted">
    <i class="bi bi-bookmark fs-2 d-block mb-2"></i>
    Belum ada riwayat peminjaman.
    <div class="mt-3">
        <a href="<?= base_url('buku') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-search me-1"></i>Cari Buku
        </a>
    </div>
</div>
<?php else: ?>
<?php foreach ($peminjaman as $p):
    $today     = strtotime(date('Y-m-d'));
    $terlambat = ($p->status === 'dipinjam' && strtotime($p->tgl_due) < $today);
    $st        = $terlambat ? 'terlambat' : $p->status;
    $cls       = ['dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan','terlambat'=>'badge-terlambat'][$st] ?? '';
    $diff_hari = (int)ceil((strtotime($p->tgl_due) - $today) / 86400);
?>
<div class="pinjam-card">
    <div class="pinjam-card-top">
        <div>
            <div class="pinjam-card-title"><?= htmlspecialchars($p->judul) ?></div>
            <div class="pinjam-card-author">
                <?= htmlspecialchars($p->pengarang) ?>
                <?php if (!empty($p->nama_kategori)): ?> · <?= htmlspecialchars($p->nama_kategori) ?><?php endif; ?>
            </div>
        </div>
        <span class="badge <?= $cls ?> rounded-pill px-2 py-1" style="font-size:.74rem; white-space:nowrap; flex-shrink:0;"><?= ucfirst($st) ?></span>
    </div>
    <div class="pinjam-card-meta">
        <span><i class="bi bi-calendar-event"></i> Dipinjam: <?= tgl_indo($p->tgl_pinjam) ?></span>
        <?php if ($st === 'dikembalikan' && $p->tgl_kembali): ?>
        <span><i class="bi bi-check2"></i> Dikembalikan: <?= tgl_indo($p->tgl_kembali) ?></span>
        <?php elseif ($terlambat): ?>
        <span class="text-late"><i class="bi bi-exclamation-circle"></i> Terlambat <?= abs($diff_hari) ?> hari (due <?= tgl_indo($p->tgl_due) ?>)</span>
        <?php elseif ($diff_hari <= 3): ?>
        <span class="text-warn"><i class="bi bi-clock"></i> Jatuh tempo <?= tgl_indo($p->tgl_due) ?> (<?= $diff_hari ?> hari lagi)</span>
        <?php else: ?>
        <span><i class="bi bi-calendar-x"></i> Jatuh tempo: <?= tgl_indo($p->tgl_due) ?></span>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>
<?php if ($pagination): ?>
<div class="d-flex justify-content-center mt-3"><?= $pagination ?></div>
<?php endif; ?>
<?php endif; ?>
<?php endif; ?>
