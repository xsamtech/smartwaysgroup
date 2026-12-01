(() => {
    const theme = document.querySelector('.editorial-theme');
    const root = document.documentElement;
    const backTop = document.querySelector('.editorial-back-top');
    const pointer = document.querySelector('.editorial-pointer');
    const slides = document.querySelector('[data-editorial-slides]');
    const homeHeader = document.querySelector('.editorial-home .site-header');
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');

    // Theme is shared across editorial pages and language switches.
    theme.setAttribute('aria-pressed', String(root.dataset.publicTheme === 'dark'));
    theme.addEventListener('click', () => {
        const dark = root.dataset.publicTheme !== 'dark';
        root.dataset.publicTheme = dark ? 'dark' : 'light';
        theme.setAttribute('aria-pressed', String(dark));
        try { localStorage.setItem('smartways-theme', root.dataset.publicTheme); } catch {}
    });

    // Show the vertical return link near the bottom, including on short pages.
    function positionBackTop() {
        const remaining = root.scrollHeight - window.innerHeight - window.scrollY;
        backTop.hidden = window.scrollY < 80 || remaining > window.innerHeight * .65;
    }
    window.addEventListener('scroll', positionBackTop, { passive: true });
    window.addEventListener('resize', positionBackTop);
    positionBackTop();

    // The mobile header overlays the photo, then uses the active theme's solid surface.
    if (homeHeader) {
        const updateHeader = () => homeHeader.classList.toggle('is-scrolled', window.scrollY > 8);
        window.addEventListener('scroll', updateHeader, { passive: true });
        window.addEventListener('pageshow', updateHeader);
        updateHeader();
    }
    backTop.addEventListener('click', (event) => {
        event.preventDefault();
        window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
    });

    // Decorative dot and ring for a mouse. Native touch and keyboard interaction stay intact.
    if (matchMedia('(any-pointer: fine)').matches && !reducedMotion.matches) {
        window.addEventListener('pointermove', (event) => {
            pointer.hidden = event.pointerType !== 'mouse';
            // A larger dot signals that the element under the pointer can be activated.
            pointer.classList.toggle('is-interactive', Boolean(
                event.target.closest('a[href], button:not(:disabled), [role="button"]:not([aria-disabled="true"])'),
            ));
            pointer.style.transform = 'translate3d(' + event.clientX + 'px,' + event.clientY + 'px,0)';
        }, { passive: true });
        document.documentElement.addEventListener('pointerleave', () => { pointer.hidden = true; });
        window.addEventListener('blur', () => { pointer.hidden = true; });
    }

    if (!slides || !window.bootstrap?.Carousel) return;

    // Horizontal controls loop; vertical input can leave the slider at either end.
    const items = slides.querySelectorAll('.carousel-item');
    const controls = slides.querySelectorAll('[data-slide-step]');
    const count = slides.querySelector('[data-slide-count]');
    const autoplay = slides.querySelector('[data-slide-autoplay]');
    const carousel = new window.bootstrap.Carousel(slides, { interval: false, keyboard: false, wrap: true });
    let index = 0;
    let lockedUntil = 0;
    let animating = false;
    let paused = reducedMotion.matches;
    let rotationTimer;

    function advance(step, loop = false) {
        const next = index + step;
        if (!loop && (next < 0 || next >= items.length)) return false;
        if (animating || performance.now() < lockedUntil) return true;
        if (step > 0) carousel.next();
        else carousel.prev();
        return true;
    }

    // Allow five seconds per slide and stop rotating while it is out of view.
    function scheduleRotation() {
        clearTimeout(rotationTimer);
        if (paused) return;

        rotationTimer = setTimeout(() => {
            const bounds = slides.getBoundingClientRect();
            if (!document.hidden && bounds.top < innerHeight && bounds.bottom > 0
                && !slides.querySelector('.carousel-item :focus') && !document.querySelector('.offcanvas.show')) {
                advance(1, true);
            }
            scheduleRotation();
        }, 5000);
    }

    function updateAutoplayControl() {
        autoplay.setAttribute('aria-label', paused ? autoplay.dataset.playLabel : autoplay.dataset.pauseLabel);
        autoplay.firstElementChild.classList.toggle('fa-play', paused);
        autoplay.firstElementChild.classList.toggle('fa-pause', !paused);
        count.setAttribute('aria-live', paused ? 'polite' : 'off');
    }

    autoplay.addEventListener('click', () => {
        paused = !paused;
        updateAutoplayControl();
        scheduleRotation();
    });
    updateAutoplayControl();
    scheduleRotation();

    // Hide captions before Bootstrap moves the images, then start the entry sequence.
    slides.addEventListener('slide.bs.carousel', () => {
        animating = true;
        slides.classList.add('is-transitioning');
    });
    slides.addEventListener('slid.bs.carousel', (event) => {
        animating = false;
        slides.classList.remove('is-transitioning');
        index = event.to;
        lockedUntil = performance.now() + 180;
        count.textContent = (index + 1) + ' / ' + items.length;
        scheduleRotation();
    });
    controls.forEach((button) => button.addEventListener('click', () => advance(Number(button.dataset.slideStep), true)));
    slides.addEventListener('wheel', (event) => {
        if (event.ctrlKey || !event.deltaY || !event.cancelable) return;
        if (advance(Math.sign(event.deltaY))) event.preventDefault();
    }, { passive: false });
    document.addEventListener('keydown', (event) => {
        const steps = { ArrowUp: -1, ArrowLeft: -1, ArrowDown: 1, ArrowRight: 1 };
        const target = event.target;
        if (!(event.key in steps) || event.altKey || event.ctrlKey || event.metaKey
            || target.closest('input, textarea, select, [contenteditable], .offcanvas, .site-header')) return;

        const bounds = slides.getBoundingClientRect();
        const slideInView = bounds.top < innerHeight * .6 && bounds.bottom > innerHeight * .4;
        const horizontal = event.key === 'ArrowLeft' || event.key === 'ArrowRight';
        if ((slideInView || slides.contains(target)) && advance(steps[event.key], horizontal)) event.preventDefault();
    });
})();
