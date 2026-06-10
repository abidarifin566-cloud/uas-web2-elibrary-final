<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Edit Buku</h5>
        <small class="text-muted"><?= htmlspecialchars($buku->judul) ?></small>
    </div>
    <a href="<?= base_url('buku') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
<div class="col-lg-9">
<form action="<?= base_url('buku/update/' . $buku->id) ?>" method="post" enctype="multipart/form-data">

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h6><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Buku</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($buku->judul) ?>" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Pengarang <span class="text-danger">*</span></label>
                            <input type="text" name="pengarang" class="form-control" value="<?= htmlspecialchars($buku->pengarang) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                            <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($buku->penerbit ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row g-3 mt-0">
                        <div class="col-md-4">
                            <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_terbit" class="form-control" value="<?= $buku->tahun_terbit ?>" min="1900" max="<?= date('Y') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ISBN</label>
                            <input type="text" name="isbn" class="form-control" value="<?= htmlspecialchars($buku->isbn ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" value="<?= $buku->stok ?>" min="0" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k->id ?>" <?= $k->id == $buku->kategori_id ? 'selected' : '' ?>><?= htmlspecialchars($k->nama_kategori) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Sinopsis</label>
                        <textarea name="sinopsis" class="form-control" rows="4"><?= htmlspecialchars($buku->sinopsis ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header"><h6><i class="bi bi-image me-2 text-primary"></i>Cover Buku</h6></div>
                <div class="card-body text-center">
                    <div id="coverPreview" class="mb-3 d-flex align-items-center justify-content-center rounded" style="height:200px;background:#f8fafc;border:2px dashed #dde3ec;">
                        <?php if ($buku->cover): ?>
                            <img src="<?= base_url('uploads/thumbs/' . $buku->cover) ?>" style="max-height:200px;max-width:100%;object-fit:contain;border-radius:8px;">
                        <?php else: ?>
                            <div><i class="bi bi-image text-muted" style="font-size:2.5rem;"></i><div class="text-muted small mt-1">Belum ada cover</div></div>
                        <?php endif; ?>
                    </div>
                    <label class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-upload me-1"></i>Ganti Cover
                        <input type="file" name="cover" accept="image/*" class="d-none" onchange="previewCover(this)">
                    </label>
                    <small class="text-muted d-block mt-2">Kosongkan jika tidak diganti</small>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end mt-4">
        <a href="<?= base_url('buku') ?>" class="btn btn-light px-4">Batal</a>
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Update Buku</button>
    </div>

</form>
</div>
</div>

<script>
function previewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('coverPreview').innerHTML =
                `<img src="${e.target.result}" style="max-height:200px;max-width:100%;object-fit:contain;border-radius:8px;">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
