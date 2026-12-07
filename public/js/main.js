(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();


    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 90) {
            $('.nav-bar').addClass('fixed-top').css('padding', '0');
        } else {
            $('.nav-bar').removeClass('fixed-top').css('padding', '0px 90px');
        }
    });


    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Modal Video
    $(document).ready(function () {
        var $videoSrc;
        $('.btn-play').click(function () {
            $videoSrc = $(this).data("src");
        });
        console.log($videoSrc);

        $('#videoModal').on('shown.bs.modal', function (e) {
            $("#video").attr('src', $videoSrc + "?autoplay=1&amp;modestbranding=1&amp;showinfo=0");
        })

        $('#videoModal').on('hide.bs.modal', function (e) {
            $("#video").attr('src', $videoSrc);
        })
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });


    // Donation progress bars are sized in the markup (works without JS).


    // Header carousel
    // Header: add a shadow once the page scrolls
    var $header = $('.site-header');
    var onScroll = function () { $header.toggleClass('is-scrolled', $(window).scrollTop() > 10); };
    $(window).on('scroll', onScroll); onScroll();

    // Hero carousel: gentle fade, pauses on hover/focus, no autoplay when the user prefers reduced motion
    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var isRtl = $("html").attr("dir") === "rtl";
    var $hero = $(".hero-carousel");
    $hero.owlCarousel({
        animateOut: reduceMotion ? false : 'fadeOut',
        rtl: isRtl,
        items: 1,
        autoplay: !reduceMotion && $hero.children().length > 1,
        autoplayTimeout: 7000,
        autoplayHoverPause: true,
        smartSpeed: reduceMotion ? 0 : 700,
        dots: true,
        loop: $hero.children().length > 1,
        nav: true,
        navElement: 'button type="button"',
        navText: [
            '<i class="bi bi-chevron-' + (isRtl ? 'right' : 'left') + '" aria-hidden="true"></i>',
            '<i class="bi bi-chevron-' + (isRtl ? 'left' : 'right') + '" aria-hidden="true"></i>'
        ]
    });
    $hero.find('.owl-prev, .owl-next').removeAttr('role');
    $hero.find('.owl-prev').attr('aria-label', $hero.closest('.hero').data('prev'));
    $hero.find('.owl-next').attr('aria-label', $hero.closest('.hero').data('next'));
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
    $hero.on('focusout', function () { if (!reduceMotion) $hero.trigger('play.owl.autoplay', [7000]); });


    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        items: 1,
         rtl:$("html").attr("lang") == "ar" ? true : false,
        autoplay: true,
        smartSpeed: 1000,
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
        dots: false,
        loop: true,
        nav: true,
        navText : [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ]
    });


})(jQuery);

