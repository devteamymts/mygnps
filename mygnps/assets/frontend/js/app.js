$(document).ready(function () {
    let lastScrollTop = 0;

  $(window).on('scroll', function() {
    let st = $(this).scrollTop();

    if (st < 100) {
      // Near the top always remove the class
      $('header').removeClass('scrolled');
    } else if (st > lastScrollTop) {
      // Scrolling down
      $('header').removeClass('scrolled');
    } else if (st < lastScrollTop) {
      // Scrolling up
      $('header').addClass('scrolled');
    }

    lastScrollTop = st;
  });
  
  $("button.menu-toggle-btn").click(function(){
      $("nav.navbar.navbar-expand").toggleClass("active")
      $(this).toggleClass("active")
  })
  
  $(".plus-cntent-btn").click(function(){
      $(this).parents(".plus-content-image-block").toggleClass("active")
  })
});

 const alumniSlider = new Swiper('.alumni-slider', {
    slidesPerView: 1,
    spaceBetween: 40,
    loop: true,
    centeredSlides: true,
    navigation: {
      nextEl: '.alumni-slider-next',
      prevEl: '.alumni-slider-prev'
    },
    on: {
      init(swiper) {
        updatePreviews(swiper);
      },
      slideChange(swiper) {
        updatePreviews(swiper);
      }
    }
  });

  function updatePreviews(swiper) {
    // collect only original slides (exclude duplicates)
    const nonDuplicateSlides = Array.from(
      document.querySelectorAll('.alumni-slider .swiper-slide:not(.swiper-slide-duplicate)')
    );
    const srcs = nonDuplicateSlides.map(sl => {
      const img = sl.querySelector('.image img');
      return img ? img.getAttribute('src') : '';
    });

    const total = srcs.length;
    const ri = swiper.realIndex;
    const prevIndex = (ri - 1 + total) % total;
    const nextIndex = (ri + 1) % total;

    document.querySelector('.alumni-slider-prev img').src = srcs[prevIndex];
    document.querySelector('.alumni-slider-next img').src = srcs[nextIndex];
  }

var infrastructureSlider = new Swiper('.infrastructure-slider', {
    slidesPerView: 1,
    spaceBetween: 10,
    loop: true,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    breakpoints: {
        768: {
            slidesPerView: 3,
        },
        1024: {
            slidesPerView: 4,
        },
    },
});


