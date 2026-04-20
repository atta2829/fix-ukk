<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi</h2>
        <p class="text-muted mb-0">Daftar buku yang telah dikembalikan</p>
    </div>
    <div>
        <button type="button" class="btn btn-secondary me-2" data-bs-toggle="modal" data-bs-target="#cetakModal">
            <i class="bi bi-printer me-2"></i>Cetak Laporan
        </button>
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
            <p class="text-muted small mb-4">Pilih jenis laporan yang ingin dicetak.</p>
            <div class="mb-3">
                <label class="form-label">Jenis Laporan</label>
                <select name="filter_type" id="filter_type" class="form-select" onchange="toggleCustomDate()">
                    <option value="semua">Semua Data</option>
                    <option value="harian">Harian (Hari Ini)</option>
                    <option value="bulanan">Bulanan (Bulan Ini)</option>
                    <option value="tahunan">Tahunan (Tahun Ini)</option>
                    <option value="custom">Pilih Rentang Tanggal</option>
                </select>
            </div>
            <div id="custom_date" style="display: none;" class="p-4 mt-3 filter-box">
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold text-uppercase"><i class="bi bi-calendar-event me-2"></i>Mulai dari</label>
                    <input type="date" name="start_date" id="start_date" class="form-control form-control-lg border-primary shadow-sm" style="border-radius: 10px;">
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold text-uppercase"><i class="bi bi-calendar-event-fill me-2"></i>Sampai dengan</label>
                    <input type="date" name="end_date" id="end_date" class="form-control form-control-lg border-primary shadow-sm" style="border-radius: 10px;">
                </div>
            </div>
            
            <script>
                function toggleCustomDate() {
                    const filter = document.getElementById('filter_type').value;
                    const customDate = document.getElementById('custom_date');
                    if (filter === 'custom') {
                        customDate.style.display = 'block';
                    } else {
                        customDate.style.display = 'none';
                        document.getElementById('start_date').value = '';
                        document.getElementById('end_date').value = '';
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
        <h5 class="mb-0 text-dark font-weight-bold">Data Riwayat</h5>
        <div style="width: 100%; max-width: 300px;">
            <div class="input-group input-group-sm shadow-sm" style="border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                <span class="input-group-text bg-white border-0" style="padding-left: 1rem;">
                    <i class="bi bi-search text-primary"></i>
                </span>
                <input type="text" id="searchTransaksi" class="form-control border-0 ps-2" placeholder="Cari riwayat..." style="box-shadow: none;">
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
                        <th>Tgl Kembali / Dikembalikan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transaksi)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat transaksi</td>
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
                            <td>
                                Batas: <?= date('d/m/Y', strtotime($t['tanggal_kembali'])) ?><br>
                                <?php if($t['tanggal_dikembalikan']): ?>
                                    <small class="text-success"><i class="bi bi-check-circle me-1"></i><?= date('d/m/Y', strtotime($t['tanggal_dikembalikan'])) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-success">Dikembalikan</span>
                                <?php if ($t['denda'] > 0): ?>
                                    <br><small class="text-danger">Denda: Rp <?= number_format($t['denda'], 0, ',', '.') ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('transaksi/cetak_struk/' . $t['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Transaksi">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <a href="<?= base_url('transaksi/detail/' . $t['id']) ?>" class="btn btn-sm btn-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('transaksi/hapus/' . $t['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus riwayat ini?')" title="Hapus">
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
