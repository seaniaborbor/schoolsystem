<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="container-fluid h-100 mt-3">
    <div class="row h-100  g-4">

    <!-- Category List -->
    <div class="col-md-8">
        <div class="card border-0 ">
            <div class="card-body">
                <h4 class="text-primary mb-4">
                    <i class="bi bi-folder-fill me-2"></i>Post Categories
                </h4>
                <?php include('partials/tables/categories_table.php') ?>
            </div>
        </div>
    </div>

    <!-- Add New Category -->
    <div class="col-md-4">
        <?php include('partials/forms/add_category_form.php') ?>     
	</div>

</div>
</div>
<?= $this->endSection() ?>
