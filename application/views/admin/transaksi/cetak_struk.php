<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; color: #333; margin: 0; padding: 20px; background: #eee; display: flex; justify-content: center; }
        .struk-container { background: #fff; width: 350px; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 2px dashed #ccc; padding-bottom: 15px; margin-bottom: 15px; }
        .header h3 { margin: 0; padding: 0; font-size: 20px; color: #1e293b; }
        .header p { margin: 5px 0 0; font-size: 12px; color: #64748b; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .info-label { font-weight: bold; color: #475569; }
        .divider { border-bottom: 1px dashed #ccc; margin: 15px 0; }
        .footer { text-align: center; font-size: 12px; color: #64748b; margin-top: 20px; }
        .status-badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .status-dipinjam { background: #fef08a; color: #854d0e; border: 1px solid #fde047; }
        .status-dikembalikan { background: #bbf7d0; color: #166534; border: 1px solid #86efac; }
        
        @media print {
            body { background: #fff; padding: 0; }
            .struk-container { width: 100%; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body <?= !isset($is_siswa) ? 'onload="window.print()"' : '' ?>>
    <div class="struk-container">
        <div class="header">
            <h3>MY PERPUSTAKAAN</h3>
            <p>Bukti Riwayat Transaksi</p>
            <small>ID: TRX-<?= sprintf('%05d', $t['id']) ?></small>
        </div>
        
        <div class="info-row">
            <span class="info-label">Tanggal:</span>
            <span><?= date('d/m/Y', strtotime($t['tanggal_pinjam'])) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Peminjam:</span>
            <span><?= htmlspecialchars($t['nama']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">NIS:</span>
            <span><?= htmlspecialchars($t['nis']) ?></span>
        </div>
        
        <div class="divider"></div>
        
        <div class="info-row">
            <span class="info-label">Buku:</span>
            <span style="text-align:right; max-width: 60%;"><?= htmlspecialchars($t['judul']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Kode:</span>
            <span><?= htmlspecialchars($t['kode_buku']) ?></span>
        </div>
        
        <div class="divider"></div>
        
        <div class="info-row">
            <span class="info-label">Kembali (Batas):</span>
            <span><?= date('d/m/Y', strtotime($t['tanggal_kembali'])) ?></span>
        </div>
        <?php if($t['tanggal_dikembalikan']): ?>
        <div class="info-row">
            <span class="info-label">Tgl Fisik Kembali:</span>
            <span><?= date('d/m/Y', strtotime($t['tanggal_dikembalikan'])) ?></span>
        </div>
        <?php endif; ?>
        
        <div class="info-row" style="margin-top:10px; align-items:center;">
            <span class="info-label">Status:</span>
            <?php if($t['status'] == 'dipinjam'): ?>
                <span class="status-badge status-dipinjam">DIPINJAM</span>
            <?php else: ?>
                <span class="status-badge status-dikembalikan">SELESAI</span>
            <?php endif; ?>
        </div>
        
        <?php if($t['denda'] > 0): ?>
        <div class="info-row" style="margin-top:10px; color: #ef4444;">
            <span class="info-label text-danger">Denda Bayar:</span>
            <span style="font-weight:bold;">Rp <?= number_format($t['denda'], 0, ',', '.') ?></span>
        </div>
        <?php endif; ?>
        
        <div class="footer">
            Harap simpan bukti ini.<br>
            My Perpustakaan
        </div>
    </div>
</body>
</html>
