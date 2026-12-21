/**
 * Login y Home - Prometheus by Power
 * Interacciones, transiciones, brillo en cursor y parallax 3D
 */

(() => {
    'use strict';

    // ---------- Tipos ----------
    interface LoginFormDataset {
        conLlave?: string;
    }

    type VTDocument = Document & {
        startViewTransition?: (cb: () => void) => unknown;
    };

    // ---------- Helpers ----------
    const $ = <T extends HTMLElement = HTMLElement>(id: string): T | null =>
        document.getElementById(id) as T | null;

    const reduceMotion: boolean = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const parseRolesConLlave = (form: HTMLFormElement): string[] => {
        const raw = (form.dataset as LoginFormDataset).conLlave;
        if (!raw) return ['medico', 'recepcionista', 'enfermeria'];
        try {
            const parsed: unknown = JSON.parse(raw);
            if (Array.isArray(parsed) && parsed.every((v): v is string => typeof v === 'string')) {
                return parsed.map((r) => r.toLowerCase().trim());
            }
            return ['medico', 'recepcionista', 'enfermeria'];
        } catch {
            return ['medico', 'recepcionista', 'enfermeria'];
        }
    };

    const animarCampos = (el: HTMLElement | null): void => {
        if (!el || reduceMotion || typeof el.animate !== 'function') return;
        el.animate(
            [
                { opacity: 0, transform: 'translateY(10px)' },
                { opacity: 1, transform: 'translateY(0)' },
            ],
            { duration: 320, easing: 'cubic-bezier(.2,.8,.2,1)' }
        );
    };

    const conTransicion = (fn: () => void, el: HTMLElement | null): void => {
        const doc = document as VTDocument;
        if (!reduceMotion && typeof doc.startViewTransition === 'function') {
            doc.startViewTransition(fn);
        } else {
            fn();
            animarCampos(el);
        }
    };

    // Brillo radial que sigue el cursor (--mouse-x / --mouse-y)
    const bindPointerGlow = (selector: string): void => {
        if (reduceMotion) return;
        document.querySelectorAll<HTMLElement>(selector).forEach((el) => {
            el.addEventListener('pointermove', (e: PointerEvent) => {
                const rect = el.getBoundingClientRect();
                el.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
                el.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
            });
        });
    };

    bindPointerGlow('.auth-card, .role-option, .glass-panel');

    // ---------- Init Login ----------
    const form = $<HTMLFormElement>('form-login');

    if (form) {
        const rolesConLlave: string[] = parseRolesConLlave(form);
        const roleType = $<HTMLInputElement>('role_type');
        const idrolInput = $<HTMLInputElement>('idrol');
        const etiqueta = $<HTMLElement>('etiqueta-rol');
        const bloqueLlave = $<HTMLElement>('bloque-llave');
        const llaveInput = $<HTMLInputElement>('llave_unica');
        const ayudaRol = $<HTMLElement>('ayuda-rol');
        const campos = $<HTMLFieldSetElement>('campos');
        const pieRegistro = $<HTMLElement>('pie-registro');
        const btnEnviar = $<HTMLButtonElement>('btn-enviar');
        const roleOptions = Array.from(document.querySelectorAll<HTMLAnchorElement>('.role-option'));

        const aplicarRol = (slugRaw: string, idrol: string, label: string, enfocar = false): void => {
            const slug = slugRaw.toLowerCase().trim();
            if (roleType) roleType.value = slug;
            if (idrolInput) idrolInput.value = idrol;
            if (etiqueta) etiqueta.textContent = label;
            if (ayudaRol) ayudaRol.classList.add('d-none');

            if (campos) {
                campos.classList.remove('d-none');
                campos.disabled = false;
            }

            if (pieRegistro) {
                pieRegistro.classList.toggle('d-none', slug === 'admin');
            }

            const requiere: boolean = rolesConLlave.includes(slug);
            if (bloqueLlave) {
                bloqueLlave.classList.toggle('d-none', !requiere);
            }
            if (llaveInput) {
                llaveInput.required = requiere;
                llaveInput.disabled = !requiere;
                if (!requiere) llaveInput.value = '';
            }

            if (btnEnviar) {
                btnEnviar.textContent = label ? `Entrar como ${label}` : 'Entrar';
            }

            roleOptions.forEach((el) => {
                const active: boolean = (el.dataset.role ?? '').toLowerCase().trim() === slug;
                el.classList.toggle('active', active);
                el.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            if (enfocar) {
                const first = form.querySelector<HTMLInputElement>('#identificador');
                first?.focus();
            }
        };

        roleOptions.forEach((el) => {
            el.addEventListener('click', (ev: MouseEvent) => {
                ev.preventDefault();
                const role = el.dataset.role?.trim() ?? '';
                const idrol = el.dataset.idrol?.trim() ?? '';
                const label = el.dataset.label?.trim() ?? '';
                if (!role || !idrol || !label) return;

                conTransicion(() => aplicarRol(role, idrol, label, true), campos);

                const url = new URL(window.location.href);
                url.searchParams.set('role', role.toLowerCase());
                window.history.replaceState({}, '', url.toString());
            });
        });

        // Sincronizar rol inicial si viene preseleccionado o en ?role=
        const initialSlug = (
            roleType?.value?.trim() ||
            new URLSearchParams(window.location.search).get('role')?.trim() ||
            ''
        ).toLowerCase();

        if (initialSlug) {
            const matchOption = roleOptions.find(
                (el) => (el.dataset.role ?? '').toLowerCase().trim() === initialSlug
            );
            if (matchOption) {
                aplicarRol(
                    matchOption.dataset.role ?? initialSlug,
                    matchOption.dataset.idrol ?? idrolInput?.value ?? '',
                    matchOption.dataset.label ?? etiqueta?.textContent ?? '',
                    Boolean(roleType?.value)
                );
            }
        }

        // Toggle mostrar/ocultar contraseña
        document.querySelectorAll<HTMLButtonElement>('.toggle-pass').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.dataset.target;
                if (!targetId) return;
                const target = $<HTMLInputElement>(targetId);
                if (!target) return;

                const isPass: boolean = target.type === 'password';
                target.type = isPass ? 'text' : 'password';
                btn.textContent = isPass ? 'Ocultar' : 'Ver';
            });
        });

        // Evitar doble envío y mostrar estado al autenticar
        form.addEventListener('submit', () => {
            if (!btnEnviar) return;
            btnEnviar.disabled = true;
            btnEnviar.textContent = 'Ingresando...';
        });
    }

    // ---------- Init Home (Parallax 3D Interactivo) ----------
    const heroBgInner = document.querySelector<HTMLElement>('.hero-bg__inner');

    if (heroBgInner && !reduceMotion) {
        let rafId: number | null = null;
        let targetX = 0;
        let targetY = 0;

        const renderParallax = (): void => {
            heroBgInner.style.transition = 'none';
            heroBgInner.style.transform = `rotateY(${targetX.toFixed(2)}deg) rotateX(${targetY.toFixed(2)}deg) translateZ(0)`;
            rafId = null;
        };

        document.addEventListener('mousemove', (e: MouseEvent) => {
            if (window.innerWidth <= 0 || window.innerHeight <= 0) return;
            targetX = (window.innerWidth / 2 - e.clientX) / 50;
            targetY = (window.innerHeight / 2 - e.clientY) / 50;
            if (rafId === null) {
                rafId = window.requestAnimationFrame(renderParallax);
            }
        });

        document.addEventListener('mouseleave', () => {
            if (rafId !== null) {
                window.cancelAnimationFrame(rafId);
                rafId = null;
            }
            targetX = 0;
            targetY = 0;
            heroBgInner.style.transition = 'transform 0.5s ease';
            heroBgInner.style.transform = 'rotateY(0deg) rotateX(0deg) translateZ(0)';
        });
    }
})();