<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>

<!-- GLightbox CSS -->
<link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">

<div class="container-fluid h-100 py-5">
    
    <div class="row">
        <div class="col-md-12">
             <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-primary"><i class="fa fa-images"></i> Gallery Images</h4>
                <!-- Button to trigger modal -->
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadImageModal">
                    <i class="fa fa-upload"></i> Upload New Image
                </button>
            </div>
            <hr>
            <div class="card border-0 mt-4 bg-white">
                <div class="card-body">
                    <div class="row">
                         <?php if (!empty($images) && is_array($images)) : ?>
                                <?php foreach ($images as $image) : ?>
                                    <div class="col-md-3 mb-4 d-flex">
                                        <div class="card shadow-sm border-0 animate__animated animate__fadeInUp w-100 d-flex flex-column" style="overflow: hidden;">
                                            <a href="<?= base_url('uploads/gallery/' . $image['galImgPic']) ?>" class="glightbox" data-gallery="gallery">
                                                <div class="image-container w-100" style="height: 250px; overflow: hidden; display: flex; justify-content: center; align-items: center;">
                                                    <img src="<?= base_url('uploads/gallery/' . $image['galImgPic']) ?>"
                                                        alt="Gallery Image"
                                                        style="height: 100%; width: auto; object-fit: cover; object-position: center;"
                                                        class="img-fluid w-100 rounded-top-3">
                                                </div>
                                            </a>
                                            <div class="card-body d-flex flex-column justify-content-between flex-grow-1">
                                                <div class="col-md-12">
                                                    <p class="card-text"><?= esc($image['galImgDescription']) ?></p>
                                                </div>
                                                <div class="row mt-2 pt-2 border-top">
                                                    <div class="col-md-8">
                                                        <p>
                                                            <small class="text-muted mt-auto">
                                                                By <?= esc($image['galImgPicCreatedBy']) ?> on 
                                                                <?= date('M d, Y', strtotime($image['galImgPicCreatedAt'])) ?>
                                                            </small>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <a href="/dashboard/delete/gallery/<?=esc($image['galImgId'])?>" class="btn btn-primary btn-sm">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="col-12">
                                    <div class="alert alert-info text-center" role="alert">
                                        No images found in the gallery.
                                    </div>
                                </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        <?= $pager->links() ?>
    </div>
</div>

<!-- Upload Image Modal -->
<div class="modal fade" id="uploadImageModal" tabindex="-1" aria-labelledby="uploadImageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="uploadImageModalLabel">
            <i class="fa fa-upload"></i> Upload New Gallery Image
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="/dashboard/gallery/store" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group mb-3">
                <label for="galImgPic">Choose Image <small class="text-muted">(JPG, PNG only)</small></label>
                <input type="file" name="galImgPic" id="galImgPic" class="form-control" accept="image/*" required>
                <small class="form-text text-muted">Max 2MB</small>
                <div class="mt-2">
                    <img id="preview" src="#" alt="Image Preview" class="img-fluid d-none rounded shadow-sm" style="max-height: 200px;">
                </div>
            </div>

            <div class="form-group mb-4">
                <label for="galImgDescription">Description/Caption</label>
                <textarea name="galImgDescription" id="galImgDescription" class="form-control" rows="3"></textarea>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> Upload Image
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Image preview script -->
<script>
    document.getElementById("galImgPic").onchange = function (event) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById("preview");
            preview.src = URL.createObjectURL(file);
            preview.classList.remove("d-none");
        }
    };
</script>

<!-- GLightbox JS -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<script>
    // Init GLightbox
    const lightbox = GLightbox({
        selector: '.glightbox'
    });
</script>

<?= $this->endSection() ?>
