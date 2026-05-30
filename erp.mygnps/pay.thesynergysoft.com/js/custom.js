$(document).ready(function () {
  const i = 10;

  // brand slider
  $(".card-slider").slick({
    variableWidth: true,
    slidesToShow: 1,
    prevArrow: "<button type='button' class='card-prv-arrow'>Prv</button>",
    nextArrow:
      "<button type='button' id='next-slide' class='card-next-arrow'>Next</button>",
    autoplay: false,
    swipe: false,
    responsive: [
      {
        breakpoint: 1200,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          dots: false,
          arrows: true,
        },
      },

      {
        breakpoint: 992,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          dots: false,
          arrows: true,
        },
      },

      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          dots: false,
          arrows: true,
        },
      },

      {
        breakpoint: 576,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          dots: false,
          arrows: true,
        },
      },
    ],
  });

  const nextButtons = document.getElementsByClassName("progress-to-next");
  const next = document.getElementById("next-slide");

  Array.from(nextButtons).forEach((button) => {
    button.addEventListener("click", () => {
      if (i === 10) {
        next.click();
      }
    });
  });
});
