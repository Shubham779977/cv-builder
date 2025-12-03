<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My CV Builder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/js/app.js')
</head>
<body>
    <div id="app"></div>
    <!-- Place in your main blade file (e.g., app.blade.php) -->
<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/js/jquery.min.js"></script>
<script src="/assets/slick/slick.min.js"></script>
<script src="/js/custom.js"></script>

<script>
  $(window).scroll(function() {
    if ($(this).scrollTop()) {
      $('.back_to_top').fadeIn();
    } else {
      $('.back_to_top').fadeOut();
    }
  });
  $(".back_to_top").click(function() {
    $("html, body").animate({scrollTop: 0}, 1000);
  });
</script>
<script>
  jQuery(".toggler-menu").click(function(){
    jQuery(".fix-menuhedside").addClass("open");
    jQuery("#black-shedow").addClass("open");
  });
  jQuery(".close-menu-b").click(function(){
    jQuery(".fix-menuhedside").removeClass("open");
    jQuery("#black-shedow").removeClass("open");
  });
  jQuery("#black-shedow").click(function(){
    jQuery(".fix-menuhedside").removeClass("open");
    jQuery("#black-shedow").removeClass("open");
  });
</script>
<script>
  $('.multi_slid').slick({
    infinite:false,
    slidesToShow:4,
    slidesToScroll:1,
    centerMode:false,
    centerPadding:'100px',
    responsive:[
      {
        breakpoint:992,
        settings:{
          slidesToShow: 2,
          slidesToScroll:1,
          centerPadding:'35px',
        }
      },
      {
        breakpoint:576,
        settings:{
          slidesToShow: 1,
          slidesToScroll:1,
          centerPadding:'40px',
        }
      }
    ]
  });
</script>

</body>
</html>
