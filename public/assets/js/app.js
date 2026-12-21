document.documentElement.classList.add('js');

(() => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const header = document.querySelector('[data-header]');
    const menuToggle = document.querySelector('[data-menu-toggle]');
    const mobilePanel = document.querySelector('[data-mobile-panel]');

    const updateHeader = () => {
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 24);
        }
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    if (menuToggle && mobilePanel) {
        menuToggle.addEventListener('click', () => {
            const isOpen = mobilePanel.classList.toggle('is-open');
            menuToggle.classList.toggle('is-open', isOpen);
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Fermer le menu' : 'Ouvrir le menu');
        });

        mobilePanel.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobilePanel.classList.remove('is-open');
                menuToggle.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    const serviceEditorialImages = document.querySelectorAll('.service-page .editorial-photo');
    serviceEditorialImages.forEach((image) => {
        if ('decode' in image) {
            image.decode().catch(() => {});
        }
    });

    const revealElements = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !reduceMotion) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && entry.intersectionRatio >= 0.08) {
                    entry.target.classList.add('is-visible');
                } else if (!entry.isIntersecting) {
                    entry.target.classList.remove('is-visible');
                }
            });
        }, { threshold: [0, 0.08, 0.2], rootMargin: '0px 0px -24px 0px' });

        revealElements.forEach((element) => observer.observe(element));
    } else {
        revealElements.forEach((element) => element.classList.add('is-visible'));
    }

    const motionSections = document.querySelectorAll('.hero, .section');
    if ('IntersectionObserver' in window && !reduceMotion) {
        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                entry.target.classList.toggle('is-in-viewport', entry.isIntersecting);
            });
        }, { rootMargin: '10% 0px 10% 0px', threshold: 0 });

        motionSections.forEach((section) => sectionObserver.observe(section));
    } else {
        motionSections.forEach((section) => section.classList.add('is-in-viewport'));
    }

    if (!reduceMotion) {
        document.querySelectorAll('.tilt-card').forEach((card) => {
            card.addEventListener('mousemove', (event) => {
                const rect = card.getBoundingClientRect();
                const x = (event.clientX - rect.left) / rect.width - 0.5;
                const y = (event.clientY - rect.top) / rect.height - 0.5;
                const tilt = getComputedStyle(card).getPropertyValue('--tilt').trim() || '0deg';
                card.style.transform = `translateY(-6px) rotateX(${y * -4}deg) rotateY(${x * 5}deg) rotate(${tilt})`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

        document.querySelectorAll('.magnetic').forEach((element) => {
            element.addEventListener('mousemove', (event) => {
                const rect = element.getBoundingClientRect();
                const x = (event.clientX - rect.left - rect.width / 2) * 0.12;
                const y = (event.clientY - rect.top - rect.height / 2) * 0.12;
                element.style.transform = `translate(${x}px, ${y}px)`;
            });

            element.addEventListener('mouseleave', () => {
                element.style.transform = '';
            });
        });

        const typewriter = document.querySelector('[data-typewriter]');
        if (typewriter) {
            const fullText = typewriter.textContent.replace(/\s+/g, ' ').trim();
            if (fullText) {
                const measuredWidth = typewriter.getBoundingClientRect().width;
                typewriter.setAttribute('aria-label', fullText);
                if (measuredWidth > 0) {
                    typewriter.style.minWidth = `${Math.ceil(measuredWidth)}px`;
                }

                const typedText = document.createElement('span');
                typedText.className = 'typewriter-text';
                typedText.setAttribute('aria-hidden', 'true');
                const caret = document.createElement('span');
                caret.className = 'typewriter-caret';
                caret.setAttribute('aria-hidden', 'true');
                typewriter.textContent = '';
                typewriter.append(typedText, caret);

                let characterIndex = 0;
                const typeNextCharacter = () => {
                    characterIndex += 1;
                    typedText.textContent = fullText.slice(0, characterIndex);
                    if (characterIndex < fullText.length) {
                        window.setTimeout(typeNextCharacter, 34);
                    } else {
                        window.setTimeout(() => {
                            typewriter.classList.add('is-complete');
                            typewriter.style.minWidth = '';
                        }, 620);
                    }
                };
                window.setTimeout(typeNextCharacter, 1040);
            }
        }

        const hero = document.querySelector('[data-hero]');
        const parallax = document.querySelector('[data-parallax]');
        if (hero && parallax) {
            hero.addEventListener('mousemove', (event) => {
                const x = (event.clientX / window.innerWidth - 0.5) * 14;
                const y = (event.clientY / window.innerHeight - 0.5) * 12;
                parallax.style.transform = `translate3d(${x}px, ${y}px, 0)`;
            });

            hero.addEventListener('mouseleave', () => {
                parallax.style.transform = '';
            });
        }

        const depthGroups = [
            ['.ecosystem-core', [-20], 0.018],
            ['.service-node', [26, -18, 22, -24, 18], 0.052],
            ['.mission-visual', [-22], 0.018],
            ['.mission-quote', [17], 0.028],
            ['.pillar-card', [15, -13, 17], 0.038],
            ['.method-node', [21, -18, 24, -17], 0.048],
            ['.project-card', [19, -25, 21], 0.05],
            ['.proof-photo-card', [-18], 0.022],
            ['.testimonial-stage', [10], 0],
            ['.partner-chip', [20, -15, 18, -14], 0.045],
            ['.faq-visual', [-16], 0.018],
            ['.faq-item', [13, -11, 14, -12, 11], 0.024],
            ['.contact-visual', [-18], 0.02],
            ['.contact-cards > *', [10, -9, 11, -10], 0.028],
            ['.contact-form', [12], 0],
            ['.tech-float', [19, -15, 17, -13, 15, -16, 14, -18], 0.034],
            ['.studio-float', [20, -16, 18, -14, 16, -17, 15, -19], 0.038],
            ['.acad-float', [19, -15, 18, -14, 16, -17, 15, -18], 0.036],
            ['.orient-float', [20, -16, 18, -14, 17, -18, 15, -19], 0.038],
        ];
        const floatingItems = [];

        depthGroups.forEach(([selector, depths, rotationFactor]) => {
            document.querySelectorAll(selector).forEach((element, index) => {
                const depth = depths[index % depths.length];
                element.classList.add('scroll-float');
                floatingItems.push({
                    element,
                    depth,
                    rotationFactor,
                    direction: index % 2 === 0 ? 1 : -1,
                    documentMiddle: 0,
                    halfHeight: 0,
                });
            });
        });

        if (floatingItems.length) {
            let depthFrame = null;
            const measureFloatingItems = () => {
                floatingItems.forEach((item) => {
                    const rect = item.element.getBoundingClientRect();
                    item.documentMiddle = rect.top + window.scrollY + rect.height / 2;
                    item.halfHeight = rect.height / 2;
                    item.currentShift = item.currentShift || 0;
                    item.currentRotation = item.currentRotation || 0;
                });
            };
            const updateScrollDepth = () => {
                depthFrame = null;
                const viewportMiddle = window.innerHeight / 2;
                const currentScroll = window.scrollY;
                let needsNextFrame = false;

                floatingItems.forEach((item) => {
                    const elementMiddle = item.documentMiddle - currentScroll;
                    if (elementMiddle + item.halfHeight < -140 || elementMiddle - item.halfHeight > window.innerHeight + 140) {
                        return;
                    }

                    const progress = Math.max(-1, Math.min(1, (elementMiddle - viewportMiddle) / viewportMiddle));
                    const targetShift = progress * item.depth;
                    const targetRotation = progress * item.depth * item.rotationFactor * item.direction;
                    const shiftDelta = targetShift - item.currentShift;
                    const rotationDelta = targetRotation - item.currentRotation;

                    if (Math.abs(shiftDelta) > 0.035) {
                        item.currentShift += shiftDelta * 0.24;
                    } else {
                        item.currentShift = targetShift;
                    }

                    if (Math.abs(rotationDelta) > 0.004) {
                        item.currentRotation += rotationDelta * 0.24;
                    } else {
                        item.currentRotation = targetRotation;
                    }

                    if (item.currentShift !== targetShift || item.currentRotation !== targetRotation) {
                        needsNextFrame = true;
                    }

                    item.element.style.translate = `0 ${item.currentShift.toFixed(2)}px`;
                    item.element.style.rotate = `${item.currentRotation.toFixed(3)}deg`;
                });

                if (needsNextFrame) {
                    depthFrame = window.requestAnimationFrame(updateScrollDepth);
                }
            };
            const requestScrollDepth = () => {
                if (depthFrame === null) {
                    depthFrame = window.requestAnimationFrame(updateScrollDepth);
                }
            };
            const remeasureAndUpdate = () => {
                measureFloatingItems();
                requestScrollDepth();
            };
            measureFloatingItems();
            updateScrollDepth();
            window.addEventListener('load', remeasureAndUpdate, { once: true });
            window.addEventListener('scroll', requestScrollDepth, { passive: true });
            window.addEventListener('resize', remeasureAndUpdate, { passive: true });
        }
    }

    const navLinks = Array.from(document.querySelectorAll('.desktop-nav a[href*="#"]'));
    const navTargets = navLinks
        .map((link) => {
            const hash = new URL(link.href, window.location.href).hash;
            const section = hash ? document.querySelector(hash) : null;
            return section ? { link, section } : null;
        })
        .filter(Boolean);

    if (navTargets.length && 'IntersectionObserver' in window) {
        const activateNav = (section) => {
            navTargets.forEach(({ link, section: target }) => {
                link.classList.toggle('is-active', target === section);
            });
        };
        const navObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    activateNav(entry.target);
                }
            });
        }, { rootMargin: '-32% 0px -56% 0px', threshold: 0 });
        navTargets.forEach(({ section }) => navObserver.observe(section));
    }

    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('[data-slide]'));
        if (slides.length < 2) {
            return;
        }

        const shell = slider.closest('.testimonial-shell');
        const previous = shell?.querySelector('[data-slider-prev]');
        const next = shell?.querySelector('[data-slider-next]');
        let index = 0;
        let timer = null;

        const show = (nextIndex) => {
            index = (nextIndex + slides.length) % slides.length;
            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === index;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', String(!isActive));
            });
        };

        const start = () => {
            if (reduceMotion) {
                return;
            }
            window.clearInterval(timer);
            timer = window.setInterval(() => show(index + 1), 6800);
        };

        previous?.addEventListener('click', () => {
            show(index - 1);
            start();
        });

        next?.addEventListener('click', () => {
            show(index + 1);
            start();
        });

        shell?.addEventListener('mouseenter', () => window.clearInterval(timer));
        shell?.addEventListener('mouseleave', start);
        start();
    });

    const toast = document.querySelector('[data-toast]');
    let toastTimer = null;

    const showToast = (message, isError = false) => {
        if (!toast) {
            return;
        }

        window.clearTimeout(toastTimer);
        toast.textContent = message;
        toast.classList.toggle('is-error', isError);
        toast.classList.add('is-visible');
        toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 5200);
    };

    document.querySelectorAll('[data-contact-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const submit = form.querySelector('button[type="submit"]');
            const originalText = submit?.innerHTML;
            form.querySelectorAll('.is-invalid').forEach((field) => field.classList.remove('is-invalid'));

            if (submit) {
                submit.disabled = true;
                submit.textContent = 'Envoi en cours…';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'Accept': 'application/json' },
                });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    Object.keys(payload.errors || {}).forEach((name) => {
                        form.querySelector(`[name="${name}"]`)?.classList.add('is-invalid');
                    });
                    throw new Error(payload.message || 'Le formulaire n’a pas pu être envoyé.');
                }

                form.reset();
                showToast(payload.message || 'Votre message a bien été envoyé.');
            } catch (error) {
                showToast(error.message || 'Une erreur est survenue.', true);
            } finally {
                if (submit) {
                    submit.disabled = false;
                    submit.innerHTML = originalText;
                }
            }
        });
    });
})();
