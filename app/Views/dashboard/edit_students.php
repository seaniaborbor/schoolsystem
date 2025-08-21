<?php $this->extend('dashboard/partials/layout') ?>
<?= $this->section('main') ?>

<div class="container-fluid mt-4">
    <div class="row g-4">

        <!-- Profile Column -->
        <div class="col-lg-8">
            <!-- Student Profile -->
            <div class="card shadow-sm border-0">
                <div class="card-header ">
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <h5 class=" mb-0 fw-bold">
                            <i class="bi bi-person-circle me-2"></i> <?= esc($student['studentName']) ?>'s Profile
                        </h5>
                        <div class="dropdown">
                            <button class="btn btn-primary shadow-lg btn-sm " 
                                    type="button" 
                                    id="studentActionsDropdown" 
                                    data-bs-toggle="dropdown" 
                                    aria-expanded="false">
                                <i class="bi bi-list me-1"></i> Actions
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="studentActionsDropdown">
                                <div class="list-group list-group-flush">
                                   <!-- Back to Class -->
                                    <a href="/dashboard/classes/<?= esc($student['studClass']) ?>/<?= esc($student['studAcademicYear']) ?>"
                                       class="list-group-item list-group-item-action d-flex align-items-center">
                                        <i class="bi bi-arrow-left-circle text-danger me-2"></i> Back to Class
                                    </a>
                                    <!-- Log Payment -->
                                    <a href="#"
                                       class="list-group-item list-group-item-action d-flex align-items-center"
                                       data-bs-toggle="modal" 
                                       data-bs-target="#createPaymentModal">
                                        <i class="fa fa-dollar text-success me-2"></i> Log Payment
                                    </a>
                                    <!-- Add to Portfolio -->
                                    <a href="#"
                                       class="list-group-item list-group-item-action d-flex align-items-center"
                                       data-bs-toggle="modal" 
                                       data-bs-target="#createStudentFolderModal">
                                        <i class="bi bi-folder-plus text-primary me-2"></i> Add to Portfolio
                                    </a>
                                    <!-- Download Profile -->
                                    <a href="<?= base_url('public_assets/img/students/documents/' . esc($student['studentApplicationFile'])) ?>"
                                       class="list-group-item list-group-item-action d-flex align-items-center view-document"
                                       data-bs-toggle="modal" 
                                       data-bs-target="#documentModal">
                                        <i class="bi bi-download text-warning me-2"></i> Download Profile
                                    </a>
                                    
                                     <!-- Promotion -->
                                    <a href="#"
                                       class="list-group-item list-group-item-action d-flex align-items-center"
                                       data-bs-toggle="modal" 
                                       data-bs-target="#promotionModal">
                                        <i class="bi bi-arrow-up-circle text-info me-2"></i> Promote Student
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row align-items-center text-center text-md-start">
                        <div class="col-md-3 mb-3">
                            <img src="<?= base_url('public_assets/img/students/profiles/' . esc($student['studentProfilePic'])) ?>"
                                 alt="Profile Photo"
                                 class="img-fluid w-100 rounded"
                                 style="object-fit: cover; max-height: 200px;">
                            <span class="badge bg-light text-dark mt-2">
                                <i class="bi bi-person-check-fill me-1"></i>
                                <?= esc($student['studEnrolCategory'] ?? 'N/A') ?> Student
                            </span>
                            <span class="badge bg-light text-dark mt-2">
                                <i class="bi bi-person-check-fill me-1"></i>
                                <?= esc($student['studentEnrollentStatus'] ?? 'N/A') ?>
                            </span>
                        </div>

                        <div class="col-md-9">
                            <div class="row g-4">
                                <!-- Academic Info -->
                                <div class="col-md-4">
                                    <div class="shadow-sm rounded p-3 h-100">
                                        <h6 class="text-secondary fw-bold mb-3">
                                            <i class="bi bi-mortarboard-fill me-2"></i>Academic Information
                                        </h6>
                                        <ul class="list-unstyled small">
                                            <li><i class="bi bi-building me-2 text-muted"></i><strong>Class:</strong> <?= esc($student['className'] ?? 'N/A') ?></li>
                                            <li><i class="bi bi-calendar-check me-2 text-muted"></i><strong>Academic Year:</strong> <?= esc($student['academicYear'] ?? 'N/A') ?></li>
                                            <li><i class="bi bi-award me-2 text-muted"></i><strong>Activity:</strong> <?= esc($student['studActivityChoice'] ?? 'None') ?></li>
                                            <li><i class="bi bi-gender-ambiguous me-2 text-muted"></i><strong>Gender:</strong> <?= esc($student['studentGender'] ?? 'N/A') ?></li>
                                            <li><i class="bi bi-calendar-event me-2 text-muted"></i><strong>Date of Birth:</strong> <?= esc($student['studentDob'] ?? 'N/A') ?></li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Guardian Info -->
                                <div class="col-md-4">
                                    <div class="rounded shadow-sm p-3 h-100">
                                        <h6 class="text-secondary fw-bold mb-3">
                                            <i class="bi bi-person-lines-fill me-2"></i>Guardian Information
                                        </h6>
                                        <ul class="list-unstyled small">
                                            <li><i class="bi bi-person-fill me-2 text-muted"></i><strong>Name:</strong> <?= esc($student['studParentGuardName'] ?? 'N/A') ?></li>
                                            <li><i class="bi bi-telephone me-2 text-muted"></i><strong>Phone:</strong> <?= esc($student['studParentGuardPhone'] ?? 'N/A') ?></li>
                                            <li><i class="bi bi-envelope me-2 text-muted"></i><strong>Email:</strong> <?= esc($student['studParentGuardEmail'] ?? 'N/A') ?></li>
                                            <li><i class="bi bi-house-door me-2 text-muted"></i><strong>Address:</strong> <?= esc($student['studCurrentAddress'] ?? 'N/A') ?></li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Origin Info -->
                                <div class="col-md-4">
                                    <div class="shadow-sm p-3 h-100">
                                        <h6 class="text-secondary fw-bold mb-3">
                                            <i class="bi bi-geo-alt-fill me-2"></i>Origin & Background
                                        </h6>
                                        <ul class="list-unstyled small">
                                            <li><i class="bi bi-flag me-2 text-muted"></i><strong>Nationality:</strong> <?= esc($student['studNationality'] ?? 'N/A') ?></li>
                                            <li><i class="bi bi-geo me-2 text-muted"></i><strong>County:</strong> <?= esc($student['studCountyOfOrign'] ?? 'N/A') ?></li>
                                            <li><i class="bi bi-people me-2 text-muted"></i><strong>Tribe:</strong> <?= esc($student['studTribe'] ?? 'N/A') ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Log -->
            <div class="card mt-4 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0 "><i class="fa fa-dollar me-2 "></i>Financial Payment Log</h6>
                </div>
                <div class="card-body">
                    <div class="alert  shadow-sm alert-dismissible fade show" role="alert">
                        <small class="text-secondary">
                            <i class="bi bi-info-circle me-2 text-danger"></i> 
                            Payments can be recorded in either USD or LRD. The system automatically tracks both currencies.
                        </small>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <ul class="nav nav-tabs" id="paymentTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="log-tab" data-bs-toggle="tab" data-bs-target="#log" type="button" role="tab">
                                <i class="bi bi-journal-text me-1"></i> Payment Log
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="summary-tab" data-bs-toggle="tab" data-bs-target="#summary" type="button" role="tab">
                                <i class="bi bi-bar-chart-line me-1"></i> Summary
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-3">
                        <!-- Log Tab -->
                        <div class="tab-pane fade show active" id="log" role="tabpanel">
                            <?php include("partials/tables/a_student_payment_log_table.php"); ?>
                        </div>

                        <!-- Summary Tab -->
                        <div class="tab-pane fade" id="summary" role="tabpanel">
                            <?php include("partials/tables/a_student_payment_summary_log.php"); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Student Portfolio -->
        <div class="col-lg-4">
            <div class="card border">
                <div class="card-header ">
                    <h6 class=" mb-0"><i class="bi bi-folder2-open me-2"></i>Student Portfolio</h6>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="portfolioTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes" type="button" role="tab">
                                <i class="bi bi-files me-1"></i> Comments & Files
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="edit-tab" data-bs-toggle="tab" data-bs-target="#edit" type="button" role="tab">
                                <i class="bi bi-pencil-square me-1"></i> Edit Enrollment
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-3">
                        <!-- Notes/Files Tab -->
                        <div class="tab-pane fade show active" id="notes" role="tabpanel">
                            <div class="timeline">
                                <?php if (!empty($notesOrFiles)): ?>
                                    <?php foreach ($notesOrFiles as $index => $note): ?>
                                        <?php
                                        $collapseId = 'collapseNote' . $index;
                                        $createdDate = date('M d, Y H:i', strtotime($note['fileCreatedAt']));
                                        ?>
                                        <div class="mb-3 border-start border-2 ps-3 position-relative">
                                            <span class="position-absolute top-0 start-0 translate-middle bg-primary rounded-circle p-1" style="width: 10px; height: 10px;"></span>
                                            <h6 class="mb-1 text-primary">
                                                <a class="text-decoration-none text-secondary" data-bs-toggle="collapse" href="#<?= $collapseId ?>" role="button">
                                                    <?= $createdDate ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted">By: <?= esc($note['fullName']) ?></small>
                                            <div class="collapse mt-2" id="<?= $collapseId ?>">
                                                <div class="card card-body small">
                                                    <?= $note['fileContent'] ?>
                                                </div>
                                            </div>
                                            <hr>

                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="alert alert-warning"><i class="bi bi-exclamation-circle me-2"></i>No files or notes found.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Edit Enrollment Tab -->
                        <div class="tab-pane fade" id="edit" role="tabpanel">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="alert bg-light alert-dismissible fade show mb-4" role="alert">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <strong>Need to edit student enrollment data?</strong><hr>
                                                <div class="small">Update the information by clicking the edit button below.</div>
                                            </div>
                                        </div>
                                        <hr>
                                        <button type="button" class="btn btn-outline-primary shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#editStudentModal">
                                            <i class="bi bi-pencil-fill me-2"></i> Edit Student Info
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="alert bg-light shadow-sm alert-dismissible fade show mb-3" role="alert">
                                        <strong>Change enrollment status</strong><hr>
                                        <div class="small">Modify the student's status to pending, dropped, NTR, or approved.</div>
                                    </div>
                                    <div class="input-group">
                                        <button class="btn btn-outline-primary" type="button">Actions</button>
                                        <button class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split" 
                                                type="button" 
                                                data-bs-toggle="dropdown" 
                                                aria-expanded="false">
                                            <span class="visually-hidden">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><h6 class="dropdown-header">Change Status</h6></li>
                                            <li><a class="dropdown-item" href="<?= base_url('dashboard/students/approve/' . esc($student['studentId'])) ?>">Approve</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('dashboard/students/suspend/' . esc($student['studentId'])) ?>">Suspended</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('dashboard/students/reject/' . esc($student['studentId'])) ?>">Reject</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('dashboard/students/ntr/' . esc($student['studentId'])) ?>">NTR</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Document Modal -->
<div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-primary" id="documentModalLabel"><i class="bi bi-file-earmark-text me-2"></i>Enrollment Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="documentViewer">
                    <!-- Content will be loaded here dynamically -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="downloadLink" class="btn btn-info" download><i class="bi bi-download me-2"></i>Download</a>
            </div>
        </div>
    </div>
</div>

<!-- Promotion Modal -->
<div class="modal fade" id="promotionModal" tabindex="-1" aria-labelledby="promotionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white py-2">
                <h5 class="modal-title text-primary" id="promotionModalLabel"><i class="bi bi-arrow-up-circle me-2"></i>Promote Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/promotion/create" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="Average" class="form-label">Student's Yearly Average</label>
                        <input type="number" class="form-control" required name="studAvrge" id="Average" step="0.01" min="0" max="100">
                    </div>
                    <div class="mb-3">
                        <label for="promotionStatus" class="form-label">Promotion Status</label>
                        <select class="form-select" id="promotionStatus" name="studPromoStmt" required>
                            <option value="" selected disabled>-- Select Promotion Status --</option>
                            <option value="Promoted to next class">Promoted to Next Class</option>
                            <option value="Double Promoted">Double Promoted</option>
                            <option value="Graduated from high school">Graduated from High School</option>
                            <option value="Required to repeat current class">Repeat Current Class</option>
                            <option value="Promoted under condition(s)">Promoted Under Condition(s)</option>
                            <option value="Expelled">Expelled</option>
                            <option value="Dropped">Dropped</option>
                        </select>
                    </div>
                    <input type="hidden" name="studIdRefId" value="<?= esc($student['studentRefId']) ?>">
                    <input type="hidden" name="studAcadmcYr" value="<?= esc($student['academicYearId']) ?>">
                    <input type="hidden" name="promoStudClassId" value="<?= esc($student['studClass']) ?>">
                    <div class="mb-3">
                        <label for="conduct" class="form-label">Conduct</label>
                        <select class="form-select" id="conduct" name="studConduct" required>
                            <option value="" selected disabled>-- Select Conduct --</option>
                            <option value="Excellent">Excellent</option>
                            <option value="Very Good">Very Good</option>
                            <option value="Good">Good</option>
                            <option value="Fair">Fair</option>
                            <option value="Poor">Poor</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-0" data-bs-dismiss="modal"><i class="bi bi-x-circle me-2"></i>Cancel</button>
                    <button type="submit" class="btn btn-info btn-sm rounded-0"><i class="bi bi-save me-2"></i>Save Promotion</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Payment Modal -->
<div class="modal fade" id="createPaymentModal" tabindex="-1" aria-labelledby="createPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white py-2">
                <h5 class="modal-title text-primary" id="createPaymentModalLabel"><i class="bi bi-cash-coin me-2"></i>Log New Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/payments/store" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="paymentAmount" class="form-label">Payment Amount</label>
                        <input type="number" class="form-control" required name="pmtAmt" id="paymentAmount" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                        <label for="paymentReq" class="form-label">Pay requirements </label>
                        <select class="form-select" id="paymentReq" name="pmtReqId" required>
                            <option value="" selected disabled>-- select requirement --</option>
                            <?php if(isset($requirements) && !empty($requirements)) : ?>
                                <?php foreach($requirements as $requirement) : ?>
                                    <option value="<?= esc($requirement['reqId']) ?>"><?= esc($requirement['reqName']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <input type="hidden" name="pmtRecBy" value="<?=session()->get('userData')['id']?>">
                    
                    <input type="hidden" name="pmtStudId" value="<?= esc($studentId) ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-0" data-bs-dismiss="modal"><i class="bi bi-x-circle me-2"></i>Cancel</button>
                    <button type="submit" class="btn btn-info btn-sm rounded-0"><i class="bi bi-save me-2"></i>Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Student Folder Modal -->
<div class="modal fade" id="createStudentFolderModal" tabindex="-1" aria-labelledby="createStudentFolderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white py-2">
                <h5 class="modal-title text-primary" id="createStudentFolderModalLabel"><i class="bi bi-folder-plus me-2"></i>Add to Student Portfolio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/save_student_note" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="fileContent" class="form-label">Note or Comment</label>
                        <textarea class="form-control" required name="fileContent" id="content" rows="4"></textarea>
                    </div>
                    
                    <input type="hidden" name="fileStudId" value="<?= esc($student['studentId']) ?>">
                </div>
                <div class="btn-group p-3">
                    <button type="button" class="btn btn-secondary btn-sm rounded-0" data-bs-dismiss="modal"><i class="bi bi-x-circle me-2"></i>Cancel</button>
                    <button type="submit" class="btn btn-info btn-sm rounded-0" onclick="this.closest('form').submit();"><i class="bi bi-save me-2"></i>Save to Portfolio</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white py-2">
                <h5 class="modal-title text-primary" id="editStudentModalLabel"><i class="bi bi-pencil-fill me-2"></i>Edit Student Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/dashboard/students/update_stud/<?= esc($student['studentId']) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
    <input type="hidden" name="studentId" value="<?= esc($student['studentId']) ?>">
    <div class="row">
        <!-- Name -->
        <div class="col-md-12 mb-3">
            <label class="form-label fw-medium">Full Name</label>
            <input type="text" name="studentName" class="form-control <?= isset($errors['studentName']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studentName']) ?>">
            <div class="invalid-feedback"><?= $errors['studentName'] ?? '' ?></div>
        </div>

        <!-- Gender & DOB -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-medium">Gender</label>
            <select name="studentGender" class="form-select <?= isset($errors['studentGender']) ? 'is-invalid' : '' ?>">
                <option value="" disabled>Choose gender</option>
                <option value="Male" <?= $student['studentGender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $student['studentGender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $student['studentGender'] === 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
            <div class="invalid-feedback"><?= $errors['studentGender'] ?? '' ?></div>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-medium">Date of Birth</label>
            <input type="date" name="studentDob" class="form-control <?= isset($errors['studentDob']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studentDob']) ?>">
            <div class="invalid-feedback"><?= $errors['studentDob'] ?? '' ?></div>
        </div>

        <!-- Nationality, County, Tribe -->
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">Nationality</label>
            <input type="text" name="studNationality" class="form-control <?= isset($errors['studNationality']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studNationality']) ?>">
            <div class="invalid-feedback"><?= $errors['studNationality'] ?? '' ?></div>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">County</label>
            <input type="text" name="studCountyOfOrign" class="form-control <?= isset($errors['studCountyOfOrign']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studCountyOfOrign']) ?>">
            <div class="invalid-feedback"><?= $errors['studCountyOfOrign'] ?? '' ?></div>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">Tribe</label>
            <input type="text" name="studTribe" class="form-control <?= isset($errors['studTribe']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studTribe']) ?>">
            <div class="invalid-feedback"><?= $errors['studTribe'] ?? '' ?></div>
        </div>

        <!-- Current Address -->
        <div class="col-md-12 mb-3">
            <label class="form-label fw-medium">Current Address</label>
            <input type="text" name="studCurrentAddress" class="form-control <?= isset($errors['studCurrentAddress']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studCurrentAddress']) ?>">
            <div class="invalid-feedback"><?= $errors['studCurrentAddress'] ?? '' ?></div>
        </div>

        <!-- Class, Academic Year, Student Type -->
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">Class</label>
            <select name="studClass" class="form-select <?= isset($errors['studClass']) ? 'is-invalid' : '' ?>">
                <option value="" disabled>Choose class</option>
                <?php foreach ($classes as $class): ?>
                    <option value="<?= esc($class['classId']) ?>" <?= $student['studClass'] == $class['classId'] ? 'selected' : '' ?>>
                        <?= esc($class['className']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= $errors['studClass'] ?? '' ?></div>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">Academic Year</label>
            <select name="studAcademicYear" class="form-select <?= isset($errors['studAcademicYear']) ? 'is-invalid' : '' ?>">
                <option value="" disabled>Choose academic year</option>
                <?php foreach ($academicYear as $year): ?>
                    <option value="<?= esc($year['academicYearId']) ?>" <?= $student['studAcademicYear'] == $year['academicYearId'] ? 'selected' : '' ?>>
                        <?= esc($year['academicYear']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= $errors['studAcademicYear'] ?? '' ?></div>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-medium">Student Type</label>
            <select name="studEnrolCategory" class="form-select <?= isset($errors['studEnrolCategory']) ? 'is-invalid' : '' ?>">
                <option value="" disabled>Choose type</option>
                <option value="New" <?= $student['studEnrolCategory'] === 'New' ? 'selected' : '' ?>>New Student</option>
                <option value="Old" <?= $student['studEnrolCategory'] === 'Old' ? 'selected' : '' ?>>Returning Student</option>
            </select>
            <div class="invalid-feedback"><?= $errors['studEnrolCategory'] ?? '' ?></div>
        </div>

        <!-- Parent Info -->
        <div class="col-md-12 mb-3">
            <label class="form-label fw-medium">Parent/Guardian Name</label>
            <input type="text" name="studParentGuardName" class="form-control <?= isset($errors['studParentGuardName']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studParentGuardName']) ?>">
            <div class="invalid-feedback"><?= $errors['studParentGuardName'] ?? '' ?></div>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-medium">Parent Phone</label>
            <input type="text" name="studParentGuardPhone" class="form-control <?= isset($errors['studParentGuardPhone']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studParentGuardPhone']) ?>">
            <div class="invalid-feedback"><?= $errors['studParentGuardPhone'] ?? '' ?></div>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-medium">Parent Email</label>
            <input type="email" name="studParentGuardEmail" class="form-control <?= isset($errors['studParentGuardEmail']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studParentGuardEmail']) ?>">
            <div class="invalid-feedback"><?= $errors['studParentGuardEmail'] ?? '' ?></div>
        </div>

        <!-- Activities -->
        <div class="col-md-12 mb-3">
            <label class="form-label fw-medium">Activity Choice</label>
            <select name="studActivityChoice" class="form-select <?= isset($errors['studActivityChoice']) ? 'is-invalid' : '' ?>">
                <option value="" disabled>Select activity</option>
                <?php foreach ($activities_courses as $activity): ?>
                    <option value="<?= esc($activity['courseId']) ?>" <?= $student['studActivityChoice'] == $activity['courseId'] ? 'selected' : '' ?>>
                        <?= esc($activity['courseTitle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= $errors['studActivityChoice'] ?? '' ?></div>
        </div>

        <!-- File Uploads -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-medium">Profile Picture</label>
            <input type="file" name="studentProfilePic" class="form-control <?= isset($errors['studentProfilePic']) ? 'is-invalid' : '' ?>" accept="image/*">
            <?php if (!empty($student['studentProfilePic'])): ?>
                <small class="text-muted">Current: <?= esc($student['studentProfilePic']) ?></small>
            <?php endif; ?>
            <div class="invalid-feedback"><?= $errors['studentProfilePic'] ?? '' ?></div>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-medium">Application File (PDF)</label>
            <input type="file" name="studentApplicationFile" class="form-control <?= isset($errors['studentApplicationFile']) ? 'is-invalid' : '' ?>" accept=".pdf">
            <?php if (!empty($student['studentApplicationFile'])): ?>
                <small class="text-muted">Current: <?= esc($student['studentApplicationFile']) ?></small>
            <?php endif; ?>
            <div class="invalid-feedback"><?= $errors['studentApplicationFile'] ?? '' ?></div>
        </div>
    </div>

    <div class="modal-footer">
        <div class="btn-group">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-info">
                <i class="fas fa-save me-2"></i>Save Changes
            </button>
        </div>
    </div>
</form>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('documentModal');
    const viewer = document.getElementById('documentViewer');
    const downloadLink = document.getElementById('downloadLink');
    
    modal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const fileUrl = button.getAttribute('href');
        
        downloadLink.setAttribute('href', fileUrl);
        viewer.innerHTML = '';
        
        const fileExt = fileUrl.split('.').pop().toLowerCase();
        
        if (fileExt === 'pdf') {
            viewer.innerHTML = `<embed src="${fileUrl}#toolbar=1&navpanes=0" type="application/pdf" width="100%" height="500px" />`;
        } else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExt)) {
            viewer.innerHTML = `<img src="${fileUrl}" class="img-fluid" alt="Document">`;
        } else {
            viewer.innerHTML = `<div class="alert alert-info"><i class="bi bi-exclamation-circle me-2"></i>The student application or enrollment file has not been provided</div>`;
            downloadLink.style.display = 'none';
        }
    });

    modal.addEventListener('hidden.bs.modal', function() {
        downloadLink.style.display = 'inline-block';
    });
});
</script>

<?= $this->endSection() ?>