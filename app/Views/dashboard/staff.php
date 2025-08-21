<?php $this->extend('dashboard/partials/layout') ?>

<?=$this->section('main')?>

<div class="container-fluid py-5 px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h4 class="fw-bold text-primary">
            <i class="fas fa-users text-primary me-2"></i> Staff Management
        </h4>
        <div class="d-flex align-items-center">
            <a href="#" class="btn btn-sm btn-primary px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                <i class="fas fa-plus me-1"></i> Add New Staff
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4 col-sm-6">
            <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x text-primary mb-3"></i>
                    <p class="mb-1 text-muted text-uppercase fw-semibold">Total Staff</p>
                    <h5 class="fw-bold text-dark">
                        <?= esc(count($active_staff) + count($dismissed_staff)) ?>
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-user-check fa-2x text-success mb-3"></i>
                    <p class="mb-1 text-muted text-uppercase fw-semibold">Active Staff</p>
                    <h5 class="fw-bold text-dark">
                        <?= esc(count($active_staff)) ?>
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-user-times fa-2x text-danger mb-3"></i>
                    <p class="mb-1 text-muted text-uppercase fw-semibold">Inactive Staff</p>
                    <h5 class="fw-bold text-dark">
                        <?= esc(count($dismissed_staff)) ?>
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs border-0 bg-light rounded-3 mb-5" id="staffTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold px-4 py-3" id="active-tab" data-bs-toggle="tab" 
                    data-bs-target="#active" type="button" role="tab" aria-controls="active" aria-selected="true">
                <i class="fas fa-user-check me-1"></i> Active Staff
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold px-4 py-3" id="inactive-tab" data-bs-toggle="tab" 
                    data-bs-target="#inactive" type="button" role="tab" aria-controls="inactive" aria-selected="false">
                <i class="fas fa-user-times me-1"></i> Inactive Staff
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Active Staff Tab -->
        <div class="tab-pane fade show active" id="active" role="tabpanel" aria-labelledby="active-tab">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white text-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-table me-2"></i> Active Staff Log</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Photo</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Position</th>
                                    <th>Category</th>
                                    <th>Qualification</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($active_staff) && is_array($active_staff)): ?>
                                    <?php foreach ($active_staff as $staff): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= base_url('public_assets/img/staff/' . esc($staff['profileImg'])) ?>" 
                                                     alt="<?= esc($staff['fullName']) ?>" 
                                                     class="rounded-circle" width="50" height="50">
                                            </td>
                                            <td>
                                                <a href="javascript:void(0);" 
                                                   class="text-primary fw-bold staff-popover" 
                                                   data-bs-toggle="popover" 
                                                   data-bs-trigger="focus" 
                                                   data-bs-placement="top" 
                                                   title="<?= esc($staff['fullName']) ?>" 
                                                   data-bs-content="<?= esc($staff['profileSummary']) ?>">
                                                    <?= esc($staff['fullName']) ?>
                                                </a>
                                            </td>
                                            <td><?= esc($staff['email']) ?></td>
                                            <td><?= esc($staff['position']) ?></td>
                                            <td><?= esc($staff['posCategory']) ?></td>
                                            <td><?= esc($staff['qualification']) ?></td>
                                            <td><?= date('M d, Y', strtotime($staff['createdAt'])) ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="<?= base_url('dashboard/staff/edit/' . esc($staff['id'])) ?>" class="btn btn-sm btn-warning rounded-3">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No active staff found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inactive Staff Tab -->
        <div class="tab-pane fade" id="inactive" role="tabpanel" aria-labelledby="inactive-tab">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white text-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-table me-2"></i> Inactive Staff Log</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Photo</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Position</th>
                                    <th>Category</th>
                                    <th>Qualification</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($dismissed_staff) && is_array($dismissed_staff)): ?>
                                    <?php foreach ($dismissed_staff as $staff): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= base_url('public_assets/img/staff/' . esc($staff['profileImg'])) ?>" 
                                                     alt="<?= esc($staff['fullName']) ?>" 
                                                     class="rounded-circle" width="50" height="50">
                                            </td>
                                            <td>
                                                <a href="javascript:void(0);" 
                                                   class="text-primary fw-bold staff-popover" 
                                                   data-bs-toggle="popover" 
                                                   data-bs-trigger="focus" 
                                                   data-bs-placement="top" 
                                                   title="<?= esc($staff['fullName']) ?>" 
                                                   data-bs-content="<?= esc($staff['profileSummary']) ?>">
                                                    <?= esc($staff['fullName']) ?>
                                                </a>
                                            </td>
                                            <td><?= esc($staff['email']) ?></td>
                                            <td><?= esc($staff['position']) ?></td>
                                            <td><?= esc($staff['posCategory']) ?></td>
                                            <td><?= esc($staff['qualification']) ?></td>
                                            <td><?= date('M d, Y', strtotime($staff['createdAt'])) ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="<?= base_url('dashboard/staff/edit/' . esc($staff['id'])) ?>" class="btn btn-sm btn-warning rounded-3">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No inactive staff found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include("partials/forms/add_staff_member_form.php")?>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl, {
        html: true,
        sanitize: false
    }));
});
</script>

<?=$this->endSection()?>