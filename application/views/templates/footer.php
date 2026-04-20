    </div> <!-- End main-content -->
    </div> <!-- End wrapper -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto hide alerts after 3 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }, 3000);
            });
            
            // Fix Bootstrap modal backdrop issues by moving modals to body
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                document.body.appendChild(modal);
            });
        });
    </script>

    <!-- Background Rasi Bintang (Constellation Effect) -->
    <canvas id="constellationCanvas" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 0; pointer-events: none;"></canvas>
    <script>
        const canvas = document.getElementById('constellationCanvas');
        const ctx = canvas.getContext('2d');
        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;
        
        // Memastikan canvas berada di belakang elemen interaktif tapi di atas background utama
        document.querySelector('.main-content').style.position = 'relative';
        document.querySelector('.main-content').style.zIndex = '1';

        let particles = [];
        const particleCount = 70; // jumlah bintang
        const maxDistance = 140; // jarak maksimal tarikan garis
        
        let mouse = { x: -1000, y: -1000 };
        document.addEventListener('mousemove', (e) => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
        });
        document.addEventListener('mouseout', () => {
            mouse.x = -1000;
            mouse.y = -1000;
        });

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.vx = (Math.random() - 0.5) * 1.0; // Kecepatan gerak
                this.vy = (Math.random() - 0.5) * 1.0;
                this.radius = Math.random() * 2 + 0.5; // Ukuran bintang
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                if (this.x < 0 || this.x > width) this.vx *= -1;
                if (this.y < 0 || this.y > height) this.vy *= -1;
            }
            draw(isDark) {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = isDark ? 'rgba(0, 255, 255, 0.8)' : 'rgba(100, 116, 139, 0.4)';
                ctx.fill();
            }
        }

        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, width, height);
            
            // Cek apakah Tema Dark Mode aktif
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';

            // Update dan gambar semua titik bintang
            particles.forEach(p => {
                p.update();
                p.draw(isDark);
            });

            // Logika Tarikan Garis (Rasi Bintang)
            for (let i = 0; i < particles.length; i++) {
                // 1. Tarikan garis ke kursor mouse (lebih tebal/gelap)
                const dxMouse = mouse.x - particles[i].x;
                const dyMouse = mouse.y - particles[i].y;
                const distMouse = Math.sqrt(dxMouse * dxMouse + dyMouse * dyMouse);
                
                if (distMouse < maxDistance) {
                    ctx.beginPath();
                    const opacity = 1 - (distMouse / maxDistance);
                    ctx.strokeStyle = isDark ? `rgba(0, 255, 255, ${opacity})` : `rgba(59, 130, 246, ${opacity * 0.8})`;
                    ctx.lineWidth = 1.2;
                    ctx.moveTo(mouse.x, mouse.y);
                    ctx.lineTo(particles[i].x, particles[i].y);
                    ctx.stroke();
                }
                
                // 2. Tarikan garis penghubung antar bintang (lebih samar)
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    
                    if (dist < maxDistance) {
                        ctx.beginPath();
                        const opacity = 0.4 * (1 - dist / maxDistance);
                        ctx.strokeStyle = isDark ? `rgba(0, 255, 255, ${opacity})` : `rgba(100, 116, 139, ${opacity * 0.6})`;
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

        // Mengatur ulang ukuran canvas ketika layar diresize
        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
            
            // Re-distribute particles logically to avoid corner-packing on resize
            particles.forEach(p => {
                if (p.x > width) p.x = Math.random() * width;
                if (p.y > height) p.y = Math.random() * height;
            });
        });
    </script>
</body>
</html>
