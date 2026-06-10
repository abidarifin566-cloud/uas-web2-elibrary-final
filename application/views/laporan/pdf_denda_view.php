<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Denda — E-Library</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Arial', sans-serif; background: #fff; }
        .print-header { text-align: center; margin-bottom: 24px; border-bottom: 2px solid #1e3a5f; padding-bottom: 16px; }
        .print-header h4 { color: #1e3a5f; font-weight: 700; margin: 0; }
        table thead th { background: #1e3a5f; color: #fff; font-size: .8rem; }
        @media print { .no-print { display: none !important; } body { margin: 0; } }
    </style>
</head>
<body class="p-4">
    <div class="print-header">
        <div style="font-size:1.5rem;">💰</div>
        <h4>LAPORAN DENDA KETERLAMBATAN</h4>
        <small class="text-muted">E-Library — Dicetak: <?= date('d/m/Y H:i') ?></small>
    </div>

    <div class="no-print mb-3">
        <button class="btn btn-primary btn-sm" onclick="window.print()">Cetak</button>
        <a href="<?= base_url('laporan') ?>" class="btn btn-outline-secondary btn-sm ms-2">← Kembali</a>
    </div>

    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>No. Anggota</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali Aktual</th>
                <th>Hari Terlambat</th>
                <th>Total Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php $total = 0; foreach ($denda as $i => $d): $total += $d->total_denda; ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($d->no_anggota) ?></td>
            <td><?= htmlspecialchars($d->nama_anggota) ?></td>
            <td><?= htmlspecialchars($d->judul) ?></td>
            <td><?= date('d/m/Y', strtotime($d->tgl_pinjam)) ?></td>
            <td><?= $d->tgl_kembali_aktual ? date('d/m/Y', strtotime($d->tgl_kembali_aktual)) : '-' ?></td>
            <td><?= $d->jumlah_hari ?> hari</td>
            <td>Rp <?= number_format($d->total_denda, 0, ',', '.') ?></td>
            <td><?= $d->status_bayar === 'sudah' ? 'LUNAS' : 'BELUM' ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="7" class="text-end">TOTAL DENDA:</td>
                <td>Rp <?= number_format($total, 0, ',', '.') ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
