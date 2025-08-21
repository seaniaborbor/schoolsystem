<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($meta['title']) ? esc($meta['title']) : 'Christiana Bedell Preparatory School' ?></title>
    <meta name="description" content="<?= isset($meta['description']) ? esc($meta['description']) : 'Welcome to Christiana Bedell Preparatory School, fostering academic excellence and vocational skills in Liberia.' ?>">
    <meta name="keywords" content="<?= isset($meta['keywords']) ? esc($meta['keywords']) : 'Christiana Bedell Preparatory School, Liberia, education, vocational training, community school' ?>">
    <meta property="og:title" content="<?= isset($meta['og_title']) ? esc($meta['og_title']) : 'Christiana Bedell Preparatory School' ?>">
    <meta property="og:description" content="<?= isset($meta['og_description']) ? esc($meta['og_description']) : 'Discover Christiana Bedell Preparatory School, empowering students with education and skills in Liberia.' ?>">
    <meta property="og:image" content="<?= isset($meta['og_image']) ? esc($meta['og_image']) : base_url('public_assets/img/default-banner.jpg') ?>">
    <meta property="og:url" content="<?= isset($meta['og_url']) ? esc($meta['og_url']) : base_url() ?>">
    <meta property="og:type" content="<?= isset($meta['og_type']) ? esc($meta['og_type']) : 'website' ?>">
    <meta property="og:site_name" content="<?= isset($meta['og_site_name']) ? esc($meta['og_site_name']) : 'Christiana Bedell Preparatory School' ?>">
    <meta property="og:locale" content="<?= isset($meta['og_locale']) ? esc($meta['og_locale']) : 'en_US' ?>">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/public_assets/css/style.css">

    <!-- Typed.js -->
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>


    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark main-navbar">
        <div class="container vertical-align-middle">
            <a class="navbar-brand mt-2" href="/" style="margin-left:120px">
               <h5 class="text-white">CBPS</h5>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="academicsDropdown" role="button" data-bs-toggle="dropdown">
                            Academics
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/admission">Admission</a></li>
                            <li><a class="dropdown-item" href="/faculties">Our Staff</a></li>
                            <li><a class="dropdown-item" href="/extra_curriculum">Vocational Courses</a></li>
                            <li><a class="dropdown-item" href="/documents">Public Documents</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="aboutUsDropdown" role="button" data-bs-toggle="dropdown">
                            About
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/about">About Us</a></li>
                            <li><a class="dropdown-item" href="/the_founder">About Preparator </a></li>
                            <li><a class="dropdown-item" href="/gallery">Photo Gallery</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/news">News</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<?= $this->renderSection("main") ?>

    <!-- Footer -->
<footer class="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <img src="/public_assets/img/logo.png" class="rounded img-fluid w-75" alt="Christiana Bedell Preparatory School Logo">
                        <div class="footer-social">
                            <a href="#"><i class="bi bi-facebook"></i></a>
                            <a href="#"><i class="bi bi-whatsapp"></i></a>
                            <a href="#"><i class="bi bi-youtube"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4>Quick Links</h4>
                        <ul class="footer-links">
                            <li><a href="/">Home</a></li>
                            <li><a href="/about">About Our School</a></li>
                            <li><a href="/admission">Admissions</a></li>
                            <li><a href="/vocational">Vocational Programs</a></li>
                            <li><a href="/academics">Academic Curriculum</a></li>
                            <li><a href="/gallery">Photo Gallery</a></li>
                            <li><a href="/contact">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4>Contact Info</h4>
                        <ul class="footer-contact">
                            <li><i class="bi bi-geo-alt"></i> New Georgia Housing Estate, Monrovia, Liberia</li>
                            <li><i class="bi bi-telephone"></i> (+231) 77 707 6616</li>
                            <li><i class="bi bi-envelope"></i> christianabedell@yahoo.com</li>
                            <li><i class="bi bi-clock"></i> Mon-Fri: 7:45 AM - [Closing Time]</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4>School Updates</h4>
                        <p>Subscribe to receive updates on academic schedules, vocational program news, and important announcements for parents and students.</p>
                        <form class="newsletter-form" method="post" action="/subscribe">
                            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                <button class="btn btn-primary" type="submit">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p class="copyright">© <?= date('Y') ?> Christiana Bedell Preparatory School. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <ul class="footer-bottom-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
    
    <!-- Back to Top Button -->
    <a href="#" class="back-to-top"><i class="bi bi-arrow-up"></i></a>
    
    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>


<!-- Owl Carousel -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
    

 
    <script>
        // Initialize Owl Carousel for programs
$(document).ready(function(){
    $('.programs-carousel').owlCarousel({
        loop: true,
        margin: 30,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                nav: false
            },
            576: {
                items: 2,
                nav: false
            },
            992: {
                items: 3,
                nav: true
            }
        },
        navText: [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ]
    });
});


$(document).ready(function(){
    $('.staff-carousel').owlCarousel({
        loop: true,
        margin: 30,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                nav: false
            },
            576: {
                items: 2,
                nav: false
            },
            992: {
                items: 3,
                nav: true
            }
        },
        navText: [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ]
    });
});

        // Initialize Owl Carousel for programs
$(document).ready(function(){
    $('.news-carousel').owlCarousel({
        loop: true,
        margin: 30,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                nav: false
            },
            576: {
                items: 2,
                nav: false
            },
            992: {
                items: 3,
                nav: true
            }
        },
        navText: [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ]
    });
});

    </script>
    <!-- Custom JS -->
    <script src="/public_assets/js/script.js"></script>

    <?php if (session()->getFlashdata('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '<?= session()->getFlashdata('success') ?>',
            confirmButtonColor: '#3085d6'
        });
    </script>
<?php elseif (session()->getFlashdata('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?= session()->getFlashdata('error') ?>',
            confirmButtonColor: '#d33'
        });
    </script>
<?php endif; ?>

</body>
</html>