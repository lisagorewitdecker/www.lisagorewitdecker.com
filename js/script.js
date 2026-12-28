/******************************************************************************************************************************
Waypoints
*******************************************************************************************************************************/
var prefersReducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

$(document).ready(function() {
  $(".wp1").waypoint(
    function() {
      $(".wp1").addClass("animated fadeInLeft");
    },
    {
      offset: "75%"
    }
  );
  $(".wp2").waypoint(
    function() {
      $(".wp2").addClass("animated fadeInUp");
    },
    {
      offset: "75%"
    }
  );
  $(".wp3").waypoint(
    function() {
      $(".wp3").addClass("animated fadeInDown");
    },
    {
      offset: "55%"
    }
  );
  $(".wp4").waypoint(
    function() {
      $(".wp4").addClass("animated fadeInDown");
    },
    {
      offset: "75%"
    }
  );
  $(".wp5").waypoint(
    function() {
      $(".wp5").addClass("animated fadeInUp");
    },
    {
      offset: "75%"
    }
  );
  $(".wp6").waypoint(
    function() {
      $(".wp6").addClass("animated fadeInDown");
    },
    {
      offset: "75%"
    }
  );
});
/******************************************************************************************************************************
Nav Button
*******************************************************************************************************************************/
$(window).on("load", function() {
  $(".nav_slide_button").click(function() {
    $(".pull").slideToggle();
  });
});

$(function() {
  $("a[href*='#']:not([href='#'])").click(function() {
    if (
      location.pathname.replace(/^\//, "") ===
        this.pathname.replace(/^\//, "") &&
      location.hostname === this.hostname
    ) {
      var target = $(this.hash);
      target = target.length ? target : $("[name=" + this.hash.slice(1) + "]");
      if (target.length) {
        $("html,body").animate(
          {
            scrollTop: target.offset().top - 125
          },
          1000
        );
        return false;
      }
    }
  });
});

/******************************************************************************************************************************
Flexsliders
*******************************************************************************************************************************/

$(window).on("load", function() {
  $("#blogSlider").flexslider({
    animation: "slide",
    slideshow: !prefersReducedMotion,
    animationSpeed: prefersReducedMotion ? 0 : 600,
    directionNav: false,
    controlNav: true,
    pausePlay: true,
    touch: false,
    pauseOnHover: true,
    start: function() {
      $.waypoints("refresh");
    }
  });

  $("#servicesSlider").flexslider({
    animation: "slide",
    slideshow: !prefersReducedMotion,
    animationSpeed: prefersReducedMotion ? 0 : 600,
    directionNav: false,
    controlNav: true,
    pausePlay: true,
    touch: true,
    pauseOnHover: true,
    start: function() {
      $.waypoints("refresh");
    }
  });

  $("#teamSlider").flexslider({
    animation: "slide",
    slideshow: !prefersReducedMotion,
    animationSpeed: prefersReducedMotion ? 0 : 600,
    directionNav: false,
    controlNav: true,
    pausePlay: true,
    touch: true,
    pauseOnHover: true,
    start: function() {
      $.waypoints("refresh");
    }
  });

  $("#clientSlider").flexslider({
    animation: "slide",
    slideshow: !prefersReducedMotion,
    animationSpeed: prefersReducedMotion ? 0 : 600,
    directionNav: false,
    controlNav: true,
    pausePlay: true,
    touch: true,
    pauseOnHover: true,
    start: function() {
      $.waypoints("refresh");
    }
  });
});

