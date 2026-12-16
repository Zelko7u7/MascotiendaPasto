(() => {
    const header = document.querySelector('.mp-header');
    if (header) {
        const mobile = header.querySelector('.mp-mobile-menu');
        const toggles = [...header.querySelectorAll('[data-menu]')];
        const hover = matchMedia('(min-width: 881px) and (hover: hover) and (pointer: fine)');
        let active = null;
        let closeTimer;

        const panelFor = button => document.getElementById(button.getAttribute('aria-controls'));

        function showMenu(button) {
            clearTimeout(closeTimer);
            if (active === button) return;
            if (active) {
                active.setAttribute('aria-expanded', 'false');
                panelFor(active).hidden = true;
            }
            active = button;
            if (active) {
                active.setAttribute('aria-expanded', 'true');
                panelFor(active).hidden = false;
            }
        }

        function showMobile(open) {
            mobile.setAttribute('aria-expanded', String(open));
            header.classList.toggle('mp-mobile-nav-open', open);
            if (!open) showMenu(null);
        }

        for (const button of toggles) {
            button.parentElement.addEventListener('pointerenter', () => { if (hover.matches) showMenu(button); });
            button.addEventListener('click', event => {
                if (!event.detail && active === button) {
                    panelFor(button).querySelector('a')?.focus();
                    return;
                }
                showMenu(active === button && !hover.matches ? null : button);
                if (!event.detail) panelFor(button).querySelector('a')?.focus();
            });
        }

        mobile.addEventListener('click', () => showMobile(mobile.getAttribute('aria-expanded') !== 'true'));
        header.querySelectorAll('.mp-nav > a').forEach(link => {
            link.addEventListener('pointerenter', () => { if (hover.matches) showMenu(null); });
        });
        header.querySelectorAll('[data-close-menu]').forEach(button => {
            button.addEventListener('click', () => { active?.focus(); showMenu(null); });
        });
        const search = header.querySelector('.mp-search');
        search.addEventListener('focusin', () => showMenu(null));

        // FiboSearch reuses this element for its spinner and clear action, including in the mobile overlay.
        const clear = search.querySelector('.dgwt-wcas-preloader');
        if (clear) {
            const syncClear = () => {
                if (clear.classList.contains('dgwt-wcas-close') && !clear.classList.contains('dgwt-wcas-inner-preloader')) {
                    clear.setAttribute('role', 'button');
                    clear.setAttribute('aria-label', 'Borrar búsqueda');
                    clear.tabIndex = 0;
                } else {
                    clear.removeAttribute('role');
                    clear.removeAttribute('aria-label');
                    clear.removeAttribute('tabindex');
                }
            };
            new MutationObserver(syncClear).observe(clear, {attributes: true, attributeFilter: ['class']});
            clear.addEventListener('keydown', event => {
                if (clear.tabIndex === 0 && (event.key === 'Enter' || event.key === ' ')) {
                    event.preventDefault();
                    clear.click();
                }
            });
            syncClear();
        }
        header.addEventListener('pointerenter', () => clearTimeout(closeTimer));
        header.addEventListener('pointerleave', () => {
            if (hover.matches && !header.querySelector('.mp-mega:not([hidden]) :focus')) {
                closeTimer = setTimeout(() => showMenu(null), 180);
            }
        });
        document.addEventListener('pointerdown', event => { if (!header.contains(event.target)) showMobile(false); });
        header.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            if (active) {
                active.focus();
                showMenu(null);
            } else if (mobile.getAttribute('aria-expanded') === 'true') {
                mobile.focus();
                showMobile(false);
            }
        });
        matchMedia('(max-width: 880px)').addEventListener('change', () => showMobile(false));
    }

    const catalog = document.querySelector('.mp-redesign-catalog #content .ast-woocommerce-container');
    const more = catalog?.querySelector('.mp-load-more');
    const pagination = catalog?.querySelector('.woocommerce-pagination');
    const next = pagination?.querySelector('a.next[href]');
    const grid = catalog?.querySelector('ul.products');
    if (more && next && grid) {
        const link = document.createElement('a');
        link.className = 'mp-load-more-link';
        link.href = next.href;
        link.textContent = 'Ver más productos';
        const status = more.querySelector('.mp-load-more-status');
        const result = catalog.querySelector('.woocommerce-result-count');
        const first = Number(more.dataset.first);
        let loading = false;
        let fallback = false;

        more.prepend(link);
        more.hidden = false;
        pagination.hidden = true;

        const productLink = card => card.querySelector('a.woocommerce-loop-product__link')?.href;

        link.addEventListener('click', async event => {
            if (fallback || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            if (loading) return;
            loading = true;
            link.setAttribute('aria-disabled', 'true');
            grid.setAttribute('aria-busy', 'true');
            status.textContent = 'Cargando productos…';

            const url = link.href;
            const current = location.href;
            try {
                const response = await fetch(url);
                if (!response.ok || new URL(response.url).origin !== location.origin) {
                    throw new Error('Invalid catalog response');
                }
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const incoming = page.querySelector('#content .ast-woocommerce-container');
                const products = incoming?.querySelectorAll('ul.products > li.product');
                if (!products?.length) throw new Error('Empty catalog response');
                if (!grid.isConnected || !more.isConnected || location.href !== current) {
                    status.textContent = '';
                    return;
                }

                const nextLink = incoming.querySelector('.woocommerce-pagination a.next[href]');
                const nextUrl = nextLink && new URL(nextLink.getAttribute('href'), response.url);
                if (nextUrl && (nextUrl.origin !== location.origin || nextUrl.href === url)) {
                    throw new Error('Invalid catalog pagination');
                }

                const seen = new Set([...grid.children].map(productLink).filter(Boolean));
                const additions = [...products].filter(card => {
                    const key = productLink(card);
                    if (!key) return true;
                    if (seen.has(key)) return false;
                    seen.add(key);
                    return true;
                });

                // Images in a fetched page may still have LiteSpeed's lazy-loading placeholders.
                for (const card of additions) {
                    for (const img of card.querySelectorAll('img[data-src]')) {
                        img.loading = 'lazy';
                        for (const name of ['sizes', 'srcset', 'src']) {
                            const value = img.getAttribute('data-' + name);
                            if (value) img.setAttribute(name, value);
                            img.removeAttribute('data-' + name);
                        }
                        img.removeAttribute('data-lazyloaded');
                    }
                }
                grid.append(...additions);

                const nextCount = incoming.querySelector('.woocommerce-result-count');
                if (result && nextCount) {
                    // Keep WooCommerce's total and ordering label, and show the accumulated range.
                    const range = [...nextCount.childNodes].find(node => node.nodeType === Node.TEXT_NODE && /\d+\s*[–-]\s*\d+/.test(node.textContent));
                    if (range) {
                        const last = first + grid.querySelectorAll(':scope > li.product').length - 1;
                        range.textContent = range.textContent.replace(/\d+\s*[–-]\s*\d+/, first + '–' + last);
                        result.replaceChildren(...nextCount.childNodes);
                    }
                }
                if (event.detail === 0 || (!nextUrl && document.activeElement === link)) {
                    additions[0]?.querySelector('.ast-loop-product__link, a[href]')?.focus();
                }
                if (nextUrl) {
                    link.href = nextUrl.href;
                    status.textContent = additions.length ? '' : 'Esta tanda no añadió productos distintos.';
                } else {
                    link.hidden = true;
                    status.textContent = 'Llegaste al final del listado.';
                }
            } catch {
                fallback = true;
                link.textContent = 'Ir a la página siguiente';
                status.textContent = 'No se pudieron cargar más productos aquí.';
                pagination.hidden = false;
            } finally {
                loading = false;
                link.removeAttribute('aria-disabled');
                grid.removeAttribute('aria-busy');
            }
        });
    }

    const home = document.getElementById('mp-inicio');
    if (!home) return;

    const banners = [...home.querySelectorAll('.mp-banner-link')];
    const indicators = home.querySelector('[data-position]');
    let currentBanner = 0;
    function advanceBanner(delta) {
        if (banners.length < 2) return;
        currentBanner = (currentBanner + delta + banners.length) % banners.length;
        banners.forEach((banner, index) => banner.classList.toggle('mp-banner-current', index === currentBanner));
        if (indicators) indicators.textContent = (currentBanner + 1) + ' / ' + banners.length;
    }
    home.querySelectorAll('[data-step]').forEach(button => {
        button.addEventListener('click', () => advanceBanner(Number(button.dataset.step)));
    });
    let touchStart = null;
    const bannerTrack = home.querySelector('.mp-heros');
    bannerTrack.addEventListener('touchstart', event => { touchStart = event.changedTouches[0]; }, {passive: true});
    bannerTrack.addEventListener('touchend', event => {
        if (!touchStart) return;
        const dx = event.changedTouches[0].clientX - touchStart.clientX;
        const dy = event.changedTouches[0].clientY - touchStart.clientY;
        touchStart = null;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.5) advanceBanner(dx < 0 ? 1 : -1);
    }, {passive: true});

    const benefitsHover = matchMedia('(min-width: 601px) and (hover: hover) and (pointer: fine)');
    home.querySelectorAll('.mp-benefit-list details').forEach(details => {
        details.addEventListener('pointerenter', () => { if (benefitsHover.matches) details.open = true; });
        details.addEventListener('pointerleave', () => {
            if (benefitsHover.matches && !details.contains(document.activeElement)) details.open = false;
        });
    });

    const windowElement = home.querySelector('.mp-brand-window');
    const track = windowElement.querySelector('.mp-brand-track');
    const pause = home.querySelector('[data-pause]');
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const brands = [...track.children];
    let paused = false;
    let visible = false;
    let frame = 0;
    let time = 0;
    let offset = 0;
    brands.forEach(brand => {
        const copy = brand.cloneNode(true);
        copy.removeAttribute('href');
        copy.setAttribute('aria-hidden', 'true');
        copy.classList.add('mp-brand-copy');
        track.append(copy);
    });

    function animate(timestamp) {
        const distance = track.children[brands.length].offsetLeft - brands[0].offsetLeft;
        if (time && distance > 0) offset = (offset + Math.min(timestamp - time, 40) * .023) % distance;
        time = timestamp;
        track.style.transform = 'translateX(' + -offset + 'px)';
        frame = requestAnimationFrame(animate);
    }

    function updateMotion() {
        const manual = paused || reducedMotion.matches || windowElement.matches(':focus-within');
        const moving = visible && !manual && !document.hidden && !windowElement.matches(':hover');
        windowElement.classList.toggle('mp-carousel-manual', manual);
        pause.hidden = reducedMotion.matches;
        if (manual) track.style.transform = '';
        if (moving && !frame) { time = 0; frame = requestAnimationFrame(animate); }
        if (!moving && frame) { cancelAnimationFrame(frame); frame = 0; }
    }

    pause.addEventListener('click', () => {
        paused = !paused;
        pause.textContent = paused ? 'Reanudar' : 'Pausar';
        updateMotion();
    });
    for (const event of ['pointerenter', 'pointerleave', 'focusin', 'focusout']) {
        windowElement.addEventListener(event, () => requestAnimationFrame(updateMotion));
    }
    new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; updateMotion(); }).observe(windowElement);
    reducedMotion.addEventListener('change', updateMotion);
    document.addEventListener('visibilitychange', updateMotion);
    updateMotion();
})();
