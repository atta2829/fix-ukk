<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-speedometer2 me-2"></i>Dashboard Siswa</h2>
        <p class="text-muted mb-0">Selamat datang, <?= htmlspecialchars($anggota['nama']) ?></p>
    </div>
    <div>
        <span class="badge bg-success p-2"><i class="bi bi-calendar me-1"></i><?= date('d F Y') ?></span>
    </div>
</div>

<!-- Student Info Card -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white border-0 h-100 shadow-sm" style="background-color: var(--primary-color) !important;">
            <div class="card-body text-center py-4">
                <?php 
                    $colors = ['#f44336','#e91e63','#9c27b0','#673ab7','#3f51b5','#2196f3','#03a9f4','#00bcd4','#009688','#4caf50','#8bc34a','#ff9800','#ff5722'];
                    $name_val = empty($anggota['nama']) ? 'N' : $anggota['nama'];
                    $char_code = ord(strtoupper($name_val[0]));
                    $bg_color = $colors[$char_code % count($colors)];
                    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="'.$bg_color.'"/><circle cx="100" cy="80" r="38" fill="#ffffff" opacity="0.85"/><path d="M100 130 C40 130 30 190 30 200 L170 200 C170 190 160 130 100 130 Z" fill="#ffffff" opacity="0.85"/></svg>';
                    $avatar_img_url = 'data:image/svg+xml;base64,' . base64_encode($svg);
                    
                    if (isset($anggota['avatar']) && $anggota['avatar'] && $anggota['avatar'] != 'default.png') {
                        $avatar_img_url = base_url('assets/img/avatar/' . $anggota['avatar']);
                    }
                ?>
                <div style="width: 80px; height: 80px; margin: 0 auto; border-radius: 50%; background-image: url('<?= $avatar_img_url ?>'); background-size: cover; background-position: center; border: 3px solid rgba(255,255,255,0.8); box-shadow: 0 4px 10px rgba(0,0,0,0.15);"></div>
                <h4 class="mt-3 mb-1 font-weight-bold"><?= htmlspecialchars($anggota['nama']) ?></h4>
                <p class="mb-0 text-white-50">NIS: <?= htmlspecialchars($anggota['nis']) ?></p>
                <p class="mb-0 text-white-50 mb-3">Kelas: <?= htmlspecialchars($anggota['kelas']) ?></p>
                <a href="<?= base_url('settings') ?>" class="btn btn-sm btn-light text-primary fw-bold rounded-pill shadow-sm mb-2" style="width: 140px;">
                    <i class="bi bi-pencil-square me-1"></i> Edit Profil
                </a><br>
                <a href="<?= base_url('siswa/cetak_kartu') ?>" target="_blank" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill shadow-sm" style="width: 140px;">
                    <i class="bi bi-person-badge text-dark me-1"></i> Cetak Kartu
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card h-100">
            <div class="icon">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-content">
                <div class="value"><?= $total_pinjaman ?></div>
                <div class="label">Total Peminjaman</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card warning h-100">
            <div class="icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-content">
                <div class="value"><?= $pinjaman_aktif ?></div>
                <div class="label">Sedang Dipinjam</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning-charge me-2"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <a href="<?= base_url('peminjaman') ?>" class="btn btn-primary w-100 py-3">
                            <i class="bi bi-book me-2"></i>Pinjam Buku Baru
                        </a>
                    </div>
                    <div class="col-md-6 mb-2">
                        <a href="<?= base_url('peminjaman/riwayat') ?>" class="btn btn-success w-100 py-3">
                            <i class="bi bi-clock-history me-2"></i>Lihat Riwayat Peminjaman
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Popular Books -->
<?php if (!empty($buku_populer)): ?>
<div class="card mb-4 border-warning shadow-sm" style="border-width: 2px !important;">
    <div class="card-header bg-warning border-warning">
        <h5 class="mb-0 text-dark"><i class="bi bi-star-fill text-white me-2" style="text-shadow: 0 1px 2px rgba(0,0,0,0.2);"></i>Rekomendasi Buku Terpopuler</h5>
    </div>
    <div class="card-body">
        <div class="row">
        <?php foreach ($buku_populer as $bp): ?>
            <div class="col-md-4 col-lg-3 text-center mb-3">
                <div class="p-4 bg-light rounded-4 h-100 position-relative" style="border: 1px dashed #fcd34d;">
                    <div style="position: absolute; top: -10px; right: -10px; background: #f59e0b; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"><i class="bi bi-fire"></i></div>
                    <?php if (!empty($bp['gambar'])): ?>
                        <img src="<?= base_url('assets/img/buku/' . $bp['gambar']) ?>" alt="Cover" class="mb-2" style="height: 120px; object-fit: cover; border-radius: 5px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <?php else: ?>
                        <i class="bi bi-book text-warning mb-2" style="font-size: 38px;"></i>
                    <?php endif; ?>
                    <h6 class="mt-2 text-dark font-weight-bold" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($bp['judul']) ?>"><?= htmlspecialchars($bp['judul']) ?></h6>
                    <small class="text-muted d-block mb-3"><?= htmlspecialchars($bp['pengarang']) ?></small>
                    <a href="<?= base_url('peminjaman') ?>" class="btn btn-sm btn-outline-warning w-100 rounded-pill fw-bold">Pinjam Sekarang</a>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Recent Borrowings -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Peminjaman Terbaru</span>
        <a href="<?= base_url('peminjaman/riwayat') ?>" class="btn btn-sm btn-light">Lihat Semua</a>
    </div>
    <div class="card-body">
        <?php if (empty($riwayat_terbaru)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                <p class="text-muted mt-3">Belum ada riwayat peminjaman</p>
                <a href="<?= base_url('peminjaman') ?>" class="btn btn-primary">Pinjam Buku Sekarang</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat_terbaru as $r): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></td>
                            <td>
                                <?php if ($r['status'] == 'dipinjam'): ?>
                                    <?php if (strtotime($r['tanggal_kembali']) < strtotime(date('Y-m-d'))): ?>
                                        <span class="badge bg-danger">Terlambat</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Dipinjam</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-success">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
