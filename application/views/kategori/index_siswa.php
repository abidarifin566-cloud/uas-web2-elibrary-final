<?php defined('BASEPATH') OR exit('No direct script access allowed');
$total_buku_all = array_sum(array_map(function($k){ return $k->jumlah_buku; }, $kategori));
$total_kategori_aktif = count(array_filter($kategori, fn($k) => $k->jumlah_buku > 0));
?>

<style>
.siswa-hero {
    background: linear-gradient(135deg, #1a2744 0%, #2d4a8a 100%);
    border-radius: 16px;
    padding: 1.6rem 2rem;
    margin-bottom: 1.5rem;
    color: #fff;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
}
.siswa-hero::before {
    content: '';
    position: absolute;
    right: -40px; top: -40px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.04);
    pointer-events: none;
}
.hero-left h4  { font-size: 1.15rem; font-weight: 700; margin-bottom: .25rem; }
.hero-left p   { font-size: .8rem; opacity: .65; margin: 0; }
.hero-stats {
    display: flex;
    gap: 0;
    flex-shrink: 0;
}
.hero-stat {
    text-align: center;
    padding: 0 1.4rem;
    border-left: 1px solid rgba(255,255,255,.12);
}
.hero-stat:first-child { border-left: none; padding-left: 0; }
.hero-stat-val   { font-size: 1.6rem; font-weight: 700; line-height: 1; }
.hero-stat-label { font-size: .7rem; opacity: .55; margin-top: 4px; letter-spacing: .3px; text-transform: uppercase; }

.kat-tile {
    border-radius: 14px;
    border: 1px solid #eef0f5;
    background: #fff;
    padding: 1.2rem 1.3rem;
    transition: box-shadow .2s, transform .2s;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.kat-tile:hover {
    box-shadow: 0 6px 24px rgba(26,39,68,.1);
    transform: translateY(-2px);
}
.kat-tile-top {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: .8rem;
}
.kat-tile-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    background: #f0f3fa;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.kat-tile-icon i { color: #1a2744; font-size: 1.1rem; }
.kat-tile-name { font-weight: 600; font-size: .92rem; color: #1a2744; line-height: 1.3; margin-bottom: 2px; }
.kat-tile-count { font-size: .75rem; color: #9ca3af; }
.kat-tile-desc  { font-size: .78rem; color: #6b7280; line-height: 1.55; flex: 1; margin-bottom: .9rem; }
.kat-bar-wrap   { height: 4px; border-radius: 99px; background: #eef0f5; margin-bottom: .9rem; }
.kat-bar        { height: 4px; border-radius: 99px; background: #1a2744; }
.kat-btn-jelajah {
    display: flex; align-items: center; justify-content: center; gap: 6px;
    font-size: .78rem; font-weight: 500;
    padding: 7px 12px; border-radius: 8px;
    text-decoration: none; transition: .15s;
    border: 1.5px solid #1a2744; color: #1a2744; background: transparent;
}
.kat-btn-jelajah:hover { background: #1a2744; color: #fff; }
.kat-btn-jelajah.disabled {
    border-color: #e5e7eb; color: #c1c7d4;
    pointer-events: none;
}
.kat-empty {
    text-align: center; padding: 3rem 1rem;
    color: #9ca3af; font-size: .85rem;
}
</style>

<!-- Hero Banner -->
<div class="siswa-hero">
    <div class="hero-left">
        <h4><i class="bi bi-compass me-2"></i>Jelajah Kategori Buku</h4>
        <p>Temukan buku yang kamu cari berdasarkan kategori koleksi perpustakaan</p>
    </div>
    <div class="hero-stats">
        <div class="hero-stat">
            <div class="hero-stat-val"><?= count($kategori) ?></div>
            <div class="hero-stat-label">Kategori</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-val"><?= $total_buku_all ?></div>
            <div class="hero-stat-label">Judul Buku</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-val"><?= $total_kategori_aktif ?></div>
            <div class="hero-stat-label">Aktif</div>
        </div>
    </div>
</div>

<!-- Grid Kategori -->
<div class="row g-3">
<?php if (empty($kategori)): ?>
    <div class="col-12">
        <div class="kat-empty">
            <i class="bi bi-tags fs-2 d-block mb-2"></i>
            Belum ada kategori tersedia.
        </div>
    </div>
<?php else: ?>
    <?php foreach ($kategori as $k):
        $pct  = $total_buku_all > 0 ? round(($k->jumlah_buku / $total_buku_all) * 100) : 0;
        $desc = $k->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.';
        $aktif = $k->jumlah_buku > 0;
    ?>
    <div class="col-sm-6 col-md-4 col-xl-3">
        <div class="kat-tile">
            <div class="kat-tile-top">
                <div class="kat-tile-icon">
                    <i class="bi bi-tag-fill"></i>
                </div>
                <div>
                    <div class="kat-tile-name"><?= htmlspecialchars($k->nama_kategori) ?></div>
                    <div class="kat-tile-count"><?= $k->jumlah_buku ?> judul &bull; <?= $pct ?>% koleksi</div>
                </div>
            </div>
            <p class="kat-tile-desc"><?= htmlspecialchars($desc) ?></p>
            <div class="kat-bar-wrap">
                <div class="kat-bar" style="width:<?= $pct ?>%"></div>
            </div>
            <?php if ($aktif): ?>
            <a href="<?= base_url('buku?kategori_id='.$k->id) ?>" class="kat-btn-jelajah">
                <i class="bi bi-collection"></i> Lihat Buku
            </a>
            <?php else: ?>
            <span class="kat-btn-jelajah disabled">
                <i class="bi bi-hourglass"></i> Belum Ada Buku
            </span>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>
