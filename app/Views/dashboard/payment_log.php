<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="h-100">
    <!-- Recent Payments -->
    <div class="row g-4 mt-3">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-dark">Recent Financial Logs</h6>
                    <div class="btn-group">
                        <a href="/dashboard/payment_log" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye me-2"></i> View All
                        </a>
                        <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#addClassModal">
                            <i class="fas fa-file-alt me-2"></i> Generate Report
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped" id="myTable">
                            <thead class="bg-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Amount</th>
                                    <th>Purpose</th>
                                    <th>Recorded By</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentStudents)): ?>
                                    <?php foreach ($recentStudents as $payment): ?>
                                        <tr>
                                            <td class="text-sm">
                                                <?= date('M d, Y', strtotime($payment['pmtRecDate'])) ?>
                                            </td>
                                            <td class="text-sm"><?= esc($payment['studentRefId']) ?></td>
                                            <td class="text-sm"><?= esc($payment['studentName']) ?></td>
                                            <td class="text-sm">
                                                <?= $payment['reqCurrency'] === 'USD' ? 'USD$' : 'LRD$' ?>
                                                <?= number_format($payment['pmtAmt'] ?? 0, 2) ?>
                                            </td>
                                            <td class="text-sm"><?= esc($payment['reqName']) ?></td>
                                            <td class="text-sm"><?= esc($payment['fullName']) ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="/dashboard/students/view/<?= esc($payment['studentId']) ?>" 
                                                       class="btn btn-sm btn-primary" title="View Receipt">
                                                        <i class="fas fa-user me-2"></i>
                                                    </a>
                                                    <a href="/dashboard/payment/receipt/<?= esc($payment['pmtId']) ?>" 
                                                       class="btn btn-sm btn-info" title="Print Receipt">
                                                        <i class="fas fa-print me-2"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No recent financial logs found.</td>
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

<!-- Modal: Generate Report -->
<div class="modal fade" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm rounded-3">
            <div class="modal-header bg-info text-white border-0">
                <h5 class="modal-title text-white" id="addClassModalLabel">
                    <i class="fas fa-file-alt me-2"></i> Generate Financial Report
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="/dashboard/payments/financial_report" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="startDate" class="form-label fw-semibold">Start Date</label>
                        <input type="date" class="form-control rounded-3" id="startDate" name="startDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="endDate" class="form-label fw-semibold">End Date</label>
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
