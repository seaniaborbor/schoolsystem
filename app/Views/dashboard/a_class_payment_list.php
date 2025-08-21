<?php $this->extend('dashboard/partials/layout') ?>

<?=$this->section('main')?>

<div class="container-fluid py-5 px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h4 class="fw-bold text-primary">
            <i class="fas fa-graduation-cap text-primary me-2"></i>Academic <?= esc($academicYear ?? 'N/A') ?> <?= esc($class ?? 'Class Payment') ?> <?=esc($studentCategory ?? "")?> Students Report
        </h4>
        <div class="d-flex align-items-center">
            <a href="/dashboard/classes/<?=$classId?>/<?=$academicYearId ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> Back to <?= esc($class ?? 'Class') ?> Class
            </a>
        </div>
    </div>

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs border-0 bg-light rounded-3 mb-5" id="paymentTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold px-4 py-3" id="usd-tab" data-bs-toggle="tab" 
                    data-bs-target="#usd" type="button" role="tab" aria-controls="usd" aria-selected="true">
                <i class="fas fa-dollar-sign me-1"></i> USD Report
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold px-4 py-3" id="lrd-tab" data-bs-toggle="tab" 
                    data-bs-target="#lrd" type="button" role="tab" aria-controls="lrd" aria-selected="false">
                <i class="fas fa-money-bill me-1"></i> LRD Report
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- USD Report -->
        <div class="tab-pane fade show active" id="usd" role="tabpanel" aria-labelledby="usd-tab">
            <!-- USD Summary Cards -->
            <div class="row g-4 mb-5">
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x text-primary mb-3"></i>
                            <p class="mb-1 text-muted text-uppercase fw-semibold">Students</p>
                            <h5 class="fw-bold text-dark"><?= esc($total_students_in_class ?? 0) ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                        <div class="card-body text-center">
                            <i class="fas fa-hand-holding-usd fa-2x text-info mb-3"></i>
                            <p class="mb-1 text-muted text-uppercase fw-semibold">Expected</p>
                            <h5 class="fw-bold text-dark">$<?= number_format($expected_payment_usd ?? 0, 2) ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                        <div class="card-body text-center">
                            <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                            <p class="mb-1 text-muted text-uppercase fw-semibold">Collected</p>
                            <h5 class="fw-bold text-success">$<?= number_format($total_collected_usd ?? 0, 2) ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                        <div class="card-body text-center">
                            <i class="fas fa-exclamation-circle fa-2x text-danger mb-3"></i>
                            <p class="mb-1 text-muted text-uppercase fw-semibold">Balance</p>
                            <h5 class="fw-bold text-danger">$<?= number_format($balance_usd ?? 0, 2) ?></h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- USD Table -->
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient-light py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-table me-2"></i> USD Payment Log</h6>
                    <p>Total be paid per student: $ <?=$total_usd?></p>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th class="ps-4 py-3">Student</th>
                                    <th class="py-3">Gender</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Paid</th>
                                    <th class="py-3">Balance</th>
                                    <th class="py-3">% Paid</th>
                                    <th class="py-3">% Balance</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($usd_payment_list) && is_array($usd_payment_list)): ?>
                                    <?php foreach ($usd_payment_list as $row): 
                                        $balance = $total_usd - ($row['total_paid'] ?? 0);
                                        $percent_paid = $total_usd > 0 ? (($row['total_paid'] / $total_usd) * 100) : 0;
                                        $percent_balance = $total_usd > 0 ? (($balance / $total_usd) * 100) : 0;
                                    ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($row['studentProfilePic'])): ?>
                                                        <img src="<?= base_url('public_assets/img/students/profiles/' . esc($row['studentProfilePic'])) ?>" class="rounded-circle me-2" width="32" height="32" alt="Profile">
                                                    <?php else: ?>
                                                        <div class="rounded-circle bg-light-primary text-primary d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                            <?= strtoupper(substr($row['studentName'], 0, 1)) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <span class="fw-medium"><?= esc($row['studentName']) ?></span>
                                                </div>
                                            </td>
                                            <td><?= esc($row['studentGender'] ?? 'N/A') ?></td>
                                            <td><?= esc($row['studEnrolCategory'] ?? 'N/A') ?></td>
                                            <td class="text-success fw-semibold">$<?= number_format($row['total_paid'] ?? 0, 2) ?></td>
                                            <td class="text-danger fw-semibold">$<?= number_format($balance, 2) ?></td>
                                            <td><?= number_format($percent_paid, 1) ?>%</td>
                                            <td><?= number_format($percent_balance, 1) ?>%</td>
                                            <td>
                                                <span class="badge bg-<?= $row['studentEnrollentStatus'] === 'Approved' ? 'success' : 'warning' ?> rounded-pill px-3 py-2">
                                                    <i class="fas fa-<?= $row['studentEnrollentStatus'] === 'Approved' ? 'check-circle' : 'hourglass-half' ?> me-1"></i>
                                                    <?= esc($row['studentEnrollentStatus'] ?? 'N/A') ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fas fa-info-circle me-2"></i> No USD payment records found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- LRD Report -->
        <div class="tab-pane fade" id="lrd" role="tabpanel" aria-labelledby="lrd-tab">
            <!-- LRD Summary Cards -->
            <div class="row g-4 mb-5">
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x text-primary mb-3"></i>
                            <p class="mb-1 text-muted text-uppercase fw-semibold">Students</p>
                            <h5 class="fw-bold text-dark"><?= esc($total_students_in_class ?? 0) ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                        <div class="card-body text-center">
                            <i class="fas fa-money-bill-alt fa-2x text-info mb-3"></i>
                            <p class="mb-1 text-muted text-uppercase fw-semibold">Expected</p>
                            <h5 class="fw-bold text-dark">LRD <?= number_format($expected_payment_lrd ?? 0, 2) ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                        <div class="card-body text-center">
                            <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                            <p class="mb-1 text-muted text-uppercase fw-semibold">Collected</p>
                            <h5 class="fw-bold text-success">LRD <?= number_format($total_collected_lrd ?? 0, 2) ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-lg border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                        <div class="card-body text-center">
                            <i class="fas fa-exclamation-circle fa-2x text-danger mb-3"></i>
                            <p class="mb-1 text-muted text-uppercase fw-semibold">Balance</p>
                            <h5 class="fw-bold text-danger">LRD <?= number_format($balance_lrd ?? 0, 2) ?></h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LRD Table -->
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient-light py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-table me-2"></i> LRD Payment Log</h6>
                    <p>Total be paid per student: LRD <?=number_format($total_lrd ?? 0,2)?></p>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                                                <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th class="ps-4 py-3">Student</th>
                                    <th class="py-3">Gender</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Paid</th>
                                    <th class="py-3">Balance</th>
                                    <th class="py-3">% Paid</th>
                                    <th class="py-3">% Balance</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($ld_payment_list) && is_array($ld_payment_list)): ?>
                                    <?php foreach ($ld_payment_list as $row): 
                                        $balance = $total_lrd - ($row['total_paid'] ?? 0);
                                        $percent_paid = $total_lrd > 0 ? (($row['total_paid'] / $total_lrd) * 100) : 0;
                                        $percent_balance = $total_lrd > 0 ? (($balance / $total_lrd) * 100) : 0;
                                    ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?= base_url('Uploads/students/' . ($row['studentProfilePic'] ?? 'profile_placeholder.png')) ?>"
                                                         alt="Profile"
                                                         class="rounded-circle me-2"
                                                         width="40" height="40">
                                                    <div>
                                                        <span class="fw-semibold"><?= esc($row['studentName'] ?? 'N/A') ?></span>
                                                        <small class="d-block text-muted"><?= esc($row['studentRefId'] ?? 'N/A') ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= esc($row['studentGender'] ?? 'N/A') ?></td>
                                            <td><?= esc($row['studEnrolCategory'] ?? 'N/A') ?></td>
                                            <td class="text-success fw-semibold">LRD <?= number_format($row['total_paid'] ?? 0, 2) ?></td>
                                            <td class="text-danger fw-semibold">LRD <?= number_format($balance, 2) ?></td>
                                            <td><?= number_format($percent_paid, 1) ?>%</td>
                                            <td><?= number_format($percent_balance, 1) ?>%</td>
                                            <td>
                                                <span class="badge bg-<?= $row['studentEnrollentStatus'] === 'Approved' ? 'success' : 'warning' ?> rounded-pill px-3 py-2">
                                                    <i class="fas fa-<?= $row['studentEnrollentStatus'] === 'Approved' ? 'check-circle' : 'hourglass-half' ?> me-1"></i>
                                                    <?= esc($row['studentEnrollentStatus'] ?? 'N/A') ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fas fa-info-circle me-2"></i> No LRD payment records found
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
</div>

<style>
.transition-all {
    transition: all 0.3s ease;
}
.bg-gradient-light {
    background: linear-gradient(to right, #f8f9fa, #e9ecef);
}
.table th, .table td {
    vertical-align: middle;
}
.table th i.fa-sort {
    opacity: 0.3;
    cursor: pointer;
}
.table th:hover i.fa-sort {
    opacity: 1;
}
.nav-tabs .nav-link {
    color: #495057;
    border: none;
    border-bottom: 3px solid transparent;
}
.nav-tabs .nav-link.active {
    color: #007bff;
    border-bottom: 3px solid #007bff;
}
.nav-tabs .nav-link:hover {
    color: #0056b3;
    border-bottom: 3px solid #0056b3;
}
</style>

<?=$this->endSection()?>