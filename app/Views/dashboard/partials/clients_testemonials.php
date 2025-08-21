<div class="row g-4">
    <?php if (isset($all_testimonials) && count($all_testimonials)): ?>
        <?php foreach ($all_testimonials as $testi): ?>
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <!-- Profile Image -->
                    <div class="ratio ratio-4x3 bg-light">
                        <img src="<?= base_url('public_assets/img/testimonials/' . esc($testi['customer_pic'], 'url')) ?>" 
                             class="img-fluid object-fit-cover"
                             alt="<?= esc($testi['customer_name']) ?>">
                    </div>
                    
                    <!-- Card Body -->
                    <div class="card-body text-center px-3 py-4">
                        <h6 class="fw-bold text-primary mb-2"><?= esc($testi['customer_name']) ?></h6>
                        <p class="text-muted small mb-3"><?= esc($testi['customer_title']) ?></p>
                        <p class="small text-dark mb-0">
                            <i class="bi bi-quote text-primary opacity-25 fs-4"></i>
                            <?= esc($testi['customer_testimoney']) ?>
                        </p>
                    </div>
                    
                    <!-- Card Footer -->
                    <div class="card-footer bg-transparent border-top-0 py-3 text-center">
                        <a href="<?= base_url('dashboard/edit/testimonials/' . $testi['id']) ?>" 
                           class="btn btn-sm btn-outline-primary rounded-pill px-3"
                           title="Edit Testimonial">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-light border text-center py-4">
                <i class="bi bi-chat-square-quote fs-4 text-muted d-block mb-2"></i>
                No testimonials found
            </div>
        </div>
    <?php endif; ?>
</div>