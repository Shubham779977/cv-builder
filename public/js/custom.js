$('.logos-universities-sc').slick({
  speed: 3000,
  autoplay: true,
  autoplaySpeed: 0,

  cssEase: 'linear',
  dots: false,
  arrows: false,
  infinite: true,
  slidesToShow: 6,
  slidesToScroll: 1,

  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1
      }
    }

  ]
});
$('.nav-blog-list').slick({
  dots: false,
  arrows: true,
  infinite: false,
  speed: 300,
  slidesToShow: 7,
  slidesToScroll: 5,
  variableWidth: true,
  prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',

  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 5,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 5,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1
      }
    }

  ]
});
$('.categories_slider').slick({
  autoplay: true,
  dots: false,
  arrows: true,
  infinite: true,
  speed: 300,
  slidesToShow: 7,
  slidesToScroll: 1,
  variableWidth: true,
  prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',
  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 5,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 5,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1
      }
    }

  ]
});

$('.categories_slider_two').slick({
  // autoplay: true,
  dots: false,
  arrows: true,
  infinite: true,
  speed: 300,
  slidesToShow: 4,
  slidesToScroll: 1,
  centerMode: true,
  prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',
  responsive: [{
      breakpoint: 992,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 767,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: false,
        dots: true,
        centerMode: false,
      }
    },
    {
      breakpoint: 575,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        arrows: false,
        dots: true,
        centerMode: true,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        dots: true,
        centerMode: true,
        centerPadding: '40px',
      }
    },
    {
      breakpoint: 376,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        dots: true,
        centerMode: true,
        centerPadding: '20px',
      }
    },
  ]
});

$('.partner_slider').slick({
  autoplay: true,
  rows: 2,
  dots: false,
  arrows: true,
  speed: 300,
  slidesToShow: 7,
  slidesToScroll: 1,
  prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',
  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 6,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1
      }
    }

  ]
});
$('.testimonials_slider').slick({
  autoplay: true,
  dots: false,
  arrows: false,
  centerMode: true,
  centerPadding: '20%',
  infinite: true,
  speed: 300,
  slidesToShow: 2,
  slidesToScroll: 5,
  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
          arrows: true,
        slidesToScroll: 1,
        centerPadding: '10%',
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 2,
        arrows: true,
        slidesToScroll: 2,
        centerPadding: '0',
      }
    },
    {
      breakpoint: 480,
      settings: {
        centerPadding: '0',
        arrows: true,
        slidesToShow: 2,
        slidesToScroll: 2
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ]
});

$('.testimonials_slider2').slick({
  autoplay: true,
  dots: false,
  arrows: false,
  infinite: true,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  responsive: [{
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
  ]
});

$('.testimonials_gallery').slick({
  autoplay: true,
  dots: false,
  arrows: false,
  centerMode: true,
  centerPadding: '10%',
  infinite: true,
  speed: 300,
  slidesToShow: 4,
  slidesToScroll: 1,
  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
        centerPadding: '5%',
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        centerPadding: '5%',
      }
    },
    {
      breakpoint: 480,
      settings: {
        centerPadding: '5%',
        slidesToShow: 2,
        slidesToScroll: 1
      }
    }
  ]
});

$('.testimonials_text_slider').slick({
  autoplay: true,
  dots: false,
  arrows: true,
  speed: 300,
  autoplay: true,
  autoplaySpeed: 5000000,
  slidesToShow: 2,
  slidesToScroll: 1,
  prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',
  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        dots: true,
        arrows: false,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        dots: true,
        arrows: false,
        slidesToScroll: 1
      }
    }

  ]
});


//   add class menu


// $(".studying_modal").addClass("languages-active");
// $(document).ready(function(){

//   $(".list-studying .btn").click(function(){

//     $("body").removeClass("languages-active");

//   });
//   $(".btn-con").click(function(){

//       $("body").addClass("languages-active");

//     });


// });

jQuery(document).ready(function ($) {
  $('.slick.marquee').slick({
    speed: 10000,
    autoplay: true,
    autoplaySpeed: 0,
    centerMode: true,
    cssEase: 'linear',
    slidesToShow: 1,
    slidesToScroll: 1,
    variableWidth: true,
    infinite: true,
    initialSlide: 1,
    arrows: false,
    buttons: false
  });

  $('.slick.marquee2').slick({
    speed: 12000,
    autoplay: true,
    autoplaySpeed: 0,
    centerMode: true,
    cssEase: 'linear',
    slidesToShow: 1,
    slidesToScroll: -1,
    variableWidth: true,
    infinite: true,
    initialSlide: 1,
    arrows: false,
    buttons: false,
    rtl: false
  });
  $('.slick.marquee2').attr('dir', 'ltr');
  $('.time-line').slick({
    speed: 1200,
    autoplay: true,
    autoplaySpeed: 5000,
    slidesToShow: 1,
    slidesToScroll: 1,
    infinite: true,
    initialSlide: 1,
    arrows: true,
    slidesToScroll: 1,
    prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
    nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',

    buttons: false,
    dots: true,
  });
});


$(document).ready(function () {
  $('.dropdown-toggle').mouseover(function () {
    $('.dropdown-menu').show();
    $('.dropdown-toggle').addClass('show');
  })

  $('.dropdown-toggle').mouseout(function () {
    t = setTimeout(function () {
      $('.dropdown-menu').hide();
      $('.dropdown-toggle').removeClass('show');
    }, 100);

    $('.dropdown-menu').on('mouseenter', function () {
      $('.dropdown-menu').show();
      $('.dropdown-toggle').addClass('show');
      clearTimeout(t);
    }).on('mouseleave', function () {
      $('.dropdown-menu').hide();
      $('.dropdown-toggle').removeClass('show');
    })
  })
})


//       $('.partner_sldier-tab').slick({
//         arrows: false,
//         slidesToShow: 1,
//         asNavFor: '.slider-partner_sldier',
//         dots: false,
//         focusOnSelect: true,
//         infinite: false,
//         autoplay: true,
// autoplaySpeed: 4000,
//       });
$(function () {
  var slider = $(".partner_sldier-tab");

  slider.slick({
    arrows: false,
    slidesToShow: 1,
    asNavFor: '.slider-partner_sldier',
    dots: false,
    focusOnSelect: true,
    infinite: false,
    autoplay: true,
    autoplaySpeed: 4000,
  });

  function jumpBack() {
    setTimeout(function () {
      slider.slick("slickGoTo", 0);
    }, 0);
  }

  slider.on("afterChange", function (event, slick, currentSlide, nextSlide) {
    if (currentSlide === 2) {
      jumpBack();
    }
  });
});

$('.slider-partner_sldier').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  arrows: false,
  dots: false,
  fade: true,
  infinite: false,
  asNavFor: '.partner_sldier-tab',
  autoplay: true,
  autoplaySpeed: 4000,
});


$('.sl-three-slider').slick({
  autoplay: true,
  dots: false,
  arrows: true,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',
  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 767,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2
      }
    }

  ]
});

$('.cw_sec').slick({
  autoplay: true,
  dots: false,
  arrows: false,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',
  responsive: [{
      breakpoint: 992,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        dots: true,
      }
    },
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        dots: true,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        dots: true,
      }
    }
  ]
});

$('.sl-two-slider').slick({
  autoplay: false,
  dots: false,
  arrows: true,
  speed: 300,
  slidesToShow: 2,
  slidesToScroll: 1,
  prevArrow: '<div class="slick-prev"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M13.2842 23.5586L2.28418 12.5586L13.2842 1.55859" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="14" height="25" viewBox="0 0 14 25" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M1.28418 1.55859L12.2842 12.5586L1.28418 23.5586" stroke="#545B73" stroke-width="2"/> </svg></div>',
  responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,

      }
    },
    {
      breakpoint: 992,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        centerMode: true,
        arrows: false,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        centerMode: true,
        arrows: false,
        centerPadding: '20px',
      }
    }

  ]
});

$(".sprites-remove").click(function () {
  $(".pws-panel").hide();
});

$(".btn-filter-popup").click(function () {
  $(".pws-panel").show();
});


$(document).ready(function () {
  $('list_questions_block a').bind('click', function (e) {
    e.preventDefault(); // prevent hard jump, the default behavior

    var target = $(this).attr("href"); // Set the target as variable

    // perform animated scrolling by getting top-position of target-element and set it as scroll target
    $('html, body').stop().animate({
      scrollTop: $(target).offset().top
    }, 600, function () {
      location.hash = target; //attach the hash (#jumptarget) to the pageurl
    });

    return false;
  });
});

$(window).scroll(function () {
  var scrollDistance = $(window).scrollTop();

  // Show/hide menu on scroll
  //if (scrollDistance >= 850) {
  //    $('nav').fadeIn("fast");
  //} else {
  //    $('nav').fadeOut("fast");
  //}

  // Assign active class to nav links while scolling
  $('.card_questions_block').each(function (i) {
    if ($(this).position().top <= scrollDistance) {
      $('.list_questions_block a.active').removeClass('active');
      $('.list_questions_block a').eq(i).addClass('active');
    }
  });
}).scroll();


$('.upcoming-events-slider').slick({
  autoplay: true,
  dots: false,
  arrows: true,
  speed: 300,
  slidesToShow: 1,
  slidesToScroll: 1,
  prevArrow: '<div class="slick-prev"><svg width="12" height="19" viewBox="0 0 12 19" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M10.5 18L2 9.5L10.5 1" stroke="#545B73" stroke-width="2"/> </svg></div>',
  nextArrow: '<div class="slick-next"><svg width="11" height="19" viewBox="0 0 11 19" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M0.908203 1L9.4082 9.5L0.908203 18" stroke="#545B73" stroke-width="2"/> </svg></div>',
});

$(document).ready(function () {
  $(".Search_Job_btn .btn").click(function () {
    // $(".tab").addClass("active"); // instead of this do the below 
    $('.top_serach_bor').addClass("active");
  });
  $(".close-job-ser,.top_serach_bor ").click(function () {
    // $(".tab").addClass("active"); // instead of this do the below 
    $('.top_serach_bor').removeClass("active");
  });

});


$(document).ready(function () {
  $(".header_user").hover(function () {
    $(this).toggleClass("menu-hover");
  });
});

$(".toggler-menu").on('click', function () {
  $(this).toggleClass('open');
  $('.header-left').stop().toggleClass('menu-open menu-open-desk');
});
$('.header-left a, .hl_menu_close').on('click', function () {
  var toggle = $('.toggler-menu').is(':visible');
  if (toggle) {
    $('.header-left').removeClass('menu-open');
    $('.toggler-menu').removeClass('open');
  }
});

window.setTimeout(function () {
  $('.survey_form').addClass('active');
}, 5000); //<-- Delay in milliseconds

$('.survey_form .button').on('click', function () {
  var $this = $('.survey_form').removeClass('active');

});


// Hide header on scroll down
var didScroll;
var lastScrollTop = 0;
var delta = 5;
var navbarHeight = $('.header .navbar').outerHeight();

$(window).scroll(function (event) {
  didScroll = true;
});

setInterval(function () {
  if (didScroll) {
    hasScrolled();
    didScroll = false;
  }
}, 100);

function hasScrolled() {
  var st = $(this).scrollTop();

  // Make scroll more than delta
  if (Math.abs(lastScrollTop - st) <= delta)
    return;

  // If scrolled down and past the navbar, add class .nav-up.
  if (st > lastScrollTop && st > navbarHeight) {
    // Scroll Down
    $('.header .navbar').removeClass('nav-down').addClass('nav-up');
  } else {
    // Scroll Up
    if (st + $(window).height() < $(document).height()) {
      $('.header .navbar').removeClass('nav-up').addClass('nav-down');
    }
  }

  lastScrollTop = st;
}
// $(window).scroll(function(){
//  if ($(window).scrollTop() >= 40) {
//    $('.header .navbar').addClass('fixed');
//   }
//   else {
//    $('.header .navbar').removeClass('fixed');
//   }
//   });

$('#show-more-content').hide();

$('#show-more').click(function () {
  $('#show-more-content').show(300);
  $('#show-less').show();
  $('#show-more').hide();
});

$('#show-less').click(function () {
  $('#show-more-content').hide(150);
  $('#show-more').show();
  $(this).hide();
});


// $(".video_fix").click(function (){
//   $("body").addClass("fix_popup");
// })
// $(".close_popup").click(function (){
//   $("body").removeClass("fix_popup");
// });

// jQuery(document).ready(function () {
//   jQuery('.scrollbar-inner').scrollbar();
// });

$('.hover_action').click(function () {
  $(this).addClass('show_popup');
});

$('.close_i').click(function (e) {
  $(this).parent('.hover_action').removeClass('show_popup');
  e.stopPropagation();
});

$('.categories_slider_style .card').click(function () {
  $(".mobile_hover").addClass('show_popup');
});

$('.close_i').click(function (e) {
  $(".card").find('.mobile_hover').removeClass('show_popup');
  e.stopPropagation();
});

$('.video_fix').click(function () {
  $(this).next('.video_form').toggle();
});