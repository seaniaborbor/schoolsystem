<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="container-fluid h-100 py-4">
    <div class="row">
        <!-- Full Width Column for Student Applications -->
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary text-white rounded-3 me-3 p-2">
                            <i class="fas fa-user-graduate fa-lg"></i>
                        </div>
                        <h5 class="text-primary mb-0">Student Applications</h5>
                    </div>
                    <div class="btn-group">
                         <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#generateReportModal">
                            <i class="fas fa-file-alt me-2"></i> Enrollment List
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        <i class="fas fa-plus me-2"></i> Add Student
                        </button>
                    </div>
                    
                </div>
                <div class="card-body p-4">
                    <div class="row g-4 mb-5">
                        <!-- Total Classes -->
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4 d-flex align-items-center">
                                    <div class="icon-shape bg-light-primary text-primary rounded-circle me-3 p-3">
                                        <i class="fas fa-chalkboard fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Classes</h6>
                                        <h3 class="text-primary mb-0"><?= isset($classes) ? count($classes) : 0 ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Active Academic Years -->
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4 d-flex align-items-center">
                                    <div class="icon-shape bg-light-primary text-primary rounded-circle me-3 p-3">
                                        <i class="fas fa-calendar-alt fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Active Academic Years</h6>
                                        <h3 class="text-primary mb-0"><?= isset($academicYear) ? count($academicYear) : 0 ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Total Students -->
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4 d-flex align-items-center">
                                    <div class="icon-shape bg-light-primary text-primary rounded-circle me-3 p-3">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Students</h6>
                                        <h3 class="text-primary mb-0"><?= isset($students) ? count($students) : 0 ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($students)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle table-borderless" id="myTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col" class="ps-4" style="width: 10%;">Ref ID</th>
                                        <th scope="col" style="width: 15%;">Class</th>
                                        <th scope="col" style="width: 25%;">Name</th>
                                        <th scope="col" style="width: 10%;">Gender</th>
                                        <th scope="col" style="width: 15%;">Status</th>
                                        <th scope="col" style="width: 15%;">Date</th>
                                        <th scope="col" style="width: 20%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold text-muted"><?= esc($student['studentRefId']) ?></td>
                                            <td class="fw-medium"><?= esc($student['className']) ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($student['studentProfilePic'])): ?>
                                                        <img src="<?= base_url('public_assets/img/students/profiles/' . esc($student['studentProfilePic'])) ?>" class="rounded-circle me-2" width="32" height="32" alt="Profile">
                                                    <?php else: ?>
                                                        <div class="rounded-circle bg-light-primary text-primary d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                            <?= strtoupper(substr($student['studentName'], 0, 1)) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <span class="fw-medium"><?= esc($student['studentName']) ?></span>
                                                </div>
                                            </td>
                                            <td class="text-muted"><?= esc($student['studentGender']) ?></td>
                                            <td>
                                                <span class="badge 
                                                    <?= $student['studentEnrollentStatus'] === 'Approved' ? 'bg-light shadow-sm text-success' : 
                                                        ($student['studentEnrollentStatus'] === 'Rejected' ? 'bg-danger' : 
                                                        ($student['studentEnrollentStatus'] === 'Pending' ? 'bg-warning' : 'bg-secondary')) ?>">
                                                    <?= esc($student['studentEnrollentStatus']) ?>
                                                </span>
                                            </td>
                                            <td class="text-muted"><?= date('M d, Y', strtotime($student['studCreatedAt'])) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('dashboard/students/view/' . $student['studentId']) ?>" class="btn btn-sm btn-primary" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>                                                   
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-user-graduate text-muted fs-1"></i>
                            </div>
                            <h5 class="text-muted mb-2">No Student Applications Found</h5>
                            <p class="text-muted">Start by adding a new student application.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white text-white" id="addStudentModalLabel"><i class="fas fa-user-plus me-2"></i>Add New Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php $errors = session('errors') ?? []; ?>
                <form action="/dashboard/student/store" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-medium">Full Name</label>
                            <input type="text" name="studentName" class="form-control <?= isset($errors['studentName']) ? 'is-invalid' : '' ?>" value="<?= old('studentName') ?>" placeholder="Enter full name">
                            <div class="invalid-feedback"><?= $errors['studentName'] ?? '' ?></div>
                        </div>
                        <!-- Gender & DOB -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Gender</label>
                            <select name="studentGender" class="form-select <?= isset($errors['studentGender']) ? 'is-invalid' : '' ?>">
                                <option value="" disabled selected>Select gender</option>
                                <option value="Male" <?= old('studentGender') === 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= old('studentGender') === 'Female' ? 'selected' : '' ?>>Female</option>
                                <option value="Other" <?= old('studentGender') === 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                            <div class="invalid-feedback"><?= $errors['studentGender'] ?? '' ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Date of Birth</label>
                            <input type="date" name="studentDob" class="form-control <?= isset($errors['studentDob']) ? 'is-invalid' : '' ?>" value="<?= old('studentDob') ?>">
                            <div class="invalid-feedback"><?= $errors['studentDob'] ?? '' ?></div>
                        </div>
                        <!-- Nationality, County, Tribe -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Nationality</label>
                            <input type="text" name="studNationality" class="form-control <?= isset($errors['studNationality']) ? 'is-invalid' : '' ?>" value="<?= old('studNationality') ?>" placeholder="Enter nationality">
                            <div class="invalid-feedback"><?= $errors['studNationality'] ?? '' ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">County</label>
                            <input type="text" name="studCountyOfOrign" class="form-control <?= isset($errors['studCountyOfOrign']) ? 'is-invalid' : '' ?>" value="<?= old('studCountyOfOrign') ?>" placeholder="Enter county">
                            <div class="invalid-feedback"><?= $errors['studCountyOfOrign'] ?? '' ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Tribe</label>
                            <input type="text" name="studTribe" class="form-control <?= isset($errors['studTribe']) ? 'is-invalid' : '' ?>" value="<?= old('studTribe') ?>" placeholder="Enter tribe">
                            <div class="invalid-feedback"><?= $errors['studTribe'] ?? '' ?></div>
                        </div>
                        <!-- Current Address -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-medium">Current Address</label>
                            <input type="text" name="studCurrentAddress" class="form-control <?= isset($errors['studCurrentAddress']) ? 'is-invalid' : '' ?>" value="<?= old('studCurrentAddress') ?>" placeholder="Enter current address">
                            <div class="invalid-feedback"><?= $errors['studCurrentAddress'] ?? '' ?></div>
                        </div>
                        <!-- Class, Academic Year, Student Type -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Class</label>
                            <select name="studClass" class="form-select <?= isset($errors['studClass']) ? 'is-invalid' : '' ?>">
                                <option value="" disabled selected>Choose class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?= esc($class['classId']) ?>" <?= old('studClass') === $class['classId'] ? 'selected' : '' ?>>
                                        <?= esc($class['className']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= $errors['studClass'] ?? '' ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Academic Year</label>
                            <select name="studAcademicYear" class="form-select <?= isset($errors['studAcademicYear']) ? 'is-invalid' : '' ?>">
                                <option value="" disabled selected>Choose academic year</option>
                                <?php foreach ($academicYear as $year): ?>
                                    <option value="<?= esc($year['academicYearId']) ?>" <?= old('studAcademicYear') == $year['academicYearId'] ? 'selected' : '' ?>>
                                        <?= esc($year['academicYear']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= $errors['studAcademicYear'] ?? '' ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Student Type</label>
                            <select name="studEnrolCategory" class="form-select <?= isset($errors['studEnrolCategory']) ? 'is-invalid' : '' ?>">
                                <option value="" disabled selected>Choose type</option>
                                <option value="New" <?= old('studEnrolCategory') == 'New' ? 'selected' : '' ?>>New Student</option>
                                <option value="Old" <?= old('studEnrolCategory') == 'Old' ? 'selected' : '' ?>>Returning Student</option>
                            </select>
                            <div class="invalid-feedback"><?= $errors['studEnrolCategory'] ?? '' ?></div>
                        </div>
                        <!-- Parent Info -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-medium">Parent/Guardian Name</label>
                            <input type="text" name="studParentGuardName" class="form-control <?= isset($errors['studParentGuardName']) ? 'is-invalid' : '' ?>" value="<?= old('studParentGuardName') ?>" placeholder="Enter parent/guardian name">
                            <div class="invalid-feedback"><?= $errors['studParentGuardName'] ?? '' ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Parent Phone</label>
                            <input type="text" name="studParentGuardPhone" class="form-control <?= isset($errors['studParentGuardPhone']) ? 'is-invalid' : '' ?>" value="<?= old('studParentGuardPhone') ?>" placeholder="Enter phone number">
                            <div class="invalid-feedback"><?= $errors['studParentGuardPhone'] ?? '' ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Parent Email</label>
                            <input type="email" name="studParentGuardEmail" class="form-control <?= isset($errors['studParentGuardEmail']) ? 'is-invalid' : '' ?>" value="<?= old('studParentGuardEmail') ?>" placeholder="Enter email address">
                            <div class="invalid-feedback"><?= $errors['studParentGuardEmail'] ?? '' ?></div>
                        </div>
                        <!-- Activities -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-medium">Activity Choice</label>
                            <select name="studActivityChoice" class="form-select <?= isset($errors['studActivityChoice']) ? 'is-invalid' : '' ?>">
                                <option value="" disabled selected>Select activity</option>
                                <?php foreach ($activities_courses as $activity): ?>
                                    <option value="<?= esc($activity['courseId']) ?>" <?= old('courseId') === $activity['courseTitle'] ? 'selected' : '' ?>>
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
                            <div class="invalid-feedback"><?= $errors['studentProfilePic'] ?? '' ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Application File (PDF)</label>
                            <input type="file" name="studentApplicationFile" class="form-control <?= isset($errors['studentApplicationFile']) ? 'is-invalid' : '' ?>" accept=".pdf">
                            <div class="invalid-feedback"><?= $errors['studentApplicationFile'] ?? '' ?></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group">
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-save me-2"></i>Submit Application
                            </button>
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Generate Report Modal -->
<div class="modal fade" id="generateReportModal" tabindex="-1" aria-labelledby="generateReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white" id="generateReportModalLabel"><i class="fas fa-file-alt me-2"></i>Generate Enrollment List</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/classes/generate_report" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reportClass" class="form-label fw-medium">Select Class</label>
                        <select class="form-select" id="reportClass" name="reportClass" required>
                            <option value="" disabled selected>Select a class</option>
                            <?php if (isset($classes) && !empty($classes)) : ?>
                                <?php foreach ($classes as $class) : ?>
                                    <option value="<?= $class['classId'] ?>"><?= esc($class['className']) ?></option>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <option value="" disabled>No classes available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="reportYear" class="form-label fw-medium">Select Academic Year</label>
                        <select class="form-select" id="reportYear" name="reportYear" required>
                            <option value="" disabled selected>Select an academic year</option>
                            <?php if (isset($academicYear) && !empty($academicYear)) : ?>
                                <?php foreach ($academicYear as $year) : ?>
                                    <option value="<?= $year['academicYearId'] ?>"><?= esc($year['academicYear']) ?></option>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <option value="" disabled>No academic years available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group">
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-download me-2"></i>Generate List
                        </button>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#myTable').DataTable({
        responsive: true,
        columnDefs: [
            { orderable: false, targets: -1 } // Disable sorting on Actions column
        ]
    });
});
</script>
<?= $this->endSection() ?>