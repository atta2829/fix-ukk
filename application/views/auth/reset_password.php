<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - My Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .card-auth {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .btn-auth {
            border-radius: 20px;
            background-color: #2563eb;
            color: #fff;
            padding: 10px 30px;
            font-weight: bold;
            border: none;
            margin-top: 15px;
            transition: 0.3s;
        }
        .btn-auth:hover { background-color: #1d4ed8; }
    </style>
</head>
<body>
    <div class="card-auth">
        <h2 class="mb-3">Reset Password</h2>
        <p class="text-muted small mb-4">Masukkan password baru untuk akun Anda (<?= $this->session->userdata('reset_email') ?>).</p>

        <form action="<?= base_url('auth/change_password') ?>" method="post">
            <input type="password" name="password" class="form-control mb-3" placeholder="Password Baru" required>
            <?= form_error('password', '<div class="text-danger small text-start mb-2 mt-[-10px]">', '</div>') ?>
            
            <input type="password" name="password_confirm" class="form-control mb-3" placeholder="Konfirmasi Password Baru" required>
            <?= form_error('password_confirm', '<div class="text-danger small text-start mb-2 mt-[-10px]">', '</div>') ?>
            
            <button type="submit" class="btn-auth w-100 mb-3">Simpan Password</button>
        </form>
    </div>
</body>
</html>
