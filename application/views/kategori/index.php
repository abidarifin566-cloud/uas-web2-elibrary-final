<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_admin       = ($session_user['role'] === 'admin');
$total_buku_all = array_sum(array_map(function($k){ return $k->jumlah_buku; }, $kategori));
?>

<style>
.kat-card {
    border: none; border-radius: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    transition: box-shadow .2s, transform .2s;
    background: #fff; overflow: hidden;
}
.kat-card:hover { box-shadow: 0 6px 24px rgba(26,39,68,.13); transform: translateY(-3px); }
.kat-card-header {
    background: #1a2744; padding: 18px 20px 14px;
    display: flex; align-items: center; gap: 12px;
}
.kat-icon {
    width: 40px; height: 40px; border-radius: 10px;
    background: rgba(255,255,255,.12);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.kat-icon i { color: #a8c4e0; font-size: 1.1rem; }
.kat-name { color: #fff; font-weight: 600; font-size: .95rem; line-height: 1.3; }
.kat-card-body { padding: 16px 20px 18px; }
.kat-desc { font-size: .8rem; color: #6b7280; line-height: 1.5; min-height: 38px; margin-bottom: 14px; }
.kat-stat-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px; }
.kat-stat-label { font-size: .75rem; color: #9ca3af; font-weight: 500; }
.kat-stat-val   { font-size: .82rem; font-weight: 600; color: #1a2744; }
.kat-progress { height: 5px; border-radius: 99px; background: #eef0f5; overflow: hidden; margin-bottom: 16px; margin-top: 8px; }
.kat-progress-bar { height: 100%; border-radius: 99px; background: #4a90d9; transition: width .6s ease; }
.kat-actions { display: flex; gap: 8px; }
.kat-btn-lihat {
    flex: 1; font-size: .8rem; padding: 6px 10px; border-radius: 7px;
    border: 1.5px solid #1a2744; color: #1a2744; background: transparent;
    font-weight: 500; text-decoration: none; text-align: center; transition: .15s;
    display: flex; align-items: center; justify-content: center; gap: 5px;
}
.kat-btn-lihat:hover { background: #1a2744; color: #fff; }
.kat-btn-lihat.disabled { border-color: #d1d5db; color: #9ca3af; pointer-events: none; }
.kat-btn-icon {
    width: 32px; height: 32px; border-radius: 7px;
    border: 1.5px solid #e5e7eb; background: transparent; color: #6b7280;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem; transition: .15s; cursor: pointer;
}
.kat-btn-icon:hover { border-color: #1a2744; color: #1a2744; background: #f3f6fb; }
.kat-btn-icon.danger:hover { border-color: #dc2626; color: #dc2626; background: #fef2f2; }
.kat-btn-icon.locked { border-color: #e5e7eb; color: #d1d5db; cursor: not-allowed; }
</style>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0"><?= $is_admin ? 'Kategori Buku' : 'Jelajah Kategori' ?></h5>
        <small class="text-muted"><?= $is_admin ? 'Kelola kategori koleksi perpustakaan' : 'Temukan buku berdasarkan kategori favorit kamu' ?></small>
    </div>
    <?php if ($is_admin): ?>
    <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </button>
    <?php endif; ?>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1a274418;">
                <i class="bi bi-tags" style="color:#1a2744;"></i>
            </div>
            <div>
                <div class="stat-label">Total Kategori</div>
                <div class="stat-value"><?= count($kategori) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1a274418;">
                <i class="bi bi-book" style="color:#1a2744;"></i>
            </div>
            <div>
                <div class="stat-label">Total Buku</div>
                <div class="stat-value"><?= $total_buku_all ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1a274418;">
                <i class="bi bi-<?= $is_admin ? 'tag' : 'grid' ?>" style="color:#1a2744;"></i>
            </div>
            <div>
                <div class="stat-label"><?= $is_admin ? 'Kategori Kosong' : 'Kategori Tersedia' ?></div>
                <div class="stat-value">
                    <?= $is_admin
                        ? count(array_filter($kategori, fn($k) => $k->jumlah_buku == 0))
                        : count(array_filter($kategori, fn($k) => $k->jumlah_buku > 0))
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grid Kategori -->
<div class="row g-3">
<?php if (empty($kategori)): ?>
    <div class="col-12">
        <div class="card"><div class="card-body text-center text-muted py-5">
            <i class="bi bi-tags fs-2 d-block mb-2"></i>Belum ada kategori.
        </div></div>
    </div>
<?php else: ?>
    <?php foreach ($kategori as $k):
        $pct  = $total_buku_all > 0 ? round(($k->jumlah_buku / $total_buku_all) * 100) : 0;
        $desc = $k->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.';
    ?>
    <div class="col-sm-6 col-md-4 col-xl-3">
        <div class="kat-card h-100">
            <div class="kat-card-header">
                <div class="kat-icon"><i class="bi bi-tag-fill"></i></div>
                <div class="kat-name"><?= htmlspecialchars($k->nama_kategori) ?></div>
            </div>
            <div class="kat-card-body d-flex flex-column">
                <p class="kat-desc"><?= htmlspecialchars($desc) ?></p>

                <div class="kat-stat-row">
                    <span class="kat-stat-label"><i class="bi bi-book me-1"></i>Jumlah Buku</span>
                    <span class="kat-stat-val"><?= $k->jumlah_buku ?> judul</span>
                </div>
                <div class="kat-stat-row">
                    <span class="kat-stat-label"><i class="bi bi-pie-chart me-1"></i>Porsi Koleksi</span>
                    <span class="kat-stat-val"><?= $pct ?>%</span>
                </div>
                <div class="kat-progress">
                    <div class="kat-progress-bar" style="width:<?= $pct ?>%"></div>
                </div>

                <!-- Aksi -->
                <div class="kat-actions mt-auto">
                    <?php if ($k->jumlah_buku > 0): ?>
                    <a href="<?= base_url('buku?kategori_id='.$k->id) ?>" class="kat-btn-lihat">
                        <i class="bi bi-collection"></i> <?= $is_admin ? 'Lihat Buku' : 'Jelajah Buku' ?>
                    </a>
                    <?php else: ?>
                    <span class="kat-btn-lihat disabled">
                        <i class="bi bi-collection"></i> Belum Ada Buku
                    </span>
                    <?php endif; ?>

                    <?php if ($is_admin): ?>
                    <button class="kat-btn-icon"
                        onclick="editKategori(<?= $k->id ?>, '<?= addslashes($k->nama_kategori) ?>', '<?= addslashes($k->deskripsi ?? '') ?>')"
                        title="Edit kategori">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <?php if ($k->jumlah_buku > 0): ?>
                    <span class="kat-btn-icon locked" title="Tidak bisa dihapus — masih ada <?= $k->jumlah_buku ?> buku">
                        <i class="bi bi-lock"></i>
                    </span>
                    <?php else: ?>
                    <button class="kat-btn-icon danger"
                        onclick="hapusKategori('<?= base_url('kategori/hapus/'.$k->id) ?>', '<?= addslashes($k->nama_kategori) ?>')"
                        title="Hapus kategori">
                        <i class="bi bi-trash"></i>
                    </button>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<?php if ($is_admin): ?>
<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="<?= base_url('kategori/simpan') ?>" method="post">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="mb-3">
                    <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Teknologi, Sastra..." required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat kategori ini..."></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form id="formEdit" action="" method="post">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="mb-3">
                    <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" id="editNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Update</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center py-4 px-4">
                <div class="mb-3" style="font-size:2.2rem;color:#dc2626;"><i class="bi bi-trash3"></i></div>
                <h5 class="fw-bold mb-1">Hapus Kategori?</h5>
                <p class="text-muted mb-4" style="font-size:.875rem;">Kategori "<strong id="namaKategori"></strong>" akan dihapus permanen.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <a id="btnHapusConfirm" href="#" class="btn btn-danger px-4">Ya, Hapus</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editKategori(id, nama, desk) {
    document.getElementById('formEdit').action = '<?= base_url('kategori/update/') ?>' + id;
    document.getElementById('editNama').value  = nama;
    document.getElementById('editDeskripsi').value = desk;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
function hapusKategori(url, nama) {
    document.getElementById('namaKategori').textContent = nama;
    document.getElementById('btnHapusConfirm').href = url;
    new bootstrap.Modal(document.getElementById('modalHapus')).show();
}
</script>
<?php endif; ?>
