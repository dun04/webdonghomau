(() => {
            const banner = document.querySelector('[data-hero-banner]');

            if (!banner) {
                return;
            }

            const track = banner.querySelector('[data-hero-track]');
            const slides = Array.from(banner.querySelectorAll('[data-hero-slide]'));
            const dots = Array.from(banner.querySelectorAll('[data-hero-dot]'));
            const prevButton = banner.querySelector('[data-hero-prev]');
            const nextButton = banner.querySelector('[data-hero-next]');

            if (!track || slides.length === 0) {
                return;
            }

            let currentIndex = 0;
            let autoTimer = null;
            const delay = 4200;

            const updateDots = () => {
                dots.forEach((dot, index) => {
                    dot.classList.toggle('is-active', index === currentIndex);
                });
            };

            const goTo = (targetIndex) => {
                const total = slides.length;
                currentIndex = (targetIndex + total) % total;
                track.style.transform = `translateX(-${currentIndex * 100}%)`;
                updateDots();
            };

            const stopAuto = () => {
                if (autoTimer) {
                    clearInterval(autoTimer);
                    autoTimer = null;
                }
            };

            const startAuto = () => {
                stopAuto();
                autoTimer = setInterval(() => {
                    goTo(currentIndex + 1);
                }, delay);
            };

            prevButton?.addEventListener('click', () => {
                goTo(currentIndex - 1);
                startAuto();
            });

            nextButton?.addEventListener('click', () => {
                goTo(currentIndex + 1);
                startAuto();
            });

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    goTo(index);
                    startAuto();
                });
            });

            banner.addEventListener('mouseenter', stopAuto);
            banner.addEventListener('mouseleave', startAuto);

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopAuto();
                    return;
                }

                startAuto();
            });

            goTo(0);
            startAuto();
        })();

        (() => {
            const accountMenu = document.querySelector('[data-account-menu]');
            const toggle = document.querySelector('[data-account-toggle]');

            if (!accountMenu || !toggle) {
                return;
            }

            const setOpen = (open) => {
                accountMenu.classList.toggle('is-open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            toggle.addEventListener('click', (event) => {
                event.preventDefault();
                const isOpen = accountMenu.classList.contains('is-open');
                setOpen(!isOpen);
            });

            document.addEventListener('click', (event) => {
                if (accountMenu.contains(event.target)) {
                    return;
                }

                setOpen(false);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setOpen(false);
                }
            });
        })();

        (() => {
            const banners = Array.from(document.querySelectorAll('.flash-banner'));

            if (banners.length === 0) {
                return;
            }

            const visibleMs = 2500;
            const leavingMs = 380;

            banners.forEach((banner) => {
                const wrapper = banner.closest('.section') ?? banner.parentElement;

                window.setTimeout(() => {
                    banner.classList.add('is-leaving');

                    window.setTimeout(() => {
                        if (wrapper && wrapper.parentNode) {
                            wrapper.remove();
                            return;
                        }

                        banner.remove();
                    }, leavingMs);
                }, visibleMs);
            });
        })();

        (() => {
            const openTrigger = document.querySelector('[data-detail-image-open]');
            const dialog = document.querySelector('[data-detail-image-dialog]');

            if (!openTrigger || !dialog) {
                return;
            }

            const viewport = dialog.querySelector('[data-detail-image-viewport]');
            const closeButton = dialog.querySelector('[data-detail-image-close]');

            if (!viewport || !closeButton) {
                return;
            }

            const minZoom = 0.8;
            const maxZoom = 4;
            const step = 0.15;
            let zoom = 1;

            const setZoom = (nextZoom) => {
                zoom = Math.min(maxZoom, Math.max(minZoom, nextZoom));
                dialog.style.setProperty('--detail-zoom', String(zoom));
            };

            const openDialog = () => {
                setZoom(1);
                dialog.classList.add('is-open');
                dialog.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            };

            const closeDialog = () => {
                dialog.classList.remove('is-open');
                dialog.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            };

            openTrigger.addEventListener('click', () => {
                openDialog();
            });

            closeButton.addEventListener('click', () => {
                closeDialog();
            });

            viewport.addEventListener(
                'wheel',
                (event) => {
                    event.preventDefault();

                    if (event.deltaY < 0) {
                        setZoom(zoom + step);
                        return;
                    }

                    setZoom(zoom - step);
                },
                { passive: false }
            );

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    closeDialog();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (!dialog.classList.contains('is-open')) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeDialog();
                    return;
                }

                if (event.key === '+' || event.key === '=') {
                    setZoom(zoom + step);
                    return;
                }

                if (event.key === '-' || event.key === '_') {
                    setZoom(zoom - step);
                    return;
                }

                if (event.key === '0') {
                    setZoom(1);
                }
            });
        })();
