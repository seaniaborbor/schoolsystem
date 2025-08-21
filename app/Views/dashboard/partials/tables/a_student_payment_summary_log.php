<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Requirement Name</th>
                <th>Amount To Pay ($)</th>
                <th>Total Amount Paid ($)</th>
                <th>Balance ($)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($paymentSummary)): ?>
                <?php foreach ($paymentSummary as $index => $summary): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= esc($summary['reqName']) ?></td>
                        <td><?= esc(number_format((float)$summary['reqCost'], 2, '.', '').' '.$summary['reqCurrency']) ?></td>
                        <td><?= esc(number_format((float)$summary['totalPaid'], 2, '.', '').' '.$summary['reqCurrency']) ?></td>
                        <td>
                            <?= esc(number_format((float)($summary['reqCost'] - $summary['totalPaid']), 2, '.', '').' '.$summary['reqCurrency']) ?>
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
