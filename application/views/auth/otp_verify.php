<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - My Perpustakaan</title>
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
        .otp-input {
            letter-spacing: 0.5em;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="card-auth">
        <h2 class="mb-3">Verifikasi OTP</h2>
        <p class="text-muted small mb-4">Kami telah mengirimkan 6 digit kode OTP ke email <strong><?= $email ?? '' ?></strong>. Silakan periksa kotak masuk atau folder spam Anda.</p>
        
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success p-2 small"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger p-2 small"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('auth/otp_verify') ?>" method="post">
            <input type="text" name="otp" class="form-control mb-3 otp-input" placeholder="000000" maxlength="6" value="<?= set_value('otp') ?>" required autocomplete="off">
            <?= form_error('otp', '<div class="text-danger small text-start mb-2 mt-[-10px]">', '</div>') ?>
            
            <button type="submit" class="btn-auth w-100 mb-3">Verifikasi</button>
        </form>
        <a href="<?= base_url('auth') ?>" class="text-decoration-none small text-primary fw-bold">Kembali ke Login</a>
    </div>
</body>
</html>
