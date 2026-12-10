(function ($) {
    "use strict";

    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // ---- Wired once for the whole session (listeners sit on window/document) ----

    // Header: add a shadow once the page scrolls; back-to-top button
    $(window).on('scroll', function () {
        var y = $(this).scrollTop();
        $('.site-header').toggleClass('is-scrolled', y > 10);
        $('.back-to-top').toggle(y > 300);
    });
    $(document).on('click', '.back-to-top', function () {
        $('html, body').animate({scrollTop: 0}, reduceMotion ? 0 : 600);
        return false;
    });

    // ---- Per-page setup: runs on every Turbo visit ----

    function initHero() {
        var isRtl = $("html").attr("dir") === "rtl";
        var $hero = $(".hero-carousel");
        if (!$hero.length) return;

        // Photo + words slide together; autoplay every 3 s, drag or swipe to move by hand
        $hero.owlCarousel({
            rtl: isRtl,
            items: 1,
            autoplay: !reduceMotion && $hero.children().length > 1,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            smartSpeed: reduceMotion ? 0 : 700,
            dots: true,
            loop: $hero.children().length > 1,
            nav: false,
            mouseDrag: true,
            touchDrag: true
        });
        var labelDots = function () {
            $hero.find('.owl-dot').each(function (i) {
                $(this).attr({ role: 'button', tabindex: 0, 'aria-label': (i + 1), 'aria-pressed': $(this).hasClass('active') });
            });
        };
        labelDots();
        $hero.on('changed.owl.carousel', function () { setTimeout(labelDots, 0); });
        $hero.on('keydown', '.owl-dot', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(this).trigger('click'); }
        });
        $hero.on('focusin', function () { $hero.trigger('stop.owl.autoplay'); });
        $hero.on('focusout', function () { if (!reduceMotion) $hero.trigger('play.owl.autoplay', [3000]); });


    }

    function initTestimonials() {
        var $t = $(".testimonial-carousel");
        if (!$t.length) return;
        $t.owlCarousel({
            items: 1,
            rtl: $("html").attr("dir") === "rtl",
            autoplay: !reduceMotion,
            smartSpeed: reduceMotion ? 0 : 1000,
            animateIn: reduceMotion ? false : 'fadeIn',
                        dots: false,
            loop: true,
            nav: true,
            navText: [
                '<i class="bi bi-chevron-left"></i>',
                '<i class="bi bi-chevron-right"></i>'
            ]
        });
    }

    function initCounters() {
        $('[data-toggle="counter-up"]').counterUp({delay: 10, time: reduceMotion ? 1 : 2000});
    }

    $(document).on('turbo:load', function () {
        $('.site-header').toggleClass('is-scrolled', $(window).scrollTop() > 10);
        $('.back-to-top').toggle($(window).scrollTop() > 300);
        initHero();
        initTestimonials();
        initCounters();
    });

    // Turbo caches a snapshot of each page: tear carousels down first so the cached copy is clean.
    $(document).on('turbo:before-cache', function () {
        $('.owl-carousel').trigger('destroy.owl.carousel');
    });

})(jQuery);
