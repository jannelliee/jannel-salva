jQuery(document).ready(function($) {
    // --- 1. CACHED SELECTORS ---
    const $window = $(window);
    const $body = $('body');
    const $headerInner = $('.header-inner');
    const $notificationBar = $('.notification-bar');
    
    // --- 2. NOTIFICATION & MENU LOGIC ---
    if (localStorage.getItem('topBarClosed') === 'true') {
        $notificationBar.hide();
    }

    // Combined close logic
    $('.close-top-bar').on('click', function() {
        $notificationBar.slideUp(300);
        localStorage.setItem('topBarClosed', 'true');
    });

    // Mobile Menu Toggle
    $('.menu-toggle').on('click', function() {
        $('.mobile-menu, .menu-overlay').addClass('active');
        $body.addClass('menu-open');
    });

    $('.menu-overlay, .menu-close').on('click', function() {
        $('.mobile-menu, .menu-overlay').removeClass('active');
        $body.removeClass('menu-open');
    });

    // --- 3. SLICK SLIDERS ---
    $('.cs-slider-section').each(function() {
        const $section = $(this);
        const $slider = $section.find('.cs-slick-slider');
        const $current = $section.find('.current');
        const $total = $section.find('.total');

        $slider.on('init', function(event, slick) {
            const count = slick.slideCount;
            $total.text(count < 10 ? '0' + count : count);
        });

        $slider.slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: true,
            autoplay: true,
            autoplaySpeed: 3000,
            pauseOnHover: true,
            speed: 800,
            appendArrows: $section.find('.slider-arrows'), 
            prevArrow: '<button class="arrow slick-prev"></button>',
            nextArrow: '<button class="arrow slick-next"></button>',
            responsive: [
                { breakpoint: 1025, settings: { slidesToShow: 2 } },
                { breakpoint: 768, settings: { slidesToShow: 1 } }
            ]
        });

        $slider.on('afterChange', function(event, slick, currentSlide) {
            let i = (currentSlide || 0) + 1;
            $current.text(i < 10 ? '0' + i : i);
        });
    });

    // --- 4. SCROLL PERFORMANCE (Sticky Header) ---
    let lastScrollTop = 0;
    $window.on('scroll', function() {
        let scrollTop = $window.scrollTop();
        let triggerPoint = $notificationBar.is(':visible') ? $notificationBar.outerHeight() : 0;

        if (scrollTop <= triggerPoint) {
            $headerInner.removeClass('is-sticky header-hidden');
        } else if (scrollTop > lastScrollTop && scrollTop > triggerPoint + 50) {
            $headerInner.addClass('header-hidden').removeClass('is-sticky');
        } else {
            $headerInner.removeClass('header-hidden').addClass('is-sticky');
        }
        lastScrollTop = scrollTop;
    });

    // --- 5. INTERSECTION OBSERVER (Scroll Reveals & Stats) ---
    const observerOptions = { threshold: 0.2 };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const $el = $(entry.target);

                // Handle Header Reveal
                if ($el.is('h1, h2')) {
                    $el.addClass('is-visible');
                }

                // Handle Stats Counter
                if ($el.hasClass('banner-stats')) {
                    $el.find('.stat-num').each(function() {
                        const $this = $(this);
                        $({ countNum: 0 }).animate({ countNum: $this.data('target') }, {
                            duration: 2000,
                            easing: 'swing',
                            step: function() { $this.text(Math.floor(this.countNum)); },
                            complete: function() { $this.text(this.countNum); }
                        });
                    });
                    observer.unobserve(entry.target); // Stop watching stats once fired
                }
            }
        });
    }, observerOptions);

    // Attach observer
    $('h1, h2, .banner-stats').each(function() {
        observer.observe(this);
    });
});