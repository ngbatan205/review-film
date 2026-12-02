<?php
?>
<?= loadTemplate('partials/admin_nav.html.php', ['active' => 'reviewers']) ?>

<div class="form-box">
    <h1 class="h3">Edit reviewer</h1>
    <?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>

    <form method="post" action="<?= h(url('reviewer', 'edit')) ?>" novalidate>
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= h($reviewer['id']) ?>">

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" class="form-control" maxlength="100" value="<?= h($reviewer['name']) ?>" required<?= fieldAttributes($errors, 'name') ?>>
            <?= fieldError($errors, 'name') ?>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control" maxlength="255" value="<?= h($reviewer['email']) ?>" required<?= fieldAttributes($errors, 'email') ?>>
            <?= fieldError($errors, 'email') ?>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select id="role" name="role" class="form-select"<?= fieldAttributes($errors, 'role', $isSelf ? 'role-help' : '') ?>>
                <option value="reviewer"<?= $reviewer['role'] === 'reviewer' ? ' selected' : '' ?>>Reviewer</option>
                <option value="admin"<?= $reviewer['role'] === 'admin' ? ' selected' : '' ?>>Administrator</option>
            </select>
            <?php if ($isSelf): ?>
                <div id="role-help" class="form-text">You cannot remove your own administrator role.</div>
            <?php endif; ?>
            <?= fieldError($errors, 'role') ?>
        </div>
        <p class="small text-muted">Passwords cannot be viewed or changed here. Reviewers can use "Forgotten your password?" on the log in page.</p>

        <div class="d-flex gap-2 justify-content-end">
            <a class="btn btn-outline-theme" href="<?= h(url('reviewer', 'list')) ?>">Cancel</a>
            <button type="submit" class="btn btn-brand">Save</button>
        </div>
    </form>
</div>
