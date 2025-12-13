<!doctype html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">

    <meta name="author" content=" ">

    <meta name="generator" content="">

    <title>VJ Supply Chain Inc.</title>


   <!-- Add AOS CSS -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Bootstrap core CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Select2 core CSS -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />



    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.4.1/css/all.min.css" rel="stylesheet" />



    <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.3/themes/smoothness/jquery-ui.css" />



    <!--slick slider CSS -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" rel="stylesheet"
        crossorigin="anonymous">

    <script src="<? echo site_url('assets/js/jquery-3.5.1.min.js');?>"></script>

    <script src="<? echo site_url('assets/js/jquery.validate.js');?>"></script>






    <!--custom CSS -->
    <link href="<? echo site_url('assets/css/flaticon.min.css')?>" rel="stylesheet">
    <link href="<? echo site_url('assets/css/custom.css')?>" rel="stylesheet">



    <!-- Favicons -->

    <link rel="icon" href="favicon.ico">

</head>

<body>



    <div class="page-wrapper">

        <div class="bodytoppart">

            <?php $this->load->view('includes/header.php');?>

            <?php $this->load->view('includes/homebanner.php');?>

        </div>

        <?php $this->load->view($main);?>

        <?php $this->load->view('includes/footer.php');?>

    </div>













    <!--  js section-->

    <!-- Jquery Library-->

    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script> -->

    <!-- Jquery Bootstrap-->

    <script src="https://getbootstrap.com/docs/5.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <!-- Jquery Slick-->

    <script src='https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js'></script>

 

     



    <!-- Custom scripts -->

    <script src="<? echo site_url('assets/js/custom.js')?>"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
          AOS.init({
    duration: 1000, // Animation duration (in ms)
    once: true,     // Animate only once
  });
    // Function to check if element is in viewport
  function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
      rect.top >= 0 &&
      rect.left >= 0 &&
      rect.bottom <= (window.innerHeight || document.documentElement.clientHeight)
    );
  }

  $(window).on('scroll resize', function() {
    $('.count-section').each(function() {
      if (isInViewport(this) && !$(this).hasClass('counted')) {
        $(this).addClass('counted');

        // Animate all counters inside this section
        $(this).find('.counter').each(function() {
          const $this = $(this);
          const target = parseInt($this.text(), 10);
          $this.text('0');

          $({ countNum: 0 }).animate(
            { countNum: target },
            {
              duration: 2000,
              easing: 'swing',
              step: function() {
                $this.text(Math.ceil(this.countNum));
              },
              complete: function() {
                $this.text(this.countNum);
              }
            }
          );
        });
      }
    });
  });
    </script>



</body>

</html>