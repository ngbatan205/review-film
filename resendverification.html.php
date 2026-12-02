<?php
?>
<div class="form-box login-box">
    <h1 class="h3">Resend confirmation email</h1>
    <p class="text-muted">Enter the email address you signed up with. If the account has not been confirmed yet, we will send a new confirmation link. Older links stop working.</p>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert" id="email-error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= h(url('reviewer', 'resendSubmit')) ?>">
        <?= csrfField() ?>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input id="email" name="email" type="email" class="form-control" autocomplete="email"
                   value="<?= h($email) ?>" required<?= $error !== null ? ' aria-invalid="true" aria-describedby="email-error"' : '' ?>>
        </div>
        <button type="submit" class="btn btn-brand w-100">Send confirmation link</button>
    </form>

    <p class="mt-3 mb-0 text-center"><a href="<?= h(url('login', 'loginForm')) ?>">Back to log in</a></p>
</div>
