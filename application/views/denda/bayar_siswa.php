<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">Bayar Denda</h5></div>
    <a href="<?= base_url('denda') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row justify-content-center">
<div class="col-lg-7">

<!-- Info Denda -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width:48px;height:48px;border-radius:12px;background:#fff3cd;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">💰</div>
            <div>
                <div class="fw-bold"><?= htmlspecialchars($denda->judul) ?></div>
                <div class="text-muted small">Tgl Pinjam: <?= date('d M Y', strtotime($denda->tgl_pinjam)) ?> &nbsp;·&nbsp; Jatuh Tempo: <?= date('d M Y', strtotime($denda->tgl_due)) ?></div>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-6">
                <div class="rounded-3 p-3 text-center" style="background:#fff8e1;">
                    <div class="text-muted small mb-1">Keterlambatan</div>
                    <div class="fw-bold" style="color:#b8922a;"><?= $denda->hari_terlambat ?> hari</div>
                </div>
            </div>
            <div class="col-6">
                <div class="rounded-3 p-3 text-center" style="background:#fdecea;">
                    <div class="text-muted small mb-1">Total Denda</div>
                    <div class="fw-bold" style="color:#c0392b;font-size:1.1rem;">Rp <?= number_format($denda->total_denda, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pilih Metode -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-credit-card me-2"></i>Pilih Metode Pembayaran</h6>
    </div>
    <div class="card-body p-4">

        <form action="<?= base_url('denda/proses_bayar_siswa/' . $denda->id) ?>" method="post" enctype="multipart/form-data" id="formBayar">

            <!-- Pilihan metode -->
            <div class="row g-3 mb-4">
                <!-- Offline -->
                <div class="col-md-6">
                    <input type="radio" class="btn-check" name="metode_bayar" id="metode_offline" value="offline" autocomplete="off">
                    <label class="card border-2 h-100 p-4 text-center" for="metode_offline"
                           style="border-color:#e5e7eb!important;cursor:pointer;transition:all .2s;" id="label_offline">
                        <div style="font-size:2.5rem;" class="mb-2">🏛️</div>
                        <div class="fw-bold mb-1">Bayar Offline</div>
                        <div class="text-muted small">Datang langsung ke perpustakaan dan bayar ke petugas</div>
                        <div class="mt-2">
                            <span class="badge" style="background:#e0f2fe;color:#0369a1;">Kas / Tunai</span>
                        </div>
                    </label>
                </div>

                <!-- Online -->
                <div class="col-md-6">
                    <input type="radio" class="btn-check" name="metode_bayar" id="metode_online" value="online" autocomplete="off">
                    <label class="card border-2 h-100 p-4 text-center" for="metode_online"
                           style="border-color:#e5e7eb!important;cursor:pointer;transition:all .2s;" id="label_online">
                        <div style="font-size:2.5rem;" class="mb-2">📱</div>
                        <div class="fw-bold mb-1">Transfer Online</div>
                        <div class="text-muted small">Transfer ke rekening perpustakaan &amp; upload bukti</div>
                        <div class="mt-2">
                            <span class="badge" style="background:#fce7f3;color:#be185d;">Transfer / QRIS</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Info Offline -->
            <div id="info_offline" style="display:none;">
                <div class="alert alert-info border-0 mb-4" style="background:#e0f2fe;">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-2"></i>Cara Bayar Offline</h6>
                    <ol class="mb-0 small ps-3">
                        <li>Klik tombol <strong>"Kirim Permintaan"</strong> di bawah.</li>
                        <li>Datang ke perpustakaan membawa kartu anggota.</li>
                        <li>Tunjukkan denda ini ke petugas dan lakukan pembayaran tunai.</li>
                        <li>Petugas akan mengkonfirmasi pembayaran Anda.</li>
                    </ol>
                </div>
            </div>

            <!-- Form Upload Bukti (online) -->
            <div id="info_online" style="display:none;">
                <div class="alert alert-warning border-0 mb-3" style="background:#fef9c3;">
                    <h6 class="fw-bold mb-2"><i class="bi bi-bank me-2"></i>Rekening Pembayaran</h6>
                    <div class="small">
                        <div class="mb-1"><strong>Bank BCA</strong> &nbsp;·&nbsp; No. Rek: <strong>1234567890</strong></div>
                        <div class="mb-1"><strong>A/N:</strong> Perpustakaan E-Library</div>
                        <div class="mb-1"><strong>Nominal:</strong> <span class="text-danger fw-bold">Rp <?= number_format($denda->total_denda, 0, ',', '.') ?></span></div>
                        <div class="text-muted">QRIS tersedia di meja petugas perpustakaan.</div>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Upload Bukti Transfer <span class="text-danger">*</span></label>
                    <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control" accept="image/*,.pdf">
                    <div class="form-text">Format: JPG, PNG, atau PDF. Maks 2MB.</div>
                    <div id="preview_bukti" class="mt-2" style="display:none;">
                        <img id="img_preview" src="" alt="Preview" class="rounded border" style="max-height:180px;max-width:100%;object-fit:contain;">
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-2">
                <a href="<?= base_url('denda') ?>" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4" id="btnSubmit" disabled>
                    <i class="bi bi-send me-1"></i>Kirim Permintaan
                </button>
            </div>
        </form>

    </div>
</div>

</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var radios    = document.querySelectorAll('input[name="metode_bayar"]');
    var infoOff   = document.getElementById('info_offline');
    var infoOn    = document.getElementById('info_online');
    var lblOff    = document.getElementById('label_offline');
    var lblOn     = document.getElementById('label_online');
    var btnSubmit = document.getElementById('btnSubmit');
    var buktiInput = document.getElementById('bukti_transfer');
    var preview   = document.getElementById('preview_bukti');
    var imgPrev   = document.getElementById('img_preview');

    radios.forEach(function(r) {
        r.addEventListener('change', function () {
            lblOff.style.borderColor = '#e5e7eb'; lblOff.style.background = '';
            lblOn.style.borderColor  = '#e5e7eb'; lblOn.style.background  = '';
            infoOff.style.display = 'none';
            infoOn.style.display  = 'none';
            btnSubmit.disabled = false;

            if (this.value === 'offline') {
                lblOff.style.borderColor = '#1a2744';
                lblOff.style.background  = '#f0f4ff';
                infoOff.style.display = 'block';
            } else {
                lblOn.style.borderColor = '#1a2744';
                lblOn.style.background  = '#f0f4ff';
                infoOn.style.display = 'block';
                btnSubmit.disabled = true; // tunggu upload file
            }
        });
    });

    buktiInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            var file = this.files[0];
            if (file.type.startsWith('image/')) {
                var reader = new FileReader();
                reader.onload = function(e) { imgPrev.src = e.target.result; imgPrev.style.display = 'block'; };
                reader.readAsDataURL(file);
            } else {
                imgPrev.style.display = 'none';
            }
            preview.style.display = 'block';
            btnSubmit.disabled = false;
        } else {
            preview.style.display = 'none';
            btnSubmit.disabled = true;
        }
    });
});
</script>
