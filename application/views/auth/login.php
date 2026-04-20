<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Perpustakaan - Autentikasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --bg-grad-1: #1e3a8a;
            --bg-grad-2: #3b82f6;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--bg-grad-1) 0%, var(--bg-grad-2) 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            overflow: hidden; 
        }

        /* Overlay blur menutupi seluruh background (rasi bintang dsb) di belakang Card */
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 1; 
        }

        h1 {
            font-weight: bold;
            margin: 0;
            font-size: 28px;
            color: #333;
        }

        p {
            font-size: 14px;
            font-weight: 500;
            line-height: 20px;
            letter-spacing: 0.5px;
            margin: 20px 0 30px;
        }

        a {
            color: #333;
            font-size: 14px;
            text-decoration: none;
            margin: 15px 0;
            font-weight: 500;
        }

        button.btn-auth {
            border-radius: 20px;
            border: 1px solid var(--primary-color);
            background-color: var(--primary-color);
            color: #FFFFFF;
            font-size: 12px;
            font-weight: bold;
            padding: 12px 45px;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: transform 80ms ease-in;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(37,99,235,0.2);
        }

        button.btn-auth:active {
            transform: scale(0.95);
        }

        button.btn-auth:focus {
            outline: none;
        }

        button.btn-auth.ghost {
            background-color: transparent;
            border-color: #FFFFFF;
        }

        form {
            background-color: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 50px;
            height: 100%;
            text-align: center;
        }

        form h1 {
            color: #333333;
            text-shadow: none;
        }

        form a {
            color: var(--primary-color);
            text-shadow: none;
        }
        
        form a:hover {
            color: var(--primary-hover);
        }
        
        .overlay-panel h1 {
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        input {
            background-color: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(5px);
            color: #333;
            padding: 12px 15px;
            margin: 8px 0;
            width: 100%;
            border-radius: 8px;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        input:focus {
            background-color: #ffffff;
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .validation-error {
            color: #fca5a5;
            font-weight: 600;
            font-size: 12px;
            text-align: left;
            width: 100%;
            margin-top: -5px;
            margin-bottom: 5px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        }

        .container {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5), 
                    0 10px 20px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            width: 900px;
            max-width: 95%;
            min-height: 550px;
            z-index: 10;
        }

        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        .sign-in-container {
            left: 0;
            width: 50%;
            z-index: 2;
            opacity: 1;
            transition: all 0.6s ease-in-out;
        }

        .container.right-panel-active .sign-in-container {
            transform: translateX(100%);
            opacity: 0;
            z-index: 1;
        }

        .sign-up-container {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
        }

        .container.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
            animation: show 0.6s;
        }

        @keyframes show {
            0%, 49.99% {
                opacity: 0;
                z-index: 1;
            }
            
            50%, 100% {
                opacity: 1;
                z-index: 5;
            }
        }

        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }

        .container.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }

        .overlay {
            background: var(--primary-color);
            background: linear-gradient(to right, var(--bg-grad-1), var(--bg-grad-2));
            background-repeat: no-repeat;
            background-size: cover;
            background-position: 0 0;
            color: #FFFFFF;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .container.right-panel-active .overlay {
            transform: translateX(50%);
        }

        .overlay-panel {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 40px;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .overlay-left {
            transform: translateX(-20%);
        }

        .container.right-panel-active .overlay-left {
            transform: translateX(0);
        }

        .overlay-right {
            right: 0;
            transform: translateX(0);
        }

        .container.right-panel-active .overlay-right {
            transform: translateX(20%);
        }
        
        @media (max-width: 768px) {
            .container {
                min-height: 650px;
                border-radius: 12px;
                display: flex;
                flex-direction: column;
            }
            .form-container {
                width: 100% !important;
                left: 0 !important;
                height: auto;
                position: relative;
                transition: opacity 0.3s ease;
            }
            .sign-in-container {
                opacity: 1;
                z-index: 5;
            }
            .sign-up-container {
                display: none;
                opacity: 0;
            }
            .container.right-panel-active .sign-in-container {
                transform: none;
                display: none;
                opacity: 0;
            }
            .container.right-panel-active .sign-up-container {
                transform: none;
                display: block;
                animation: none;
                opacity: 1;
                z-index: 5;
            }
            .overlay-container {
                display: none; /* Hide overlay sliding effect on mobile, use simple toggle below */
            }
            form {
                padding: 40px 30px;
            }
            
            /* Add simple toggle buttons for mobile inside forms */
            .mobile-toggle {
                display: block;
                margin-top: 15px;
                background: rgba(255,255,255,0.2);
                border: 1px solid rgba(255,255,255,0.4);
                color: #fff;
                padding: 8px 20px;
                border-radius: 20px;
                font-weight: bold;
                font-size: 11px;
                cursor: pointer;
            }
        }
        @media (min-width: 769px) {
            .mobile-toggle {
                display: none;
            }
        }
        
        .world-book {
            width: 140px;
            height: 140px;
            margin-bottom: 5px;
        }
        
        .anim-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .anim-pulse {
            animation: pulseGlow 2s infinite alternate;
        }

        .anim-spin {
            animation: spinGlobe 10s linear infinite;
            transform-origin: center;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }

        @keyframes pulseGlow {
            0% { filter: drop-shadow(0 0 5px rgba(255,255,255,0.4)); transform: scale(1); }
            100% { filter: drop-shadow(0 0 15px rgba(255,255,255,0.8)); transform: scale(1.02); }
        }

        @keyframes spinGlobe {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .twinkle1 { animation: twinkle 1s infinite alternate; }
        .twinkle2 { animation: twinkle 1.5s infinite alternate; }
        .twinkle3 { animation: twinkle 2s infinite alternate; }

        @keyframes twinkle {
            0% { opacity: 0.2; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>

    <!-- Bintang Background di atas layer blur agar cerah -->
    <canvas id="authConstellation" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 2; pointer-events: none;"></canvas>

    <div class="container <?= isset($is_register) && $is_register ? 'right-panel-active' : '' ?>" id="container">
        <!-- Panel Register (Kiri awalnya tersembunyi) -->
        <div class="form-container sign-up-container">
            <form action="<?= base_url('auth/register') ?>" method="post">
                <h1 class="mb-3">Buat Akun Siswa</h1>
                
                <?php if ($this->session->flashdata('error') && isset($is_register)): ?>
                    <div class="alert alert-danger p-2 fs-6 mb-2 w-100" style="font-size: 13px !important;"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>

                <div class="row w-100">
                    <div class="col-6 px-1">
                        <input type="text" name="nis" placeholder="NIS" value="<?= set_value('nis') ?>" required/>
                        <?= form_error('nis', '<div class="validation-error">', '</div>') ?>
                    </div>
                    <div class="col-6 px-1">
                        <input type="text" name="kelas" placeholder="Kelas" value="<?= set_value('kelas') ?>" required/>
                        <?= form_error('kelas', '<div class="validation-error">', '</div>') ?>
                    </div>
                </div>
                
                <input type="text" name="nama" placeholder="Nama Lengkap" value="<?= set_value('nama') ?>" required/>
                <?= form_error('nama', '<div class="validation-error">', '</div>') ?>
                
                <input type="email" name="email" placeholder="Email" value="<?= set_value('email') ?>" required/>
                <?= form_error('email', '<div class="validation-error">', '</div>') ?>
                
                <input type="password" name="password" placeholder="Password" required/>
                <?= form_error('password', '<div class="validation-error">', '</div>') ?>
                
                <input type="password" name="password_confirm" placeholder="Konfirmasi Password" required/>
                <?= form_error('password_confirm', '<div class="validation-error">', '</div>') ?>
                
                <button type="submit" class="btn-auth mt-3">Daftar Sekarang</button>
                <div class="mobile-toggle" onclick="document.getElementById('container').classList.remove('right-panel-active')">
                    <i class="bi bi-arrow-left"></i> Sudah Punya Akun? Masuk
                </div>
            </form>
        </div>
        
        <!-- Panel Login (Kanan awalnya) -->
        <div class="form-container sign-in-container">
            <form action="<?= base_url('auth/login') ?>" method="post">
                <i class="bi bi-journal-bookmark-fill text-primary" style="font-size: 40px; margin-bottom: 10px;"></i>
                <h1 class="mb-4">Masuk Digital</h1>
                
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success p-2 w-100" style="font-size: 13px;"><?= $this->session->flashdata('success') ?></div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error') && !isset($is_register)): ?>
                    <div class="alert alert-danger p-2 w-100" style="font-size: 13px;"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>

                <input type="text" name="username" placeholder="Username / NIS" required />
                <?= form_error('username', '<div class="validation-error">', '</div>') ?>
                
                <input type="password" name="password" placeholder="Password" required />
                <?= form_error('password', '<div class="validation-error">', '</div>') ?>
                
                <a href="<?= base_url('auth/forgot_password') ?>">Lupa password Anda?</a>
                <button type="submit" class="btn-auth mt-2">Masuk</button>
                
                <div class="mobile-toggle" onclick="document.getElementById('container').classList.add('right-panel-active')">
                    Daftar Siswa Baru <i class="bi bi-arrow-right"></i>
                </div>
            </form>
        </div>

        <!-- Overlay Animasi -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <svg class="world-book" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                      <!-- Magical Light Beam from Book to Window -->
                      <g opacity="0.6">
                        <path d="M100 140 Q60 100 50 60" fill="none" stroke="url(#magicGrad)" stroke-width="8" class="anim-pulse" stroke-linecap="round"/>
                        <path d="M100 140 Q120 110 130 85" fill="none" stroke="url(#magicGrad)" stroke-width="4" class="anim-pulse" stroke-dasharray="5 5"/>
                        <circle cx="80" cy="110" r="2" fill="#fff" class="twinkle1"/>
                        <circle cx="110" cy="120" r="3" fill="#fff" class="twinkle2"/>
                        <circle cx="120" cy="95" r="2" fill="#fff" class="twinkle3"/>
                        <defs>
                            <linearGradient id="magicGrad" x1="0" y1="1" x2="0" y2="0">
                                <stop offset="0%" stop-color="#f8fafc" stop-opacity="0.9"/>
                                <stop offset="100%" stop-color="#60a5fa" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                      </g>

                      <!-- Window Frame (Di Samping Kiri) -->
                      <g transform="translate(15, 15)">
                        <g class="anim-float">
                          <path d="M0 45 Q40 0 80 45 L80 120 L0 120 Z" fill="rgba(255,255,255,0.1)" stroke="#fff" stroke-width="4"/>
                          <path d="M40 25 L40 120" stroke="#fff" stroke-width="3"/>
                          <path d="M0 70 L80 70" stroke="#fff" stroke-width="3"/>
                          <!-- Stars in Window -->
                          <circle cx="20" cy="45" r="2" fill="#fff" class="twinkle1"/>
                          <circle cx="60" cy="55" r="1.5" fill="#fff" class="twinkle2"/>
                          <circle cx="25" cy="95" r="2.5" fill="#fff" class="twinkle3"/>
                          <circle cx="65" cy="105" r="2" fill="#fff" class="twinkle1"/>
                        </g>
                      </g>
                      
                      <!-- Globe floating out (Di Samping Kanan!) -->
                      <g transform="translate(135, 70)">
                         <g class="anim-float" style="animation-delay: 1s;">
                            <circle r="30" fill="#60a5fa" opacity="0.9"/>
                            <path d="M-15-15 Q10-20 20-5 T15 20 Q-5 10 -15 15 Z" fill="#34d399"/>
                            <path d="M-25 5 Q-20 0 -10 10 T-20 25 Z" fill="#34d399"/>
                            <path d="M5-25 Q15-20 10-15 T0-20 Z" fill="#34d399"/>
                         </g>
                      </g>
                    
                      <!-- Open Book Base (Tengah Bawah) -->
                      <g transform="translate(35, 140)">
                        <g class="anim-float" style="animation-delay: 2s;">
                          <!-- Pages -->
                          <path d="M65 10 Q30 5 0 25 L0 45 Q30 25 65 35 Z" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
                          <path d="M65 10 Q100 5 130 25 L130 45 Q100 25 65 35 Z" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
                          <path d="M65 10 L65 35" stroke="#94a3b8" stroke-width="4" stroke-linecap="round"/>
                          <!-- Glowing aura around the book -->
                          <path d="M0 45 Q30 25 65 35 L65 45 Q30 35 0 55 Z" fill="#2563eb"/>
                          <path d="M130 45 Q100 25 65 35 L65 45 Q100 35 130 55 Z" fill="#1d4ed8"/>
                        </g>
                      </g>
                    </svg>
                    <h1>Sudah Punya Akun?</h1>
                    <p>Silakan masuk menggunakan kredensial My Perpustakaan Anda untuk mulai meminjam buku.</p>
                    <button class="btn-auth ghost" id="signIn">Kembali Masuk</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <svg class="world-book" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                      <!-- Magical Light Beam from Book to Window -->
                      <g opacity="0.6">
                        <path d="M100 140 Q60 100 50 60" fill="none" stroke="url(#magicGrad2)" stroke-width="8" class="anim-pulse" stroke-linecap="round"/>
                        <path d="M100 140 Q120 110 130 85" fill="none" stroke="url(#magicGrad2)" stroke-width="4" class="anim-pulse" stroke-dasharray="5 5"/>
                        <circle cx="80" cy="110" r="2" fill="#fff" class="twinkle1"/>
                        <circle cx="110" cy="120" r="3" fill="#fff" class="twinkle2"/>
                        <circle cx="120" cy="95" r="2" fill="#fff" class="twinkle3"/>
                        <defs>
                            <linearGradient id="magicGrad2" x1="0" y1="1" x2="0" y2="0">
                                <stop offset="0%" stop-color="#f8fafc" stop-opacity="0.9"/>
                                <stop offset="100%" stop-color="#34d399" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                      </g>

                      <!-- Window Frame (Di Samping Kiri) -->
                      <g transform="translate(15, 15)">
                        <g class="anim-float" style="animation-delay: 0.5s;">
                          <path d="M0 45 Q40 0 80 45 L80 120 L0 120 Z" fill="rgba(255,255,255,0.1)" stroke="#fff" stroke-width="4"/>
                          <path d="M40 25 L40 120" stroke="#fff" stroke-width="3"/>
                          <path d="M0 70 L80 70" stroke="#fff" stroke-width="3"/>
                          <!-- Stars in Window -->
                          <circle cx="20" cy="45" r="2" fill="#fff" class="twinkle1"/>
                          <circle cx="60" cy="55" r="1.5" fill="#fff" class="twinkle2"/>
                          <circle cx="25" cy="95" r="2.5" fill="#fff" class="twinkle3"/>
                          <circle cx="65" cy="105" r="2" fill="#fff" class="twinkle1"/>
                        </g>
                      </g>
                      
                      <!-- Globe floating out (Di Samping Kanan!) -->
                      <g transform="translate(135, 70)">
                         <g class="anim-float" style="animation-delay: 1.5s;">
                            <circle r="30" fill="#60a5fa" opacity="0.9"/>
                            <path d="M-15-15 Q10-20 20-5 T15 20 Q-5 10 -15 15 Z" fill="#34d399"/>
                            <path d="M-25 5 Q-20 0 -10 10 T-20 25 Z" fill="#34d399"/>
                            <path d="M5-25 Q15-20 10-15 T0-20 Z" fill="#34d399"/>
                         </g>
                      </g>
                    
                      <!-- Open Book Base (Tengah Bawah) -->
                      <g transform="translate(35, 140)">
                        <g class="anim-float" style="animation-delay: 2.5s;">
                          <!-- Pages -->
                          <path d="M65 10 Q30 5 0 25 L0 45 Q30 25 65 35 Z" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
                          <path d="M65 10 Q100 5 130 25 L130 45 Q100 25 65 35 Z" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
                          <path d="M65 10 L65 35" stroke="#94a3b8" stroke-width="4" stroke-linecap="round"/>
                          <!-- Glowing aura around the book -->
                          <path d="M0 45 Q30 25 65 35 L65 45 Q30 35 0 55 Z" fill="#2563eb"/>
                          <path d="M130 45 Q100 25 65 35 L65 45 Q100 35 130 55 Z" fill="#1d4ed8"/>
                        </g>
                      </g>
                    </svg>
                    <h1>Member Baru?</h1>
                    <p>Daftarkan diri Anda untuk merasakan pengalaman My Perpustakaan bersama kami.</p>
                    <button class="btn-auth ghost" id="signUp">Daftar Siswa Baru</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Partikel Bintang -->
    <script>
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');

        signUpButton.addEventListener('click', () => {
            container.classList.add("right-panel-active");
            document.querySelectorAll('.sign-in-container .alert').forEach(e => e.remove());
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove("right-panel-active");
            document.querySelectorAll('.sign-up-container .alert').forEach(e => e.remove());
        });

        const canvas = document.getElementById('authConstellation');
        const ctx = canvas.getContext('2d');
        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;

        let particles = [];
        const particleCount = 60; 
        const maxDistance = 150; 
        
        let mouse = { x: -1000, y: -1000 };
        document.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; });
        document.addEventListener('mouseout', () => { mouse.x = -1000; mouse.y = -1000; });

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.vx = (Math.random() - 0.5) * 0.8;
                this.vy = (Math.random() - 0.5) * 0.8;
                this.radius = Math.random() * 2.5 + 0.5;
            }
            update() {
                this.x += this.vx; this.y += this.vy;
                if (this.x < 0 || this.x > width) this.vx *= -1;
                if (this.y < 0 || this.y > height) this.vy *= -1;
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(255, 255, 255, 0.6)';
                ctx.fill();
            }
        }
        for (let i = 0; i < particleCount; i++) particles.push(new Particle());

        function animate() {
            ctx.clearRect(0, 0, width, height);
            particles.forEach(p => { p.update(); p.draw(); });
            for (let i = 0; i < particles.length; i++) {
                const dxMouse = mouse.x - particles[i].x;
                const dyMouse = mouse.y - particles[i].y;
                const distMouse = Math.sqrt(dxMouse * dxMouse + dyMouse * dyMouse);
                if (distMouse < maxDistance) {
                    ctx.beginPath();
                    ctx.strokeStyle = `rgba(255, 255, 255, ${(1 - (distMouse / maxDistance)) * 0.9})`;
                    ctx.lineWidth = 1.5;
                    ctx.moveTo(mouse.x, mouse.y);
                    ctx.lineTo(particles[i].x, particles[i].y);
                    ctx.stroke();
                }
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < maxDistance) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(255, 255, 255, ${0.5 * (1 - dist / maxDistance) * 0.4})`;
                        ctx.lineWidth = 0.8;
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animate);
        }
        animate();
        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
            particles.forEach(p => {
                if (p.x > width) p.x = Math.random() * width;
                if (p.y > height) p.y = Math.random() * height;
            });
        });
    </script>
</body>
</html>
