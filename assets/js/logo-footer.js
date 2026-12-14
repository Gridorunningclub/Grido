(() => {
  const target = document.querySelector('.footer-col-3 .footer-text--bottom')
    || document.querySelector('.footer-col-4 .footer-text--bottom');
  if (!target) return;

  let rafId = null;

  function getMargin() {
    const val = getComputedStyle(document.documentElement).getPropertyValue('--grid-margin');
    const parsed = parseFloat(val);
    return Number.isFinite(parsed) ? parsed : 12;
  }

  function update() {
    rafId = null;
    const margin = getMargin();
    const uiShift = document.body.classList.contains('is-newsletter-open') ? 32 : 0;
    const naturalBottom = target.getBoundingClientRect().bottom + uiShift;
    const lift = Math.max(0, (window.innerHeight - margin) - naturalBottom);
    document.body.style.setProperty('--logo-footer-lift', `${lift.toFixed(2)}px`);
  }

  function scheduleUpdate() {
    if (rafId === null) {
      rafId = window.requestAnimationFrame(update);
    }
  }

  window.addEventListener('scroll', scheduleUpdate, { passive: true });
  window.addEventListener('resize', scheduleUpdate, { passive: true });
  window.addEventListener('load', scheduleUpdate, { once: true });

  update();
})();
