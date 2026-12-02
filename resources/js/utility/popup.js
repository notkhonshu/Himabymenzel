(function () {
    function setOpen(el, open) {
        el.dataset.open = open ? 'true' : 'false';
        el.style.visibility = open ? 'visible' : 'hidden';
        el.style.opacity = open ? '1' : '0';
        el.style.transform = open ? 'translateY(0)' : 'translateY(1.5rem)';
    }

    function bind(el) {
        if (el.dataset.popupBound) return;
        el.dataset.popupBound = 'true';

        var key = 'popup_dismissed_' + el.id;
        var remember = el.dataset.popupRemember === '1';
        var delay = parseInt(el.dataset.popupDelay, 10) || 0;
        var closeBtn = el.querySelector('[data-popup-close]');
        var dismissed = false;

        try {
            dismissed = remember && sessionStorage.getItem(key) === '1';
        } catch (e) {}

        if (dismissed) {
            el.remove();
            return;
        }

        if (el.parentElement !== document.body) {
            document.body.appendChild(el);
        }

        setTimeout(function () {
            setOpen(el, true);
        }, delay);

        if (!closeBtn) return;

        closeBtn.addEventListener('click', function () {
            setOpen(el, false);

            try {
                if (remember) sessionStorage.setItem(key, '1');
            } catch (e) {}

            setTimeout(function () {
                el.remove();
            }, 500);
        });
    }

    function init() {
        document.querySelectorAll('[data-popup-type1]').forEach(bind);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();