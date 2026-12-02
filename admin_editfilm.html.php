<?php
?>
<?= loadTemplate('partials/admin_nav.html.php', ['active' => 'films']) ?>

<div class="form-box form-box-wide">
    <h1 class="h3"><?= empty($film['id']) ? 'Add a film' : 'Edit film' ?></h1>

    <?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>

    <form method="post" action="<?= h(url('film', 'edit')) ?>" enctype="multipart/form-data" novalidate>
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= h($film['id']) ?>">
        <input type="hidden" name="MAX_FILE_SIZE" value="2097152">

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input id="title" name="title" class="form-control" maxlength="150" value="<?= h($film['title']) ?>" required<?= fieldAttributes($errors, 'title') ?>>
            <?= fieldError($errors, 'title') ?>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-control" rows="5" maxlength="3000" required<?= fieldAttributes($errors, 'description') ?>><?= h($film['description']) ?></textarea>
            <?= fieldError($errors, 'description') ?>
        </div>

        <fieldset class="mb-3">
            <legend class="form-label fs-6 fw-semibold">Categories</legend>
            <div class="category-checkbox-group">
                <?php foreach ($categories as $category): ?>
                    <div class="form-check category-checkbox">
                        <input class="form-check-input" type="checkbox" name="categories[]" id="cat<?= h($category['id']) ?>"
                               value="<?= h($category['id']) ?>"<?= in_array((int) $category['id'], $selectedIds, true) ? ' checked' : '' ?>>
                        <label class="form-check-label" for="cat<?= h($category['id']) ?>"><?= h($category['name']) ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="small" href="<?= h(url('category', 'list')) ?>">Manage categories</a>
            <?= fieldError($errors, 'categories') ?>
        </fieldset>

        <div class="mb-3">
            <label for="image" class="form-label">Poster image <?= empty($film['id']) ? '' : '(leave empty to keep the current poster)' ?></label>
            <input id="image" name="image" type="file" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif"
                   <?= empty($film['id']) ? 'required' : '' ?><?= fieldAttributes($errors, 'image', 'image-help') ?>>
            <div id="image-help" class="form-text">JPEG, PNG, WebP or GIF, up to 2 MB.</div>
            <?= fieldError($errors, 'image') ?>
        </div>

        <?php if (!empty($film['image'])): ?>
            <div class="film-preview mb-3">
                <img src="<?= h(posterUrl($film['image'])) ?>" alt="Current poster of <?= h($film['title']) ?>">
                <div>
                    <p class="film-cat mb-1">Current poster</p>
                    <p class="film-desc mb-0">Upload a new image to replace it.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="d-flex gap-2 justify-content-end">
            <a class="btn btn-outline-theme" href="<?= h(url('film', 'list')) ?>">Cancel</a>
            <button type="submit" class="btn btn-brand"><?= empty($film['id']) ? 'Add film' : 'Save changes' ?></button>
        </div>
    </form>
</div>
