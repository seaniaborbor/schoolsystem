<?php $this->extend('dashboard/partials/layout') ?>
<?= $this->section('main') ?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Classes List -->
        <div class="col-md-12">
            <div class="card shadow-sm mt-3 border-0" style="overflow: hidden;">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary text-white rounded-3 me-3 p-2">
                            <i class="fas fa-chalkboard-teacher fa-lg"></i>
                        </div>
                        <h5 class="text-primary mb-0">Class Management</h5>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#generateReportModal">
                            <i class="fas fa-file-alt me-2"></i> Enrollment List
                        </button>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addClassModal">
                            <i class="fas fa-plus me-2"></i> Add New Class
                        </button>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row mb-5">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4 d-flex align-items-center">
                                    <div class="icon-shape bg-light-primary text-primary rounded-circle me-3 p-3">
                                        <i class="fas fa-graduation-cap fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Classes</h6>
                                        <h3 class="text-primary mb-0"><?= count($classes) ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4 d-flex align-items-center">
                                    <div class="icon-shape bg-light-primary text-primary rounded-circle me-3 p-3">
                                        <i class="fas fa-calendar-alt fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Academic Years</h6>
                                        <h3 class="text-primary mb-0"><?= count($academicYear) ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4 d-flex align-items-center">
                                    <div class="icon-shape bg-light-primary text-primary rounded-circle me-3 p-3">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Students</h6>
                                        <h3 class="text-primary mb-0"><?= $total_students ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (isset($classes) && !empty($classes)) : ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle table-borderless" id="myTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col" class="ps-4" style="width: 5%;">#</th>
                                        <th scope="col" style="width: 30%;">Class Name</th>
                                        <th scope="col" style="width: 45%;">Description</th>
                                        <th scope="col" style="width: 20%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($classes as $index => $class) : ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold text-muted"><?= $index + 1 ?></td>
                                            <td class="fw-medium"><?= esc($class['className']) ?></td>
                                            <td class="text-muted"><?= esc($class['classDescription']) ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        Year
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                        <?php if (isset($academicYear) && !empty($academicYear)) : ?>
                                                            <?php foreach ($academicYear as $year) : ?>
                                                                <li>
                                                                    <a class="dropdown-item d-flex justify-content-between align-items-center" href="/dashboard/classes/<?= $class['classId'] ?>/<?= $year['academicYearId'] ?>">
                                                                        <?= esc($year['academicYear']) ?>
                                                                        <i class="fas fa-chevron-right ms-2 text-muted"></i>
                                                                    </a>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        <?php else : ?>
                                                            <li><span class="dropdown-item text-muted">No years available</span></li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-chalkboard text-muted fs-1"></i>
                            </div>
                            <h5 class="text-muted mb-2">No Classes Found</h5>
                            <p class="text-muted">Start by adding your first class.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Class Modal -->
<div class="modal fade" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white" id="addClassModalLabel"><i class="fas fa-plus me-2"></i>Add New Class</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/classes" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="className" class="form-label fw-medium">Class Name</label>
                        <input type="text" class="form-control" id="className" name="className" required placeholder="e.g. Primary 1">
                    </div>
                    <div class="mb-3">
                        <label for="classDescription" class="form-label fw-medium">Description</label>
                        <textarea class="form-control" id="classDescription" name="classDescription" rows="3" required placeholder="Brief class description"></textarea>
                    </div>
                </div>
                <div class="modal-footer ">
                    <div class="btn-group">
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save me-2"></i>Save Class
                        </button>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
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