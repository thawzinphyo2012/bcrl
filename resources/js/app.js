import './bootstrap';

const drawer = document.querySelector('[data-nav]');
const toggles = document.querySelectorAll('[data-nav-toggle]');
const backdrop = document.querySelector('[data-nav-backdrop]');
const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function setOpen(open) {
    if (!drawer) {
        return;
    }

    drawer.classList.toggle('is-open', open);
    drawer.hidden = !open;
    document.body.classList.toggle('nav-open', open);

    toggles.forEach((toggle) => {
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (toggle.classList.contains('nav-toggle')) {
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        }
    });
}

toggles.forEach((toggle) => {
    toggle.addEventListener('click', () => setOpen(!drawer.classList.contains('is-open')));
});

backdrop?.addEventListener('click', () => setOpen(false));
drawer?.querySelectorAll('nav a').forEach((link) => link.addEventListener('click', () => setOpen(false)));

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setOpen(false);
        closeLangMenus();
    }
});

function closeLangMenus() {
    document.querySelectorAll('[data-lang-menu]').forEach((menu) => {
        setLangMenuOpen(menu, false);
    });
}

function setLangMenuOpen(menu, open) {
    const toggle = menu.querySelector('[data-lang-toggle]');
    const panel = menu.querySelector('[data-lang-panel]');

    menu.classList.toggle('is-open', open);
    toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');

    if (panel) {
        panel.hidden = !open;
        panel.setAttribute('aria-hidden', open ? 'false' : 'true');
    }
}

function bindLangMenus() {
    if (document.documentElement.dataset.langMenusBound === '1') {
        return;
    }
    document.documentElement.dataset.langMenusBound = '1';

    document.querySelectorAll('[data-lang-menu]').forEach((menu) => {
        const toggle = menu.querySelector('[data-lang-toggle]');
        if (!toggle) {
            return;
        }

        setLangMenuOpen(menu, false);

        toggle.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();

            const isOpen = menu.classList.contains('is-open');
            closeLangMenus();
            if (!isOpen) {
                setLangMenuOpen(menu, true);
            }
        });
    });

    document.addEventListener('pointerdown', (event) => {
        const target = event.target;
        if (!(target instanceof Element) || target.closest('[data-lang-menu]')) {
            return;
        }
        closeLangMenus();
    });

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element) || target.closest('[data-lang-menu]')) {
            return;
        }
        closeLangMenus();
    });
}

bindLangMenus();

function currentTheme() {
    return root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
}

function applyTheme(theme) {
    const next = theme === 'light' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try {
        localStorage.setItem('bcrl-theme', next);
    } catch (e) {
        // ignore storage failures
    }

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const toLight = next === 'dark';
        const label = toLight ? 'Switch to light mode' : 'Switch to dark mode';
        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);
        const icon = button.querySelector('[data-theme-icon]');
        if (icon) {
            icon.textContent = toLight ? '☀' : '☾';
        }
    });
}

applyTheme(currentTheme());

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        applyTheme(currentTheme() === 'dark' ? 'light' : 'dark');
    });
});

function greetingKey() {
    const hour = new Date().getHours();
    if (hour < 12) {
        return 'morning';
    }
    if (hour < 18) {
        return 'afternoon';
    }
    return 'evening';
}

document.querySelectorAll('[data-greeting]').forEach((el) => {
    const key = greetingKey();
    const text = el.getAttribute(`data-${key}`);
    if (text) {
        el.textContent = text;
    }
});

function typewriter(el) {
    const target = el.querySelector('[data-type-text]');
    const text = el.getAttribute('data-text') || '';
    if (!target || !text) {
        return;
    }

    let index = 0;
    target.textContent = '';

    const tick = () => {
        index += 1;
        target.textContent = text.slice(0, index);
        if (index < text.length) {
            window.setTimeout(tick, reduceMotion ? 0 : 55);
        }
    };

    window.setTimeout(tick, reduceMotion ? 0 : 420);
}

document.querySelectorAll('[data-typewriter]').forEach(typewriter);

function bindGlow(card) {
    card.addEventListener('pointermove', (event) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${event.clientX - rect.left}px`);
        card.style.setProperty('--my', `${event.clientY - rect.top}px`);
    });
}

document.querySelectorAll('.glow-card, .card, .news-card, .band, .song-card, .service, .founder, .review, .faq details').forEach(bindGlow);

function markReveal(el, extraClass = '', delay = 0) {
    if (!el || el.classList.contains('reveal')) {
        return;
    }
    el.classList.add('reveal');
    if (extraClass) {
        el.classList.add(extraClass);
    }
    if (delay) {
        el.style.setProperty('--delay', `${delay}ms`);
    }
}

function prepareReveals() {
    document.querySelectorAll('.section-head, .page-hero .about-hero-copy, .finale-copy, .about-manifesto').forEach((el) => {
        markReveal(el);
    });

    document.querySelectorAll('.belief-grid > *, .about-pillars > *, .service-grid > *, .founder-grid > *, .news-grid > *, .poster-grid > *, .dash-grid > *').forEach((el, index) => {
        markReveal(el, 'reveal-scale', (index % 6) * 80);
    });

    document.querySelectorAll('.band-list .band').forEach((el, index) => {
        markReveal(el, 'reveal-left', index * 90);
    });

    document.querySelectorAll('.sleeve li').forEach((el, index) => {
        markReveal(el, '', index * 55);
    });

    document.querySelectorAll('.about-vision-media, .finale-media').forEach((el) => {
        markReveal(el, 'reveal-scale', 80);
    });

    document.querySelectorAll('.footer > *').forEach((el, index) => {
        markReveal(el, '', index * 70);
    });

    document.querySelectorAll('.identity, .form, .auth-card, .account-card, .month-block').forEach((el) => {
        markReveal(el);
    });
}

function observeReveals() {
    const nodes = document.querySelectorAll('.reveal');
    if (!nodes.length) {
        return;
    }

    if (reduceMotion || !('IntersectionObserver' in window)) {
        nodes.forEach((el) => el.classList.add('is-in'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }
            entry.target.classList.add('is-in');
            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.14,
        rootMargin: '0px 0px -8% 0px',
    });

    nodes.forEach((el) => observer.observe(el));
}

function bootHero() {
    const heroes = document.querySelectorAll('.hero, .about-page-hero');
    if (!heroes.length) {
        return;
    }

    if (reduceMotion) {
        heroes.forEach((hero) => hero.classList.add('is-ready'));
        return;
    }

    window.requestAnimationFrame(() => {
        heroes.forEach((hero) => hero.classList.add('is-ready'));
    });
}

function bindParallax() {
    if (reduceMotion || window.matchMedia('(pointer: coarse)').matches || window.matchMedia('(max-width: 759px)').matches) {
        return;
    }

    const layers = [...document.querySelectorAll('.about-hero-media img, .finale-media img')];
    if (!layers.length) {
        return;
    }

    let ticking = false;

    const update = () => {
        const viewport = window.innerHeight || 1;
        layers.forEach((img) => {
            const host = img.closest('.about-hero-media, .finale-media') || img;
            const rect = host.getBoundingClientRect();
            const progress = (rect.top + rect.height / 2 - viewport / 2) / viewport;
            const shift = Math.max(-36, Math.min(36, progress * -48));
            img.style.setProperty('--py', `${shift.toFixed(1)}px`);
        });
        ticking = false;
    };

    const onScroll = () => {
        if (ticking) {
            return;
        }
        ticking = true;
        window.requestAnimationFrame(update);
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    update();
}

function mountAmbient() {
    if (reduceMotion || window.matchMedia('(max-width: 759px)').matches || document.querySelector('.ambient')) {
        return;
    }

    const layer = document.createElement('div');
    layer.className = 'ambient';
    layer.setAttribute('aria-hidden', 'true');
    layer.innerHTML = '<span class="ambient-orb"></span><span class="ambient-orb"></span><span class="ambient-orb"></span>';
    document.body.prepend(layer);
}

function bindToTop() {
    const button = document.querySelector('.to-top');
    if (!button) {
        return;
    }

    const sync = () => {
        button.classList.toggle('is-visible', window.scrollY > 420);
    };

    window.addEventListener('scroll', sync, { passive: true });
    sync();
}

function bindMagneticButtons() {
    if (reduceMotion || window.matchMedia('(pointer: coarse)').matches) {
        return;
    }

    document.querySelectorAll('.btn-gold').forEach((button) => {
        button.addEventListener('pointermove', (event) => {
            const rect = button.getBoundingClientRect();
            const x = event.clientX - rect.left - rect.width / 2;
            const y = event.clientY - rect.top - rect.height / 2;
            button.style.transform = `translate(${x * 0.12}px, ${y * 0.18 - 2}px)`;
        });

        button.addEventListener('pointerleave', () => {
            button.style.transform = '';
        });
    });
}

function bindScrollChrome() {
    const bar = document.querySelector('[data-scroll-progress]');
    const header = document.querySelector('.site-header');
    if (!bar && !header) {
        return;
    }

    const sync = () => {
        const doc = document.documentElement;
        const max = Math.max(1, doc.scrollHeight - window.innerHeight);
        const ratio = Math.min(1, Math.max(0, window.scrollY / max));
        if (bar) {
            bar.style.transform = `scaleX(${ratio})`;
        }
        header?.classList.toggle('is-scrolled', window.scrollY > 18);
    };

    window.addEventListener('scroll', sync, { passive: true });
    sync();
}

function bindCursorGlow() {
    const glow = document.querySelector('[data-cursor-glow]');
    if (
        !glow ||
        reduceMotion ||
        window.matchMedia('(pointer: coarse)').matches ||
        window.matchMedia('(max-width: 759px)').matches
    ) {
        glow?.remove();
        return;
    }

    let x = window.innerWidth / 2;
    let y = window.innerHeight / 2;
    let tx = x;
    let ty = y;
    let raf = 0;

    const tick = () => {
        x += (tx - x) * 0.16;
        y += (ty - y) * 0.16;
        glow.style.transform = `translate3d(${x}px, ${y}px, 0)`;
        raf = window.requestAnimationFrame(tick);
    };

    window.addEventListener('pointermove', (event) => {
        tx = event.clientX;
        ty = event.clientY;
        glow.classList.add('is-on');
    }, { passive: true });

    document.documentElement.addEventListener('mouseleave', () => {
        glow.classList.remove('is-on');
    });

    raf = window.requestAnimationFrame(tick);

    window.addEventListener('beforeunload', () => {
        window.cancelAnimationFrame(raf);
    }, { once: true });
}

function bindShineSweep() {
    if (reduceMotion) {
        return;
    }

    document.querySelectorAll('.band, .song-card, .about-pillar, .news-card').forEach((card) => {
        if (getComputedStyle(card).position === 'static') {
            card.style.position = 'relative';
        }

        let beam = card.querySelector('.shine-beam');
        if (!beam) {
            beam = document.createElement('span');
            beam.className = 'shine-beam';
            beam.setAttribute('aria-hidden', 'true');
            card.appendChild(beam);
        }

        card.addEventListener('pointerenter', () => {
            beam.classList.remove('is-on');
            void beam.offsetWidth;
            beam.classList.add('is-on');
        });
    });
}

prepareReveals();
observeReveals();
bootHero();
bindParallax();
mountAmbient();
bindToTop();
bindMagneticButtons();
bindScrollChrome();
bindCursorGlow();
bindShineSweep();
bindFaqAccordion();
bindAnimSelects();
bindAdminNav();
bindPasswordToggles();

function bindAdminNav() {
    const drawer = document.querySelector('[data-admin-nav]');
    const backdrop = document.querySelector('[data-admin-nav-backdrop]');
    const toggles = document.querySelectorAll('[data-admin-nav-toggle]');

    if (!drawer || !toggles.length) {
        return;
    }

    const setOpen = (open) => {
        drawer.classList.toggle('is-open', open);
        backdrop?.classList.toggle('is-open', open);
        if (backdrop) {
            backdrop.hidden = !open;
        }
        document.body.classList.toggle('admin-nav-open', open);

        toggles.forEach((toggle) => {
            if (toggle.hasAttribute('aria-expanded')) {
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            if (toggle.classList.contains('admin-menu-toggle')) {
                toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            }
        });
    };

    toggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            setOpen(!drawer.classList.contains('is-open'));
        });
    });

    backdrop?.addEventListener('click', () => setOpen(false));
    drawer.querySelectorAll('nav a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
}

function bindPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        if (button.dataset.passwordBound === '1') {
            return;
        }
        button.dataset.passwordBound = '1';

        const field = button.closest('.password-field');
        const input = field?.querySelector('[data-password-input], input[type="password"], input[type="text"]');
        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });
}
rememberGroupBackOrigin();
bindSmartBack();
bindSongPlayTriggers();

function bindSongPlayTriggers() {
    document.querySelectorAll('[data-song-play]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            const audio = document.querySelector('#song-audio, .player audio, .song-page audio');
            if (!audio) {
                return;
            }

            if (audio.paused) {
                audio.play().catch(() => {});
            } else {
                audio.pause();
            }
        });
    });
}

function normalizePath(pathname) {
    const cleaned = String(pathname || '').replace(/\/+$/, '');
    return cleaned === '' ? '/' : cleaned;
}

function groupBackOriginFromPath(pathname) {
    const path = normalizePath(pathname);
    if (path === '/') {
        return 'home';
    }
    if (path === '/artists') {
        return 'artists';
    }
    return null;
}

function rememberGroupBackOrigin() {
    const origin = groupBackOriginFromPath(window.location.pathname);
    if (origin) {
        // Visiting home/artists refreshes the intended Back target.
        sessionStorage.setItem('bcrl:group-back', origin);
    }

    document.querySelectorAll('a.band[href]').forEach((link) => {
        link.addEventListener('click', () => {
            const clickOrigin = groupBackOriginFromPath(window.location.pathname);
            if (clickOrigin) {
                sessionStorage.setItem('bcrl:group-back', clickOrigin);
            } else {
                sessionStorage.removeItem('bcrl:group-back');
            }
        });
    });
}

function sameOriginReferrer() {
    if (!document.referrer) {
        return null;
    }

    try {
        const referrer = new URL(document.referrer);
        if (referrer.origin !== window.location.origin) {
            return null;
        }
        return referrer;
    } catch {
        return null;
    }
}

function bindSmartBack() {
    document.querySelectorAll('[data-smart-back]').forEach((link) => {
        const homeUrl = link.dataset.homeUrl;
        const artistsUrl = link.dataset.artistsUrl || link.getAttribute('href');
        const homeLabel = link.dataset.homeLabel;
        const artistsLabel = link.dataset.artistsLabel;
        const homePath = homeUrl
            ? normalizePath(new URL(homeUrl, window.location.origin).pathname)
            : '/';
        const artistsPath = artistsUrl
            ? normalizePath(new URL(artistsUrl, window.location.origin).pathname)
            : '/artists';

        let target = artistsUrl;
        let label = artistsLabel;
        const referrer = sameOriginReferrer();
        const referrerOrigin = referrer
            ? groupBackOriginFromPath(referrer.pathname)
            : null;
        // Prefer this navigation's referrer over any stale session value.
        const origin = referrerOrigin || sessionStorage.getItem('bcrl:group-back');

        if (referrerOrigin) {
            sessionStorage.setItem('bcrl:group-back', referrerOrigin);
        }

        if (origin === 'home' && homeUrl) {
            target = homeUrl;
            label = homeLabel;
        } else if (origin === 'artists' && artistsUrl) {
            target = artistsUrl;
            label = artistsLabel;
        } else if (referrer) {
            const path = normalizePath(referrer.pathname);
            if (path === homePath && homeUrl) {
                target = homeUrl;
                label = homeLabel;
            } else if (path === artistsPath && artistsUrl) {
                target = artistsUrl;
                label = artistsLabel;
            }
        }

        if (target) {
            link.href = target;
        }
        if (label) {
            link.setAttribute('aria-label', label);
        }

        link.addEventListener('click', (event) => {
            if (!referrer || window.history.length <= 1) {
                return;
            }

            const path = normalizePath(referrer.pathname);
            const canStepBack =
                path === homePath ||
                path === artistsPath ||
                referrerOrigin === 'home' ||
                referrerOrigin === 'artists';

            if (!canStepBack) {
                return;
            }

            event.preventDefault();
            window.history.back();
        });
    });
}

function bindAnimSelects() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const closeAll = (except = null) => {
        document.querySelectorAll('[data-anim-select-root].is-open').forEach((root) => {
            if (except && root === except) {
                return;
            }
            setOpen(root, false);
        });
    };

    const setOpen = (root, open) => {
        const trigger = root.querySelector('[data-anim-select-trigger]');
        const panel = root.querySelector('[data-anim-select-panel]');
        if (!trigger || !panel) {
            return;
        }

        root.classList.toggle('is-open', open);
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');

        if (reduceMotion) {
            panel.hidden = !open;
            panel.style.height = '';
            panel.style.opacity = '';
            return;
        }

        if (open) {
            panel.hidden = false;
            panel.style.overflow = 'hidden';
            panel.style.height = '0px';
            panel.style.opacity = '0';
            void panel.offsetHeight;
            panel.style.transition = 'height 0.28s ease, opacity 0.22s ease, transform 0.28s ease';
            panel.style.transform = 'translateY(-4px)';
            requestAnimationFrame(() => {
                panel.style.height = `${panel.scrollHeight}px`;
                panel.style.opacity = '1';
                panel.style.transform = 'translateY(0)';
            });

            const onEnd = (event) => {
                if (event.propertyName !== 'height') {
                    return;
                }
                panel.removeEventListener('transitionend', onEnd);
                if (root.classList.contains('is-open')) {
                    panel.style.height = 'auto';
                    panel.style.overflow = '';
                }
            };
            panel.addEventListener('transitionend', onEnd);
            return;
        }

        const height = panel.scrollHeight;
        panel.style.overflow = 'hidden';
        panel.style.height = `${height}px`;
        panel.style.opacity = '1';
        void panel.offsetHeight;
        panel.style.transition = 'height 0.24s ease, opacity 0.18s ease, transform 0.24s ease';
        panel.style.height = '0px';
        panel.style.opacity = '0';
        panel.style.transform = 'translateY(-4px)';

        const onEnd = (event) => {
            if (event.propertyName !== 'height') {
                return;
            }
            panel.removeEventListener('transitionend', onEnd);
            panel.hidden = true;
            panel.style.height = '';
            panel.style.opacity = '';
            panel.style.transform = '';
            panel.style.overflow = '';
            panel.style.transition = '';
        };
        panel.addEventListener('transitionend', onEnd);
    };

    document.querySelectorAll('select[data-anim-select]').forEach((select) => {
        if (select.dataset.animSelectBound === '1') {
            return;
        }
        select.dataset.animSelectBound = '1';

        const field = select.closest('.field') || select.parentElement;
        const root = document.createElement('div');
        root.className = 'anim-select';
        root.dataset.animSelectRoot = '';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'anim-select-trigger';
        trigger.dataset.animSelectTrigger = '';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const label = document.createElement('span');
        label.className = 'anim-select-label';
        label.dataset.animSelectLabel = '';

        const chevron = document.createElement('span');
        chevron.className = 'anim-select-chevron';
        chevron.setAttribute('aria-hidden', 'true');

        trigger.append(label, chevron);

        const panel = document.createElement('div');
        panel.className = 'anim-select-panel';
        panel.dataset.animSelectPanel = '';
        panel.setAttribute('role', 'listbox');
        panel.hidden = true;

        const syncLabel = () => {
            const selected = select.options[select.selectedIndex];
            const text = selected?.textContent?.trim() || '';
            label.textContent = text;
            label.classList.toggle('is-placeholder', !select.value);
            trigger.classList.toggle('has-value', Boolean(select.value));
        };

        [...select.options].forEach((option) => {
            if (option.disabled && option.value === '') {
                return;
            }

            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'anim-select-option';
            item.dataset.value = option.value;
            item.setAttribute('role', 'option');
            item.setAttribute('aria-selected', option.selected ? 'true' : 'false');
            item.textContent = option.textContent?.trim() || option.value;

            if (option.selected) {
                item.classList.add('is-active');
            }

            item.addEventListener('click', () => {
                select.value = option.value;
                select.dispatchEvent(new Event('change', { bubbles: true }));

                panel.querySelectorAll('.anim-select-option').forEach((btn) => {
                    const active = btn === item;
                    btn.classList.toggle('is-active', active);
                    btn.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                syncLabel();
                setOpen(root, false);
            });

            panel.appendChild(item);
        });

        select.classList.add('anim-select-native');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');

        select.parentNode.insertBefore(root, select);
        root.append(trigger, panel, select);

        syncLabel();

        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            const willOpen = !root.classList.contains('is-open');
            closeAll();
            setOpen(root, willOpen);
        });

        select.addEventListener('invalid', () => {
            root.classList.add('is-invalid');
        });

        select.addEventListener('change', () => {
            root.classList.remove('is-invalid');
            syncLabel();
        });

        if (field) {
            field.classList.add('has-anim-select');
        }
    });

    document.addEventListener('pointerdown', (event) => {
        const target = event.target;
        if (!(target instanceof Element) || target.closest('[data-anim-select-root]')) {
            return;
        }
        closeAll();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAll();
        }
    });
}

function bindFaqAccordion() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let supportsDetailsContent = false;
    try {
        supportsDetailsContent = CSS.supports('selector(details::details-content)');
    } catch (e) {
        supportsDetailsContent = false;
    }

    const authPanel = document.querySelector('[data-auth-panel]');
    if (authPanel) {
        const tabs = authPanel.querySelectorAll('[data-auth-tab]');
        const panes = authPanel.querySelectorAll('[data-auth-pane]');

        const setAuthTab = (tab) => {
            const next = tab === 'register' ? 'register' : 'login';
            authPanel.setAttribute('data-active', next);

            tabs.forEach((button) => {
                const active = button.getAttribute('data-auth-tab') === next;
                button.classList.toggle('is-active', active);
                button.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            panes.forEach((pane) => {
                const active = pane.getAttribute('data-auth-pane') === next;
                pane.classList.toggle('is-active', active);
                pane.hidden = !active;
            });

            if (window.location.hash !== `#${next}`) {
                history.replaceState(null, '', `#${next}`);
            }
        };

        tabs.forEach((button) => {
            button.addEventListener('click', () => setAuthTab(button.getAttribute('data-auth-tab')));
        });

        const fromHash = window.location.hash.replace('#', '');
        if (fromHash === 'login' || fromHash === 'register') {
            setAuthTab(fromHash);
        }

        window.addEventListener('hashchange', () => {
            const hash = window.location.hash.replace('#', '');
            if (hash === 'login' || hash === 'register') {
                setAuthTab(hash);
            }
        });
    }

    if (reduceMotion || supportsDetailsContent) {
        return;
    }

    document.querySelectorAll('.faq details').forEach((details) => {
        const summary = details.querySelector('summary');
        const panel = details.querySelector('.faq-panel');

        if (!summary || !panel) {
            return;
        }

        summary.addEventListener('click', (event) => {
            event.preventDefault();

            if (details.open) {
                const height = panel.scrollHeight;
                panel.style.overflow = 'hidden';
                panel.style.height = `${height}px`;
                panel.style.opacity = '1';
                void panel.offsetHeight;
                panel.style.transition = 'height 0.35s ease, opacity 0.22s ease';
                panel.style.height = '0px';
                panel.style.opacity = '0';

                const onEnd = (e) => {
                    if (e.propertyName !== 'height') {
                        return;
                    }
                    panel.removeEventListener('transitionend', onEnd);
                    details.open = false;
                    panel.style.height = '';
                    panel.style.opacity = '';
                    panel.style.overflow = '';
                    panel.style.transition = '';
                };

                panel.addEventListener('transitionend', onEnd);
                return;
            }

            details.open = true;
            panel.style.overflow = 'hidden';
            panel.style.height = '0px';
            panel.style.opacity = '0';
            void panel.offsetHeight;
            panel.style.transition = 'height 0.35s ease, opacity 0.28s ease';
            panel.style.height = `${panel.scrollHeight}px`;
            panel.style.opacity = '1';

            const onEnd = (e) => {
                if (e.propertyName !== 'height') {
                    return;
                }
                panel.removeEventListener('transitionend', onEnd);
                panel.style.height = 'auto';
                panel.style.overflow = '';
                panel.style.transition = '';
            };

            panel.addEventListener('transitionend', onEnd);
        });
    });
}
