<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-person-gear me-2"></i><?= ($role == 'siswa') ? 'Profil Pengguna' : 'Curator Profile' ?></h2>
        <p class="text-muted mb-0">Manajemen akses dan personalisasi akun Anda</p>
    </div>
</div>

<form action="<?= base_url('settings/update') ?>" method="POST" enctype="multipart/form-data">
    <div class="row">
        <!-- Kolom Kiri: Avatar & Info Dasar -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-person-bounding-box me-2"></i>Foto Avatar
                </div>
                <div class="card-body text-center d-flex flex-column align-items-center justify-content-center">
                    <?php 
                        $preview_name = isset($user_data['nama']) ? $user_data['nama'] : $username;
                        $colors = ['#f44336','#e91e63','#9c27b0','#673ab7','#3f51b5','#2196f3','#03a9f4','#00bcd4','#009688','#4caf50','#8bc34a','#ff9800','#ff5722'];
                        $name_val = empty($preview_name) ? 'P' : $preview_name;
                        $char_code = ord(strtoupper($name_val[0]));
                        $bg_color = $colors[$char_code % count($colors)];
                        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="'.$bg_color.'"/><circle cx="100" cy="80" r="38" fill="#ffffff" opacity="0.85"/><path d="M100 130 C40 130 30 190 30 200 L170 200 C170 190 160 130 100 130 Z" fill="#ffffff" opacity="0.85"/></svg>';
                        $preview_avatar_url = 'data:image/svg+xml;base64,' . base64_encode($svg);
                        
                        if (!empty($user_data['avatar']) && $user_data['avatar'] != 'default.png') {
                            $preview_avatar_url = base_url('assets/img/avatar/' . $user_data['avatar']);
                        }
                    ?>
                    <div id="avatarPreviewContainer" style="width: 150px; height: 150px; border-radius: 50%; background-image: url('<?= $preview_avatar_url ?>'); background-size: cover; background-position: center; border: 4px solid var(--border-color); box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-bottom: 20px;"></div>
                    
                    <button type="button" class="btn btn-outline-danger btn-sm mb-2" id="btnUseDefaultAvatar" style="width: 155px;">    <i class="bi bi-x-circle me-1"></i>Gunakan Default</button>
                    <label for="avatarUpload" class="btn btn-outline-primary btn-sm mb-2" style="width: 155px; cursor: pointer;">
                        <i class="bi bi-upload me-2"></i>Unggah Foto Baru
                    </label>
                    <input type="file" id="avatarUpload" name="avatar" class="d-none" accept="image/png, image/jpeg">
                    <input type="hidden" name="delete_avatar" id="deleteAvatarInput" value="0">
                    <input type="hidden" name="custom_svg" id="customSvgInput" value="">
                    <small class="text-muted">Rekomendasi: 800x800px. JPG/PNG.</small>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Profil -->
        <div class="col-md-8 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-card-text me-2"></i>Data Personal
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase fw-bold">Nama / Display Name</label>
                        <input type="text" class="form-control" name="nama" value="<?= isset($user_data['nama']) ? htmlspecialchars($user_data['nama']) : $username ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase fw-bold">Bio</label>
                        <textarea class="form-control" name="bio" rows="2" placeholder="Tuliskan sesuatu tentang Anda..."><?= isset($user_data['bio']) ? htmlspecialchars($user_data['bio']) : 'Kolektor edisi pertama dan jurnal literatur yang terlupakan.' ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small text-uppercase fw-bold">No. Telepon</label>
                            <input type="text" class="form-control" name="telepon" value="<?= isset($user_data['telepon']) ? htmlspecialchars($user_data['telepon']) : '' ?>" placeholder="Contoh: 08123456789">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small text-uppercase fw-bold">Alamat Gmail</label>
                            <?php 
                                $user_email = '';
                                if($role == 'siswa') {
                                    $u = $this->db->get_where('users', ['id_anggota' => $this->session->userdata('id_anggota')])->row_array();
                                    $user_email = isset($u['email']) ? $u['email'] : '';
                                } else {
                                    $user_email = isset($user_data['email']) ? $user_data['email'] : '';
                                }
                            ?>
                            <input type="email" name="email" class="form-control" placeholder="user@gmail.com" value="<?= htmlspecialchars($user_email) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase fw-bold">Alamat Lengkap</label>
                        <textarea class="form-control" name="alamat" rows="2" placeholder="Alamat domisili saat ini..."><?= isset($user_data['alamat']) ? htmlspecialchars($user_data['alamat']) : '' ?></textarea>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase fw-bold text-danger"><i class="bi bi-shield-lock me-1"></i>Ganti Password</label>
                        <input type="password" name="password" class="form-control shadow-sm" placeholder="Isi kata sandi baru jika ingin mengubah, biarkan kosong jika tidak.">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Kolom Tengah: Tampilan -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-moon-stars me-2"></i>Preferensi Tampilan
                </div>
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1 text-dark fw-bold">Mode Gelap (Dark Mode)</h6>
                        <small class="text-muted">Ubah tampilan keseluruhan aplikasi menjadi mode gelap dengan sentuhan Cyber-Neon.</small>
                    </div>
                    <div class="form-check form-switch" style="transform: scale(1.3);">
                        <input class="form-check-input" type="checkbox" role="switch" id="darkModeSwitch">
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-end gap-2 p-3">
                    <button type="reset" class="btn btn-light"><i class="bi bi-arrow-counterclockwise me-2"></i>Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal Pilih Warna Default -->
<div class="modal fade" id="colorPickerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
      <div class="modal-header border-bottom-0 pb-0">
        <h6 class="modal-title fw-bold">Pilih Warna Favoritmu</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center pt-3 pb-4">
        <div id="colorSwatches" class="d-flex flex-wrap justify-content-center gap-2">
            <!-- Diisi Javascript -->
        </div>
      </div>
    </div>
  </div>
</div>

<script>
    // Preview image avatar
    document.getElementById('avatarUpload').addEventListener('change', function(e) {
        if(e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreviewContainer').style.backgroundImage = `url(${e.target.result})`;
                document.getElementById('deleteAvatarInput').value = '0';
                document.getElementById('customSvgInput').value = '';
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    // Color Picker Logic
    let colorModal;
    if (document.getElementById('btnUseDefaultAvatar')) {
        document.getElementById('btnUseDefaultAvatar').addEventListener('click', function() {
            if(!colorModal) colorModal = new bootstrap.Modal(document.getElementById('colorPickerModal'));
            
            const colors = ['#f44336','#e91e63','#9c27b0','#673ab7','#3f51b5','#2196f3','#03a9f4','#00bcd4','#009688','#4caf50','#8bc34a','#ff9800','#ff5722','#795548','#607d8b','#0f172a'];
            const container = document.getElementById('colorSwatches');
            container.innerHTML = '';
            
            colors.forEach(color => {
                let btn = document.createElement('div');
                btn.style.width = '45px';
                btn.style.height = '45px';
                btn.style.borderRadius = '50%';
                btn.style.backgroundColor = color;
                btn.style.cursor = 'pointer';
                btn.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
                btn.style.transition = 'transform 0.2s';
                
                btn.onmouseover = () => btn.style.transform = 'scale(1.1)';
                btn.onmouseout = () => btn.style.transform = 'scale(1)';
                
                btn.onclick = () => {
                    let svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="${color}"/><circle cx="100" cy="80" r="38" fill="#ffffff" opacity="0.85"/><path d="M100 130 C40 130 30 190 30 200 L170 200 C170 190 160 130 100 130 Z" fill="#ffffff" opacity="0.85"/></svg>`;
                    document.getElementById('customSvgInput').value = svg;
                    document.getElementById('avatarPreviewContainer').style.backgroundImage = `url(data:image/svg+xml;base64,${btoa(svg)})`;
                    document.getElementById('deleteAvatarInput').value = '1';
                    document.getElementById('avatarUpload').value = '';
                    colorModal.hide();
                };
                container.appendChild(btn);
            });
            
            colorModal.show();
        });
    }

    // Dark Mode Toggle Logic
    const toggleSwitch = document.getElementById('darkModeSwitch');
    <?php $themeKeyStr = ($role == 'admin') ? 'theme_admin' : 'theme_user'; ?>
    const scopedThemeKey = '<?= $themeKeyStr ?>';
    
    if (localStorage.getItem(scopedThemeKey) === 'dark') {
        toggleSwitch.checked = true;
    }

    toggleSwitch.addEventListener('change', function(e) {
        if (e.target.checked) {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem(scopedThemeKey, 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
            localStorage.setItem(scopedThemeKey, 'light');
        }
    });
</script>
