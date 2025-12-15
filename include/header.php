<?php include('include/db.php') ?>
<?php include('include/function.php') ?>


<!doctype html>
<html lang="en">

<!-- Mirrored from mannatstudio.com/html/gracious/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 25 Nov 2025 07:28:13 GMT -->
<head>
    <!-- xxx Basics xxx -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- xxx Change With Your Information xxx -->    
    <meta name="viewport" content="width=device-width, initial-scale=1.0 user-scalable=no" />
    <title>Gracious - Charity and Donation HTML Template</title>
    <meta name="author" content="Mannat Studio">     
    <meta name="description" content="Gracious is a Responsive HTML5 Template for Charity and NGO related services.">
    <meta name="keywords" content="Gracious, responsive, html5, charity, charity agency, charity foundation, charity template, church, donate, donation, fundraiser, fundraising, mosque, ngo, non-profit, nonprofit, organization, volunteer">
    
    <!-- Favicon -->    
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.ico">
    <!-- Animate CSSS -->    
    <link href="assets/library/animate/animate.min.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="assets/library/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icofont CSS -->
    <link href="assets/library/icofont/icofont.min.css" rel="stylesheet">
    <!-- Owl Carousel CSS -->
    <link href="assets/library/owlcarousel/css/owl.carousel.min.css" rel="stylesheet">
    <!-- Select Dropdown CSS -->
    <link href="assets/library/select2/css/select2.min.css" rel="stylesheet">
    <!-- Magnific Popup CSS -->
    <link href="assets/library/magnific-popup/magnific-popup.css" rel="stylesheet">    
    <!-- Main Theme CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    <!-- Home SLider CSS -->
    <link rel="stylesheet" href="assets/css/home-main.css">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->		
</head>
<body>

    <!-- Page loader Start -->
    <div id="pageloader">   
        <div class="loader-item">
            <div class="loader">
                <div class="circle"></div>
                <div class="circle"></div>
                <div class="circle"></div>
                <div class="circle"></div>
              </div>
        </div>
    </div>
    <!-- Page loader End -->

    <!-- Header Start -->
    <header class="header-style-fullwidth">
        <div class="top-bar-right d-flex align-items-center text-md-left">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col d-flex align-items-center contact-info">
                        <div>
                            <i data-feather="phone"></i>  <a href="tel:+1234567899">+1234567899</a>
                        </div>
                        <div>
                            <i data-feather="mail"></i>  <a href="https://mannatstudio.com/cdn-cgi/l/email-protection#f1989f979eb196839092989e8482df929e9c"><span class="__cf_email__" data-cfemail="6801060e07280f1a090b01071d1b460b0705">[email&#160;protected]</span></a>
                        </div>
                        <div>
                            <i data-feather="clock"></i>  Mon-Fri  /  9:00 AM - 19:00 PM
                        </div>
                    </div>

                    <div class="col-md-auto">
                        <div class="social-icons">
                            <a href="#"><i class="icofont-facebook"></i></a>
                            <a href="#"><i class="icofont-twitter"></i></a>
                            <a href="#"><i class="icofont-instagram"></i></a>
                            <a href="#"><i class="icofont-youtube-play"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navigation Start -->
        <nav class="navbar navbar-expand-lg header-fullpage">
            <div class="container text-nowrap">
                <div class="d-flex align-items-center w-100 col p-0 logo-brand">
                    <a class="navbar-brand rounded-bottom light-bg" href="index.php">
                        <img src="assets/images/logo_white.svg" alt="">
                    </a> 
                </div>
                <!-- Topbar Buttons Start -->
                <div class="d-inline-flex request-btn order-lg-last col-auto p-0 align-items-center"> 
                    <a class="btn-outline-primary btn ms-3" href="#" id="search_home"><i data-feather="search"></i></a>

                    <a class="nav-link btn btn-default ms-3 donate-btn" href="donation-page.php">Donate</a>

                    <!-- Toggle Button Start -->
                    <button class="navbar-toggler x collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <!-- Toggle Button End -->
                </div>
                <!-- Topbar Buttons End -->
                
                <div class="navbar-collapse">
                    <!-- Mobile Logo -->
                    <div class="offcanvas-header">
                        <a href="index.php" class="logo-small">
                            <img src="assets/images/logo_white.svg" alt="">
                        </a>                        
                    </div>
                    <!-- Mobile Logo -->
                    <!-- Mobile Menu -->
                    <div class="offcanvas-body">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Home </a>                
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="about-us.php">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="causes.php">Causes </a>
                               
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="gallery.php">Gallery </a>
                               
                            </li>
                            <!-- <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle-mob" href="index.php" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="volunteers.php">Volunteers</a></li>
                                    <li><a class="dropdown-item" href="become-volunteers.php">Become Volunteers</a></li>
                                    <li><a class="dropdown-item" href="donation-page.php">Donation Page</a></li>
                                    <li><a class="dropdown-item" href="shortcodes-element.php">Shortcode Elements</a></li>
                                    <li><a class="dropdown-item" href="typography.php">Typography</a></li> 
                                    <li><a class="dropdown-item" href="our-faqs.php">Our Faq's</a></li>
                                    <li><a class="dropdown-item" href="404-page.php">404 Page</a></li>                  
                                </ul>
                            </li> -->
                            <li class="nav-item ">
                                <a class="nav-link" href="events.php">Events </a>
                            </li>                        
                            <li class="nav-item">
                                <a class="nav-link" href="blog.php" >Blog </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contact-us.php">Contact</a>
                            </li>
                            
                        </ul>
                    </div>
                    <!-- Mobile Menu -->
                    <div class="close-nav"></div>
                    <!-- Main Navigation End -->
                </div>
            </div>
        </nav>
        <!-- Main Navigation End -->
    </header>
    <!-- Header Start -->
