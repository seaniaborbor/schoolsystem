<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle" >
        <thead>
            <tr>
                <th>Received By</th>
                <th>Payment For</th>
                <th>Amount Paid ($)</th>
                <th>Received Date</th>
                <th>Receipt</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($paymentLog)): ?>
                <?php foreach ($paymentLog as $index => $log): ?>
                    <tr>
                        <td><?= esc($log['fullName']) ?></td>
                        <td><?= esc($log['reqName']) ?></td>
                        <td><?= esc(number_format((float)$log['pmtAmt'], 2, '.', '')) ?></td>
                        <td><?= date('M d, Y', strtotime($log['pmtRecDate'])) ?></td>
                        <td>
                            <a href="/dashboard/payment/receipt/<?= esc($log['pmtId']) ?>" 
                               class="btn btn-sm btn-outline-primary" 
                               title="Print Receipt">
                                <i class="fa fa-print"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">No payment logs found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

