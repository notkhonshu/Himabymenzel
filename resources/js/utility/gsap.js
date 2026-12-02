const revealConfig = {
  bottom: { prop: 'scaleY', origin: 'top' },
  top: { prop: 'scaleY', origin: 'bottom' },
  left: { prop: 'scaleX', origin: 'right' },
  right: { prop: 'scaleX', origin: 'left' },
};

function getContainerColor(el) {
  let node = el.parentElement;
  while (node) {
    const color = getComputedStyle(node).backgroundColor;
    const isTransparent =
      color === 'transparent' || /rgba\(\s*\d+,\s*\d+,\s*\d+,\s*0\s*\)/.test(color);
    if (!isTransparent) return color;
    node = node.parentElement;
  }
  return getComputedStyle(document.body).backgroundColor || '#000';
}

function initImageReveal() {
  const items = Array.from(document.querySelectorAll('.image-reveal')).filter(
    (el) => el.dataset.revealInit !== 'true'
  );
  if (!items.length) return;

  const { gsap, ScrollTrigger } = window;

  if (!gsap || !ScrollTrigger) {
    console.warn('GSAP / ScrollTrigger belum dimuat dari CDN.');
    items.forEach((el) => (el.style.visibility = 'visible'));
    return;
  }

  gsap.registerPlugin(ScrollTrigger);
  ScrollTrigger.config({ ignoreMobileResize: true });

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isStacked = window.matchMedia('(max-width: 639px)').matches;

  const prepared = items.map((el) => ({
    el,
    cfg: revealConfig[el.dataset.revealDirection] || revealConfig.bottom,
    duration: parseFloat(el.dataset.revealDuration) || 1.2,
    delay: isStacked ? 0 : parseFloat(el.dataset.revealDelay) || 0,
    color: reduceMotion ? null : el.dataset.revealColor || getContainerColor(el),
    isStatic: reduceMotion ? false : getComputedStyle(el).position === 'static',
  }));

  prepared.forEach(({ el, cfg, duration, delay, color, isStatic }) => {
    el.dataset.revealInit = 'true';

    if (reduceMotion) {
      gsap.set(el, { autoAlpha: 1 });
      return;
    }

    if (isStatic) el.style.position = 'relative';

    const cover = document.createElement('div');
    cover.className = 'image-reveal__cover';
    cover.setAttribute('aria-hidden', 'true');
    Object.assign(cover.style, {
      position: 'absolute',
      inset: '-1px',
      zIndex: '2',
      pointerEvents: 'none',
      willChange: 'transform',
      backgroundColor: color,
    });
    el.appendChild(cover);

    gsap.set(el, { autoAlpha: 1 });
    gsap.set(cover, { [cfg.prop]: 1, transformOrigin: cfg.origin });

    gsap.to(cover, {
      [cfg.prop]: 0,
      duration,
      delay,
      ease: 'power3.inOut',
      scrollTrigger: { trigger: el, start: 'top 85%', once: true },
      onComplete: () => cover.remove(),
    });
  });
}

function boot() {
  initImageReveal();
  window.addEventListener('load', () => window.ScrollTrigger?.refresh(), { once: true });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot);
} else {
  boot();
}

export { initImageReveal };