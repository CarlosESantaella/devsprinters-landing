/**
 * Fracture Particles - Energy escaping from cracks
 * Digital Horizon Fracture Effect
 */

(function() {
  'use strict';

  const isMobile = window.innerWidth < 768;

  const CONFIG = {
    particleCount: isMobile ? 15 : 50,
    particleSize: { min: 1.5, max: 4 },
    particleSpeed: { min: 0.5, max: 1.8 },
    particleOpacity: { min: 0.3, max: 0.8 },
    // Colores más brillantes para efecto de energía
    colors: [
      'rgba(237, 110, 19, 0.9)',  // Naranja brillante
      'rgba(255, 224, 1, 0.8)',   // Amarillo brillante
      'rgba(161, 198, 212, 0.7)', // Azul cielo
      'rgba(255, 255, 255, 0.6)'  // Blanco para chispas
    ],
    // Puntos de origen (grietas en la línea)
    crackPoints: [245, 485, 725, 965, 1205]
  };

  class EnergyParticle {
    constructor(canvas) {
      this.canvas = canvas;
      this.reset();
    }

    reset() {
      // Spawn desde un punto de grieta aleatorio
      const crackX = CONFIG.crackPoints[Math.floor(Math.random() * CONFIG.crackPoints.length)];
      const canvasWidth = this.canvas.width / window.devicePixelRatio;
      this.x = (crackX / 1440) * canvasWidth + (Math.random() - 0.5) * 40;
      this.y = this.canvas.height * 0.4; // Cerca de la línea de fractura

      this.size = CONFIG.particleSize.min +
                  Math.random() * (CONFIG.particleSize.max - CONFIG.particleSize.min);
      this.speedY = -(CONFIG.particleSpeed.min +
                     Math.random() * (CONFIG.particleSpeed.max - CONFIG.particleSpeed.min));
      this.speedX = (Math.random() - 0.5) * 0.8;
      this.opacity = CONFIG.particleOpacity.min +
                     Math.random() * (CONFIG.particleOpacity.max - CONFIG.particleOpacity.min);
      this.color = CONFIG.colors[Math.floor(Math.random() * CONFIG.colors.length)];
      this.colorMid = this.color.replace(/[\d.]+\)$/g, (this.opacity * 0.5) + ')');
      this.colorEnd = this.color.replace(/[\d.]+\)$/g, '0)');
      this.life = 1;
      this.decay = 0.008 + Math.random() * 0.012;

      // Efecto de parpadeo
      this.twinkle = Math.random() * Math.PI * 2;
      this.twinkleSpeed = 0.05 + Math.random() * 0.1;
    }

    update() {
      this.y += this.speedY;
      this.x += this.speedX;
      this.life -= this.decay;
      this.twinkle += this.twinkleSpeed;

      // Reset si out of bounds o life depleted
      if (this.y < -20 || this.life <= 0) {
        this.reset();
      }
    }

    draw(ctx) {
      ctx.save();

      // Efecto de parpadeo
      const twinkleOpacity = (Math.sin(this.twinkle) + 1) * 0.5;
      ctx.globalAlpha = this.opacity * this.life * twinkleOpacity;

      // Draw particle con glow intenso
      const gradient = ctx.createRadialGradient(
        this.x, this.y, 0,
        this.x, this.y, this.size * 3
      );
      gradient.addColorStop(0, this.color);
      gradient.addColorStop(0.5, this.colorMid);
      gradient.addColorStop(1, this.colorEnd);

      ctx.fillStyle = gradient;
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fill();

      ctx.restore();
    }
  }

  class FractureParticles {
    constructor(canvasId) {
      this.canvas = document.getElementById(canvasId);
      if (!this.canvas) return;

      this.ctx = this.canvas.getContext('2d');
      this.particles = [];
      this.animationId = null;

      this.init();
    }

    init() {
      this.resize();
      this.createParticles();

      let resizeTimer;
      window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => this.resize(), 150);
      }, { passive: true });

      document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
          this.stop();
        } else if (this.isVisible) {
          this.animate();
        }
      });

      // Solo animar cuando el canvas es visible en viewport
      this.isVisible = false;
      const obs = new IntersectionObserver((entries) => {
        this.isVisible = entries[0].isIntersecting;
        if (this.isVisible && !this.animationId) this.animate();
        if (!this.isVisible) this.stop();
      }, { threshold: 0 });
      obs.observe(this.canvas);
    }

    resize() {
      requestAnimationFrame(() => {
        const rect = this.canvas.getBoundingClientRect();
        this.canvas.width = rect.width * window.devicePixelRatio;
        this.canvas.height = rect.height * window.devicePixelRatio;
        this.ctx.scale(window.devicePixelRatio, window.devicePixelRatio);
      });
    }

    createParticles() {
      this.particles = [];
      for (let i = 0; i < CONFIG.particleCount; i++) {
        this.particles.push(new EnergyParticle(this.canvas));
      }
    }

    animate() {
      this.animationId = requestAnimationFrame(() => this.animate());

      // Saltar pintado mientras el usuario scrollea
      if (document.body.classList.contains('is-scrolling')) return;

      this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

      this.particles.forEach(particle => {
        particle.update();
        particle.draw(this.ctx);
      });
    }

    stop() {
      if (this.animationId) {
        cancelAnimationFrame(this.animationId);
        this.animationId = null;
      }
    }
  }

  // No inicializar en móvil o reduced-motion
  if (window.innerWidth < 768 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  // Initialize - compatible con ambos IDs (portalParticles y fractureParticles)
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      new FractureParticles('fractureParticles');
      new FractureParticles('portalParticles');
    });
  } else {
    new FractureParticles('fractureParticles');
    new FractureParticles('portalParticles');
  }
})();
