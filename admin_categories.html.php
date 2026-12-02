<?php
?>
<?= loadTemplate('partials/admin_nav.html.php', ['active' => 'categories']) ?>

<div class="page-header">
    <h1 class="h3 mb-0">Categories <span class="badge rounded-pill text-bg-success"><?= count($categories) ?></span></h1>
</div>

<div class="form-box form-box-small ms-0 mb-4">
    <?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>
    <form method="post" action="<?= h(url('category', 'edit')) ?>" class="d-flex gap-2 align-items-start" novalidate>
        <?= csrfField() ?>
        <input type="hidden" name="id" value="">
        <div class="flex-fill">
            <label for="name" class="form-label">New category</label>
            <input id="name" name="name" class="form-control" maxlength="50" value="<?= h($newCategory['name']) ?>" required<?= fieldAttributes($errors, 'name') ?>>
            <?= fieldError($errors, 'name') ?>
        </div>
        <button type="submit" class="btn btn-brand add-button">Add</button>
    </form>
</div>

<ul class="category-list list-unstyled">
    <?php foreach ($categories as $category): ?>
        <li class="category-item">
            <span class="cat-name">🎬 <?= h($category['name']) ?></span>
            <span class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-theme" href="<?= h(url('category', 'edit', ['id' => $category['id']])) ?>">Rename</a>
                <form method="post" action="<?= h(url('category', 'delete')) ?>" class="m-0"
                      data-confirm="Delete this category? Films keep their other categories.">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= h($category['id']) ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </span>
        </li>
    <?php endforeach; ?>
</ul>
