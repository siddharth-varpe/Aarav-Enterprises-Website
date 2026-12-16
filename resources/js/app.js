/**
 * Aarav Enterprises — Minimal Vanilla JS Foundation & Motion Engine
 * Handles accessible mobile navigation, curtain transitions, GSAP scroll
 * animations, cursor physics, reviews, and modals.
 */

import {
    attachCursorEffects,
    initCurtainNavigation,
    initGlobalControls,
    initHeaderNavPill,
    initHeroEntrance,
    initHeroScrollHide,
    refreshScrollTriggers,
    runInitialLaunchCurtain,
    setupScrollMotion,
} from './motionEngine';

const root = document.documentElement;
root.classList.add('has-js');
try {
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (window.sessionStorage.getItem('aarav_curtain_reveal')) {
        root.classList.add('curtain-preload-cover');
    } else if (reduced || window.sessionStorage.getItem('aarav_launched') === '1') {
        root.classList.add('launch-already-done');
    }
} catch {
    // Ignore storage access failures in strict privacy contexts
}

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const toggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-nav-menu]');
    let closeMobileNav = null;

    if (toggle && nav) {
        const setOpen = (isOpen) => {
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            nav.classList.toggle('is-open', isOpen);
            document.body.classList.toggle('is-nav-open', isOpen);
        };
        closeMobileNav = () => setOpen(false);

        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            setOpen(!expanded);
        });

        nav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                setOpen(false);
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && nav.classList.contains('is-open')) {
                setOpen(false);
                toggle.focus();
            }
        });

        document.addEventListener('click', (event) => {
            if (
                nav.classList.contains('is-open') &&
                !nav.contains(event.target) &&
                !toggle.contains(event.target)
            ) {
                setOpen(false);
            }
        });

        const desktopQuery = window.matchMedia('(min-width: 64rem)');
        desktopQuery.addEventListener('change', (event) => {
            if (event.matches) {
                setOpen(false);
            }
        });
    }

    // Sticky Header Scroll State
    const header = document.querySelector('.site-header');
    if (header) {
        const updateHeaderScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        updateHeaderScroll();
        window.addEventListener('scroll', updateHeaderScroll, { passive: true });
    }

    // Mobile Sticky Contact Bar: hidden while hero is present, slides up after scrolling past it
    const mobileBar = document.querySelector('.mobile-contact-bar');
    if (mobileBar) {
        const heroStage = document.querySelector('.hero-stage');
        const heroActions = heroStage?.querySelector('.hero-stage__actions');

        const updateMobileBar = () => {
            const scrolledY = window.scrollY || window.pageYOffset || 0;
            const headerHeight = header ? header.offsetHeight : 64;
            let visible = false;

            if (heroStage) {
                const nextSection = heroStage.nextElementSibling;
                const triggerRect = (heroActions || heroStage).getBoundingClientRect();
                const coveredByNext = nextSection
                    ? nextSection.getBoundingClientRect().top <= triggerRect.bottom - 12
                    : false;
                visible = scrolledY > 24 && (triggerRect.bottom <= headerHeight + 24 || coveredByNext);
            } else {
                visible = scrolledY > 140;
            }

            mobileBar.classList.toggle('is-visible', visible);
            mobileBar.setAttribute('aria-hidden', visible ? 'false' : 'true');
        };

        updateMobileBar();
        window.addEventListener('scroll', updateMobileBar, { passive: true });
        window.addEventListener('resize', updateMobileBar, { passive: true });
    }

    // Initialize Animation Architecture (from animations.md)
    runInitialLaunchCurtain(prefersReducedMotion);
    initCurtainNavigation(prefersReducedMotion, closeMobileNav);
    initGlobalControls(prefersReducedMotion);
    initHeaderNavPill();
    initHeroEntrance(prefersReducedMotion);
    initHeroScrollHide(prefersReducedMotion);
    setupScrollMotion(prefersReducedMotion);
    attachCursorEffects(document, prefersReducedMotion);

    // Progressive Scroll Reveal Fallback for any standalone [data-reveal] elements
    const revealTargets = Array.from(document.querySelectorAll('[data-reveal]:not([data-motion])'));

    if (revealTargets.length > 0 && 'IntersectionObserver' in window && !prefersReducedMotion) {
        const viewportH = window.innerHeight || 800;
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.setAttribute('data-reveal', 'visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -40px 0px', threshold: 0.05 }
        );

        revealTargets.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < viewportH * 0.95) {
                el.setAttribute('data-reveal', 'visible');
            } else {
                el.setAttribute('data-reveal', 'pending');
                observer.observe(el);
            }
        });
    }

    // Catalogue Category Filter Dropdown (Opens Below Trigger, Outside-Click & Escape Close)
    document.querySelectorAll('[data-catalogue-filter-menu]').forEach((menu) => {
        const trigger = menu.querySelector('[data-catalogue-filter-trigger]');
        const list = menu.querySelector('[data-catalogue-filter-list]');
        if (!trigger || !list) return;

        const closeMenu = (returnFocus = false) => {
            list.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            if (returnFocus) trigger.focus();
        };

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = trigger.getAttribute('aria-expanded') === 'true';
            list.hidden = isOpen;
            trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
        });

        document.addEventListener('click', (event) => {
            if (!menu.contains(event.target)) {
                closeMenu(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
                closeMenu(true);
            }
        });
    });

    // Horizontal Auto-Scrolling Google Customer Reviews Track
    const initReviewsAutoScroll = (root) => {
        root.querySelectorAll('[data-reviews-autoscroll]').forEach((carousel) => {
            const track = carousel.querySelector('[data-reviews-track]');

            if (!track) return;

            let hoverPaused = false;

            const stepSize = () => {
                const firstCard = track.querySelector('.review-card');
                return firstCard ? firstCard.offsetWidth + 20 : 340;
            };

            const advance = (direction = 1) => {
                const maxScroll = track.scrollWidth - track.clientWidth;
                if (maxScroll <= 8) return;

                if (direction > 0 && track.scrollLeft >= maxScroll - 16) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                } else if (direction < 0 && track.scrollLeft <= 16) {
                    track.scrollTo({ left: maxScroll, behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: direction * stepSize(), behavior: 'smooth' });
                }
            };

            carousel.addEventListener('mouseenter', () => {
                hoverPaused = true;
            });
            carousel.addEventListener('mouseleave', () => {
                hoverPaused = false;
            });
            carousel.addEventListener('focusin', () => {
                hoverPaused = true;
            });
            carousel.addEventListener('focusout', () => {
                hoverPaused = false;
            });

            if (!prefersReducedMotion) {
                window.setInterval(() => {
                    if (!hoverPaused) {
                        advance(1);
                    }
                }, 3200);
            }
        });
    };

    initReviewsAutoScroll(document);

    // Lazy-Load Google Customer Reviews Fragment on Scroll Approach
    const reviewsSlot = document.querySelector('[data-google-reviews-url]');
    if (reviewsSlot) {
        const reviewsUrl = reviewsSlot.getAttribute('data-google-reviews-url');
        let loaded = false;

        const loadReviews = () => {
            if (loaded || !reviewsUrl) return;
            loaded = true;

            fetch(reviewsUrl, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
                .then((res) => (res.ok ? res.text() : Promise.reject(new Error(`HTTP ${res.status}`))))
                .then((html) => {
                    if (html.trim() !== '') {
                        reviewsSlot.innerHTML = html;
                        initReviewsAutoScroll(reviewsSlot);
                        attachCursorEffects(reviewsSlot, prefersReducedMotion);
                        refreshScrollTriggers();
                    }
                })
                .catch(() => {
                    const notice = reviewsSlot.querySelector('.reviews-loading-notice p');
                    if (notice) {
                        notice.textContent = 'Read customer reviews directly on Google Maps.';
                    }
                });
        };

        if ('IntersectionObserver' in window) {
            const reviewsObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            reviewsObserver.disconnect();
                            loadReviews();
                        }
                    });
                },
                { rootMargin: '280px 0px', threshold: 0.01 }
            );
            reviewsObserver.observe(reviewsSlot);
        } else {
            loadReviews();
        }
    }

    // Accessible Product Details Modal (<dialog>)
    const productDialog = document.getElementById('product-detail-dialog');
    const dialogBody = productDialog?.querySelector('[data-product-dialog-body]');
    const closeBtn = productDialog?.querySelector('[data-product-close]');

    if (productDialog && dialogBody && typeof productDialog.showModal === 'function') {
        let lastTrigger = null;

        document.querySelectorAll('[data-product-open]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const tplId = btn.getAttribute('data-product-open');
                const tpl = tplId ? document.getElementById(tplId) : null;
                if (!tpl || !('content' in tpl)) {
                    return;
                }

                lastTrigger = btn;
                dialogBody.innerHTML = '';
                dialogBody.appendChild(tpl.content.cloneNode(true));

                const stageImg = dialogBody.querySelector('[data-gallery-stage]');
                const thumbBtns = dialogBody.querySelectorAll('[data-gallery-thumb]');
                thumbBtns.forEach((thumb) => {
                    thumb.addEventListener('click', () => {
                        const url = thumb.getAttribute('data-gallery-thumb');
                        const alt = thumb.getAttribute('data-gallery-alt') || '';
                        if (stageImg && url) {
                            stageImg.setAttribute('src', url);
                            stageImg.setAttribute('alt', alt);
                        }
                        thumbBtns.forEach((b) => b.classList.remove('is-active'));
                        thumb.classList.add('is-active');
                    });
                });

                productDialog.showModal();
                closeBtn?.focus();
            });
        });

        closeBtn?.addEventListener('click', () => {
            productDialog.close();
        });

        productDialog.addEventListener('click', (event) => {
            if (event.target === productDialog) {
                productDialog.close();
            }
        });

        productDialog.addEventListener('close', () => {
            dialogBody.innerHTML = '';
            if (lastTrigger && typeof lastTrigger.focus === 'function') {
                lastTrigger.focus();
            }
            lastTrigger = null;
        });
    }
});
