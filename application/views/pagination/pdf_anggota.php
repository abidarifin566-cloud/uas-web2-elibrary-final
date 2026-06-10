<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        h2 { text-align: center; margin-bottom: 4px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 20px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1a2744; color: #fff; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #eee; }
        tr:nth-child(even) td { background: #f5f8fc; }
        .badge { padding: 2px 8px; border-radius: 10px; font-size: 10px; }
        .aktif { background: #d4edda; color: #155724; }
        .nonaktif { background: #f8d7da; color: #721c24; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA ANGGOTA</h2>
    <div class="subtitle">E-Library &mdash; Dicetak: <?= date('d/m/Y H:i'); ?></div>
    <table>
        <thead>
            <tr>
                <th width="40">No</th>
                <th>No Anggota</th>
                <th>Nama Lengkap</th>
                <th>Telepon</th>
                <th>Tgl Daftar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($anggota as $a): ?>
            <tr>
                <td align="center"><?= $no++; ?></td>
                <td><?= $a->no_anggota; ?></td>
                <td><?= htmlspecialchars($a->nama_lengkap); ?></td>
                <td><?= $a->telepon ?: '-'; ?></td>
                <td><?= tgl_indo_short($a->tgl_daftar); ?></td>
                <td>
                    <?php $st = $a->status_user ?? 'aktif'; ?>
                    <span class="badge <?= $st === 'aktif' ? 'aktif' : 'nonaktif'; ?>">
                        <?= ucfirst($st); ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="footer">Total: <?= count($anggota); ?> anggota &mdash; E-Library System</div>
</body>
</html>
