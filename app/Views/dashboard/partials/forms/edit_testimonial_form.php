<!-- Info Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-body text-center p-4">
                <h4 class="text-purple mb-3"><i class="bi bi-info-circle-fill me-2"></i>About Customer Testimonials</h4>
                <p class="text-secondary">
                    Customer testimonials are feedback from happy clients that showcase the value of your services. They help build credibility and trust with new visitors.
                </p>
                <button type="button" class="btn btn-primary mt-3" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Dismiss
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Testimonial Form -->
<div class="modal-content border-0   bg-white">
    <div class="modal-body">
        <form action="<?= base_url('dashboard/edit/testimonials/' . esc($a_testimonial['id'])) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label text-purple fw-semibold"><i class="bi bi-person-fill me-1"></i> Customer's Name</label>
                <input type="text" name="customer_name" value="<?= esc($a_testimonial['customer_name']) ?>" class="form-control border-purple">
                <?php if (isset($validation) && $validation->hasError('customer_name')) : ?>
                    <small class="text-danger"><?= $validation->getError('customer_name') ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label text-purple fw-semibold">
                    <i class="bi bi-briefcase-fill me-1"></i> Customer Title <small class="text-muted">(e.g., Engineer, CEO, Client)</small>
                </label>
                <input type="text" name="customer_title" value="<?= esc($a_testimonial['customer_title']) ?>" class="form-control border-purple">
                <?php if (isset($validation) && $validation->hasError('customer_title')) : ?>
                    <small class="text-danger"><?= $validation->getError('customer_title') ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label text-purple fw-semibold"><i class="bi bi-chat-left-text-fill me-1"></i> Testimonial</label>
                <textarea name="customer_testimoney" rows="4" class="form-control border-purple"><?= esc($a_testimonial['customer_testimoney']) ?></textarea>
                <?php if (isset($validation) && $validation->hasError('customer_testimoney')) : ?>
                    <small class="text-danger"><?= $validation->getError('customer_testimoney') ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="form-label text-purple fw-semibold"><i class="bi bi-image-fill me-1"></i> Update Customer Picture</label>
                <input type="file" name="customer_pic" class="form-control border-purple">
                <?php if (isset($validation) && $validation->hasError('customer_pic')) : ?>
                    <small class="text-danger"><?= $validation->getError('customer_pic') ?></small>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <button type="submit" class="btn btn-info text-white w-100 fw-semibold">
                        <i class="bi bi-save"></i> Update Testimonial
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
