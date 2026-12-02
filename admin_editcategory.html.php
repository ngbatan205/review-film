<?php
?>
<?= loadTemplate('partials/admin_nav.html.php', ['active' => 'categories']) ?>

<div class="form-box form-box-small">
    <h1 class="h3">Rename category</h1>
    <?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>
    <form method="post" action="<?= h(url('category', 'edit')) ?>" novalidate>
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= h($category['id']) ?>">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" class="form-control" maxlength="50" value="<?= h($category['name']) ?>" required<?= fieldAttributes($errors, 'name') ?>>
            <?= fieldError($errors, 'name') ?>
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <a class="btn btn-outline-theme" href="<?= h(url('category', 'list')) ?>">Cancel</a>
            <button type="submit" class="btn btn-brand">Save</button>
        </div>
    </form>
</div>
