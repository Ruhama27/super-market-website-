import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

function initStorefrontAnimations() {
    if (document.body.dataset.hmAnimationsInit === '1') {
        return;
    }
    document.body.dataset.hmAnimationsInit = '1';
    document.documentElement.classList.add('hm-js');

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const isTabletOrDesktop = window.matchMedia('(min-width: 768px)').matches;

    // 1. Scroll Reveal for Sections & Category Cards
    const revealElements = document.querySelectorAll('.reveal, .cat-card-reveal');
    if (revealElements.length > 0) {
        if (!('IntersectionObserver' in window) || prefersReducedMotion) {
            revealElements.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                {
                    threshold: 0.1,
                    rootMargin: '0px 0px -36px 0px',
                }
            );

            revealElements.forEach((el) => observer.observe(el));
        }
    }

    if (prefersReducedMotion) {
        return;
    }

    // 2. Scroll-Driven 3D Parallax for Category Image Stack (tablet & desktop)
    const stackStage = document.querySelector('[data-cat-stack]');
    if (stackStage && isTabletOrDesktop) {
        const layers = Array.from(stackStage.querySelectorAll('[data-stack-layer]'));
        if (layers.length > 0) {
            let stackTicking = false;
            const intensity = window.matchMedia('(min-width: 1024px)').matches ? 1 : 0.55;

            const updateStackParallax = () => {
                const rect = stackStage.getBoundingClientRect();
                const viewportH = window.innerHeight || 1;
                // Normalized progress: -1 (below viewport) to +1 (above viewport), 0 when centered.
                const centerOffset = (rect.top + rect.height / 2 - viewportH / 2) / (viewportH / 2 + rect.height / 2);
                const progress = Math.max(-1, Math.min(1, centerOffset));

                layers.forEach((layer) => {
                    const depthY = Number.parseFloat(layer.dataset.depthY || '20') * intensity;
                    const depthX = Number.parseFloat(layer.dataset.depthX || '0') * intensity;
                    const baseRot = Number.parseFloat(layer.dataset.rot || '0');
                    const rotShift = Number.parseFloat(layer.dataset.rotShift || '2') * intensity;
                    const scaleShift = Number.parseFloat(layer.dataset.scaleShift || '0.025') * intensity;

                    const ty = progress * depthY;
                    const tx = progress * depthX;
                    const rot = baseRot + progress * rotShift;
                    const scale = 1 - Math.abs(progress) * scaleShift;

                    layer.style.transform = `translate3d(${tx.toFixed(1)}px, ${ty.toFixed(1)}px, 0) rotate(${rot.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
                });

                stackTicking = false;
            };

            updateStackParallax();

            window.addEventListener(
                'scroll',
                () => {
                    if (!stackTicking) {
                        window.requestAnimationFrame(updateStackParallax);
                        stackTicking = true;
                    }
                },
                { passive: true }
            );
        }
    }

    if (!hasFinePointer) {
        return;
    }

    // 3. Subtle Pointer-Driven 3D Tilt (Hero stage & Product cards, desktop only)
    const tiltElements = document.querySelectorAll('[data-tilt]');
    tiltElements.forEach((el) => {
        const maxDeg = Number.parseFloat(el.dataset.tilt || '5');
        const target = el.querySelector('.stage-3d-inner') || el;

        el.addEventListener('pointermove', (event) => {
            const rect = el.getBoundingClientRect();
            const px = (event.clientX - rect.left) / rect.width;
            const py = (event.clientY - rect.top) / rect.height;
            const rotateY = (px - 0.5) * maxDeg * 2;
            const rotateX = (0.5 - py) * maxDeg * 2;

            target.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateY(-2px)`;
        });

        el.addEventListener('pointerleave', () => {
            target.style.transform = '';
        });
    });

    // 4. Subtle Scroll Parallax for hero backdrop glow
    const parallaxElements = document.querySelectorAll('[data-parallax]');
    if (parallaxElements.length > 0) {
        let ticking = false;

        const updateParallax = () => {
            const scrollY = window.scrollY;
            parallaxElements.forEach((el) => {
                const speed = Number.parseFloat(el.dataset.parallax || '0.06');
                const offset = Math.max(-24, Math.min(24, scrollY * speed));
                el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
            });
            ticking = false;
        };

        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    window.requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            },
            { passive: true }
        );
    }

    // 5. Magnetic Button Interaction (desktop fine pointer only, max 7px translation)
    const magneticWrappers = document.querySelectorAll('[data-magnetic]');
    magneticWrappers.forEach((wrapper) => {
        const button = wrapper.querySelector('.magnetic-btn') || wrapper;
        const maxOffset = Number.parseFloat(wrapper.dataset.magneticStrength || '7');
        let rafId = null;

        wrapper.addEventListener('pointermove', (event) => {
            if (rafId !== null) {
                window.cancelAnimationFrame(rafId);
            }

            rafId = window.requestAnimationFrame(() => {
                const rect = wrapper.getBoundingClientRect();
                const relX = (event.clientX - rect.left) / rect.width - 0.5;
                const relY = (event.clientY - rect.top) / rect.height - 0.5;
                const moveX = Math.max(-maxOffset, Math.min(maxOffset, relX * maxOffset * 2));
                const moveY = Math.max(-maxOffset, Math.min(maxOffset, relY * maxOffset * 2));

                button.style.transform = `translate3d(${moveX.toFixed(2)}px, ${moveY.toFixed(2)}px, 0) scale(1.02)`;
                rafId = null;
            });
        });

        wrapper.addEventListener('pointerleave', () => {
            if (rafId !== null) {
                window.cancelAnimationFrame(rafId);
                rafId = null;
            }
            button.style.transform = '';
        });
    });
}

document.addEventListener('DOMContentLoaded', initStorefrontAnimations);
