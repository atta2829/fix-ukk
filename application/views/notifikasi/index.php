<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-bell me-2"></i>Semua Notifikasi</h2>
        <p class="text-muted mb-0">Pusat pemberitahuan sistem dan pesan peringatan.</p>
    </div>
    <?php if(!empty($notifikasi)): ?>
    <a href="<?= base_url('notifikasi/bersihkan') ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus semua notifikasi?')">
        <i class="bi bi-trash me-1"></i>Bersihkan Notifikasi
    </a>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
    <div class="card-body p-0">
        <?php if (empty($notifikasi)): ?>
            <div class="p-5 text-center">
                <i class="bi bi-info-circle text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 class="text-muted">Belum ada notifikasi</h5>
                <p class="text-muted mb-0">Semua notifikasi dari sistem akan muncul di sini.</p>
            </div>
        <?php else: ?>
            <div class="list-group list-group-flush">
                <?php foreach ($notifikasi as $n): ?>
                    <?php 
                        $is_admin = $this->session->userdata('role') == 'admin';
                        $has_trx = !empty($n['transaksi_detail']);
                    ?>
                    <div class="list-group-item p-4 border-bottom <?= ($has_trx) ? 'notif-clickable' : '' ?>"
                        <?= ($has_trx) ? "style='cursor:pointer;' data-bs-toggle='modal' data-bs-target='#notifModal' data-id='{$n['transaksi_detail']['id']}' data-title='" . htmlspecialchars($n['title']) . "' data-nama='" . htmlspecialchars($n['transaksi_detail']['nama']) . "' data-buku='" . htmlspecialchars($n['transaksi_detail']['judul']) . "' data-tgl='" . date('d/m/Y', strtotime($n['transaksi_detail']['tanggal_pinjam'])) . "' data-batas='" . date('d/m/Y', strtotime($n['transaksi_detail']['tanggal_kembali'])) . "'" : '' ?>>
                        
                        <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                            <h6 class="mb-0 fw-bold <?= !$n['is_read'] ? 'text-primary' : 'text-dark' ?>">
                                <i class="bi <?= $n['role'] == 'admin' ? 'bi-shield-lock' : 'bi-person' ?> me-2"></i>
                                <?= htmlspecialchars($n['title']) ?>
                            </h6>
                            <small class="text-muted"><i class="bi bi-clock me-1"></i> <?= date('d M Y H:i', strtotime($n['created_at'])) ?></small>
                        </div>
                        <p class="mb-1 text-muted mt-2 ps-4" style="font-size: 0.95rem; line-height: 1.5;">
                            <?= htmlspecialchars($n['message']) ?>
                        </p>
                        <?php if($has_trx): ?>
                            <div class="ps-4 mt-2">
                                <span class="badge bg-light text-primary border"><i class="bi bi-hand-index-thumb me-1"></i>Klik untuk detail transaksi</span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Detail Transaksi -->
<div class="modal fade" id="notifModal" tabindex="-1" aria-labelledby="notifModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="notifModalLabel"><i class="bi bi-info-circle me-2"></i>Detail Peminjaman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <p id="notifModalText" class="mb-4">
              Siswa <strong><span id="modalSiswaNama"></span></strong> telah meminjam buku <strong>"<span id="modalBukuJudul"></span>"</strong> pada tanggal <strong><span id="modalTglPinjam"></span></strong> dengan batas pengembalian pada tanggal <strong><span id="modalBatasKembali"></span></strong>.
          </p>
      </div>
      <div class="modal-footer d-flex justify-content-between">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
          <a href="#" id="modalCetakBtn" target="_blank" class="btn btn-primary"><i class="bi bi-printer me-2"></i>Cetak Struk</a>
      </div>
    </div>
  </div>
</div>

<style>
    .notif-clickable:hover {
        background-color: #f8fafc;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var notifModal = document.getElementById('notifModal');
    if(notifModal) {
        notifModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var title = button.getAttribute('data-title');
            var nama = button.getAttribute('data-nama');
            var buku = button.getAttribute('data-buku');
            var tgl = button.getAttribute('data-tgl');
            var batas = button.getAttribute('data-batas');
            
            var titleUpper = title.toUpperCase();
            var isReturn = (titleUpper.indexOf('KEMBALI') !== -1);
            var roleIsAdmin = <?= $this->session->userdata('role') == 'admin' ? 'true' : 'false' ?>;

            var modalText = "Siswa <strong>" + nama + "</strong> telah meminjam buku <strong>\"" + buku + "\"</strong> pada tanggal <strong>" + tgl + "</strong> dengan batas pengembalian pada tanggal <strong>" + batas + "</strong>.";
            
            if (isReturn) {
                 modalText = "Buku <strong>\"" + buku + "\"</strong> yang dipinjam oleh <strong>" + nama + "</strong> telah dikembalikan (Tgl Pinjam: " + tgl + ", Batas: " + batas + ").";
                 document.getElementById('notifModalLabel').innerHTML = '<i class="bi bi-info-circle me-2"></i>Detail Pengembalian';
            } else {
                 document.getElementById('notifModalLabel').innerHTML = '<i class="bi bi-info-circle me-2"></i>Detail Peminjaman';
            }

            document.getElementById('notifModalText').innerHTML = modalText;
            
            var cetakBtn = document.getElementById('modalCetakBtn');
            cetakBtn.href = "<?= base_url('transaksi/cetak_struk/') ?>" + id;

            // Sembunyikan tombol cetak jika ini bukan admin, atau jika ini notif pengembalian
            if (!roleIsAdmin || isReturn) {
                cetakBtn.style.display = 'none';
            } else {
                cetakBtn.style.display = 'inline-flex';
            }
        });
    }
});
</script>
