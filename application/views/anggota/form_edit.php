<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">Edit Anggota</h5><small class="text-muted"><?= htmlspecialchars($anggota->nama) ?></small></div>
    <a href="<?= base_url('anggota') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center"><div class="col-lg-7">
<div class="card">
    <div class="card-header"><h6><i class="bi bi-pencil me-2 text-warning"></i>Edit Data Anggota</h6></div>
    <div class="card-body">
    <form action="<?= base_url('anggota/update/' . $anggota->id) ?>" method="post">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($anggota->nama) ?>" required>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Username</label>
                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($anggota->username ?? '') ?>" disabled>
                <small class="text-muted">Username tidak dapat diubah</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($anggota->email ?? '') ?>" disabled>
            </div>
        </div>
        <div class="row g-3 mt-0">
            <div class="col-md-6">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($anggota->telepon ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="aktif" <?= ($anggota->status ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($anggota->status ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>
        <div class="mt-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($anggota->alamat ?? '') ?></textarea>
        </div>
        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="<?= base_url('anggota') ?>" class="btn btn-light px-4">Batal</a>
            <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save me-1"></i>Update</button>
        </div>
    </form>
    </div>
</div>
</div></div>
