<!-- when the preview button is clicked, I want the a modal to pop up loading /extra_curriculum/$course['courseId] -->
<div class="row g-4">
    <?php if (isset($aall_courses) && !empty($aall_courses)) : ?>
        <?php foreach ($aall_courses as $index => $course): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <!-- Card Image -->
                    <div class="position-relative">
                        <img src="<?= base_url('public_assets/img/cource/' . esc($course['courseImage'])) ?>" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover;" 
                             alt="<?= esc($course['courseTitle']) ?>">
                    </div>
                    
                    <div class="card-body d-flex flex-column p-4">
                        <!-- Course Title -->
                        <h5 class="card-title text-dark fw-medium mb-2"><?= esc($course['courseTitle']) ?></h5>
                        
                        <!-- Course Metadata -->
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-primary">
                                <i class="fas fa-tag me-1"></i><?= esc($course['courseCategory']) ?>
                            </span>
                        </div>
                        
                        <!-- Posted Date -->
                        <p class="card-text mt-auto mb-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt me-1"></i>
                                Posted on <?= date('M d, Y', strtotime($course['courseCreatedAt'])) ?>
                            </small>
                        </p>
                        
                    </div>
                        <!-- Action Buttons -->
                        <div class=" card-footer" >
                            <a href="<?= base_url('/dashboard/edit/courses/' . esc($course['courseId'])) ?>" 
                               class="btn btn-sm btn-outline-warning" 
                               title="Edit Course">
                                <i class="fas fa-edit me-2"></i>
                            </a>
                        </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-book-open text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3 mb-2">No Courses Available</h5>
                <p class="text-muted mb-3">Start by creating a new course.</p>
                <a href="<?= base_url('dashboard/courses/new') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Create New Course
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    <?= $pager->links() ?? '' ?>
</div>

<?= $this->section('scripts') ?>
<script>
function confirmDelete(courseId) {
    if (confirm('Are you sure you want to delete this course?')) {
        window.location.href = '<?= base_url('dashboard/courses/delete/') ?>' + courseId;
    }
}
</script>