export function initType3() {
    document.querySelectorAll('[data-type3]').forEach((root) => {
        if (root.dataset.type3Bound) return;
        root.dataset.type3Bound = 'true';

        const panels = Array.from(root.querySelectorAll('[data-room]'));

        const activate = (target) => {
            panels.forEach((panel) => {
                panel.dataset.active = String(panel === target);
            });
        };

        panels.forEach((panel) => {
            panel.addEventListener('mouseenter', () => activate(panel));
            panel.addEventListener('focusin', () => activate(panel));
            panel.addEventListener('click', () => activate(panel));
        });
    });
}

const initType5 = (root) => {
    const stage = root.querySelector('[data-type5-stage]');
    const slides = [...root.querySelectorAll('[data-type5-slide]')];
    const tabs = [...root.querySelectorAll('[data-type5-tab]')];
    const counter = root.querySelector('[data-type5-counter]');

    if (!stage || slides.length < 2 || root.dataset.ready) return;

    root.dataset.ready = 'true';

    const total = slides.length;
    const pad = (n) => String(n).padStart(2, '0');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let current = 0;
    let busy = false;
    let queued = null;
    let layer = 1;

    const sync = (index) => {
        tabs.forEach((tab, i) => tab.classList.toggle('is-active', i === index));
        slides.forEach((slide, i) => slide.setAttribute('aria-hidden', i === index ? 'false' : 'true'));
        if (counter) counter.textContent = `${pad(index + 1)} / ${pad(total)}`;
    };

    // Go straight to the target slide, never passing through the ones in between
    const go = (target) => {
        const index = ((target % total) + total) % total;

        if (busy) {
            queued = index;
            return;
        }

        if (index === current) return;

        const from = slides[current];
        const to = slides[index];
        const direction = target > current ? 1 : -1;

        current = index;
        sync(index);

        if (!window.gsap) {
            from.classList.add('invisible');
            to.classList.remove('invisible');
            return;
        }

        busy = true;
        layer += 1;

        const fromContent = from.querySelector('[data-type5-content]');
        const toContent = to.querySelector('[data-type5-content]');
        const toImg = to.querySelector('[data-type5-img]');

        gsap.set(to, {
            zIndex: layer,
            autoAlpha: 1,
            clipPath: direction > 0 ? 'inset(0% 0% 0% 100%)' : 'inset(0% 100% 0% 0%)',
        });
        gsap.set(toImg, { scale: 1.2 });
        gsap.set(toContent, { y: 40, autoAlpha: 0 });

        const tl = gsap.timeline({
            defaults: { ease: 'power3.inOut' },
            onComplete: () => {
                gsap.set(from, { autoAlpha: 0 });
                gsap.set(fromContent, { y: 0, autoAlpha: 1 });
                busy = false;

                // A click arrived during the animation: jump to it directly
                if (queued !== null) {
                    const next = queued;
                    queued = null;
                    if (next !== current) go(next);
                }
            },
        });

        tl.to(fromContent, { y: -30, autoAlpha: 0, duration: 0.5, ease: 'power2.in' }, 0)
            .to(to, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.1 }, 0)
            .to(toImg, { scale: 1, duration: 1.6, ease: 'power3.out' }, 0)
            .to(toContent, { y: 0, autoAlpha: 1, duration: 0.8, ease: 'power3.out' }, 0.55);

        if (reduceMotion) tl.timeScale(100);
    };

    sync(0);

    tabs.forEach((tab, i) => tab.addEventListener('click', () => go(i)));

    root.querySelector('[data-type5-prev]')?.addEventListener('click', () => go(current - 1));
    root.querySelector('[data-type5-next]')?.addEventListener('click', () => go(current + 1));

    // Swipe / drag
    let startX = null;

    stage.addEventListener('pointerdown', (e) => {
        startX = e.clientX;
    });

    stage.addEventListener('pointerup', (e) => {
        if (startX === null) return;
        const delta = e.clientX - startX;
        startX = null;
        if (Math.abs(delta) > 50) go(current + (delta < 0 ? 1 : -1));
    });

    stage.addEventListener('pointercancel', () => {
        startX = null;
    });

    root.setAttribute('tabindex', '0');
    root.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') go(current + 1);
        if (e.key === 'ArrowLeft') go(current - 1);
    });
};
const initType7 = (root) => {
    const sliderEl = root.querySelector('[data-type7-slider]');

    if (!sliderEl || sliderEl.swiper) return;

    const count = sliderEl.querySelectorAll('.swiper-slide').length;
    const delay = Number(sliderEl.dataset.autoplayDelay) || 3500;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    new Swiper(sliderEl, {
        speed: 900,
        grabCursor: true,
        watchOverflow: false,
        loop: count > 4,
        rewind: count <= 4,
        slidesPerView: 1.3,
        slidesPerGroup: 1,
        spaceBetween: 20,
        autoplay: reduceMotion
            ? false
            : {
                delay,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
        breakpoints: {
            640: { slidesPerView: 2 },
            768: { slidesPerView: 3 },
            1024: { slidesPerView: 4 },
        },
    });
};

const initType14 = (root) => {
    const sliderEl = root.querySelector('[data-type14-swiper]');

    if (!sliderEl || sliderEl.swiper) return;

    const prevEl = root.querySelector('[data-type14-prev]');
    const nextEl = root.querySelector('[data-type14-next]');

    new Swiper(sliderEl, {
        speed: 700,
        grabCursor: true,
        watchOverflow: true,
        slidesPerView: 1.15,
        spaceBetween: 16,
        navigation: prevEl && nextEl ? { prevEl, nextEl } : false,
        breakpoints: {
            768: { slidesPerView: 2.2, spaceBetween: 24 },
            1024: { slidesPerView: 3, spaceBetween: 28 },
        },
    });
};


document.querySelectorAll('[data-type3]').forEach(initType3);
document.querySelectorAll('[data-type5]').forEach(initType5);
document.querySelectorAll('[data-type7]').forEach(initType7);
document.querySelectorAll('[data-type14]').forEach(initType14);