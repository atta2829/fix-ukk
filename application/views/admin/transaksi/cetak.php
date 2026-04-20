<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #2563eb;
        }
        .header h2 {
            margin: 0 0 5px;
            font-size: 24px;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }
        .report-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .report-info .left, .report-info .right {
            display: inline-block;
        }
        .report-info .right {
            text-align: right;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
        }
        table th {
            background-color: #f8fafc;
            color: #334155;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            text-align: left;
        }
        table th.text-center, table td.text-center {
            text-align: center;
        }
        table th.text-right, table td.text-right {
            text-align: right;
        }
        table tbody tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            color: white;
            display: inline-block;
        }
        .badge-success { background-color: #10b981; }
        .badge-danger { background-color: #ef4444; }
        .badge-warning { background-color: #f59e0b; }
        .badge-info { background-color: #3b82f6; }
        
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        .footer .signature {
            display: inline-block;
            text-align: center;
            width: 200px;
        }
        .footer .signature p {
            margin-bottom: 60px;
        }
        
        @media print {
            body { padding: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .badge-success { background-color: #10b981 !important; color: white !important; }
            .badge-danger { background-color: #ef4444 !important; color: white !important; }
            .badge-info { background-color: #3b82f6 !important; color: white !important; }
            .badge-warning { background-color: #f59e0b !important; color: white !important; }
            table th { background-color: #f8fafc !important; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <div class="header">
            <h2>Laporan Transaksi Perpustakaan</h2>
            <p><?= htmlspecialchars($title) ?></p>
        </div>

        <div class="report-info">
            <div class="left">
                <strong>Dicetak Oleh:</strong> Administrator<br>
                <strong>Total Data:</strong> <?= count($transaksi) ?> Transaksi
            </div>
            <div class="right">
                <strong>Tanggal Cetak:</strong> <?= date('d F Y') ?><br>
                <strong>Waktu Cetak:</strong> <?= date('H:i') ?> WIB
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center" width="40">No</th>
                    <th>Detail Anggota</th>
                    <th>Detail Buku</th>
                    <th class="text-center" width="100">Tgl Pinjam</th>
                    <th class="text-center" width="100">Batas Kembali</th>
                    <th class="text-center" width="100">Status</th>
                    <th class="text-right" width="100">Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                <tr>
                    <td colspan="7" class="text-center" style="padding: 30px 10px;">
                        <em>Tidak ada riwayat transaksi pada periode ini.</em>
                    </td>
                </tr>
                <?php else: ?>
                    <?php 
                    $no = 1; 
                    $total_denda = 0;
                    foreach ($transaksi as $t): 
                        $total_denda += $t['denda'];
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td>
                            <strong><?= htmlspecialchars($t['nama']) ?></strong><br>
                            <span style="color:#64748b; font-size:11px;">NIS: <?= htmlspecialchars($t['nis']) ?></span>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($t['judul']) ?></strong><br>
                            <span style="color:#64748b; font-size:11px;">Kode: <?= htmlspecialchars($t['kode_buku']) ?></span>
                        </td>
                        <td class="text-center"><?= date('d/m/Y', strtotime($t['tanggal_pinjam'])) ?></td>
                        <td class="text-center"><?= date('d/m/Y', strtotime($t['tanggal_kembali'])) ?></td>
                        <td class="text-center">
                            <?php 
                            if ($t['status'] == 'dipinjam') {
                                if (strtotime($t['tanggal_kembali']) < strtotime(date('Y-m-d'))) {
                                    echo '<span class="badge badge-danger">Terlambat</span>';
                                } else {
                                    echo '<span class="badge badge-info">Dipinjam</span>';
                                }
                            } else {
                                echo '<span class="badge badge-success">Dikembalikan</span>';
                            }
                            ?>
                        </td>
                        <td class="text-right">
                            <?= ($t['denda'] > 0) ? 'Rp ' . number_format($t['denda'], 0, ',', '.') : '<span style="color:#94a3b8">-</span>' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if($total_denda > 0): ?>
                    <tr>
                        <th colspan="6" class="text-right">Total Denda:</th>
                        <th class="text-right">Rp <?= number_format($total_denda, 0, ',', '.') ?></th>
                    </tr>
                    <?php endif; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="footer">
            <div class="signature">
                <p>Mengetahui,</p>
                <strong>Administrator Perpustakaan</strong>
            </div>
        </div>
    </div>
</body>
</html>
