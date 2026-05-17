/* ================================================= */
/* APP.JS - Funcionalidad Principal (Intersection Observer, Animaciones) */
/* ================================================= */

(function() {
  'use strict';

  // ========== INTERSECTION OBSERVER PARA ANIMACIONES ==========
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.addEventListener('DOMContentLoaded', function() {
    const elementsToAnimate = document.querySelectorAll('.service-card, .testimonial-card, .portfolio-card, .faq-item');

    if (prefersReducedMotion) {
      // Show all elements immediately without animation
      elementsToAnimate.forEach(el => el.classList.add('active', 'fade-in-up'));
      return;
    }

    const observerOptions = {
      threshold: 0.2,
      rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active', 'fade-in-up');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    requestAnimationFrame(function() {
      elementsToAnimate.forEach((element, index) => {
        element.style.transitionDelay = `${index * 100}ms`;
        observer.observe(element);
      });
    });
  });

  // ========== ACTIVE LINK EN NAVBAR (IntersectionObserver) ==========
  let currentSection = '';

  document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.navbar-item');
    const sections = document.querySelectorAll('section[id]');

    const sectionObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const id = entry.target.getAttribute('id');
          if (id !== currentSection) {
            currentSection = id;
            navLinks.forEach(link => {
              link.classList.toggle('active', link.getAttribute('href') === `#${id}`);
            });
          }
        }
      });
    }, { rootMargin: '-20% 0px -75% 0px' });

    sections.forEach(section => sectionObserver.observe(section));
  });

  // ========== TRUST SECTION - COUNTER & ANIMATIONS ==========
  // Counter Animation for Stats
  function animateCounter(element, target, duration = 2000) {
    if (prefersReducedMotion) {
      element.textContent = Math.floor(target);
      return;
    }
    const startTime = performance.now();
    function step(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      element.textContent = Math.floor(progress * target);
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  // Initialize counters when visible
  document.addEventListener('DOMContentLoaded', function() {
    const statNumbers = document.querySelectorAll('[data-counter]');
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
          entry.target.classList.add('counted');
          const target = parseInt(entry.target.getAttribute('data-counter'));
          if (!isNaN(target)) animateCounter(entry.target, target);
          counterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: [0, 0.1, 0.5], rootMargin: '0px 0px -10% 0px' });

    statNumbers.forEach(el => counterObserver.observe(el));

    // Fallback: si el observer no dispara en 3s (puede pasar con
    // content-visibility:auto en mobile), forzar el valor final.
    setTimeout(function() {
      statNumbers.forEach(function(el) {
        if (el.classList.contains('counted')) return;
        const target = parseInt(el.getAttribute('data-counter'));
        if (isNaN(target)) return;
        el.classList.add('counted');
        el.textContent = Math.floor(target);
        counterObserver.unobserve(el);
      });
    }, 3000);

    // Scroll reveal animation for trust summit elements
    const trustAnimatedElements = document.querySelectorAll('.trust-summit [data-animate]');
    const trustObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          trustObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    trustAnimatedElements.forEach(el => trustObserver.observe(el));
  });

  // ========== PAUSAR ANIMACIONES DECORATIVAS DE SECCIONES OFFSCREEN ==========
  document.addEventListener('DOMContentLoaded', function() {
    if (prefersReducedMotion) return;
    const animatedHosts = document.querySelectorAll(
      '.hero-modern, .problem-section, .solution-section-v2, .services-premium-v2, ' +
      '.testimonials-section, .faq-premium, .urgency-section, .trust-section, .trust-summit, ' +
      '.divider-layered, .fluid-tech-waves'
    );
    if (!animatedHosts.length) return;
    const animPauseObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.remove('anim-paused');
        } else {
          entry.target.classList.add('anim-paused');
        }
      });
    }, { rootMargin: '100px 0px' });
    animatedHosts.forEach(el => animPauseObserver.observe(el));
  });

  // ========== OCULTAR CTA STICKY CUANDO FORMULARIO DEL HERO VISIBLE ==========
  document.addEventListener('DOMContentLoaded', function() {
    const ctaStickyMobile = document.querySelector('.cta-sticky-mobile');
    const heroForm = document.querySelector('#heroLeadForm');
    // Meta Pixel - WhatsApp Click Tracking
    document.querySelectorAll('.whatsapp-button, .whatsapp-quick-link').forEach(function(btn) {
      btn.addEventListener('click', function() {
        if (typeof fbq === 'function') {
          fbq('track', 'Contact', {
            content_name: 'WhatsApp Click',
            content_category: btn.classList.contains('whatsapp-button') ? 'Floating Button' : 'Hero Link'
          });
        }
      });
    });

    const whatsappButton = document.querySelector('.whatsapp-button');

    if (ctaStickyMobile && heroForm) {
      const formObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            // Formulario visible - ocultar CTA sticky y bajar WhatsApp
            requestAnimationFrame(() => {
              ctaStickyMobile.classList.add('hidden');
              if (whatsappButton) {
                whatsappButton.classList.remove('with-sticky-cta');
              }
            });
          } else {
            // Formulario no visible - mostrar CTA sticky y subir WhatsApp
            requestAnimationFrame(() => {
              ctaStickyMobile.classList.remove('hidden');
              if (whatsappButton) {
                whatsappButton.classList.add('with-sticky-cta');
              }
            });
          }
        });
      }, {
        // threshold:0 → cualquier parte visible del form oculta el CTA.
        // Antes con 0.2: cuando el form crecía (Paso 2 con 4 fieldsets),
        // solo una fracción <20% cabía en viewport y el CTA reaparecía
        // aunque el usuario estuviera viendo el form.
        threshold: 0,
        rootMargin: '0px'
      });

      formObserver.observe(heroForm);
    }
  });

})();
