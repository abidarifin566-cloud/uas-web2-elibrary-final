<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Detail Buku</h5>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('buku/edit/' . $buku->id) ?>" class="btn btn-outline-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="<?= base_url('buku') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3 text-center">
        <div class="card">
            <div class="card-body py-4">
                <?php
                $cover_map_detail = [
                    'atomic habits'             => 'atomichabits.jpeg',
                    'bumi manusia'              => 'bumimanusia.jpeg',
                    'filosofi teras'            => 'filosofiteras.jpeg',
                    'ikigai'                    => 'ikigai.jpeg',
                    'laskar pelangi'            => 'laskarpelangi.jpeg',
                    'logika pemrograman python' => 'logikapython.jpeg',
                    'machine learning'          => 'machinelearning.jpeg',
                    'merawat luka batin'        => 'merawatlukabatin.jpeg',
                    'rich dad poor dad'         => 'richdapoordad.jpeg',
                    'sapiens'                   => 'sapiens.jpeg',
                    'the 7 habits'              => 'the7habits.jpeg',
                    'the alchemist'             => 'thealchemist.jpeg',
                    'clean code'               => 'thecleancoder.jpeg',
                    'zero to one'              => 'zerotoone.jpeg',
                ];
                $judul_lower = strtolower($buku->judul);
                $cover_file  = null;
                foreach ($cover_map_detail as $key => $file) {
                    if (strpos($judul_lower, $key) !== false) { $cover_file = $file; break; }
                }
                ?>
                <?php if ($cover_file): ?>
                    <img src="<?= base_url('assets/pictures/' . $cover_file) ?>" class="rounded shadow-sm" style="max-width:100%;max-height:280px;object-fit:cover;">
                <?php else: ?>
                    <div class="rounded d-flex align-items-center justify-content-center bg-light" style="height:220px;">
                        <i class="bi bi-book" style="font-size:4rem;color:#ccc;"></i>
                    </div>
                <?php endif; ?>
                <div class="mt-3">
                    <span class="badge rounded-pill <?= $buku->stok > 0 ? 'bg-success' : 'bg-danger' ?> px-3 py-2 fs-6">
                        <?= $buku->stok > 0 ? $buku->stok . ' Stok Tersedia' : 'Stok Habis' ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card">
            <div class="card-header"><h6><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Lengkap</h6></div>
            <div class="card-body">
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($buku->judul) ?></h4>
                <p class="text-muted mb-3">oleh <strong><?= htmlspecialchars($buku->pengarang) ?></strong></p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Penerbit</div>
                            <div class="fw-semibold"><?= htmlspecialchars($buku->penerbit ?? '-') ?></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Tahun Terbit</div>
                            <div class="fw-semibold"><?= $buku->tahun_terbit ?></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">ISBN</div>
                            <div class="fw-semibold"><?= htmlspecialchars($buku->isbn ?? '-') ?></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Kategori</div>
                            <div class="fw-semibold"><?= htmlspecialchars($buku->nama_kategori ?? '-') ?></div>
                        </div>
                    </div>
                </div>

                <?php if ($buku->sinopsis): ?>
                <div>
                    <div class="fw-semibold mb-2">Sinopsis</div>
                    <p class="text-muted lh-lg"><?= nl2br(htmlspecialchars($buku->sinopsis)) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
