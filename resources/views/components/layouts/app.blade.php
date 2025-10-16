<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="thumbnail" content="assets/images/synox_page_thumbnail.webp">
    <meta name="description" content="Synox – Finance & Consulting Site Template.">
    <meta name="keywords" content="Finance & Consulting Bootstrap Site Template">
    <meta name="author" content="XpressBuddy">

    <title>Swift Wire</title>
    <link rel="shortcut icon" href="assets/images/site_logo/favourite_icon.webp">

    <!-- Fraimwork - CSS Include -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <!-- Icon - CSS Include -->
    <link rel="stylesheet" type="text/css" href="assets/css/fontawesome.css">

    <!-- Animation - CSS Include -->
    <link rel="stylesheet" type="text/css" href="assets/css/animate.min.css">

    <!-- Carousel - CSS Include -->
    <link rel="stylesheet" type="text/css" href="assets/css/swiper-bundle.min.css">

    <!-- Video & Image Popup - CSS Include -->
    <link rel="stylesheet" type="text/css" href="assets/css/magnific-popup.min.css">

    <!-- Counter - CSS Include -->
    <link rel="stylesheet" type="text/css" href="assets/css/odometer.min.css">

    <!-- Custom - CSS Include -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    @livewireStyles

</head>


<body class="investment_solution">

    <!-- Body Wrap - Start -->
    <div class="page_wrapper">

        <!-- Back To Top - Start -->
        <div class="backtotop">
            <a href="#" class="scroll">
                <i class="fa-solid fa-arrow-up"></i>
            </a>
        </div>
        <!-- Back To Top - End -->

        <!-- Site Header - Start
      ================================================== -->
        <header class="site_header header_layout_1">
            <div class="xb-header stricky">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-5">
                            <div class="site_logo">
                                <a class="site_link" href="index.html">
                                    <img src="assets/images/site_logo/site_logo_white.svg" alt="Site Logo White">
                                    <img src="assets/images/site_logo/site_logo_black.svg" alt="Site Logo Black">
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-2">
                            <nav class="main_menu navbar navbar-expand-lg">
                                <div class="main_menu_inner collapse navbar-collapse justify-content-lg-center"
                                    id="main_menu_dropdown">
                                    <ul class="main_menu_list unordered_list justify-content-center">
                                        <li class="active">
                                            <a href="#Home">
                                                Home
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#About">
                                                About
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#Services">
                                                Services
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#WhyUs">
                                                Why us
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#Testimonials">
                                                Testimonials
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                        <div class="col-lg-3 col-5">
                            <ul class="btns_group p-0 unordered_list justify-content-end">
                                <li>
                                    <button class="mobile_menu_btn" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#main_menu_dropdown" aria-expanded="false"
                                        aria-label="Toggle navigation">
                                        <i class="far fa-bars"></i>
                                    </button>
                                </li>
                                <li>
                                    <a class="hotline_btn" href="tel:2024384142">
                                        <span class="btn_icon">
                                            <img src="assets/images/icons/icon_calling.svg" alt="Icon Calling">
                                        </span>
                                        <span class="btn_label" data-text="Hotline: (202)438-4142">Hotline: (202)
                                            438-4142</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Site Header - End
      ================================================== -->
        {{ $slot }}

    </div>
        @stack('scripts')
    <!-- Body Wrap - End -->
    <!-- Fraimwork - Jquery Include -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/bootstrap-dropdown-ml-hack.min.js"></script>

    <!-- Carousel - Jquery Include -->
    <script src="assets/js/swiper-bundle.min.js"></script>

    <!-- Animations - jquery include -->
    <script src="assets/js/parallaxie.js"></script>
    <script src="assets/js/parallax-scroll.js"></script>
    <script src="assets/js/wow.min.js"></script>

    <!-- Video & Image Popup - Jquery Include -->
    <script src="assets/js/magnific-popup.min.js"></script>

    <!-- Counter - Jquery Include -->
    <script src="assets/js/appear.min.js"></script>
    <script src="assets/js/odometer.min.js"></script>

    <!-- Content Auto Sliding - jquery include -->
    <script src="assets/js/ticker.min.js"></script>

    <!-- Custom - Jquery Include -->
    <script src="assets/js/main.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        window.addEventListener('feedback', event => {
            toastr.options = {
                "closeButton": true, // Shows the X button to close
                "progressBar": true, // Displays a loader/progress bar
                "timeOut": "5000", // Time duration in milliseconds (5000ms = 5 seconds)
                "extendedTimeOut": "2000", // Additional time when hovered
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
            toastr.success(event.detail.feedback);
        });

        window.addEventListener('errfeedback', event => {
            toastr.options = {
                "closeButton": true, // Shows the X button to close
                "progressBar": true, // Displays a loader/progress bar
                "timeOut": "5000", // Time duration in milliseconds
                "extendedTimeOut": "2000", // Additional time when hovered
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
            toastr.error(event.detail.errfeedback);
        });
    </script>

    @livewireScripts
</body>

</html>
