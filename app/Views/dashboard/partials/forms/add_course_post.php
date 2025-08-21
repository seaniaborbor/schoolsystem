<form action="<?= base_url('/dashboard/courses') ?>" method="post" enctype="multipart/form-data">
<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
    <div class="form-group mb-3">
        <label class="form-label"><i class="bi bi-card-heading"></i> activity Title</label>
        <input type="text" name="courseTitle" value="<?= esc(set_value('courseTitle')) ?>" class="form-control <?= isset($validation) && $validation->hasError('courseTitle') ? 'is-invalid' : '' ?>">
        <?php if (isset($validation) && $validation->hasError('courseTitle')) : ?>
            <div class="invalid-feedback"><?= esc($validation->getError('courseTitle')) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group mb-3">
        <label class="form-label"><i class="bi bi-image-alt"></i> Activity Image</label>
        <input type="file" name="courseImage" class="form-control <?= isset($validation) && $validation->hasError('courseImage') ? 'is-invalid' : '' ?>">
        <?php if (isset($validation) && $validation->hasError('courseImage')) : ?>
            <div class="invalid-feedback"><?= esc($validation->getError('courseImage')) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group mb-3">
        <label class="form-label"><i class="bi bi-text-paragraph"></i> About activity</label>
        <textarea id="content" name="aboutCourse" class="form-control <?= isset($validation) && $validation->hasError('aboutCourse') ? 'is-invalid' : '' ?>"><?= esc(set_value('aboutCourse')) ?></textarea>
        <?php if (isset($validation) && $validation->hasError('aboutCourse')) : ?>
            <div class="invalid-feedback"><?= esc($validation->getError('aboutCourse')) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group mb-3">
        <label class="form-label"><i class="bi bi-tags"></i> Activity Category</label>
        <select class="form-select <?= isset($validation) && $validation->hasError('courseCategory') ? 'is-invalid' : '' ?>" name="courseCategory">
            <option value="">Choose category...</option>
            <?php if (isset($all_categories)) : ?>
                <?php foreach ($all_categories as $cat) : ?>
                    <option <?= set_select('courseCategory', $cat['post_category']) ?> value="<?= esc($cat['post_category']) ?>"><?= esc($cat['post_category']) ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <?php if (isset($validation) && $validation->hasError('courseCategory')) : ?>
            <div class="invalid-feedback"><?= esc($validation->getError('courseCategory')) ?></div>
        <?php endif; ?>
    </div>

    <div class="text-end">
        <div class="btn-group">
            <button type="button" class="btn btn-danger text-white" data-bs-dismiss="modal">
                <i class="bi bi-x-circle-fill"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary text-white">
            <i class="bi bi-cloud-arrow-up-fill"></i> Publish Activity
            </button>
        </div>
    </div>
</form>