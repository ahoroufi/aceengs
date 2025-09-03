/*$('.carousel').carousel({
   interval: 6000
});*/


$(document).ready(function(){
	var MyCarousel = $('.carousel');

  function captionSlide(){
     $(".carousel-caption")
      .animate({
          bottom: "0px"
      },100).delay(4500)
      .animate({
        bottom: "-162px"
      });
  }
$(".carousel-caption")
      .animate({
          bottom: "0px"
      },100).delay(4500).animate({
        bottom: "-162px"
   });

MyCarousel.carousel({
      interval: 6000,
      cycle: true,
      pause: "hover"
    }).on('slide.bs.carousel', function(){
          captionSlide();
        });
/*	$('.carousel').carousel().on('slide.bs.carousel', function () {
      $(".carousel-caption")
      .animate({
      	  bottom: "0px"
      },100).delay(4500)
      .animate({
        bottom: "-162px"
      });
   });*/

var wheight = $(window).height()-250; //get the height of the window

  $('.fullheight').css('height', wheight);

  //replace IMG inside carousels with a background image
  $("#locations .item img").each(function(){
    var imgSrc = $(this).attr("src");
    $(this).parent().css({"background-image":"url("+imgSrc+")"});
    $(this).remove();
  });

  //adjust height of  .fullheight elements on  window resize

  $(window).resize(function(){
    wheight = $(window).height(); //get the height of the window
    $('.fullheight').css('height', wheight);
  });
var targetWidth = $("#locations .item").width();
  $("header .navbar-default").css("width","0px");
  var logo = $(".navbar-brand>img");
    var menuItems = $("header ul.nav.navbar-nav.navbar-right li");
    logo.css("display","none");
    menuItems.css("display","none");
    /*menuItems.css("margin-top","36px");*/
  $("header .navbar-default").animate({
    width: targetWidth
  }, {
    duration: 1500,
    specialEasing: {
      width: "easeOutExpo"
    },
    complete: function() {
      logo.fadeIn(1000);
      menuItems.fadeIn(1500);
            
    }
  });

 

});