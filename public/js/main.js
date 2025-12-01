/**
 * Main JavaScript - Bilingual Website
 */

(function() {
    'use strict';

    // ============================================
    // DOM Ready
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        initNavbarScroll();
        initSmoothScroll();
        initFormValidation();
        initAnimations();
    });

    // ============================================
    // Navbar Scroll Effect
    // ============================================
    function initNavbarScroll() {
        const navbar = document.querySelector('.navbar');
        if (!navbar) return;

        let lastScroll = 0;

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            // Add shadow on scroll
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            lastScroll = currentScroll;
        });
    }

    // ============================================
    // Smooth Scroll for Anchor Links
    // ============================================
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;

                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    // ============================================
    // Form Validation Enhancement
    // ============================================
    function initFormValidation() {
        const forms = document.querySelectorAll('form');

        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            });

            // Real-time validation
            const inputs = form.querySelectorAll('input, textarea');
            inputs.forEach(function(input) {
                input.addEventListener('blur', function() {
                    validateInput(this);
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid')) {
                        validateInput(this);
                    }
                });
            });
        });
    }

    function validateInput(input) {
        if (input.checkValidity()) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
        }
    }

    // ============================================
    // Scroll Animations
    // ============================================
    function initAnimations() {
        // Check if IntersectionObserver is supported
        if (!('IntersectionObserver' in window)) return;

        const animateElements = document.querySelectorAll('.card, .stat-item, .feature-icon');

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        animateElements.forEach(function(el) {
            el.style.opacity = '0';
            observer.observe(el);
        });
    }

    // ============================================
    // Language Switcher
    // ============================================
    window.switchLanguage = function(locale) {
        const currentPath = window.location.pathname;
        const segments = currentPath.split('/').filter(Boolean);

        // Replace first segment with new locale
        if (segments.length > 0) {
            if (['en', 'ar'].includes(segments[0])) {
                segments[0] = locale;
            } else {
                segments.unshift(locale);
            }
        } else {
            segments.push(locale);
        }

        window.location.href = '/' + segments.join('/');
    };

    // ============================================
    // Alert Auto-dismiss
    // ============================================
    document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
        setTimeout(function() {
            const closeBtn = alert.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.click();
            }
        }, 5000);
    });

    // ============================================
    // Back to Top Button (optional)
    // ============================================
    function createBackToTop() {
        const btn = document.createElement('button');
        btn.id = 'backToTop';
        btn.className = 'btn btn-primary rounded-circle position-fixed';
        btn.style.cssText = 'bottom: 20px; right: 20px; width: 50px; height: 50px; display: none; z-index: 1000;';
        btn.innerHTML = '<i class="bi bi-arrow-up"></i>';
        document.body.appendChild(btn);

        // RTL adjustment
        if (document.body.classList.contains('rtl')) {
            btn.style.right = 'auto';
            btn.style.left = '20px';
        }

        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                btn.style.display = 'block';
            } else {
                btn.style.display = 'none';
            }
        });

        btn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Uncomment to enable back to top button
    // createBackToTop();

})();
