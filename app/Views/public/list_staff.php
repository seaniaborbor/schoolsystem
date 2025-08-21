<?php $this->extend('public/partials/layout') ?>

<?= $this->section('main') ?>

<!-- Hero Section -->
<section class="hero-section" 
    style="background: linear-gradient(rgba(46, 125, 50, 0.75), rgba(27, 94, 32, 0.75)), url('<?= base_url('public_assets/img/teachers.png') ?>') no-repeat center center / cover; background-attachment: scroll;">
    <div class="hero-content container text-center">
        <h1 class="hero-title text-white">Meet Our Dedicated Staff</h1>
        <p class="text-white">
            At <strong>Christiana Bedell Preparatory School</strong>, our passionate and experienced staff provide a nurturing environment that inspires excellence. 
            With commitment and care, they guide students to grow academically, socially, and spiritually—preparing them to lead with integrity and purpose.
        </p>
    </div>
</section>

<div class="container bg-white mt-3">
    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8 bg-white">
            <div class="row">
                <?php foreach ($staff as $member): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="/public_assets/img/staff/<?= htmlspecialchars($member['profileImg']) ?>" class="card-img-top" alt="<?= htmlspecialchars($member['fullName']) ?>" style="height: 400px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($member['fullName']) ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($member['position']) ?> (<?= htmlspecialchars($member['posCategory']) ?>)</h6>
                                <?php if (!empty($member['qualification'])): ?>
                                    <p class="mb-2"><strong>Qualification:</strong> <?= htmlspecialchars($member['qualification']) ?></p>
                                <?php endif; ?>
                                <p class="card-text"><?= esc(strip_tags(substr($member['profileSummary'], 0, 100))) ?>...</p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                <?= $pager->links() ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4 sidebar">
            <!-- Latest Documents -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="text-success">School Documents</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <?php if (!empty($latest_documents)): ?>
                        <?php foreach ($latest_documents as $doc): ?>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="bi bi-file-earmark-pdf-fill text-danger me-2" style="font-size: 1.2rem;"></i>
                                <a href="<?= base_url('uploads/documents/' . htmlspecialchars($doc['docFile'])) ?>" target="_blank">
                                    <?= htmlspecialchars($doc['docTitle']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item">No documents available</li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- About Our School Card -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="text-success">About Christiana Bedell Preparatory School</h5>
                </div>
                <div class="card-body">
                    <p>
                        Christiana Bedell Preparatory School is committed to providing high-quality education that nurtures academic excellence, character development, and spiritual growth. 
                        Our mission is to empower students to reach their full potential in a safe and supportive learning environment.
                    </p>
                    <a href="<?= base_url('about') ?>" class="btn btn-outline-primary btn-sm">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
