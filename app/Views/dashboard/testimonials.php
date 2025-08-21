<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="container-fluid h-100 mt-4">
    <div class="row g-4">

        <!-- Header with Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary fw-bold mb-0">
                <i class="fa fa-quote-left"></i> Alumni Testimonials
            </h4>
            <button class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#testimonialModal">
                <i class="fa fa-plus me-1"></i> Add Testimonial
            </button>
        </div>

        <!-- Testimonials List -->
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <?php include('partials/clients_testemonials.php') ?>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal for Add Testimonial -->
<div class="modal fade" id="testimonialModal" tabindex="-1" aria-labelledby="testimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title text-white" id="testimonialModalLabel">
                    <i class="fa fa-pen"></i> Add Testimonial
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php include('partials/forms/add_testimonial_form.php') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
