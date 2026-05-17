# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**DevSprinters Landing Page** - Professional landing page optimized for lead capture with enterprise-level SEO.

- **Environment**: Laragon (WAMP stack - Windows, Apache, MySQL, PHP)
- **Technology**: Static HTML/CSS/JavaScript (Vanilla, no frameworks)
- **Purpose**: Landing page optimizada para conversión con las mejores prácticas de SEO y performance
- **Target**: Captura de leads mediante formulario de contacto

## Technology Stack

- **HTML5**: Estructura semántica completa con meta tags enterprise y 5 schemas JSON-LD
- **CSS3**: Sistema modular con variables CSS, glassmorphism, y animaciones
- **Vanilla JavaScript**: Sin frameworks - critical.js, app.js, form-validation.js, faq.js
- **SEO**: Schema.org, Open Graph, Twitter Cards, geo-targeting
- **Performance**: CSS crítico inline, preload, lazy loading, Intersection Observer

## Project Structure

```
devsprinters-landing/
├── index.html                # Página principal con SEO enterprise
├── gracias.html             # Página de agradecimiento post-formulario
├── sitemap.xml              # Mapa del sitio
├── robots.txt               # Control de crawlers
├── assets/
│   ├── css/
│   │   ├── styles.css       # CSS principal que importa módulos
│   │   └── modules/
│   │       ├── _variables.css    # Sistema de diseño (colores, tipografía, espaciado)
│   │       ├── _base.css         # Reset + estilos globales
│   │       ├── _animations.css   # Keyframes (fadeInUp, pulse, bounce)
│   │       ├── _navbar.css       # Navbar con glassmorphism
│   │       ├── _hero.css         # Hero section con overlay gradiente
│   │       ├── _services.css     # Cards de servicios premium
│   │       ├── _testimonials.css # Testimonios
│   │       ├── _portfolio.css    # Portafolio
│   │       ├── _faq.css          # Acordeón FAQ
│   │       ├── _contact.css      # Formulario optimizado
│   │       ├── _footer.css       # Footer 4 columnas
│   │       └── _whatsapp.css     # Botón flotante WhatsApp
│   ├── js/
│   │   ├── critical.js           # Navbar scroll, burger menu, smooth scroll
│   │   ├── app.js                # Intersection Observer, animaciones
│   │   ├── form-validation.js    # Validación real-time + envío
│   │   └── faq.js                # Acordeón FAQ con ARIA
│   ├── images/
│   │   ├── hero/                 # Background hero
│   │   ├── services/             # Íconos SVG servicios
│   │   ├── portfolio/            # Screenshots proyectos
│   │   └── devsprinters-banner.webp
│   ├── icons/                    # Íconos SVG
│   └── logos/                    # Logos corporativos
└── CLAUDE.md                # Este archivo
```

## Design System (CSS Variables)

### Paleta de Colores Corporativos

Del logo DevSprinters:
- **Azul oscuro primario**: `#1d3645`, `#2d4a5f`
- **Naranja secundario**: `#ed6e13`, `#ff8533`
- **Amarillo acento**: `#ffe001`
- **Azul cielo**: `#a1c6d4`
- **Grises**: `#f5f5f7`, `#e8e8ed`, `#6e6e73`

### Tipografía

- **Display (títulos)**: `-apple-system, BlinkMacSystemFont, 'SF Pro Display', Montserrat, sans-serif`
- **Body (texto)**: `-apple-system, BlinkMacSystemFont, 'SF Pro Text', Roboto, sans-serif`
- **Tamaños**: Escala modular de 0.75rem a 6rem con `clamp()` responsive

### Espaciado

Múltiplos de 8px: `4px, 8px, 16px, 24px, 32px, 48px, 64px, 96px, 128px`

### Efectos Premium

- **Glassmorphism**: `backdrop-filter: saturate(180%) blur(40px)`
- **Bordes redondeados**: `1rem` a `2rem` (16px a 32px)
- **Sombras sutiles**: Sistema estratificado de shadows
- **Transiciones suaves**: `cubic-bezier(0.25, 0.46, 0.45, 0.94)`

## Key Components

### 1. Navbar con Glassmorphism

**Estado inicial**: Transparente
**Al scroll (is-scrolled)**:
- Fondo: `rgba(29, 54, 69, 0.55)` con blur 40px
- Border-radius: `2rem` (forma ovalada)
- Ancho: 80% del viewport
- Sombra con highlight interno

**Código clave**: `assets/css/modules/_navbar.css:29-44`

### 2. Hero Section

- **Background**: devsprinters-banner.webp con overlay gradiente (optimizado)
- **Overlay**: `linear-gradient(135deg, rgba(29, 54, 69, 0.95) 0%, rgba(161, 198, 212, 0.3) 100%)`
- **H1**: "Transformamos Ideas en Experiencias Digitales"
- **CTAs**: Primario (naranja gradiente) + Secundario (glassmorphism)
- **Stats**: 50+ Proyectos | 5+ Años | 100% Satisfacción

**Código clave**: `assets/css/modules/_hero.css`

### 3. Services Cards

- **Grid**: 3 columnas responsive
- **Cards**: Fondo `rgba(255, 255, 255, 0.7)` con blur 20px
- **Hover**: `translateY(-8px)` + sombra aumentada
- **Feature tags**: Pills uppercase con hover naranja

**Código clave**: `assets/css/modules/_services.css`

### 4. Formulario de Contacto

**Campos**:
1. Nombre completo *
2. Email * (validación regex)
3. Teléfono * (min 9 dígitos)
4. Servicio de interés * (dropdown)
5. Mensaje *
6. Checkbox privacidad *

**Validación**: Tiempo real con blur + input events
**Submit**: Redirección a gracias.html

**Código clave**: `assets/js/form-validation.js`

### 5. FAQ Acordeón

- Click para expandir/colapsar
- Solo uno abierto a la vez
- ARIA attributes completos
- Icono chevron animado

**Código clave**: `assets/js/faq.js`

## SEO Enterprise

### Meta Tags

- **Title**: 50-60 caracteres optimizado
- **Description**: 150-160 caracteres con emojis ⭐ ✓
- **Geo-targeting**: `geo.region: PE-LIM`, `geo.placename: Lima, Perú`
- **Open Graph**: Facebook, LinkedIn optimizado
- **Twitter Cards**: summary_large_image

### Schema.org JSON-LD (5 schemas)

1. **Organization Schema**: Nombre, logo, contacto
2. **Service Schema (x3)**: Web, E-commerce, ERP/CRM
3. **FAQPage Schema**: 6 preguntas frecuentes
4. **AggregateRating Schema**: 4.9/5 basado en 50 reviews

**Código clave**: `index.html:555-679` (final del archivo)

## JavaScript Architecture

### critical.js (Carga síncrona)

- Navbar scroll con `requestAnimationFrame`
- Burger menu toggle con ARIA
- Smooth scroll para anchors internos

### app.js (Defer)

- Intersection Observer para animaciones fadeInUp
- Staggered animations (delay 100ms entre cards)
- Active link en navbar según scroll position

### form-validation.js (Defer)

- Validación en tiempo real (blur + input events)
- Regex para email y phone
- Submit handler con loading state
- Redirección a gracias.html

### faq.js (Defer)

- Acordeón: solo uno abierto a la vez
- ARIA attributes (aria-expanded)
- Animación suave

## Performance Optimizations

- **CSS crítico inline**: Variables, navbar, hero básico en `<head>`
- **Preload**: Hero background image con `fetchpriority="high"`
- **Lazy loading**: Todas las imágenes excepto hero con `loading="lazy"`
- **Intersection Observer**: Para animaciones on-scroll eficientes
- **Google Analytics diferido**: `requestIdleCallback` después de 1s

## Development Workflow

### Para trabajar en este proyecto:

```bash
# 1. Abrir en navegador
# Simplemente abre index.html en tu navegador
# O usa Laragon para servir el proyecto

# 2. Modificar estilos
# Los estilos están en assets/css/modules/
# El archivo principal styles.css los importa todos

# 3. Modificar JavaScript
# Los scripts están en assets/js/
# Todos se cargan con defer excepto critical.js

# 4. Testing
# Abrir index.html en múltiples navegadores
# Probar responsive (mobile, tablet, desktop)
# Validar formulario y navegación
```

### Archivos a modificar según la tarea:

- **Cambiar colores/tipografía**: `assets/css/modules/_variables.css`
- **Modificar navbar**: `assets/css/modules/_navbar.css` + `assets/js/critical.js`
- **Editar hero**: `assets/css/modules/_hero.css`
- **Actualizar servicios**: `index.html:267-380` + `assets/css/modules/_services.css`
- **Modificar formulario**: `index.html:664-751` + `assets/js/form-validation.js`
- **Cambiar FAQ**: `index.html:584-663` + `assets/js/faq.js`

## Conversion Strategy

### Flujo del Usuario

```
ENTRADA → Hero impactante → Servicios → Prueba Social (Testimonios)
→ Portafolio (credibilidad) → FAQ (resolver objeciones)
→ CONVERSIÓN (Formulario) → gracias.html
```

### CTAs Estratégicos (7 ubicaciones)

1. **Hero Primary**: "Solicitar Cotización Gratis" (above the fold)
2. **Hero Secondary**: "Ver Proyectos"
3. **Navbar**: "Cotización Gratis" (sticky, siempre visible)
4. **Services**: 3 CTAs "Cotizar [Servicio Específico]"
5. **Footer**: Links a contacto
6. **WhatsApp Flotante**: Siempre visible bottom-right

## Responsive Design

### Breakpoints

- **Mobile**: < 640px (base)
- **Tablet**: ≥ 768px
- **Desktop**: ≥ 1024px
- **Large Desktop**: ≥ 1440px

### Mobile-First Approach

```css
/* Mobile por defecto */
.services-grid {
  grid-template-columns: 1fr;
}

/* Tablet */
@media (min-width: 768px) {
  grid-template-columns: repeat(2, 1fr);
}

/* Desktop */
@media (min-width: 1024px) {
  grid-template-columns: repeat(3, 1fr);
}
```

## Accessibility (WCAG AA)

- **Contraste**: Mínimo 4.5:1 para texto normal
- **Skip Links**: Saltar a contenido principal
- **ARIA Labels**: Navegación, botones, formulario
- **Keyboard Navigation**: Focus visible, tab index apropiado
- **Alt Text**: Descriptivo para todas las imágenes
- **Touch Targets**: Mínimo 44x44px

## Branding Assets

- **Logos disponibles**: `assets/logos/`
  - `devsprinter_logo_bg_white.webp` (navbar, footer)
  - `devsprinter_logo_only.png` (favicon, OG image)
  - `logo-bg-white.png`
- **Imágenes**: `assets/images/`
  - `devsprinters-banner.webp` (hero background - optimizado WebP)
  - `icon-dev.png` (código symbol)

## Important Notes

- **Mantener uniformidad**: Seguir el sistema de diseño en _variables.css
- **No modificar estructura HTML**: Las secciones tienen IDs específicos para navegación
- **JavaScript vanilla**: No agregar frameworks pesados
- **Performance-first**: Optimizar imágenes, lazy loading, preload estratégico
- **Mobile-first**: Siempre probar responsive
- **SEO critical**: No modificar schemas JSON-LD sin validar en schema.org

## Referencias Externas

- Sitio de referencia: `C:\laragon\www\devsprinters-redesign\`
- Live site: https://devsprinters.site
- Schema validator: https://validator.schema.org/
- W3C HTML validator: https://validator.w3.org/
