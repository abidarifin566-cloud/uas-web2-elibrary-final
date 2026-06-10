<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">Catat Peminjaman</h5><small class="text-muted">Input transaksi peminjaman buku</small></div>
    <a href="<?= base_url('peminjaman') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center"><div class="col-lg-7">
<div class="card">
    <div class="card-header"><h6><i class="bi bi-plus-circle me-2 text-primary"></i>Form Peminjaman Buku</h6></div>
    <div class="card-body">
    <form action="<?= base_url('peminjaman/simpan') ?>" method="post">
        <div class="mb-3">
            <label class="form-label">Anggota <span class="text-danger">*</span></label>
            <select name="anggota_id" class="form-select" required>
                <option value="">-- Pilih Anggota --</option>
                <?php foreach ($anggota as $a): ?>
                <option value="<?= $a->id ?>"><?= htmlspecialchars($a->no_anggota . ' — ' . $a->nama) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Buku <span class="text-danger">*</span></label>
            <select name="buku_id" class="form-select" required>
                <option value="">-- Pilih Buku --</option>
                <?php foreach ($buku as $b): ?>
                <option value="<?= $b->id ?>"><?= htmlspecialchars($b->judul) ?> (Stok: <?= $b->stok ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Durasi Pinjam (hari) <span class="text-danger">*</span></label>
                <input type="number" name="durasi" class="form-control" value="7" min="1" max="60" required>
                <small class="text-muted">Maks. 60 hari</small>
            </div>
        </div>

        <!-- Preview tgl kembali -->
        <div class="mt-3 p-3 rounded" style="background:#e8f4fd;">
            <i class="bi bi-calendar-check me-2 text-primary"></i>
            Estimasi kembali: <strong id="tglKembaliPreview">—</strong>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="<?= base_url('peminjaman') ?>" class="btn btn-light px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Catat Peminjaman</button>
        </div>
    </form>
    </div>
</div>
</div></div>

<script>
function updatePreview() {
    const tgl = document.querySelector('[name=tgl_pinjam]').value;
    const dur = parseInt(document.querySelector('[name=durasi]').value) || 0;
    if (tgl && dur) {
        const d = new Date(tgl);
        d.setDate(d.getDate() + dur);
        document.getElementById('tglKembaliPreview').textContent = d.toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'});
    }
}
document.querySelector('[name=tgl_pinjam]').addEventListener('change', updatePreview);
document.querySelector('[name=durasi]').addEventListener('input', updatePreview);
updatePreview();
</script>
