<?php
?>
<div class="form-box">
    <h1 class="h3">Create a reviewer account</h1>
    <p class="text-muted">Sign up to rate films and publish your own reviews. We will email you a link to confirm your address before you can log in.</p>

    <?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>

    <form method="post" action="<?= h(url('reviewer', 'registrationFormSubmit')) ?>" novalidate>
        <?= csrfField() ?>

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" type="text" class="form-control" autocomplete="name" maxlength="100"
                   value="<?= h($reviewer['name']) ?>" required<?= fieldAttributes($errors, 'name') ?>>
            <?= fieldError($errors, 'name') ?>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input id="email" name="email" type="email" class="form-control" autocomplete="email" maxlength="255"
                   value="<?= h($reviewer['email']) ?>" required<?= fieldAttributes($errors, 'email') ?>>
            <?= fieldError($errors, 'email') ?>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" class="form-control" autocomplete="new-password"
                   minlength="8" maxlength="72" required<?= fieldAttributes($errors, 'password', 'password-help') ?>>
            <div id="password-help" class="form-text">At least 8 characters, including a letter and a number.</div>
            <?= fieldError($errors, 'password') ?>
        </div>
        <div class="mb-3">
            <label for="password_confirm" class="form-label">Confirm password</label>
            <input id="password_confirm" name="password_confirm" type="password" class="form-control"
                   autocomplete="new-password" maxlength="72" required<?= fieldAttributes($errors, 'password_confirm') ?>>
            <?= fieldError($errors, 'password_confirm') ?>
        </div>

        <button type="submit" class="btn btn-brand w-100">Create account</button>
    </form>

    <p class="mt-3 mb-0 text-center">Already have an account? <a href="<?= h(url('login', 'loginForm')) ?>">Log in</a></p>
</div>
