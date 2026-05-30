scrollCue.init({
    percentage : 0.8
});

const fileUploadHandler = (e) => {
  placeholderInput = document.querySelector('#resume-name');
  if(e.target.files.length > 0){
    placeholderInput.value = e.target.files[0].name;
    console.log(e.target.files[0].name, "File Uploaded");
  }else{
    placeholderInput.value = "";
  }
}

document.addEventListener( 'DOMContentLoaded', function() {

    $(document).ready(function() {
        $(window).scroll(function() {
            if ($(document).scrollTop() > 100) {
            $("header").addClass("scrolled");
            } else {
            $("header").removeClass("scrolled");
            }
        });
    });

    if(document.querySelector('.main-banner-slider')){
        var mainBannerSplide = new Splide( '.main-banner-slider',{
            type: 'loop',
            drag: false,
            arrows: false,
            autoplay: true,
            interval: 6000,
            speed: 1000,
        });
        mainBannerSplide.mount();
    }

    if(document.querySelector('.industries-splide')){
        var indSplide = new Splide( '.industries-splide',{
            type   : 'loop',
            perPage: 2,
            perMove: 1,
            pagination: false,
            gap: '30px',
            arrows: true,
            classes: {
                arrows: 'splide__arrows your-class-arrows',
                arrow : 'splide__arrow your-class-arrow',
                prev  : 'splide__arrow--prev your-class-prev',
                next  : 'splide__arrow--next your-class-next',
            },
            breakpoints: {
                767: {
                    perPage: 1,
                },
            }
        });
        indSplide.mount();
    }
    

    if(document.querySelector('.partner-splide')){
        var partnerSplide = new Splide( '.partner-splide', {
            type   : 'loop',
            drag   : 'free',
            focus  : 'center',
            pagination: false,
            arrows: false,
            perPage: 5,
            autoScroll: {
                speed: 1,
            },
            breakpoints: {
                991: {
                    perPage: 3,
                },
                767: {
                    perPage: 2,
                },
            }
        } );
        partnerSplide.mount(window.splide.Extensions);
    }

    if(document.querySelector('.capa-splide')){
        var capSplide = new Splide( '.capa-splide', {
            arrows: true,
            pagination: false,
            perPage: 1,
            classes: {
                arrows: 'splide__arrows your-class-arrows',
                arrow : 'splide__arrow your-class-arrow',
                prev  : 'splide__arrow--prev your-class-prev',
                next  : 'splide__arrow--next your-class-next',
            },
        } );
    }

    if(document.querySelector('.capa-imgs-splide')){
        var capImgSplide = new Splide( '.capa-imgs-splide', {
            arrows: false,
            pagination: false,
            perPage: 1,
        } );
        capSplide.sync(capImgSplide)
        capSplide.mount();
        capImgSplide.mount();
    }

    if(document.querySelector('.manufacturing-splide')){
        var manSplide = new Splide( '.manufacturing-splide', {
            arrows: true,
            pagination: false,
            perPage: 1,
            classes: {
                arrows: 'splide__arrows your-class-arrows',
                arrow : 'splide__arrow your-class-arrow',
                prev  : 'splide__arrow--prev your-class-prev',
                next  : 'splide__arrow--next your-class-next',
            },
        } );
    }

    if(document.querySelector('.manufacturing-imgs-splide')){
        var manImgSplide = new Splide( '.manufacturing-imgs-splide', {
            arrows: false,
            pagination: false,
            perPage: 1,
        } );
        manSplide.sync(manImgSplide)
        manSplide.mount();
        manImgSplide.mount();
    }

    if(document.querySelector('.certification-slider')){
        var certSlider = new Splide( '.certification-slider', {
            type: "loop",
            arrows: true,
            perPage: 4,
            pagination: false,
            perMove: 1,
            gap: '40px',
            classes: {
                arrows: 'splide__arrows your-class-arrows',
                arrow : 'splide__arrow your-class-arrow',
                prev  : 'splide__arrow--prev your-class-prev',
                next  : 'splide__arrow--next your-class-next',
            },
            breakpoints: {
                991: {
                    perPage: 2,
                    gap: '20px',
                },
                767: {
                    perPage: 1,
                },
            }
        } );
        certSlider.mount();
    }

    if(document.querySelector('.support-splide')){
        var supportSlider = new Splide( '.support-splide', {
            arrows: true,
            perPage: 3,
            pagination: false,
            perMove: 1,
            gap: '40px',
            classes: {
                arrows: 'splide__arrows your-class-arrows',
                arrow : 'splide__arrow your-class-arrow',
                prev  : 'splide__arrow--prev your-class-prev',
                next  : 'splide__arrow--next your-class-next',
            },
            breakpoints: {
                991: {
                    perPage: 2,
                },
                767: {
                    perPage: 1,
                },
            }
        } );
        supportSlider.mount();
    }

    if(document.querySelector('.related-splide')){
        var relatedSlider = new Splide( '.related-splide', {
            arrows: true,
            perPage: 4,
            pagination: false,
            perMove: 1,
            gap: '48px',
            classes: {
                arrows: 'splide__arrows your-class-arrows',
                arrow : 'splide__arrow your-class-arrow',
                prev  : 'splide__arrow--prev your-class-prev',
                next  : 'splide__arrow--next your-class-next',
            },
            breakpoints: {
                991: {
                    perPage: 2,
                },
                767: {
                    perPage: 1,
                },
            }
        } );
        relatedSlider.mount();
    }

    if(document.querySelector('.featured-blog-splide')){
        var featBlogSlider = new Splide( '.featured-blog-splide', {
            arrows: false,
            perPage: 1,
            pagination: true,
            perMove: 1
        } );
        featBlogSlider.mount();
    }

    var a = 0;
    $(window).scroll(function() {
        var scrolltop = $(window).scrollTop();
        if($("*").hasClass("count-trigger")){
        var oTop = $('.count-trigger').offset().top - window.innerHeight;
            if (a === 0 && scrolltop > oTop) {
                    $('.count').each(function () {
                        $(this).prop('Counter',0).animate({
                            Counter: $(this).text()
                        }, {
                            duration: 5000,
                            easing: 'swing',
                            step: function (now) {
                                $(this).text(Math.ceil(now));
                            }
                        });
                    });
            a = 1;
            }
        }
    });

});

var $industryGrid = $('.industry-filter-row').isotope({
    // filter: ''
});
  
$('.industry-filter-button-group').on( 'click', 'button', function() {
    var filterValue = $(this).attr('data-filter');
    $('.industry-filter-button-group').find('.is-checked').removeClass('is-checked');
    $(this).addClass('is-checked');
    $industryGrid.isotope({ filter: filterValue });
});
