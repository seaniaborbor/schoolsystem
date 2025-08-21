<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="container-fluid py-4">
    <!-- Page Heading -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 fw-bold text-dark">Dashboard Overview</h1>
        <div class="btn-group">
            <span class="badge bg-primary rounded-0">Academic</span>
            <?php if(isset($currentAcademicYear)): ?>
            <span class="badge bg-info rounded-0 text-white px-3 py-2">
                Year: <?= esc($currentAcademicYear['academicYear'] ?? 'Not Set') ?>
            </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row g-4">
        <!-- Students Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3 h-100 transition-all">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape bg-primary text-white rounded-circle me-3 p-3">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-sm fw-semibold text-muted mb-1 text-uppercase">Total Students</div>
                        <div class="h4 mb-0 fw-bold text-dark"><?= number_format($totalStudents) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Staff Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3 h-100 transition-all">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape bg-success text-white rounded-circle me-3 p-3">
                        <i class="fas fa-chalkboard-teacher fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-sm fw-semibold text-muted mb-1 text-uppercase">Teaching Staff</div>
                        <div class="h4 mb-0 fw-bold text-dark"><?= number_format($totalStaff) ?></div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Payments Card (USD) -->
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3 h-100 transition-all">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape bg-primary text-white rounded-circle me-3 p-3">
                        <i class="fas fa-money-bill-wave fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-sm fw-semibold text-muted mb-1 text-uppercase">Total Payments (USD)</div>
                        <div class="h4 mb-0 fw-bold text-dark">$<?= number_format($totalPaymentsUSD ?? 0, 2) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments Card (LRD) -->
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3 h-100 transition-all">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape bg-info text-white rounded-circle me-3 p-3">
                        <i class="fas fa-money-bill-wave fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-sm fw-semibold text-muted mb-1 text-uppercase">Total Payments (LRD)</div>
                        <div class="h4 mb-0 fw-bold text-dark">L$<?= number_format($totalPaymentsLRD ?? 0, 2) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row g-4 mt-3">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 fw-bold text-dark">Payment Trends (Last 30 Days)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 300px;">
                        <canvas id="paymentChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Row -->
            <div class="row g-4 mt-3">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-3 h-100 transition-all">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-shape bg-secondary text-white rounded-circle me-3 p-3">
                                <i class="fas fa-book-open fa-lg"></i>
                            </div>
                            <div>
                                <div class="text-sm fw-semibold text-muted mb-1 text-uppercase">Total Vocational Courses</div>
                                <div class="h4 mb-0 fw-bold text-dark"><?= number_format($totalVocationalCourses) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-3 h-100 transition-all">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-shape bg-secondary text-white rounded-circle me-3 p-3">
                                <i class="fas fa-calendar-alt fa-lg"></i>
                            </div>
                            <div>
                                <div class="text-sm fw-semibold text-muted mb-1 text-uppercase">Upcoming Events</div>
                                <div class="h4 mb-0 fw-bold text-dark"><?= number_format($totalEvents) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-3 h-100 transition-all">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-shape bg-dark text-white rounded-circle me-3 p-3">
                                <i class="fas fa-blog fa-lg"></i>
                            </div>
                            <div>
                                <div class="text-sm fw-semibold text-muted mb-1 text-uppercase">Blog Posts</div>
                                <div class="h4 mb-0 fw-bold text-dark"><?= number_format($totalBlogPosts) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Students -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-dark">Recently Enrolled Students</h6>
                    <a href="/dashboard/students" class="btn btn-sm btn-outline-primary rounded-pill">
                        <i class="fas fa-eye me-2"></i>View All
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th>Ref. ID</th>
                                    <th>Name</th>
                                    <th>Class</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recentStudents as $student): ?>
                                <tr>
                                    <td class="text-sm"><?= esc($student['studentRefId']) ?></td>
                                    <td class="text-sm">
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
                                    <td class="text-sm"><?= esc($student['className']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Payments (Full Width) -->
    <div class="row g-4 mt-3">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-dark">Recent Financial Logs</h6>
                    <div class="btn-group">
                        <a href="/dashboard/payment_log" class="btn btn-sm btn-primary ">
                            <i class="fas fa-eye me-2"></i>View All
                        </a>
                        <a href="#" class="btn btn-sm btn-info " data-bs-toggle="modal" data-bs-target="#addClassModal">
                            <i class="fas fa-file-alt me-2"></i>Generate Report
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
                                <?php foreach($recentPayments as $payment): ?>
                                <tr>
                                    <td class="text-sm"><?= date('M d, Y', strtotime($payment['pmtRecDate'])) ?></td>
                                    <td class="text-sm"><?= esc($payment['studentRefId']) ?></td>
                                    <td class="text-sm">
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($payment['studentProfilePic'])): ?>
                                                <img src="<?= base_url('public_assets/img/students/profiles/' . esc($payment['studentProfilePic'])) ?>" class="rounded-circle me-2" width="32" height="32" alt="Profile">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-light-primary text-primary d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                    <?= strtoupper(substr($payment['studentName'], 0, 1)) ?>
                                                </div>
                                            <?php endif; ?>
                                            <span class="fw-medium"><?= esc($payment['studentName']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-sm"><?= $payment['reqCurrency'] === 'USD' ? '$' : 'L$' ?><?= number_format($payment['pmtAmt'] ?? 0, 2) ?></td>
                                    <td class="text-sm"><?= esc($payment['reqName']) ?></td>
                                    <td class="text-sm"><?= esc($payment['fullName']) ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="/dashboard/students/view/<?= esc($payment['studentId']) ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-user me-2"></i>
                                        </a>
                                        <a href="/dashboard/payment/receipt/<?= esc($payment['pmtId']) ?>" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-print me-2"></i>
                                        </a>
                                        </div>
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
</div>

<!-- Modal to Generate Report -->
<div class="modal fade" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm rounded-3">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title text-white" id="addClassModalLabel"><i class="fas fa-file-alt me-2"></i>Generate Financial Report</h5>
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
                        <button type="submit" class="btn btn-primary  ">
                        <i class="fas fa-file-alt me-2"></i>Generate Report
                        </button>
                        <button type="button" class="btn btn-danger " data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Close
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const paymentCtx = document.getElementById('paymentChart').getContext('2d');
    
    // Data from PHP
    const paymentDates = <?= json_encode($paymentDates) ?>;
    const paymentAmountsUSD = <?= json_encode($paymentAmountsUSD) ?>;
    const paymentAmountsLRD = <?= json_encode($paymentAmountsLRD) ?>;
    
    // Validate data
    const hasData = paymentDates && paymentAmountsUSD && paymentAmountsLRD && 
                    paymentDates.length === paymentAmountsUSD.length && 
                    paymentDates.length === paymentAmountsLRD.length && 
                    paymentDates.length > 0;

    if (hasData) {
        new Chart(paymentCtx, {
            type: 'line',
            data: {
                labels: paymentDates,
                datasets: [
                    {
                        label: 'Payments (USD)',
                        data: paymentAmountsUSD,
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.1)',
                        pointBackgroundColor: '#4e73df',
                        pointBorderColor: '#fff',
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        fill: true,
                        yAxisID: 'y-usd'
                    },
                    {
                        label: 'Payments (LRD)',
                        data: paymentAmountsLRD,
                        borderColor: '#ff6384',
                        backgroundColor: 'rgba(255, 99, 132, 0.1)',
                        pointBackgroundColor: '#ff6384',
                        pointBorderColor: '#fff',
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        fill: true,
                        yAxisID: 'y-lrd'
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                scales: {
                    'y-usd': {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'USD'
                        },
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    },
                    'y-lrd': {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'LRD'
                        },
                        ticks: {
                            callback: function(value) {
                                return 'L$' + value.toLocaleString();
                            }
                        },
                        grid: {
                            drawOnChartArea: false // Only show grid for left axis
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            boxWidth: 20,
                            padding: 15
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                const currency = context.dataset.label.includes('USD') ? '$' : 'L$';
                                return `${context.dataset.label}: ${currency}${context.parsed.y.toLocaleString()}`;
                            }
                        }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });
    } else {
        // Fallback if no data
        paymentCtx.font = '16px Arial';
        paymentCtx.fillStyle = '#333';
        paymentCtx.textAlign = 'center';
        paymentCtx.fillText('No payment data available for the last 30 days', paymentCtx.canvas.width / 2, paymentCtx.canvas.height / 2);
    }
</script>

<style>
.transition-all {
    transition: all 0.3s ease;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}
.table th, .table td {
    vertical-align: middle;
    font-size: 0.9rem;
}
.table thead th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
}
.badge {
    font-size: 0.85rem;
    padding: 0.5em 1em;
}
.btn-sm {
    font-size: 0.85rem;
}
.icon-shape {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.chart-area {
    position: relative;
    height: 300px;
}
</style>

<?= $this->endSection() ?>