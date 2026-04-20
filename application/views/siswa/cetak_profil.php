<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .card {
            width: 400px;
            border: 2px solid #000;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #555;
        }
        .content table {
            width: 100%;
            font-size: 16px;
        }
        .content table td {
            padding: 8px 0;
        }
        .content table td:first-child {
            width: 100px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
        @media print {
            body {
                padding: 0;
                background-color: #fff;
            }
            .card {
                box-shadow: none;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="card">
        <div class="header">
            <h2>Kartu Anggota</h2>
            <p>My Perpustakaan</p>
        </div>
        <div class="content">
            <div style="text-align: center; margin-bottom: 20px;">
                <?php 
                $colors = ['#f44336','#e91e63','#9c27b0','#673ab7','#3f51b5','#2196f3','#03a9f4','#00bcd4','#009688','#4caf50','#8bc34a','#ff9800','#ff5722'];
                $name_val = empty($anggota['nama']) ? 'N' : $anggota['nama'];
                $char_code = ord(strtoupper($name_val[0]));
                $bg_color = $colors[$char_code % count($colors)];
                $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="'.$bg_color.'"/><circle cx="100" cy="80" r="38" fill="#ffffff" opacity="0.85"/><path d="M100 130 C40 130 30 190 30 200 L170 200 C170 190 160 130 100 130 Z" fill="#ffffff" opacity="0.85"/></svg>';
                $avatar_url = 'data:image/svg+xml;base64,' . base64_encode($svg);
                
                if (isset($anggota['avatar']) && $anggota['avatar'] && $anggota['avatar'] != 'default.png') {
                    $avatar_url = base_url('assets/img/avatar/' . $anggota['avatar']);
                }
                ?>
                <img src="<?= $avatar_url ?>" alt="Pas Foto" style="width: 100px; height: 120px; border: 1px solid #ccc; margin: 0 auto; object-fit: cover; background-color: #f9f9f9;">
            </div>
            <table>
                <tr>
                    <td>NIS</td>
                    <td>: <?= htmlspecialchars($anggota['nis']) ?></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td>: <?= htmlspecialchars($anggota['nama']) ?></td>
                </tr>
                <tr>
                    <td>Kelas</td>
                    <td>: <?= htmlspecialchars($anggota['kelas']) ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <?= htmlspecialchars($anggota['alamat'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Telepon</td>
                    <td>: <?= htmlspecialchars($anggota['telepon'] ?? '-') ?></td>
                </tr>
            </table>
        </div>
        <div class="footer">
            Kartu ini harap dibawa setiap kali meminjam buku.<br>
            Dicetak pada: <?= date('d/m/Y') ?>
        </div>
    </div>
</body>
</html>
