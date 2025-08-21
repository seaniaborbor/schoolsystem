<!-- Info Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-sm">
      <div class="modal-body text-center p-4">
        <h4 class="text-primary mb-3"><i class="bi bi-info-circle-fill me-2"></i>About Category</h4>
        <p class="text-secondary">
          The Category feature allows you to label and group your portfolio and blog posts categorically.
        </p>
        <button type="button" class="btn btn-outline-secondary mt-3" data-bs-dismiss="modal">
          <i class="bi bi-x-circle"></i> Dismiss
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Add Category Form -->
<div class="modal-content border-0 shadow-sm">
  <div class="modal-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="text-primary"><i class="bi bi-plus-circle me-2"></i>Add New Post Category</h4>
      <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#categoryModal" title="Learn about categories">
        <i class="bi bi-question-circle"></i>
      </button>
    </div>

    <form action="<?= base_url('dashboard/category') ?>" method="post" autocomplete="off">
      <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

      <!-- Category Name -->
      <div class="form-group mb-3">
        <label for="post_category" class="form-label">
          <i class="bi bi-tag-fill text-primary me-1"></i>Category Name
        </label>
        <input type="text" id="post_category" name="post_category" value="<?= set_value('post_category') ?>" class="form-control" placeholder="Enter category name">
        <?php if (isset($category_validation) && $category_validation->hasError('post_category')) : ?>
          <div class="text-danger small mt-1"><?= $category_validation->getError('post_category') ?></div>
        <?php endif; ?>
      </div>

      <!-- Description -->
      <div class="form-group mb-3">
        <label for="description" class="form-label">
          <i class="bi bi-card-text text-primary me-1"></i>Category Description
        </label>
        <textarea id="description" name="description" class="form-control" rows="3" placeholder="Provide a clear and meaningful description"><?= set_value('description') ?></textarea>
        <?php if (isset($category_validation) && $category_validation->hasError('description')) : ?>
          <div class="text-danger small mt-1"><?= $category_validation->getError('description') ?></div>
        <?php endif; ?>
      </div>

      <!-- Submit Button -->
      <button class="btn btn-success mt-3">
        <i class="bi bi-check-circle me-1"></i> Submit Category
      </button>
    </form>
  </div>
</div>
