<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background-color: #e2e8f0; /* Gray back on screen */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        /* Container Kartu Bagaikan KTP Standard (CR80) */
        .id-card {
            width: 85.6mm;
            height: 53.98mm;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 8px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            /* Memotong elemen yang menjorok keluar */
            color: #ffffff;
            border: 1px solid #94a3b8;
        }

        /* Banner Atas */
        .header {
            background-color: rgba(255, 255, 255, 0.15);
            padding: 8px 12px;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .header h3 {
            font-size: 14px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }

        /* Konten Utama KTP */
        .card-content {
            display: flex;
            padding: 12px;
            position: relative;
            z-index: 2; /* Di atas hiasan SVG */
        }

        /* Foto Avatar di Kiri */
        .photo-container {
            width: 25mm;
            height: 30mm;
            border: 2px solid #fff;
            border-radius: 4px;
            overflow: hidden;
            background-color: #cbd5e1;
            flex-shrink: 0;
        }
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Data Diri di Kanan */
        .details {
            margin-left: 12px;
            font-size: 10px;
            line-height: 1.6;
            flex-grow: 1;
            text-shadow: 1px 1px 1px rgba(0,0,0,0.3);
        }
        .details-row {
            display: flex;
            margin-bottom: 4px;
        }
        .label {
            font-weight: bold;
            width: 45px;
            color: #e0e7ff;
        }
        .value {
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Hiasan Tumpukan Buku (Sudut Kanan Bawah) */
        .book-decoration {
            position: absolute;
            bottom: -5px;
            right: -10px;
            width: 45mm;
            opacity: 0.2; /* Menghiasi tipis-tipis di latar */
            z-index: 1;
        }

        /* Aksen Geometris untuk estetika KTP modern */
        .accent-circle {
            position: absolute;
            left: -20px;
            bottom: -40px;
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: 1;
        }

        /* Aturan Print */
        @media print {
            body { 
                background: white; 
                display: block; 
                padding: 10mm;
            }
            .id-card { 
                box-shadow: none; 
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact; 
            }
        }
    </style>
</head>
<body>

    <div class="id-card">
        <!-- Aksen Latar Hitam/Biru Geometris -->
        <div class="accent-circle"></div>

        <!-- Banner Atas -->
        <div class="header">
            <h3>KARTU ANGGOTA PERPUSTAKAAN</h3>
        </div>

        <!-- Tengah: Foto & Data -->
        <div class="card-content">
            <div class="photo-container">
                <?php 
                    $colors = ['#f44336','#e91e63','#9c27b0','#673ab7','#3f51b5','#2196f3','#03a9f4','#00bcd4','#009688','#4caf50','#8bc34a','#ff9800','#ff5722'];
                    $name_val = empty($anggota['nama']) ? 'N' : $anggota['nama'];
                    $char_code = ord(strtoupper($name_val[0]));
                    $bg_color = $colors[$char_code % count($colors)];
                    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="'.$bg_color.'"/><circle cx="100" cy="80" r="38" fill="#ffffff" opacity="0.85"/><path d="M100 130 C40 130 30 190 30 200 L170 200 C170 190 160 130 100 130 Z" fill="#ffffff" opacity="0.85"/></svg>';
                    $avatar_img_url = 'data:image/svg+xml;base64,' . base64_encode($svg);
                    
                    if (isset($anggota['avatar']) && $anggota['avatar'] && $anggota['avatar'] != 'default.png') {
                        $avatar_img_url = base_url('assets/img/avatar/' . $anggota['avatar']);
                    }
                ?>
                <img src="<?= $avatar_img_url ?>" alt="Foto Profil">
            </div>
            
            <div class="details">
                <div class="details-row">
                    <div class="label">NIS</div>
                    <div>: <span class="value"><?= htmlspecialchars($anggota['nis']) ?></span></div>
                </div>
                <div class="details-row">
                    <div class="label">Nama</div>
                    <div>: <span class="value"><?= htmlspecialchars($anggota['nama']) ?></span></div>
                </div>
                <div class="details-row">
                    <div class="label">Kelas</div>
                    <div>: <span class="value"><?= htmlspecialchars($anggota['kelas']) ?></span></div>
                </div>
                
                ■ BERLAKU SELAMA MENJADI SISWA
            </div>
        </div>

        <!-- Hiasan Sudut: Tumpukan Buku Vector SVG -->
        <svg fill="currentColor" class="book-decoration" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <!-- Buku Atas -->
            <path d="M19 15.5l-7-3-7 3v2l7-3 7 3v-2z" />
            <!-- Buku Tengah -->
            <path d="M19 11.5l-7-3-7 3v2l7-3 7 3v-2z" />
            <!-- Buku Utama Tertutup di Atas -->
            <path d="M12 2L3 6l9 4 9-4-9-4z" />
        </svg>

    </div>

    <!-- Script Cetak Otomatis -->
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
