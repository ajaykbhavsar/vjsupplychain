 



$(".homeslider").show();

$(".homeslider").slick({

    fade: true,

    slidesToShow: 1,

    infinite:false,

    slidesToScroll: 1,

    autoplay: true,

    autoplaySpeed: 2000,

    speed:3000,

      dots: true, 

     arrows: false, 

   });



   $(".servicessection").show();

$(".servicessection").slick({

     

    slidesToShow: 3,

    infinite:false,

    slidesToScroll:1,

    autoplay: true,

    autoplaySpeed: 2000,

      dots: true, 

     arrows: false, 

     responsive: [

      {

          breakpoint: 992,

          settings: {

            vertical: false,

            slidesToShow:2,

          }

      },

      {

        breakpoint: 768,

        settings: {

          vertical: false,

          slidesToShow:2,

        }

      },

      {

        breakpoint: 680,

        settings: {

          vertical: false,

          slidesToShow:1,

        }

      },

      {

        breakpoint: 380,

        settings: {

          vertical: false,

          slidesToShow: 1,

        }

      }

      ]

   });





   $(".testimonials").show();

$(".testimonials").slick({

   

    slidesToShow: 1,

    loop:true,

    infinite:false,

    slidesToScroll: 1,

    autoplay: true,

    autoplaySpeed: 6000,

      dots: true, 

     arrows: false, 

   });



 

   

 



   //open and close tab menu

$('.nav-tabs-dropdown')

.on("click", "li:not('.active') a", function(event) {  $(this).closest('ul').removeClass("open");

$('.slider-for').slick('setPosition');

$('.slider-nav').slick('setPosition');

})

.on("click", "li.active a", function(event) {        $(this).closest('ul').toggleClass("open");

$('.slider-for').slick('setPosition');

$('.slider-nav').slick('setPosition');

});











// $('.gallerymain li a').click(function(){

//   $('.gallerypopup').addClass('open');

//   $('.slider-content').slick('setPosition');

//   $('.slider-thumb').slick('setPosition');

// })







$(document).ready(function() {

$('input[type="radio"]').click(function(){

  var inputValue = $(this).attr("value");

  var targetBox = $("." + inputValue);

  $(".paybox").not(targetBox).hide();

  $(targetBox).show();

});



 

});

$('.slider-for').show();

$('.slider-for').slick({

  slidesToShow: 1,

  slidesToScroll: 1,

  arrows: false,

  fade: true,

  asNavFor: '.slider-nav',

  responsive: [

    {

        breakpoint: 767,

        settings: {

          vertical: false,

          arrows: false,

        }

    },]

});

$('.slider-nav').show();

$('.slider-nav').slick({

  slidesToShow:6,

  slidesToScroll: 1,

  asNavFor: '.slider-for',

  dots: false,

  centerMode: false,

  focusOnSelect: true,

  responsive: [

    {

        breakpoint: 992,

        settings: {

          vertical: false,

          slidesToShow: 4,

        }

    },

    {

      breakpoint: 768,

      settings: {

        vertical: false,

        slidesToShow: 4,

      }

    },

    {

      breakpoint: 580,

      settings: {

        vertical: false,

        slidesToShow:2,

      }

    },

    {

      breakpoint: 380,

      settings: {

        vertical: false,

        slidesToShow: 2,

      }

    }

    ]

});



$('.modal').on('shown.bs.modal', function (e) {

//   $('.your-class').slick('setPosition');

$('.slider-for').slick('setPosition');

$('.slider-nav').slick('setPosition');

//   $('.wrap-modal-slider').addClass('open');

})









    // add all to same gallery

//  $(".gallery a").attr("data-fancybox");

//  // assign captions and title from alt-attributes of images:

//  $(".gallery a").each(function(){

//    $(this).attr("data-caption", $(this).find("img").attr("alt"));

//    $(this).attr("title", $(this).find("img").attr("alt"));

//  });

//  // start fancybox:

//  $(".gallery a").fancybox();



// Fancybox Config

// $('[data-fancybox="gallery"]').fancybox({

//   buttons: [

//     "slideShow",

//     "thumbs",

//     "zoom",

//     "fullScreen",

//     "share",

//     "close"

//   ],

//   loop: false,

//   protect: true

// });

 





$(document).ready(function () {

  $("#test1").click(function(){

   $('#airport').show();

   $('#intercity').hide();

   $('#local').hide();

  });



  $("#test2").click(function(){

    $('#airport').hide();

    $('#intercity').hide();

    $('#local').show();

  });



  $("#test3").click(function(){

    $('#airport').hide();

    $('#intercity').show();

    $('#local').hide();

  });



  $("#rtrip1").click(function(){

    $('#enddate').show();

  });



  $("#rtrip2").click(function(){

    $('#enddate').hide();

  });

});



  $("section img").click(function() {

    $(".lightbox").fadeIn(300);

    $(".lightbox").append("<img src='" + $(this).attr("src") + "' alt='" + $(this).attr("alt") + "' />");

    $(".filter").css("background-image", "url(" + $(this).attr("src") + ")");

    $(".title").append("<h1>" + $(this).attr("alt") + "</h1>");

    $("html").css("overflow", "hidden");

    if ($(this).is(":last-child")) {

      $(".arrowr").css("display", "none");

      $(".arrowl").css("display", "block");

    } else if ($(this).is(":first-child")) {

      $(".arrowr").css("display", "block");

      $(".arrowl").css("display", "none");

    } else {

      $(".arrowr").css("display", "block");

      $(".arrowl").css("display", "block");

    }

  });



  $(".close").click(function() {

    $(".lightbox").fadeOut(300);

    $("h1").remove();

    $(".lightbox img").remove();

    $("html").css("overflow", "auto");

  });



  $(document).keyup(function(e) {

    if (e.keyCode == 27) {

      $(".lightbox").fadeOut(300);

      $("h1").remove();

      $(".lightbox img").remove();

      $("html").css("overflow", "auto");

    }

  });



  $(".arrowr").click(function() {

    var imgSrc = $(".lightbox img").attr("src");

    var search = $("section").find("img[src$='" + imgSrc + "']");

    var nextImg = search.next();

    $(".lightbox img").attr("src", nextImg.attr("src"));

    $(".filter").css("background-image", "url(" + nextImg.attr("src") + ")");

     $(".lightbox h1").html(nextImg.attr("alt"));



    if (!search.next().is(":last-child")) {

      $(".arrowl").css("display", "block");

    } else {

      $(".arrowr").css("display", "none");

    }

  });



  $(".arrowl").click(function() {

    var imgSrc = $(".lightbox img").attr("src");

    var search = $("section").find("img[src$='" + imgSrc + "']");

    var prevImg = search.prev();

    $(".lightbox img").attr("src", prevImg.attr("src"));

    $(".filter").css("background-image", "url(" + prevImg.attr("src") + ")");

        $(".lightbox h1").html(prevImg.attr("alt"));



    if (!search.prev().is(":first-child")) {

      $(".arrowr").css("display", "block");

    } else {

      $(".arrowl").css("display", "none");

    }

  });



