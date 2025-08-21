<form action="<?= base_url('/dashboard/edit/courses/' . esc($courses_data['courseId'])) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
    <!-- Course Title -->
    <div class="form-group mb-3">
        <label class="form-label"><i class="bi bi-card-heading"></i> Activity Title</label>
        <input type="text" name="courseTitle" value="<?= esc($courses_data['courseTitle']) ?>" 
               class="form-control <?= isset($validation) && $validation->hasError('courseTitle') ? 'is-invalid' : '' ?>" 
               placeholder="Enter course title">
        <?php if (isset($validation) && $validation->hasError('courseTitle')) : ?>
            <div class="invalid-feedback"><?= esc($validation->getError('courseTitle')) ?></div>
        <?php endif; ?>
    </div>

    <!-- Course Image -->
    <div class="form-group mb-3">
        <label class="form-label"><i class="bi bi-image"></i> Activity Image</label>
        <input type="file" name="courseImage" 
               class="form-control <?= isset($validation) && $validation->hasError('courseImage') ? 'is-invalid' : '' ?>">
        <?php if (isset($validation) && $validation->hasError('courseImage')) : ?>
            <div class="invalid-feedback"><?= esc($validation->getError('courseImage')) ?></div>
        <?php endif; ?>
        <small class="text-muted">Current: <?= esc($courses_data['courseImage'] ?? 'No image') ?></small>
    </div>

    <!-- About Course -->
    <div class="form-group mb-3">
        <label class="form-label"><i class="bi bi-text-paragraph"></i> Activity Description</label>
        <textarea id="content" name="aboutCourse" 
                  class="form-control <?= isset($validation) && $validation->hasError('aboutCourse') ? 'is-invalid' : '' ?>"
                  rows="5"><?= $courses_data['aboutCourse']?></textarea>
        <?php if (isset($validation) && $validation->hasError('aboutCourse')) : ?>
            <div class="invalid-feedback"><?= esc($validation->getError('aboutCourse')) ?></div>
        <?php endif; ?>
    </div>

    <!-- Course Category -->
    <div class="form-group mb-3">
        <label class="form-label"><i class="bi bi-tags"></i> Activity Category</label>
        <select class="form-select <?= isset($validation) && $validation->hasError('courseCategory') ? 'is-invalid' : '' ?>" 
                name="courseCategory">
            <option value="">Select category...</option>
            <?php if (isset($all_categories)) : ?>
                <?php foreach ($all_categories as $cat) : ?>
                    <option value="<?= esc($cat['post_category']) ?>" 
                            <?= set_select('courseCategory', $cat['post_category'], $courses_data['courseCategory'] === $cat['post_category']) ?>>
                        <?= esc($cat['post_category']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <?php if (isset($validation) && $validation->hasError('courseCategory')) : ?>
            <div class="invalid-feedback"><?= esc($validation->getError('courseCategory')) ?></div>
        <?php endif; ?>
    </div>


    <!-- Submit -->
    <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update Activity
        </button>
    </div>
</form>