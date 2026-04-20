<div class="page-header mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <h2><i class="bi bi-journal-text me-2"></i>Katalog Buku</h2>
        <p class="text-muted mb-0">Temukan dan pinjam koleksi buku digital kami</p>
    </div>
    <div style="width: 100%; max-width: 300px;">
        <div class="input-group shadow-sm" style="border-radius: 50px; overflow: hidden; border: 1px solid #e2e8f0;">
            <span class="input-group-text bg-white border-0" style="padding-left: 1.2rem;">
                <i class="bi bi-search text-primary"></i>
            </span>
            <input type="text" id="searchKatalog" class="form-control border-0 ps-2" placeholder="Cari judul, pengarang, dll..." style="box-shadow: none;">
        </div>
    </div>
</div>

<div class="row" id="katalogContainer">
    <?php if (empty($buku)): ?>
        <div class="col-12 text-center" id="emptyState" style="display: block;">
            <div class="card bg-transparent border-0">
                <div class="card-body text-center py-5">
                    <div style="background: rgba(37, 99, 235, 0.05); width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="bi bi-inbox text-primary opacity-50" style="font-size: 48px;"></i>
                    </div>
                    <h5 class="mt-4 font-weight-bold text-dark">Oops, Buku Kosong!</h5>
                    <p class="text-muted">Tidak ada buku yang tersedia saat ini di perpustakaan.</p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="col-12 text-center" id="noResultState" style="display: none;">
            <div class="card bg-transparent border-0">
                <div class="card-body text-center py-5">
                    <p class="text-muted mt-3">Tidak ada buku yang cocok dengan pencarian Anda.</p>
                </div>
            </div>
        </div>
        <?php 
        $has_populer_header = false;
        $has_biasa_header = false;
        foreach ($buku as $b): 
            $is_pop = isset($b['is_popular']) && $b['is_popular'] == 1; 
        ?>
        
        <?php if ($is_pop && !$has_populer_header): ?>
            <div class="col-12 mb-3 mt-2 search-header"><h4 class="fw-bold"><i class="bi bi-fire text-warning me-2"></i>Buku Populer</h4><hr></div>
            <?php $has_populer_header = true; ?>
        <?php endif; ?>
        
        <?php if (!$is_pop && !$has_biasa_header): ?>
            <div class="col-12 mb-3 mt-4 search-header"><h4 class="fw-bold"><i class="bi bi-collection text-primary me-2"></i>Koleksi Lainnya</h4><hr></div>
            <?php $has_biasa_header = true; ?>
        <?php endif; ?>

        <div class="col-md-6 col-lg-4 mb-4 search-card">
            <div class="card h-100 overflow-hidden border-<?= $is_pop ? 'warning' : '0' ?> shadow-sm search-target" style="transition: transform 0.2s, box-shadow 0.2s; cursor: pointer; <?= $is_pop ? 'border-width: 2px !important; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.2) !important;' : '' ?>" data-bs-toggle="modal" data-bs-target="#modalPinjam<?= $b['id'] ?>">
                <?php if($is_pop): ?>
                <div style="position: absolute; top: 20px; right: -35px; background: #f59e0b; color: white; padding: 5px 40px; transform: rotate(45deg); font-size: 0.75rem; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.2); z-index: 10;">POPULER</div>
                <?php endif; ?>
                <div class="card-body p-4">
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <!-- Clean cover placeholder box -->
                            <div style="width: 70px; height: 95px; background: <?= $is_pop ? '#fef3c7' : '#eff6ff' ?>; border: 1px solid <?= $is_pop ? '#fde68a' : '#bfdbfe' ?>; border-radius: 8px; display: flex; align-items: center; justify-content: center; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02); overflow: hidden;">
                                <?php if (!empty($b['gambar']) && $b['gambar'] != 'default.png'): ?>
                                    <img src="<?= base_url('assets/img/buku/' . $b['gambar']) ?>" alt="Cover" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="bi bi-<?= $is_pop ? 'star-fill text-warning' : 'journal-bookmark text-primary opacity-75' ?>" style="font-size: 32px;"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <span class="badge <?= $is_pop ? 'bg-warning border-warning text-warning' : 'bg-primary border-primary text-primary' ?> bg-opacity-10 mb-2 border border-opacity-25" style="font-weight: 600;"><?= htmlspecialchars($b['kode_buku']) ?></span>
                            <h5 class="mb-1 fw-bold text-dark judul-buku" style="font-size: 1.1rem; line-height: 1.3;"><?= htmlspecialchars($b['judul']) ?></h5>
                            <p class="text-muted mb-0 small pengarang-buku"><i class="bi bi-pen me-1"></i><?= htmlspecialchars($b['pengarang']) ?></p>
                        </div>
                    </div>
                    
                    <div class="mb-3 d-flex flex-wrap gap-2">
                        <?php if ($b['kategori']): ?>
                            <span class="badge" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;"><i class="bi bi-tags me-1"></i><?= htmlspecialchars($b['kategori']) ?></span>
                        <?php endif; ?>
                        <?php if ($b['tahun_terbit']): ?>
                            <span class="badge" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;"><i class="bi bi-calendar3 me-1"></i><?= $b['tahun_terbit'] ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ($b['deskripsi']): ?>
                        <p class="small text-muted mb-0 d-none deskripsi-buku">
                            <?= htmlspecialchars($b['deskripsi']) ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i>Stok: <?= $b['stok'] ?></span>
                    </div>
                    <?php if($b['stok'] > 0): ?>
                    <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalPinjam<?= $b['id'] ?>">
                        <i class="bi bi-cart-plus me-1"></i>Pinjam
                    </button>
                    <?php else: ?>
                    <button class="btn btn-secondary btn-sm px-3" disabled>Kosong</button>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Modal Pinjam (Dipindahkan ke luar .card agar tidak terkena overflow:hidden) -->
            <div class="modal fade" id="modalPinjam<?= $b['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="<?= base_url('peminjaman/pinjam') ?>" method="POST">
                            <input type="hidden" name="id_buku" value="<?= $b['id'] ?>">
                            <div class="modal-header">
                                <h5 class="modal-title font-weight-bold">Konfirmasi Peminjaman</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 text-start">
                                <?php if($b['stok'] > 0): ?>
                                <div class="text-center mb-3">
                                    <?php if (!empty($b['gambar']) && $b['gambar'] != 'default.png'): ?>
                                        <img src="<?= base_url('assets/img/buku/' . $b['gambar']) ?>" alt="Cover" style="width: 100px; height: 140px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                                    <?php else: ?>
                                        <div style="width: 60px; height: 60px; background: rgba(37, 99, 235, 0.1); border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto;">
                                            <i class="bi bi-book text-primary" style="font-size: 28px;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <h5 class="mt-3 text-dark font-weight-bold"><?= htmlspecialchars($b['judul']) ?></h5>
                                    <p class="text-muted small mb-0"><?= htmlspecialchars($b['pengarang']) ?></p>
                                </div>
                                <hr>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Deskripsi Buku</label>
                                    <div class="p-3 bg-light rounded text-dark" style="font-size: 0.9rem; max-height: 120px; overflow-y: auto;">
                                        <?= $b['deskripsi'] ? nl2br(htmlspecialchars($b['deskripsi'])) : '<span class="text-muted">Tidak ada deskripsi tersedia.</span>' ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="durasi<?= $b['id'] ?>" class="form-label fw-bold small text-uppercase text-muted">Durasi Pinjam (Hari)</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="durasi<?= $b['id'] ?>" name="durasi" min="1" max="14" value="7" required>
                                        <span class="input-group-text bg-white">Hari</span>
                                    </div>
                                    <div class="form-text small"><i class="bi bi-info-circle text-info me-1"></i>Maksimal peminjaman 14 hari. Denda Rp 1.000/hari saat telat mengembalikan.</div>
                                </div>
                                <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-x-circle text-danger mb-3" style="font-size: 48px;"></i>
                                    <h5>Mohon Maaf!</h5>
                                    <p class="text-muted">Stok buku "<strong><?= htmlspecialchars($b['judul']) ?></strong>" sedang kosong. Silakan cek kembali nanti atau cari buku lain.</p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer bg-light d-flex justify-content-between align-items-center">
                                <?php 
                                $is_favorit = in_array($b['id'], $favorit_ids ?? []);
                                $fav_url = base_url('siswa/toggle_favorit/' . $b['id']);
                                ?>
                                <a href="<?= $fav_url ?>" class="btn <?= $is_favorit ? 'btn-danger' : 'btn-outline-danger' ?> px-4">
                                    <i class="bi bi-heart<?= $is_favorit ? '-fill' : '' ?> me-1"></i> <?= $is_favorit ? 'Hapus' : 'Favoritkan' ?>
                                </a>
                                <div>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <?php if($b['stok'] > 0): ?>
                                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i> Konfirmasi Pinjam</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Move all modals to body to escape z-index trap
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        document.body.appendChild(modal);
    });

    // 2. Search functionality
    const searchInput = document.getElementById('searchKatalog');
    let timeoutId;

    if(searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => {
                const query = this.value.toLowerCase();
                const cards = document.querySelectorAll('.search-card');
                let found = false;
                
                cards.forEach(card => {
                    const target = card.querySelector('.search-target');
                    if (target) {
                        const text = target.textContent.toLowerCase();
                        if(text.includes(query)) {
                            card.style.display = '';
                            found = true;
                        } else {
                            card.style.display = 'none';
                        }
                    }
                });

                const noResult = document.getElementById('noResultState');
                if (noResult) {
                    if (query && !found) {
                        noResult.style.display = 'block';
                    } else {
                        noResult.style.display = 'none';
                    }
                }
            }, 500); // 0.5s delay
        });
    }
});
</script>
