jQuery(document).ready(function () {
    jQuery(".header-slider").slick({
        dots: false,
        autoplay: true,
        infinite: true,
        speed: 300,
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
		adaptiveHeight: true,
    });
    jQuery(".home-section-3").slick({
        dots: false,
        autoplay: true,
        infinite: true,
        speed: 300,
        slidesToShow: 5,
        slidesToScroll: 1,
        arrows: false,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 4,
                slidesToScroll: 1,
                infinite: true,
            },
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1,
                infinite: true,
            },
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
                infinite: true,
            },
        },
        ],
    });

    jQuery(".home-section-2-left").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        infinite: true,
        speed: 300,
        arrows: false,
        asNavFor: '.home-section-2-right',
        arrows: false,
    });
    jQuery(".home-section-2-right").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        infinite: true,
        speed: 300,
        asNavFor: '.home-section-2-left',
        dots: false,
        arrows: false,
    });



    jQuery('.search-toggle').addClass('closed');

    jQuery('.search-toggle .search-icon').click(function (e) {
        if (jQuery('.search-toggle').hasClass('closed')) {
            jQuery('.search-toggle').removeClass('closed').addClass('opened');
            jQuery('.search-toggle, .search-container').addClass('opened');
            jQuery('#search-terms').focus();
        } else {
            jQuery('.search-toggle').removeClass('opened').addClass('closed');
            jQuery('.search-toggle, .search-container').removeClass('opened');
        }
    });

});