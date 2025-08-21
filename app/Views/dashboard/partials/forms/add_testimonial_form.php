<!-- Info Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-body text-center p-4">
                <h4 class="text-purple mb-3"><i class="bi bi-info-circle-fill me-2"></i>About  Testimonials</h4>
                <p class="text-secondary">
                   "Testimonials showcase experiences and reflections shared by our students, alumni, and faculty members about their academic journey,
                    campus life, and institutional support.
                    These authentic voices help prospective students and visitors understand the transformative impact of our learning community."
                </p>
                <button type="button" class="btn btn-outline-secondary mt-3" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Dismiss
                </button>
            </div>
        </div>
    </div>
</div>


        <form action="<?= base_url('dashboard/testimonials') ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

            <div class="mb-3">
                <label class="form-label  fw-semibold"><i class="bi bi-person-fill me-1"></i>Customer's Name</label>
                <input type="text" name="customer_name" value="<?= esc(set_value('customer_name')) ?>" class="form-control">
                <?php if (isset($validation) && $validation->hasError('customer_name')): ?>
                    <small class="text-danger"><?= $validation->getError('customer_name') ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label  fw-semibold"><i class="bi bi-briefcase-fill me-1"></i>Customer's Title <small class="text-muted">(e.g., CEO, Engineer)</small></label>
                <input type="text" name="customer_title" value="<?= esc(set_value('customer_title')) ?>" class="form-control">
                <?php if (isset($validation) && $validation->hasError('customer_title')): ?>
                    <small class="text-danger"><?= $validation->getError('customer_title') ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label  fw-semibold"><i class="bi bi-chat-quote-fill me-1"></i>Customer Testimonial <small class="text-muted">(what the customer said)</small></label>
                <textarea name="customer_testimoney" rows="4" class="form-control"><?= esc(set_value('customer_testimoney')) ?></textarea>
                <?php if (isset($validation) && $validation->hasError('customer_testimoney')): ?>
                    <small class="text-danger"><?= $validation->getError('customer_testimoney') ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="form-label  fw-semibold"><i class="bi bi-camera-fill me-1"></i>Customer's Picture</label>
                <input type="file" name="customer_pic" class="form-control">
                <?php if (isset($validation) && $validation->hasError('customer_pic')): ?>
                    <small class="text-danger"><?= $validation->getError('customer_pic') ?></small>
                <?php endif; ?>
            </div>
<div class="row">
    <div class="col-md-6">
 <button type="submit" class="btn btn-purple text-white w-100 fw-semibold">
                Submit Testimonial
            </button>
    </div>
</div>
           
        </form>