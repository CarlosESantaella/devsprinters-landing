/* ================================================= */
/* FORM-VALIDATION.JS - Hero Lead Form 2 PASOS        */
/* Paso 1: nombre + email (lead capture)              */
/* Paso 2: 4 preguntas calificadoras (qualification)  */
/* Endpoint: POST /api/leads (mismo, distinguido por  */
/* el campo `step`)                                   */
/* ================================================= */

(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('heroLeadForm');
    if (!form) return;

    var step1 = form.querySelector('[data-form-step="1"]');
    var step2 = form.querySelector('[data-form-step="2"]');
    var step1Submit = form.querySelector('[data-step1-submit]');
    var step2Submit = form.querySelector('[data-step2-submit]');
    var step2Back = form.querySelector('[data-step2-back]');

    var nameInput = form.querySelector('#hero-name');
    var emailInput = form.querySelector('#hero-email');
    var errorBanner = document.getElementById('heroFormError');

    // Estado de paso 1 (se mantiene en cierre durante toda la sesión).
    var leadToken = null;
    var step1Submitted = false;

    // Capturar UTMs y URLs al cargar
    var params = new URLSearchParams(window.location.search);
    var utmFields = {
      'hero-utm-source': params.get('utm_source'),
      'hero-utm-medium': params.get('utm_medium'),
      'hero-utm-campaign': params.get('utm_campaign')
    };
    Object.keys(utmFields).forEach(function(id) {
      var el = document.getElementById(id);
      if (el && utmFields[id]) el.value = utmFields[id];
    });

    var landingEl = document.getElementById('hero-landing-url');
    var referrerEl = document.getElementById('hero-referrer-url');
    if (landingEl) landingEl.value = window.location.href;
    if (referrerEl) referrerEl.value = document.referrer || '';

    // Validación en tiempo real de inputs paso 1
    var requiredInputs = [nameInput, emailInput];
    requiredInputs.forEach(function(input) {
      if (!input) return;
      input.addEventListener('blur', function() { validateField(this); });
      input.addEventListener('input', function() {
        if (this.classList.contains('error')) validateField(this);
      });
    });

    // Submit del form (delega entre paso 1 y paso 2 según cuál esté visible)
    form.addEventListener('submit', async function(e) {
      e.preventDefault();
      hideError();

      var step2Visible = step2 && !step2.hasAttribute('hidden');
      if (step2Visible) {
        await handleStep2Submit();
      } else {
        await handleStep1Submit();
      }
    });

    // Botón "Volver" en paso 2
    if (step2Back) {
      step2Back.addEventListener('click', function() {
        showStep(1);
        hideError();
      });
    }

    /* ============================================
       PASO 1: lead capture (nombre + email)
       ============================================ */
    async function handleStep1Submit() {
      // Validar campos
      var isValid = true;
      requiredInputs.forEach(function(input) {
        if (input && !validateField(input)) isValid = false;
      });
      if (!isValid) return;

      var originalHTML = step1Submit.innerHTML;
      step1Submit.disabled = true;
      step1Submit.innerHTML = '<span class="btn-spinner"></span><span class="btn-text">Enviando...</span>';

      try {
        // reCAPTCHA token
        var recaptchaToken = '';
        if (typeof grecaptcha !== 'undefined' && grecaptcha.execute) {
          try {
            recaptchaToken = await grecaptcha.execute('6LdTmHcsAAAAAPagIv2GMyueo_x-ilDE88VJnAyc', { action: 'submit_lead' });
          } catch (recaptchaError) {
            console.warn('reCAPTCHA error:', recaptchaError);
          }
        }
        if (!recaptchaToken) {
          if (typeof loadRecaptcha === 'function') loadRecaptcha();
          throw new Error('Verificando seguridad. Por favor intenta de nuevo en unos segundos.');
        }

        // Generar lead_token (UUID v4) si no existe
        if (!leadToken) leadToken = generateUuid();

        var payload = {
          step: 1,
          lead_token: leadToken,
          full_name: nameInput.value.trim(),
          email: emailInput.value.trim(),
          recaptcha_token: recaptchaToken,
          channel: 'web_form',
          landing_url: window.location.href,
          referrer_url: document.referrer || ''
        };
        var utmSource = params.get('utm_source');
        var utmMedium = params.get('utm_medium');
        var utmCampaign = params.get('utm_campaign');
        if (utmSource) payload.utm_source = utmSource;
        if (utmMedium) payload.utm_medium = utmMedium;
        if (utmCampaign) payload.utm_campaign = utmCampaign;

        console.log('[LEAD-FORM] STEP 1 → POST', { lead_token: leadToken, full_name: payload.full_name, email: payload.email });

        var response = await fetch('https://crm.devsprinters.site/api/leads', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify(payload)
        });

        var rawText = await response.text();
        var responseBody = null;
        try { responseBody = rawText ? JSON.parse(rawText) : null; } catch (e) { responseBody = { _raw: rawText }; }

        console.log('[LEAD-FORM] STEP 1 ← response', { status: response.status, ok: response.ok, body: responseBody });

        if (!response.ok) {
          throw new Error((responseBody && responseBody.message) || 'Error al enviar. Intenta de nuevo.');
        }

        // Lead capturado en paso 1.
        step1Submitted = true;
        console.log('[LEAD-FORM] STEP 1 OK, avanzando a paso 2');

        // Meta Pixel: evento custom de paso 1. Si el Pixel todavía no se
        // cargó (lazy-loaded), lo forzamos antes de disparar el evento.
        if (typeof fbq !== 'function' && typeof window.__loadMetaPixel === 'function') {
          window.__loadMetaPixel();
        }
        if (typeof fbq === 'function') {
          fbq('trackCustom', 'LeadStep1', {
            content_name: 'Hero Lead Form Step 1',
            content_category: 'Lead Capture',
            lead_token: leadToken
          });
        }

        // Avanzar al paso 2.
        showStep(2);
      } catch (error) {
        showError(error.message || 'Error de conexión. Intenta de nuevo o escríbenos por WhatsApp.');
      } finally {
        step1Submit.disabled = false;
        step1Submit.innerHTML = originalHTML;
      }
    }

    /* ============================================
       PASO 2: qualification (4 preguntas)
       ============================================ */
    async function handleStep2Submit() {
      // Validar que las 4 radios tengan opción seleccionada
      var fields = ['company_stage', 'monthly_revenue', 'budget_range', 'timeline'];
      var answers = {};
      var allAnswered = true;
      fields.forEach(function(name) {
        var checked = form.querySelector('input[name="' + name + '"]:checked');
        if (checked) {
          answers[name] = checked.value;
        } else {
          allAnswered = false;
        }
      });

      if (!allAnswered) {
        showError('Responde las 4 preguntas para continuar.');
        // Highlight visual de fieldsets sin responder
        form.querySelectorAll('[data-qualify-q]').forEach(function(fs) {
          var name = fs.querySelector('input[type="radio"]').name;
          fs.classList.toggle('error', !answers[name]);
        });
        return;
      }

      // Limpiar highlight de error
      form.querySelectorAll('[data-qualify-q]').forEach(function(fs) {
        fs.classList.remove('error');
      });

      var originalHTML = step2Submit.innerHTML;
      step2Submit.disabled = true;
      step2Submit.innerHTML = '<span class="btn-spinner"></span><span class="btn-text">Enviando...</span>';

      var leadScore = computeLeadScore(answers);

      try {
        var payload = Object.assign({
          step: 2,
          lead_token: leadToken,
          lead_score: leadScore
        }, answers);

        console.log('[LEAD-FORM] STEP 2 → POST', payload);

        var response = await fetch('https://crm.devsprinters.site/api/leads', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify(payload)
        });

        var rawText = await response.text();
        var responseBody = null;
        try { responseBody = rawText ? JSON.parse(rawText) : null; } catch (e) { responseBody = { _raw: rawText }; }

        console.log('[LEAD-FORM] STEP 2 ← response', { status: response.status, ok: response.ok, body: responseBody });

        if (!response.ok) {
          throw new Error((responseBody && responseBody.message) || 'No pudimos guardar tus respuestas. Tu contacto ya quedó registrado, te contactaremos.');
        }
        console.log('[LEAD-FORM] STEP 2 OK, redirigiendo a gracias');

        // Meta Pixel: evento custom de calificación + Lead estándar.
        if (typeof fbq !== 'function' && typeof window.__loadMetaPixel === 'function') {
          window.__loadMetaPixel();
        }
        if (typeof fbq === 'function') {
          fbq('trackCustom', 'LeadQualified', {
            content_name: 'Hero Lead Form Qualified',
            content_category: 'Lead Qualified',
            lead_score: leadScore,
            company_stage: answers.company_stage,
            monthly_revenue: answers.monthly_revenue,
            budget_range: answers.budget_range,
            timeline: answers.timeline
          });
          fbq('track', 'Lead', {
            content_name: 'Hero Lead Form',
            content_category: 'Diagnóstico Gratuito',
            lead_score: leadScore
          });
        }

        window.location.href = './gracias?source=hero&qualified=1';
      } catch (error) {
        console.error('[LEAD-FORM] STEP 2 ERROR', { name: error && error.name, message: error && error.message, stack: error && error.stack });
        // Si paso 1 ya guardó el lead, mensaje suave (el lead no se pierde).
        if (step1Submitted) {
          showError('No pudimos guardar tu calificación, pero tu contacto ya está registrado. Te contactaremos pronto. Si quieres priorizarte, escríbenos por WhatsApp.');
        } else {
          showError(error.message || 'Error de conexión. Intenta de nuevo o escríbenos por WhatsApp.');
        }
        step2Submit.disabled = false;
        step2Submit.innerHTML = originalHTML;
      }
    }

    /* ============================================
       UTILIDADES
       ============================================ */
    function showStep(n) {
      if (n === 2) {
        step1.setAttribute('hidden', '');
        step2.removeAttribute('hidden');
        // Scroll suave al primer fieldset (solo si está fuera del viewport).
        var firstQ = step2.querySelector('[data-qualify-q]');
        if (firstQ && typeof firstQ.scrollIntoView === 'function') {
          var rect = firstQ.getBoundingClientRect();
          if (rect.top < 0 || rect.top > window.innerHeight * 0.6) {
            firstQ.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
        }
      } else {
        step2.setAttribute('hidden', '');
        step1.removeAttribute('hidden');
      }
    }

    function computeLeadScore(a) {
      // Disqualified: emprendimientos pre-operativos o presupuesto muy bajo.
      if (a.company_stage === 'pre_company' || a.budget_range === 'lt_8k') {
        return 'disqualified';
      }
      // Hot: empresa establecida + presupuesto alto + timeline corto.
      var hotStage = a.company_stage === 'mature' || a.company_stage === 'growing';
      var hotBudget = a.budget_range === 'gt_30k' || a.budget_range === '15k_30k';
      var hotTime = a.timeline === 'urgent_30d' || a.timeline === '1_3m';
      if (hotStage && hotBudget && hotTime) return 'hot';
      // Warm: budget razonable y timeline definido.
      var warmBudget = hotBudget || a.budget_range === '8k_15k';
      if (warmBudget && a.timeline !== 'exploring') return 'warm';
      return 'cold';
    }

    function generateUuid() {
      // crypto.randomUUID() está disponible en navegadores modernos; fallback
      // al patrón clásico para máxima compatibilidad.
      if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
        return crypto.randomUUID();
      }
      return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
        var r = (Math.random() * 16) | 0;
        var v = c === 'x' ? r : (r & 0x3) | 0x8;
        return v.toString(16);
      });
    }

    function validateField(field) {
      var errorSpan = field.parentElement.querySelector('.form-error');
      if (!errorSpan) return true;

      var isValid = true;
      var msg = '';

      if (field.hasAttribute('required') && !field.value.trim()) {
        isValid = false;
        msg = 'Este campo es obligatorio';
      } else if (field.type === 'email' && field.value) {
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
          isValid = false;
          msg = 'Email inválido';
        }
      } else if (field.type === 'tel' && field.value) {
        var clean = field.value.replace(/[\s\-\(\)]/g, '');
        if (!/^\+?\d{9,}$/.test(clean)) {
          isValid = false;
          msg = 'Mínimo 9 dígitos';
        }
      }

      if (!isValid) {
        field.classList.add('error');
        errorSpan.textContent = msg;
        errorSpan.style.display = 'block';
      } else {
        field.classList.remove('error');
        errorSpan.textContent = '';
        errorSpan.style.display = 'none';
      }
      return isValid;
    }

    function showError(msg) {
      if (errorBanner) {
        errorBanner.querySelector('p').textContent = msg;
        errorBanner.removeAttribute('hidden');
      }
    }

    function hideError() {
      if (errorBanner) errorBanner.setAttribute('hidden', '');
    }
  });
})();
