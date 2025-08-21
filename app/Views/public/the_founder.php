<?php $this->extend('public/partials/layout') ?>

<?=$this->section('main')?>

<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(rgba(42, 75, 124, 0.85), rgba(26, 54, 95, 0.6)), url('<?=base_url('public_assets/img/founder-bg.jpg')?>') no-repeat center center/cover;">
    <div class="container text-center text-white">
        <h1 class="display-4 fw-bold text-white mb-3">
            <i class="fa-solid fa-school me-2"></i> Our Story & Mission
        </h1>
        <p class="lead mb-4" style="max-width: 850px; margin: 0 auto;">
            Founded by <strong>Rev. Comfort Bedell Marshall</strong>, Christiana Bedell Preparatory School combines academic excellence with vocational training to shape Liberia’s future leaders.
        </p>
        <a href="/gallery" class="btn btn-outline-light rounded-pill btn-lg px-4">
            <i class="fa-solid fa-images me-2"></i> Explore CBPS in Pictures
        </a>
    </div>
</section>

<!-- Main Content -->
<div class="container my-5">
    <div class="row g-4">
        <!-- Founder Biography Section -->
        <div class="col-lg-8">
            <article>
                <h2 class="fw-bold text-primary mb-4">
                    <i class="fa-solid fa-user-graduate me-2"></i> About Our Founder: Rev. Comfort Bedell Marshall
                </h2>

                <div class="mb-4">
                    <img src="/uploads/imgs/bedell.png" alt="Rev. Comfort Bedell Marshall, Founder of Christiana Bedell Preparatory School" class="img-fluid rounded shadow">
                    <p class="text-muted mt-2"><small>Rev. Comfort Bedell Marshall, visionary educator and founder</small></p>
                </div>

                <p class="lead">
                    Reverend Comfort Bedell Marshall is a <strong>Liberian educator, community leader, and pastor</strong> whose lifelong dedication to education and service has transformed countless lives.
                </p>

                <h4 class="fw-bold text-secondary mt-4"><i class="fa-solid fa-book me-2"></i> Educational Journey</h4>
                <p>
                    Rev. Marshall’s academic path began at <strong>Monrovia Demonstration Elementary School</strong>, followed by <strong>B.W. Harris Episcopal High School</strong> and the <strong>College of West Africa</strong>. She studied <em>Secretarial Science</em> at the Lincoln Institute and later pursued higher education at the <strong>University of Liberia</strong>.
                </p>

                <h4 class="fw-bold text-secondary mt-4"><i class="fa-solid fa-chalkboard-teacher me-2"></i> Teaching and Leadership</h4>
                <p>
                    With decades of experience, Rev. Marshall served as a teacher and supervisor at institutions like the <strong>United Methodist School</strong>, <strong>School of Prime System</strong>, and <strong>Monrovia Consolidated School System</strong>. Her training in early childhood education at the <strong>American Cooperative School</strong> shaped her approach to nurturing young minds.
                </p>

                <h4 class="fw-bold text-secondary mt-4"><i class="fa-solid fa-graduation-cap me-2"></i> Academic Achievements</h4>
                <p>
                    She earned two <strong>Bachelor’s degrees with honors</strong> from the United Methodist University in <em>Theology (B.Th)</em> and <em>Religious Education (BRE)</em>. Additionally, she studied <strong>Conflict Resolution</strong> at the University of Liberia’s Kofi Annan Graduate School, enhancing her ability to foster peace.
                </p>

                <h4 class="fw-bold text-secondary mt-4"><i class="fa-solid fa-users me-2"></i> Community Impact</h4>
                <ul class="list-unstyled">
                    <li><i class="fa-solid fa-check-circle me-2 text-primary"></i> President, <strong>Liberia Marketing Association</strong></li>
                    <li><i class="fa-solid fa-check-circle me-2 text-primary"></i> President, <strong>Young Women’s Christian Association (YWCA)</strong></li>
                    <li><i class="fa-solid fa-check-circle me-2 text-primary"></i> Chairperson, <strong>Forum for African Women Educationalists (FAWE) Liberia</strong></li>
                    <li><i class="fa-solid fa-check-circle me-2 text-primary"></i> Chairperson, <strong>Liberia National Red Cross (Montserrado)</strong></li>
                    <li><i class="fa-solid fa-check-circle me-2 text-primary"></i> Deputy Managing Director, <strong>National Housing Authority</strong></li>
                </ul>

                <blockquote class="blockquote bg-light p-4 rounded shadow-sm mt-4">
                    <p class="mb-0 fst-italic">“Education shapes not just minds but souls, building character and hope for a brighter future.”</p>
                    <footer class="blockquote-footer mt-2">Rev. Comfort Bedell Marshall</footer>
                </blockquote>

                <h4 class="fw-bold text-secondary mt-4"><i class="fa-solid fa-star me-2"></i> A Lasting Legacy</h4>
                <p>
                    As the founder of <strong>Christiana Bedell Preparatory School</strong>, Rev. Marshall has created a legacy of excellence. Her role as Assistant Pastor at <strong>New Georgia Baptist Church</strong> further amplifies her commitment to spiritual and community growth.
                </p>

                <!-- Mission Statement -->
                <h4 class="fw-bold text-secondary mt-5"><i class="fa-solid fa-bullseye me-2"></i> Our Mission</h4>
                <p>
                    At Christiana Bedell Preparatory School, we strive to provide a holistic education that fosters intellectual, spiritual, and emotional growth, preparing students to lead and serve their communities with confidence and compassion.
                </p>

                <!-- Call to Action -->
                <div class="mt-5 text-center">
                    <a href="/admission" class="btn btn-primary btn-lg rounded-pill">
                        <i class="fa-solid fa-user-plus me-2"></i> Join Our Community
                    </a>
                </div>
            </article>
        </div>

        <!-- Sidebar Section -->
        <div class="col-lg-4">
            <aside class="single_sidebar_widget popular_post_widget">
                <h3 class="widget_title"><i class="fa-solid fa-info-circle me-2"></i> Discover CBPS</h3>
                <div class="accordion" id="cbpsAccordion">
                    <!-- Item 1: Uniform -->
                    <div class="card">
                        <div class="card-header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <i class="fa-solid fa-tshirt me-2"></i> The Uniform
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#cbpsAccordion">
                            <div class="card-body">
                                Boys wear pilot-inspired uniforms ✈️, symbolizing limitless potential. Girls don sailor uniforms ⛵, reflecting their ability to navigate life’s challenges with grace.
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Tarantula -->
                    <div class="card">
                        <div class="card-header" id="headingTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-decoration-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    <i class="fa-solid fa-spider me-2"></i> Tarantula
                                </button>
                            </h5>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-bs-parent="#cbpsAccordion">
                            <div class="card-body">
                                <img src="/uploads/imgs/icon1.webp" alt="Tarantula, mascot of Christiana Bedell Preparatory School sports team" class="img-fluid mb-3 img-thumbnail">
                                Our sports team, the Tarantulas 🕷️, embodies calm precision and fierce determination on the field.
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: Philosophy -->
                    <div class="card">
                        <div class="card-header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-decoration-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    <i class="fa-solid fa-lightbulb me-2"></i> The Philosophy
                                </button>
                            </h5>
                        </div>
                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-bs-parent="#cbpsAccordion">
                            <div class="card-body">
                                We are committed to nurturing children with care, fostering strong character, good habits, and individuality.
                            </div>
                        </div>
                    </div>

                    <!-- Item 4: Motto -->
                    <div class="card">
                        <div class="card-header" id="headingFour">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-decoration-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    <i class="fa-solid fa-quote-left me-2"></i> Motto
                                </button>
                            </h5>
                        </div>
                        <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-bs-parent="#cbpsAccordion">
                            <div class="card-body">
                                “Protect Your Future Through Quality Education.”
                            </div>
                        </div>
                    </div>

                    <!-- Item 5: Logo -->
                    <div class="card">
                        <div class="card-header" id="headingFive">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-decoration-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    <i class="fa-solid fa-shield-alt me-2"></i> Logo
                                </button>
                            </h5>
                        </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-bs-parent="#cbpsAccordion">
                            <div class="card-body">
                                <img src="/public_assets/img/logo.png" alt="Christiana Bedell Preparatory School logo" class="img-fluid mb-3 img-thumbnail">
                                Our logo blends symbols of light ☀️, wisdom 🕊️, growth 🌳, and equality 👦👧, reflecting our commitment to education for all.
                            </div>
                        </div>
                    </div>

                    <!-- Item 6: Vision -->
                    <div class="card">
                        <div class="card-header" id="headingSix">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-decoration-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                    <i class="fa-solid fa-eye me-2"></i> The Vision
                                </button>
                            </h5>
                        </div>
                        <div id="collapseSix" class="collapse" aria-labelledby="headingSix" data-bs-parent="#cbpsAccordion">
                            <div class="card-body">
                                To nurture children spiritually, intellectually, physically, socially, and emotionally in a supportive environment that fosters self-confidence and love for others.
                            </div>
                        </div>
                    </div>

                    <!-- Item 7: Flag -->
                    <div class="card">
                        <div class="card-header" id="headingSeven">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-decoration-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    <i class="fa-solid fa-flag me-2"></i> The Flag
                                </button>
                            </h5>
                        </div>
                        <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven" data-bs-parent="#cbpsAccordion">
                            <div class="card-body">
                                <img src="/uploads/imgs/icon2.png" alt="Christiana Bedell Preparatory School flag" class="img-fluid mb-3 img-thumbnail">
                                Our flag symbolizes Liberia’s struggle, peace, and hope for the future, with the school logo at its center representing light and education.
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

                    <!-- Tribute Section -->
            <aside class="single_sidebar_widget popular_post_widget mt-4">
                <h3 class="widget_title"><i class="fa-solid fa-heart me-2"></i> In Loving Memory of Madia Fermah Herring</h3>
                <img src="/Uploads/imgs/mardia.jpg" alt="Madia Fermah Herring, cherished educator and leader" class="img-fluid mb-3 rounded shadow">
                <p class="lead">
                    Madia Fermah Herring, a beacon of dedication, poured her heart into uplifting others until her passing last year. Her tireless work lives on in the lives she touched.
                </p>
                <h5 class="fw-bold mt-4"><i class="fa-solid fa-quote-left me-2"></i> A Lasting Legacy</h5>
                <blockquote class="blockquote p-3 bg-light rounded">
                    <p class="mb-0 fst-italic">“Madia’s light guided us through; her spirit forever inspires.”</p>
                    <footer class="blockquote-footer mt-2">Colleague, 2024</footer>
                </blockquote>
            </aside>
        </div>
    </div>
</div>

<?=$this->endSection()?>