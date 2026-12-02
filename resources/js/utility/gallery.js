const initType12 = (root) => {
    if (root.dataset.ready) return;
    root.dataset.ready = 'true';

    const items = [...root.querySelectorAll('[data-type12-item]')];
    const lightbox = root.querySelector('[data-type12-lightbox]');
    const image = root.querySelector('[data-type12-image]');
    const counter = root.querySelector('[data-type12-counter]');

    if (!items.length || !lightbox || !image) return;

    const total = items.length;
    let current = 0;

    const show = (index) => {
        current = (index + total) % total;

        const source = items[current].querySelector('img');

        image.src = source.currentSrc || source.src;
        image.alt = source.alt;

        if (counter) counter.textContent = `${current + 1} / ${total}`;
    };

    const open = (index) => {
        show(index);
        if (!lightbox.open) lightbox.showModal();
    };

    items.forEach((item, i) => item.addEventListener('click', () => open(i)));

    root.querySelector('[data-type12-prev]')?.addEventListener('click', () => show(current - 1));
    root.querySelector('[data-type12-next]')?.addEventListener('click', () => show(current + 1));
    root.querySelector('[data-type12-close]')?.addEventListener('click', () => lightbox.close());

    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) lightbox.close();
    });

    lightbox.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') show(current + 1);
        if (e.key === 'ArrowLeft') show(current - 1);
    });

    let startX = null;

    lightbox.addEventListener('pointerdown', (e) => {
        startX = e.clientX;
    });

    lightbox.addEventListener('pointerup', (e) => {
        if (startX === null) return;

        const delta = e.clientX - startX;
        startX = null;

        if (Math.abs(delta) > 50) show(current + (delta < 0 ? 1 : -1));
    });

    lightbox.addEventListener('pointercancel', () => {
        startX = null;
    });
};

const initType7 = (root) => {
    if (root.dataset.ready) return;
    root.dataset.ready = 'true';

    const modal = root.querySelector('[data-type7-modal]');
    const image = root.querySelector('[data-type7-modal-img]');
    const caption = root.querySelector('[data-type7-modal-caption]');
    const slider = root.querySelector('[data-type7-slider]');

    if (!modal || !image) return;

    const items = [];

    root.querySelectorAll('[data-type7-open]').forEach((btn) => {
        const index = parseInt(btn.dataset.type7Open, 10);

        if (!items[index]) {
            items[index] = { url: btn.dataset.src, alt: btn.dataset.alt || '' };
        }
    });

    if (!items.length) return;

    const total = items.length;
    let current = 0;

    const autoplay = () => slider?.swiper?.autoplay;

    const show = (index) => {
        current = (index + total) % total;

        image.src = items[current].url;
        image.alt = items[current].alt;
        if (caption) caption.textContent = items[current].alt;
    };

    const open = (index) => {
        show(index);
        autoplay()?.stop();
        if (!modal.open) modal.showModal();
        document.documentElement.style.overflow = 'hidden';
    };

    const close = () => {
        if (modal.open) modal.close();
    };

    modal.addEventListener('close', () => {
        document.documentElement.style.overflow = '';
        autoplay()?.start();
    });

    root.addEventListener('click', (e) => {
        const opener = e.target.closest('[data-type7-open]');
        if (opener) open(parseInt(opener.dataset.type7Open, 10));
    });

    modal.addEventListener('click', (e) => {
        if (e.target.closest('[data-type7-close]')) return close();
        if (e.target.closest('[data-type7-prev]')) return show(current - 1);
        if (e.target.closest('[data-type7-next]')) return show(current + 1);

        if (!e.target.closest('img')) close();
    });

    modal.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') show(current + 1);
        if (e.key === 'ArrowLeft') show(current - 1);
    });
};

const boot = () => {
    document.querySelectorAll('[data-type7]').forEach(initType7);
    document.querySelectorAll('[data-type12]').forEach(initType12);
};

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();