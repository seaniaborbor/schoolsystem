<?php $this->extend('public/partials/layout') ?>

<?= $this->section('main') ?>

<!-- Hero Section -->
<section class="py-5" 
style="background: linear-gradient(rgba(42, 75, 124, 0.6), rgba(42, 75, 124, 0.6)), url('<?=base_url('/public_assets/img/program-business.jpg')?>') no-repeat center center/cover;">
    <div class="hero-content container text-center">
        <h1 class="hero-title text-white">Admission to Christiana Bedell Preparatory School</h1>
        <p class="hero-subtitle text-white" style="max-width: 700px; margin: 0 auto;">
            Begin your child's educational journey with us. We welcome students from pre-school to 9th grade into our unique blend of academic and vocational programs.
        </p>
        <a href="about" class="btn btn-primary btn-lg px-4 me-2">Our History</a>
        <a href="/" class="btn btn-outline-light rounded-pill btn-lg px-4">Our Programs</a>
    </div>
</section>

<!-- Admission Content with Sidebar -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <!-- Main Admission Info -->
            <div class="col-md-8">
                <div class="welcome-message mb-4">
                    <h3>Welcome to Academic Year 2025-2026</h3>
                    <p>
                        We extend to you and your family greetings and best wishes as we enter academic 2025-2026. This is another decisive year in our history when it comes to education. We hope as you join us, you do so in the spirit of unity, love and desire to produce the kind of human resources which will better help our society for tomorrow.
                    </p>
                </div>
                
                <div class="accordion" id="admissionAccordion">

                    <!-- Registration Info -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="registrationHeader">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#registrationInfo" aria-expanded="true">
                                Registration Information
                            </button>
                        </h2>
                        <div id="registrationInfo" class="accordion-collapse collapse show" data-bs-parent="#admissionAccordion">
                            <div class="accordion-body">
                                <h5>For Returning Students</h5>
                                <ul>
                                    <li>Registration begins Monday July 14, 2025 and ends August 15, 2025</li>
                                    <li>No spaces will be held for returning students after August 15</li>
                                    <li>Late registration fee: 1,500.00 Liberian Dollars</li>
                                </ul>
                                
                                <h5 class="mt-3">For New Students</h5>
                                <ul>
                                    <li>Registration begins Monday August 18, 2025 and ends Friday August 29, 2025</li>
                                    <li>Orientation for all students: Monday September 1, 2025 @ 7:45AM</li>
                                    <li>Classes begin: Tuesday September 2, 2025 @ 7:45AM</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Vocational Program -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="vocationalHeader">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#vocationalInfo">
                                Vocational Studies Program
                            </button>
                        </h2>
                        <div id="vocationalInfo" class="accordion-collapse collapse" data-bs-parent="#admissionAccordion">
                            <div class="accordion-body">
                                <p><strong>Important Notice:</strong> Vocational studies are compulsory for all students from grade four to nine.</p>
                                <ul>
                                    <li>Vocational fee: US$40.00 per semester (must be paid before registration)</li>
                                    <li>Available vocational studies:
                                        <ul>
                                            <li>Computer Technology</li>
                                            <li>Auto Mechanics</li>
                                            <li>Drafting</li>
                                            <li>Events Decoration</li>
                                            <li>Electricity</li>
                                            <li>Catering</li>
                                            <li>Tailoring</li>
                                            <li>Cosmetology (new addition)</li>
                                        </ul>
                                    </li>
                                </ul>
                                <p>Students wishing to attend Christiana Bedell Preparatory School must participate in our vocational classes.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="paymentHeader">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#paymentInfo">
                                Payment Information
                            </button>
                        </h2>
                        <div id="paymentInfo" class="accordion-collapse collapse" data-bs-parent="#admissionAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>All payments must be made at the bank using customized bank slips issued by the registrar's office</li>
                                    <li>The school will not accept any bank slip not customized by the school</li>
                                    <li>Tuition is paid in two installments per semester:
                                        <ul>
                                            <li>1st Semester: 50% + 50%</li>
                                            <li>2nd Semester: 50% + 50%</li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- School Policies -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="policiesHeader">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#policiesInfo">
                                School Policies & Regulations
                            </button>
                        </h2>
                        <div id="policiesInfo" class="accordion-collapse collapse" data-bs-parent="#admissionAccordion">
                            <div class="accordion-body">
                                <h5>Attendance & Punctuality</h5>
                                <ul>
                                    <li>School starts at 7:45AM daily - gates close at 8:00AM</li>
                                    <li>Students absent for 3+ days without excuse will be sent home</li>
                                    <li>Parents must notify school when child is ill</li>
                                </ul>
                                
                                <h5 class="mt-3">Campus Rules</h5>
                                <ul>
                                    <li>No student may leave campus without administrative approval</li>
                                    <li>Cell phones are prohibited - confiscated phones kept until year end</li>
                                    <li>Birthday celebrations only for students with good academic standing (1 week notice required)</li>
                                </ul>
                                
                                <h5 class="mt-3">Parent Responsibilities</h5>
                                <ul>
                                    <li>Ensure children come to school clean/tidy with all requirements</li>
                                    <li>Prepare lunch for children to bring - no lunch deliveries during class</li>
                                    <li>Monitor homework assigned every Friday</li>
                                    <li>No gifts/money to teachers - violation may result in expulsion</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Grading System -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="gradingHeader">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#gradingInfo">
                                Grading System
                            </button>
                        </h2>
                        <div id="gradingInfo" class="accordion-collapse collapse" data-bs-parent="#admissionAccordion">
                            <div class="accordion-body">
                                <h5>Nursery & Pre-first</h5>
                                <ul>
                                    <li>E - Excellent</li>
                                    <li>VG - Very Good</li>
                                    <li>S - Satisfactory</li>
                                    <li>N - Not Satisfactory</li>
                                </ul>
                                
                                <h5 class="mt-3">1st-9th Grade</h5>
                                <ul>
                                    <li>E = Excellent (95-100)</li>
                                    <li>VG = Very Good (87-94)</li>
                                    <li>G = Good (75-86)</li>
                                    <li>Fail = F (74 and below)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div> <!-- /accordion -->
                
                <div class="mt-4">
                    <h4>Technology Updates for 2025-2026</h4>
                    <ul>
                        <li>New digital grade distribution system</li>
                        <li>School-wide CCTV monitoring system</li>
                        <li>Digitized attendance tracking for parent monitoring</li>
                    </ul>
                </div>
            </div> <!-- /col -->

             <!-- Sidebar -->
            <div class="col-md-4 mb-4" id="sidebar">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="mb-3">Key Admission Information</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">📅 School Hours: 7:45am - [closing time], Mon-Fri</li>
                            <li class="list-group-item">🏫 Grades Offered: Pre-school to 9th Grade</li>
                            <li class="list-group-item">🎓 Vocational: Compulsory from 4th grade</li>
                            <li class="list-group-item">📚 Orientation: Sept 1, 2025 @ 7:45AM</li>
                            <li class="list-group-item">🏁 Classes Begin: Sept 2, 2025 @ 7:45AM</li>
                        </ul>
                        <div class="mt-4">
                            <h5>Important Policies</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">📱 No cell phones allowed</li>
                                <li class="list-group-item">🏡 No leaving campus without permission</li>
                                <li class="list-group-item">🍱 Bring lunch - no deliveries during class</li>
                                <li class="list-group-item">🎂 Birthday celebrations require approval</li>
                            </ul>
                        </div>
                        <div class="mt-4 text-center">
                            <a href="#" class="btn btn-primary w-100">
                                <i class="bi bi-file-earmark-arrow-down"></i> Contact Registrar
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- /row -->
    </div> <!-- /container -->
</section>

<?= $this->endSection() ?>