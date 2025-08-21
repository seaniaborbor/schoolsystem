<?php $this->extend('public/partials/layout') ?>

<?= $this->section('main') ?>

<!-- Gallery Hero Section -->
<section class="gallery-hero py-5" 
style="background: linear-gradient(rgba(42, 75, 124, 0.6), rgba(42, 75, 124, 0.6)), url('<?=base_url('/public_assets/img/gallery.PNG')?>') no-repeat center center/cover;">
    <div class="container text-center text-white">
        <h1 class="display-4 text-white fw-bold mb-4">Christiana Bedell in Pictures</h1>
        <p class="lead" style="max-width: 700px; margin: 0 auto;">
            Discover our vibrant learning community through photos of academic pursuits, vocational training, and campus life - where theory meets practical skills.
        </p>
        <div class="mt-4">
            <a href="/admission" class="btn btn-primary btn-lg mx-2">Admission</a>
            <a href="/extra_curriculum" class="btn btn-outline-light rounded-pill btn-lg mx-2">Vocational Training</a>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <?php if (!empty($gallery_images) && is_array($gallery_images)) : ?>
                <?php foreach ($gallery_images as $image) : ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card shadow-sm border-0 h-100">
                            <a href="<?= base_url('uploads/gallery/' . esc($image['galImgPic'])) ?>" class="glightbox" data-gallery="school-gallery" data-title="<?= esc($image['galImgDescription']) ?>">
                                <img src="<?= base_url('uploads/gallery/' . esc($image['galImgPic'])) ?>" class="card-img-top img-fluid" alt="Caleb Children Center Activity" style="height: 200px; object-fit: cover;">
                            </a>
                            <div class="card-body">
                                <p class="card-text small text-muted"><?= esc($image['galImgDescription']) ?></p>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;">
                                    <i class="bi bi-calendar-event me-1"></i> <?= date('M d, Y', strtotime($image['galImgPicCreatedAt'])) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="bi bi-images"></i> Our gallery is currently being updated. Check back soon to see photos of our students learning and growing!
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-5 d-flex justify-content-center">
            <?= $pager->links() ?>
        </div>
    </div>
</section>

<!-- GLightbox CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    const lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        descPosition: 'bottom'
    });
</script>

<?= $this->endSection() ?>