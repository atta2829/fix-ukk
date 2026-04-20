<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-book me-2"></i>Kelola Data Buku</h2>
        <p class="text-muted mb-0">Manajemen data buku perpustakaan</p>
    </div>
    <a href="<?= base_url('buku/tambah') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Buku
    </a>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 font-weight-bold">Daftar Buku</h5>
        <div style="width: 100%; max-width: 300px;">
            <div class="input-group input-group-sm shadow-sm" style="border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                <span class="input-group-text bg-white border-0" style="padding-left: 1rem;">
                    <i class="bi bi-search text-primary"></i>
                </span>
                <input type="text" id="searchBuku" class="form-control border-0 ps-2" placeholder="Cari judul, pengarang, kode..." style="box-shadow: none;">
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tableBuku">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($buku)): ?>
                        <tr id="emptyBuku">
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data buku</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($buku as $b): ?>
                        <tr class="search-row">
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if (!empty($b['gambar'])): ?>
                                    <img src="<?= base_url('assets/img/buku/' . $b['gambar']) ?>" alt="Cover" style="width: 40px; height: 50px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <img src="<?= base_url('assets/img/buku/default.png') ?>" alt="Cover" style="width: 40px; height: 50px; object-fit: cover; border-radius: 4px;">
                                <?php endif; ?>
                            </td>
                            <td class="search-target"><span class="badge bg-primary"><?= htmlspecialchars($b['kode_buku']) ?></span></td>
                            <td class="search-target"><?= htmlspecialchars($b['judul']) ?></td>
                            <td class="search-target"><?= htmlspecialchars($b['pengarang']) ?></td>
                            <td class="search-target"><?= htmlspecialchars($b['kategori'] ?: '-') ?></td>
                            <td>
                                <?php if ($b['stok'] > 0): ?>
                                    <span class="badge bg-success"><?= $b['stok'] ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('buku/toggle_popular/' . $b['id']) ?>" class="btn btn-sm <?= $b['is_popular'] ? 'btn-success' : 'btn-secondary' ?>" title="Tandai Populer">
                                    <i class="bi bi-star-fill"></i>
                                </a>
                                <a href="<?= base_url('buku/edit/' . $b['id']) ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= base_url('buku/hapus/' . $b['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus buku ini?')">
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
    const searchInput = document.getElementById('searchBuku');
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
