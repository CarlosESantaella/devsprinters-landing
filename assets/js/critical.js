/* ================================================= */
/* CRITICAL.JS - Scripts Críticos (Navbar, Burger, Smooth Scroll) */
/* ================================================= */

(function() {
  'use strict';

  // ========== NAVBAR SCROLL BEHAVIOR + PAUSE DECORATIVE ANIMATIONS ==========
  let lastScrollTop = 0;
  let ticking = false;
  let scrollIdleTimer = null;
  let isScrollingClassActive = false;

  function handleNavbarScroll() {
    const scrollY = window.scrollY || window.pageYOffset;
    const header = document.querySelector('.header');
    const scrollThreshold = 50;

    if (scrollY > scrollThreshold) {
      header?.classList.add('is-scrolled');
    } else {
      header?.classList.remove('is-scrolled');
    }

    lastScrollTop = scrollY;
    ticking = false;
  }

  function requestTick() {
    // Marca el body como "scrolling" para pausar animaciones decorativas (CSS)
    if (!isScrollingClassActive) {
      document.body.classList.add('is-scrolling');
      isScrollingClassActive = true;
    }
    clearTimeout(scrollIdleTimer);
    scrollIdleTimer = setTimeout(function() {
      document.body.classList.remove('is-scrolling');
      isScrollingClassActive = false;
    }, 180);

    if (!ticking) {
      window.requestAnimationFrame(handleNavbarScroll);
      ticking = true;
    }
  }

  window.addEventListener('scroll', requestTick, { passive: true });

  // ========== BURGER MENU TOGGLE ==========
  // El menú móvil se posiciona con CSS (position:absolute + top:100% relativo
  // al .header), por lo que no necesitamos cálculos de geometría en JS.
  document.addEventListener('DOMContentLoaded', function() {
    const burger = document.querySelector('.navbar-burger');
    const menu = document.querySelector('.navbar-menu');
    if (!burger || !menu) return;

    function setMenu(open) {
      burger.classList.toggle('is-active', open);
      menu.classList.toggle('is-active', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    burger.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      setMenu(!menu.classList.contains('is-active'));
    });

    // Cerrar menú al hacer click en cualquier link interno
    menu.addEventListener('click', function(e) {
      if (e.target.closest('a')) setMenu(false);
    });

    // Cerrar con Escape
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && menu.classList.contains('is-active')) {
        setMenu(false);
      }
    });
  });

  // ========== SMOOTH SCROLL (Event Delegation) ==========
  // El layout puede cambiar durante el scroll (imágenes lazy, animaciones
  // [data-reveal], fonts cargando). window.scrollTo fija destino al inicio,
  // así que después del scroll re-medimos y corregimos si es necesario.
  function getNavbarOffset() {
    const navbar = document.querySelector('.navbar');
    const rect = navbar ? navbar.getBoundingClientRect() : null;
    const h = rect ? rect.height : 60;
    const t = rect ? Math.max(0, rect.top) : 0;
    return h + t + 16;
  }

  function computeTargetY(target) {
    return target.getBoundingClientRect().top + window.pageYOffset - getNavbarOffset();
  }

  let scrollSession = 0;

  // Easing cubic-bezier-like (ease-in-out cubic). Curva profesional, sin
  // overshoot ni rebote: arranca suave, acelera al medio, desacelera al final.
  function easeInOutCubic(t) {
    return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
  }

  // Smooth scroll custom: rAF + re-medición del target en cada frame.
  // Si el layout se mueve durante la animación (imágenes lazy, animaciones,
  // navbar cambiando entre normal/scrolled), la curva se ajusta de forma
  // continua sin pausas visibles. Es lo que hacen Lenis / GSAP ScrollTo.
  function smoothScrollToTarget(target) {
    const sessionId = ++scrollSession;
    const startY = window.pageYOffset;
    const initialTargetY = computeTargetY(target);
    const initialDistance = Math.abs(initialTargetY - startY);

    if (initialDistance < 4) return;

    const duration = Math.min(750, Math.max(350, initialDistance * 0.5));
    let startTime = null;

    // CRÍTICO: html tiene `scroll-behavior: smooth` global, lo que haría que
    // CADA scrollTo() de cada frame intente animarse, peleando con nuestro
    // rAF y causando el efecto de arranque-pausa. Deshabilitamos en línea
    // durante la animación y restauramos al terminar.
    const htmlEl = document.documentElement;
    const prevBehavior = htmlEl.style.scrollBehavior;
    htmlEl.style.scrollBehavior = 'auto';

    function cancelBySession() {
      if (sessionId === scrollSession) scrollSession++;
      cleanup();
    }
    function onKeydown(e) {
      const k = e.key;
      if (k === 'PageUp' || k === 'PageDown' || k === 'ArrowUp' ||
          k === 'ArrowDown' || k === 'Home' || k === 'End' || k === ' ') {
        cancelBySession();
      }
    }
    function cleanup() {
      htmlEl.style.scrollBehavior = prevBehavior;
      window.removeEventListener('wheel', cancelBySession);
      window.removeEventListener('touchmove', cancelBySession);
      window.removeEventListener('keydown', onKeydown);
    }
    window.addEventListener('wheel', cancelBySession, { passive: true, once: true });
    window.addEventListener('touchmove', cancelBySession, { passive: true, once: true });
    window.addEventListener('keydown', onKeydown);

    function step(timestamp) {
      if (sessionId !== scrollSession) { cleanup(); return; }
      if (startTime === null) startTime = timestamp;
      const elapsed = timestamp - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = easeInOutCubic(progress);

      // Re-medición continua: si el target se desplaza por layout shift,
      // la curva se reajusta frame a frame sin pausas visibles.
      const currentTargetY = computeTargetY(target);
      const y = startY + (currentTargetY - startY) * eased;
      window.scrollTo(0, Math.max(0, y));

      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        const finalY = computeTargetY(target);
        if (Math.abs(window.pageYOffset - finalY) > 1) {
          window.scrollTo(0, Math.max(0, finalY));
        }
        cleanup();
      }
    }

    requestAnimationFrame(step);
  }

  // ========== HASH ON PAGE LOAD (Cross-Page Navigation) ==========
  // Cuando se llega con #seccion, el navegador hace scroll nativo antes de
  // que carguen imágenes lazy / fonts / animaciones. El target se mueve y
  // el usuario aterriza en la sección equivocada.
  // Estrategia: cancelar scroll nativo, marcar TODAS las imágenes como eager,
  // y monitorear cambios de layout durante varios segundos, re-posicionando
  // cada vez que el target se mueva. Termina al estabilizar o tras window.load.
  if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
  }
  // html tiene scroll-behavior:smooth global. Para snaps instantáneos
  // (anti-interrupción entre scrollTo consecutivos), siempre pasamos
  // behavior:'instant'.
  function instantScrollTo(y) {
    try {
      window.scrollTo({ top: y, left: 0, behavior: 'instant' });
    } catch (_) {
      window.scrollTo(0, y);
    }
  }
  if (window.location.hash && window.location.hash.length > 1) {
    instantScrollTo(0);
  }

  function handleInitialHash() {
    const hash = window.location.hash;
    if (!hash || hash.length < 2) return;
    let target;
    try { target = document.querySelector(hash); } catch (_) { return; }
    if (!target) return;

    instantScrollTo(0);

    // Forzar carga eager de TODAS las imágenes lazy. La razón: cualquier
    // imagen sin dimensiones explícitas que cargue después del snap
    // empujará el target. Mejor cargarlas todas y eliminar el shift.
    document.querySelectorAll('img[loading="lazy"]').forEach(function(img) {
      img.loading = 'eager';
    });

    let userInterrupted = false;
    function onUserScroll() { userInterrupted = true; }
    window.addEventListener('wheel', onUserScroll, { passive: true });
    window.addEventListener('touchstart', onUserScroll, { passive: true });
    window.addEventListener('keydown', onUserScroll);

    function snapToTarget() {
      if (userInterrupted) return;
      const finalY = computeTargetY(target);
      instantScrollTo(Math.max(0, finalY));
    }

    // Snap inicial
    snapToTarget();

    // ResizeObserver: cualquier cambio de altura del body (imagen, font,
    // CSS diferido, animación que añade padding) re-snapea inmediatamente.
    let ro;
    if (typeof ResizeObserver !== 'undefined') {
      ro = new ResizeObserver(function() { snapToTarget(); });
      ro.observe(document.body);
    }

    // Cleanup tras window.load + buffer (imágenes y fonts ya cargaron).
    function cleanup() {
      window.removeEventListener('wheel', onUserScroll);
      window.removeEventListener('touchstart', onUserScroll);
      window.removeEventListener('keydown', onUserScroll);
      if (ro) ro.disconnect();
    }

    function scheduleCleanup() {
      // Damos 2s tras window.load para capturar shifts tardíos (fonts,
      // imágenes con dimensiones implícitas que terminan de pintar).
      setTimeout(function() {
        snapToTarget();
        // Una corrección más en el siguiente frame por si quedó pendiente.
        requestAnimationFrame(function() {
          snapToTarget();
          cleanup();
        });
      }, 2000);
    }

    if (document.readyState === 'complete') {
      scheduleCleanup();
    } else {
      window.addEventListener('load', scheduleCleanup, { once: true });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', handleInitialHash);
  } else {
    handleInitialHash();
  }

  document.addEventListener('click', function(e) {
    const anchor = e.target.closest('a[href^="#"]');
    if (!anchor) return;
    const href = anchor.getAttribute('href');
    if (!href || href === '#' || href.length < 2) return;
    let target;
    try {
      target = document.querySelector(href);
    } catch (_) {
      return;
    }
    if (!target) return;

    e.preventDefault();

    // Cerrar menú móvil si está abierto
    const burger = document.querySelector('.navbar-burger');
    const menu = document.querySelector('.navbar-menu');
    if (menu && menu.classList.contains('is-active')) {
      menu.classList.remove('is-active');
      burger?.classList.remove('is-active');
      burger?.setAttribute('aria-expanded', 'false');
    }

    // Pre-cargar imágenes lazy entre el scroll actual y el target para
    // minimizar el shift de layout durante la animación.
    const targetY = target.getBoundingClientRect().top + window.pageYOffset;
    const minY = Math.min(window.pageYOffset, targetY) - window.innerHeight;
    const maxY = Math.max(window.pageYOffset, targetY) + window.innerHeight;
    document.querySelectorAll('img[loading="lazy"]').forEach(function(img) {
      const imgY = img.getBoundingClientRect().top + window.pageYOffset;
      if (imgY >= minY && imgY <= maxY) {
        img.loading = 'eager';
      }
    });

    smoothScrollToTarget(target);

    if (history.replaceState) history.replaceState(null, '', href);
  });

})();
