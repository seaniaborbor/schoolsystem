<?php $this->extend('public/partials/layout') ?>

<?= $this->section('main') ?>

<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(rgba(42, 75, 124, 0.6), rgba(42, 75, 124, 0.6)), url('<?= base_url('/public_assets/img/program-business.jpg') ?>') no-repeat center center/cover;">
    <div class="hero-content container text-center">
        <h1 class="hero-title text-white">Verify Payment Receipt</h1>
        <p class="hero-subtitle text-white" style="max-width: 700px; margin: 0 auto;">
            Use your child's Student Reference ID to verify their payment receipt. Follow the instructions below carefully.
        </p>
    </div>
</section>

<!-- Verify Receipt Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <!-- Main Section -->
            <div class="col-md-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h3 class="mb-3">How to Verify a Payment Receipt</h3>
                        <p class="text-muted mb-4">Enter your child's Student Reference ID to access their payment history. The ID must be entered exactly as shown on official documents.</p>
                        <ol class="list-group list-group-numbered mb-4">
                            <li class="list-group-item">
                                <strong>Find the Student Reference ID</strong>: Check your child's admission letter, report card, or payment receipt for their unique ID. It looks like <code>25-005B55C4</code> (2 digits, a hyphen, and 8 letters or numbers).
                            </li>
                            <li class="list-group-item">
                                <strong>Enter the ID Correctly</strong>: Type the ID into the form below, including the hyphen (<code>-</code>), with no spaces. The ID is case-sensitive, so match uppercase and lowercase letters exactly (e.g., <code>25-005B55C4</code>, not <code>25-005b55c4</code>).
                            </li>
                            <li class="list-group-item">
                                <strong>Submit the Form</strong>: Click the <strong>Verify Receipt</strong> button to view the payment log. If an error appears, check the ID and try again.
                            </li>
                        </ol>

                        <!-- Verify Form -->
                        <form action="/verifypayment" method="get" class="mt-4">
                            <div class="mb-3">
                                <label for="childRefId" class="form-label fw-bold">Student Reference ID</label>
                                <input type="text" class="form-control" id="childRefId" name="rfc" 
                                       minlength="12" maxlength="12" required 
                                       pattern="[0-9]{2}-[A-Za-z0-9]{8}" 
                                       placeholder="e.g., 25-005B55C4" 
                                       title="Enter a valid Student Reference ID (e.g., 25-005B55C4). Use 2 digits, a hyphen, and 8 letters or numbers, with no spaces.">
                                <div class="form-text">
                                    Example: <code>25-005B55C4</code><br>
                                    <strong>Note</strong>: The ID is case-sensitive and must include the hyphen (<code>-</code>). Do not add spaces. If your ID looks different (e.g., shorter), contact the registrar.
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary px-4">Verify Receipt</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="mb-3">Need Assistance?</h5>
                        <p>If you can’t find the Student Reference ID or have trouble verifying the receipt, contact our registrar’s office for help.</p>
                        <a href="mailto:registrar@cbps.edu" class="btn btn-outline-primary w-100">
                            <i class="bi bi-envelope"></i> Email Registrar
                        </a>
                        <a href="tel:+231770000000" class="btn btn-outline-success w-100 mt-2">
                            <i class="bi bi-telephone"></i> Call Registrar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (isset($errorMsg)) : ?>
    <!-- Error Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="errorModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i> Error
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?= esc($errorMsg) ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trigger the modal with JavaScript -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            errorModal.show();
        });
    </script>
<?php endif; ?>

<?= $this->endSection() ?>