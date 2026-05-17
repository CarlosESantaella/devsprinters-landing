/* ============================================
   HERO MODERN - Interactive Animations
   ============================================ */

class HeroModern {
    constructor() {
        this.isMobile = window.innerWidth < 768;

        // En móvil o reduced-motion: solo inicializar stats, sin canvas ni animaciones
        if (this.isMobile || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this.initStats();
            return;
        }

        this.canvas = document.getElementById('codeCanvas');
        if (!this.canvas) return;

        this.ctx = this.canvas.getContext('2d');
        this.particles = [];
        this.mouse = { x: 0, y: 0 };
        this.animationId = null;
        this.isVisible = true;

        this.codeSnippets = [
            'const', 'function', 'return', '=>', 'async', 'await',
            'import', 'export', 'class', 'extends', 'new', 'this',
            '{', '}', '[', ']', '(', ')', '<', '>', '/', '==',
            'if', 'else', 'for', 'while', 'map', 'filter',
            'useState', 'useEffect', 'render', 'props', 'state',
            'API', 'HTTP', 'JSON', 'DOM', 'CSS', 'HTML'
        ];

        this.init();
    }

    init() {
        var self = this;
        requestAnimationFrame(function() {
            self.resize();
            self.createParticles();
            self.setupEventListeners();
            self.animate();
            self.initStats();
            self.initParallax();
        });
    }

    resize() {
        var w = window.innerWidth;
        var h = window.innerHeight;
        this.canvas.width = w;
        this.canvas.height = h;
        this.isMobile = w < 768;
    }

    createParticles() {
        // Móvil: 8 partículas max, Desktop: 25 max
        const maxParticles = this.isMobile ? 8 : 25;
        const particleCount = Math.min(maxParticles, Math.floor(window.innerWidth / 50));

        for (let i = 0; i < particleCount; i++) {
            this.particles.push({
                x: Math.random() * this.canvas.width,
                y: Math.random() * this.canvas.height,
                vx: (Math.random() - 0.5) * 0.3,
                vy: (Math.random() - 0.5) * 0.3,
                text: this.codeSnippets[Math.floor(Math.random() * this.codeSnippets.length)],
                size: Math.random() * 10 + 10,
                opacity: Math.random() * 0.3 + 0.1,
                rotation: Math.random() * Math.PI * 2,
                rotationSpeed: (Math.random() - 0.5) * 0.01
            });
        }
    }

    setupEventListeners() {
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => this.resize(), 150);
        }, { passive: true });

        // Mousemove solo en desktop
        if (!this.isMobile) {
            window.addEventListener('mousemove', (e) => {
                this.mouse.x = e.clientX;
                this.mouse.y = e.clientY;
            }, { passive: true });
        }

        // Pausar cuando no es visible (ahorra CPU/batería)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.isVisible = false;
                this.stop();
            } else {
                this.isVisible = true;
                this.animate();
            }
        });

        // Pausar canvas cuando hero sale del viewport
        const heroSection = this.canvas.closest('section');
        if (heroSection) {
            const obs = new IntersectionObserver((entries) => {
                this.isVisible = entries[0].isIntersecting;
                if (this.isVisible && !this.animationId) this.animate();
                if (!this.isVisible) this.stop();
            }, { threshold: 0 });
            obs.observe(heroSection);
        }
    }

    stop() {
        if (this.animationId) {
            cancelAnimationFrame(this.animationId);
            this.animationId = null;
        }
    }

    animate() {
        if (!this.isVisible) return;
        // Saltar el frame mientras el usuario scrollea (body.is-scrolling).
        // Mantenemos el rAF vivo para reanudar suavemente al detener el scroll.
        if (document.body.classList.contains('is-scrolling')) {
            this.animationId = requestAnimationFrame(() => this.animate());
            return;
        }

        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

        this.particles.forEach(particle => {
            particle.x += particle.vx;
            particle.y += particle.vy;
            particle.rotation += particle.rotationSpeed;

            if (particle.x < 0 || particle.x > this.canvas.width) particle.vx *= -1;
            if (particle.y < 0 || particle.y > this.canvas.height) particle.vy *= -1;

            // Mouse interaction solo en desktop
            if (!this.isMobile) {
                const dx = this.mouse.x - particle.x;
                const dy = this.mouse.y - particle.y;
                const distance = Math.sqrt(dx * dx + dy * dy);

                if (distance < 150) {
                    const force = (150 - distance) / 150;
                    particle.x -= dx * force * 0.01;
                    particle.y -= dy * force * 0.01;
                }
            }

            this.ctx.save();
            this.ctx.translate(particle.x, particle.y);
            this.ctx.rotate(particle.rotation);
            this.ctx.globalAlpha = particle.opacity;
            this.ctx.fillStyle = '#ffe001';
            this.ctx.font = `${particle.size}px Monaco, monospace`;
            this.ctx.textAlign = 'center';
            this.ctx.textBaseline = 'middle';
            this.ctx.fillText(particle.text, 0, 0);
            this.ctx.restore();
        });

        this.animationId = requestAnimationFrame(() => this.animate());
    }

    // Animated Stats Counter
    initStats() {
        const statNumbers = document.querySelectorAll('.hero-stat-number');
        if (!statNumbers.length) return;
        const observerOptions = {
            threshold: [0, 0.1, 0.5],
            rootMargin: '0px 0px -10% 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.counted) {
                    entry.target.dataset.counted = '1';
                    const target = parseInt(entry.target.dataset.target);
                    if (!isNaN(target)) this.animateCounter(entry.target, target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        statNumbers.forEach(stat => observer.observe(stat));

        // Fallback: si después de 3s algún stat sigue mostrando "0" (e.g. el
        // observer nunca disparó por content-visibility o similar), forzar el
        // valor final escribiéndolo directo.
        setTimeout(() => {
            statNumbers.forEach(stat => {
                if (stat.dataset.counted) return;
                const target = parseInt(stat.dataset.target);
                if (isNaN(target)) return;
                stat.dataset.counted = '1';
                const prefix = stat.dataset.prefix || '';
                const suffix = 'suffix' in stat.dataset ? stat.dataset.suffix : '+';
                stat.textContent = prefix + target + suffix;
            });
        }, 3000);
    }

    animateCounter(element, target) {
        let current = 0;
        const increment = target / 60; // 60 frames ~1 second
        const duration = 1500;
        const startTime = performance.now();

        // Determinar prefijo y sufijo desde data attributes
        const prefix = element.dataset.prefix || '';
        const suffix = 'suffix' in element.dataset ? element.dataset.suffix : '+';

        const updateCounter = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Easing function (easeOutCubic)
            const easeOut = 1 - Math.pow(1 - progress, 3);
            current = Math.floor(easeOut * target);

            element.textContent = prefix + current + suffix;

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = prefix + target + suffix;
            }
        };

        requestAnimationFrame(updateCounter);
    }

    // Parallax for floating elements
    initParallax() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const floatingElements = document.querySelectorAll('.float-el');
        let parallaxTicking = false;
        let mouseX = 0, mouseY = 0;

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX / window.innerWidth - 0.5;
            mouseY = e.clientY / window.innerHeight - 0.5;

            if (!parallaxTicking) {
                requestAnimationFrame(() => {
                    floatingElements.forEach(el => {
                        const speed = parseFloat(el.dataset.speed) || 1;
                        el.style.transform = `translate3d(${mouseX * speed * 20}px, ${mouseY * speed * 20}px, 0) rotate(${speed}deg)`;
                    });
                    parallaxTicking = false;
                });
                parallaxTicking = true;
            }
        }, { passive: true });
    }

    destroy() {
        this.stop();
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.heroModern = new HeroModern();
    });
} else {
    window.heroModern = new HeroModern();
}

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    if (window.heroModern) {
        window.heroModern.destroy();
    }
});
