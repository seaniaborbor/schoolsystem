<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="container-fluid py-5 h-100">
    <div class="row g-4">
        <!-- Course List -->
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3 px-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary text-white rounded-circle me-3 p-2">
                            <i class="fas fa-book-open fa-lg"></i>
                        </div>
                        <h4 class="text-primary mb-0 fw-semibold">Vocational Courses</h4>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                            <i class="fas fa-plus me-2"></i>Create Course
                        </button>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <?php if (isset($aall_courses) && !empty($aall_courses)) : ?>
                            <?php foreach ($aall_courses as $index => $course): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="card shadow-sm h-100 border-0 rounded-3 transition-all hover-shadow">
                                        <!-- Card Image -->
                                        <div class="position-relative">
                                            <img src="<?= base_url('public_assets/img/cource/' . esc($course['courseImage'])) ?>" 
                                                 class="card-img-top rounded-top-3" 
                                                 style="height: 200px; object-fit: cover;" 
                                                 alt="<?= esc($course['courseTitle']) ?>">
                                        </div>
                                        
                                        <div class="card-body d-flex flex-column p-4">
                                            <!-- Course Title -->
                                            <h5 class="card-title text-dark fw-semibold mb-2 line-clamp-2" title="<?= esc($course['courseTitle']) ?>">
                                                <?= esc($course['courseTitle']) ?>
                                            </h5>
                                            
                                            <!-- Course Metadata -->
                                            <div class="d-flex flex-wrap gap-2 mb-3">
                                                <span class="badge bg-secondary rounded-pill">
                                                    <i class="fas fa-tag me-1"></i><?= esc($course['courseCategory']) ?>
                                                </span>
                                                <span class="badge bg-light text-dark rounded-pill">
                                                    <i class="fas fa-users me-1"></i><?= esc($course['total_students']) ?> Students
                                                </span>
                                            </div>
                                            
                                            <!-- Posted Date -->
                                            <p class="card-text mt-auto mb-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-alt me-1"></i>
                                                    Posted on <?= date('M d, Y', strtotime($course['courseCreatedAt'])) ?>
                                                </small>
                                            </p>

                                            <p class="card-text mt-auto mb-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-book me-1"></i>
                                                    Posted on <?= substr(strip_tags($course['aboutCourse']),0,200) ?>
                                                </small>
                                            </p>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="card-footer bg-white border-top-0 pt-0 pb-3 px-4">
                                            <div class="d-flex">
                                                <a href="<?= base_url('/dashboard/edit/courses/' . esc($course['courseId'])) ?>" 
                                                class="btn btn-sm btn-primary rounded-0" 
                                                title="Edit Course">
                                                    <i class="fas fa-edit me-2"></i>Edit
                                                </a>
                                                <!-- Button with dropdown to choose the academic years -->
                                                <div class="dropdown">
                                                    <button class="btn btn-sm rounded-0 btn-info dropdown-toggle" 
                                                            type="button" 
                                                            id="academicYearDropdown" 
                                                            data-bs-toggle="dropdown" 
                                                            aria-expanded="false">
                                                        <i class="fas fa-calendar-alt me-2"></i>Academic Year
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="academicYearDropdown">
                                                        <?php if(isset($currentAcademicYear) && !empty($currentAcademicYear)): ?>
                                                            <?php foreach ($currentAcademicYear as $year):?>
                                                                <li><a class="dropdown-item" href="/dashboard/vocational_class_stud_list/<?=$year['academicYearId']?>/<?=$course['courseId']?>"><?=$year['academicYear']?></a></li>;
                                                            <?php endforeach;?>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="fas fa-book-open text-muted" style="font-size: 3rem;"></i>
                                    <h5 class="text-muted mt-3 mb-2">No Courses Available</h5>
                                    <p class="text-muted mb-3">Start by creating a new course.</p>
                                    <a href="<?= base_url('dashboard/courses/new') ?>" class="btn btn-primary rounded-pill px-4">
                                        <i class="fas fa-plus me-2"></i>Create New Course
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-sm rounded-3">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white" id="addCourseModalLabel"><i class="fas fa-plus me-2"></i>Create New Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?php include("partials/forms/add_course_post.php") ?>
            </div>
        </div>
    </div>
</div>

<style>
.transition-all {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?= $this->endSection() ?>