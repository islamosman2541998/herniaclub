/* Jeddah Hernia Club — front-end behaviour (no dependencies except Swiper on gallery pages). */
(() => {
    const root = document.documentElement;
    const body = document.body;
    const T = Object.assign({ openMenu: 'فتح القائمة', closeMenu: 'إغلاق القائمة', close: 'إغلاق', failed: 'تعذر الإرسال، حاول مرة أخرى.' }, (window.Site || {}).t || {});

    /* Sticky header shadow + back-to-top */
    const header = document.querySelector('[data-header]');
    const toTop = document.querySelector('[data-to-top]');
    const onScroll = () => {
        const y = window.scrollY;
        header?.classList.toggle('is-scrolled', y > 10);
        toTop?.classList.toggle('is-visible', y > 600);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    toTop?.addEventListener('click', () => window.scrollTo({ top: 0 }));

    /* Mobile navigation */
    const toggle = document.querySelector('[data-nav-toggle]');
    const backdrop = document.querySelector('[data-nav-backdrop]');
    const setNav = (open) => {
        body.classList.toggle('nav-open', open);
        toggle?.setAttribute('aria-expanded', String(open));
        toggle?.setAttribute('aria-label', open ? T.closeMenu : T.openMenu);
    };
    toggle?.addEventListener('click', () => setNav(!body.classList.contains('nav-open')));
    backdrop?.addEventListener('click', () => setNav(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { setNav(false); closeLightbox(); }
    });
    window.matchMedia('(min-width: 1101px)').addEventListener('change', (e) => e.matches && setNav(false));

    /* Reveal on scroll. Elements that enter together come in one after another (stagger).
       Starts only once the loading screen is gone, so nothing plays behind it. */
    document.querySelectorAll('.section-title').forEach((el) => el.classList.add('reveal'));
    const revealEls = document.querySelectorAll('.reveal');
    const animated = body.classList.contains('anim-js') && 'IntersectionObserver' in window;
    if (animated && revealEls.length) {
        const stagger = Number(body.dataset.animStagger) || 0;
        const speed = parseFloat(getComputedStyle(body).getPropertyValue('--anim-speed')) || 800;
        const finish = (el, delay) => setTimeout(() => {
            // Hand the element back to its own transitions (card hover etc.) once the entrance is over.
            el.classList.remove('reveal');
            el.style.removeProperty('--rd');
        }, delay + Math.max(speed, 1300) + 150);
        const pending = new Set();
        const show = (el, delay) => {
            if (!pending.delete(el)) return;
            el.style.setProperty('--rd', delay + 'ms');
            el.classList.add('is-in');
            io.unobserve(el);
            finish(el, delay);
        };
        const io = new IntersectionObserver((entries) => {
            entries.filter((e) => e.isIntersecting).forEach((entry, i) => show(entry.target, Math.min(i, 6) * stagger));
        }, { rootMargin: '0px 0px -10% 0px', threshold: 0.12 });
        // A fast scroll (or a jump to an anchor) can carry elements past the screen between two checks:
        // anything already above the screen just shows.
        let ticking = false;
        const catchUp = () => {
            ticking = false;
            pending.forEach((el) => { if (el.getBoundingClientRect().bottom < 0) show(el, 0); });
        };
        window.addEventListener('scroll', () => {
            if (!ticking && pending.size) { ticking = true; requestAnimationFrame(catchUp); }
        }, { passive: true });
        const start = () => { revealEls.forEach((el) => { pending.add(el); io.observe(el); }); catchUp(); };
        if (root.classList.contains('is-loading')) {
            const mo = new MutationObserver(() => {
                if (!root.classList.contains('is-loading')) { mo.disconnect(); setTimeout(start, 120); }
            });
            mo.observe(root, { attributes: true, attributeFilter: ['class'] });
        } else {
            start();
        }
    } else {
        revealEls.forEach((el) => el.classList.add('is-in'));
    }

    /* Card hover: a soft glow that follows the mouse */
    if (body.classList.contains('fx-cards') && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        document.addEventListener('pointermove', (e) => {
            const card = e.target.closest && e.target.closest('.card, .info-card');
            if (!card) return;
            const r = card.getBoundingClientRect();
            card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            card.style.setProperty('--my', (e.clientY - r.top) + 'px');
        }, { passive: true });
    }

    /* A slider stops moving on its own once the visitor starts a video in it */
    const holdSlider = (el) => el.closest('.swiper')?.swiper?.autoplay?.stop();

    /* Videos load only on click: YouTube as an iframe, uploaded files as an HTML5 player */
    document.addEventListener('click', (e) => {
        const yt = e.target.closest('[data-youtube]');
        const file = e.target.closest('[data-video]');
        if (!yt && !file) return;
        holdSlider(yt || file);
        if (yt) {
            const iframe = document.createElement('iframe');
            iframe.src = `https://www.youtube-nocookie.com/embed/${yt.dataset.youtube}?autoplay=1&rel=0`;
            iframe.title = yt.getAttribute('aria-label') || 'YouTube video';
            iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
            iframe.allowFullscreen = true;
            yt.replaceWith(iframe);
            return;
        }
        const video = document.createElement('video');
        video.src = file.dataset.video;
        video.controls = true;
        video.playsInline = true;
        video.poster = file.querySelector('img')?.src || '';
        file.replaceWith(video);
        video.play().catch(() => {});
    });

    /* Only one HTML5 video plays at a time */
    document.addEventListener('play', (e) => {
        document.querySelectorAll('video').forEach((v) => v !== e.target && v.pause());
        if (e.target.closest) holdSlider(e.target);
    }, true);

    /* Card sliders (videos, photos). Options come from the dashboard as data attributes. */
    const initGalleries = () => {
        if (typeof window.Swiper === 'undefined') return;
        document.querySelectorAll('[data-gallery]').forEach((el) => {
            const wrap = el.closest('.gallery');
            const perView = Math.max(1, parseInt(el.dataset.perView, 10) || 3);
            const count = el.querySelectorAll('.swiper-slide').length;
            const delay = parseInt(el.dataset.autoplay, 10) || 0;
            // Swiper needs enough cards to loop smoothly; with fewer it rewinds to the first one instead
            const loop = el.dataset.loop === '1' && count >= perView + 2;
            const swiper = new window.Swiper(el, {
                slidesPerView: 1.15,
                spaceBetween: 16,
                grabCursor: true,
                watchOverflow: true,
                loop,
                rewind: el.dataset.loop === '1' && !loop,
                autoplay: delay && count > perView ? { delay, disableOnInteraction: false, pauseOnMouseEnter: true } : false,
                pagination: { el: wrap.querySelector('.swiper-pagination'), clickable: true },
                navigation: {
                    nextEl: wrap.querySelector('.gallery__nav--next'),
                    prevEl: wrap.querySelector('.gallery__nav--prev'),
                },
                breakpoints: {
                    560: { slidesPerView: Math.min(2, perView), spaceBetween: 20 },
                    960: { slidesPerView: Math.min(3, perView), spaceBetween: 24 },
                    1200: { slidesPerView: perView, spaceBetween: 24 },
                },
            });
            // moving to other cards pauses any video left playing
            swiper.on('slideChange', () => el.querySelectorAll('video').forEach((v) => v.pause()));
        });
    };
    if (document.querySelector('[data-gallery]')) {
        window.addEventListener('load', initGalleries);
    }

    /* Home hero slider (only when there is more than one slide). Options come from the dashboard as data attributes. */
    const hero = document.querySelector('[data-hero]');
    if (hero) {
        const markShown = (sw) => sw.slides.forEach((s, i) => s.classList.toggle('is-shown', i === sw.activeIndex));
        const initHero = () => {
            if (typeof window.Swiper === 'undefined') return;
            const d = hero.dataset;
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const delay = Number(d.autoplay) || 0;
            const fade = d.effect !== 'slide';
            new window.Swiper(hero, {
                effect: fade ? 'fade' : 'slide',
                fadeEffect: { crossFade: true },
                speed: reduce ? 0 : (Number(d.speed) || 1100),
                loop: d.loop === '1',
                rewind: d.loop !== '1' && delay > 0,
                grabCursor: !fade,
                autoplay: reduce || !delay ? false : { delay, disableOnInteraction: false, pauseOnMouseEnter: d.pause === '1' },
                pagination: { el: hero.querySelector('.home-hero__dots'), clickable: true },
                navigation: { nextEl: hero.querySelector('.home-hero__nav--next'), prevEl: hero.querySelector('.home-hero__nav--prev') },
                keyboard: { enabled: true, onlyInViewport: true },
                on: { init: markShown, slideChangeTransitionStart: markShown },
            });
        };
        if (typeof window.Swiper !== 'undefined') initHero();
        else window.addEventListener('load', initHero);
    }

    /* Lightbox for gallery images */
    let lightbox;
    function closeLightbox() {
        lightbox?.classList.remove('is-open');
        root.style.overflow = '';
    }
    document.addEventListener('click', (e) => {
        const link = e.target.closest('[data-lightbox]');
        if (!link) return;
        e.preventDefault();
        if (!lightbox) {
            lightbox = document.createElement('div');
            lightbox.className = 'lightbox';
            lightbox.setAttribute('role', 'dialog');
            lightbox.setAttribute('aria-modal', 'true');
            lightbox.innerHTML = '<button class="lightbox__close" type="button" aria-label="' + T.close + '"><i class="ti ti-x"></i></button><img alt="">';
            lightbox.addEventListener('click', (ev) => { if (ev.target.tagName !== 'IMG') closeLightbox(); });
            body.appendChild(lightbox);
        }
        lightbox.querySelector('img').src = link.getAttribute('href');
        lightbox.classList.add('is-open');
        root.style.overflow = 'hidden';
        lightbox.querySelector('button').focus();
    });

    /* Conversion events (Settings → Ads & tracking): a tap on a phone, WhatsApp or email link */
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (!link || !window.dtTrack) return;
        const href = link.getAttribute('href');
        const method = /^tel:/i.test(href) ? 'phone' : /^mailto:/i.test(href) ? 'email'
            : /(wa\.me|whatsapp\.com|^whatsapp:)/i.test(href) ? 'whatsapp' : null;
        if (method) window.dtTrack('contact', { method });
    });

    /* Contact form: sent in the background, errors shown under each field */
    document.querySelectorAll('[data-contact-form]').forEach((form) => {
        const alertBox = form.querySelector('[data-form-alert]');
        const button = form.querySelector('[type=submit]');
        const show = (type, message) => {
            alertBox.className = 'form-alert form-alert--' + type;
            alertBox.innerHTML = '<i class="ti ti-' + (type === 'success' ? 'circle-check' : 'alert-circle') + '"></i><span></span>';
            alertBox.querySelector('span').textContent = message;
            alertBox.hidden = false;
        };
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            form.querySelectorAll('.field__error').forEach((el) => el.remove());
            form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
            button.disabled = true;
            try {
                const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                const json = await res.json().catch(() => ({}));
                if (res.ok && json.ok) {
                    show('success', json.message);
                    form.reset();
                    if (window.dtTrack) window.dtTrack('lead', { form: 'contact' });
                } else {
                    Object.entries(json.errors || {}).forEach(([name, messages]) => {
                        const input = form.querySelector('[name="' + name + '"]');
                        if (!input) return;
                        input.classList.add('is-invalid');
                        const err = document.createElement('span');
                        err.className = 'field__error';
                        err.textContent = messages[0];
                        input.insertAdjacentElement('afterend', err);
                    });
                    show('error', json.message || T.failed);
                }
            } catch (err) {
                show('error', T.failed);
            } finally {
                button.disabled = false;
            }
        });
    });
})();
