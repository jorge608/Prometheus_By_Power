/**
 * Home — Prometheus by Power
 * Animaciones: Lenis, GSAP, ScrollTrigger, WAAPI, Parallax 3D y Novedades.
 */
(() => {
    'use strict';

    // ---------- Tipos ----------
    interface GsapLike {
        registerPlugin(...plugins: unknown[]): void;
        from(target: unknown, vars: Record<string, unknown>): unknown;
        ticker: { add(fn: (time: number) => void): void; lagSmoothing(threshold: number): void };
        utils: { toArray<T extends Element>(selector: string): T[] };
    }
    interface LenisLike {
        raf(time: number): void;
        on(event: string, cb: () => void): void;
        scrollTo(target: HTMLElement, opts?: { offset?: number }): void;
    }
    interface ScrollTriggerLike { update: () => void }
    interface HomeWindow extends Window {
        gsap?: GsapLike;
        ScrollTrigger?: ScrollTriggerLike;
        Lenis?: new (opts?: Record<string, unknown>) => LenisLike;
    }

    const w = window as HomeWindow;
    const reduce: boolean = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const root: HTMLElement = document.documentElement;
    const EASE = 'cubic-bezier(.2,.8,.2,1)';
    const hasGsap: boolean = !!(w.gsap && w.ScrollTrigger);

    // ---------- Parallax 3D del Hero (Basado en el mouse) ----------
    const initHeroParallax = (): void => {
        const heroBgInner = document.querySelector<HTMLElement>('.hero-bg__inner');
        if (!heroBgInner || reduce) return;

        document.addEventListener('mousemove', (e: MouseEvent) => {
            const xAxis = (window.innerWidth / 2 - e.clientX) / 60;
            const yAxis = (window.innerHeight / 2 - e.clientY) / 60;
            heroBgInner.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg) translateZ(0)`;
        });

        document.addEventListener('mouseleave', () => {
            heroBgInner.style.transform = `rotateY(0deg) rotateX(0deg) translateZ(0)`;
            heroBgInner.style.transition = 'transform 0.6s ease';
        });

        document.addEventListener('mouseenter', () => {
            heroBgInner.style.transition = 'transform 0.1s ease-out';
        });
    };

    // ---------- Brillo que sigue al cursor (--mouse-x / --mouse-y) ----------
    const initGlow = (): void => {
        document.querySelectorAll<HTMLElement>('.glass-panel').forEach((panel) => {
            panel.addEventListener('pointermove', (e: PointerEvent) => {
                const r = panel.getBoundingClientRect();
                panel.style.setProperty('--mouse-x', `${e.clientX - r.left}px`);
                panel.style.setProperty('--mouse-y', `${e.clientY - r.top}px`);
            });
        });
    };

    // ---------- Pausar animaciones con la pestaña oculta ----------
    const initVisibility = (): void => {
        if (reduce) return;
        document.addEventListener('visibilitychange', () => {
            root.style.setProperty('--animation-play-state', document.hidden ? 'paused' : 'running');
        });
    };

    // ---------- Scroll suave (Lenis) integrado con GSAP ----------
    const initSmoothScroll = (): LenisLike | null => {
        if (hasGsap) w.gsap!.registerPlugin(w.ScrollTrigger);
        if (reduce || !w.Lenis) return null;

        const lenis = new w.Lenis({ duration: 1.1, easing: (t: number) => Math.min(1, 1.001 - Math.pow(2, -10 * t)) });
        if (hasGsap) {
            lenis.on('scroll', w.ScrollTrigger!.update);
            w.gsap!.ticker.add((t: number) => lenis.raf(t * 1000));
            w.gsap!.ticker.lagSmoothing(0);
        } else {
            const raf = (t: number): void => { lenis.raf(t); requestAnimationFrame(raf); };
            requestAnimationFrame(raf);
        }
        return lenis;
    };

    // ---------- Enlaces internos (#servicios, #citas, ...) ----------
    const initAnchors = (lenis: LenisLike | null): void => {
        document.querySelectorAll<HTMLAnchorElement>('a[href*="#"]').forEach((a) => {
            a.addEventListener('click', (e: MouseEvent) => {
                let target: HTMLElement | null = null;
                let hash = '';
                try {
                    const u = new URL(a.href, window.location.href);
                    if (u.pathname !== window.location.pathname || !u.hash) return;
                    hash = u.hash;
                    target = document.querySelector<HTMLElement>(hash);
                } catch { return; }
                if (!target) return;

                e.preventDefault();
                history.pushState(null, '', hash);
                if (lenis) lenis.scrollTo(target, { offset: -110 });
                else target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' });
            });
        });
    };

    // ---------- Enlace activo del navbar según la sección visible ----------
    const initScrollSpy = (): void => {
        if (!('IntersectionObserver' in window)) return;
        const links = new Map<string, HTMLAnchorElement>();
        document.querySelectorAll<HTMLAnchorElement>('.custom-navbar a.nav-link').forEach((a) => {
            try {
                const u = new URL(a.href, window.location.href);
                if (u.pathname !== window.location.pathname) return;
                links.set(u.hash ? u.hash.slice(1) : 'inicio', a);
            } catch { /* href inválido: se ignora */ }
        });
        if (!links.size) return;

        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => {
                if (!en.isIntersecting) return;
                links.forEach((a) => a.classList.remove('active'));
                links.get(en.target.id)?.classList.add('active');
            });
        }, { rootMargin: '-40% 0px -55% 0px' });

        links.forEach((_a, id) => {
            const sec = document.getElementById(id);
            if (sec) io.observe(sec);
        });
    };

    // ---------- Entrada del hero (GSAP) ----------
    const initHeroIntro = (): void => {
        if (reduce || !hasGsap) return;
        w.gsap!.from('.hero-intro', { opacity: 0, y: 28, duration: 0.9, ease: 'power3.out', stagger: 0.12, delay: 0.15 });
    };

    // ---------- Reveals: CSS scroll-driven si existe; si no, ScrollTrigger ----------
    const initReveals = (): void => {
        const native: boolean = !!(window.CSS && CSS.supports && CSS.supports('animation-timeline', 'view()'));
        if (native || reduce || !hasGsap) return;
        w.gsap!.utils.toArray<HTMLElement>('.reveal').forEach((el) => {
            w.gsap!.from(el, {
                opacity: 0, y: 32, duration: 0.8, ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 88%', once: true },
            });
        });
    };

    // ---------- Micro-interacciones (WAAPI) ----------
    const initMicro = (): void => {
        if (reduce) return;
        document.querySelectorAll<HTMLElement>('.btn-glow').forEach((btn) => {
            btn.addEventListener('pointerenter', () => {
                btn.animate(
                    [{ transform: 'translateY(0) scale(1)' }, { transform: 'translateY(-2px) scale(1.035)' }],
                    { duration: 220, easing: EASE, fill: 'forwards' }
                );
            });
            btn.addEventListener('pointerleave', () => {
                btn.animate(
                    [{ transform: 'translateY(-2px) scale(1.035)' }, { transform: 'translateY(0) scale(1)' }],
                    { duration: 180, easing: 'ease-out' }
                );
            });
        });
    };

    // ---------- Novedades: Push Down + Wipe Down ----------
    const initNovedades = (): void => {
        const box = document.querySelector<HTMLElement>('[data-novedades]');
        const list = box?.querySelector<HTMLUListElement>('[data-novedades-list]');
        if (!box || !list || reduce || list.children.length < 4) return;

        const INTERVAL = 4200;
        const DURATION = 700;
        let paused = false;

        const setPaused = (v: boolean) => () => { paused = v; };
        box.addEventListener('pointerenter', setPaused(true));
        box.addEventListener('pointerleave', setPaused(false));
        box.addEventListener('focusin', setPaused(true));
        box.addEventListener('focusout', setPaused(false));

        const tick = (): void => {
            if (paused || document.hidden) return;

            const last = list.lastElementChild as HTMLElement | null;
            if (!last) return;
            const incoming = last.cloneNode(true) as HTMLElement;
            last.remove();
            list.prepend(incoming);

            const gap = parseFloat(getComputedStyle(list).rowGap) || 0;
            const shift = incoming.getBoundingClientRect().height + gap;

            list.animate(
                [{ transform: `translateY(${-shift}px)` }, { transform: 'translateY(0)' }],
                { duration: DURATION, easing: EASE }
            );
            incoming.animate(
                [{ clipPath: 'inset(0 0 100% 0)', opacity: 0 }, { clipPath: 'inset(0 0 0% 0)', opacity: 1 }],
                { duration: DURATION, easing: EASE }
            );
        };

        window.setInterval(tick, INTERVAL);
    };

    // ---------- Init ----------
    const init = (): void => {
        initHeroParallax();
        initGlow();
        initVisibility();
        const lenis = initSmoothScroll();
        initAnchors(lenis);
        initScrollSpy();
        initHeroIntro();
        initReveals();
        initMicro();
        initNovedades();
    };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();