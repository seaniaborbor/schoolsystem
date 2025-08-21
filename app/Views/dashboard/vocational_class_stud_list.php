<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="container-fluid h-100 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold text-primary">
            Academic <?= esc($academicYearId['academicYear']) ?> - <?= esc($courseDetails['courseTitle']) ?> Student List
        </h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#coursePreviewModal">
            <i class="fas fa-eye me-1"></i> Preview Course
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-primary"><i class="fas fa-layer-group fa-2x"></i></div>
                    <div>
                        <h6 class="mb-1 text-muted">Category</h6>
                        <span class="fw-bold text-dark"><?= esc($courseDetails['courseCategory']) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-success"><i class="fas fa-calendar-alt fa-2x"></i></div>
                    <div>
                        <h6 class="mb-1 text-muted">Academic Year</h6>
                        <span class="fw-bold text-dark"><?= esc($academicYearId['academicYear']) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-info"><i class="fas fa-clock fa-2x"></i></div>
                    <div>
                        <h6 class="mb-1 text-muted">Created At</h6>
                        <span class="fw-bold text-dark"><?= esc($courseDetails['courseCreatedAt']) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-warning"><i class="fas fa-users fa-2x"></i></div>
                    <div>
                        <h6 class="mb-1 text-muted">Enrolled Students</h6>
                        <span class="fw-bold text-dark"><?= count($students) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Student List Table -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-light border-bottom">
            <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i> Enrolled Students</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <?php if (!empty($students)): ?>
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Profile</th>
                                <th scope="col">Name</th>
                                <th scope="col">Gender</th>
                                <th scope="col">DOB</th>
                                <th scope="col">Class</th>
                                <th scope="col">Enrollment Category</th>
                                <th scope="col">Status</th>
                                <th scope="col">Parent/Guardian</th>
                                <th scope="col">Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $index => $student): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <?php if (!empty($student['studentProfilePic'])): ?>
                                            <img src="<?= base_url('public_assets/img/students/profiles/' . $student['studentProfilePic']) ?>" 
                                                 alt="Profile" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                        <?php else: ?>
                                            <i class="fas fa-user-circle fa-2x text-muted"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($student['studentName']) ?></td>
                                    <td><?= esc($student['studentGender']) ?></td>
                                    <td><?= esc($student['studentDob']) ?></td>
                                    <td><?= esc($student['className']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= esc($student['studEnrolCategory']) ?></span></td>
                                    <td>
                                        <?php if ($student['studentEnrollentStatus'] === 'Approved'): ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?= esc($student['studentEnrollentStatus']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($student['studParentGuardName']) ?></td>
                                    <td><?= esc($student['studParentGuardPhone']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted mb-0">No students enrolled in this course yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Course Preview Modal -->
<div class="modal fade" id="coursePreviewModal" tabindex="-1" aria-labelledby="coursePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold text-white" id="coursePreviewModalLabel">
                    <?= esc($courseDetails['courseTitle']) ?> - Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?php if (!empty($courseDetails['courseImage'])): ?>
                    <div class="text-center mb-4 w-100">
                        <img src="<?= base_url('public_assets/img/cource/' . $courseDetails['courseImage']) ?>" 
                             class="img-fluid  w-100 rounded shadow-sm" 
                             alt="Course Image " >
                    </div>
                <?php endif; ?>
                <div class="mb-4">
                    <h6 class="fw-bold">Course Information</h6>
                    <p class="mb-1"><strong>Category:</strong> <?= esc($courseDetails['courseCategory']) ?></p>
                    <p class="mb-1"><strong>Academic Year:</strong> <?= esc($academicYearId['academicYear']) ?></p>
                    <p class="mb-1"><strong>Created At:</strong> <?= esc($courseDetails['courseCreatedAt']) ?></p>
                </div>
                <hr>
                <div>
                    <h6 class="fw-bold">About this Course</h6>
                    <p class="text-muted"><?= $courseDetails['aboutCourse'] ?></p>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>