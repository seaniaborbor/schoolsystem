<?php $this->extend('dashboard/partials/layout') ?>
<?= $this->section('main') ?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Main Content Area -->
        <div class="col-lg-8">
            <!-- Class Header Card -->
            <div class="card border shadow-sm">
                <div class="card-header  d-flex flex-column flex-md-row justify-content-between align-items-center border-bottom">
                    <div class="d-flex align-items-center mb-3 mb-md-0">
                        <div class="icon-shape icon-lg bg-light-primary text-primary rounded-3 me-3 me-3">
                            <i class="fas fa-chalkboard-teacher fs-4"></i>
                        </div>
                        <div>
                            <h2 class="h5 mb-1"><?= esc($class['className']) ?></h2>
                            <p class="text-muted mb-0">Academic <?= esc($academicYear['academicYear']) ?></p>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-primary dropdown-toggle" 
                                type="button" 
                                id="classActionsDropdown" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                            <i class="fas fa-cog me-2"></i> Actions
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="classActionsDropdown">
                           
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#addRequirementModal">
                                    <i class="fas fa-plus me-2"></i> Add Fee/Requirement
                                </a>
                            </li>
                             <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#balanceStatementModal">
                                    <i class="fas fa-file-invoice-dollar me-2"></i> Balance Statement
                                </a>
                            </li>
                             <li>
                                <a class="dropdown-item" href="/dashboard/promotion/list/<?=$class['classId']?>/<?=$academicYear['academicYearId']?>" >
                                    <i class="bi bi-arrow-up-circle"></i> Get Promotion List
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="owl-carousel owl-theme">
                        <!-- Female Old -->
                        <div class="item">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape alert-primary px-2 py-1 text-primary rounded-3 me-3 ">
                                            <i class="fas fa-female fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Female Old</h6>
                                            <p class="fw-bold mb-0 fs-5"><?= esc($total_female_old_students) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Male Old -->
                        <div class="item">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape alert-primary px-2 py-1 text-primary rounded-3 me-3">
                                            <i class="fas fa-male fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Male Old</h6>
                                            <p class="fw-bold mb-0 fs-5"><?= esc($total_male_old_students) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Male New -->
                        <div class="item">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape alert-primary px-2 py-1 text-primary rounded-3 me-3">
                                            <i class="fas fa-male fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Male New</h6>
                                            <p class="fw-bold mb-0 fs-5"><?= esc($total_male_new_students) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Female New -->
                        <div class="item">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape alert-primary px-2 py-1 text-primary rounded-3 me-3">
                                            <i class="fas fa-female fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Female New</h6>
                                            <p class="fw-bold mb-0 fs-5"><?= esc($total_female_students) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Total Old -->
                        <div class="item">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape alert-primary px-2 py-1 text-primary rounded-3 me-3">
                                            <i class="fas fa-users fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Total Old</h6>
                                            <p class="fw-bold mb-0 fs-5"><?= esc($total_male_old_students + $total_female_old_students) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Total New -->
                        <div class="item">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape alert-primary px-2 py-1 text-primary rounded-3 me-3">
                                            <i class="fas fa-user-plus fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Total New</h6>
                                            <p class="fw-bold mb-0 fs-5"><?= esc($total_male_new_students + $total_female_students) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Students Table -->
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body pt-3">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="myTable1">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-3">Student ID</th>
                                        <th class="py-3">Name</th>
                                        <th class="py-3">Gender</th>
                                        <th class="py-3">Category</th>
                                        <th class="py-3">Parent/Guardian</th>
                                        <th class="py-3">Contact</th>
                                        <th class="py-3 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($class_students)): ?>
                                        <?php foreach ($class_students as $student): ?>
                                            <tr>
                                                <td class="fw-semibold"><?= esc($student['studentRefId']) ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php if (!empty($student['studentProfilePic'])): ?>
                                                            <img src="<?= base_url('public_assets/img/students/profiles/' . esc($student['studentProfilePic'])) ?>" 
                                                                 class="rounded-circle me-2" 
                                                                 width="30" 
                                                                 height="30" 
                                                                 alt="Profile">
                                                        <?php else: ?>
                                                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" 
                                                                 style="width: 30px; height: 30px;">
                                                                <?= strtoupper(substr($student['studentName'], 0, 1)) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <?= esc($student['studentName']) ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= $student['studentGender'] == 'Male' ? 'primary' : 'danger' ?>-subtle text-<?= $student['studentGender'] == 'Male' ? 'primary' : 'danger' ?>">
                                                        <?= esc($student['studentGender']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= $student['studEnrolCategory'] == 'New' ? 'success' : 'info' ?>-subtle text-<?= $student['studEnrolCategory'] == 'New' ? 'success' : 'info' ?>">
                                                        <?= esc($student['studEnrolCategory']) ?>
                                                    </span>
                                                </td>
                                                <td><?= esc($student['studParentGuardName']) ?></td>
                                                <td><?= esc($student['studParentGuardPhone']) ?></td>
                                                <td class="text-end">
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-icon btn-link" 
                                                                type="button" 
                                                                data-bs-toggle="dropdown" 
                                                                aria-expanded="false">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item" href="/dashboard/students/view/<?= esc($student['studentId']) ?>">
                                                                    <i class="fas fa-money-bill-wave me-2"></i> Log Payment
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="/dashboard/students/view/<?= esc($student['studentId']) ?>">
                                                                    <i class="fas fa-user-circle me-2"></i> View Profile
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="/dashboard/students/edit/<?= esc($student['studentId']) ?>">
                                                                    <i class="fas fa-edit me-2"></i> Edit
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <div class="d-flex flex-column align-items-center">
                                                    <i class="fas fa-user-slash text-muted fs-1 mb-2"></i>
                                                    <p class="text-muted mb-0">No students found in this class</p>
                                                    <a href="/dashboard/students/add" class="btn btn-sm btn-primary mt-3">
                                                        <i class="fas fa-plus me-1"></i> Add Students
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Payment Requirements Card -->
                <div class="card shadow-sm border">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0">Payment Requirements</h6>
                    </div>
                    <div class="card-body p-0">
                        <!-- Tabs -->
                        <ul class="nav nav-tabs nav-justified" id="requirementsTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" 
                                        id="old-tab" 
                                        data-bs-toggle="tab" 
                                        data-bs-target="#old-tab-pane" 
                                        type="button" 
                                        role="tab">
                                    Old Students
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" 
                                        id="new-tab" 
                                        data-bs-toggle="tab" 
                                        data-bs-target="#new-tab-pane" 
                                        type="button" 
                                        role="tab">
                                    New Students
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content p-3" id="requirementsTabContent">
                            <!-- Old Students Requirements -->
                            <div class="tab-pane fade show active" id="old-tab-pane" role="tabpanel" aria-labelledby="old-tab">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 text-primary">Total Fees</h6>
                                    <div>
                                        <span class="badge bg-primary rounded-pill me-2">
                                            LRD <?= number_format((float)$old_total_lrd, 2) ?>
                                        </span>
                                        <span class="badge bg-primary rounded-pill">
                                            USD <?= number_format((float)$old_total_usd, 2) ?>
                                        </span>
                                    </div>
                                </div>
                                <?php if (!empty($old_student_requirements)): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($old_student_requirements as $i => $req): ?>
                                            <div class="list-group-item border-0 px-0 py-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="mb-0"><?= esc($req['reqName']) ?></h6>
                                                        <small class="text-muted">Requirement #<?= $i + 1 ?></small>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="text-dark fw-semibold me-3">
                                                            <?= esc($req['reqCurrency']) ?> <?= number_format((float)$req['reqCost'], 2) ?>
                                                        </span>
                                                        <a href="/dashboard/requirement_payment_list/<?= esc($req['reqId']) ?>" 
                                                           class="btn btn-sm btn-icon btn-outline-primary">
                                                            <i class="fas fa-chart-line"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-file-invoice-dollar text-muted fs-1 mb-3"></i>
                                        <p class="text-muted mb-0">No requirements set for old students</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <!-- New Students Requirements -->
                            <div class="tab-pane fade" id="new-tab-pane" role="tabpanel" aria-labelledby="new-tab">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 text-primary">Total Fees</h6>
                                    <div>
                                        <span class="badge bg-primary rounded-pill me-2">
                                            LRD <?= number_format((float)$new_total_lrd, 2) ?>
                                        </span>
                                        <span class="badge bg-primary rounded-pill">
                                            USD <?= number_format((float)$new_total_usd, 2) ?>
                                        </span>
                                    </div>
                                </div>
                                <?php if (!empty($new_student_requirements)): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($new_student_requirements as $i => $req): ?>
                                            <div class="list-group-item border-0 px-0 py-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="mb-0"><?= esc($req['reqName']) ?></h6>
                                                        <small class="text-muted">Requirement #<?= $i + 1 ?></small>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="text-dark fw-semibold me-3">
                                                            <?= esc($req['reqCurrency']) ?> <?= number_format((float)$req['reqCost'], 2) ?>
                                                        </span>
                                                        <a href="/dashboard/requirement_payment_list/<?= esc($req['reqId']) ?>" 
                                                           class="btn btn-sm btn-icon btn-outline-primary">
                                                            <i class="fas fa-chart-line"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-file-invoice-dollar text-muted fs-1 mb-3"></i>
                                        <p class="text-muted mb-0">No requirements set for new students</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Balance Statement Modal -->
    <div class="modal fade" id="balanceStatementModal" tabindex="-1" aria-labelledby="balanceStatementModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title primary" id="balanceStatementModalLabel">
                        <i class="fas fa-file-invoice-dollar me-2"></i> Generate Balance Statement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="balanceStatementForm" action="/dashboard/classe/balance/<?= esc($class['classId']) ?>/<?= esc($academicYearId) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="studentType" class="form-label">Select Student Type</label>
                            <select class="form-select rounded-0" id="studentType" name="studentCategory" required>
                                <option value="" selected disabled>Choose student type</option>
                                <option value="Old">Old Students Only</option>
                                <option value="New">New Students Only</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <div class="btn-group">
                        <button type="button" class="btn btn-info rounded-0" data-bs-dismiss="modal">
                        <i class="fas fa-times "></i> Cancel
                    </button>
                    <button type="submit" form="balanceStatementForm" class="btn btn-primary rounded-0">
                        <i class="fas fa-file-download "></i> Generate
                    </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Requirement Modal -->
    <div class="modal fade" id="addRequirementModal" tabindex="-1" aria-labelledby="addRequirementModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content rounded-0">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title text-primary" id="addRequirementModalLabel">
                        <i class="fas fa-plus me-2"></i> Add Payment Requirement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/dashboard/save_requirement/<?= esc($class['classId']) ?>/<?= esc($academicYear['academicYearId']) ?>" method="post" id="dynamicForm">
                        <?= csrf_field() ?>
                    <div class="modal-body">
                        <div id="rowsContainer">
                            <!-- Initial Row -->
                            <div class="row g-3 mb-3 align-items-end requirement-row">
                                <div class="col-md-4">
                                    <label class="form-label">Requirement Name</label>
                                    <input type="text" name="reqName[]" class="form-control" placeholder="e.g. Tuition Fee" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Cost</label>
                                    <div class="input-group">
                                        <select name="reqCurrency[]" class="form-select" style="max-width: 100px;" required>
                                            <option value="USD">USD</option>
                                            <option value="LRD">LRD</option>
                                        </select>
                                        <input type="number" name="reqCost[]" class="form-control" placeholder="0.00" step="0.01" min="0" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Student Type</label>
                                    <select name="requirementType[]" class="form-select" required>
                                        <option value="" selected disabled>Select Type</option>
                                        <option value="old">Old Student</option>
                                        <option value="new">New Student</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-outline-danger remove-row-btn" disabled>
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-outline-primary" id="addRow">
                            <i class="fas fa-plus "></i> Add Another
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-info rounded-0" data-bs-dismiss="modal">
                                <i class="fas fa-times "></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary rounded-0">
                                <i class="fas fa-save "></i> Save Requirements
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add new requirement row
        document.getElementById('addRow').addEventListener('click', function() {
            const container = document.getElementById('rowsContainer');
            const newRow = document.createElement('div');
            newRow.className = 'row g-3 mb-3 align-items-end requirement-row';
            newRow.innerHTML = `
                <div class="col-md-4">
                    <label class="form-label">Requirement Name</label>
                    <input type="text" name="reqName[]" class="form-control" placeholder="e.g. Tuition Fee" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cost</label>
                    <div class="input-group">
                        <select name="reqCurrency[]" class="form-select" style="max-width: 100px;" required>
                            <option value="USD">USD</option>
                            <option value="LRD">LRD</option>
                        </select>
                        <input type="number" name="reqCost[]" class="form-control" placeholder="0.00" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Student Type</label>
                    <select name="requirementType[]" class="form-select" required>
                        <option value="" selected disabled>Select Type</option>
                        <option value="old">Old Student</option>
                        <option value="new">New Student</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-outline-danger remove-row-btn">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            `;
            container.appendChild(newRow);

            // Enable remove buttons if more than one row
            if (document.querySelectorAll('.requirement-row').length > 1) {
                document.querySelectorAll('.remove-row-btn').forEach(btn => btn.disabled = false);
            }
        });

        // Remove row functionality
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row-btn') || e.target.closest('.remove-row-btn')) {
                const row = e.target.closest('.requirement-row');
                if (row && document.querySelectorAll('.requirement-row').length > 1) {
                    row.remove();
                    // Disable remove button if only one row left
                    if (document.querySelectorAll('.requirement-row').length === 1) {
                        document.querySelector('.remove-row-btn').disabled = true;
                    }
                }
            }
        });
    });
    </script>

<?= $this->endSection() ?>