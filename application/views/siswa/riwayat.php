<div class="page-header mb-4">
    <h2><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h2>
    <p class="text-muted mb-0">Daftar buku yang pernah dipinjam</p>
</div>

<div class="card">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 py-3">
        <h5 class="mb-0 text-dark font-weight-bold">Daftar Riwayat</h5>
        <div style="width: 100%; max-width: 300px;">
            <div class="input-group input-group-sm shadow-sm" style="border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                <span class="input-group-text bg-white border-0" style="padding-left: 1rem;">
                    <i class="bi bi-search text-primary"></i>
                </span>
                <input type="text" id="searchRiwayat" class="form-control border-0 ps-2" placeholder="Cari riwayat buku..." style="box-shadow: none;">
            </div>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($riwayat)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                <p class="text-muted mt-3">Belum ada riwayat peminjaman</p>
                <a href="<?= base_url('peminjaman') ?>" class="btn btn-primary">Pinjam Buku Sekarang</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover" id="tableRiwayat">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status/Info</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($riwayat as $r): ?>
                        <tr class="search-row">
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if (!empty($r['gambar'])): ?>
                                    <img src="<?= base_url('assets/img/buku/' . $r['gambar']) ?>" alt="Cover" style="width: 40px; height: 50px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <img src="<?= base_url('assets/img/buku/default.png') ?>" alt="Cover" style="width: 40px; height: 50px; object-fit: cover; border-radius: 4px;">
                                <?php endif; ?>
                            </td>
                            <td class="search-target">
                                <strong><?= htmlspecialchars($r['judul']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($r['kode_buku']) ?> - <?= htmlspecialchars($r['pengarang']) ?></small>
                            </td>
                            <td><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></td>
                            <td>
                                <?php if ($r['status'] == 'dipinjam'): ?>
                                    <?php if (strtotime($r['tanggal_kembali']) < strtotime(date('Y-m-d'))): ?>
                                        <span class="badge bg-danger">Terlambat</span>
                                        <?php 
                                            $diff = (strtotime(date('Y-m-d')) - strtotime($r['tanggal_kembali'])) / (60 * 60 * 24); 
                                        ?>
                                        <div class="small text-danger fw-bold mt-1">Telat <?= $diff ?> Hari!</div>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Dipinjam</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-success">Dikembalikan</span>
                                    <div class="small text-muted mt-1"><?= date('d/m/Y', strtotime($r['tanggal_dikembalikan'])) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1" style="max-width: 150px;">
                                    <a href="<?= base_url('peminjaman/struk/' . $r['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Lihat Struk">
                                        <i class="bi bi-receipt"></i> Struk
                                    </a>
                                    <?php if ($r['status'] == 'dipinjam'): ?>
                                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $r['id'] ?>">
                                            <i class="bi bi-info-circle"></i> Detail Aksi
                                        </button>
                                        
                                        <!-- Modal Detail Transaksi -->
                                        <div class="modal fade" id="modalDetail<?= $r['id'] ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title font-weight-bold"><i class="bi bi-info-circle me-2"></i>Detail Transaksi Berjalan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="text-center mb-3">
                                                            <div style="width: 60px; height: 60px; background: rgba(14, 165, 233, 0.1); border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto;">
                                                                <i class="bi bi-book text-info" style="font-size: 28px;"></i>
                                                            </div>
                                                            <h5 class="mt-3 text-dark font-weight-bold"><?= htmlspecialchars($r['judul']) ?></h5>
                                                            <p class="text-muted small mb-0">Dipinjam pada: <?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></p>
                                                        </div>
                                                        <hr>
                                                        
                                                        <div class="mb-3 px-3 py-2 bg-light rounded text-dark text-center" style="border: 1px dashed var(--border-color);">
                                                            <p class="mb-1 small text-muted">Status Keterlambatan saat ini:</p>
                                                            <?php if (strtotime($r['tanggal_kembali']) < strtotime(date('Y-m-d'))): ?>
                                                                <?php $diff = (strtotime(date('Y-m-d')) - strtotime($r['tanggal_kembali'])) / (60 * 60 * 24); ?>
                                                                <h5 class="text-danger fw-bold mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i> Anda Telat <?= $diff ?> Hari!</h5>
                                                                <small class="form-text text-muted">Sistem kami memberlakukan penghapusan denda, namun keterlambatan tercatat dan dilarang ditiru.</small>
                                                            <?php else: ?>
                                                                <h5 class="text-success fw-bold mb-0"><i class="bi bi-check-circle-fill me-1"></i>Aman / Tepat Waktu</h5>
                                                                <small class="form-text text-muted">Segera kembalikan sebelum tanggal: <?= date('d M Y', strtotime($r['tanggal_kembali'])) ?></small>
                                                            <?php endif; ?>
                                                        </div>
                                                        
                                                        <p class="small text-muted text-center mb-0">Apakah Anda ingin menambah masa peminjaman selama 7 hari ke depan karena buku masih dipakai?</p>
                                                    </div>
                                                    <div class="modal-footer bg-light d-flex flex-column gap-2 border-top-0">
                                                        <a href="<?= base_url('peminjaman/perpanjang/' . $r['id']) ?>" class="btn btn-info text-white w-100 fw-bold shadow-sm" onclick="return confirm('Perpanjang batas waktu 7 hari ke depan?')">
                                                            <i class="bi bi-calendar-plus me-1"></i> Ya, Perpanjang Masa Pinjam 
                                                        </a>
                                                        <a href="<?= base_url('peminjaman/kembali/' . $r['id']) ?>" class="btn btn-success w-100 fw-bold shadow-sm" onclick="return confirm('Apakah Anda yakin mau mengembalikan buku aslinya sekarang?')">
                                                            <i class="bi bi-box-arrow-in-down me-1"></i> Kembalikan Buku ke Perpus
                                                        </a>
                                                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <a href="<?= base_url('peminjaman/hapus_riwayat/' . $r['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus riwayat peminjaman ini secara permanen?')">
                                            <i class="bi bi-trash"></i> Hapus Riwayat
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Move all modals to body to escape z-index trap
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        document.body.appendChild(modal);
    });

    // 2. Search logic
    const searchInput = document.getElementById('searchRiwayat');
    let timeoutId;

    if(searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => {
                const query = this.value.toLowerCase();
                const rows = document.querySelectorAll('.search-row');
                
                rows.forEach(row => {
                    const text = row.querySelector('.search-target').textContent.toLowerCase();
                    if(text.includes(query)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }, 500); // 0.5s delay
        });
    }
});
</script>
