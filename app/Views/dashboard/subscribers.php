<?php $this->extend('dashboard/partials/layout') ?>

<?php
// Helper function to format date as relative time (e.g., "3 days ago")
function timeAgo($datetime) {
    $now = new DateTime();
    $date = new DateTime($datetime);
    $interval = $now->diff($date);

    if ($interval->y > 0) {
        return $interval->y . ' year' . ($interval->y > 1 ? 's' : '') . ' ago';
    } elseif ($interval->m > 0) {
        return $interval->m . ' month' . ($interval->m > 1 ? 's' : '') . ' ago';
    } elseif ($interval->d > 0) {
        return $interval->d . ' day' . ($interval->d > 1 ? 's' : '') . ' ago';
    } elseif ($interval->h > 0) {
        return $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
    } elseif ($interval->i > 0) {
        return $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
    } else {
        return 'just now';
    }
}
?>

<?= $this->section('main') ?>
<div class="container-fluid h-100 py-4">
    <div class="row">
        <!-- Card: Total Subscribers -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-people-fill me-3" style="font-size: 2rem; color: #007bff;"></i>
                    <div>
                        <h5 class="card-title mb-0">Total Subscribers</h5>
                        <h3 class="card-text"><?php echo count($subscribers); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card: Verified Subscribers -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-3" style="font-size: 2rem; color: #28a745;"></i>
                    <div>
                        <h5 class="card-title mb-0">Verified Subscribers</h5>
                        <h3 class="card-text"><?php echo count(array_filter($subscribers, fn($sub) => $sub['emailVerified'] == 1)); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card: Unverified Subscribers -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-x-circle-fill me-3" style="font-size: 2rem; color: #dc3545;"></i>
                    <div>
                        <h5 class="card-title mb-0">Unverified Subscribers</h5>
                        <h3 class="card-text"><?php echo count(array_filter($subscribers, fn($sub) => $sub['emailVerified'] == 0)); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Subscribers Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Subscribers List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="myTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Verification Status</th>
                                    <th>Subscribed</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($subscribers)): ?>
                                    <?php foreach ($subscribers as $subscriber): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($subscriber['id']); ?></td>
                                            <td><?php echo htmlspecialchars($subscriber['email']); ?></td>
                                            <td>
                                                <?php if ($subscriber['emailVerified'] == 1): ?>
                                                    <span class="badge bg-success">Verified</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Unverified</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo timeAgo($subscriber['created_at']); ?></td>
                                            <td>
                                                <a href="/dashboard/subscribers/delete/<?=$subscriber['id']?>" class="btn btn-danger">
                                                        <i class="bi bi-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No subscribers found.</td>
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
<?= $this->endSection() ?>