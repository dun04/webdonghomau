(() => {
    const banner = document.querySelector('[data-hero-banner]');

    if (banner) {
        const track = banner.querySelector('[data-hero-track]');
        const slides = Array.from(banner.querySelectorAll('[data-hero-slide]'));
        const dots = Array.from(banner.querySelectorAll('[data-hero-dot]'));
        const prevButton = banner.querySelector('[data-hero-prev]');
        const nextButton = banner.querySelector('[data-hero-next]');

        if (track && slides.length > 0) {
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
                } else {
                    startAuto();
                }
            });

            goTo(0);
            startAuto();
        }
    }

    // Scroll Reveal Intersection Observer (Chỉnh sửa: Chỉ reveal 1 lần duy nhất)
    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length > 0) {
        const observerOptions = {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    // Quan trọng: Dừng theo dõi sau khi đã hiện để không bị nháy khi lướt ngược lại
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        revealElements.forEach((el) => observer.observe(el));
    }

    // Scroll Direction for Navbar (Hide on scroll down, show on scroll up)
    const shell = document.querySelector('.shell');
    if (shell) {
        let lastScrollY = window.scrollY;
        let ticking = false;

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    const currentScrollY = window.scrollY;
                    const scrollDiff = Math.abs(currentScrollY - lastScrollY);

                    if (currentScrollY > 120) {
                        // Chỉ chuyển đổi nếu lướt đủ xa (tránh nháy khi rung tay)
                        if (scrollDiff > 8) {
                            if (currentScrollY > lastScrollY) {
                                shell.classList.add('nav-hidden');
                                shell.classList.remove('nav-visible');
                            } else {
                                shell.classList.add('nav-visible');
                                shell.classList.remove('nav-hidden');
                            }
                        }
                    } else if (currentScrollY <= 10) {
                        shell.classList.remove('nav-hidden');
                        shell.classList.remove('nav-visible');
                    }

                    lastScrollY = currentScrollY;
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
    }

    // Account Dropdown
    const accountMenu = document.querySelector('[data-account-menu]');
    const toggle = document.querySelector('[data-account-toggle]');
    if (accountMenu && toggle) {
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
            if (!accountMenu.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        });
    }

    // Flash Banner Auto-remove
    const banners = Array.from(document.querySelectorAll('.flash-banner'));
    if (banners.length > 0) {
        const visibleMs = 2500;
        const leavingMs = 380;
        banners.forEach((banner) => {
            const wrapper = banner.closest('.section') ?? banner.parentElement;
            window.setTimeout(() => {
                banner.classList.add('is-leaving');
                window.setTimeout(() => {
                    if (wrapper && wrapper.parentNode && wrapper.children.length === 1) {
                        wrapper.remove();
                    } else {
                        banner.remove();
                    }
                }, leavingMs);
            }, visibleMs);
        });
    }

    // Image Zoom Dialog
    const openTrigger = document.querySelector('[data-detail-image-open]');
    const dialog = document.querySelector('[data-detail-image-dialog]');
    if (openTrigger && dialog) {
        const viewport = dialog.querySelector('[data-detail-image-viewport]');
        const closeButton = dialog.querySelector('[data-detail-image-close]');
        if (viewport && closeButton) {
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

            openTrigger.addEventListener('click', openDialog);
            closeButton.addEventListener('click', closeDialog);

            viewport.addEventListener('wheel', (event) => {
                event.preventDefault();
                setZoom(event.deltaY < 0 ? zoom + step : zoom - step);
            }, { passive: false });

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) closeDialog();
            });

            document.addEventListener('keydown', (event) => {
                if (!dialog.classList.contains('is-open')) return;
                if (event.key === 'Escape') closeDialog();
                else if (event.key === '+' || event.key === '=') setZoom(zoom + step);
                else if (event.key === '-' || event.key === '_') setZoom(zoom - step);
                else if (event.key === '0') setZoom(1);
            });
        }
    }
})();
