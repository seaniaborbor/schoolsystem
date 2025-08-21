<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php if (isset($all_categories) && count($all_categories)): ?>
        <?php foreach ($all_categories as $cate): ?>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <!-- Clickable Card Body -->
                    <a href="#category-<?= $cate['id'] ?>" 
                       data-fancybox 
                       data-type="inline" 
                       class="text-decoration-none text-reset d-flex flex-column h-100">
                        <div class="card-body text-center p-4 flex-grow-1">
                            <h5 class="card-title mb-3"><?= esc($cate['post_category']) ?></h5>
                            <p class="card-text text-muted small">
                                <?= esc($cate['description']) ?>
                            </p>
                        </div>
                    </a>
                      <!-- Card Footer with Delete Button -->
                        <div class="card-footer bg-white border-0 text-center pb-3">
                            <a class="btn btn-outline-danger rounded-circle "  href="/dashboard/category/delete/<?= esc($cate['id']) ?>"
                                <i class="bi bi-trash"></i> <i class="fa fa-trash"></i>
                            </a>
                        </div>
                </div>
                
                <!-- Lightbox Content -->
                <div id="category-<?= $cate['id'] ?>" style="display: none; max-width: 600px; padding: 2rem;">
                    <h4 class="mb-3"><?= esc($cate['post_category']) ?></h4>
                    <p><?= esc($cate['description']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-light border text-center py-3">
                No categories found
            </div>
        </div>
    <?php endif; ?>
</div>