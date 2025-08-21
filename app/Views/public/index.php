<?php $this->extend('public/partials/layout')?>

<?=$this->section('main')?>
<!-- Clean Hero Section with Typing Effect -->
<section class="hero-section" 
  style="background-image: linear-gradient(rgba(46, 125, 50, 0.71), rgba(27, 94, 32, 0.71)), url('/public_assets/img/1university.jpg');
         background-size: cover;
         background-repeat: no-repeat;
         background-position: center;
         background-attachment: fixed;">
  <div class="container">
    <div class="hero-content text-center">
      <h1 class="hero-title text-white">Welcome To Christiana Bedell Preparatory School</h1>
      <div class="typing-container">
        <span id="typed-text" class="typed-text"></span>
        <span class="typed-cursor">|</span>
      </div>
      <div class="hero-buttons">
        <a href="/admission" class="btn btn-primary">Admission</a>
        <a href="/about" class="btn btn-outline">About Us</a>
      </div>
    </div>
  </div>
</section>
    
<!-- Quick Links Section -->
<section class="quick-links-section">
    <div class="container">
<div class="row">
    <!-- Check Student Report Card -->
    <div class="col-md-3 col-sm-6" data-aos="fade-up" data-aos-delay="100">
        <div class="quick-link-card">
            <i class="bi bi-journal-bookmark-fill"></i>
            <h4>Check Student Report Card</h4>
            <p>View your child's promotion status, academic averages, and report card details for the selected academic year.</p>
            <a href="#" data-bs-toggle="modal" data-bs-target="#checkGrade">Check Now <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <!-- Verify Receipt -->
    <div class="col-md-3 col-sm-6" data-aos="fade-up" data-aos-delay="200">
        <div class="quick-link-card">
            <i class="bi bi-receipt-cutoff"></i>
            <h4>Verify Payment Receipt</h4>
            <p>Check your child's payment log and outstanding balance using their Student Reference ID.</p>
            <a href="/verify-receipt">Verify Now <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <!-- Grade Portal -->
    <div class="col-md-3 col-sm-6" data-aos="fade-up" data-aos-delay="300">
        <div class="quick-link-card">
            <i class="bi bi-journal-check"></i>
            <h4>Grade Portal</h4>
            <p>Access and track student grades securely online, anytime, anywhere.</p>
            <a href="http://portal.christianabedellschool.com/" target="_blank">Access Grades <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <!-- Vocational Training -->
    <div class="col-md-3 col-sm-6" data-aos="fade-up" data-aos-delay="400">
        <div class="quick-link-card">
            <i class="bi bi-tools"></i>
            <h4>Vocational Training</h4>
            <p>Explore our 7 skill-based programs, including catering, mechanics, and computer training, for future success.</p>
            <a href="/courses">Learn More <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<!-- Modal for Check Student Report Card -->
<div class="modal fade" id="checkGrade" tabindex="-1" aria-labelledby="checkGradeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="checkGradeLabel">Check Student Report Card</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?= form_open('promotion-list', ['class' => '']) ?>
                    <div class="mb-3">
                        <label for="academic_year_id" class="form-label">Academic Year</label>
                        <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                            <option value="">Select Academic Year</option>
                            <?php foreach ($academicYears as $year): ?>
                                <option value="<?= esc($year['academicYearId']) ?>"><?= esc($year['academicYear']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="class_id" class="form-label">Class</label>
                        <select name="class_id" id="class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= esc($class['classId']) ?>"><?= esc($class['className']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">View Report Cards</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
    </div>
</section>

    
<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="/public_assets/img/about-image.jpg" alt="About Christiana Bedell Preparatory School" class="img-fluid rounded">
            </div>
           <div class="col-lg-6 text-center" data-aos="fade-left">
                <h2 class="section-title ">About Our School</h2>
                <p>Christiana Bedell Preparatory School is a premier educational institution in Monrovia, established to provide quality academic and vocational training. From humble beginnings in a living room after Liberia's civil war, we've grown to become a center of excellence.</p>
                <p>Our mission is to develop well-rounded students equipped with both academic knowledge and practical skills for real-world success.</p>
                <a href="/about" class="btn btn-outline-primary">Discover Our Story</a>
            </div>
        </div>
    </div>
</section>
    
<!-- Programs Carousel -->
<section class="programs-section">
    <?php include('partials/home_page_sections/featre_courses_carousel.php'); ?>
</section>
    
<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6" data-aos="fade-up">
                <div class="stat-item">
                    <h3 class="counter" data-count="300">0</h3>
                    <p>Students</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-item">
                    <h3 class="counter" data-count="22">0</h3>
                    <p>Classrooms</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-item">
                    <h3 class="counter" data-count="7">0</h3>
                    <p>Vocational Programs</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-item">
                    <h3 class="counter" data-count="20">0</h3>
                    <p>Years of Service</p>
                </div>
            </div>
        </div>
    </div>
</section>
    
<!-- News Section -->
<section class="news-section">
   <?php include('partials/home_page_sections/latest_news_carousel.php'); ?>
</section>
    
<!-- Testimonials Section -->
<section class="testimonials-section">
   <?php include('partials/home_page_sections/testimonial_carousel.php'); ?>
</section>

<!-- staff -->
<section class="news-section">
   <?php include('partials/home_page_sections/staff_carousel.php'); ?>
</section>
    
<!-- Events Section -->
<section class="events-section">
    <?php include('partials/home_page_sections/upcoming_events_carousel.php'); ?>
</section>
    
<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h2>Ready to Join Christiana Bedell?</h2>
                <p>We're accepting applications for the 2025-2026 academic year. Registration closes August 29.</p>
            </div>
            <div class="col-lg-4 text-lg-end" data-aos="fade-left">
                <a href="#contact" class="btn btn-outline-light btn-lg">Contact Us</a>
            </div>
        </div>
    </div>
</section>
    
<!-- Contact Section -->
<section class="contact-section" id="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="section-title">Contact Us</h2>
                <p>Have questions about our programs or admission process? We're happy to help.</p>
                
                <div class="contact-info">
                   <div>
                     <div class="contact-item">
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <h5>Address</h5>
                            <p>New Georgia Housing Estate, Monrovia, Liberia</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="bi bi-telephone"></i>
                        <div>
                            <h5>Phone</h5>
                            <p>(+231) 77 707 6616</p>
                        </div>
                    </div>
                   </div>
                   <div>
                       
                    <div class="contact-item">
                        <i class="bi bi-envelope"></i>
                        <div>
                            <h5>Email</h5>
                            <p>christianabedell@yahoo.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="bi bi-clock"></i>
                        <div>
                            <h5>School Hours</h5>
                            <p>Monday - Friday: 7:45 AM - [closing time]</p>
                        </div>
                    </div>
                   </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="contact-form">
                    <h4>Send Us a Message</h4>
                    <form method="post" action="receive_messages">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" name="message" rows="5" placeholder="Your Message" required></textarea>
                        </div>
                        <button class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Modal -->
<div class="modal fade" id="checkGrade" tabindex="-1" aria-labelledby="checkGradeLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="checkGradeLabel">Sample Modal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="/promotion/list">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <p>
                            <small>Below, please select/choose the grade level of the students on front of the card and follow the next step. See the pic below for help. </small>
                        </p>
                        <label for="gradeLevel" class="form-label">Select Grade Level</label>
                        <select class="form-select" id="gradeLevel" name="class_id" required>
                            <!-- Options will be added here -->
                             <option value="">--choose--</option>
                             <?php if(isset($classes) && !empty($classes)) : ?>
                                <?php foreach($classes as $class): ?>
                                    <option value="<?=$class['classId']?>"><?=$class['className']?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <p>
                            <small>Below, please select/choose the academic year  of the students on front of the card and follow the next step. See the pic below for help. </small>
                        </p>
                        <label for="academicYear" class="form-label">Academic Year</label>
                        <select class="form-select" id="academicYear" name="academic_year_id" required>
                            <!-- Options will be added here -->
                              <option value="">--choose--</option>
                             <?php if(isset($academicYears) && !empty($academicYears)) : ?>
                                <?php foreach($academicYears as $year): ?>
                                    <option value="<?=$year['academicYearId']?>"><?=$year['academicYear']?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                         <button type="button" class="btn btn-secondary  rounded-pill" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?=$this->endSection()?>