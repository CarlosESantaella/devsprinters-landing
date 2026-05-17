    <section class="services-premium-v2" id="services" aria-labelledby="services-heading">
      <div class="container">
        <!-- Section Header -->
        <div class="section-header">
          <p class="section-badge">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
              <line x1="8" y1="21" x2="16" y2="21"></line>
              <line x1="12" y1="17" x2="12" y2="21"></line>
            </svg>
            Nuestros Servicios
          </p>
          <h2 id="services-heading" class="section-title">
            Soluciones que se Adaptan al Tamaño y Ritmo de tu Empresa en Lima
          </h2>
          <p class="section-description">
            No importa si necesitas gestionar inventario, ventas, operaciones o migrar desde Excel. Cada solución arranca con un diagnóstico de tu negocio y se entrega en fases con resultados visibles desde la semana 2.
          </p>
        </div>

        <!-- Shape Decorativo de Fondo - SVG Geometric Shapes -->
        <div class="services-background-shape" aria-hidden="true">
          <svg class="geometric-svg" viewBox="0 0 1200 800" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Filtros SVG para blur profesional -->
            <defs>
              <filter id="blur-soft" x="-50%" y="-50%" width="200%" height="200%">
                <feGaussianBlur in="SourceGraphic" stdDeviation="40"/>
              </filter>
              <filter id="blur-medium" x="-50%" y="-50%" width="200%" height="200%">
                <feGaussianBlur in="SourceGraphic" stdDeviation="60"/>
              </filter>
              <filter id="blur-strong" x="-50%" y="-50%" width="200%" height="200%">
                <feGaussianBlur in="SourceGraphic" stdDeviation="80"/>
              </filter>

              <!-- Gradient definitions -->
              <radialGradient id="gradient-orange" cx="50%" cy="50%">
                <stop offset="0%" stop-color="#ed6e13" stop-opacity="0.25"/>
                <stop offset="50%" stop-color="#ff8533" stop-opacity="0.15"/>
                <stop offset="100%" stop-color="#ed6e13" stop-opacity="0"/>
              </radialGradient>

              <radialGradient id="gradient-blue" cx="50%" cy="50%">
                <stop offset="0%" stop-color="#a1c6d4" stop-opacity="0.28"/>
                <stop offset="50%" stop-color="#2d4a5f" stop-opacity="0.18"/>
                <stop offset="100%" stop-color="#1d3645" stop-opacity="0"/>
              </radialGradient>

              <radialGradient id="gradient-yellow" cx="50%" cy="50%">
                <stop offset="0%" stop-color="#ffe001" stop-opacity="0.20"/>
                <stop offset="60%" stop-color="#ffe001" stop-opacity="0.12"/>
                <stop offset="100%" stop-color="#ffe001" stop-opacity="0"/>
              </radialGradient>
            </defs>

            <!-- Geometric shapes con blur -->
            <!-- Circle 1 - Orange (Top Right) -->
            <circle
              cx="950"
              cy="150"
              r="250"
              fill="url(#gradient-orange)"
              filter="url(#blur-strong)"
              opacity="0.9">
              <animate
                attributeName="cy"
                values="150;180;150"
                dur="18s"
                repeatCount="indefinite"/>
              <animate
                attributeName="cx"
                values="950;920;950"
                dur="20s"
                repeatCount="indefinite"/>
            </circle>

            <!-- Circle 2 - Blue (Bottom Left) -->
            <circle
              cx="200"
              cy="650"
              r="280"
              fill="url(#gradient-blue)"
              filter="url(#blur-strong)"
              opacity="0.85">
              <animate
                attributeName="cy"
                values="650;620;650"
                dur="22s"
                repeatCount="indefinite"/>
              <animate
                attributeName="cx"
                values="200;230;200"
                dur="19s"
                repeatCount="indefinite"/>
            </circle>

            <!-- Ellipse - Yellow (Center) -->
            <ellipse
              cx="600"
              cy="400"
              rx="320"
              ry="220"
              fill="url(#gradient-yellow)"
              filter="url(#blur-medium)"
              opacity="0.7">
              <animate
                attributeName="rx"
                values="320;340;320"
                dur="16s"
                repeatCount="indefinite"/>
              <animate
                attributeName="ry"
                values="220;240;220"
                dur="17s"
                repeatCount="indefinite"/>
            </ellipse>

            <!-- Geometric shapes sutiles - Triángulos -->
            <path
              d="M 100 100 L 180 100 L 140 40 Z"
              fill="#1d3645"
              opacity="0.12"
              filter="url(#blur-soft)">
              <animateTransform
                attributeName="transform"
                type="rotate"
                from="0 140 80"
                to="360 140 80"
                dur="60s"
                repeatCount="indefinite"/>
            </path>

            <path
              d="M 1000 700 L 1100 700 L 1050 620 Z"
              fill="#ed6e13"
              opacity="0.15"
              filter="url(#blur-soft)">
              <animateTransform
                attributeName="transform"
                type="rotate"
                from="0 1050 660"
                to="-360 1050 660"
                dur="70s"
                repeatCount="indefinite"/>
            </path>

            <!-- Rectangles decorativos -->
            <rect
              x="750"
              y="500"
              width="120"
              height="120"
              fill="#a1c6d4"
              opacity="0.10"
              filter="url(#blur-soft)"
              transform="rotate(15 810 560)">
              <animate
                attributeName="opacity"
                values="0.10;0.18;0.10"
                dur="12s"
                repeatCount="indefinite"/>
            </rect>
          </svg>
        </div>

        <!-- Services Grid 2x2 -->
        <div class="services-grid-v2">

          <!-- Service 1: Sistemas de Gestión Empresarial a Medida (MÁS POPULAR) -->
          <article class="service-card-v2 service-featured" data-animate="fade-up">
            <!-- Badge "Más Popular" -->
            <div class="service-badge-popular">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
              </svg>
              Más Solicitado
            </div>

            <!-- Service Number -->
            <span class="service-number" aria-hidden="true">01</span>

            <!-- Service Icon + Header Row -->
            <div class="service-top-row">
              <div class="service-icon-wrapper">
                <svg class="service-icon" viewBox="0 0 64 64" fill="none">
                  <rect x="8" y="8" width="48" height="48" rx="4" stroke="currentColor" stroke-width="3" />
                  <line x1="8" y1="20" x2="56" y2="20" stroke="currentColor" stroke-width="3" />
                  <rect x="16" y="28" width="14" height="10" rx="2" stroke="currentColor" stroke-width="2.5" />
                  <rect x="34" y="28" width="14" height="18" rx="2" stroke="currentColor" stroke-width="2.5" />
                  <line x1="16" y1="48" x2="30" y2="48" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                </svg>
              </div>
              <div class="service-header">
                <span class="service-price-tag" aria-label="Precio desde 25,000 soles">
                  <span class="service-price-tag__label">Desde</span>
                  <span class="service-price-tag__amount">S/25,000</span>
                </span>
                <h3 class="service-title">ERP Personalizado</h3>
              </div>
            </div>

            <!-- Service Mockup Image -->
            <div class="service-mockup">
              <img src="./assets/images/crm_service.webp" alt="Sistema de gestión empresarial personalizado" loading="lazy" class="mockup-image" width="700" height="467">
            </div>

            <!-- Service Description -->
            <p class="service-description">
              Unifica inventario, ventas, producción y finanzas en un solo sistema que tu equipo puede manejar sin manual de instrucciones. Diseñado para tu industria específica.
            </p>

            <!-- Service Benefits (3 bullets) -->
            <ul class="service-benefits">
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Elimina 15+ horas semanales de trabajo manual</span>
              </li>
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Reduce errores de inventario en hasta 85%</span>
              </li>
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">MVP funcional en 6-8 semanas</span>
              </li>
            </ul>

            <!-- Service CTA -->
            <a href="#hero" class="service-cta">
              <span class="cta-text">Saber Más sobre ERP</span>
              <svg class="cta-arrow" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="5" y1="10" x2="15" y2="10"></line>
                <polyline points="10 5 15 10 10 15"></polyline>
              </svg>
            </a>
          </article>

          <!-- Service 2: CRM Personalizado -->
          <article class="service-card-v2" data-animate="fade-up" data-delay="100">
            <!-- Badge -->
            <div class="service-badge-secondary">Mayor Conversión</div>

            <!-- Service Number -->
            <span class="service-number" aria-hidden="true">02</span>

            <!-- Service Icon -->
            <!-- Service Icon + Header Row -->
            <div class="service-top-row">
              <div class="service-icon-wrapper">
                <svg class="service-icon" viewBox="0 0 64 64" fill="none">
                  <!-- CRM: Funnel + contacts pipeline -->
                  <path d="M8 12h48v6L36 34v14h-8V34L8 18v-6z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" />
                  <circle cx="18" cy="9" r="3" stroke="currentColor" stroke-width="2" />
                  <circle cx="32" cy="9" r="3" stroke="currentColor" stroke-width="2" />
                  <circle cx="46" cy="9" r="3" stroke="currentColor" stroke-width="2" />
                  <path d="M32 48v6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                  <circle cx="32" cy="57" r="3" fill="currentColor" />
                </svg>
              </div>
              <div class="service-header">
                <span class="service-price-tag" aria-label="Precio desde 15,000 soles">
                  <span class="service-price-tag__label">Desde</span>
                  <span class="service-price-tag__amount">S/15,000</span>
                </span>
                <h3 class="service-title">CRM a Medida</h3>
              </div>
            </div>

            <!-- Service Mockup Image -->
            <div class="service-mockup">
              <img src="./assets/images/corporate_web_service.webp" alt="CRM personalizado para ventas" loading="lazy" class="mockup-image" width="700" height="467">
            </div>

            <!-- Service Description -->
            <p class="service-description">
              Gestiona leads, pipeline y cotizaciones como TÚ vendes, no como Salesforce cree que deberías vender. Cada vendedor ve exactamente lo que necesita.
            </p>

            <!-- Service Benefits -->
            <ul class="service-benefits">
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Aumenta conversiones de venta hasta 40%</span>
              </li>
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Conectado a WhatsApp, email y telefonía</span>
              </li>
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">KPIs de tu industria en tiempo real</span>
              </li>
            </ul>

            <!-- Service CTA -->
            <a href="#hero" class="service-cta">
              <span class="cta-text">Saber Más sobre CRM</span>
              <svg class="cta-arrow" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="5" y1="10" x2="15" y2="10"></line>
                <polyline points="10 5 15 10 10 15"></polyline>
              </svg>
            </a>
          </article>

          <!-- Service 3: Migración de Excel a Sistema Web -->
          <article class="service-card-v2" data-animate="fade-up" data-delay="200">
            <!-- Badge -->
            <div class="service-badge-secondary">ROI Rápido</div>

            <!-- Service Number -->
            <span class="service-number" aria-hidden="true">03</span>

            <!-- Service Icon + Header Row -->
            <div class="service-top-row">
              <div class="service-icon-wrapper">
                <svg class="service-icon" viewBox="0 0 64 64" fill="none">
                  <!-- Excel table con flecha hacia sistema web -->
                  <rect x="4" y="12" width="24" height="32" rx="2" stroke="currentColor" stroke-width="2.5" />
                  <line x1="4" y1="20" x2="28" y2="20" stroke="currentColor" stroke-width="1.5" />
                  <line x1="4" y1="28" x2="28" y2="28" stroke="currentColor" stroke-width="1.5" />
                  <line x1="4" y1="36" x2="28" y2="36" stroke="currentColor" stroke-width="1.5" />
                  <line x1="16" y1="12" x2="16" y2="44" stroke="currentColor" stroke-width="1.5" />
                  <!-- Flecha -->
                  <path d="M32 28h10" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                  <path d="M39 24l5 4-5 4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                  <!-- Monitor/sistema web -->
                  <rect x="46" y="16" width="16" height="12" rx="2" stroke="currentColor" stroke-width="2.5" />
                  <line x1="54" y1="28" x2="54" y2="32" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                  <line x1="50" y1="32" x2="58" y2="32" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                  <circle cx="54" cy="22" r="2" fill="currentColor" />
                </svg>
              </div>
              <div class="service-header">
                <span class="service-price-tag" aria-label="Precio desde 8,000 soles">
                  <span class="service-price-tag__label">Desde</span>
                  <span class="service-price-tag__amount">S/8,000</span>
                </span>
                <h3 class="service-title">Migración desde Excel</h3>
              </div>
            </div>

            <!-- Service Mockup Image -->
            <div class="service-mockup">
              <img src="./assets/images/ecommerce-service.webp" alt="Migración de Excel a sistema profesional" loading="lazy" class="mockup-image" width="700" height="467">
            </div>

            <!-- Service Description -->
            <p class="service-description">
              Tu Excel con decenas de pestañas se convierte en un sistema web profesional. Multi-usuario, respaldos automáticos y cero versiones desactualizadas. Listo en 8 semanas.
            </p>

            <!-- Service Benefits -->
            <ul class="service-benefits">
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Toda tu lógica y fórmulas preservadas</span>
              </li>
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Tu operación no se detiene ni un día</span>
              </li>
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Ahorra 10-15h/semana en trabajo manual</span>
              </li>
            </ul>

            <!-- Service CTA -->
            <a href="#hero" class="service-cta">
              <span class="cta-text">Saber Más sobre Migración</span>
              <svg class="cta-arrow" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="5" y1="10" x2="15" y2="10"></line>
                <polyline points="10 5 15 10 10 15"></polyline>
              </svg>
            </a>
          </article>

          <!-- Service 4: Automatización de Procesos -->
          <article class="service-card-v2" data-animate="fade-up" data-delay="300">
            <!-- Badge -->
            <div class="service-badge-secondary">Ahorro de Tiempo</div>

            <!-- Service Number -->
            <span class="service-number" aria-hidden="true">04</span>

            <!-- Service Icon -->
            <!-- Service Icon + Header Row -->
            <div class="service-top-row">
              <div class="service-icon-wrapper">
                <svg class="service-icon" viewBox="0 0 64 64" fill="none">
                  <circle cx="12" cy="32" r="6" stroke="currentColor" stroke-width="2.5" />
                  <circle cx="32" cy="16" r="6" stroke="currentColor" stroke-width="2.5" />
                  <circle cx="32" cy="48" r="6" stroke="currentColor" stroke-width="2.5" />
                  <circle cx="52" cy="32" r="6" stroke="currentColor" stroke-width="2.5" />
                  <path d="M18 32h8M32 22v4M32 38v4M38 32h8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                  <path d="M24 24l4 4M40 24l-4 4M24 40l4-4M40 40l-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
              </div>
              <div class="service-header">
                <span class="service-price-tag" aria-label="Precio desde 20,000 soles">
                  <span class="service-price-tag__label">Desde</span>
                  <span class="service-price-tag__amount">S/20,000</span>
                </span>
                <h3 class="service-title">Automatización de Procesos</h3>
              </div>
            </div>

            <!-- Service Mockup Image -->
            <div class="service-mockup">
              <img src="./assets/images/dedicated_system_service.webp" alt="Automatización de flujos empresariales" loading="lazy" class="mockup-image" width="700" height="467">
            </div>

            <!-- Service Description -->
            <p class="service-description">
              Eliminamos las tareas de copiar y pegar entre sistemas con flujos automatizados. Tu gente deja de hacer trabajo mecánico y se enfoca en lo que genera valor.
            </p>

            <!-- Service Benefits -->
            <ul class="service-benefits">
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Flujos diseñados para tu operación real</span>
              </li>
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">Conecta todos tus sistemas actuales</span>
              </li>
              <li class="benefit-item">
                <svg class="benefit-icon" viewBox="0 0 20 20" fill="none">
                  <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" />
                  <path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span class="benefit-text">ROI recuperado en 6-8 meses</span>
              </li>
            </ul>

            <!-- Service CTA -->
            <a href="#hero" class="service-cta">
              <span class="cta-text">Saber Más sobre Automatización</span>
              <svg class="cta-arrow" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="5" y1="10" x2="15" y2="10"></line>
                <polyline points="10 5 15 10 10 15"></polyline>
              </svg>
            </a>
          </article>

        </div>

        <!-- Trust Bar Below Services -->
        <div class="services-trust-bar" data-animate="fade-up" data-delay="400">
          <div class="trust-bar-content">
            <div class="trust-bar-item">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
              </svg>
              <span class="trust-bar-text">+500 proyectos completados en Lima</span>
            </div>
            <div class="trust-bar-divider"></div>
            <div class="trust-bar-item">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="2" y1="12" x2="22" y2="12"></line>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
              </svg>
              <span class="trust-bar-text">Primer entregable en 2 semanas</span>
            </div>
            <div class="trust-bar-divider"></div>
            <div class="trust-bar-item">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <path d="M9 12l2 2 4-4"></path>
              </svg>
              <span class="trust-bar-text">0 datos perdidos en migraciones</span>
            </div>
          </div>
        </div>

      </div>
    </section>
