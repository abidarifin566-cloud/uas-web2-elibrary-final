<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Manajemen Anggota</h5>
        <small class="text-muted">Total <?= number_format($total) ?> anggota terdaftar</small>
    </div>
    <a href="<?= base_url('anggota/tambah') ?>" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-person-plus"></i> Tambah Anggota
    </a>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="get" action="<?= base_url('anggota') ?>">
            <div class="input-group" style="max-width:420px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="keyword" class="form-control border-start-0 ps-0" placeholder="Cari nama, no. anggota, telepon..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                <?php if ($keyword): ?><a href="<?= base_url('anggota') ?>" class="btn btn-outline-secondary">×</a><?php endif; ?>
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="text-center">No. Anggota</th>
                        <th class="text-center">Nama Anggota</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Kontak</th>
                        <th class="text-center">Tanggal Daftar</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($anggota)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-people fs-3 d-block mb-2"></i>Tidak ada data anggota
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($anggota as $i => $a): ?>
                    <tr>
                        <td class="text-center"><code><?= htmlspecialchars($a->no_anggota) ?></code></td>
                        <td class="text-center fw-semibold"><?= htmlspecialchars($a->nama_lengkap) ?></td>
                        <td class="text-center"><small class="text-muted"><?= htmlspecialchars($a->email ?? '-') ?></small></td>
                        <td class="text-center"><?= htmlspecialchars($a->telepon ?? '-') ?></td>
                        <td class="text-center"><?= tgl_indo($a->tgl_daftar) ?></td>
                        <td class="text-center">
                            <?php $st = $a->status ?? 'aktif'; ?>
                            <span class="badge rounded-pill <?= $st === 'aktif' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= ucfirst($st) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('anggota/edit/' . $a->id) ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <button class="btn btn-sm btn-outline-danger" title="Hapus"
                                onclick="confirmHapus('<?= base_url('anggota/hapus/' . $a->id) ?>', '<?= addslashes($a->nama_lengkap) ?>')">                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if ($pagination): ?>
    <div class="card-footer bg-white py-3 d-flex justify-content-center"><?= $pagination ?></div>
    <?php endif; ?>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center py-4 px-4">
                <div class="mb-3" style="font-size:3rem;">⚠️</div>
                <h5 class="fw-bold mb-2">Hapus Anggota?</h5>
                <p class="text-muted mb-4">Anggota "<strong id="namaAnggota"></strong>" akan dihapus permanen beserta data akun.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <a id="btnHapusConfirm" href="#" class="btn btn-danger px-4">Hapus</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function confirmHapus(url, nama) {
    document.getElementById('namaAnggota').textContent = nama;
    document.getElementById('btnHapusConfirm').href = url;
    new bootstrap.Modal(document.getElementById('modalHapus')).show();
}
</script>
