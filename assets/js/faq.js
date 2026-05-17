/* ================================================= */
/* FAQ.JS - Acordeón de Preguntas Frecuentes */
/* ================================================= */

(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(question => {
      question.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        const answer = this.nextElementSibling;

        // Cerrar todos los demás
        faqQuestions.forEach(q => {
          if (q !== this) {
            q.setAttribute('aria-expanded', 'false');
            q.classList.remove('active');
            const otherAnswer = q.nextElementSibling;
            if (otherAnswer) {
              otherAnswer.setAttribute('hidden', '');
            }
          }
        });

        // Toggle actual
        if (isExpanded) {
          this.setAttribute('aria-expanded', 'false');
          this.classList.remove('active');
          answer.setAttribute('hidden', '');
        } else {
          this.setAttribute('aria-expanded', 'true');
          this.classList.add('active');
          answer.removeAttribute('hidden');
        }
      });
    });
  });

})();
