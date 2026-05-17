    <section class="hero-modern" id="hero" aria-labelledby="hero-heading">
      <!-- Animated Background Layers -->
      <div class="hero-bg-layers">
        <!-- Gradient Mesh Background -->
        <div class="gradient-mesh"></div>

        <!-- Canvas for Code Particles -->
        <canvas id="codeCanvas" class="code-canvas"></canvas>

        <!-- Floating 3D Code Elements -->
        <div class="floating-elements">
          <div class="float-el code-bracket" data-speed="2">{ }</div>
          <div class="float-el code-tag" data-speed="1.5">&lt; /&gt;</div>
          <div class="float-el code-array" data-speed="2.5">[ ]</div>
          <div class="float-el code-func" data-speed="1.8">( ) =&gt;</div>
          <div class="float-el code-semicolon" data-speed="2.2">;</div>
          <div class="float-el code-const" data-speed="2.3">const</div>
          <div class="float-el code-class" data-speed="1.9">class</div>
          <div class="float-el code-return" data-speed="2.1">return</div>
          <div class="float-el code-import" data-speed="1.7">import</div>
          <div class="float-el code-dot" data-speed="2.4">...</div>
        </div>

        <!-- Floating Logo Elements - Behind Glass (Partially Visible) -->
        <div class="floating-logos">
          <!-- LEFT LOGO: Visible, sobresale por la izquierda -->
          <!-- <img src="./assets/logos/devsprinter_logo_only.png" alt="" class="float-logo logo-behind-left logo-visible" aria-hidden="true"> -->

          <!-- RIGHT LOGO: Visible, sobresale por la derecha -->
          <div class="float-logo logo-behind-right logo-visible" aria-hidden="true"></div>

          <!-- BOTTOM LOGO: Sutil, permanece detrás -->
          <div class="float-logo logo-behind-bottom" aria-hidden="true"></div>

          <!-- TOP LOGO: Visible, sobresale por arriba -->
          <!-- <div class="float-logo logo-behind-top logo-visible" aria-hidden="true"></div> -->

          <!-- CENTER LOGO: Sutil, permanece detrás -->
          <div class="float-logo logo-behind-center" aria-hidden="true"></div>
        </div>

        <!-- Glow Orbs -->
        <div class="glow-orb orb-1"></div>
        <div class="glow-orb orb-2"></div>

        <!-- Ambient Particles - Atmospheric Effect (10 particles) -->
        <div class="ambient-particles" aria-hidden="true">
          <!-- Top Edge -->
          <div class="particle particle-sm particle-blue-light"></div>
          <div class="particle particle-md particle-orange"></div>
          <!-- Bottom Edge -->
          <div class="particle particle-md particle-blue-dark"></div>
          <div class="particle particle-lg particle-yellow"></div>
          <!-- Left Edge -->
          <div class="particle particle-lg particle-blue-light"></div>
          <div class="particle particle-sm particle-orange"></div>
          <!-- Right Edge -->
          <div class="particle particle-md particle-orange"></div>
          <div class="particle particle-lg particle-blue-dark"></div>
          <!-- Corners -->
          <div class="particle particle-sm particle-yellow"></div>
          <!-- Center -->
          <div class="particle particle-sm particle-blue-light"></div>
        </div>
      </div>

      <!-- Hero Content -->
      <div class="hero-content-wrapper">
        <div class="container">
          <!-- Main Content Glass Card -->
          <div class="hero-glass-card">

            <!-- Main Headline - PAIN POINT + SOLUCIÓN -->
            <h1 id="hero-heading" class="hero-title">
              <span class="title-line" data-reveal-delay="100">Software a Medida para Empresas en Lima.</span>
              <span class="title-line gradient-text" data-reveal-delay="200">Diseñado para Tu Proceso, No al Revés</span>
            </h1>

            <!-- Subheadline - VALUE PROPOSITION CLARA -->
            <p class="hero-subtitle" data-reveal-delay="400">
              Creamos sistemas web que se adaptan a cómo opera tu negocio hoy. Tú defines el proceso, nosotros lo convertimos en software. Sin depender de herramientas genéricas que te obligan a cambiar tu forma de trabajar.
            </p>

            <!-- LEAD CAPTURE FORM - 2 PASOS (paso 1: nombre+email, paso 2: 4 calificadoras) -->
            <form id="heroLeadForm" class="hero-lead-form" data-reveal-delay="500" aria-label="Formulario de contacto" novalidate>

              <!-- ===== PASO 1 ===== -->
              <div class="hero-form-step" data-form-step="1">
                <div class="hero-form-grid">
                  <div class="form-field">
                    <label for="hero-name" class="visually-hidden">Nombre completo</label>
                    <input type="text" id="hero-name" name="full_name" class="hero-input" placeholder="Tu nombre"
                      required autocomplete="name" aria-required="true" />
                    <span class="form-error" role="alert" aria-live="polite"></span>
                  </div>

                  <div class="form-field">
                    <label for="hero-email" class="visually-hidden">Email corporativo</label>
                    <input type="email" id="hero-email" name="email" class="hero-input" placeholder="Email corporativo"
                      required autocomplete="email" aria-required="true" />
                    <span class="form-error" role="alert" aria-live="polite"></span>
                  </div>

                  <!-- Campos ocultos: tracking automático -->
                  <input type="hidden" name="channel" value="web_form" />
                  <input type="hidden" name="landing_url" id="hero-landing-url" />
                  <input type="hidden" name="referrer_url" id="hero-referrer-url" />
                  <input type="hidden" name="utm_source" id="hero-utm-source" />
                  <input type="hidden" name="utm_medium" id="hero-utm-medium" />
                  <input type="hidden" name="utm_campaign" id="hero-utm-campaign" />

                  <div class="form-field form-field-submit">
                    <button type="submit" class="hero-submit-btn" data-step1-submit>
                      <span class="btn-text">Continuar</span>
                      <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4 10H16M16 10L11 5M16 10L11 15" stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <!-- ===== PASO 2: 4 preguntas calificadoras ===== -->
              <div class="hero-form-step hero-form-step-2" data-form-step="2" hidden>
                <div class="hero-form-progress">Paso 2 de 2 · Responde para priorizarte</div>

                <fieldset class="hero-qualify-question" data-qualify-q>
                  <legend>1. ¿En qué etapa está tu empresa?</legend>
                  <label class="hero-qualify-option"><input type="radio" name="company_stage" value="mature"> <span>Operando hace 3+ años, con equipo y procesos definidos</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="company_stage" value="growing"> <span>Operando hace 1-3 años, creciendo</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="company_stage" value="early"> <span>Recién empezando</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="company_stage" value="pre_company"> <span>Aún no tengo empresa, estoy explorando</span></label>
                </fieldset>

                <fieldset class="hero-qualify-question" data-qualify-q>
                  <legend>2. ¿Cuál es el rango de facturación mensual de tu empresa?</legend>
                  <label class="hero-qualify-option"><input type="radio" name="monthly_revenue" value="gt_100k"> <span>Más de S/100,000/mes</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="monthly_revenue" value="30k_100k"> <span>Entre S/30,000 y S/100,000/mes</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="monthly_revenue" value="10k_30k"> <span>Entre S/10,000 y S/30,000/mes</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="monthly_revenue" value="lt_10k"> <span>Menos de S/10,000/mes</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="monthly_revenue" value="na"> <span>Prefiero no responder</span></label>
                </fieldset>

                <fieldset class="hero-qualify-question" data-qualify-q>
                  <legend>3. ¿Cuál es tu rango de inversión considerado para este proyecto?</legend>
                  <label class="hero-qualify-option"><input type="radio" name="budget_range" value="gt_30k"> <span>Más de S/30,000</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="budget_range" value="15k_30k"> <span>Entre S/15,000 y S/30,000</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="budget_range" value="8k_15k"> <span>Entre S/8,000 y S/15,000</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="budget_range" value="lt_8k"> <span>Menos de S/8,000</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="budget_range" value="undefined"> <span>Aún no lo he definido</span></label>
                </fieldset>

                <fieldset class="hero-qualify-question" data-qualify-q>
                  <legend>4. ¿Cuándo necesitas el sistema funcionando?</legend>
                  <label class="hero-qualify-option"><input type="radio" name="timeline" value="urgent_30d"> <span>En los próximos 30 días (es urgente)</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="timeline" value="1_3m"> <span>En 1-3 meses</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="timeline" value="3_6m"> <span>En 3-6 meses</span></label>
                  <label class="hero-qualify-option"><input type="radio" name="timeline" value="exploring"> <span>Es a futuro, estoy investigando opciones</span></label>
                </fieldset>

                <div class="hero-qualify-actions">
                  <button type="button" class="hero-qualify-back" data-step2-back>← Volver</button>
                  <button type="submit" class="hero-submit-btn" data-step2-submit>
                    <span class="btn-text">Enviar mi diagnóstico</span>
                    <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                      <path d="M4 10H16M16 10L11 5M16 10L11 15" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Inline error message (compartido entre pasos) -->
              <div class="hero-form-error-banner" id="heroFormError" hidden>
                <p></p>
              </div>

              <p class="hero-form-trust">
                <svg class="trust-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2">
                  <path
                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                  </path>
                </svg>
                ✓ Sin costo · Respuesta en menos de 24h · 100% confidencial
              </p>
              <p class="hero-form-recaptcha-notice">
                Protegido por reCAPTCHA de Google:
                <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Privacidad</a> y
                <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer">Términos</a>.
              </p>
            </form>

            <!-- ALTERNATIVE CTA - Secondary Action -->
            <div class="hero-secondary-cta" data-reveal-delay="600">
              <span class="or-divider">¿Prefieres hablar directo?</span>
              <a href="https://wa.me/51927146292?text=Hola%20DevSprinters%2C%20quiero%20agendar%20un%20diagn%C3%B3stico.%20Mi%20empresa%20factura%20m%C3%A1s%20de%20S%2F%5Bcompleta%5D%20al%20mes%20y%20mi%20presupuesto%20considerado%20es%20S%2F%5Bcompleta%5D."
                class="whatsapp-quick-link" target="_blank" rel="noopener noreferrer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                  <path
                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                </svg>
                <span>WhatsApp Directo — Hablamos en 10 minutos</span>
              </a>
            </div>
          </div>

          <!-- Stats Bar - Proof Points Específicos -->
          <div class="hero-stats-bar" data-reveal-delay="600">
            <div class="stat-item">
              <div class="hero-stat-number" data-target="500" data-prefix="+" data-suffix="">0</div>
              <div class="hero-stat-label">Proyectos Completados</div>
            </div>
            <div class="stat-divider"></div>
            <!-- MEJORA: Stats estandarizados a 8+ años -->
            <div class="stat-item">
              <div class="hero-stat-number" data-target="8" data-prefix="+" data-suffix="">0</div>
              <div class="hero-stat-label">Años de Experiencia</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
              <div class="hero-stat-number" data-target="99" data-suffix="%">0</div>
              <div class="hero-stat-label">Clientes Satisfechos</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Hero Bottom Fracture - Digital Horizon -->
      <div class="hero-fracture" aria-hidden="true">
        <!-- Aurora Gradient Background -->
        <div class="fracture-aurora">
          <div class="aurora-layer aurora-1"></div>
          <div class="aurora-layer aurora-2"></div>
          <div class="aurora-layer aurora-3"></div>
        </div>

        <!-- Geometric Shards (Cristales flotantes) -->
        <div class="fracture-shards">
          <div class="shard shard-1" style="--x: 12%; --y: 45%; --rotate: -25deg; --delay: 0s;"></div>
          <div class="shard shard-2" style="--x: 28%; --y: 38%; --rotate: 45deg; --delay: 0.8s;"></div>
          <div class="shard shard-3" style="--x: 45%; --y: 50%; --rotate: -15deg; --delay: 1.6s;"></div>
          <div class="shard shard-4" style="--x: 62%; --y: 42%; --rotate: 60deg; --delay: 2.4s;"></div>
          <div class="shard shard-5" style="--x: 78%; --y: 48%; --rotate: -35deg; --delay: 3.2s;"></div>
          <div class="shard shard-6" style="--x: 88%; --y: 40%; --rotate: 20deg; --delay: 4s;"></div>
          <div class="shard shard-7" style="--x: 35%; --y: 55%; --rotate: -50deg; --delay: 1.2s;"></div>
        </div>

        <!-- Energy Particles Canvas -->
        <canvas class="fracture-particles" id="fractureParticles"></canvas>

        <!-- Fracture Line (Línea principal con grietas) -->
        <svg class="fracture-line" viewBox="0 0 1440 200" preserveAspectRatio="none">
          <defs>
            <!-- Gradient para la línea -->
            <linearGradient id="fractureGradient" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" style="stop-color:#1d3645;stop-opacity:0.6">
                <animate attributeName="stop-opacity" values="0.6;0.9;0.6" dur="4s" repeatCount="indefinite" />
              </stop>
              <stop offset="25%" style="stop-color:#ed6e13;stop-opacity:0.8">
                <animate attributeName="stop-opacity" values="0.8;1;0.8" dur="4s" repeatCount="indefinite" />
              </stop>
              <stop offset="50%" style="stop-color:#ffe001;stop-opacity:0.7">
                <animate attributeName="stop-opacity" values="0.7;1;0.7" dur="4s" repeatCount="indefinite" />
              </stop>
              <stop offset="75%" style="stop-color:#a1c6d4;stop-opacity:0.8">
                <animate attributeName="stop-opacity" values="0.8;1;0.8" dur="4s" repeatCount="indefinite" />
              </stop>
              <stop offset="100%" style="stop-color:#1d3645;stop-opacity:0.6">
                <animate attributeName="stop-opacity" values="0.6;0.9;0.6" dur="4s" repeatCount="indefinite" />
              </stop>
            </linearGradient>

            <!-- Glow filter -->
            <filter id="fractureGlow">
              <feGaussianBlur stdDeviation="4" result="coloredBlur" />
              <feMerge>
                <feMergeNode in="coloredBlur" />
                <feMergeNode in="SourceGraphic" />
              </feMerge>
            </filter>
          </defs>

          <!-- Línea fracturada con múltiples segmentos -->
          <path
            d="M0,80 L240,75 L245,70 L250,75 L480,70 L485,65 L490,70 L720,75 L725,80 L730,75 L960,70 L965,65 L970,70 L1200,75 L1205,70 L1210,75 L1440,80 L1440,200 L0,200 Z"
            fill="url(#fractureGradient)" filter="url(#fractureGlow)" opacity="0.4" />
        </svg>

        <!-- Base Layer (Sólida) -->
        <div class="fracture-base"></div>
      </div>
    </section>
