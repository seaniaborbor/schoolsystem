<?php $this->extend('public/partials/layout') ?>

<?= $this->section('main') ?>

<!-- Hero Section -->
<section class="hero-section" 
style="background: linear-gradient(rgba(46, 125, 50, 0.71), rgba(27, 94, 32, 0.71)), url('<?= base_url('public_assets/img/courses_background.jpg') ?>') no-repeat center center/cover;">
    <div class="hero-content container text-center">
        <h1 class="hero-title text-white">Upcoming Events at Caleb Children Center</h1>
        <p class="text-white">
            Discover the exciting activities and programs happening at our school. Join us for these special events designed for our students, parents, and community!
        </p>
    </div>
</section>

<!-- Events Section -->
<section class="container py-5">
    <div class="row g-4">
        <?php if (!empty($upcoming_events) && is_array($upcoming_events)) : ?>
            <?php foreach ($upcoming_events as $event) : ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body">
                            <h5 class="card-title text-success"><?= esc($event['eventTitle']) ?></h5>
                            <p class="card-subtitle text-muted mb-2">
                                <i class="bi text-success bi-calendar-event me-1"></i><?= date('F j, Y', strtotime($event['eventDate'])) ?> |
                                <i class="bi text-success bi-clock me-1"></i><?= date('g:i A', strtotime($event['eventTime'])) ?>
                            </p>
                            <p class="mb-1"><strong>Location:</strong> <?= esc($event['eventVenue']) ?></p>
                            <p class="mb-2"><?= esc($event['eventSubject']) ?></p>
                            <button class="btn btn-outline-success btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#eventDetail<?= $event['eventId'] ?>">
                                View Details
                            </button>
                            <div class="collapse mt-2" id="eventDetail<?= $event['eventId'] ?>">
                                <div class="card card-body bg-light border-0">
                                    <?= nl2br(($event['eventDetail'])) ?>
                                    <?php if (!empty($event['eventContact'])) : ?>
                                        <p class="mt-2"><strong>Contact:</strong> <?= esc($event['eventContact']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end text-muted small">
                            Posted on <?= date('M d, Y', strtotime($event['eventCreatedAt'])) ?>
                        </div>
                    </div>                    
                </div>
            <?php endforeach; ?>
             <div class="mt-5 d-flex justify-content-center">
                <?= $pager->links() ?>
            </div>
        <?php else : ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-calendar-x"></i> No upcoming events scheduled. Check back soon for updates!
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>