/**
 * Cabana Real Estate Theme - Main JavaScript
 *
 * @package Cabana_Real_Estate
 */

(function ($) {
    'use strict';

    /**
     * Mobile Menu Toggle
     */
    $(document).ready(function () {
        /**
         * Sticky Header — turn solid white on scroll
         */
        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 50) {
                $('.site-header').addClass('scrolled');
            } else {
                $('.site-header').removeClass('scrolled');
            }
        });

        const mobileMenuButton = $('#mobile-menu-toggle');
        const mainNav = $('.main-nav');

        if (mobileMenuButton.length) {
            mobileMenuButton.on('click', function (e) {
                e.preventDefault();
                mainNav.toggleClass('active');
            });

            // Close menu when clicking on a link
            mainNav.find('a').on('click', function () {
                mainNav.removeClass('active');
            });

            // Close menu when clicking outside
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.header-container').length) {
                    mainNav.removeClass('active');
                }
            });
        }
    });

    /**
     * Property Gallery Slider
     */
    function initGallerySlider() {
        const sliderContainer = $('.slider-container');
        if (!sliderContainer.length) return;

        const slides = $('.slider-image');
        const dots = $('.slider-dot');
        const prevBtn = $('#slider-prev');
        const nextBtn = $('#slider-next');
        let currentIndex = 0;

        function showSlide(index) {
            if (slides.length === 0) return;

            currentIndex = (index + slides.length) % slides.length;

            slides.removeClass('active');
            dots.removeClass('active');

            slides.eq(currentIndex).addClass('active');
            dots.eq(currentIndex).addClass('active');
        }

        if (prevBtn.length) {
            prevBtn.on('click', function (e) {
                e.preventDefault();
                showSlide(currentIndex - 1);
            });
        }

        if (nextBtn.length) {
            nextBtn.on('click', function (e) {
                e.preventDefault();
                showSlide(currentIndex + 1);
            });
        }

        dots.on('click', function (e) {
            e.preventDefault();
            const index = $(this).data('index');
            showSlide(index);
        });

        // Keyboard navigation
        $(document).on('keydown', function (e) {
            if (!sliderContainer.is(':visible')) return;
            if (e.keyCode === 37) showSlide(currentIndex - 1); // Left arrow
            if (e.keyCode === 39) showSlide(currentIndex + 1); // Right arrow
        });
    }

    /**
     * Contact Form Handler
     */
    function handleContactForm() {
        const contactForm = $('#contact-form');
        if (!contactForm.length) return;

        contactForm.on('submit', function (e) {
            e.preventDefault();

            const formData = {
                action: 'send_contact_email',
                security: $('[name="security"]').val(),
                contact_name: $('[name="contact_name"]').val(),
                contact_email: $('[name="contact_email"]').val(),
                contact_phone: $('[name="contact_phone"]').val(),
                contact_subject: $('[name="contact_subject"]').val(),
                contact_message: $('[name="contact_message"]').val(),
            };

            $.ajax({
                type: 'POST',
                url: cabanaMeta.ajaxurl,
                data: formData,
                success: function (response) {
                    alert('Message sent successfully! We will contact you soon.');
                    contactForm[0].reset();
                },
                error: function () {
                    alert('An error occurred. Please try again later.');
                }
            });
        });
    }

    /**
     * Property Inquiry Form Handler
     */
    function handlePropertyInquiry() {
        const inquiryForm = $('#property-inquiry-form');
        if (!inquiryForm.length) return;

        inquiryForm.on('submit', function (e) {
            e.preventDefault();

            const formData = {
                action: 'send_property_inquiry',
                security: $('[name="security"]').val(),
                property_id: $('[name="property_id"]').val(),
                property_title: $('[name="property_title"]').val(),
                inquiry_name: $('[name="inquiry_name"]').val(),
                inquiry_email: $('[name="inquiry_email"]').val(),
                inquiry_phone: $('[name="inquiry_phone"]').val(),
                inquiry_message: $('[name="inquiry_message"]').val(),
            };

            $.ajax({
                type: 'POST',
                url: cabanaMeta.ajaxurl,
                data: formData,
                success: function (response) {
                    alert('Inquiry sent successfully! Our team will contact you soon.');
                    inquiryForm[0].reset();
                },
                error: function () {
                    alert('An error occurred. Please try again later.');
                }
            });
        });
    }

    /**
     * Smooth Scrolling
     */
    function initSmoothScroll() {
        $('a[href^="#"]').on('click', function (e) {
            const href = $(this).attr('href');
            if (href === '#') return;

            const target = $(href);
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 300);
            }
        });
    }

    /**
     * Add Active Class to Menu Items
     */
    function highlightCurrentMenuItems() {
        const currentPath = window.location.pathname;
        $('.main-nav a').each(function () {
            const href = $(this).attr('href');
            if (!href) return;

            // Extract the path from the href
            let hrefPath = href.replace(window.location.origin, '');

            // Special handling for home link
            if (hrefPath === '/' && currentPath === '/') {
                $(this).addClass('active');
            }
            // For other links, check if current path starts with the href path
            else if (hrefPath !== '/' && currentPath.startsWith(hrefPath)) {
                $(this).addClass('active');
            }
        });
    }

    /**
     * Lazy Load Images
     */
    function initLazyLoad() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => imageObserver.observe(img));
        }
    }

    /**
     * Initialize Partners Carousel
     */
    function initPartnersCarousel() {
        const carousel = document.querySelector('.partners-carousel');
        const wrapper = document.querySelector('.partners-carousel-wrapper');

        if (!carousel || !wrapper) return;

        let position = 0;
        let isHovered = false;
        const scrollSpeed = 0.5; // pixels per frame
        let scrollWidth = 0;
        let halfWidth = 0; // Width of one set (8 items)

        // Measure carousel dimensions after everything loads
        function measureCarousel() {
            // Get all items
            const items = carousel.querySelectorAll('.partner-item');

            if (items.length < 8) return; // Need at least 8 items

            // Measure the combined width of items 0-7 (first set)
            let totalWidth = 0;
            const style = window.getComputedStyle(carousel);
            const gap = style.gap ? parseInt(style.gap) : 0;

            for (let i = 0; i < 8; i++) {
                totalWidth += items[i].offsetWidth;
                if (i < 7) totalWidth += gap;
            }

            halfWidth = totalWidth + gap; // Include gap after the set
            scrollWidth = carousel.scrollWidth;
        }

        // Initial measurement
        setTimeout(measureCarousel, 200);

        // Remeasure on window resize
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(measureCarousel, 200);
        });

        // Function to update centered logo styling
        function updateCenteredLogos() {
            const items = carousel.querySelectorAll('.partner-item');
            const wrapperRect = wrapper.getBoundingClientRect();
            const wrapperWidth = wrapperRect.width;
            const wrapperCenter = wrapperRect.left + wrapperWidth / 2;
            const centerThreshold = wrapperWidth * 0.25;

            items.forEach(item => {
                const itemRect = item.getBoundingClientRect();
                const itemCenter = itemRect.left + itemRect.width / 2;
                const distance = Math.abs(wrapperCenter - itemCenter);

                if (distance < centerThreshold) {
                    item.classList.add('centered');
                } else {
                    item.classList.remove('centered');
                }
            });
        }

        // Handle hover
        wrapper.addEventListener('mouseenter', () => {
            isHovered = true;
        });

        wrapper.addEventListener('mouseleave', () => {
            isHovered = false;
        });

        // Animation loop
        function animate() {
            if (!isHovered) {
                position += scrollSpeed;

                // Seamless infinite loop - reset when reaching halfway point
                if (halfWidth > 0 && position >= halfWidth) {
                    // Instant reset without transition for seamless loop
                    carousel.style.transition = 'none';
                    position = 0;
                    carousel.style.transform = `translateX(-${position}px)`;

                    // Re-enable transition after reset
                    setTimeout(() => {
                        carousel.style.transition = 'transform 0.05s linear';
                    }, 10);
                } else {
                    carousel.style.transform = `translateX(-${position}px)`;
                }
            }

            updateCenteredLogos();
            requestAnimationFrame(animate);
        }

        animate();
    }
/**
     * Cookie Consent Banner
     */
    function initCookieBanner() {
        const banner      = document.getElementById('cabana-cookie-banner');
        const btnAcceptAll  = document.getElementById('cookie-accept-all');
        const btnRejectAll  = document.getElementById('cookie-reject-all');
        const btnSavePrefs  = document.getElementById('cookie-save-prefs');
        const chkAnalytics  = document.getElementById('consent-analytics');
        const chkAds        = document.getElementById('consent-ads');

        if (!banner) return;

        const COOKIE_NAME    = 'cabana_cookie_consent';
        const COOKIE_EXPIRY  = 180; // days

        /* ── Helpers ── */
        function setCookie(name, value, days) {
            const expires = new Date(Date.now() + days * 864e5).toUTCString();
            document.cookie = name + '=' + encodeURIComponent(value) + '; expires=' + expires + '; path=/; SameSite=Lax';
        }

        function getCookie(name) {
            return (document.cookie.match('(?:^|;)\\s*' + name + '=([^;]*)') || [])[1];
        }

        function hideBanner() {
            banner.classList.remove('cookie-visible');
            // Remove from DOM after animation
            setTimeout(function () { banner.style.display = 'none'; }, 500);
        }

        function saveConsent(analytics, ads) {
            const consent = JSON.stringify({ analytics: analytics, ads: ads, ts: Date.now() });
            setCookie(COOKIE_NAME, consent, COOKIE_EXPIRY);
            // Notify GTM of the user's choice
            if (typeof gtag === 'function') {
                gtag('consent', 'update', {
                    'analytics_storage':  analytics ? 'granted' : 'denied',
                    'ad_storage':         ads       ? 'granted' : 'denied',
                    'ad_user_data':       ads       ? 'granted' : 'denied',
                    'ad_personalization': ads       ? 'granted' : 'denied'
                });
            }

            hideBanner();
        }

        /* ── Check if already consented ── */
        if (getCookie(COOKIE_NAME)) {
            // Already decided — keep banner hidden
            banner.style.display = 'none';
            return;
        }

        /* ── Auto-check analytics & marketing by default ── */
        if (chkAnalytics) chkAnalytics.checked = true;
        if (chkAds)       chkAds.checked       = true;

        /* ── Show banner with slight delay for polish ── */
        setTimeout(function () {
            banner.classList.add('cookie-visible');
        }, 800);

        /* ── Button handlers ── */
        if (btnAcceptAll) {
            btnAcceptAll.addEventListener('click', function () {
                if (chkAnalytics) chkAnalytics.checked = true;
                if (chkAds)       chkAds.checked       = true;
                saveConsent(true, true);
            });
        }

        if (btnRejectAll) {
            btnRejectAll.addEventListener('click', function () {
                if (chkAnalytics) chkAnalytics.checked = false;
                if (chkAds)       chkAds.checked       = false;
                saveConsent(false, false);
            });
        }

        if (btnSavePrefs) {
            btnSavePrefs.addEventListener('click', function () {
                const analytics = chkAnalytics ? chkAnalytics.checked : false;
                const ads       = chkAds       ? chkAds.checked       : false;
                saveConsent(analytics, ads);
            });
        }
    }

    /**
     * Initialize all functions on document ready
     */
    $(document).ready(function () {
        initGallerySlider();
        handleContactForm();
        handlePropertyInquiry();
        initSmoothScroll();
        highlightCurrentMenuItems();
        initLazyLoad();
        initPartnersCarousel();
        initCookieBanner();
    });

})(jQuery);

