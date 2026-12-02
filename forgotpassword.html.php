<?php
?>
<div class="form-box login-box">
    <h1 class="h3">Forgotten password</h1>
    <p class="text-muted">Enter the email address of your account. If it is registered, we will email you a link to choose a new password. The link works once and expires after 30 minutes.</p>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert" id="email-error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= h(url('password', 'forgotSubmit')) ?>">
        <?= csrfField() ?>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input id="email" name="email" type="email" class="form-control" autocomplete="email"
                   value="<?= h($email) ?>" required<?= $error !== null ? ' aria-invalid="true" aria-describedby="email-error"' : '' ?>>
        </div>
        <button type="submit" class="btn btn-brand w-100">Send reset link</button>
    </form>

    <p class="mt-3 mb-0 text-center"><a href="<?= h(url('login', 'loginForm')) ?>">Back to log in</a></p>
</div>
