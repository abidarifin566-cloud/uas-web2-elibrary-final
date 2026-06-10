<?php defined('BASEPATH') OR exit('No direct script access allowed');

$role = $this->session->userdata('role');
$is_admin = ($role === 'admin');

$cover_map = [
    'atomic habits'                => 'atomichabits.jpeg',
    'bumi manusia'                 => 'bumimanusia.jpeg',
    'filosofi teras'               => 'filosofiteras.jpeg',
    'ikigai'                       => 'ikigai.jpeg',
    'laskar pelangi'               => 'laskarpelangi.jpeg',
    'logika pemrograman python'    => 'logikapython.jpeg',
    'machine learning'             => 'machinelearning.jpeg',
    'machine learning with python' => 'machinelearningpython.jpeg',
    'merawat luka batin'           => 'merawatlukabatin.jpeg',
    'rich dad poor dad'            => 'richdapoordad.jpeg',
    'sapiens'                      => 'sapiens.jpeg',
    'the 7 habits'                 => 'the7habits.jpeg',
    'the alchemist'                => 'thealchemist.jpeg',
    'clean code'                   => 'thecleancoder.jpeg',
    'zero to one'                  => 'zerotoone.jpeg',
];

function get_cover_local($judul, $cover_map) {
    $judul_lower = strtolower(trim($judul));
    foreach ($cover_map as $key => $file) {
        if (strpos($judul_lower, $key) !== false || strpos($key, $judul_lower) !== false)
            return $file;
    }
    return null;
}

$qs_base   = implode('&', $qs_parts ?? []);
$qs_prefix = $qs_base ? $qs_base . '&' : '';
?>

<style>
.book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 20px; }

.book-card {
    display: flex; flex-direction: column;
    background: #fff; border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0,0,0,.08);
    overflow: hidden;
    transition: transform .2s, box-shadow .2s;
    position: relative;
}
.book-card:hover { transform: translateY(-5px) scale(1.02); box-shadow: 0 10px 30px rgba(26,39,68,.18); }

.book-cover-wrap {
    position: relative; width: 100%; aspect-ratio: 2/3;
    background: #e8ecf4; overflow: hidden; flex-shrink: 0;
}
.book-cover-wrap img { width:100%; height:100%; object-fit:cover; display:block; transition: transform .3s; }
.book-card:hover .book-cover-wrap img { transform: scale(1.05); }

.book-cover-placeholder {
    width:100%; height:100%;
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    background: linear-gradient(135deg,#1a2744,#243460);
    gap:8px; padding:16px; text-align:center;
}
.book-cover-placeholder i    { font-size:2.5rem; color:rgba(255,255,255,.4); }
.book-cover-placeholder span { font-size:.72rem; font-weight:500; color:rgba(255,255,255,.7); line-height:1.3; }

.book-stok-badge {
    position:absolute; top:8px; right:8px;
    font-size:.65rem; font-weight:700; padding:3px 8px; border-radius:20px;
}
.book-stok-badge.ada   { background:rgba(34,197,94,.88); color:#fff; }
.book-stok-badge.habis { background:rgba(239,68,68,.88);  color:#fff; }

/* Overlay admin */
.book-overlay {
    position:absolute; inset:0;
    background:rgba(26,39,68,.72);
    display:flex; align-items:center; justify-content:center; gap:8px;
    opacity:0; transition:opacity .2s;
}
.book-card:hover .book-overlay { opacity:1; }
.book-overlay .btn { font-size:.75rem; padding:6px 12px; }

/* Overlay siswa — tombol pinjam di bawah cover */
.book-pinjam-btn {
    width:100%; border:none; border-radius:0;
    background:#1a2744; color:#fff;
    font-size:.78rem; font-weight:600;
    padding:9px 0;
    display:flex; align-items:center; justify-content:center; gap:6px;
    cursor:pointer; transition:.15s;
    opacity:0;
}
.book-card:hover .book-pinjam-btn { opacity:1; }
.book-pinjam-btn:hover { background:#243460; }
.book-pinjam-btn.habis { background:#9ca3af; cursor:not-allowed; }

.book-info { padding:10px 12px 12px; flex:1; display:flex; flex-direction:column; gap:2px; }
.book-title {
    font-size:.82rem; font-weight:600; color:#1a2744; line-height:1.3;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
}
.book-author { font-size:.72rem; color:#9ca3af; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.book-category {
    margin-top:5px; font-size:.68rem; font-weight:600;
    color:#4a90d9; background:#e8f4fd;
    display:inline-block; padding:2px 8px; border-radius:20px; align-self:flex-start;
}

.paging-wrap { display:flex; align-items:center; justify-content:center; gap:6px; margin-top:28px; flex-wrap:wrap; }
.paging-btn {
    min-width:36px; height:36px; padding:0 10px; border-radius:8px;
    border:1.5px solid #e5e7eb; background:#fff; color:#1a2744;
    font-size:.83rem; font-weight:500;
    display:flex; align-items:center; justify-content:center;
    text-decoration:none; transition:.15s;
}
.paging-btn:hover  { border-color:#1a2744; background:#f3f6fb; color:#1a2744; }
.paging-btn.active { background:#1a2744; border-color:#1a2744; color:#fff; }
.paging-btn.disabled { opacity:.35; pointer-events:none; }
.paging-info { font-size:.8rem; color:#9ca3af; margin:0 6px; }

.filter-card {
    background:#fff; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.06);
    padding:14px 18px; margin-bottom:20px;
    display:flex; align-items:center; gap:12px; flex-wrap:wrap;
}
</style>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0"><?= $is_admin ? 'Manajemen Buku' : 'Katalog Buku' ?></h5>
        <small class="text-muted">Total <?= number_format($total) ?> buku terdaftar</small>
    </div>
    <?php if ($is_admin): ?>
    <a href="<?= base_url('buku/tambah') ?>" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Tambah Buku
    </a>
    <?php endif; ?>
</div>

<!-- Search & Filter -->
<div class="filter-card">
    <form method="get" action="<?= base_url('buku') ?>" class="d-flex align-items-center gap-2 flex-grow-1 flex-wrap">
        <?php if (!empty($kategori_id)): ?>
        <input type="hidden" name="kategori_id" value="<?= $kategori_id ?>">
        <?php endif; ?>
        <div class="input-group" style="max-width:380px;">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="keyword" class="form-control border-start-0 ps-0"
                placeholder="Cari judul, pengarang, kategori..."
                value="<?= htmlspecialchars($keyword ?? '') ?>">
            <?php if ($keyword): ?>
            <a href="<?= base_url('buku' . ($kategori_id ? '?kategori_id='.$kategori_id : '')) ?>" class="btn btn-outline-secondary">×</a>
            <?php endif; ?>
        </div>
        <button class="btn btn-primary" type="submit">Cari</button>
    </form>
    <?php if (!empty($nama_kategori_filter)): ?>
    <span class="badge" style="background:#e8f4fd;color:#1a6fa3;font-size:.82rem;padding:.45em 1em;">
        <i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($nama_kategori_filter) ?>
        <a href="<?= base_url('buku'.($keyword ? '?keyword='.urlencode($keyword) : '')) ?>" class="ms-2 text-danger" style="text-decoration:none;">×</a>
    </span>
    <?php endif; ?>
    <span class="text-muted small ms-auto"><?= $total ?> hasil</span>
</div>

<!-- Book Grid -->
<?php if (empty($buku)): ?>
<div class="card">
    <div class="card-body text-center text-muted py-5">
        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data buku
    </div>
</div>
<?php else: ?>
<div class="book-grid">
    <?php foreach ($buku as $b):
        $stok_ok   = $b->stok > 0;
        $local_img = get_cover_local($b->judul, $cover_map);
        $cover_src = $local_img ? base_url('assets/pictures/' . $local_img) : null;
    ?>
    <div class="book-card">
        <div class="book-cover-wrap">
            <?php if ($cover_src): ?>
                <img src="<?= $cover_src ?>" alt="<?= htmlspecialchars($b->judul) ?>" loading="lazy"
                     onerror="this.parentNode.innerHTML='<div class=book-cover-placeholder><i class=bi>&#xF12A;</i><span><?= addslashes(htmlspecialchars($b->judul)) ?></span></div>'">
            <?php else: ?>
                <div class="book-cover-placeholder"><i class="bi bi-book"></i><span><?= htmlspecialchars($b->judul) ?></span></div>
            <?php endif; ?>

            <span class="book-stok-badge <?= $stok_ok ? 'ada' : 'habis' ?>">
                <?= $stok_ok ? $b->stok.' stok' : 'Habis' ?>
            </span>

            <?php if ($is_admin): ?>
            <!-- Overlay admin -->
            <div class="book-overlay">
                <a href="<?= base_url('buku/detail/'.$b->id) ?>" class="btn btn-sm" style="background:#fff;color:#1a2744;"><i class="bi bi-eye"></i></a>
                <a href="<?= base_url('buku/edit/'.$b->id) ?>"   class="btn btn-sm" style="background:#fff;color:#1a2744;"><i class="bi bi-pencil"></i></a>
                <button class="btn btn-sm" style="background:#fff;color:#1a2744;"
                    onclick="confirmHapus('<?= base_url('buku/hapus/'.$b->id) ?>','<?= addslashes($b->judul) ?>')">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <?php endif; ?>
        </div>

        <div class="book-info">
            <div class="book-title"><?= htmlspecialchars($b->judul) ?></div>
            <div class="book-author"><?= htmlspecialchars($b->pengarang) ?></div>
            <?php if ($b->nama_kategori): ?>
            <span class="book-category"><?= htmlspecialchars($b->nama_kategori) ?></span>
            <?php endif; ?>
        </div>

        <!-- Tombol pinjam untuk siswa -->
        <?php if (!$is_admin): ?>
        <?php if ($stok_ok): ?>
        <button class="book-pinjam-btn"
            onclick="modalPinjam(<?= $b->id ?>, '<?= addslashes($b->judul) ?>', '<?= addslashes($b->pengarang) ?>', '<?= $b->stok ?>')">
            <i class="bi bi-bookmark-plus"></i> Pinjam
        </button>
        <?php else: ?>
        <button class="book-pinjam-btn habis" disabled>
            <i class="bi bi-x-circle"></i> Stok Habis
        </button>
        <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<div class="paging-wrap">
    <a href="?<?= $qs_prefix ?>page=<?= $page-1 ?>" class="paging-btn <?= $page<=0 ? 'disabled':'' ?>"><i class="bi bi-chevron-left"></i></a>
    <?php for ($i = 0; $i < $total_pages; $i++):
        if ($total_pages > 7) {
            if ($i > 0 && $i < $page-2 && $i == 1) { echo '<span class="paging-info">…</span>'; continue; }
            if ($i > 0 && $i < $page-2) continue;
            if ($i > $page+2 && $i < $total_pages-1) { if ($i == $page+3) echo '<span class="paging-info">…</span>'; continue; }
        }
    ?>
    <a href="?<?= $qs_prefix ?>page=<?= $i ?>" class="paging-btn <?= $i==$page?'active':'' ?>"><?= $i+1 ?></a>
    <?php endfor; ?>
    <a href="?<?= $qs_prefix ?>page=<?= $page+1 ?>" class="paging-btn <?= $page>=$total_pages-1?'disabled':'' ?>"><i class="bi bi-chevron-right"></i></a>
    <span class="paging-info">Hal. <?= $page+1 ?> dari <?= $total_pages ?></span>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Modal Pinjam (siswa) -->
<?php if (!$is_admin): ?>
<div class="modal fade" id="modalPinjam" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="<?= base_url('peminjaman/pinjam_siswa') ?>" method="post">
            <input type="hidden" name="buku_id" id="pinjamBukuId">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-bookmark-plus me-2" style="color:#1a2744;"></i>Pinjam Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="p-3 rounded-3 mb-4" style="background:#f8fafc;border-left:4px solid #1a2744;">
                    <div class="fw-semibold" id="pinjamJudul" style="color:#1a2744;"></div>
                    <div class="text-muted small" id="pinjamPengarang"></div>
                    <div class="mt-1"><span class="badge" style="background:#e8f4fd;color:#1a6fa3;font-size:.75rem;"><i class="bi bi-boxes me-1"></i>Stok tersedia: <span id="pinjamStok"></span></span></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-500">Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-500">Durasi Peminjaman</label>
                    <select name="durasi" class="form-select" required>
                        <option value="7">7 hari (1 minggu)</option>
                        <option value="14" selected>14 hari (2 minggu)</option>
                        <option value="21">21 hari (3 minggu)</option>
                        <option value="30">30 hari (1 bulan)</option>
                    </select>
                    <div class="form-text">Buku wajib dikembalikan sesuai durasi yang dipilih.</div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-bookmark-check me-1"></i>Konfirmasi Pinjam</button>
            </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Hapus (admin) -->
<?php if ($is_admin): ?>
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center py-4 px-4">
                <div class="mb-3" style="font-size:2.2rem;color:#dc2626;"><i class="bi bi-trash3"></i></div>
                <h5 class="fw-bold mb-1">Hapus Buku?</h5>
                <p class="text-muted mb-4" style="font-size:.875rem;">Buku "<strong id="namaBuku"></strong>" akan dihapus permanen.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <a id="btnHapusConfirm" href="#" class="btn btn-danger px-4">Ya, Hapus</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function modalPinjam(id, judul, pengarang, stok) {
    document.getElementById('pinjamBukuId').value    = id;
    document.getElementById('pinjamJudul').textContent     = judul;
    document.getElementById('pinjamPengarang').textContent = pengarang;
    document.getElementById('pinjamStok').textContent      = stok;
    new bootstrap.Modal(document.getElementById('modalPinjam')).show();
}
function confirmHapus(url, nama) {
    document.getElementById('namaBuku').textContent  = nama;
    document.getElementById('btnHapusConfirm').href  = url;
    new bootstrap.Modal(document.getElementById('modalHapus')).show();
}
</script>
