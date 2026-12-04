(() => {
  const hero = document.querySelector('[data-hero]');
  if (!hero) return;

  const stage = hero.querySelector('[data-hero-stage]');
  const logo = hero.querySelector('[data-hero-logo]');
  const logoImg = logo ? logo.querySelector('img') : null;
  const media = hero.querySelector('[data-hero-media]');
  if (!stage || !logo || !media) return;

  // Target docked logo dimensions (bottom-left corner)
  const TARGET_LOGO_WIDTH = 303;
  const TARGET_LOGO_HEIGHT = 125;

  // SVG proportions (viewBox 1020.72 x 426.51)
  const DEFAULT_LOGO_RATIO = 426.51 / 1020.72;

  let metrics = null;
  let rafId = null;

  function getMargin() {
    const val = getComputedStyle(document.documentElement).getPropertyValue('--grid-margin');
    const parsed = parseFloat(val);
    return Number.isFinite(parsed) ? parsed : 12;
  }

  function measure() {
    const margin = getMargin();
    const stageWidth = stage.clientWidth;
    const vh = stage.clientHeight || window.innerHeight;
    const innerWidth = Math.max(0, stageWidth - margin * 2);

    const ratio = (logoImg && logoImg.naturalWidth > 0 && logoImg.naturalHeight > 0)
      ? logoImg.naturalHeight / logoImg.naturalWidth
      : DEFAULT_LOGO_RATIO;

    const startHeight = innerWidth * ratio;
    const mediaHeight = media.getBoundingClientRect().height || (innerWidth * 715 / 1416);

    // Fit cleanly into 303 x 125 px while maintaining exact vector aspect ratio
    const endWidth = Math.min(TARGET_LOGO_WIDTH, innerWidth);
    const scaleX = innerWidth > 0 ? endWidth / innerWidth : 1;
    const scaleY = startHeight > 0 ? Math.min(TARGET_LOGO_HEIGHT, startHeight) / startHeight : 1;
    const endScale = Math.min(scaleX, scaleY);
    const endHeight = startHeight * endScale;

    // Logo starts vertically centered over the Hero image (relative to top: margin)
    const logoStartTranslateY = Math.max(0, (mediaHeight - startHeight) / 2);

    // Logo docks at bottom-left corner (margin from left, margin from bottom)
    const logoEndTranslateY = Math.max(0, vh - margin * 2 - endHeight);

    const scrollRange = Math.max(1, hero.offsetHeight - vh);

    // Keep fixed logo width matched exactly to stage inner width (scrollbar-safe)
    logo.style.width = `${innerWidth}px`;

    metrics = {
      logoStartTranslateY,
      logoEndTranslateY,
      endScale,
      scrollRange,
    };
  }

  function render() {
    rafId = null;
    if (!metrics) measure();

    const rect = hero.getBoundingClientRect();
    const rawProgress = -rect.top / metrics.scrollRange;
    const p = Math.min(1, Math.max(0, rawProgress));

    // Shrink logo from full-width center of hero image down to 303x125 at bottom-left, then stay docked
    const currentScale = 1 + (metrics.endScale - 1) * p;
    const currentY = metrics.logoStartTranslateY + (metrics.logoEndTranslateY - metrics.logoStartTranslateY) * p;
    logo.style.transform = `translate3d(0, ${currentY.toFixed(2)}px, 0) scale(${currentScale.toFixed(5)})`;

    // Enable click-to-top once docked (header is already visible from the start)
    document.body.classList.toggle('is-hero-complete', p >= 0.99);
  }

  function scheduleRender() {
    if (rafId === null) {
      rafId = window.requestAnimationFrame(render);
    }
  }

  function onResize() {
    measure();
    render();
  }

  // Clicking the docked logo on the homepage smoothly returns to top
  logo.addEventListener('click', (event) => {
    if (document.body.classList.contains('is-hero-complete') && window.scrollY > 0) {
      event.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  });

  window.addEventListener('scroll', scheduleRender, { passive: true });
  window.addEventListener('resize', onResize, { passive: true });

  if (logoImg && !logoImg.complete) {
    logoImg.addEventListener('load', onResize, { once: true });
  }

  measure();
  render();
})();
