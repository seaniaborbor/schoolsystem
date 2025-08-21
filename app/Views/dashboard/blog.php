<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>

<div class="container-fluid mt-3 h-100">
    <div class="row">
        <!-- Published Blogs Section -->
        <div class="col-md-12 pt-2">
            <div class="card border-0 bg-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-primary mb-0">List of Published Blogs</h4>
                        <!-- Button to trigger modal -->
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBlogPostModal">
                            <i class="fas fa-plus me-1"></i> New Blog Post
                        </button>
                    </div>
                    <hr>
                    <?php include("partials/tables/blog_table.php") ?> 
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Blog Post Modal -->
<div class="modal fade" id="addBlogPostModal" tabindex="-1" aria-labelledby="addBlogPostModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title text-white" id="addBlogPostModalLabel"><i class="fas fa-pen me-2"></i>Add New Blog Post</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Blog Post Form -->
        <?php include("partials/forms/add_blog_post.php") ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
