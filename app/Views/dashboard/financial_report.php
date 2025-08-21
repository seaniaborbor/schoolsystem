<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="h-100">
    <!-- Recent Financial Logs -->
    <div class="row g-4 mt-3">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-light py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-dark">
                        <i class="fas fa-receipt me-2 text-primary"></i>Recent Financial Logs
                    </h6>
                    <div class="btn-group">
                        <a href="/dashboard/payment_log" class="btn btn-sm btn-primary">
                            <i class="fas fa-list me-2"></i>View All
                        </a>
                        <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#addClassModal">
                            <i class="fas fa-file-alt me-2"></i>Generate Report
                        </a>
                    </div>
                </div>

            <div class="container-fluid">
                                <div class="card-body">
                    <!-- Stats Overview -->
                    <div class="container-fluid">
                        <div class="row py-3 g-3">
                            <div class="col-md-4">
                                <div class="card shadow-sm border-0 text-center p-3 h-100">
                                    <div class="card-body">
                                        <i class="fas fa-exchange-alt fa-2x text-primary mb-2"></i>
                                        <p class="text-muted mb-1">Total Transactions</p>
                                        <h3 class="fw-bold">3</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow-sm border-0 text-center p-3 h-100">
                                    <div class="card-body">
                                        <i class="fas fa-dollar-sign fa-2x text-success mb-2"></i>
                                        <p class="text-muted mb-1">Total USD Income</p>
                                        <h3 class="fw-bold"><?=$total_lrd->total_paid?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow-sm border-0 text-center p-3 h-100">
                                    <div class="card-body">
                                        <i class="fas fa-coins fa-2x text-warning mb-2"></i>
                                        <p class="text-muted mb-1">Total LRD Income</p>
                                        <h3 class="fw-bold"><?=$total_usd->total_paid?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payments Table -->
                    <div class="table-responsive mt-4">
                        <table class="table table-hover table-striped align-middle" id="myTable">
                            <thead class="bg-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Amount</th>
                                    <th>Purpose</th>
                                    <th>Recorded By</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(isset($payments)) : ?>
                                    <?php foreach($payments as $payment): ?>
                                        <tr>
                                            <td class="text-sm"><?= date('M d, Y', strtotime($payment['pmtRecDate'])) ?></td>
                                            <td class="text-sm"><?= esc($payment['studentRefId']) ?></td>
                                            <td class="text-sm"><?= esc($payment['studentName']) ?></td>
                                            <td class="text-sm">
                                                <?= $payment['reqCurrency'] === 'USD' ? '<span class="badge bg-success">USD$</span>' : '<span class="badge bg-warning text-dark">LRD$</span>' ?>
                                                <?= number_format($payment['pmtAmt'] ?? 0, 2) ?>
                                            </td>
                                            <td class="text-sm"><?= esc($payment['reqName']) ?></td>
                                            <td class="text-sm"><?= esc($payment['fullName']) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/dashboard/students/view/<?= esc($payment['studentId']) ?>" 
                                                       class="btn btn-sm btn-primary" title="View Student">
                                                        <i class="fas fa-user"></i>
                                                    </a>
                                                    <a href="/dashboard/payment/receipt/<?= esc($payment['pmtId']) ?>" 
                                                       class="btn btn-sm btn-info" title="Print Receipt">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            </div>
        </div>
    </div>
</div>


<!-- Modal to Generate Report -->
<div class="modal fade" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm rounded-3">
            <div class="modal-header bg-info text-white border-0">
                <h5 class="modal-title text-white" id="addClassModalLabel">
                    <i class="fas fa-file-alt me-2"></i>Generate Financial Report
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/payments/financial_report" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="startDate" class="form-label fw-semibold">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>Start Date
                        </label>
                        <input type="date" class="form-control rounded-3" id="startDate" name="startDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="endDate" class="form-label fw-semibold">
                            <i class="fas fa-calendar-check me-2 text-success"></i>End Date
                        </label>
                        <input type="date" class="form-control rounded-3" id="endDate" name="endDate" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="btn-group">
                        <button type="submit" class="btn btn-info  ">
                        <i class="fas fa-file-alt me-2"></i>Generate 
                        </button>
                        <button type="button" class="btn btn-primary " data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Close
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
