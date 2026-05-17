<!DOCTYPE html>
<html lang="es">

<head>
    <?php include __DIR__ . '/includes/partials/head.php'; ?>
</head>

<body>

    <!-- Skip Links for Accessibility -->
    <a href="#main-content" class="skip-link">Saltar al contenido</a>
    <a href="#services" class="skip-link">Ir a servicios</a>

    <?php include __DIR__ . '/includes/partials/navbar.php'; ?>

    <!-- MAIN CONTENT -->
    <main id="main-content" role="main">

        <?php include __DIR__ . '/includes/sections/hero.php'; ?>

        <?php include __DIR__ . '/includes/sections/problem.php'; ?>

        <!-- DIVISOR 1: FLUID TECH WAVES (Problema → Solución) -->
        <div class="fluid-tech-waves" aria-hidden="true">
            <img src="./assets/images/divisors/fluid-tech-waves.svg" alt="" class="waves-svg" loading="lazy" decoding="async" width="1440" height="200">
        </div>

        <?php include __DIR__ . '/includes/sections/solution.php'; ?>

        <!-- DIVISOR 1 INVERTIDO: FLUID TECH WAVES BOTTOM (Fin de Solución) -->
        <div class="fluid-tech-waves fluid-tech-waves-bottom" aria-hidden="true">
            <img src="./assets/images/divisors/fluid-tech-waves-bottom.svg" alt="" class="waves-svg" loading="lazy" decoding="async" width="1440" height="200">
        </div>

        <?php include __DIR__ . '/includes/sections/services.php'; ?>

        <!-- DIVISOR 3: LAYERED HORIZON (Servicios → Confianza) -->
        <div class="divider-layered" aria-hidden="true">
            <div class="layer-base"></div>

            <!-- Partículas decorativas -->
            <div class="particle particle-1"></div>
            <div class="particle particle-2"></div>
            <div class="particle particle-3"></div>
            <div class="particle particle-4"></div>

            <!-- Capas superpuestas (de atrás hacia adelante) -->
            <div class="layer-1"></div>
            <div class="layer-2"></div>
            <div class="layer-accent"></div>
            <div class="layer-3"></div>
            <div class="layer-4"></div>
        </div>
        <?php include __DIR__ . '/includes/sections/trust.php'; ?>

        <?php include __DIR__ . '/includes/sections/testimonials.php'; ?>

        <?php include __DIR__ . '/includes/sections/qualify-fit.php'; ?>

        <?php include __DIR__ . '/includes/sections/faq.php'; ?>

        <?php include __DIR__ . '/includes/sections/urgency.php'; ?>

    </main>

    <?php include __DIR__ . '/includes/partials/footer.php'; ?>

    <!-- Critical JS inlined to break request chain -->
    <script>
    <?php include __DIR__ . '/assets/js/critical.js'; ?>
    </script>
    <script src="./assets/build/app.min.js?v=20260427c" defer></script>

    <!-- Floating logos: invisible during LCP window, revealed in idle frame -->
    <script>
    (window.requestIdleCallback || function(cb){ return setTimeout(cb, 1500); })(function() {
      document.querySelectorAll('.float-logo').forEach(function(el) {
        el.classList.add('float-logo--revealed');
      });
    }, { timeout: 3000 });
    </script>

    <!-- Service Worker Registration - Deferred to end of body -->
    <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
          .then(function(registration) {
            setInterval(function() { registration.update(); }, 3600000);
          })
          .catch(function() {});
      });
    }
    </script>

    <!-- ============================================================
         SCHEMA MARKUP JSON-LD - Movido al final del body para
         no bloquear el parser HTML en el <head>
         ============================================================ -->
    <?php include __DIR__ . '/includes/partials/schema-jsonld.php'; ?>

</body>

</html>