/**
 * QELM GSAP Initialisation
 * Conditionally loaded on pages with motion widgets.
 * Handles ScrollTrigger defaults and prefers-reduced-motion.
 */
document.addEventListener('DOMContentLoaded', function () {
  if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  // Global ScrollTrigger defaults
  ScrollTrigger.defaults({
    start: 'top 85%',
    toggleActions: 'play none none none',
  });

  // Reduced motion: kill all ScrollTrigger instances
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    gsap.globalTimeline.timeScale(100);
    ScrollTrigger.getAll().forEach(function (t) {
      t.kill();
    });
  }
});