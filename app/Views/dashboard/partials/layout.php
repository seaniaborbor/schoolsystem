<?php 
    $userData = session()->get('userData');
    // print_r($userData);
    // exit();
    $user = session()->get('userData');

    
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="/dashboard_assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="/dashboard_assets/css/style.css" rel="stylesheet">


<!-- In the <head> or before the script in the footer -->
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>


<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Fancybox CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">

<!-- Fancybox JS -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">


    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .owl-carousel .item {
            padding: 10px;
        }
        .owl-carousel .card {
            height: 100%;
        }
        .icon-shape {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            min-height: 40px;
        }
    </style>

   <style>
/* === Theme Colors === */
:root {
    --primary-color: #4a28a7ff;   /* Green */
    --accent-color: #ffe5b4;    /* Cream/Peach */
}

/* === Table Styling === */
table {
    border: none !important;
}
/* === Responsive Figure Styling === */
figure {
    display: block;
    margin: 0 auto;
    text-align: center;
}

figure img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
}

figure figcaption {
    margin-top: 10px;
    font-size: 0.9rem;
    color: #6c757d;
}


/* === Bootstrap Color Overrides === */
.btn-primary, .bg-primary {
    background-color: var(--primary-color) !important;
    border-color: var(--primary-color) !important;
}

.btn-outline-primary: {
    var(--primary-color)!important;
}

.btn-warning{
    var(--accent-color) !important;
}

.text-primary {
    color: var(--primary-color) !important;
}
.text-accent {
    color: var(--accent-color) !important;
}

/* === Navbar === */
.navbar-light .navbar-nav .nav-link.active,
.navbar-light .navbar-nav .nav-link:hover {
    color: white !important;
    font-weight: 600;
}
.navbar-brand h3 {
    color: var(--primary-color);
}

/* === Sidebar Styling === */
.sidebar {
    background-color: #f8f9fa !important;
}
.sidebar .nav-link.active {
    background-color: var(--primary-color) !important;
    color: #fff !important;
}
.sidebar .nav-link:hover {
    background-color: var(--accent-color) !important;
    color: #000 !important;
}
.sidebar .nav-link i {
    color: var(--primary-color);
}

/* === Buttons and Form Inputs === */
.btn-outline-primary {
    color: var(--primary-color);
    border-color: var(--primary-color);
}
.btn-outline-primary:hover {
    background-color: var(--primary-color);
    color: #fff;
}

/* === Custom Utilities === */
.bg-accent {
    background-color: var(--accent-color) !important;
}
.border-accent {
    border-color: var(--accent-color) !important;
}
.text-accent {
    color: var(--accent-color) !important;
}


/* === Modals & Popups === */
.white-popup {
    position: relative;
    background: #FFF;
    padding: 30px;
    width: auto;
    max-width: 800px;
    margin: 20px auto;
    border-radius: 8px;
}
.fancybox__content {
    padding: 30px;
    border-radius: 8px;
    max-width: 800px;
}
.popup-content h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
}
.popup-content hr {
    margin: 15px 0;
    border-color: #eee;
}

/* === Typography === */
p, h1, h2, h3, h5, h6 {
    font-family: Helvetica, Arial, sans-serif !important;
}

/* === Card Hover Effect === */
.card {
    transition: transform 0.2s ease;
}
.card:hover {
    transform: translateY(-5px);
}

/* === Overflow Fix for Text Details === */
.applicant-details div {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.bg-primary, .card-header.bg-primary{
    background-color:var(--primary-color) !import;
    color: white !important;
}
</style>

</head>

<body>
    <div class="container-fluid position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

<?php 

 function mark_active($typeLink, $passLink)
    {
        if($typeLink == $passLink){
            echo "active";
        }
    }

  
?>
        <!-- Sidebar Start -->
<!-- Sidebar Start -->
<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <a href="/dashboard" class="navbar-brand mx-4 mb-3">
            <img src="<?=base_url('public_assets/img/logo-removebg-preview.png')?>" alt="logo" style="width:150px">
        </a>

        <!-- User Info -->
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle" src="/public_assets/img/team/<?=$userData['profileImg']?>" alt="User" style="width: 40px; height: 40px;">
                <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
            </div>
            <div class="ms-3">
                <h6 class="mb-0"><?=substr($userData['fullName'], 0, 8)?>...</h6>
                <span><?=$userData['userRole']?></span>
            </div>
        </div>

        <div class="navbar-nav w-100">

            <hr class="my-3 border-secondary opacity-25">

            <!-- Registrar Group -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle"
                   data-bs-toggle="dropdown"
                   <?php 
                        if (!$user || ($user['userRole'] !== "REG" && $user['userRole'] !== "SUDO")) {
                            echo "disabled";
                        }
                   ?>
                >
                    <i class="fa fa-user-tie me-2"></i>Registrar
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/dashboard/classes" class="dropdown-item <?= mark_active('classes', $passLink) ?>">
                        <i class="fa fa-chalkboard me-2"></i>Classes
                    </a>
                    <a href="/dashboard/students" class="dropdown-item <?= mark_active('students', $passLink) ?>">
                        <i class="fa fa-user-graduate me-2"></i>Enrollment Log
                    </a>
                </div>
            </div>

            <hr class="my-3 border-secondary opacity-25">

            <!-- Media Group -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle"
                   data-bs-toggle="dropdown"
                   <?php 
                        if (!$user || ($user['userRole'] !== "MED" && $user['userRole'] !== "SUDO")) {
                            echo "disabled";
                        }
                   ?>
                >
                    <i class="fa fa-photo-video me-2"></i>Media
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/dashboard/documents" class="dropdown-item <?= mark_active('documents', $passLink) ?>">
                        <i class="fa fa-file-alt me-2"></i>Documents
                    </a>
                    <a href="/dashboard/blog" class="dropdown-item <?= mark_active('blog', $passLink) ?>">
                        <i class="fa fa-blog me-2"></i>Blogs
                    </a>
                    <a href="/dashboard/events" class="dropdown-item <?= mark_active('events', $passLink) ?>">
                        <i class="fa fa-calendar-check me-2"></i>Events
                    </a>
                    <a href="/dashboard/gallery" class="dropdown-item <?= mark_active('gallery', $passLink) ?>">
                        <i class="fa fa-images me-2"></i>Gallery
                    </a>
                    <a href="/dashboard/testimonials" class="dropdown-item <?= mark_active('testimonials', $passLink) ?>">
                        <i class="fa fa-comment-dots me-2"></i>Testimonials
                    </a>
                    <a href="/dashboard/subscribers" class="dropdown-item <?= mark_active('subscribers', $passLink) ?>">
                        <i class="fa fa-users me-2"></i>Subscribers
                    </a>
                </div>
            </div>

            <hr class="my-3 border-secondary opacity-25">

            <!-- General Assets -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fa fa-cubes me-2"></i>General Assets
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/dashboard/messages" class="dropdown-item <?= mark_active('messages', $passLink) ?>">
                        <i class="fa fa-envelope me-2"></i>Messages
                    </a>
                    <a href="/dashboard/courses" class="dropdown-item <?= mark_active('courses', $passLink) ?>">
                        <i class="fa fa-graduation-cap me-2"></i>Vocational
                    </a>
                    <a href="/dashboard/team" class="dropdown-item <?= mark_active('team', $passLink) ?>">
                        <i class="fa fa-users-cog me-2"></i>Admin Teams
                    </a>
                </div>
            </div>

             <hr class="my-3 border-secondary opacity-25">

            <!-- Website Admin Group -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                   <?php 
                        if (!$user || $user['userRole'] !== "SUDO") {
                            echo "disabled";
                        }
                   ?>>
                    <i class="fa fa-user-shield me-2"></i>Admin Only
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/dashboard/staff" class="dropdown-item <?= mark_active('staff', $passLink) ?>">
                        <i class="fa fa-chalkboard-teacher me-2"></i>Faculty
                    </a>
                    <a href="/dashboard/category" class="dropdown-item <?= mark_active('category', $passLink) ?>">
                        <i class="fa fa-tags me-2"></i>Categories
                    </a>
                    <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#changePinModal">
                        <i class="fa fa-key me-2"></i>Change Pin
                    </a>
                </div>
            </div>

             <hr class="my-3 border-secondary opacity-25">

            <!-- Account Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fa fa-user-circle me-2"></i>Account
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/logout" class="dropdown-item">
                        <i class="fa fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>

        </div>
    </nav>
</div>

<!-- Sidebar End -->

        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content h-100" style="height: 100vh !important;">

                    <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                    <div class="text-primary" id="quoteDisplay"></div>
               
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-envelope me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Message</span>
                        </a>
                        <div id="messageDropdown" class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <!-- Messages will be inserted here by JavaScript -->
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="/public_assets/img/team/<?=$userData['profileImg']?>" alt="" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">John Doe</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="/dashboard/team/edit/<?=$userData['id']?>" class="dropdown-item">My Profile</a>
                            <a href="/logout" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
           <?php if (session()->getFlashdata('success')) : ?>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: '<?= esc(session()->getFlashdata("success")) ?>',
                        confirmButtonColor: '#28a745'
                    });
                </script>
            <?php elseif (session()->getFlashdata('error')) : ?>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: '<?= esc(session()->getFlashdata("error")) ?>',
                        confirmButtonColor: '#dc3545'
                    });
                </script>
            <?php endif; ?>



        <?=$this->renderSection('main')?>


            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">School Management System </a>, All Right Reserved. 
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Designed By <a href="https://borbor.epizy.com/">Tarnue P. Borbor</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->



        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>



    <!-- Change Pin Modal -->
            <div class="modal fade" id="changePinModal" tabindex="-1" aria-labelledby="changePinModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                
                <!-- Modal Header -->
                <div class="modal-header bg-info">
                    <h5 class="modal-title text-white" id="changePinModalLabel">Change Pin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <form action="/dashboard/change_pin" method="post">
                        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    
                    <div class="mb-3">
                        <label for="pin" class="form-label">Enter Old Pin</label>
                        <input type="password" class="form-control" id="schoolDeleteCode" name="pin" required>
                    </div>

                    <div class="mb-3">
                        <label for="newPin" class="form-label">Enter New Pin</label>
                        <input type="password" class="form-control" id="newPin" name="newPin" required>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="modal-footer">
                    <div class="btn-group">
                        <button type="submit" class="btn btn-info">Save</button>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </div>
                    </form>
                </div>
                
                </div>
            </div>
            </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/dashboard_assets/lib/chart/chart.min.js"></script>
    <script src="/dashboard_assets/lib/easing/easing.min.js"></script>
    <script src="/dashboard_assets/lib/waypoints/waypoints.min.js"></script>
    <script src="/dashboard_assets/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="/dashboard_assets/lib/tempusdominus/js/moment.min.js"></script>
    <script src="/dashboard_assets/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="/dashboard_assets/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- Template Javascript -->
    <script src="/dashboard_assets/js/main.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
Fancybox.bind("[data-fancybox]", {
    // Your custom options
});
</script>


<script>
    ClassicEditor
        .create(document.querySelector('#content'), {
            ckfinder: {
                uploadUrl: '/ckeditor/upload' // ✅ Your upload route
            }
        })
        .catch(error => {
            console.error(error);
        });
</script>


<script>
  $(document).ready(function () {
      $('#myTable').DataTable();
      $('#myTable1').DataTable();
      $('#myTable2').DataTable();
  });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    fetch("/dashboard/unreadMessages")
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById("messageDropdown");
            container.innerHTML = ""; // clear existing

            if (data.length === 0) {
                container.innerHTML = `<p class="dropdown-item text-muted text-center">No new messages</p>`;
                return;
            }

            data.forEach(msg => {
                const html = `
                    <a href="/dashboard/messages" class="dropdown-item">
                        <div class="d-flex align-items-center">
                            <img class="rounded-circle" src="/img/user.jpg" alt="user" style="width: 40px; height: 40px;">
                            <div class="ms-2">
                                <h6 class="fw-normal mb-0">${msg.name} sent you a message</h6>
                                <small>${formatTimeAgo(msg.created_at)}</small>
                            </div>
                        </div>
                    </a>
                    <hr class="dropdown-divider">`;
                container.innerHTML += html;
            });

            container.innerHTML += `
                <a href="/dashboard/messages" class="dropdown-item text-center">See all messages</a>
            `;
        })
        .catch(error => {
            console.error("Failed to fetch messages:", error);
        });

    // Helper: "time ago" formatting
    function formatTimeAgo(datetime) {
        const then = new Date(datetime);
        const now = new Date();
        const seconds = Math.floor((now - then) / 1000);

        const intervals = [
            { label: 'year', seconds: 31536000 },
            { label: 'month', seconds: 2592000 },
            { label: 'day', seconds: 86400 },
            { label: 'hour', seconds: 3600 },
            { label: 'minute', seconds: 60 },
            { label: 'second', seconds: 1 }
        ];

        for (const i of intervals) {
            const count = Math.floor(seconds / i.seconds);
            if (count > 0) {
                return `${count} ${i.label}${count > 1 ? 's' : ''} ago`;
            }
        }

        return "just now";
    }
});
</script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const carouselElement = document.querySelector('.owl-carousel');
    if (window.jQuery && carouselElement) {
        $(carouselElement).owlCarousel({
            loop: true, // will only loop if items > items per screen
            margin: 20,
            nav: true,
            dots: false,
            responsive: {
                0: { items: 1 },
                576: { items: 2 },
                768: { items: 2 },
                992: { items: 3 }
            }
        });
    }
});



// Array of short, motivational quotes and lighthearted jokes
const quotes = [
    "Integrity is doing the right thing, even when no one is watching.",
    "Honesty is the first chapter in the book of wisdom.",
    "Stay true to yourself; it’s the key to a secure heart.",
    "Be honest—it’s like a hug you give to your soul!",
    "Security starts with trust, built one truth at a time.",
    "Why did the computer go to therapy? It had an identity crisis!",
    "Honesty: the best policy, unless you’re hiding a surprise party!",
    "Integrity is like Wi-Fi—connect to it, and you’re unstoppable.",
    "A clear conscience is the best security system.",
    "Why don’t secrets last? Because the truth always leaks out!"
];

// Initialize Typed.js to display quotes in the div with id="quoteDisplay"
document.addEventListener("DOMContentLoaded", function() {
    // Ensure Typed.js is loaded
    if (typeof Typed === "undefined") {
        console.error("Typed.js is not loaded. Please include the Typed.js library.");
        return;
    }

    // Function to pick a random quote
    function getRandomQuote() {
        return quotes[Math.floor(Math.random() * quotes.length)];
    }

    // Initialize Typed.js
    new Typed("#quoteDisplay", {
        strings: [getRandomQuote()], // Start with a random quote
        typeSpeed: 50, // Typing speed in milliseconds
        backSpeed: 30, // Backspacing speed
        loop: true, // Loop through quotes
        showCursor: true, // Show blinking cursor
        cursorChar: "|", // Cursor character
        onComplete: function(self) {
            // After completing a quote, wait 2 seconds, then show a new random quote
            setTimeout(() => {
                self.strings = [getRandomQuote()];
                self.reset(); // Reset to type the new quote
            }, 2000);
        }
    });
});
</script>




</body>

</html>