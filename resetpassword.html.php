<?php
?>
<div class="form-box login-box">
    <h1 class="h3">Choose a new password</h1>

    <?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>

    <form method="post" action="<?= h(url('password', 'resetSubmit')) ?>" novalidate>
        <?= csrfField() ?>
        <input type="hidden" name="token" value="<?= h($token) ?>">
        <div class="mb-3">
            <label for="password" class="form-label">New password</label>
            <input id="password" name="password" type="password" class="form-control" autocomplete="new-password"
                   minlength="8" maxlength="72" required<?= fieldAttributes($errors, 'password', 'password-help') ?>>
            <div id="password-help" class="form-text">At least 8 characters, including a letter and a number.</div>
            <?= fieldError($errors, 'password') ?>
        </div>
        <div class="mb-3">
            <label for="password_confirm" class="form-label">Confirm new password</label>
            <input id="password_confirm" name="password_confirm" type="password" class="form-control"
                   autocomplete="new-password" maxlength="72" required<?= fieldAttributes($errors, 'password_confirm') ?>>
            <?= fieldError($errors, 'password_confirm') ?>
        </div>
        <button type="submit" class="btn btn-brand w-100">Change password</button>
    </form>
</div>
