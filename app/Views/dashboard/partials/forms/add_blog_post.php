<form action="<?= base_url('/dashboard/blog') ?>" method="post" enctype="multipart/form-data" >
    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

    <div class="mb-3">
        <label class="form-label fw-bold"><i class="bi bi-type"></i> Post Title</label>
        <input type="text" name="title" value="<?= esc(set_value('title')) ?>" class="form-control">
        <?php if (isset($validation) && $validation->hasError('title')) : ?>
            <small class="text-danger"><?= $validation->getError('title') ?></small>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold"><i class="bi bi-image"></i> Caption Image</label>
        <input type="file" name="featureImg" class="form-control">
        <?php if (isset($validation) && $validation->hasError('featureImg')) : ?>
            <small class="text-danger"><?= $validation->getError('featureImg') ?></small>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold"><i class="bi bi-body-text"></i> Post Body</label>
        <textarea id="content" name="postbody" class="form-control" rows="6"><?= set_value('postbody') ?></textarea>
        <?php if (isset($validation) && $validation->hasError('postbody')) : ?>
            <small class="text-danger"><?= $validation->getError('postbody') ?></small>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold"><i class="bi bi-tags"></i> Post Category</label>
        <select name="category" class="form-select">
            <option value="">-- Choose Category --</option>
            <?php if (isset($all_categories)): ?>
                <?php foreach ($all_categories as $cat): ?>
                    <option <?= set_select('category', $cat['post_category']) ?> value="<?= esc($cat['post_category']) ?>">
                        <?= esc($cat['post_category']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <?php if (isset($validation) && $validation->hasError('category')) : ?>
            <small class="text-danger"><?= $validation->getError('category') ?></small>
        <?php endif; ?>
    </div>

    <div class="">
        <button class="btn btn-info" >
            <i class="bi bi-upload "></i> Publish Post
        </button>
    </div>
</form>
