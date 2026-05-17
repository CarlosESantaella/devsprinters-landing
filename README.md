# DevSprinters Landing Page

Landing page profesional optimizada para captura de leads con SEO enterprise-level.

🌐 **Live site**: [https://devsprinters.site](https://devsprinters.site)

## 🚀 Tecnologías

- **HTML5** - Estructura semántica con meta tags enterprise y 5 schemas JSON-LD
- **CSS3** - Sistema modular con variables CSS, glassmorphism y animaciones
- **Vanilla JavaScript** - Sin frameworks (critical.js, app.js, form-validation.js, faq.js)
- **PHP** - Procesamiento de formularios y leads
- **SEO** - Schema.org, Open Graph, Twitter Cards, geo-targeting Lima, Perú

## 📁 Estructura

```
devsprinters-landing/
├── index.php                # Página principal con SEO enterprise
├── gracias.html             # Página de agradecimiento post-formulario
├── lead.php                 # Procesador de leads del formulario
├── sitemap.xml              # Mapa del sitio
├── sitemap-images.xml       # Sitemap de imágenes
├── robots.txt               # Control de crawlers
├── manifest.json            # PWA manifest
├── sw.js                    # Service Worker (offline support)
├── offline.html             # Página offline PWA
├── assets/
│   ├── css/
│   │   ├── styles.css       # CSS principal
│   │   └── modules/         # Módulos CSS (variables, navbar, hero, etc.)
│   ├── js/                  # Scripts vanilla JS
│   ├── images/              # Imágenes optimizadas (WebP)
│   ├── icons/               # Íconos SVG
│   ├── logos/               # Logos corporativos
│   └── favicons/            # Favicons multi-dispositivo
└── includes/
    ├── partials/            # Componentes reutilizables
    └── sections/            # Secciones de la página
```

## 🎨 Sistema de Diseño

### Paleta de Colores

- **Azul oscuro primario**: `#1d3645`, `#2d4a5f`
- **Naranja secundario**: `#ed6e13`, `#ff8533`
- **Amarillo acento**: `#ffe001`
- **Azul cielo**: `#a1c6d4`

### Características Visuales

- Glassmorphism con `backdrop-filter: blur()`
- Bordes redondeados (1rem - 2rem)
- Animaciones suaves con `cubic-bezier`
- Mobile-first responsive design

## ⚡ Performance

- CSS crítico inline en `<head>`
- Preload de hero image con `fetchpriority="high"`
- Lazy loading de imágenes
- Intersection Observer para animaciones eficientes
- Google Analytics diferido con `requestIdleCallback`
- Service Worker para soporte offline

## 🔍 SEO Enterprise

- **5 Schemas JSON-LD**: Organization, Service (x3), FAQPage, AggregateRating
- **Meta tags optimizados**: Title 50-60 caracteres, description 150-160
- **Geo-targeting**: Lima, Perú
- **Open Graph + Twitter Cards** para redes sociales
- **Sitemap XML** con imágenes

## 🎯 Estrategia de Conversión

Flujo del usuario optimizado:

```
ENTRADA → Hero impactante → Servicios → Prueba Social
→ Portafolio → FAQ → CONVERSIÓN (Formulario) → gracias.html
```

**7 CTAs estratégicos**: Hero (x2), Navbar, Services (x3), Footer, WhatsApp flotante

## ♿ Accesibilidad (WCAG AA)

- Contraste mínimo 4.5:1
- Skip links para navegación por teclado
- ARIA labels completos
- Touch targets mínimo 44x44px
- Alt text descriptivo

## 🛠️ Desarrollo

Proyecto desarrollado para entorno **Laragon** (WAMP stack en Windows).

```bash
# Servir con Laragon o cualquier servidor PHP
# Abrir: http://devsprinters-landing.test
```

## 📄 Licencia

© 2026 DevSprinters. Todos los derechos reservados.
