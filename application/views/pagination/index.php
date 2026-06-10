<!-- P12: View Pagination + Search Persistence -->
<!-- Menggunakan layout e-Library (layouts/header, sidebar, footer) -->

<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <h6><i class="bi bi-people me-2 text-primary"></i>Daftar Anggota &mdash; Pagination</h6>
        <a href="<?= site_url('pagination/export_pdf'); ?>" class="btn btn-danger btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
    </div>
    <div class="card-body">

        <!-- Flash messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Search Form (Persistent via Session) -->
        <form action="<?= site_url('pagination/index'); ?>" method="post" class="mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control" name="keyword"
                               value="<?= htmlspecialchars($keyword); ?>" placeholder="Cari nama / no anggota / telepon...">
                        <button class="btn btn-primary" type="submit" name="submit" value="1">Cari</button>
                        <button class="btn btn-secondary" type="submit" name="reset" value="1">Reset</button>
                    </div>
                </div>
                <div class="col-auto">
                    <small class="text-muted">
                        <?php if ($keyword): ?>
                            Hasil pencarian: <strong><?= $total_rows; ?></strong> data
                            untuk kata kunci "<em><?= htmlspecialchars($keyword); ?></em>"
                        <?php else: ?>
                            Total: <strong><?= $total_rows; ?></strong> anggota
                        <?php endif; ?>
                    </small>
                </div>
            </div>
        </form>

        <!-- Tabel Anggota -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th width="50">No</th>
                        <th>No Anggota</th>
                        <th>Nama Lengkap</th>
                        <th>Telepon</th>
                        <th>Tgl Daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($anggota)): ?>
                        <?php $no = $start + 1; foreach ($anggota as $a): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><span class="badge bg-secondary"><?= $a->no_anggota; ?></span></td>
                            <td><?= htmlspecialchars($a->nama_lengkap); ?></td>
                            <td><?= $a->telepon ?: '-'; ?></td>
                            <td><?= tgl_indo($a->tgl_daftar); ?></td>
                            <td>
                                <?php $st = $a->status_user ?? 'aktif'; ?>
                                <span class="badge <?= $st === 'aktif' ? 'bg-success' : 'bg-danger'; ?>">
                                    <?= ucfirst($st); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Tidak ada data ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-3">
            <?= $pagination; ?>
        </div>

    </div>
</div>
