<?php $this->extend('public/partials/layout') ?>

<?=$this->section('main')?>

<!-- About Page Hero Section -->
<section class="py-5" 
    style="background: linear-gradient(rgba(42, 75, 124, 0.85), rgba(26, 54, 95, 0.4)), url('<?=base_url('public_assets/img/about.jpg')?>') no-repeat center center/cover;">
    <div class="container text-center text-white">
        <h1 class="display-4 fw-bold text-white mb-4">Our Story & Mission</h1>
        <p class="lead mb-5" style="max-width: 800px; margin: 0 auto;">
            From humble beginnings to a leading preparatory school, <strong>Christiana Bedell Preparatory School</strong> combines academic excellence 
            with vocational training to develop capable leaders for Liberia's future.
        </p>
        <a href="/the_founder" class="btn btn-primary btn-lg px-4 me-2">Meet The Founder</a>
        <a href="/gallery" class="btn btn-outline-light rounded-pill btn-lg px-4">CBPS in the Picture</a>
    </div>
</section>

<div class="container my-5">
  <div class="row">
    <div class="col-md-8">
          <img src="/uploads/imgs/school.jpg" alt="Rev. Comfort Bedell Marshall in leadership role" class="img-fluid mb-3 rounded shadow">
      <!-- History Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header alert alert-primary text-primary d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#historySection" role="button">
          <h4 class="mb-0 text-primary">Our History</h4>
          <i class="bi bi-chevron-down"></i>
        </div>
        <div class="collapse show" id="historySection">
          <div class="card-body">
            <p>
              <strong>Christiana Bedell Preparatory School</strong> began as a humble tutorial in our founder's living room shortly after the first cease-fire of the Liberian Civil Conflict. Recognizing the need for structured education, our founder - a former teacher at J.J. Roberts United Methodist School - started teaching neighborhood children, including her own son.
            </p>
            <p>
              The school quickly outgrew its initial space. Despite relocation challenges, financial limitations, and even a destructive storm in 2009, the school persevered. Each obstacle strengthened our commitment to providing quality education.
            </p>
            <p>
              Named in honor of our founder's late mother, who dedicated 46 years to teaching in Liberia, Christiana Bedell Preparatory School has nurtured countless students who have gone on to become doctors, lawyers, engineers, and community leaders.
            </p>
          </div>
        </div>
      </div>

      <!-- Mission & Values Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header alert alert-primary text-primary d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#missionSection" role="button">
          <h4 class="mb-0 text-primary">Mission & Values</h4>
          <i class="bi bi-chevron-down text-primary"></i>
        </div>
        <div class="collapse show" id="missionSection">
          <div class="card-body">
            <h5 class="text-primary">Our Vision</h5>
            <p>
              To nurture responsible citizens who contribute meaningfully to their communities and nation, equipped with both academic knowledge and practical skills.
            </p>
            <h5 class="text-primary mt-4">Our Approach</h5>
            <p>
              Education at CBPS blends academics and practical experience. Starting in 4th grade, students engage in vocational training alongside traditional studies to build confidence, skills, and future-readiness.
            </p>
            <h5 class="text-primary mt-4">Core Values</h5>
            <div class="row">
              <div class="col-md-6">
                <ul class="values-list">
                  <li><i class="bi bi-check-circle-fill text-primary"></i> <strong>Resilience:</strong> Overcoming challenges through determination</li>
                  <li><i class="bi bi-check-circle-fill text-primary"></i> <strong>Community:</strong> Serving and uplifting those around us</li>
                  <li><i class="bi bi-check-circle-fill text-primary"></i> <strong>Practicality:</strong> Education with real-world application</li>
                </ul>
              </div>
              <div class="col-md-6">
                <ul class="values-list">
                  <li><i class="bi bi-check-circle-fill text-primary"></i> <strong>Excellence:</strong> Striving for the highest standards</li>
                  <li><i class="bi bi-check-circle-fill text-primary"></i> <strong>Innovation:</strong> Creative solutions to educational challenges</li>
                  <li><i class="bi bi-check-circle-fill text-primary"></i> <strong>Legacy:</strong> Honoring our past while building the future</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Academics Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header alert alert-primary text-primary d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#academicsSection" role="button">
          <h4 class="mb-0 text-primary">Academics & Vocational Training</h4>
          <i class="bi bi-chevron-down"></i>
        </div>
        <div class="collapse show" id="academicsSection">
          <div class="card-body">
            <h5 class="text-primary">Educational Programs</h5>
            <p>
              CBPS offers comprehensive education from pre-school to 9th grade. Vocational programs complement academics, preparing students with practical skills for Liberia's evolving workforce.
            </p>
            <div class="accordion mt-3" id="academicsAccordion">
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#elementary">
                    Elementary School
                  </button>
                </h2>
                <div id="elementary" class="accordion-collapse collapse show" data-bs-parent="#academicsAccordion">
                  <div class="accordion-body">
                    <ul>
                      <li>Strong foundation in core subjects</li>
                      <li>Introduction to vocational concepts from 4th grade</li>
                      <li>Focus on character development and community awareness</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#juniorHigh">
                    Junior High School
                  </button>
                </h2>
                <div id="juniorHigh" class="accordion-collapse collapse" data-bs-parent="#academicsAccordion">
                  <div class="accordion-body">
                    <ul>
                      <li>Preparation for national examinations</li>
                      <li>Advanced academic curriculum</li>
                      <li>Expanded vocational skill development</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#vocational">
                    Vocational Training
                  </button>
                </h2>
                <div id="vocational" class="accordion-collapse collapse" data-bs-parent="#academicsAccordion">
                  <div class="accordion-body">
                    <ul>
                      <li>Catering & culinary arts</li>
                      <li>Drafting & design</li>
                      <li>Light-duty mechanics</li>
                      <li>Electrical skills</li>
                      <li>Event decoration</li>
                      <li>Computer technology</li>
                      <li>Tailoring & fashion design</li>
                    </ul>
                    <p>CBPS vocational instructors are trained at the prestigious Booker Washington Institute, ensuring quality practical education.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Facilities Section -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header alert alert-primary text-primary d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#facilitiesSection" role="button">
          <h4 class="mb-0 text-primary">Our Facilities</h4>
          <i class="bi bi-chevron-down"></i>
        </div>
        <div class="collapse show" id="facilitiesSection">
          <div class="card-body">
            <p>
              Our 1.1-acre campus includes:
            </p>
            <ul>
              <li>Four academic and vocational buildings with 22 classrooms</li>
              <li>Computer lab with 54 fully-equipped sets</li>
              <li>Eight-classroom vocational training center</li>
              <li>Teacher lounge & six administrative offices</li>
              <li>Fifteen student and staff restrooms</li>
              <li>Spacious playground for outdoor activities</li>
              <li>Secure campus enclosed by 12-foot concrete fence</li>
            </ul>
          </div>
        </div>
      </div>

    </div>

    <div class="col-md-4 sidebar">

      <aside class="single_sidebar_widget popular_post_widget mt-4">
            <h3 class="widget_title"><i class="fa-solid fa-user-tie me-2"></i> About The Preparitress</h3>
            <img src="/uploads/imgs/bedell.png" alt="Rev. Comfort Bedell Marshall in leadership role" class="img-fluid mb-3 rounded shadow">
            <p>
                Beyond education, Rev. Marshall has served as Development Superintendent of Montserrado County, President of the Liberia Marketing Association, and in various leadership roles, impacting communities across Liberia.
            </p>
            
            <h5 class="fw-bold mt-4"><i class="fa-solid fa-quote-left me-2"></i> Testimonial</h5>
            <blockquote class="blockquote p-3 bg-light rounded">
                <p class="mb-0 fst-italic">“Rev. Marshall’s vision has inspired a generation of students to dream big and serve others.”</p>
                <footer class="blockquote-footer mt-2">Alumnus, Class of 2018</footer>
            </blockquote>
            <a href="/the_founder" class="btn btn-primary btn-sm mb-3">
                <i class="fa-solid fa-book-open me-2"></i> Read Full Profile
            </a>
        </aside>
        
      <!-- Quick Facts Card -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
          <h5 class="mb-0 text-primary">At a Glance</h5>
        </div>
        <div class="card-body">
          <div class="school-fact mb-3">
            <i class="bi bi-people text-primary me-2"></i>
            <strong>First Graduating Class:</strong> 2003 - 36 students
          </div>
          <div class="school-fact mb-3">
            <i class="bi bi-building text-primary me-2"></i>
            <strong>Campus Size:</strong> 1.1 acre secured property
          </div>
          <div class="school-fact mb-3">
            <i class="bi bi-laptop text-primary me-2"></i>
            <strong>Technology:</strong> 54-computer lab
          </div>
          <div class="school-fact mb-3">
            <i class="bi bi-award text-primary me-2"></i>
            <strong>Alumni:</strong> Doctors, lawyers, engineers, and leaders
          </div>
        </div>
      </div>

      <!-- Photo Gallery Card -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
          <h5 class="mb-0 text-primary">School Life</h5>
        </div>
        <div class="card-body p-0">
          <div class="row g-0" style="overflow: hidden;">
            <?php if (!empty($gallery_images) && is_array($gallery_images)): ?>
              <?php foreach ($gallery_images as $image): ?>
                <div class="col-6" style="padding: 0;">
                  <div style="width: 100%; height: 200px; overflow: hidden;">
                    <img src="/Uploads/gallery/<?= esc($image['galImgPic']) ?>" 
                         class="w-100 h-100" 
                         style="object-fit: cover;"
                         alt="<?= esc($image['galImgPic'] ?? 'Gallery Image') ?>">
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="col-12 text-center p-3">
                <p class="text-muted">No images available</p>
              </div>
            <?php endif; ?>
          </div>
          <div class="text-center p-3">
            <a href="/gallery" class="btn btn-sm btn-primary">View Gallery</a>
          </div>
        </div>
      </div>

     

    </div>
  </div>
</div>

<?=$this->endSection()?>