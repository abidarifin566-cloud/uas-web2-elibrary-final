<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">Tambah Anggota</h5><small class="text-muted">Daftarkan anggota baru</small></div>
    <a href="<?= base_url('anggota') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center"><div class="col-lg-7">
<div class="card">
    <div class="card-header"><h6><i class="bi bi-person-plus me-2 text-primary"></i>Data Anggota Baru</h6></div>
    <div class="card-body">
    <form action="<?= base_url('anggota/simpan') ?>" method="post">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" placeholder="Nama lengkap anggota" required>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" placeholder="min. 4 karakter" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
            </div>
        </div>
        <div class="mt-3">
            <label class="form-label">Password <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="password" name="password" id="pwd" class="form-control" placeholder="min. 6 karakter" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePwd()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>
        <div class="row g-3 mt-0">
            <div class="col-md-6">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control" placeholder="08xxxxxxxxxx">
            </div>
        </div>
        <div class="mt-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap..."></textarea>
        </div>
        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="<?= base_url('anggota') ?>" class="btn btn-light px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Simpan</button>
        </div>
    </form>
    </div>
</div>
</div></div>

<script>
function togglePwd() {
    const p = document.getElementById('pwd');
    const i = document.getElementById('eyeIcon');
    p.type = p.type === 'password' ? 'text' : 'password';
    i.className = p.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
