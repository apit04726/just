var swiper = new Swiper(".banner-swiper", {
  slidesPerView: 1,
  spaceBetween: 0,
  loop: true,
  speed: 1000,
  pagination: {
    el: ".banner-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".banner-button-next",
    prevEl: ".banner-button-prev",
  },
  autoplay: {
    delay: 8500,
  },
});

var swiper = new Swiper(".amenities-swiper", {
  slidesPerView: 1,
  spaceBetween: 0,
  loop: false,
  //   speed: 1000,
  //   autoplay: {
  //     delay: 8500,
  //   },
  breakpoints: {
    0: {
      slidesPerView: 2,
      spaceBetween: 16,
    },
    768: {
      slidesPerView: 3,
      spaceBetween: 16,
    },
    992: {
      slidesPerView: 4,
      spaceBetween: 16,
    },
    1200: {
      slidesPerView: 6,
      spaceBetween: 16,
    },
  },
});
