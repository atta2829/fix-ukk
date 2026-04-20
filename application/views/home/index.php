<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjemdulu - Perpustakaan Digital</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --bg-grad-1: #1e3a8a;
            --bg-grad-2: #3b82f6;
        }

        body { 
            font-family: 'Inter', 'Outfit', sans-serif; 
            background: linear-gradient(135deg, var(--bg-grad-1) 0%, var(--bg-grad-2) 100%);
            background-attachment: fixed;
            color: #ffffff; 
            margin: 0;
            min-height: 100vh;
        }
        
        #authConstellation {
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100vw; 
            height: 100vh; 
            z-index: -1; 
            pointer-events: none;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            z-index: -2; 
        }

        .hero { 
            padding: 120px 0 60px; 
            text-align: center; 
            margin-bottom: 20px; 
            position: relative; 
            z-index: 2; 
        }
        .hero h1 { 
            font-weight: 800; 
            font-size: 3.5rem; 
            margin-bottom: 20px; 
            text-shadow: 0 4px 15px rgba(0,0,0,0.3); 
        }
        .hero p { 
            font-size: 1.2rem; 
            opacity: 0.9; 
            margin-bottom: 40px; 
            max-width: 600px; 
            margin-left: auto; 
            margin-right: auto; 
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .search-box { 
            max-width: 700px; 
            margin: 0 auto; 
            background: rgba(255, 255, 255, 0.9); 
            padding: 8px; 
            border-radius: 50px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            display: flex; 
            align-items: center; 
            z-index: 2; 
            position: relative; 
            transition: 0.3s; 
            border: 1px solid rgba(255,255,255,0.4); 
            backdrop-filter: blur(10px);
        }
        .search-box:focus-within { 
            border-color: rgba(255,255,255,0.8); 
            transform: translateY(-3px); 
            background: #ffffff;
        }
        .search-box input { 
            border: none; 
            box-shadow: none !important; 
            padding-left: 15px; 
            font-size: 1.1rem; 
            border-radius: 30px; 
            height: 45px; 
            background: transparent;
            color: #333;
        }
        .search-box .btn { 
            border-radius: 30px; 
            padding: 10px 30px; 
            font-weight: bold; 
            font-size: 1.1rem; 
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            box-shadow: 0 4px 6px rgba(37,99,235,0.3);
        }
        .search-box .btn:hover {
            background-color: var(--primary-hover);
        }
        
        .glass-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            margin-bottom: 50px;
            color: #333;
        }
        
        .book-card { 
            background: white; 
            border-radius: 15px; 
            overflow: hidden; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            height: 100%; 
            border: 1px solid rgba(0,0,0,0.05); 
        }
        .book-card:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 15px 35px rgba(37,99,235,0.2); 
            border-color: var(--primary-color); 
        }
        .book-cover { height: 280px; object-fit: cover; width: 100%; transition: 0.5s; }
        .book-card:hover .book-cover { transform: scale(1.05); }
        .img-wrapper { overflow: hidden; position: relative; }
        
        .navbar { background: rgba(30, 58, 138, 0.5); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); width: 100%; z-index: 100; position: fixed; top: 0; }
        .navbar-brand { font-weight: 800; color: white !important; font-size: 1.5rem; }
        .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; font-size: 1rem; }
        .btn-login { 
            background: white; 
            color: var(--primary-color); 
            font-weight: 700; 
            padding: 8px 25px; 
            border-radius: 30px; 
            transition: 0.3s; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.2); 
        }
        .btn-login:hover { background: #f8fafc; color: var(--primary-hover); transform: translateY(-2px); }
        
        @media (max-width: 768px) {
            .hero { padding-top: 100px; }
            .hero h1 { font-size: 2.5rem; }
            .book-cover { height: 200px; }
        }
    </style>
</head>
<body>

<canvas id="authConstellation"></canvas>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">
            <i class="bi bi-journal-bookmark-fill me-2"></i>My Perpustakaan
        </a>
        <button class="navbar-toggler border-0 shadow-none text-white px-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list fs-1"></i>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item mb-2 mb-lg-0 mt-3 mt-lg-0">
                    <a class="btn btn-login" href="<?= base_url('auth') ?>"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk Area</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Temukan Dunia Baru</h1>
        <p>Jelajahi keajaiban literasi. Cari, pinjam, dan nikmati koleksi buku terbaik di perpustakaan digital kami.</p>
        
        <form id="searchForm" onsubmit="return false;" class="search-box">
            <i class="bi bi-search text-muted ms-3 fs-4"></i>
            <input type="text" id="searchInput" name="q" class="form-control form-control-lg" placeholder="Ketik judul buku, pengarang..." value="<?= htmlspecialchars($keyword) ?>" autocomplete="off">
            <!-- Spinner / loading indicator -->
            <div id="searchLoading" class="spinner-border text-primary mx-3" role="status" style="display: none; width: 1.5rem; height: 1.5rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <button type="button" id="btnSearch" class="btn btn-primary btn-lg" style="border-radius: 30px;">Cari</button>
        </form>
    </div>
</section>

<div class="container mb-5 glass-container" style="min-height: 40vh;">
    <div id="results-container">
        <?php $this->load->view('home/partial_buku', ['buku' => $buku, 'keyword' => $keyword]); ?>
    </div>
</div>

<footer class="py-4 mt-5 text-center text-white" style="background: rgba(0,0,0,0.2); backdrop-filter: blur(5px);">
    <div class="container">
        <p class="mb-0 fw-medium">
            <i class="bi bi-journal-bookmark-fill text-white me-1"></i> My Perpustakaan &copy; <?= date('Y') ?>.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const resultsContainer = document.getElementById('results-container');
        const loadingIndicator = document.getElementById('searchLoading');
        const btnSearch = document.getElementById('btnSearch');
        
        let typingTimer;
        const doneTypingInterval = 500; // 0.5 seconds

        function performSearch() {
            const keyword = searchInput.value;
            
            // Show loading
            btnSearch.style.display = 'none';
            loadingIndicator.style.display = 'inline-block';
            
            // Fetch API to hit our search_ajax endpoint
            fetch('<?= base_url('home/search_ajax') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'keyword=' + encodeURIComponent(keyword)
            })
            .then(response => response.text())
            .then(html => {
                resultsContainer.innerHTML = html;
                // Hide loading
                loadingIndicator.style.display = 'none';
                btnSearch.style.display = 'inline-block';
            })
            .catch(error => {
                console.error('Error fetching search results:', error);
                loadingIndicator.style.display = 'none';
                btnSearch.style.display = 'inline-block';
            });
        }

        // On keyup, start the countdown
        searchInput.addEventListener('input', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(performSearch, doneTypingInterval);
        });

        // Also trigger on button click just in case
        btnSearch.addEventListener('click', function() {
            clearTimeout(typingTimer);
            performSearch();
        });
    });
    
    // Particle Animation matching login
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