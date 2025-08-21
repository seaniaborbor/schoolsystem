<?php $this->extend('dashboard/partials/layout')?>

<?=$this->section('main')?>
	<div class="container-fluid mt-3">
		<div class="row ">

		<div class="col-md-8  borbder-0 shadow-sm">
			<div class="card">
				<div class="card-header bg-white d-flex justify-content-between">
					<h4 class="text-primary">Edit a published course details</h4>
					<div class="btn-group">
							<!-- Preview Button with eye icon -->
							<a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#coursePreviewModal">
								<i class="bi bi-eye-fill me-1"></i> Preview Course
							</a>
							
							<!-- Back button with arrow-left icon -->
							<a href="/dashboard/courses" class="btn btn-sm btn-outline-secondary">
								<i class="bi bi-arrow-left me-1"></i> Back To Courses
							</a>
					</div>
				</div>
				<div class="card-body">
					<?php include("partials/forms/edit_add_course_post.php")?>
				</div>
			</div>
		</div>

		<div class="col-md-4 pt-2">
			<div class="card shadow-sm bg-white">
				<div class="card-header  text-white">
					<h5 class="text-primary">Deatils of the post you're about to edit</h>
				</div>
				<div class="card-body">
					 <img src="<?= base_url('public_assets/img/cource/' . $courses_data['courseImage']) ?>" class="card-img-top mb-3" style="height: 180px; object-fit: cover;">
					<div class="d-flex text-sm flex-column gap-2">
					<!-- Course Title -->
					<div class="d-flex justify-content-between align-items-center border-bottom pb-2">
						<h6 class="mb-0 text-secondary"><i class="bi bi-card-heading me-2"></i>Course Title</h6>
						<span class="text-sm"><?= esc($courses_data['courseTitle']) ?></span>
					</div>

					<!-- Course Category -->
					<div class="d-flex justify-content-between align-items-center border-bottom pb-2">
						<h6 class="mb-0 text-secondary"><i class="bi bi-tag me-2"></i>Course Category</h6>
						<span class="text-sm"><?= esc($courses_data['courseCategory']) ?></span>
					</div>

					<!-- Created By -->
					<div class="d-flex justify-content-between align-items-center border-bottom pb-2">
						<h6 class="mb-0 text-secondary"><i class="bi bi-person-plus me-2"></i>Created By</h6>
						<span class="text-sm"><?= esc($courses_data['courseCreatedBy'] ?? 'Unknown') ?></span>
					</div>

					<!-- Last Edited By -->
					<div class="d-flex justify-content-between align-items-center border-bottom pb-2">
						<h6 class="mb-0 text-secondary"><i class="bi bi-pencil-square me-2"></i>Last Edited By</h6>
						<span class="text-sm"><?= esc($courses_data['courseUpdatedBy'] ?? 'Unknown') ?></span>
					</div>

					<!-- Created At -->
					<div class="d-flex justify-content-between align-items-center border-bottom pb-2">
						<h6 class="mb-0 text-secondary"><i class="bi bi-calendar-plus me-2"></i>Created At</h6>
						<span class=" text-sm">
							<?= isset($courses_data['courseCreatedAt']) ? date('M d, Y', strtotime($courses_data['courseCreatedAt'])) : 'N/A' ?>
						</span>
					</div>

					<!-- Last Edited At -->
					<div class="d-flex justify-content-between align-items-center border-bottom pb-2">
						<h6 class="mb-0 text-secondary"><i class="bi bi-calendar-check me-2"></i>Last Edited At</h6>
						<span class="text-sm">
							<?= isset($courses_data['courseLastUpdatedAt']) ? date('M d, Y', strtotime($courses_data['courseLastUpdatedAt'])) : 'N/A' ?>
						</span>
					</div>
				</div>
				</div>
			</div>
		</div>


	</div>
	</div>


<!-- Preview Modal -->
<div class="modal fade" id="coursePreviewModal" tabindex="-1" aria-labelledby="coursePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white" id="coursePreviewModalLabel">Course Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Embed the course using an iframe -->
                <iframe src="/extra_curriculum/<?= esc($courses_data['courseId']) ?>" 
                        frameborder="0" 
                        style="width: 100%; height: 70vh;"
                        allowfullscreen>
                </iframe>
            </div>
            <div class="modal-footer">
				<a href="/courses/<?= esc($courses_data['courseId']) ?>" class="btn btn-info" target="_blank">
					Open in New Tab
                </a>
				<button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?=$this->endSection()?>