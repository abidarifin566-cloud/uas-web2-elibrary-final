<?php defined('BASEPATH') OR exit('No direct script access allowed');

// Cover map
$cover_map = [
    'atomic habits'              => 'atomichabits.jpeg',
    'bumi manusia'               => 'bumimanusia.jpeg',
    'filosofi teras'             => 'filosofiteras.jpeg',
    'ikigai'                     => 'ikigai.jpeg',
    'laskar pelangi'             => 'laskarpelangi.jpeg',
    'logika pemrograman python'  => 'logikapython.jpeg',
    'machine learning'           => 'machinelearning.jpeg',
    'machine learning with python' => 'machinelearningpython.jpeg',
    'merawat luka batin'         => 'merawatlukabatin.jpeg',
    'rich dad poor dad'          => 'richdapoordad.jpeg',
    'sapiens'                    => 'sapiens.jpeg',
    'the 7 habits'               => 'the7habits.jpeg',
    'the alchemist'              => 'thealchemist.jpeg',
    'clean code'                 => 'thecleancoder.jpeg',
    'zero to one'                => 'zerotoone.jpeg',
];
function siswa_cover($judul, $map) {
    $j = strtolower(trim($judul));
    foreach ($map as $k => $f) {
        if (strpos($j, $k) !== false || strpos($k, $j) !== false) return $f;
    }
    return null;
}

$nama    = $this->session->userdata('nama_lengkap');
$today   = date('Y-m-d');
?>

<style>
/* Greeting */
.greeting-card {
    background: linear-gradient(135deg, #1a2744 0%, #243460 100%);
    border-radius: 16px;
    padding: 28px 32px;
    color: #fff;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}
.greeting-card .greet-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 4px; }
.greeting-card .greet-sub   { font-size: .85rem; color: rgba(255,255,255,.65); }
.greeting-card .greet-icon  { font-size: 4rem; opacity: .25; }

/* Stat mini */
.siswa-stat {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    height: 100%;
}
.siswa-stat .s-icon {
    width: 46px; height: 46px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.siswa-stat .s-label { font-size: .75rem; color: #9ca3af; font-weight: 500; }
.siswa-stat .s-val   { font-size: 1.4rem; font-weight: 700; color: #1a2744; line-height: 1.1; }

/* Book card horizontal — untuk pinjam aktif */
.pinjam-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    padding: 14px;
    display: flex;
    gap: 14px;
    align-items: flex-start;
    margin-bottom: 12px;
    transition: transform .15s;
}
.pinjam-card:hover { transform: translateX(3px); }
.pinjam-cover {
    width: 60px; height: 88px;
    border-radius: 6px;
    object-fit: cover;
    flex-shrink: 0;
    background: #e8ecf4;
}
.pinjam-cover-ph {
    width: 60px; height: 88px;
    border-radius: 6px;
    background: linear-gradient(135deg,#1a2744,#243460);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.pinjam-cover-ph i { color: rgba(255,255,255,.4); font-size: 1.4rem; }
.pinjam-info .p-title   { font-size: .85rem; font-weight: 600; color: #1a2744; margin-bottom: 2px; }
.pinjam-info .p-author  { font-size: .75rem; color: #9ca3af; margin-bottom: 8px; }
.pinjam-info .p-due     { font-size: .75rem; font-weight: 500; }
.due-ok      { color: #16a34a; }
.due-warning { color: #d97706; }
.due-late    { color: #dc2626; }

/* Riwayat table ringan */
.riwayat-table td, .riwayat-table th { font-size: .8rem; vertical-align: middle; }
.badge-dipinjam     { background: #e8f4fd; color: #1a6fa3; }
.badge-terlambat    { background: #fef2f2; color: #dc2626; }
.badge-dikembalikan { background: #f0fdf4; color: #16a34a; }
</style>

<!-- Greeting -->
<div class="greeting-card">
    <div>
        <div class="greet-title">Halo, <?= htmlspecialchars(explode(' ', $nama)[0]) ?>!</div>
        <div class="greet-sub">
            <?php if ($anggota): ?>
                No. Anggota: <strong><?= $anggota->no_anggota ?></strong> &nbsp;·&nbsp; <?= date('l, d F Y') ?>
            <?php else: ?>
                Selamat datang di E-Library
            <?php endif; ?>
        </div>
    </div>
    <i class="bi bi-book-half greet-icon"></i>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="siswa-stat">
            <div class="s-icon" style="background:#4a7fc118;">
                <i class="bi bi-book-fill" style="color:#4a7fc1;"></i>
            </div>
            <div>
                <div class="s-label">Sedang Dipinjam</div>
                <div class="s-val"><?= $total_pinjam ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="siswa-stat">
            <div class="s-icon" style="background:#16a34a18;">
                <i class="bi bi-check-circle-fill" style="color:#16a34a;"></i>
            </div>
            <div>
                <div class="s-label">Sudah Dikembalikan</div>
                <div class="s-val"><?= $total_selesai ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="siswa-stat">
            <div class="s-icon" style="background:#c0392b18;">
                <i class="bi bi-cash-coin" style="color:#c0392b;"></i>
            </div>
            <div>
                <div class="s-label">Denda Belum Bayar</div>
                <div class="s-val" style="font-size:1rem;">Rp <?= number_format($denda_saya, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="siswa-stat">
            <div class="s-icon" style="background:#1a274418;">
                <i class="bi bi-journal-richtext" style="color:#1a2744;"></i>
            </div>
            <div>
                <div class="s-label">Total Koleksi</div>
                <div class="s-val"><?= number_format($total_buku) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Buku Sedang Dipinjam -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-bookmark-fill me-2" style="color:#4a7fc1;"></i>Sedang Dipinjam</h6>
                <a href="<?= base_url('peminjaman') ?>" class="btn btn-sm" style="background:#f0f2f7;color:#1a2744;font-size:.78rem;">Lihat Semua</a>
            </div>
            <div class="card-body">
                <?php if (empty($pinjam_aktif)): ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    Tidak ada buku yang sedang dipinjam
                </div>
                <?php else: ?>
                <?php foreach ($pinjam_aktif as $p):
                    $cover = siswa_cover($p->judul, $cover_map);
                    $due   = $p->tgl_due;
                    $diff  = (strtotime($due) - strtotime($today)) / 86400;
                    if ($p->status === 'terlambat' || $diff < 0) {
                        $due_class = 'due-late';
                        $due_text  = 'Terlambat ' . abs((int)$diff) . ' hari';
                    } elseif ($diff <= 3) {
                        $due_class = 'due-warning';
                        $due_text  = 'Jatuh tempo ' . (int)$diff . ' hari lagi';
                    } else {
                        $due_class = 'due-ok';
                        $due_text  = 'Kembali: ' . date('d M Y', strtotime($due));
                    }
                ?>
                <div class="pinjam-card">
                    <?php if ($cover): ?>
                        <img src="<?= base_url('assets/pictures/' . $cover) ?>" class="pinjam-cover" alt="">
                    <?php else: ?>
                        <div class="pinjam-cover-ph"><i class="bi bi-book"></i></div>
                    <?php endif; ?>
                    <div class="pinjam-info flex-grow-1">
                        <div class="p-title"><?= htmlspecialchars($p->judul) ?></div>
                        <div class="p-author"><?= htmlspecialchars($p->pengarang) ?></div>
                        <div class="p-due <?= $due_class ?>">
                            <i class="bi bi-clock me-1"></i><?= $due_text ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-clock-history me-2" style="color:#1a2744;"></i>Riwayat Peminjaman</h6>
                <a href="<?= base_url('buku') ?>" class="btn btn-sm" style="background:#f0f2f7;color:#1a2744;font-size:.78rem;">
                    <i class="bi bi-search me-1"></i>Cari Buku
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($riwayat)): ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada riwayat
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table riwayat-table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">Buku</th>
                                <th class="text-center">Tanggal Pinjam</th>
                                <th class="text-center">Tanggal Kembali</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($riwayat as $r): ?>
                            <tr>
                                <td class="text-center">
                                    <div style="font-weight:600;color:#1a2744;"><?= htmlspecialchars($r->judul) ?></div>
                                    <div style="font-size:.72rem;color:#9ca3af;"><?= htmlspecialchars($r->pengarang) ?></div>
                                </td>
                                <td class="text-center"><?= date('d M Y', strtotime($r->tgl_pinjam)) ?></td>
                                <td class="text-center">
                                    <?= $r->tgl_kembali ? date('d M Y', strtotime($r->tgl_kembali)) : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $st  = $r->status;
                                    $cls = $st === 'dipinjam' ? 'badge-dipinjam' : ($st === 'terlambat' ? 'badge-terlambat' : 'badge-dikembalikan');
                                    ?>
                                    <span class="badge <?= $cls ?> rounded-pill px-2 py-1"><?= ucfirst($st) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
