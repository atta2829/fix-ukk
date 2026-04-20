<style>
    /* Override flex wrapper untuk formasi Top Nav */
    .wrapper { display: block !important; }
    .main-content { margin-left: auto !important; margin-right: auto !important; width: 100% !important; max-width: 1400px; padding: 40px 20px !important; }
    
    [data-theme="dark"] .top-navbar { background-color: #1e293b !important; border-color: var(--border-color) !important; }
    [data-theme="dark"] .navbar-brand h4 { color: #f8fafc !important; }
    [data-theme="dark"] .nav-link-top { color: #94a3b8 !important; }
    [data-theme="dark"] .nav-link-top:hover { color: #f8fafc !important; background: rgba(255,255,255,0.05); }
    [data-theme="dark"] .nav-link-top.active { background: rgba(16, 185, 129, 0.1) !important; color: #10b981 !important; }
    
    .nav-link-top {
        color: #475569;
        font-weight: 600;
        padding: 10px 18px !important;
        border-radius: 10px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .nav-link-top:hover { background: #f1f5f9; color: #0f172a; }
    .nav-link-top.active { background: #ecfdf5; color: var(--success-color); }
</style>

<div class="wrapper">
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg border-bottom shadow-sm top-navbar" style="background: #ffffff; position: sticky; top: 0; z-index: 1040; padding: 12px 24px;">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center border-end pe-4 me-3" href="<?= base_url('siswa') ?>">
                <div style="background: var(--success-color); width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                    <i class="bi bi-book-half" style="font-size: 18px; color: white;"></i>
                </div>
                <div>
                    <h4 style="color: #0f172a; font-weight: 700; font-size: 1.1rem; margin: 0; letter-spacing: -0.01em;">Perpustakaan</h4>
                    <p style="color: #64748b; font-size: 0.7rem; margin: 0; font-weight: 500;">Digital Library</p>
                </div>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#topNavbarNav" style="box-shadow: none;">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav Links -->
            <div class="collapse navbar-collapse" id="topNavbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-top <?= ($this->uri->segment(1) == 'siswa' && $this->uri->segment(2) == '') ? 'active' : '' ?>" href="<?= base_url('siswa') ?>">
                            <i class="bi bi-grid-1x2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-top <?= $this->uri->segment(1) == 'peminjaman' && $this->uri->segment(2) != 'riwayat' ? 'active' : '' ?>" href="<?= base_url('peminjaman') ?>">
                            <i class="bi bi-journal-text"></i> Katalog Pinjam
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-top <?= ($this->uri->segment(1) == 'siswa' && $this->uri->segment(2) == 'favorit') ? 'active' : '' ?>" href="<?= base_url('siswa/favorit') ?>">
                            <i class="bi bi-heart"></i> Favorit Ku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-top <?= $this->uri->segment(2) == 'riwayat' ? 'active' : '' ?>" href="<?= base_url('peminjaman/riwayat') ?>">
                            <i class="bi bi-clock-history"></i> Riwayat Transaksi
                        </a>
                    </li>
                </ul>

                <!-- Topbar Actions (Right Side) -->
                <div class="d-flex align-items-center gap-3">
                    <?php
                        $siswa_role_val = 'siswa';
                        $siswa_id_val = $this->session->userdata('id_anggota');
                        $this->db->order_by('created_at', 'DESC');
                        $this->db->where('role', $siswa_role_val);
                        $this->db->where('user_id', $siswa_id_val);
                        $notif_siswa = $this->db->get('notifikasi')->result_array();
                        $notif_siswa_unread = 0;
                        foreach($notif_siswa as $n) { if(!$n['is_read']) $notif_siswa_unread++; }
                    ?>
                    
                    <!-- Notification Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-light position-relative shadow-sm" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 50%; width: 42px; height: 42px; padding: 0; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-bell-fill text-primary" style="font-size: 1.2rem;"></i>
                            <?php if($notif_siswa_unread > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle p-2 bg-danger border border-light rounded-circle" style="animation: pulse 2s infinite;">
                                <span class="visually-hidden">New alerts</span>
                            </span>
                            <style>@keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(220,53,69, 0.7); } 70% { box-shadow: 0 0 0 6px rgba(220,53,69, 0); } 100% { box-shadow: 0 0 0 0 rgba(220,53,69, 0); } }</style>
                            <?php endif; ?>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="notificationDropdown" style="width: 320px; border-radius: 12px; margin-top: 15px;">
                            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 font-weight-bold">Notifikasi Baru</h6>
                                <?php if($notif_siswa_unread > 0): ?>
                                    <span class="badge bg-danger rounded-pill"><?= $notif_siswa_unread ?> Unread</span>
                                <?php endif; ?>
                            </div>
                            <div class="p-0" style="max-height: 300px; overflow-y: auto;">
                                <?php if(empty($notif_siswa)): ?>
                                    <div class="p-4 text-center">
                                        <p class="mb-0 text-muted small">Belum ada notifikasi.</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach(array_slice($notif_siswa, 0, 5) as $n): ?>
                                        <a href="#" class="dropdown-item p-3 border-bottom d-flex flex-column <?= !$n['is_read'] ? 'bg-light' : '' ?>" style="white-space: normal;">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <strong class="small text-dark"><?= htmlspecialchars($n['title']) ?></strong>
                                                <small class="text-muted" style="font-size: 0.65rem;"><?= date('d M', strtotime($n['created_at'])) ?></small>
                                            </div>
                                            <span class="small text-muted"><?= htmlspecialchars($n['message']) ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <?php if(!empty($notif_siswa)): ?>
                            <a href="<?= base_url('notifikasi') ?>" class="dropdown-item text-center text-primary pt-3 pb-2 border-top fw-bold" style="font-size: 0.8rem;">
                                Lihat Semua Notifikasi <i class="bi bi-arrow-right"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div style="height: 30px; width: 1px; background-color: var(--border-color); margin: 0 5px;"></div>

                    <!-- User Profile Dropdown -->
                    <?php 
                        $siswa_id_val = $this->session->userdata('id_anggota');
                        $siswa_name_val = $this->session->userdata('username') ?: 'Siswa';
                        $colors = ['#f44336','#e91e63','#9c27b0','#673ab7','#3f51b5','#2196f3','#03a9f4','#00bcd4','#009688','#4caf50','#8bc34a','#ff9800','#ff5722'];
                        $char_code = ord(empty($siswa_name_val) ? 'S' : strtoupper($siswa_name_val[0]));
                        $bg_color = $colors[$char_code % count($colors)];
                        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="'.$bg_color.'"/><circle cx="100" cy="80" r="38" fill="#ffffff" opacity="0.85"/><path d="M100 130 C40 130 30 190 30 200 L170 200 C170 190 160 130 100 130 Z" fill="#ffffff" opacity="0.85"/></svg>';
                        $siswa_avatar_url = 'data:image/svg+xml;base64,' . base64_encode($svg);
                        
                        if ($siswa_id_val) {
                            $siswa_data = $this->db->get_where('anggota', ['id' => $siswa_id_val])->row_array();
                            if ($siswa_data && !empty($siswa_data['avatar']) && $siswa_data['avatar'] != 'default.png') {
                                $siswa_avatar_url = base_url('assets/img/avatar/'.$siswa_data['avatar']);
                            }
                        }
                    ?>
                    <div class="dropdown">
                        <button class="btn btn-light d-flex align-items-center gap-2 border-0 bg-transparent" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 4px 8px; border-radius: 30px;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background-image: url('<?= $siswa_avatar_url ?>'); background-size: cover; background-position: center; border: 2px solid var(--success-color);"></div>
                            <span class="fw-bold text-dark d-none d-sm-inline" style="font-size: 0.9rem;"><?= $this->session->userdata('username') ?></span>
                            <i class="bi bi-chevron-down text-muted" style="font-size: 0.7rem;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius: 12px; margin-top: 15px; min-width: 200px;">
                            <li class="px-3 py-2 border-bottom mb-1">
                                <span class="d-block text-dark fw-bold"><?= $this->session->userdata('username') ?></span>
                                <span class="badge bg-success mt-1">Siswa Anggota</span>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?= base_url('settings') ?>"><i class="bi bi-person text-muted"></i> Profil Siswa</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger fw-bold" href="<?= site_url('auth/logout') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Formatted For Top Nav Layout -->
    <div class="main-content">
        
        <!-- Alerts System -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
