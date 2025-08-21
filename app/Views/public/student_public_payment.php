<?php $this->extend('public/partials/layout') ?>

<?= $this->section('main') ?>

<!-- Adding Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- Hero Section -->
<section class="py-5" 
style="background: linear-gradient(rgba(42, 75, 124, 0.7), rgba(42, 75, 124, 0.7)), url('<?=base_url('/public_assets/img/program-business.jpg')?>') no-repeat center center/cover;">
    <div class="hero-content container text-center">
        <h1 class="hero-title text-white fw-bold" style="font-size: 2.5rem;">Student's Payment Log & Balance Statement</h1>
        <p class="hero-subtitle text-white lead" style="max-width: 700px; margin: 0 auto;">
           The student's payment log and balance statement provide a comprehensive overview of financial transactions and outstanding balances for the academic year.
        </p>
    </div>
</section>

<!-- Verify Receipt Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <!-- Tabs for Payment Log and Payment Summary -->
                <ul class="nav nav-tabs mb-4" id="paymentTabs" role="tablist" style="border-bottom: 2px solid #2a4b7c;">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-secondary" id="payment-log-tab" data-bs-toggle="tab" data-bs-target="#payment-log" type="button" role="tab" aria-controls="payment-log" aria-selected="true" style="color: #2a4b7c; font-weight: 600; padding: 15px 25px; border-radius: 8px 8px 0 0; transition: all 0.3s;">
                            <span class="text-secondary">
                                <i class="fas fa-list me-2 "></i>Payment Log
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link " id="payment-summary-tab" data-bs-toggle="tab" data-bs-target="#payment-summary" type="button" role="tab" aria-controls="payment-summary" aria-selected="false" style="color: #2a4b7c; font-weight: 600; padding: 15px 25px; border-radius: 8px 8px 0 0; transition: all 0.3s;">
                            <span class="text-secondary">
                                <i class="fas fa-chart-pie me-2"></i>Payment Summary
                            </span>
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="paymentTabsContent">
                    <!-- Payment Log Tab -->
                    <div class="tab-pane fade show active" id="payment-log" role="tabpanel" aria-labelledby="payment-log-tab">
                        <div class="card shadow-sm border-0" style="border-radius: 10px;">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-4"><i class="fas fa-file-invoice-dollar me-2 text-primary"></i>Payment Log</h5>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th><i class="fas fa-tasks me-2"></i>Requirement</th>
                                                <th><i class="fas fa-money-bill me-2"></i>Amount Paid</th>
                                                <th><i class="fas fa-coins me-2"></i>Currency</th>
                                                <th><i class="fas fa-calendar-alt me-2"></i>Received Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($paymentLog as $log): ?>
                                                <tr>
                                                    <td><?= esc($log['reqName']) ?></td>
                                                    <td><?= number_format($log['pmtAmt'], 2) ?></td>
                                                    <td><?= esc($log['reqCurrency']) ?></td>
                                                    <td><?= date('M d, Y', strtotime($log['pmtRecDate'])) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Payment Summary Tab -->
                    <div class="tab-pane fade" id="payment-summary" role="tabpanel" aria-labelledby="payment-summary-tab">
                        <div class="card shadow-sm border-0" style="border-radius: 10px;">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-4"><i class="fas fa-wallet me-2 text-primary"></i>Payment Summary</h5>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th><i class="fas fa-tasks me-2"></i>Requirement</th>
                                                <th><i class="fas fa-dollar-sign me-2"></i>Total Cost</th>
                                                <th><i class="fas fa-money-bill me-2"></i>Amount Paid</th>
                                                <th><i class="fas fa-balance-scale me-2"></i>Balance</th>
                                                <th><i class="fas fa-coins me-2"></i>Currency</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($paymentSummary as $summary): ?>
                                                <tr>
                                                    <td><?= esc($summary['reqName']) ?></td>
                                                    <td><?= number_format($summary['reqCost'], 2) ?></td>
                                                    <td><?= number_format($summary['totalPaid'], 2) ?></td>
                                                    <td><?= number_format($summary['reqCost'] - $summary['totalPaid'], 2) ?></td>
                                                    <td><?= esc($summary['reqCurrency']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-4">
                                    <h6 class="text-primary"><i class="fas fa-exclamation-circle me-2"></i>Outstanding Balances</h6>
                                    <p><strong>LRD Requirements:</strong></p>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach ($totalMtToPayLRD as $lrd): ?>
                                            <li class="list-group-item"><?= esc($lrd['reqName']) ?>: <?= number_format($lrd['reqCost'], 2) ?> <?= esc($lrd['reqCurrency']) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <p class="mt-3"><strong>USD Requirements:</strong></p>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach ($totalMtToPayUSD as $usd): ?>
                                            <li class="list-group-item"><?= esc($usd['reqName']) ?>: <?= number_format($usd['reqCost'], 2) ?> <?= esc($usd['reqCurrency']) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <!-- Student Profile -->
                <div class="card shadow-sm border-0" style="border-radius: 10px; background: linear-gradient(135deg, #f8f9fa, #e9ecef);">
                    <div class="card-body p-4">
                        <h5 class="card-title text-center mb-4"><i class="fas fa-user-graduate me-2 text-primary"></i>Student Profile</h5>
                        <div class="text-center mb-4">
                            <?php if (!empty($studentDetail['studentProfilePic'])): ?>
                                <img src="public_assets/img/students/profiles/<?=$studentDetail['studentProfilePic'] ?>" alt="Profile Picture" class="img-fluid rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                            <?php else: ?>
                                <img src="<?= base_url('/public_assets/img/default-profile.png') ?>" alt="Default Profile" class="img-fluid rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><i class="fas fa-user me-2 text-primary"></i><strong>Name:</strong> <?= esc($studentDetail['studentName']) ?></li>
                            <li class="list-group-item"><i class="fas fa-id-card me-2 text-primary"></i><strong>Student ID:</strong> <?= esc($studentDetail['studentRefId']) ?></li>
                            <li class="list-group-item"><i class="fas fa-venus-mars me-2 text-primary"></i><strong>Gender:</strong> <?= esc($studentDetail['studentGender']) ?></li>
                            <li class="list-group-item"><i class="fas fa-graduation-cap me-2 text-primary"></i><strong>Class:</strong> <?= esc($studentDetail['className']) ?></li>
                            <li class="list-group-item"><i class="fas fa-calendar me-2 text-primary"></i><strong>Academic Year:</strong> <?= esc($studentDetail['academicYear']) ?></li>
                            <li class="list-group-item"><i class="fas fa-check-circle me-2 text-primary"></i><strong>Enrollment Status:</strong> <span class="badge bg-success"><?= esc($studentDetail['studentEnrollentStatus']) ?></span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Custom Tab Styling */
.nav-tabs .nav-link {
    background-color: #f8f9fa;
    border: none;
    margin-right: 5px;
}
.nav-tabs .nav-link:hover {
    background-color: #e9ecef;
}
.nav-tabs .nav-link.active {
    background-color: #2a4b7c;
    color: white !important;
    border-radius: 8px 8px 0 0;
}
.table thead th {
    background-color: #2a4b7c;
    color: white;
}
.card {
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-5px);
}
.list-group-item {
    background: transparent;
    border: none;
    padding: 10px 0;
}
</style>

<?= $this->endSection() ?>