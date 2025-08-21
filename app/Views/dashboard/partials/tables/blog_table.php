<div class="row">
    <?php if (!empty($all_blogs)): ?>
        <?php foreach ($all_blogs as $bp): ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card h-100 border-0 shadow rounded-4 overflow-hidden">
                    <!-- Blog Image -->
                    <img src="<?= base_url('public_assets/img/blog/' . esc($bp['featureImg'])) ?>" 
                         class="card-img-top" 
                         style="height: 200px; object-fit: cover;" 
                         alt="<?= esc($bp['title']) ?>">

                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <!-- Title -->
                        <h5 class="card-title fw-bold mb-2"><?= esc($bp['title']) ?></h5>

                        <!-- Meta Information -->
                        <div class="mb-3 text-muted small">
                            <div><?= esc(date('F j, Y', strtotime($bp['createdAt']))) ?></div>
                            <?php if (!empty($bp['author'])): ?>
                                <div>By <?= esc($bp['author']) ?></div>
                            <?php endif ?>
                            <?php if (!empty($bp['category'])): ?>
                                <div>Category: <?= esc($bp['category']) ?></div>
                            <?php endif ?>
                        </div>

                        <!-- Short Description -->
                        <?php if (!empty($bp['excerpt'])): ?>
                            <p class="card-text small text-muted mb-3"><?= esc(character_limiter(strip_tags($bp['excerpt']), 100)) ?></p>
                        <?php endif ?>

                        <!-- Action Buttons -->
                       <div class="row">
                        <div class="col-6">
                             <div class="btn-group">
                            <a href="<?= base_url('/dashboard/edit/blog/' . esc($bp['id'])) ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                        </div>
                        </div>
                       </div>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-light border text-center p-4">
                <i class="bi bi-exclamation-circle me-2"></i> No blog posts found.
            </div>
        </div>
    <?php endif ?>
</div>

<!-- Pagination -->
<?php if ($pager): ?>
    <div class="mt-5 d-flex justify-content-center">
        <?= $pager->links() ?>
    </div>
<?php endif ?>
