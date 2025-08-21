   <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h5 class="card-title text-muted">Expected Income</h5>
                    <h3 class="fw-bold text-danger">USD <?= number_format($total_to_be_paid_usd, 2) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h5 class="card-title text-muted">Generated Income</h5>
                    <h3 class="fw-bold text-success">USD <?= number_format($total_paid_usd, 2) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h5 class="card-title text-muted">Revenue In Dept</h5>
                    <h3 class="fw-bold text-danger">USD <?= number_format($total_to_be_paid_usd-$total_paid_usd, 2) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Payment Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header white text-white">
            <h5 class="mb-0 text-white">Individual Student Balances</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered m-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th class="text-end">Amount Paid (usd)</th>
                            <th class="text-end">Balance (usd)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students_usd)) : ?>
                            <?php foreach ($students_usd as $index => $student): 
                                $balance = $total_to_be_paid_usd - $student['total_paid'];
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= esc($student['studentName']) ?></td>
                                    <td class="text-end text-success fw-bold">
                                        <?= number_format($student['total_paid'], 2) ?>
                                    </td>
                                    <td class="text-end <?= $balance > 0 ? 'text-danger' : 'text-success' ?> fw-bold">
                                        <?= number_format($balance, 2) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No students found for this class and year.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>