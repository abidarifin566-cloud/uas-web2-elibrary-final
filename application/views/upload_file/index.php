<!-- P12: View Upload & Resize Gambar -->
<!-- Menggunakan layout e-Library -->

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-cloud-upload me-2 text-primary"></i>Upload & Resize Gambar</h6>
            </div>
            <div class="card-body">

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-1"></i>
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                    <?php if ($this->session->flashdata('file_name')): ?>
                        <div class="text-center mb-3">
                            <p class="text-muted small mb-2">Preview hasil resize (300×300):</p>
                            <img src="<?= base_url('uploads/thumbs/' . $this->session->flashdata('file_name')); ?>"
                                 class="img-thumbnail" style="max-width:300px;"
                                 alt="Hasil Upload">
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('upload_file/do_upload'); ?>" method="post"
                      enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Pilih Gambar <span class="text-danger">*</span></label>
                        <input type="file" name="image_file" class="form-control"
                               accept=".jpg,.jpeg,.png,.gif" required>
                        <div class="form-text text-muted">
                            Format: JPG, JPEG, PNG, GIF. Maks: 2MB.<br>
                            Gambar akan otomatis di-resize menjadi <strong>300×300 px</strong> (thumbnail).
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-1"></i> Upload & Resize
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- Info -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title text-muted"><i class="bi bi-info-circle me-1"></i>Informasi</h6>
                <ul class="small text-muted mb-0">
                    <li>File asli disimpan di: <code>uploads/covers/</code></li>
                    <li>Thumbnail (300×300) disimpan di: <code>uploads/thumbs/</code></li>
                    <li>Fitur ini digunakan juga saat tambah/edit data Buku</li>
                </ul>
            </div>
        </div>
    </div>
</div>
