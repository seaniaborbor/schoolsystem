<form action="<?= base_url('/dashboard/edit/blog/' . esc($blog_data['id'])) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
    <!-- Post Title -->
    <div class="mb-3">
        <label class="form-label ">
            <i class="bi bi-type"></i> Post Title
        </label>
        <input type="text" name="title" value="<?= $blog_data['title'] ?>" class="form-control" required>
        <?php if (isset($validation) && $validation->hasError('title')) : ?>
            <div class="text-warning small"><?= esc($validation->getError('title')) ?></div>
        <?php endif; ?>
    </div>

    <!-- Caption Image -->
    <div class="mb-3">
        <label class="form-label ">
            <i class="bi bi-image"></i> Caption Image
        </label>
        <input type="file" name="featureImg" class="form-control">
        <?php if (isset($validation) && $validation->hasError('featureImg')) : ?>
            <div class="text-warning small"><?= esc($validation->getError('featureImg')) ?></div>
        <?php endif; ?>
    </div>

    <!-- Post Body -->
    <div class="mb-3">
        <label class="form-label ">
            <i class="bi bi-body-text"></i> Post Body
        </label>
        <textarea id="content" name="postbody" class="form-control" rows="6" required><?= $blog_data['postbody'] ?></textarea>
        <?php if (isset($validation) && $validation->hasError('postbody')) : ?>
            <div class="text-warning small"><?= esc($validation->getError('postbody')) ?></div>
        <?php endif; ?>
    </div>

    <!-- Post Category -->
    <div class="mb-3">
        <label class="form-label ">
            <i class="bi bi-tags"></i> Project Category
        </label>
        <select name="category" class="form-select" required>
            <option value="">Choose</option>
            <?php if (isset($all_categories)): ?>
                <?php foreach ($all_categories as $cat): ?>
                    <option value="<?= esc($cat['post_category']) ?>" <?= set_select('category', $cat['post_category']) ?>>
                        <?= esc($cat['post_category']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <?php if (isset($validation) && $validation->hasError('category')) : ?>
            <div class="text-warning small"><?= esc($validation->getError('category')) ?></div>
        <?php endif; ?>
    </div>

    <!-- Submit Button -->
    <div class="mb-3 bg-light " id="submitbtn">
        <input type="submit" class="btn btn-info bg-info" style="background-color:green !important">
            <i class="bi bi-upload"></i> Publish Post
        </input>
    </div>

</form>
