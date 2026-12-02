<?php
?>
<div class="form-box login-box">
    <h1 class="h3 text-center">🔐 Log in</h1>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert">
            <?= h($error) ?>
            <?php if (!empty($unverified)): ?>
                <br><a class="alert-link" href="<?= h(url('reviewer', 'resendForm')) ?>">Send the confirmation link again</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= h(url('login', 'loginSubmit')) ?>">
        <?= csrfField() ?>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input id="email" name="email" type="email" class="form-control" autocomplete="email"
                   value="<?= h($email) ?>" required>
        </div>
        <div class="mb-2">
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
        </div>
        <p class="text-end small"><a href="<?= h(url('password', 'forgotForm')) ?>">Forgotten your password?</a></p>
        <button type="submit" class="btn btn-brand w-100">Log in</button>
    </form>

    <p class="mt-3 mb-0 text-center">New here? <a href="<?= h(url('reviewer', 'registrationForm')) ?>">Create an account</a></p>
</div>
