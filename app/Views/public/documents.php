<?php $this->extend('public/partials/layout') ?>

<?= $this->section('main') ?>

<!-- Documents Hero Section -->
<section class="py-5" 
    style="background: linear-gradient(rgba(42, 75, 124, 0.85), rgba(26, 54, 95, 0.4)), url('<?= base_url('public_assets/img/shelf.png') ?>') no-repeat center center/cover;">
    <div class="hero-content container text-center text-white">
        <h1 class="hero-title display-5 text-white fw-bold mb-3">Christiana Bedell School Documents</h1>
        <p class="hero-subtitle lead mb-0" style="max-width: 700px; margin: 0 auto;">
            Access official school documents including admission forms, academic calendars, vocational program guides, and parent resources.
        </p>
    </div>
</section>

<!-- Documents List Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h4 class="mb-4 text-primary">Available Documents</h4>
                <?php if (!empty($documents) && is_array($documents)) : ?>
                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        <?php foreach ($documents as $doc) : ?>
                            <?php
                            // Dynamic icon based on document type
                            $icon = 'bi-file-earmark-pdf-fill text-danger';
                            $titleLower = strtolower($doc['docTitle']);
                            if (strpos($titleLower, 'form') !== false) {
                                $icon = 'bi-file-earmark-text-fill text-primary';
                            } elseif (strpos($titleLower, 'calendar') !== false) {
                                $icon = 'bi-calendar-date-fill text-warning';
                            } elseif (strpos($titleLower, 'handbook') !== false) {
                                $icon = 'bi-journal-bookmark-fill text-info';
                            }
                            ?>
                            <div class="col">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="bi <?= $icon ?> fs-3 me-3"></i>
                                            <div>
                                                <h6 class="mb-1"><?= esc($doc['docTitle']) ?></h6>
                                                <small class="text-muted"><?= esc($doc['docDescription']) ?></small>
                                            </div>
                                        </div>
                                        <div class="mt-auto">
                                            <a href="<?= base_url('/public_assets/documents/' . esc($doc['docFile'])) ?>" 
                                               class="btn btn-primary btn-sm w-100 w-md-auto d-flex align-items-center justify-content-center gap-2 py-2"
                                               download="<?= esc($doc['docTitle']) ?>" download>
                                                <i class="bi bi-download"></i>
                                                <span>Download</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-4">
                            <p class="text-muted mb-0">No documents available at this time.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Pagination -->
                <?php if (!empty($documents) && is_array($documents)) : ?>
                    <div class="mt-4 d-flex justify-content-center">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>