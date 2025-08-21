<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="container-fluid h-100 py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary">
                            <i class="fas fa-users me-2"></i> Class Reports
                        </h5>
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#generateReportModal">
                            <i class="fas fa-file-alt me-2"></i> Generate Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($students) && !empty($students)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-secondary">
                            <i class="fas fa-list me-2"></i> Class Enrollment Report
                            <span class="badge bg-primary ms-2"><?= count($students) ?> Students</span>
                        </h6>
                        
                    </div>
                </div>
                <div class="card-body px-0 py-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="myTable">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Student ID</th>
                                    <th>Student Name</th>
                                    <th>Gender</th>
                                    <th>Date of Birth</th>
                                    <th>Parent/Guardian</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                <tr>
                                    <td class="ps-4">
                                        <?= $student['studentRefId'] ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($student['studentProfilePic'])): ?>
                                                <img src="<?=base_url('public_assets/img/students/profiles/'.esc($student['studentProfilePic']))?>" class="rounded-circle me-2" width="30" height="30" alt="Profile">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width:30px;height:30px">
                                                    <?= strtoupper(substr($student['studentName'], 0, 1)) ?>
                                                </div>
                                            <?php endif; ?>
                                            <?= esc($student['studentName']) ?>
                                        </div>
                                    </td>
                                    <td><?= $student['studentGender'] ?></td>
                                    <td><?= date('M d, Y', strtotime($student['studentDob'])) ?></td>
                                    <td>
                                        <?= $student['studParentGuardName'] ?>
                                        <small class="d-block text-muted"><?= $student['studParentGuardEmail'] ?></small>
                                    </td>
                                    <td><?= $student['studParentGuardPhone'] ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?= $student['studentEnrollentStatus'] === 'Approved' ? 'bg-info' : 'bg-primary' ?>">
                                            <?= $student['studentEnrollentStatus'] ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('dashboard/students/view/'.$student['studentId']) ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Generate Report Modal -->
<div class="modal fade" id="generateReportModal" tabindex="-1" aria-labelledby="generateReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white" id="generateReportModalLabel"><i class="fas fa-file-alt me-2"></i>Generate Class Report</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/classes/generate_report" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reportClass" class="form-label">Select Class</label>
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
                        <label for="reportYear" class="form-label">Select Academic Year</label>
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
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-download me-2"></i> Generate Report
                    </button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft {
        background-color: rgba(13, 110, 253, 0.1) !important;
    }
    .icon-shape {
        width: 2.5rem;
        height: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<?= $this->endSection() ?>