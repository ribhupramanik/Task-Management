
$(".navbar-toggler").click(function(){
  $(".navbar-toggler").toggleClass("showtoggle");
});	


$(document).ready(function() {
    var owl = $('.recent-iner .owl-carousel');
    owl.owlCarousel({
      margin: 0,
      nav: true, 
      autoplay:true,
      loop: true,
      responsive: {
        0: {
          items: 1
        },
		480: {
          items: 2
        },
        768: {
          items: 2
        },
        1024: {
          items: 3
        },
        1199: {
          items: 4
        },
		1600: {
          items: 5
        }
		
      }
    })
  })

$(document).ready(function() {
    var owl = $('.main_banner_slider .owl-carousel');
    owl.owlCarousel({
      margin: 0,
      nav: true, 
      autoplay:true ,
      loop: true,
      responsive: {
        0: {
          items: 1
        },
        768: {
          items: 1
        },
        991: {
          items: 1
        },
        1000: {
          items: 1
        }
      }
    })
  })




$(document).ready(function(){
    $("#profidrop").click(function(){
        $("#profidropdid").slideToggle();
    });
});

$(document).on('click', function () {
  var $target = $(event.target);
  if (!$target.closest('#profidropdid').length
    && !$target.closest('#profidrop').length
    && $('#profidropdid').is(":visible")) {
    $('#profidropdid').slideUp();
  }
});



$(document).on('click', function () {
  var $target = $(event.target);
  if (!$target.closest('.dropdown_menu').length
    && !$target.closest('.dropdown_downn').length
    && $('.dropdown_menu').is(":visible")) {
    $('.dropdown_menu').slideUp();
  }
});













