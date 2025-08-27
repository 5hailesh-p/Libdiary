<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?php echo COMPANY_NAME; ?></title>
    <meta name="description" content="Manage your digital library, student records, fees, plans, and more with LibDiary. Our all-in-one platform offers seamless library management, analytics, and administrative tools.">
    <meta name="description" content="LibDiary is an easy-to-use digital library management system for managing students, seating arrangements, and library resources.">
    <meta name="description" content="A user-friendly digital library management system for managing students, seating arrangements, and library resources efficiently.">
    <meta name="keywords" content="LibDiary, digital library management, library management system, student management, seating arrangement, library scheduling, library resource management, library tools, student seat management, library software, automated library system, school library management, library system for educators, easy library management ">

    <!-- Favicons -->
    <!-- <link href="<?php echo asdmin_url(); ?>img/favicon.png" rel="icon"> -->
    <!-- <link href="<?php echo asdmin_url(); ?>img/apple-touch-icon.png" rel="apple-touch-icon"> -->

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?php echo asdmin_url(); ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo asdmin_url(); ?>vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo asdmin_url(); ?>vendor/aos/aos.css" rel="stylesheet">
    <link href="<?php echo asdmin_url(); ?>vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="<?php echo asdmin_url(); ?>vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="<?php echo asdmin_url(); ?>css/main.css" rel="stylesheet">


</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <a href="<?php echo base_url(); ?>" class="logo d-flex align-items-center">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <!-- <img src="<?php echo asdmin_url(); ?>img/logo.png" alt=""> -->
                <h1 class="sitename"><?php echo COMPANY_NAME; ?></h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#team">Team</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li class="dropdown"><a href="#"><span>Get Started</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <?php $us_data = (object) $this->session->userdata(); ?>
                            <li><a href="<?php echo $this->session->has_userdata('auth') ? base_url() . 'dashboard' : base_url() . 'signin'; ?>">
                                    <?php echo $this->session->has_userdata('auth') ? 'Dashboard' : 'Sign In'; ?>
                                </a></li>
                            <!-- <li><a href="#"><?php echo $this->session->has_userdata('auth') ? $us_data->name : "Admin";  ?></a></li> -->

                            <li><a href="<?php echo $this->session->has_userdata('auth') ? base_url() . 'logout' : base_url() . 'signup'; ?>">
                                    <?php echo $this->session->has_userdata('auth') ? 'Logout' : 'Sign Up'; ?>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background">
            <img src="<?php echo asdmin_url(); ?>img/hero-bg-2.jpg" alt="" class="hero-bg">

            <div class="container">
                <div class="row gy-4 justify-content-between">
                    <div class="col-lg-4 order-lg-last hero-img" data-aos="zoom-out" data-aos-delay="100">
                        <img src="<?php echo asdmin_url(); ?>img/hero-img.png" class="img-fluid animated" alt="">
                    </div>

                    <div class="col-lg-6  d-flex flex-column justify-content-center" data-aos="fade-in">
                        <h1>Easy to Manage your library With <span><?php echo COMPANY_NAME; ?></span></h1>
                        <p>LibDiary makes everything easier, efficient, and accessible. </p>
                        <div class="d-flex">
                            <a href="<?php echo !empty($us_data->id) ? base_url() . 'dashboard' : base_url() . 'signin'; ?>" class="btn-get-started">Get Started</a>
                            <a href="#" class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Watch Video</span></a>
                        </div>
                    </div>

                </div>
            </div>

            <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28 " preserveAspectRatio="none">
                <defs>
                    <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"></path>
                </defs>
                <g class="wave1">
                    <use xlink:href="#wave-path" x="50" y="3"></use>
                </g>
                <g class="wave2">
                    <use xlink:href="#wave-path" x="50" y="0"></use>
                </g>
                <g class="wave3">
                    <use xlink:href="#wave-path" x="50" y="9"></use>
                </g>
            </svg>

        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-xl-center gy-5">

                    <div class="col-xl-5 content">
                        <h3>About Us</h3>
                        <h2>About <?php echo COMPANY_NAME; ?></h2>
                        <p>Welcome to <?php echo COMPANY_NAME; ?>, Our Mission At LibDiary, our mission is to empower educational institutions by offering an all-in-one platform for managing digital resources, student records, fees, and administrative tasks. We are dedicated to streamlining the way libraries and educational departments function, making them more efficient, accessible, and secure.</p>
                        <a href="#" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
                    </div>

                    <div class="col-xl-7">
                        <div class="row gy-4 icon-boxes">

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                                <div class="icon-box">
                                    <i class="bi bi-buildings"></i>
                                    <h3>Student Management</h3>
                                    <p>Track student records, grades, attendance, and more.</p>
                                </div>
                            </div> <!-- End Icon Box -->

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                                <div class="icon-box">
                                    <i class="bi bi-clipboard-pulse"></i>
                                    <h3>Fee Management</h3>
                                    <p>Easily manage student fee payments, due dates, and reminders.</p>
                                </div>
                            </div> <!-- End Icon Box -->

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                                <div class="icon-box">
                                    <i class="bi bi-command"></i>
                                    <h3>Desk & Plan Management</h3>
                                    <p>Assign desks and track plans for students, faculty, and library staff.</p>
                                </div>
                            </div> <!-- End Icon Box -->

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                                <div class="icon-box">
                                    <i class="bi bi-graph-up-arrow"></i>
                                    <h3>Analytics Dashboard</h3>
                                    <p>Get real-time insights on library activity, student performance, and more.</p>
                                </div>
                            </div> <!-- End Icon Box -->

                        </div>
                    </div>

                </div>
            </div>

        </section><!-- /About Section -->

        <!-- Features Section -->
        <section id="features" class="features section">

            <div class="container">

                <div class="row gy-4">

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="features-item">
                            <i class="bi bi-eye" style="color: #ffbb2c;"></i>
                            <h3><a href="" class="stretched-link">Organize and Catalog</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="features-item">
                            <i class="bi bi-infinity" style="color: #5578ff;"></i>
                            <h3><a href="" class="stretched-link">Search and Accessibility</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="features-item">
                            <i class="bi bi-mortarboard" style="color: #e80368;"></i>
                            <h3><a href="" class="stretched-link">Student Profiles</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="400">
                        <div class="features-item">
                            <i class="bi bi-nut" style="color: #e361ff;"></i>
                            <h3><a href="" class="stretched-link">Reporting</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="500">
                        <div class="features-item">
                            <i class="bi bi-shuffle" style="color: #47aeff;"></i>
                            <h3><a href="" class="stretched-link">Fee Collection</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="600">
                        <div class="features-item">
                            <i class="bi bi-star" style="color: #ffa76e;"></i>
                            <h3><a href="" class="stretched-link">Due Dates & Reminders</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="700">
                        <div class="features-item">
                            <i class="bi bi-x-diamond" style="color: #11dbcf;"></i>
                            <h3><a href="" class="stretched-link">Payment Integration</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="800">
                        <div class="features-item">
                            <i class="bi bi-camera-video" style="color: #4233ff;"></i>
                            <h3><a href="" class="stretched-link">Desk Assignments</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="900">
                        <div class="features-item">
                            <i class="bi bi-command" style="color: #b2904f;"></i>
                            <h3><a href="" class="stretched-link">Desk Usage Monitoring</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="1000">
                        <div class="features-item">
                            <i class="bi bi-dribbble" style="color: #b20969;"></i>
                            <h3><a href="" class="stretched-link">Library Insights</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="1100">
                        <div class="features-item">
                            <i class="bi bi-activity" style="color: #ff5828;"></i>
                            <h3><a href="" class="stretched-link">Student Analytics</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                    <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="1200">
                        <div class="features-item">
                            <i class="bi bi-brightness-high" style="color: #29cc61;"></i>
                            <h3><a href="" class="stretched-link">Data Security</a></h3>
                        </div>
                    </div><!-- End Feature Item -->

                </div>

            </div>

        </section><!-- /Features Section -->

        <!-- Stats Section -->
        <section id="stats" class="stats section light-background">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                        <i class="bi bi-emoji-smile"></i>
                        <div class="stats-item">
                            <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1" class="purecounter"></span>
                            <p>Happy Clients</p>
                        </div>
                    </div><!-- End Stats Item -->

                    <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                        <i class="bi bi-journal-richtext"></i>
                        <div class="stats-item">
                            <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1" class="purecounter"></span>
                            <p>Projects</p>
                        </div>
                    </div><!-- End Stats Item -->

                    <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                        <i class="bi bi-headset"></i>
                        <div class="stats-item">
                            <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1" class="purecounter"></span>
                            <p>Hours Of Support</p>
                        </div>
                    </div><!-- End Stats Item -->

                    <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                        <i class="bi bi-people"></i>
                        <div class="stats-item">
                            <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1" class="purecounter"></span>
                            <p>Hard Workers</p>
                        </div>
                    </div><!-- End Stats Item -->

                </div>

            </div>

        </section><!-- /Stats Section -->

        <?php if (1 == 2) { ?>

            <!-- Details Section -->
            <section id="details" class="details section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Details</h2>
                    <div><span>Check Our</span> <span class="description-title">Details</span></div>
                </div><!-- End Section Title -->

                <div class="container">

                    <div class="row gy-4 align-items-center features-item">
                        <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="100">
                            <img src="<?php echo asdmin_url(); ?>img/details-1.png" class="img-fluid" alt="">
                        </div>
                        <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
                            <h3>Voluptatem dignissimos provident quasi corporis voluptates sit assumenda.</h3>
                            <p class="fst-italic">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                                magna aliqua.
                            </p>
                            <ul>
                                <li><i class="bi bi-check"></i><span> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</span></li>
                                <li><i class="bi bi-check"></i> <span>Duis aute irure dolor in reprehenderit in voluptate velit.</span></li>
                                <li><i class="bi bi-check"></i> <span>Ullam est qui quos consequatur eos accusamus.</span></li>
                            </ul>
                        </div>
                    </div><!-- Features Item -->

                    <div class="row gy-4 align-items-center features-item">
                        <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
                            <img src="<?php echo asdmin_url(); ?>img/details-2.png" class="img-fluid" alt="">
                        </div>
                        <div class="col-md-7 order-2 order-md-1" data-aos="fade-up" data-aos-delay="200">
                            <h3>Corporis temporibus maiores provident</h3>
                            <p class="fst-italic">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                                magna aliqua.
                            </p>
                            <p>
                                Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                                velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
                                culpa qui officia deserunt mollit anim id est laborum
                            </p>
                        </div>
                    </div><!-- Features Item -->

                    <div class="row gy-4 align-items-center features-item">
                        <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out">
                            <img src="<?php echo asdmin_url(); ?>img/details-3.png" class="img-fluid" alt="">
                        </div>
                        <div class="col-md-7" data-aos="fade-up">
                            <h3>Sunt consequatur ad ut est nulla consectetur reiciendis animi voluptas</h3>
                            <p>Cupiditate placeat cupiditate placeat est ipsam culpa. Delectus quia minima quod. Sunt saepe odit aut quia voluptatem hic voluptas dolor doloremque.</p>
                            <ul>
                                <li><i class="bi bi-check"></i> <span>Ullamco laboris nisi ut aliquip ex ea commodo consequat.</span></li>
                                <li><i class="bi bi-check"></i><span> Duis aute irure dolor in reprehenderit in voluptate velit.</span></li>
                                <li><i class="bi bi-check"></i> <span>Facilis ut et voluptatem aperiam. Autem soluta ad fugiat</span>.</li>
                            </ul>
                        </div>
                    </div><!-- Features Item -->

                    <div class="row gy-4 align-items-center features-item">
                        <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out">
                            <img src="<?php echo asdmin_url(); ?>img/details-4.png" class="img-fluid" alt="">
                        </div>
                        <div class="col-md-7 order-2 order-md-1" data-aos="fade-up">
                            <h3>Quas et necessitatibus eaque impedit ipsum animi consequatur incidunt in</h3>
                            <p class="fst-italic">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                                magna aliqua.
                            </p>
                            <p>
                                Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                                velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
                                culpa qui officia deserunt mollit anim id est laborum
                            </p>
                        </div>
                    </div><!-- Features Item -->

                </div>

            </section><!-- /Details Section -->
        <?php } ?>
        <!-- Gallery Section -->
        <section id="gallery" class="gallery section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Gallery</h2>
                <div><span>Check Our</span> <span class="description-title">Gallery</span></div>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row g-0">

                    <div class="col-lg-3 col-md-4">
                        <div class="gallery-item">
                            <a href="<?php echo asdmin_url(); ?>img/gallery/gallery-1.jpg" class="glightbox" data-gallery="images-gallery">
                                <img src="<?php echo asdmin_url(); ?>img/gallery/gallery-1.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </div><!-- End Gallery Item -->

                    <div class="col-lg-3 col-md-4">
                        <div class="gallery-item">
                            <a href="<?php echo asdmin_url(); ?>img/gallery/gallery-2.jpg" class="glightbox" data-gallery="images-gallery">
                                <img src="<?php echo asdmin_url(); ?>img/gallery/gallery-2.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </div><!-- End Gallery Item -->

                    <div class="col-lg-3 col-md-4">
                        <div class="gallery-item">
                            <a href="<?php echo asdmin_url(); ?>img/gallery/gallery-3.jpg" class="glightbox" data-gallery="images-gallery">
                                <img src="<?php echo asdmin_url(); ?>img/gallery/gallery-3.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </div><!-- End Gallery Item -->

                    <div class="col-lg-3 col-md-4">
                        <div class="gallery-item">
                            <a href="<?php echo asdmin_url(); ?>img/gallery/gallery-4.jpg" class="glightbox" data-gallery="images-gallery">
                                <img src="<?php echo asdmin_url(); ?>img/gallery/gallery-4.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </div><!-- End Gallery Item -->

                    <div class="col-lg-3 col-md-4">
                        <div class="gallery-item">
                            <a href="<?php echo asdmin_url(); ?>img/gallery/gallery-5.jpg" class="glightbox" data-gallery="images-gallery">
                                <img src="<?php echo asdmin_url(); ?>img/gallery/gallery-5.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </div><!-- End Gallery Item -->

                    <div class="col-lg-3 col-md-4">
                        <div class="gallery-item">
                            <a href="<?php echo asdmin_url(); ?>img/gallery/gallery-6.jpg" class="glightbox" data-gallery="images-gallery">
                                <img src="<?php echo asdmin_url(); ?>img/gallery/gallery-6.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </div><!-- End Gallery Item -->

                    <div class="col-lg-3 col-md-4">
                        <div class="gallery-item">
                            <a href="<?php echo asdmin_url(); ?>img/gallery/gallery-7.jpg" class="glightbox" data-gallery="images-gallery">
                                <img src="<?php echo asdmin_url(); ?>img/gallery/gallery-7.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </div><!-- End Gallery Item -->

                    <div class="col-lg-3 col-md-4">
                        <div class="gallery-item">
                            <a href="<?php echo asdmin_url(); ?>img/gallery/gallery-8.jpg" class="glightbox" data-gallery="images-gallery">
                                <img src="<?php echo asdmin_url(); ?>img/gallery/gallery-8.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </div><!-- End Gallery Item -->

                </div>

            </div>

        </section><!-- /Gallery Section -->

        <!-- Testimonials Section -->
        <section id="testimonials" class="testimonials section dark-background">

            <img src="<?php echo asdmin_url(); ?>img/testimonials-bg.jpg" class="testimonials-bg" alt="">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="swiper init-swiper">
                    <script type="application/json" class="swiper-config">
                        {
                            "loop": true,
                            "speed": 600,
                            "autoplay": {
                                "delay": 5000
                            },
                            "slidesPerView": "auto",
                            "pagination": {
                                "el": ".swiper-pagination",
                                "type": "bullets",
                                "clickable": true
                            }
                        }
                    </script>
                    <div class="swiper-wrapper">

                        <?php
                        $testi = array(
                            "Mahadev Digital Library" => "LibDiary has revolutionized the way we manage our digital library—its seamless interface and powerful features make organizing and accessing resources a breeze!",
                            "Garima Digital Library" => "Thanks to LibDiary, our library operations are more efficient than ever. It's intuitive, user-friendly, and has drastically reduced the time spent on administrative tasks",
                            "Spark Digital Library" => "LibDiary is a game-changer! It's not just a library management tool, it's an essential resource that has enhanced both staff productivity and the overall user experience",
                        );


                        foreach ($testi as $t_name => $t_para) { ?>

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="<?php echo asdmin_url(); ?>img/testimonials/avtar.jpg" class="testimonial-img" alt="">
                                    <h3><?php echo $t_name ?></h3>
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        <i class="bi bi-quote quote-icon-left"></i>
                                        <span><?php echo $t_para ?>.</span>
                                        <i class="bi bi-quote quote-icon-right"></i>
                                    </p>
                                </div>
                            </div>

                        <?php } ?>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>

        </section><!-- /Testimonials Section -->

        <!-- Team Section -->
        <section id="team" class="team section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Team</h2>
                <div><span>Check Our</span> <span class="description-title">Team</span></div>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-5">

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="member">
                            <div class="pic"><img src="<?php echo asdmin_url(); ?>img/team/team-1.jpg" class="img-fluid" alt=""></div>
                            <div class="member-info">
                                <h4>Walter White</h4>
                                <span>Chief Executive Officer</span>
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter-x"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href="#"><i class="bi bi-instagram"></i></a>
                                    <a href="#"><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Team Member -->

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="member">
                            <div class="pic"><img src="<?php echo asdmin_url(); ?>img/team/team-2.jpg" class="img-fluid" alt=""></div>
                            <div class="member-info">
                                <h4>Sarah Jhonson</h4>
                                <span>Product Manager</span>
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter-x"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Team Member -->

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="member">
                            <div class="pic"><img src="<?php echo asdmin_url(); ?>img/team/team-3.jpg" class="img-fluid" alt=""></div>
                            <div class="member-info">
                                <h4>William Anderson</h4>
                                <span>CTO</span>
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter-x"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Team Member -->

                </div>

            </div>

        </section><!-- /Team Section -->

        <!-- Pricing Section -->
        <section id="pricing" class="pricing section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Pricing</h2>
                <div><span>Check Our</span> <span class="description-title">Pricing</span></div>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                        <div class="pricing-item featured">
                            <p class="popular bg-danger">Limited time Offer</p>
                            <h3>Basic Plan</h3>
                            <p class="description">Enjoy Full access to your digital library software for <strong>Free</strong> no cost, no commitment!</p>
                            <h4><sup>₹</sup><?php echo BASIC; ?><span> / month</span></h4>
                            <a href="#" class="cta-btn">Start For Free</a>
                            <p class="text-center small">No credit card required</p>
                            <ul>
                                <li><i class="bi bi-check"></i> <span>Limit 50 members</span></li>
                                <li><i class="bi bi-check"></i> <span>Detailed usage analytics </span></li>
                                <li><i class="bi bi-check"></i> <span>Customizable library interface </span></li>
                                <li class="na"><i class="bi bi-x"></i> <span>Unlimited access to all library content</span></li>
                                <li class="na"><i class="bi bi-x"></i> <span>App For Android & iOS </span></li>
                                <li class="na"><i class="bi bi-x"></i> <span>24/7 customer support</span></li>
                                <li class="na"><i class="bi bi-x"></i> <span>Separate software for students & more</span></li>
                            </ul>
                        </div>
                    </div><!-- End Pricing Item -->

                    <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="200">
                        <div class="pricing-item featured">
                            <p class="popular">Popular</p>
                            <h3>Advance Plan</h3>
                            <p class="description">Unlock new features and enhanced management tools for a seamless experience.</p>
                            <h4><sup>₹</sup><?php echo ADVANCE; ?><span> / month</span></h4>
                            <a href="#" class="cta-btn">Start Plan</a>
                            <p class="text-center small">No credit card required</p>
                            <ul>
                                <li><i class="bi bi-check"></i> <span>Limit 100 members</span></li>
                                <li><i class="bi bi-check"></i> <span>Detailed usage analytics </span></li>
                                <li><i class="bi bi-check"></i> <span>Customizable library interface </span></li>
                                <li><i class="bi bi-check"></i> <span>Unlimited access to all library content</span></li>
                                <li><i class="bi bi-check"></i> <span>App For Android & iOS </span></li>
                                <li><i class="bi bi-check"></i> <span>24/7 customer support</span></li>
                                <li class="na"><i class="bi bi-x"></i> <span>Separate software for students & more</span></li>
                            </ul>
                        </div>
                    </div><!-- End Pricing Item -->

                    <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="300">
                        <div class="pricing-item featured">
                            <p class="popular bg-primary">Premium</p>
                            <h3>Pro Plan</h3>
                            <p class="description">Get the ultimate digital library solution with exclusive features, priority support, and full customization.</p>
                            <h4><sup>₹</sup><?php echo PRO; ?><span> / month</span></h4>
                            <a href="#" class="cta-btn">Start Plan</a>
                            <p class="text-center small">No credit card required</p>
                            <ul>
                                <li><i class="bi bi-check"></i> <span>Limit 200 members</span></li>
                                <li><i class="bi bi-check"></i> <span>Detailed usage analytics </span></li>
                                <li><i class="bi bi-check"></i> <span>Customizable library interface </span></li>
                                <li><i class="bi bi-check"></i> <span>Unlimited access to all library content</span></li>
                                <li><i class="bi bi-check"></i> <span>App For Android & iOS </span></li>
                                <li><i class="bi bi-check"></i> <span>24/7 customer support</span></li>
                                <li><i class="bi bi-check"></i> <span>Separate software for students & more</span></li>
                            </ul>
                        </div>
                    </div><!-- End Pricing Item -->

                </div>

            </div>

        </section><!-- /Pricing Section -->

        <!-- Faq Section -->
        <section id="faq" class="faq section light-background">

            <div class="container-fluid">

                <div class="row gy-4">

                    <div class="col-lg-7 d-flex flex-column justify-content-center order-2 order-lg-1">

                        <div class="content px-xl-5" data-aos="fade-up" data-aos-delay="100">
                            <h3><span>Frequently Asked </span><strong>Questions</strong></h3>
                            <p>
                                Get answers to common queries about LibDiary, the ultimate digital library management solution. Below, you'll find helpful information to maximize your experience with our platform.
                            </p>
                        </div>

                        <div class="faq-container px-xl-5" data-aos="fade-up" data-aos-delay="200">

                            <div class="faq-item faq-active">
                                <i class="faq-icon bi bi-question-circle"></i>
                                <h3>Is LibDiary secure for managing sensitive data?</h3>
                                <div class="faq-content">
                                    <p>Security is a top priority for LibDiary. The software uses encrypted data storage to protect sensitive information, including patron data, transaction records, and financial details. Additionally, LibDiary offers user role management, ensuring that only authorized personnel can access specific information, and regular backups to prevent data loss .</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                            <div class="faq-item">
                                <i class="faq-icon bi bi-question-circle"></i>
                                <h3>How do I get started with LibDiary?</h3>
                                <div class="faq-content">
                                    <p>Getting started with LibDiary is simple! Our team offers easy-to-follow guides and personalized onboarding to help you set up your library system. We also provide ongoing customer support to assist with any setup or usage questions, ensuring you make the most out of LibDiary from day one.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>
                            <!-- End Faq item-->

                            <div class="faq-item">
                                <i class="faq-icon bi bi-question-circle"></i>
                                <h3>Is there a mobile app for LibDiary?</h3>
                                <div class="faq-content">
                                    <p>
                                        Yes, LibDiary offers a mobile app that allows library staff and patrons to manage their accounts, browse the catalog, check out books, and more, all from their smartphones or tablets. The mobile app enhances accessibility and convenience, making it easier to interact with the library system from anywhere.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>
                            <!-- End Faq item-->

                        </div>

                    </div>

                    <div class="col-lg-5 order-1 order-lg-2">
                        <img src="<?php echo asdmin_url(); ?>img/faq.jpg" class="img-fluid" alt="" data-aos="zoom-in" data-aos-delay="100">
                    </div>
                </div>

            </div>

        </section>
        <!-- /Faq Section -->

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Contact</h2>
                <div><span>Check Our</span> <span class="description-title">Contact</span></div>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-4">
                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-geo-alt flex-shrink-0"></i>
                            <div>
                                <h3>Address</h3>
                                <p><?php echo ADDRESS; ?>, <?php echo ADDRESS; ?></p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                            <i class="bi bi-telephone flex-shrink-0"></i>
                            <div>
                                <h3>Call Us</h3>
                                <p><?php echo PHONE; ?></p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                            <i class="bi bi-envelope flex-shrink-0"></i>
                            <div>
                                <h3>Email Us</h3>
                                <p><?php echo EMAIL; ?></p>
                            </div>
                        </div><!-- End Info Item -->

                    </div>

                    <div class="col-lg-8">
                        <form action="<?php echo base_url() . 'contact' ?>" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                            <div class="row gy-4">

                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                                </div>

                                <div class="col-md-6 ">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                                </div>

                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                                </div>

                                <div class="col-md-12">
                                    <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                                </div>

                                <div class="col-md-12 text-center">
                                    <div class="loading ">Loading</div>

                                    <?php if ($this->session->flashdata('mailSent')): ?>
                                        <div class="sent-message d-block"><?php echo $this->session->flashdata('mailSent'); ?></div>
                                    <?php endif; ?>

                                    <?php if ($this->session->flashdata('mailError')): ?>
                                        <div class="error-message d-block"><?php echo $this->session->flashdata('mailError'); ?></div>
                                    <?php endif; ?>

                                    <button type="submit">Send Message</button>
                                </div>

                            </div>
                        </form>
                    </div><!-- End Contact Form -->

                </div>

            </div>

        </section><!-- /Contact Section -->

    </main>

    <footer id="footer" class="footer dark-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="<?php echo base_url(); ?>" class="logo d-flex align-items-center">
                        <span class="sitename"><?php echo COMPANY_NAME; ?></span>
                    </a>
                    <div class="footer-contact pt-3">
                        <p><?php echo ADDRESS; ?></p>
                        <p><?php echo ADDRESS; ?></p>
                        <p class="mt-3"><strong>Phone:</strong> <span><?php echo PHONE; ?></span></p>
                        <p><strong>Email:</strong> <span><?php echo EMAIL; ?></span></p>
                    </div>
                    <div class="social-links d-flex mt-4">
                        <a href="<?php echo TW; ?>" target="_blank"><i class="bi bi-twitter-x"></i></a>
                        <a href="<?php echo FB; ?>" target="_blank"><i class="bi bi-facebook"></i></a>
                        <a href="<?php echo INSTA; ?>" target="_blank"><i class="bi bi-instagram"></i></a>
                        <a href="<?php echo LINKEDIN; ?>" target="_blank"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Useful Links</h4>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About us</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Terms of service</a></li>
                        <li><a href="#">Privacy policy</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="#">Web Design</a></li>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Product Management</a></li>
                        <li><a href="#">Marketing</a></li>
                        <li><a href="#">Graphic Design</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12 footer-newsletter">
                    <h4>Our Newsletter</h4>
                    <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
                    <form action="forms/newsletter.php" method="post" class="php-email-form">
                        <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
                        <div class="loading">Loading</div>
                        <div class="error-message"></div>
                        <div class="sent-message">Your subscription request has been sent. Thank you!</div>
                    </form>
                </div>

            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename"><?php echo COMPANY_NAME; ?></strong> <span>All Rights Reserved</span></p>
            <div class="credits">

                Designed by <a href="#">AngelofCodes</a> Distributed By <a href="<?php echo base_url(); ?>"><?php echo COMPANY_NAME; ?></a>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="<?php echo asdmin_url(); ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="<?php echo asdmin_url(); ?>vendor/php-email-form/validate.js"></script> -->
    <script src="<?php echo asdmin_url(); ?>vendor/aos/aos.js"></script>
    <script src="<?php echo asdmin_url(); ?>vendor/glightbox/js/glightbox.min.js"></script>
    <script src="<?php echo asdmin_url(); ?>vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="<?php echo asdmin_url(); ?>vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="<?php echo asdmin_url(); ?>js/main.js"></script>

</body>

</html>