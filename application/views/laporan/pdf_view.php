<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman — E-Library</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Arial', sans-serif; background: #fff; }
        table { margin: 0 auto; }
        .table-wrapper { display: flex; justify-content: center; }
        .print-header { text-align: center; margin-bottom: 24px; border-bottom: 2px solid #1e3a5f; padding-bottom: 16px; }
        .print-header h4 { color: #1e3a5f; font-weight: 700; margin: 0; }
        table thead th { background: #1e3a5f; color: #fff; font-size: .8rem; text-align: center; }
        table td { text-align: center; vertical-align: middle; }
        @media print { .no-print { display: none !important; } body { margin: 0; } }
    </style>
</head>
<body class="p-4">
    <div class="print-header">
        <div style="font-size:1.5rem;">📚</div>
        <h4>LAPORAN PEMINJAMAN BUKU</h4>
        <small class="text-muted">E-Library — Dicetak: <?= date('d/m/Y H:i') ?></small>
    </div>

    <div class="no-print mb-3">
        <button class="btn btn-primary btn-sm" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
        <a href="<?= base_url('laporan') ?>" class="btn btn-outline-secondary btn-sm ms-2">← Kembali</a>
    </div>

    <div class="table-wrapper">
    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>No. Anggota</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($peminjaman as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p->no_anggota) ?></td>
            <td><?= htmlspecialchars($p->nama_anggota) ?></td>
            <td><?= htmlspecialchars($p->judul) ?></td>
            <td><?= htmlspecialchars($p->pengarang) ?></td>
            <td><?= tgl_indo($p->tgl_pinjam) ?></td>
            <td><?= $p->tgl_due ? tgl_indo($p->tgl_due) : '-' ?></td>
            <td><?= strtoupper($p->status) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <div class="text-center"><small class="text-muted">Total: <?= count($peminjaman) ?> data</small></div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>
