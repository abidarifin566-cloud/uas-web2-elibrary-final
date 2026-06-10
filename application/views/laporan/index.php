<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="mb-4">
    <h5 class="fw-bold mb-0">Laporan</h5>
    <small class="text-muted">Ringkasan dan export data perpustakaan</small>
</div>

<!-- Statistik Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3 px-3 text-center">
                <div class="text-muted small mb-1">Total Peminjaman</div>
                <div class="fw-bold fs-3" style="color:#4a6fa5;"><?= $total_peminjaman ?></div>
                <div class="text-muted" style="font-size:.75rem;">Semua riwayat</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3 px-3 text-center">
                <div class="text-muted small mb-1">Sedang Dipinjam</div>
                <div class="fw-bold fs-3" style="color:#5aab78;"><?= $total_dipinjam ?></div>
                <div class="text-muted" style="font-size:.75rem;">Belum dikembalikan</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3 px-3 text-center">
                <div class="text-muted small mb-1">Terlambat</div>
                <div class="fw-bold fs-3" style="color:#c0645a;"><?= $total_terlambat ?></div>
                <div class="text-muted" style="font-size:.75rem;">Lewat batas waktu</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3 px-3 text-center">
                <div class="text-muted small mb-1">Denda Belum Lunas</div>
                <div class="fw-bold fs-3" style="color:#b8922a;">Rp <?= number_format($total_denda, 0, ',', '.') ?></div>
                <div class="text-muted" style="font-size:.75rem;">Perlu ditagih</div>
            </div>
        </div>
    </div>
</div>

<!-- Flash message -->
<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Kartu Export -->
<div class="row g-4">

    <!-- Laporan Peminjaman -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                         style="background:#1e3a5f15;width:52px;height:52px;font-size:1.4rem;">
                        <i class="bi bi-file-earmark-text" style="color:#1e3a5f;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6">Laporan Peminjaman</div>
                        <div class="text-muted small">Seluruh riwayat peminjaman buku</div>
                    </div>
                </div>
                <hr class="my-3">
                <ul class="list-unstyled small text-muted mb-3">
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Data semua anggota</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Status dipinjam, dikembalikan &amp; terlambat</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Tanggal pinjam &amp; jatuh tempo</li>
                </ul>
                <!-- Export via TCPDF / HTML-print -->
                <div class="d-flex gap-2 mb-2">
                    <a href="<?= base_url('laporan/pdf_peminjaman') ?>" class="btn btn-danger btn-sm flex-fill">
                        <i class="bi bi-filetype-pdf me-1"></i>Export PDF
                    </a>
                    <a href="<?= base_url('laporan/excel_peminjaman') ?>" class="btn btn-success btn-sm flex-fill">
                        <i class="bi bi-filetype-xlsx me-1"></i>Export Excel
                    </a>
                </div>
                <!-- Export via Pdf_gen Custom Library (P12) -->
                <a href="<?= base_url('laporan/pdf_peminjaman_gen') ?>" class="btn btn-outline-danger btn-sm w-100" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF via Dompdf (Custom Library)
                </a>
            </div>
        </div>
    </div>

    <!-- Laporan Denda -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                         style="background:#f39c1215;width:52px;height:52px;font-size:1.4rem;">
                        <i class="bi bi-cash-coin" style="color:#f39c12;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6">Laporan Denda</div>
                        <div class="text-muted small">Rekap denda keterlambatan</div>
                    </div>
                </div>
                <hr class="my-3">
                <ul class="list-unstyled small text-muted mb-3">
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Rincian hari keterlambatan</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Total nominal denda per anggota</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Status lunas &amp; belum lunas</li>
                </ul>
                <div class="d-flex gap-2 mb-2">
                    <a href="<?= base_url('laporan/pdf_denda') ?>" class="btn btn-danger btn-sm flex-fill">
                        <i class="bi bi-filetype-pdf me-1"></i>Export PDF
                    </a>
                    <a href="<?= base_url('laporan/excel_denda') ?>" class="btn btn-success btn-sm flex-fill">
                        <i class="bi bi-filetype-xlsx me-1"></i>Export Excel
                    </a>
                </div>
                <!-- Export via Pdf_gen Custom Library (P12) -->
                <a href="<?= base_url('laporan/pdf_denda_gen') ?>" class="btn btn-outline-danger btn-sm w-100" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF via Dompdf (Custom Library)
                </a>
            </div>
        </div>
    </div>

    <!-- QR Code (P11) -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                         style="background:#8e44ad15;width:52px;height:52px;font-size:1.4rem;">
                        <i class="bi bi-qr-code" style="color:#8e44ad;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6">QR Code E-Library</div>
                        <div class="text-muted small">Generate QR akses ke sistem</div>
                    </div>
                </div>
                <hr class="my-3">
                <ul class="list-unstyled small text-muted mb-3">
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>QR mengarah ke halaman Dashboard</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Bisa di-download sebagai gambar PNG</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Menggunakan library CIQRCode</li>
                </ul>
                <a href="<?= base_url('laporan/qrcode') ?>" class="btn btn-purple btn-sm w-100"
                   style="background:#8e44ad;color:#fff;border:none;">
                    <i class="bi bi-qr-code-scan me-1"></i>Generate QR Code
                </a>
            </div>
        </div>
    </div>

    <!-- Pagination Demo (P12) -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                         style="background:#16a08515;width:52px;height:52px;font-size:1.4rem;">
                        <i class="bi bi-list-ol" style="color:#16a085;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6">Pagination &amp; Search Persistence</div>
                        <div class="text-muted small">Daftar anggota dengan pencarian persisten</div>
                    </div>
                </div>
                <hr class="my-3">
                <ul class="list-unstyled small text-muted mb-3">
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Pencarian tersimpan di Session</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Navigasi halaman (10 data/halaman)</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Export PDF via Custom Library Pdf_gen</li>
                </ul>
                <a href="<?= base_url('pagination') ?>" class="btn btn-sm w-100"
                   style="background:#16a085;color:#fff;border:none;">
                    <i class="bi bi-arrow-right-circle me-1"></i>Lihat Demo Pagination
                </a>
            </div>
        </div>
    </div>

</div>
