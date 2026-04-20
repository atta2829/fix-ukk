<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-people me-2"></i>Kelola Data Anggota</h2>
        <p class="text-muted mb-0">Manajemen data anggota perpustakaan</p>
    </div>
    <a href="<?= base_url('anggota/tambah') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>Tambah Anggota
    </a>
</div>

<style>
/* Style for rendering ID card inside Modal */
.id-card-preview {
    width: 323.5px; /* Roughly 85.6mm scaling */
    height: 204px; /* Roughly 53.98mm scaling */
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    border-radius: 8px;
    position: relative;
    overflow: hidden;
    color: #ffffff;
    border: 1px solid #94a3b8;
    margin: 0 auto;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.id-card-preview .header-top {
    background-color: rgba(255, 255, 255, 0.15);
    padding: 6px 12px;
    text-align: center;
    border-bottom: 2px solid rgba(255,255,255,0.3);
}

.id-card-preview .header-top h3 {
    font-size: 11px;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

.id-card-preview .card-content {
    display: flex;
    padding: 10px;
    position: relative;
    z-index: 2; 
}

.id-card-preview .photo-container {
    width: 70px;
    height: 90px;
    border: 2px solid #fff;
    border-radius: 4px;
    overflow: hidden;
    background-color: #cbd5e1;
    flex-shrink: 0;
}
.id-card-preview .photo-container img { width: 100%; height: 100%; object-fit: cover; }

.id-card-preview .details {
    margin-left: 10px;
    font-size: 9px;
    line-height: 1.5;
    flex-grow: 1;
    text-shadow: 1px 1px 1px rgba(0,0,0,0.3);
}
.id-card-preview .details-row { display: flex; margin-bottom: 3px; }
.id-card-preview .label { font-weight: bold; width: 40px; color: #e0e7ff; }
.id-card-preview .value { font-weight: bold; text-transform: uppercase; }

.id-card-preview .book-decoration {
    position: absolute; bottom: -5px; right: -10px; width: 140px; opacity: 0.2; z-index: 1;
}
.id-card-preview .accent-circle {
    position: absolute; left: -20px; bottom: -40px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; z-index: 1;
}
</style>

<div class="card">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 py-3">
        <h5 class="mb-0 text-dark font-weight-bold">Daftar Anggota</h5>
        <div style="width: 100%; max-width: 300px;">
            <div class="input-group input-group-sm shadow-sm" style="border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                <span class="input-group-text bg-white border-0" style="padding-left: 1rem;">
                    <i class="bi bi-search text-primary"></i>
                </span>
                <input type="text" id="searchAnggota" class="form-control border-0 ps-2" placeholder="Cari anggota..." style="box-shadow: none;">
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tableAnggota">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($anggota)): ?>
                        <tr id="emptyAnggota">
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data anggota</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($anggota as $a): ?>
                        <tr class="search-row">
                            <td><?= $no++ ?></td>
                            <td class="search-target"><span class="badge bg-success"><?= htmlspecialchars($a['nis']) ?></span></td>
                            <td class="search-target"><?= htmlspecialchars($a['nama']) ?></td>
                            <td class="search-target"><?= htmlspecialchars($a['kelas']) ?></td>
                            <td class="search-target"><?= htmlspecialchars($a['telepon'] ?: '-') ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalDetailAnggota<?= $a['id'] ?>" title="Detail Profil">
                                    <i class="bi bi-person-lines-fill"></i> Detail
                                </button>
                                
                                <!-- Modal Detail Card Profil -->
                                <div class="modal fade" id="modalDetailAnggota<?= $a['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg">
                                            <div class="modal-header bg-primary text-white border-0">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-person-badge-fill me-2"></i>Kartu Profil Digital</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4 text-start d-flex justify-content-center" style="background-color: var(--bs-gray-200);">
                                                
                                                <div class="id-card-preview shadow">
                                                    <div class="accent-circle"></div>
                                                    <div class="header-top">
                                                        <h3>KARTU ANGGOTA PERPUSTAKAAN</h3>
                                                    </div>
                                                    <div class="card-content">
                                                        <div class="photo-container">
                                                            <?php 
                                                                $colors = ['#f44336','#e91e63','#9c27b0','#673ab7','#3f51b5','#2196f3','#03a9f4','#00bcd4','#009688','#4caf50','#8bc34a','#ff9800','#ff5722'];
                                                                $name_val = empty($a['nama']) ? 'N' : $a['nama'];
                                                                $char_code = ord(strtoupper($name_val[0]));
                                                                $bg_color = $colors[$char_code % count($colors)];
                                                                $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="'.$bg_color.'"/><circle cx="100" cy="80" r="38" fill="#ffffff" opacity="0.85"/><path d="M100 130 C40 130 30 190 30 200 L170 200 C170 190 160 130 100 130 Z" fill="#ffffff" opacity="0.85"/></svg>';
                                                                $avatar_img_url = 'data:image/svg+xml;base64,' . base64_encode($svg);
                                                                
                                                                if (isset($a['avatar']) && $a['avatar'] && $a['avatar'] != 'default.png') {
                                                                    $avatar_img_url = base_url('assets/img/avatar/' . $a['avatar']);
                                                                }
                                                            ?>
                                                            <img src="<?= $avatar_img_url ?>" alt="Foto Profil">
                                                        </div>
                                                        <div class="details">
                                                            <div class="details-row">
                                                                <div class="label">NIS</div>
                                                                <div>: <span class="value"><?= htmlspecialchars($a['nis']) ?></span></div>
                                                            </div>
                                                            <div class="details-row">
                                                                <div class="label">Nama</div>
                                                                <div>: <span class="value"><?= htmlspecialchars($a['nama']) ?></span></div>
                                                            </div>
                                                            <div class="details-row">
                                                                <div class="label">Kelas</div>
                                                                <div>: <span class="value"><?= htmlspecialchars($a['kelas']) ?></span></div>
                                                            </div>
                                                            <div style="margin-top:8px;">■ Berlaku selama aktif di sekolah</div>
                                                        </div>
                                                    </div>
                                                    <svg fill="currentColor" class="book-decoration" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M19 15.5l-7-3-7 3v2l7-3 7 3v-2z" />
                                                        <path d="M19 11.5l-7-3-7 3v2l7-3 7 3v-2z" />
                                                        <path d="M12 2L3 6l9 4 9-4-9-4z" />
                                                    </svg>
                                                </div>

                                            </div>
                                            <div class="modal-footer bg-light border-0 d-flex justify-content-between">
                                                <a href="<?= base_url('anggota/cetak_profil/' . $a['id']) ?>" target="_blank" class="btn btn-primary fw-bold">
                                                    <i class="bi bi-printer me-1"></i> Cetak Kartu Fisik
                                                </a>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Modal -->

                                <a href="<?= base_url('anggota/edit/' . $a['id']) ?>" class="btn btn-sm btn-warning text-white" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= base_url('anggota/hapus/' . $a['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus anggota ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Escape z-index bounds for Admin Profile modals
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        document.body.appendChild(modal);
    });

    const searchInput = document.getElementById('searchAnggota');
    let timeoutId;

    if(searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => {
                const query = this.value.toLowerCase();
                const rows = document.querySelectorAll('.search-row');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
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
