AOS.init();

jQuery(".menubar, .header-overlay").click(function () {
  if (jQuery("header").hasClass("active-menu")) {
    jQuery("header").removeClass("active-menu");
    jQuery("body").css("overflow", "unset");
    jQuery(".header-overlay").removeClass("active-menu");
  } else {
    jQuery("header").addClass("active-menu");
    jQuery(".header-overlay").addClass("active-menu");
    jQuery("body").css("overflow", "hidden");
  }
});

var swiper = new Swiper(".hero-swiper", {
  slidesPerView: 1,
  spaceBetween: 0,
  loop: true,
  effect: "fade",
  autoplay: {
    delay: 4000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".hero-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".hero-button-next",
    prevEl: ".hero-button-prev",
  },
});

var swiper = new Swiper(".testimonial-swiper", {
  spaceBetween: 30,
  centeredSlides: true,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".testimonial-swiper-pagination",
    clickable: true,
  },
});
