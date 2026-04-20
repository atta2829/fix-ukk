<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</h2>
        <p class="text-muted mb-0">Selamat datang di panel administrasi perpustakaan</p>
    </div>
    <div>
        <span class="badge bg-primary p-2"><i class="bi bi-calendar me-1"></i><?= date('d F Y') ?></span>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <div class="icon">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-content">
                <div class="value"><?= $total_buku ?></div>
                <div class="label">Total Buku</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card success">
            <div class="icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-content">
                <div class="value"><?= $total_anggota ?></div>
                <div class="label">Total Anggota</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card warning">
            <div class="icon">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <div class="stat-content">
                <div class="value"><?= $total_peminjaman ?></div>
                <div class="label">Peminjaman Aktif</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-bar-chart-fill me-2"></i>Statistik Peminjaman
            </div>
            <div class="card-body">
                <canvas id="statistikChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-lightning-charge me-2"></i>Aksi Cepat
            </div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="<?= base_url('buku/tambah') ?>" class="btn btn-primary w-100 text-start">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Buku Baru
                </a>
                <a href="<?= base_url('anggota/tambah') ?>" class="btn btn-success w-100 text-start">
                    <i class="bi bi-person-plus me-2"></i>Tambah Anggota
                </a>
                <a href="<?= base_url('transaksi/tambah') ?>" class="btn btn-warning w-100 text-start">
                    <i class="bi bi-arrow-left-right me-2"></i>Transaksi Baru
                </a>
                <a href="<?= base_url('transaksi') ?>" class="btn btn-info w-100 text-start">
                    <i class="bi bi-list-check me-2"></i>Kelola Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('statistikChart').getContext('2d');
    
    // Gradient fill for line chart
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.5)'); // primary color with opacity
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Total Peminjaman Buku per Bulan',
                data: <?= $grafik_bulan ?>,
                borderColor: '#2563eb',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 4,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
});
</script>

<!-- Recent Transactions -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Transaksi Terbaru</span>
        <a href="<?= base_url('transaksi') ?>" class="btn btn-sm btn-light">Lihat Semua</a>
    </div>
    <div class="card-body">
        <?php if (empty($peminjaman_terbaru)): ?>
            <p class="text-muted text-center py-4">Belum ada transaksi</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($peminjaman_terbaru as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nama']) ?></td>
                            <td><?= htmlspecialchars($p['judul']) ?></td>
                            <td><?= date('d/m/Y', strtotime($p['tanggal_pinjam'])) ?></td>
                            <td>
                                <?php if ($p['status'] == 'dipinjam'): ?>
                                    <span class="badge bg-warning">Dipinjam</span>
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
