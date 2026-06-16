// function homeSlider(){
    
//     // main-silder-swiper
//     if(jQuery('.main-silder-swiper').length > 0){
//         var swiper = new Swiper('.main-silder-swiper', {
//             speed: 1500,
//             parallax: true,
//             loop:true,
//             autoplay: {
//                delay: 3000,
//             },
//             navigation: {
//                 nextEl: '.swiper-button-next1',
//                 prevEl: '.swiper-button-prev1',
//             },
//         });
//     }
// }


// if(window.innerWidth <= 480){
//   document.querySelector(".schedule-btn").textContent = "Contact Us";
// }
  
// // main-silder-swiper
//     if(jQuery('.main-silder-swiper-04').length > 0){
//         var swiper = new Swiper('.main-silder-swiper-04', {
//             speed: 1500,
//             parallax: true,
//             loop:true,
//             autoplay:true,
//             pagination: {
//                 el: '.swiper-pagination',
//                 clickable: true,
//             },
//         });
//     }


if (jQuery('.main-silder-swiper-04').length > 0) {
    var swiper = new Swiper('.main-silder-swiper-04', {
        speed: 1500,
        parallax: true,
        loop: true,
        autoplay: {
            delay: 3000,
        },
        centeredSlides: true,
        slidesPerView: 'auto',
        spaceBetween: 30, // You can adjust spacing
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });
}

$(document).ready(function() {
  var owl = $('.bestseller');
  owl.owlCarousel({
    margin: 20,
    loop: true,
    dots: true,
    autoplay: false,
    autoplayTimeout: 4500,
    navText : ["<i class='fa fa-angle-left'></i>","<i class='fa fa-angle-right'></i>"], 
    responsive: {
      0: {
          items: 1
      },
      480: {
          items: 1
      },
      768: {
          items: 1,
          nav: false,
      },
      992: {
          items: 1,
          nav: false,
      },
      1200: {
          items: 1,
          nav: false,
      },
      1440: {
          items: 1,
          nav: false,
      }
    }
  })
})

// Accordion Js
if ($(".accordion-item").length > 0) {
  $(".accordion-item .faq-title").on("click", function () {
    if ($(this).parent().hasClass("active")) {
        $(this).parent().removeClass("active");
    } else {
        $(this).parent().siblings().removeClass("active");
        $(this).parent().addClass("active");
    }
  });
}

AOS.init({
  once: true
})


