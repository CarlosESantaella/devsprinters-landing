/**
 * SOLUTION SECTION V2 - Scroll-Triggered Animations
 *
 * Uses Intersection Observer API for performant scroll animations
 * Adds "is-visible" class when elements enter viewport
 * Respects prefers-reduced-motion accessibility preference
 */

(function() {
  'use strict';

  // Check for reduced motion preference
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (prefersReducedMotion) {
    // If user prefers reduced motion, make all elements visible immediately
    document.querySelectorAll('[data-animate]').forEach(el => {
      el.classList.add('is-visible');
    });
    return;
  }

  // Intersection Observer configuration
  const observerOptions = {
    root: null, // viewport
    rootMargin: '-10% 0px -10% 0px', // Trigger when element is 10% into viewport
    threshold: 0.1 // Trigger when 10% of element is visible
  };

  // Callback function when elements intersect
  const observerCallback = (entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // Add is-visible class to trigger CSS animation
        entry.target.classList.add('is-visible');

        // Optional: Stop observing after animation (one-time animation)
        // Uncomment next line if you want animations to trigger only once
        // observer.unobserve(entry.target);
      } else {
        // Optional: Remove class when element leaves viewport (repeating animations)
        // Uncomment next line if you want animations to repeat on scroll
        // entry.target.classList.remove('is-visible');
      }
    });
  };

  // Create the observer
  const observer = new IntersectionObserver(observerCallback, observerOptions);

  // Observe all elements with [data-animate] attribute
  const animatedElements = document.querySelectorAll('[data-animate]');

  animatedElements.forEach(element => {
    observer.observe(element);
  });

  // Optional: Re-observe elements if new content is dynamically added
  window.observeSolutionAnimations = function() {
    const newElements = document.querySelectorAll('[data-animate]:not(.is-visible)');
    newElements.forEach(element => {
      observer.observe(element);
    });
  };

})();
