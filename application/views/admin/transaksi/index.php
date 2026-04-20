<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-arrow-left-right me-2"></i>Kelola Transaksi</h2>
        <p class="text-muted mb-0">Manajemen transaksi peminjaman buku</p>
    </div>
    <div>
        <button type="button" class="btn btn-secondary me-2" data-bs-toggle="modal" data-bs-target="#cetakModal">
            <i class="bi bi-printer me-2"></i>Cetak Laporan
        </button>
        <a href="<?= base_url('transaksi/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Transaksi Baru
        </a>
    </div>
</div>

<!-- Modal Cetak Laporan -->
<div class="modal fade" id="cetakModal" tabindex="-1" aria-labelledby="cetakModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cetakModalLabel"><i class="bi bi-printer me-2"></i>Cetak Laporan Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('transaksi/cetak') ?>" method="GET" target="_blank">
          <div class="modal-body">
            <div class="alert alert-info py-2 px-3 mb-4 d-flex align-items-center">
                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                <small>Format laporan akan mencakup seluruh data peminjaman buku.</small>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Jenis Laporan</label>
                <select name="filter_type" id="filter_type_index" class="form-select" onchange="toggleCustomDateIndex()">
                    <option value="semua">Semua Rentang Waktu</option>
                    <option value="harian">Harian (Hari Ini)</option>
                    <option value="bulanan">Bulanan (Bulan Ini)</option>
                    <option value="tahunan">Tahunan (Tahun Ini)</option>
                    <option value="custom">Tentukan Rentang Tanggal Secara Manual</option>
                </select>
            </div>
            <div id="custom_date_index" style="display: none;" class="p-4 mt-3 filter-box">
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold text-uppercase"><i class="bi bi-calendar-event me-2"></i>Mulai dari</label>
                    <input type="date" name="start_date" id="start_date_index" class="form-control form-control-lg border-primary shadow-sm" style="border-radius: 10px;">
                </div>
                <div class="mb-2">
                    <label class="form-label text-muted small fw-bold text-uppercase"><i class="bi bi-calendar-event-fill me-2"></i>Sampai dengan</label>
                    <input type="date" name="end_date" id="end_date_index" class="form-control form-control-lg border-primary shadow-sm" style="border-radius: 10px;">
                </div>
            </div>
            
            <script>
                function toggleCustomDateIndex() {
                    const filter = document.getElementById('filter_type_index').value;
                    const customDate = document.getElementById('custom_date_index');
                    if (filter === 'custom') {
                        customDate.style.display = 'block';
                    } else {
                        customDate.style.display = 'none';
                        document.getElementById('start_date_index').value = '';
                        document.getElementById('end_date_index').value = '';
                    }
                }
            </script>
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="bi bi-printer me-2"></i>Cetak Sekarang</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 py-3">
        <h5 class="mb-0 text-dark font-weight-bold">Data Transaksi</h5>
        <div style="width: 100%; max-width: 300px;">
            <div class="input-group input-group-sm shadow-sm" style="border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                <span class="input-group-text bg-white border-0" style="padding-left: 1rem;">
                    <i class="bi bi-search text-primary"></i>
                </span>
                <input type="text" id="searchTransaksi" class="form-control border-0 ps-2" placeholder="Cari transaksi..." style="box-shadow: none;">
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tableTransaksi">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transaksi)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($transaksi as $t): ?>
                        <tr class="search-row">
                            <td><?= $no++ ?></td>
                            <td class="search-target">
                                <strong><?= htmlspecialchars($t['nama']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($t['nis']) ?></small>
                            </td>
                            <td class="search-target">
                                <?= htmlspecialchars($t['judul']) ?><br>
                                <small class="text-muted"><?= htmlspecialchars($t['kode_buku']) ?></small>
                            </td>
                            <td><?= date('d/m/Y', strtotime($t['tanggal_pinjam'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($t['tanggal_kembali'])) ?></td>
                            <td>
                                <?php if ($t['status'] == 'dipinjam'): ?>
                                    <?php if (strtotime($t['tanggal_kembali']) < strtotime(date('Y-m-d'))): ?>
                                        <span class="badge bg-danger">Terlambat</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Dipinjam</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-success">Dikembalikan</span>
                                    <?php if ($t['denda'] > 0): ?>
                                        <br><small class="text-danger">Denda: Rp <?= number_format($t['denda'], 0, ',', '.') ?></small>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($t['status'] == 'dipinjam'): ?>
                                    <a href="<?= base_url('transaksi/konfirmasi/' . $t['id']) ?>" class="btn btn-sm btn-success mb-1" onclick="return confirm('Konfirmasi pengembalian buku?')">
                                        <i class="bi bi-check-circle"></i> Kembalikan
                                    </a>
                                <?php endif; ?>
                                <br>
                                <a href="<?= base_url('transaksi/cetak_struk/' . $t['id']) ?>" target="_blank" class="btn btn-sm btn-secondary mb-1" title="Cetak Struk">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <a href="<?= base_url('transaksi/detail/' . $t['id']) ?>" class="btn btn-sm btn-info mb-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('transaksi/hapus/' . $t['id']) ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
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
    const searchInput = document.getElementById('searchTransaksi');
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
