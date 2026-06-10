<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php
$foto     = $user->foto ?? null;
$foto_src = ($foto && file_exists(FCPATH.'uploads/foto/'.$foto))
    ? base_url('uploads/foto/'.$foto).'?v='.time()
    : null;
$initial  = strtoupper(substr($user->nama_lengkap ?? 'U', 0, 1));
?>

<style>
/* ── Layout ── */
.profile-grid { display:grid; grid-template-columns:320px 1fr; gap:24px; }
@media(max-width:768px){ .profile-grid{ grid-template-columns:1fr; } }

/* ── Avatar Card ── */
.avatar-card { background:#fff; border-radius:16px; border:1px solid #e8ecf4; padding:32px 24px; text-align:center; }

.avatar-ring {
    position:relative; width:120px; height:120px;
    border-radius:50%; margin:0 auto 12px;
    cursor:pointer;
    box-shadow:0 0 0 4px #fff, 0 0 0 6px #e0e7ff;
    transition:box-shadow .25s;
}
.avatar-ring:hover { box-shadow:0 0 0 4px #fff, 0 0 0 6px #1e3a5f; }
.avatar-ring img,
.avatar-ring .avatar-init {
    width:100%; height:100%; border-radius:50%; object-fit:cover;
    display:flex; align-items:center; justify-content:center;
}
.avatar-init {
    background:linear-gradient(135deg,#1e3a5f,#3b6cb7);
    color:#fff; font-size:3rem; font-weight:700;
}
.avatar-overlay {
    position:absolute; inset:0; border-radius:50%;
    background:rgba(0,0,0,.5);
    display:flex; flex-direction:column;
    align-items:center; justify-content:center;
    color:#fff; opacity:0; transition:opacity .2s;
    font-size:1.4rem; gap:2px;
}
.avatar-overlay small { font-size:.65rem; font-weight:600; letter-spacing:.4px; }
.avatar-ring:hover .avatar-overlay { opacity:1; }

/* ── Drop Zone ── */
.drop-zone {
    border:2px dashed #c8d4e8; border-radius:12px;
    padding:16px 12px; text-align:center; cursor:pointer;
    background:#f6f9ff; transition:all .2s; margin-top:16px;
}
.drop-zone:hover, .drop-zone.dragover {
    border-color:#1e3a5f; background:#eef2ff;
}

/* ── Preview Bar ── */
.preview-bar {
    display:flex; align-items:center; gap:10px;
    background:#eef3ff; border:1px solid #c0cfee;
    border-radius:10px; padding:8px 12px; margin-top:12px;
}
.preview-bar img { width:40px; height:40px; border-radius:50%; object-fit:cover; flex-shrink:0; }

/* ── Form Card ── */
.form-card { background:#fff; border-radius:16px; border:1px solid #e8ecf4; overflow:hidden; }
.form-card-header { padding:18px 24px; border-bottom:1px solid #f0f2f7; }
.form-card-body { padding:24px; }

/* ── Input styling ── */
.form-control, .form-select {
    border-radius:10px; border-color:#dde4f0;
    padding:.6rem .9rem; font-size:.9rem;
    transition:border-color .2s, box-shadow .2s;
}
.form-control:focus, .form-select:focus {
    border-color:#1e3a5f; box-shadow:0 0 0 3px rgba(30,58,95,.1);
}
.form-label { font-weight:600; font-size:.82rem; color:#555; margin-bottom:6px; }
</style>

<div class="mb-4">
    <h5 class="fw-bold mb-0">Profil Saya</h5>
    <small class="text-muted">Kelola informasi akun dan foto profil</small>
</div>

<!-- Flash messages -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="bi bi-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="profile-grid">

    <!-- ── Kolom Kiri: Avatar ── -->
    <div>
        <div class="avatar-card">

            <form id="formFoto" action="<?= site_url('profile/upload_foto') ?>" method="post" enctype="multipart/form-data">
                <input type="file" name="image_file" id="image_file"
                       accept=".jpg,.jpeg,.png" style="display:none"
                       onchange="prosesFile(this.files[0])">

                <!-- Avatar circle -->
                <div class="avatar-ring" onclick="document.getElementById('image_file').click()">
                    <?php if ($foto_src): ?>
                        <img src="<?= $foto_src ?>" id="imgPreview" alt="Foto Profil">
                    <?php else: ?>
                        <div id="imgPreview" class="avatar-init"><?= $initial ?></div>
                    <?php endif; ?>
                    <div class="avatar-overlay">
                        <i class="bi bi-camera-fill"></i>
                        <small>Ganti</small>
                    </div>
                </div>

                <div class="fw-semibold mt-2"><?= htmlspecialchars($user->nama_lengkap) ?></div>
                <small class="text-muted d-block mb-3"><?= ucfirst($user->role) ?> · <?= htmlspecialchars($user->username) ?></small>

                <!-- Drop zone -->
                <div id="dropZone" class="mt-3 mb-1">
                    <button type="button" class="btn btn-outline-primary rounded-pill px-4 btn-sm"
                        onclick="document.getElementById('image_file').click()">
                        <i class="bi bi-image me-1"></i>Pilih Foto
                    </button>
                    <div class="text-muted mt-2" style="font-size:.74rem;">JPG / PNG · Maks 2MB</div>
                </div>

                <!-- Preview bar (muncul setelah pilih) -->
                <div id="previewBar" class="preview-bar" style="display:none;">
                    <img id="previewThumb" src="" alt="">
                    <div class="flex-grow-1 text-start overflow-hidden">
                        <div id="previewName" class="small fw-semibold text-truncate"></div>
                        <div id="previewSize" class="text-muted" style="font-size:.72rem;"></div>
                    </div>
                    <button type="button" class="btn btn-sm btn-light rounded-circle p-1 lh-1" onclick="batalPilih()" title="Batal">
                        <i class="bi bi-x"></i>
                    </button>
                </div>

                <button type="submit" id="btnUpload" class="btn btn-primary w-100 mt-3 rounded-pill" style="display:none;">
                    <i class="bi bi-upload me-1"></i>Upload Foto
                </button>
            </form>

        </div>
    </div>

    <!-- ── Kolom Kanan: Edit Data ── -->
    <div>
        <div class="form-card">
            <div class="form-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Data Profil</h6>
            </div>
            <div class="form-card-body">
                <form action="<?= site_url('profile/update') ?>" method="post">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control bg-light text-muted"
                               value="<?= htmlspecialchars($user->username) ?>" disabled>
                        <div class="form-text">Username tidak dapat diubah.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control"
                               value="<?= set_value('nama_lengkap', htmlspecialchars($user->nama_lengkap)) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control"
                               value="<?= set_value('email', htmlspecialchars($user->email)) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password" name="password" id="pwdInput" class="form-control"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd()">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        <div class="form-text">Minimal 6 karakter.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill">
                            <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

<script>
let fotoAsliSrc = null;

function prosesFile(file) {
    if (!file) return;
    const ext = file.name.split('.').pop().toLowerCase();
    if (!['jpg','jpeg','png'].includes(ext)) {
        toast('Format tidak didukung. Gunakan JPG atau PNG.', 'danger'); return;
    }
    if (file.size > 2 * 1024 * 1024) {
        toast('File terlalu besar. Maksimal 2MB.', 'danger'); return;
    }
    const reader = new FileReader();
    reader.onload = e => {
        // Update lingkaran avatar
        const old = document.getElementById('imgPreview');
        if (!fotoAsliSrc) fotoAsliSrc = old.tagName === 'IMG' ? old.src : null;
        if (old.tagName === 'IMG') {
            old.src = e.target.result;
        } else {
            const img = Object.assign(document.createElement('img'), {
                id:'imgPreview', src:e.target.result, alt:'Preview'
            });
            old.replaceWith(img);
        }
        // Update preview bar
        document.getElementById('previewThumb').src = e.target.result;
        document.getElementById('previewName').textContent = file.name;
        document.getElementById('previewSize').textContent = (file.size/1024).toFixed(0) + ' KB';
        document.getElementById('previewBar').style.display = 'flex';
        document.getElementById('dropZone').style.display   = 'none';
        document.getElementById('btnUpload').style.display  = 'block';
    };
    reader.readAsDataURL(file);
}

function batalPilih() {
    const inp = document.getElementById('image_file');
    inp.value = '';
    const prev = document.getElementById('imgPreview');
    if (fotoAsliSrc && prev.tagName === 'IMG') prev.src = fotoAsliSrc;
    document.getElementById('previewBar').style.display = 'none';
    document.getElementById('dropZone').style.display   = 'block';
    document.getElementById('btnUpload').style.display  = 'none';
    fotoAsliSrc = null;
}

function togglePwd() {
    const p = document.getElementById('pwdInput');
    const i = document.getElementById('eyeIcon');
    p.type = p.type === 'password' ? 'text' : 'password';
    i.className = p.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

function toast(msg, type) {
    const el = document.createElement('div');
    el.className = `alert alert-${type} position-fixed bottom-0 end-0 m-3 shadow-sm`;
    el.style.cssText = 'z-index:9999;min-width:280px;border-radius:12px;font-size:.88rem;';
    el.innerHTML = `<i class="bi bi-exclamation-circle me-2"></i>${msg}`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 3500);
}
</script>
