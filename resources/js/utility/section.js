const initType1 = (root) => {
    const video = root.querySelector('[data-type1-video]');

    if (!video || root.dataset.type1Bound) return;

    root.dataset.type1Bound = 'true';

    const saveData = navigator.connection?.saveData === true;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (saveData || reduceMotion) return;

    const load = () => {
        video.src = video.dataset.src;
        video.addEventListener('playing', () => {
            video.dataset.ready = 'true';
        }, { once: true });
        video.play().catch(() => {});

        new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) video.play().catch(() => {});
            else video.pause();
        }).observe(root);
    };

    if (document.readyState === 'complete') load();
    else window.addEventListener('load', load, { once: true });
};

document.querySelectorAll('[data-type1]').forEach(initType1);