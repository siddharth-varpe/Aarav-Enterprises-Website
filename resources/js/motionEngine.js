/**
 * Aarav Enterprises — GSAP Animation Engine & Interactive Physics
 * Implements the motion architecture documented in animations.md while
 * preserving prefers-reduced-motion, bfcache safety, and instant LCP.
 */

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const LAUNCH_KEY = 'aarav_launched';
const CURTAIN_REVEAL_KEY = 'aarav_curtain_reveal';

const safeStorage = {
    get(key) {
        try {
            return window.sessionStorage.getItem(key);
        } catch {
            return null;
        }
    },
    set(key, val) {
        try {
            window.sessionStorage.setItem(key, val);
        } catch {
            // Storage disabled (private browsing); fail gracefully
        }
    },
    remove(key) {
        try {
            window.sessionStorage.removeItem(key);
        } catch {
            // Ignore
        }
    },
};

export function runInitialLaunchCurtain(prefersReducedMotion) {
    const preloader = document.getElementById('launch-preloader');
    const center = document.getElementById('launch-center');
    if (!preloader || !center) return;

    const markDone = () => {
        preloader.classList.add('done');
        gsap.set([preloader, center], { clearProps: 'transform,opacity' });
        document.documentElement.classList.add('launch-already-done');
        safeStorage.set(LAUNCH_KEY, '1');
        ScrollTrigger.refresh();
    };

    if (
        safeStorage.get(LAUNCH_KEY) === '1' ||
        safeStorage.get(CURTAIN_REVEAL_KEY) ||
        document.documentElement.classList.contains('curtain-preload-cover')
    ) {
        markDone();
        return;
    }

    if (prefersReducedMotion) {
        window.setTimeout(markDone, 350);
        return;
    }

    const tl = gsap.timeline({ onComplete: markDone });

    tl.fromTo(
        center,
        { opacity: 0, y: 14, scale: 0.94 },
        { opacity: 1, y: 0, scale: 1, duration: 0.55, ease: 'power2.out' },
        0
    )
        .to(center, { opacity: 0, y: -12, scale: 1.02, duration: 0.40, ease: 'power2.in' }, 1.05)
        .to(preloader, { yPercent: -102, duration: 0.78, ease: 'power3.inOut' }, 1.15);
}

export function initCurtainNavigation(prefersReducedMotion, closeMobileNav) {
    const overlay = document.getElementById('curtain-overlay');
    const center = document.getElementById('curtain-center');
    const labelEl = document.getElementById('curtain-label');

    let isTransitioning = false;
    let isRevealing = false;
    let activeTl = null;

    const resetCurtainState = () => {
        if (activeTl) {
            activeTl.kill();
            activeTl = null;
        }
        if (overlay) {
            gsap.killTweensOf(overlay);
            gsap.set(overlay, { clearProps: 'transform,opacity' });
            overlay.classList.remove('active');
        }
        if (center) {
            gsap.killTweensOf(center);
            gsap.set(center, { clearProps: 'transform,opacity' });
        }
        document.documentElement.classList.remove('curtain-preload-cover');
        document.getElementById('launch-preloader')?.classList.add('done');
        isTransitioning = false;
        isRevealing = false;
        closeMobileNav?.();
        ScrollTrigger.refresh();
    };

    // Reveal Phase when arriving via internal page transition
    const pendingLabel = safeStorage.get(CURTAIN_REVEAL_KEY);
    if (pendingLabel && overlay && center) {
        safeStorage.remove(CURTAIN_REVEAL_KEY);

        if (prefersReducedMotion) {
            document.documentElement.classList.remove('curtain-preload-cover');
            resetCurtainState();
        } else {
            isRevealing = true;
            if (labelEl) labelEl.textContent = pendingLabel;
            overlay.classList.add('active');
            document.documentElement.classList.remove('curtain-preload-cover');

            gsap.set(overlay, { yPercent: 0 });
            gsap.set(center, { opacity: 1, scale: 1 });

            activeTl = gsap.timeline({
                onComplete: () => {
                    gsap.set([overlay, center], { clearProps: 'transform,opacity' });
                    overlay.classList.remove('active');
                    isRevealing = false;
                    activeTl = null;
                    ScrollTrigger.refresh();
                },
            });

            activeTl
                .to(center, { opacity: 0, scale: 1.03, duration: 0.42, delay: 0.08, ease: 'power2.in' })
                .to(overlay, { yPercent: -102, duration: 0.76, ease: 'power3.inOut' }, '-=0.18');
        }
    } else {
        document.documentElement.classList.remove('curtain-preload-cover');
    }

    // Intercept internal links marked with [data-curtain]
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-curtain]');
        if (!link) return;

        if (event.defaultPrevented || isTransitioning) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (event.button !== 0) return;

        const target = link.getAttribute('target');
        const rawHref = link.getAttribute('href');
        if (target === '_blank' || !rawHref || rawHref.startsWith('#') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
            return;
        }

        let url;
        try {
            url = new URL(link.href, window.location.href);
        } catch {
            return;
        }

        if (url.origin !== window.location.origin) return;
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
            return;
        }

        if (prefersReducedMotion || !overlay || !center) {
            return;
        }

        event.preventDefault();
        isTransitioning = true;
        closeMobileNav?.();

        const destLabel = link.dataset.curtainLabel || link.textContent.trim() || 'Aarav Enterprises';
        if (labelEl) labelEl.textContent = destLabel;

        overlay.classList.add('active');

        activeTl = gsap.timeline({
            onComplete: () => {
                safeStorage.set(CURTAIN_REVEAL_KEY, destLabel);
                window.location.href = url.toString();
            },
        });

        activeTl
            .set(overlay, { yPercent: 102, y: 0 })
            .set(center, { opacity: 0, scale: 0.94 })
            .to(overlay, { yPercent: 0, duration: 0.68, ease: 'power3.inOut' })
            .to(center, { opacity: 1, scale: 1, duration: 0.42, ease: 'power2.out' }, '-=0.28');
    });

    // Browser Back/Forward (bfcache) safety reset
    window.addEventListener('pageshow', (event) => {
        if (event.persisted || (!isRevealing && isTransitioning)) {
            resetCurtainState();
        }
    });
}

export function initGlobalControls(prefersReducedMotion) {
    const progressBar = document.getElementById('scroll-progress');
    const backTopBtn = document.getElementById('back-top-btn');
    const header = document.querySelector('.site-header');

    const syncHeaderOffset = () => {
        if (header) {
            document.documentElement.style.setProperty('--header-height', `${header.offsetHeight}px`);
        }
    };

    const updateScrollState = () => {
        const doc = document.documentElement;
        const maxScroll = Math.max(doc.scrollHeight - window.innerHeight, 1);
        const scrollTop = window.scrollY || window.pageYOffset || 0;
        const pct = Math.min(Math.max(scrollTop / maxScroll, 0), 1);

        if (progressBar) {
            progressBar.style.transform = `scaleX(${pct})`;
        }

        if (backTopBtn) {
            backTopBtn.classList.toggle('visible', scrollTop > 360);
        }
    };

    syncHeaderOffset();
    updateScrollState();

    if (header && 'ResizeObserver' in window) {
        new ResizeObserver(syncHeaderOffset).observe(header);
    }

    window.addEventListener('scroll', updateScrollState, { passive: true });
    window.addEventListener(
        'resize',
        () => {
            syncHeaderOffset();
            updateScrollState();
        },
        { passive: true }
    );

    if (backTopBtn) {
        backTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    }
}

export function initHeaderNavPill() {
    const navList = document.getElementById('desktop-nav');
    const pill = document.getElementById('nav-hover-pill');
    if (!navList || !pill) return;

    const links = Array.from(navList.querySelectorAll('.site-nav__link'));
    if (links.length === 0) return;

    const desktopQuery = window.matchMedia('(min-width: 64rem)');
    const activeLink = links.find((a) => a.getAttribute('aria-current') === 'page') || null;

    const movePillTo = (target) => {
        if (!desktopQuery.matches || !target) {
            pill.style.opacity = '0';
            return;
        }
        const navRect = navList.getBoundingClientRect();
        const linkRect = target.getBoundingClientRect();
        if (linkRect.width <= 0) return;

        pill.style.width = `${linkRect.width}px`;
        pill.style.transform = `translate3d(${linkRect.left - navRect.left}px, 0, 0)`;
        pill.style.opacity = '1';
    };

    const resetPill = () => {
        if (activeLink) {
            movePillTo(activeLink);
        } else {
            pill.style.opacity = '0';
        }
    };

    links.forEach((link) => {
        link.addEventListener('mouseenter', () => movePillTo(link));
        link.addEventListener('focus', () => movePillTo(link));
    });

    navList.addEventListener('mouseleave', resetPill);
    navList.addEventListener('focusout', (event) => {
        if (!navList.contains(event.relatedTarget)) {
            resetPill();
        }
    });

    window.addEventListener('resize', resetPill, { passive: true });
    desktopQuery.addEventListener('change', resetPill);

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(resetPill).catch(() => {});
    }
    resetPill();
}

export function initHeroEntrance(prefersReducedMotion) {
    if (prefersReducedMotion) return;

    const heroGroups = [
        '.hero-stage__eyebrow, .hero-stage__title, .hero-stage__lead, .hero-stage__actions, .hero-stage__metrics',
        '.about-editorial-hero__copy > *',
        '.catalogue-header__copy > *',
        '.services-hero__panel > *',
        '.blog-editorial-hero__header > *',
    ];

    heroGroups.forEach((selector) => {
        const els = document.querySelectorAll(selector);
        if (els.length === 0) return;
        gsap.from(els, {
            y: 26,
            opacity: 0,
            duration: 1.15,
            stagger: 0.11,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    });
}

export function initHeroScrollHide(prefersReducedMotion) {
    if (prefersReducedMotion) return;

    const heroSelectors = [
        '.hero-stage',
        '.services-hero',
        '.about-editorial-hero',
        '.catalogue-header',
        '.blog-editorial-hero',
    ];

    heroSelectors.forEach((selector) => {
        const hero = document.querySelector(selector);
        const nextSection = hero?.nextElementSibling;
        if (!hero || !nextSection) return;

        const innerTargets = hero.querySelectorAll(
            '.hero-stage__container, .hero-stage__media, .services-hero__container, .services-hero__media, .about-editorial-hero > .container, .catalogue-header > .container, .blog-editorial-hero > .container'
        );
        if (innerTargets.length === 0) return;

        gsap.fromTo(
            innerTargets,
            { y: 0, scale: 1, opacity: 1 },
            {
                y: -36,
                scale: 0.94,
                opacity: 0.12,
                ease: 'none',
                scrollTrigger: {
                    trigger: nextSection,
                    start: () => {
                        const headerH = document.querySelector('.site-header')?.offsetHeight || 60;
                        const heroBottom = headerH + hero.offsetHeight;
                        return `top ${Math.round(Math.min(window.innerHeight, heroBottom))}px`;
                    },
                    end: () => {
                        const headerH = document.querySelector('.site-header')?.offsetHeight || 60;
                        return `top ${Math.round(headerH)}px`;
                    },
                    scrub: 1.1,
                    invalidateOnRefresh: true,
                },
            }
        );
    });
}

export function setupScrollMotion(prefersReducedMotion) {
    if (prefersReducedMotion) {
        document.querySelectorAll('.img-veil').forEach((veil) => {
            veil.style.transform = 'scaleX(0)';
        });
        return;
    }

    const mm = gsap.matchMedia();

    mm.add(
        {
            isDesktop: '(min-width: 768px)',
            isMobile: '(max-width: 767px)',
        },
        (context) => {
            const { isMobile } = context.conditions;
            const xScale = isMobile ? 0.45 : 1;
            const scrubAmount = isMobile ? 1.1 : 1.4;
            const motionStart = isMobile ? 'top 98%' : 'top 97%';
            const motionEnd = isMobile ? 'top 64%' : 'top 48%';
            const veilEnd = isMobile ? 'top 60%' : 'top 44%';

            const scrubMap = {
                'converge-bl': { x: -85 * xScale, y: 65, rotation: isMobile ? -1.8 : -3.5, scale: 0.92, opacity: 0.12 },
                'converge-tr': { x: 80 * xScale, y: -55, rotation: isMobile ? 1.5 : 3, scale: 0.92, opacity: 0.12 },
                'converge-br': { x: 85 * xScale, y: 70, rotation: isMobile ? 1.8 : 3.5, scale: 0.92, opacity: 0.12 },
                'converge-bottom': { y: 95, scale: 0.88, opacity: 0.12 },
                'drop-in': { y: -38, opacity: 0.15 },
                'slide-left': { x: -75 * xScale, opacity: 0.15 },
                'slide-right': { x: 75 * xScale, opacity: 0.15 },
                'fan-right': { x: 64 * xScale, rotationY: isMobile ? 4 : 10, opacity: 0.15 },
                'fan-up': { y: 54, scale: 0.94, opacity: 0.15 },
                'unfold-3d': { y: 60, scale: 0.9, rotationX: isMobile ? 5 : 10, opacity: 0.2 },
            };

            const toTarget = {
                x: 0,
                y: 0,
                rotation: 0,
                rotationX: 0,
                rotationY: 0,
                scale: 1,
                opacity: 1,
                ease: 'none',
                clearProps: 'transform,opacity',
            };

            document.querySelectorAll('[data-motion]').forEach((el) => {
                const key = el.getAttribute('data-motion');
                if (!key) return;

                if (key === 'curtain') {
                    const veil = el.querySelector('.img-veil');
                    const img = el.querySelector('img');

                    if (veil) {
                        gsap.fromTo(
                            veil,
                            { scaleX: 1 },
                            {
                                scaleX: 0,
                                ease: 'none',
                                scrollTrigger: {
                                    trigger: el,
                                    start: 'top 92%',
                                    end: veilEnd,
                                    scrub: scrubAmount,
                                },
                            }
                        );
                    }

                    if (img) {
                        gsap.fromTo(
                            img,
                            { scale: 1.14 },
                            {
                                scale: 1,
                                ease: 'none',
                                scrollTrigger: {
                                    trigger: el,
                                    start: 'top 92%',
                                    end: isMobile ? 'top 56%' : 'top 38%',
                                    scrub: isMobile ? 1.2 : 1.5,
                                },
                            }
                        );
                    }
                    return;
                }

                const fromVars = scrubMap[key];
                if (!fromVars) return;

                gsap.fromTo(el, fromVars, {
                    ...toTarget,
                    scrollTrigger: {
                        trigger: el,
                        start: motionStart,
                        end: motionEnd,
                        scrub: scrubAmount,
                    },
                });
            });

            document.querySelectorAll('[data-parallax]').forEach((el) => {
                gsap.fromTo(
                    el,
                    { y: 12 },
                    {
                        y: -22,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: el,
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 1.6,
                        },
                    }
                );
            });
        }
    );

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => ScrollTrigger.refresh()).catch(() => {});
    }
}

export function attachCursorEffects(root = document, prefersReducedMotion = false) {
    if (prefersReducedMotion) return;
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    root.querySelectorAll('.tilt-card').forEach((card) => {
        if (card.dataset.cursorBound === '1') return;
        card.dataset.cursorBound = '1';

        card.addEventListener('mousemove', (e) => {
            const r = card.getBoundingClientRect();
            if (!r.width || !r.height) return;
            const px = (e.clientX - r.left) / r.width;
            const py = (e.clientY - r.top) / r.height;
            const rx = (0.5 - py) * 7;
            const ry = (px - 0.5) * 7;

            card.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
            card.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
            card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-5px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });

    root.querySelectorAll('.spotlight-card').forEach((card) => {
        if (card.dataset.cursorBound === '1') return;
        card.dataset.cursorBound = '1';

        card.addEventListener('mousemove', (e) => {
            const r = card.getBoundingClientRect();
            if (!r.width || !r.height) return;
            const px = (e.clientX - r.left) / r.width;
            const py = (e.clientY - r.top) / r.height;
            card.style.setProperty('--sx', `${(px * 100).toFixed(1)}%`);
            card.style.setProperty('--sy', `${(py * 100).toFixed(1)}%`);
        });
    });

    root.querySelectorAll('.reflect-card').forEach((card) => {
        if (card.dataset.cursorBound === '1') return;
        card.dataset.cursorBound = '1';

        card.addEventListener('mousemove', (e) => {
            const r = card.getBoundingClientRect();
            if (!r.width || !r.height) return;
            const px = (e.clientX - r.left) / r.width;
            const py = (e.clientY - r.top) / r.height;
            const rx = (0.5 - py) * 6;
            const ry = (px - 0.5) * 6;

            card.style.setProperty('--rx', `${(px * 100).toFixed(1)}%`);
            card.style.setProperty('--ry', `${(py * 100).toFixed(1)}%`);
            card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-4px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
}

export function refreshScrollTriggers() {
    ScrollTrigger.refresh();
}
