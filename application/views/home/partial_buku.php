<div class="d-flex justify-content-between align-items-center mb-4">
    <?php if ($keyword): ?>
        <h4 class="mb-0 fw-bold">Hasil Pencarian untuk: <span class="text-primary">"<?= htmlspecialchars($keyword) ?>"</span></h4>
    <?php else: ?>
        <h4 class="mb-0 fw-bold">Paling Laris di Perpustakaan</h4>
    <?php endif; ?>
</div>

<?php if (empty($buku)): ?>
    <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-light" id="empty-state">
        <i class="bi bi-journal-x text-muted" style="font-size: 5rem; opacity: 0.5;"></i>
        <h4 class="mt-3 text-muted fw-bold">Buku Tidak Ditemukan!</h4>
        <p class="text-muted mb-4">Coba gunakan kata kunci yang berbeda atau ejaan yang benar.</p>
    </div>
<?php else: ?>
    <div class="row g-4" id="book-grid">
        <?php foreach ($buku as $b): ?>
            <?php 
            $gambar = (isset($b['gambar']) && $b['gambar']) ? base_url('assets/img/buku/'.$b['gambar']) : base_url('assets/img/buku/default.png');
            $stok_text = ($b['stok'] > 0) ? "Sisa " . $b['stok'] : "Stok 0";
            $badge_color = ($b['stok'] > 0) ? "primary" : "danger";
            $icon = ($b['stok'] > 0) ? "check-circle-fill" : "x-circle-fill";
            ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card book-card cursor-pointer" data-bs-toggle="modal" data-bs-target="#bukuModal<?= $b['id'] ?>" style="cursor: pointer;">
                    <div class="img-wrapper">
                        <img src="<?= $gambar ?>" class="card-img-top book-cover" alt="<?= htmlspecialchars($b['judul']) ?>" onerror="this.src='<?= base_url('assets/img/buku/default.png') ?>'">
                    </div>
                    <div class="card-body p-4">
                        <?php if(isset($b['kategori']) && $b['kategori']): ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-2 py-1 rounded-pill"><i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($b['kategori']) ?></span>
                        <?php endif; ?>
                        <h6 class="card-title fw-bold mb-2" style="font-size: 1.1rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars($b['judul']) ?></h6>
                        <p class="card-text text-muted small mb-0"><i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($b['pengarang']) ?></p>
                        
                        <hr class="bg-light opacity-50 my-3">
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-<?= $badge_color ?> rounded-pill px-3 py-2"><i class="bi bi-<?= $icon ?> me-1"></i><?= $stok_text ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Buku -->
            <div class="modal fade" id="bukuModal<?= $b['id'] ?>" tabindex="-1" aria-hidden="true" style="color: #333 text-align: left;">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                        <div class="modal-header border-0 pb-0 shrink-0">
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4 pt-1">
                            <div class="row">
                                <div class="col-md-4 text-center mb-4 mb-md-0">
                                    <img src="<?= $gambar ?>" class="img-fluid rounded shadow-sm" alt="Cover" style="max-height: 300px; width: 100%; object-fit: cover;">
                                </div>
                                <div class="col-md-8">
                                    <h3 class="fw-bold text-dark"><?= htmlspecialchars($b['judul']) ?></h3>
                                    <span class="badge bg-primary px-3 py-2 rounded-pill mb-3"><?= htmlspecialchars($b['kategori'] ?? 'Umum') ?></span>
                                    
                                    <table class="table table-borderless table-sm text-dark">
                                        <tr><td width="120" class="text-muted">Pengarang</td><td>: <span class="fw-medium"><?= htmlspecialchars($b['pengarang']) ?></span></td></tr>
                                        <tr><td class="text-muted">Penerbit</td><td>: <span class="fw-medium"><?= htmlspecialchars($b['penerbit'] ?? '-') ?></span></td></tr>
                                        <tr><td class="text-muted">Tahun Terbit</td><td>: <span class="fw-medium"><?= htmlspecialchars($b['tahun_terbit'] ?? '-') ?></span></td></tr>
                                        <tr><td class="text-muted">Kode Buku</td><td>: <span class="fw-medium"><?= htmlspecialchars($b['kode_buku']) ?></span></td></tr>
                                    </table>
                                    
                                    <div class="bg-light p-3 rounded-3 mt-3">
                                        <h6 class="fw-bold mb-2 text-dark"><i class="bi bi-info-circle me-2"></i>Status Ketersediaan</h6>
                                        <div class="d-flex align-items-center">
                                            <span class="fs-5 me-3 badge bg-<?= $badge_color ?>"><i class="bi bi-<?= $icon ?> me-2"></i><?= $stok_text ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex gap-2 mt-4 flex-wrap">
                                        <a href="<?= base_url('auth') ?>" class="btn btn-primary d-flex align-items-center flex-grow-1 justify-content-center" style="border-radius: 30px; font-weight: 600; padding: 10px 20px;">
                                            <i class="bi bi-bookmark-plus fs-5 me-2"></i> Pinjam Buku
                                        </a>
                                        <a href="<?= base_url('auth') ?>" class="btn btn-outline-danger d-flex align-items-center justify-content-center" style="border-radius: 30px; font-weight: 600; padding: 10px 20px;">
                                            <i class="bi bi-heart fs-5 me-2"></i> Favoritkan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
