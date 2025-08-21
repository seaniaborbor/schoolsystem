<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>

<div class="container-fluid h-100">
<div class="row mt-3">

    <!-- Blog Edit Form Section -->
    <div class="col-md-8 pt-2 ">
        <h4 class="mb-3 text-primary">
            <i class="bi bi-pencil-square"></i> Edit Post
        </h4>
        <div class="card shadow-sm">
            <div class="card-body">
                <?php include('partials/forms/edit_blog_form.php') ?>
            </div>
        </div>
    </div>

    <!-- Blog Post Summary Section -->
    <div class="col-md-4 pt-2">
        <div class="card bg-white shadow-sm">
            <div class="card-header">
                <h5 class="mb-4 text-primary"><i class="bi bi-info-circle"></i> Post Summary</h5>
            </div>
            <div class="card-body">

                <div class="mb-3 border-bottom pb-2">
                    <h6 class="mb-1"><i class="bi bi-type"></i> Post Title</h6>
                    <p class="mb-0"><?= esc($blog_data['title']) ?></p>
                </div>

                <div class="mb-3 border-bottom pb-2">
                    <h6 class="mb-1"><i class="bi bi-calendar-event"></i> Created Date</h6>
                    <p class="mb-0"><?= esc($blog_data['createdAt']) ?></p>
                </div>

                <div class="mb-3 border-bottom pb-2">
                    <h6 class="mb-1"><i class="bi bi-tags"></i> Category</h6>
                    <p class="mb-0"><?= esc($blog_data['category']) ?></p>
                </div>

                <div class="alert alert-warning small">
                    <i class="bi bi-exclamation-circle"></i>
                    You must choose the blog category in order for it to be edited.
                    If you've forgotten the previous category, check the summary above.
                </div>

                <div class="mb-3 border-bottom pb-2">
                    <h6 class="mb-2"><i class="bi bi-image"></i> Post Image</h6>
                    <img src="<?= base_url('public_assets/img/blog/' . esc($blog_data['featureImg'])) ?>" 
                         class="img-fluid rounded img-thumbnail shadow">
                </div>

                <div class="mb-3">
                    <div class="btn-group">
                        <!-- Preview Button -->
                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#previewBlogModal">
                            <i class="fa fa-eye"></i> Preview
                        </button>
                        <a href="/dashboard/delete/blog/<?=$blog_data['id']?>" class="btn btn-primary">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
</div>

<!-- Blog Preview Modal -->
<div class="modal fade" id="previewBlogModal" tabindex="-1" aria-labelledby="previewBlogModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title tex-white" id="previewBlogModalLabel">
            <i class="bi bi-eye"></i> Preview: <?= esc($blog_data['title']) ?>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- Blog Title -->
        <h3 class="text-dark"><?= esc($blog_data['title']) ?></h3>
        <p class="text-muted mb-3"><i class="bi bi-tags"></i> <?= esc($blog_data['category']) ?> 
            | <i class="bi bi-calendar-event"></i> <?= esc($blog_data['createdAt']) ?>
        </p>

        <!-- Blog Image -->
        <?php if (!empty($blog_data['featureImg'])): ?>
            <div class="mb-3 text-center">
                <img src="<?= base_url('public_assets/img/blog/' . esc($blog_data['featureImg'])) ?>" 
                     class="img-fluid rounded shadow" alt="Blog Image">
            </div>
        <?php endif; ?>

        <!-- Blog Body -->
        <div class="mt-3">
            <?= $blog_data['postbody'] ?> <!-- don’t escape HTML so formatting stays -->
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Close
        </button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
