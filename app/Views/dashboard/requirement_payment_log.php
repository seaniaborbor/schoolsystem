<?php $this->extend('dashboard/partials/layout') ?>

<?=$this->section('main')?>

<div class="container-fluid py-5 px-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h5 class="fw-bold text-primary">
            <i class="fas fa-file-invoice-dollar text-primary me-2"></i> 
            <?=$requirementType.' Students '.$requirementName?> Payment Insights for 
            <?=$requirementClass.' Academic '.$academicYear?>
        </h5>
        <a href="javascript:void(0)" onclick="window.history.back();" 
            class="btn btn-sm btn-outline-primary px-3">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-2 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x text-primary mb-3"></i>
                    <h6 class="text-muted text-uppercase fs-6">Total Students</h6>
                    <h5 class="fw-bold text-dark mb-0">
                        <?= $total_students_in_class ?? 0 ?>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-user-check fa-2x text-teal mb-3"></i>
                    <h6 class="text-muted text-uppercase fs-6">Attempted Students</h6>
                    <h5 class="fw-bold text-dark mb-0">
                        <?= count($requirement_payment_log) ?? 0 ?>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-tag fa-2x text-indigo mb-3"></i>
                    <h6 class="text-muted text-uppercase fs-6">Requirement Cost</h6>
                    <h5 class="fw-bold text-dark mb-0">
                        <?= number_format($requirement_cost ?? 0, 2) ?> 
                        <?= isset($requirement_payment_log[0]['reqCurrency']) ? esc($requirement_payment_log[0]['reqCurrency']) : 'LRD' ?>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-wallet fa-2x text-purple mb-3"></i>
                    <h6 class="text-muted text-uppercase fs-6">Expected Income</h6>
                    <h5 class="fw-bold text-dark mb-0">
                        <?= number_format($requirement_cost*$total_students_in_class ?? 0, 2) ?> 
                        <?= isset($requirement_payment_log[0]['reqCurrency']) ? esc($requirement_payment_log[0]['reqCurrency']) : 'LRD' ?>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-coins fa-2x text-success mb-3"></i>
                    <h6 class="text-muted text-uppercase fs-6">Total Collected</h6>
                    <h5 class="fw-bold text-success mb-0">
                        <?= number_format($total_collected ?? 0, 2) ?> 
                        <?= isset($requirement_payment_log[0]['reqCurrency']) ? esc($requirement_payment_log[0]['reqCurrency']) : 'LRD' ?>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 h-100 transition-all hover:shadow-xl">
                <div class="card-body text-center">
                    <i class="fas fa-balance-scale fa-2x text-danger mb-3"></i>
                    <h6 class="text-muted text-uppercase fs-6">Balance</h6>
                    <h5 class="fw-bold text-danger mb-0">
                        <?= number_format($balance ?? 0, 2) ?> 
                        <?= isset($requirement_payment_log[0]['reqCurrency']) ? esc($requirement_payment_log[0]['reqCurrency']) : 'LRD' ?>
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Log Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient-light border-bottom-0 py-3">
                    <h6 class="mb-0 text-dark fw-bold">
                        <i class="fas fa-clipboard-list text-primary me-2"></i> Requirement Payment Log
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3 text-muted fw-semibold">#</th>
                                    <th class="py-3 text-muted fw-semibold">Student <i class="fas fa-sort ms-1"></i></th>
                                    <th class="py-3 text-muted fw-semibold">Requirement <i class="fas fa-sort ms-1"></i></th>
                                    <th class="py-3 text-muted fw-semibold">Cost <i class="fas fa-sort ms-1"></i></th>
                                    <th class="py-3 text-muted fw-semibold">Paid <i class="fas fa-sort ms-1"></i></th>
                                    <th class="py-3 text-muted fw-semibold">Balance <i class="fas fa-sort ms-1"></i></th>
                                    <th class="py-3 text-muted fw-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($requirement_payment_log) && is_array($requirement_payment_log)): ?>
                                    <?php foreach ($requirement_payment_log as $index => $log): ?>
                                        <?php 
                                            $balance = ($log['reqCost'] ?? 0) - ($log['total_paid'] ?? 0);
                                            $percent = ($log['total_paid'] ?? 0) > 0 
                                                ? round(($log['total_paid'] / $log['reqCost']) * 100, 1) 
                                                : 0;
                                            $currency = isset($log['reqCurrency']) ? esc($log['reqCurrency']) : 'LRD';
                                        ?>
                                        <tr class="transition-colors hover:bg-gray-50">
                                            <td class="ps-4 py-3"><?= $index + 1 ?></td>
                                            <td class="py-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?= base_url('public_assets/img/students/profiles/' . ($log['studentProfilePic'] ?? 'profile_placeholder.png')) ?>"
                                                         alt="Profile"
                                                         class="rounded-circle me-2"
                                                         width="40" height="40">
                                                    <div>
                                                        <span class="fw-semibold"><?= esc($log['studentName'] ?? 'N/A') ?></span>
                                                        <small class="d-block text-muted"><?= esc($log['studentRefId'] ?? 'N/A') ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3"><?= esc($log['reqName'] ?? 'N/A') ?></td>
                                            <td class="py-3"><?= number_format($log['reqCost'] ?? 0, 2) ?> <?= $currency ?></td>
                                            <td class="py-3 text-success fw-semibold"><?= number_format($log['total_paid'] ?? 0, 2) ?> <?= $currency ?></td>
                                            <td class="py-3 text-danger fw-semibold"><?= number_format($balance, 2) ?> <?= $currency ?></td>
                                            <td class="py-3">
                                                <?php if ($balance <= 0): ?>
                                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                                        <i class="fas fa-check-circle me-1"></i> Completed
                                                    </span>
                                                <?php elseif ($percent > 0): ?>
                                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                                        <i class="fas fa-hourglass-half me-1"></i> Partial (<?= $percent ?>%)
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3 py-2">
                                                        <i class="fas fa-times-circle me-1"></i> Not Paid
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-info-circle me-2"></i> No payment records found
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
.transition-all { transition: all 0.3s ease; }
.bg-gradient-light { background: linear-gradient(to right, #f8f9fa, #e9ecef); }
.table th, .table td { vertical-align: middle; }
.table th i.fa-sort { opacity: 0.3; cursor: pointer; }
.table th:hover i.fa-sort { opacity: 1; }
.text-teal { color: #20c997 !important; }
.text-indigo { color: #6610f2 !important; }
.text-purple { color: #6f42c1 !important; }
</style>

<?=$this->endSection()?>
