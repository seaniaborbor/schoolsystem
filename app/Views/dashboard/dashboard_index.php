<?php $this->extend('dashboard/partials/layout')?>

<?=$this->section('main')?>
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Overview</h1>
        <?php if(isset($currentAcademicYear)): ?>
            <span class="badge badge-primary p-2">
                Academic Year: <?= $currentAcademicYear['academicYear'] ?? 'Not Set' ?>
            </span>
        <?php endif; ?>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Students Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary  h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Students</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalStudents) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Staff Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success  h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Teaching Staff</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalStaff) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info  h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Courses Offered</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalCourses) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning  h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Payments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">$ <?= number_format($totalPayments['pmtAmt'] ?? 0, 2) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

     <div class="col-lg-8 mb-4">
        <div class="card  mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Payment Trends (Last 30 Days)</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>
        </div>

         <!-- Quick Stats Row -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card border-left-secondary  h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                    Upcoming Events</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalEvents) ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card border-left-dark  h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                    Blog Posts</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalBlogPosts) ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-blog fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

        <!-- Recent Students -->
        <div class="col-lg-4 mb-4">
            <div class="card  mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recently Enrolled Students</h6>
                    <a href="/dashboard/students" class="btn btn-sm btn-outline-success rounded-pill"><i class="fa fa-eye"></i> View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-warning table-striped table-hover">
                            <thead>
                                <tr class="bg-info">
                                    <th>Name</th>
                                    <th>Class</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recentStudents as $student): ?>
                                <tr>
                                    <td><small><?= $student['studentName'] ?></small></td>
                                    <td><small><?= $student['className'] ?></small></td>
                                    <td>
                                        <span class="badge bg-<?= $student['studentEnrollentStatus'] == 'enrolled' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($student['studentEnrollentStatus']) ?>
                                        </span>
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

    
    <!-- Recent Payments (Full Width) -->
    <div class="row">
        <div class="col-lg-12 mb-4 h-100">
            <div class="card  mb-4 h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Financial Logs</h6>
                   <div class="btn-group">
                     <a href="<?= base_url('payments') ?>" class="btn btn-sm btn-success "> <i class="fa fa-eye"></i> View All</a>
                    <a href="#" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#addClassModal"> <i class="fa fa-eye"></i> Generate Report</a>
                   </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover  table-striped" id="myTable">
                            <thead class="" >
                                <tr >
                                    <th>Date</th>
                                    <th>RF-ID</th>
                                    <th>Student Name</th>
                                    <th>Amount Paid</th>
                                    <th>Payment For</th>
                                    <th>Recorded By</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recentPayments as $payment): ?>
                                <tr>
                                    <td><?= date('M d, Y', strtotime($payment['pmtRecDate'])) ?></td>
                                    <td> <?= $payment['studentRefId'] ?></td>
                                    <td><?= $payment['studentName'] ?></td>
                                    <td>$ <?= number_format($payment['pmtAmt'] ?? 0, 2) ?></td>
                                    <td><?= $payment['reqName'] ?></td>
                                    <td><?= $payment['fullName'] ?></td>
                                    <td class="bg-white"><a href="/dashboard/payment/receipt/<?=$payment['pmtStudId']?>" class="btn btn-outline-success btn-sm"><i class="fa fa-eye"></i>Transaction Detail</a></td>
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


<!-- modal to generate report --> 


<div class="modal fade" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 ">
            <div class="modal-header  text-white">
                <h5 class="modal-title text-success" id="addClassModalLabel"><i class="fas fa-plus me-2"></i>Generate Financial Report</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/payments/financial_report" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="startDate" class="form-label">Starting Date</label>
                        <input type="date" class="form-control" id="startDate" name="startDate" required  >
                    </div>
                    <div class="mb-3">
                        <label for="endDate" class="form-label">Ending Date</label>
                        <input type="date" class="form-control" id="endDate" name="endDate" required  >
                    </div>
                   
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-save me-2"></i>Save Class
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Payment Chart
    const paymentCtx = document.getElementById('paymentChart').getContext('2d');
    const paymentChart = new Chart(paymentCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($paymentDates) ?>,
            datasets: [{
                label: 'Payments ($)',
                data: <?= json_encode($paymentAmounts) ?>,
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderColor: 'rgba(78, 115, 223, 1)',
                pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                pointRadius: 3,
                pointHoverRadius: 5,
                fill: true
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$ ' + value.toLocaleString();
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '$ ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>