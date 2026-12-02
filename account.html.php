<?php
?>
<div class="page-header">
    <div>
        <h1 class="h3 mb-0">My account</h1>
        <p class="text-muted mb-0">
            <?= h($user['email']) ?> · <?= h($reviewCount) ?> review<?= $reviewCount === 1 ? '' : 's' ?> ·
            member since <?= h(displayDate($user['created_at'])) ?>
        </p>
    </div>
    <a class="btn btn-outline-theme" href="<?= h(url('review', 'list', ['mine' => '1'])) ?>">My reviews</a>
</div>

<?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>

<div class="row g-4">
    <section class="col-lg-4" aria-labelledby="profile-title">
        <div class="form-box h-100">
            <h2 id="profile-title" class="h5">Your name</h2>
            <p class="small text-muted">This name is shown on your reviews.</p>
            <form method="post" action="<?= h(url('account', 'profile')) ?>" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" class="form-control" autocomplete="name" maxlength="100"
                           value="<?= h($values['name']) ?>" required<?= fieldAttributes($errors, 'name') ?>>
                    <?= fieldError($errors, 'name') ?>
                </div>
                <button type="submit" class="btn btn-brand">Save name</button>
            </form>
        </div>
    </section>

    <section class="col-lg-4" aria-labelledby="email-title">
        <div class="form-box h-100">
            <h2 id="email-title" class="h5">Email address</h2>
            <p class="small text-muted">We send a link to the new address. Your email only changes after you open it.</p>
            <form method="post" action="<?= h(url('account', 'email')) ?>" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="new_email" class="form-label">New email address</label>
                    <input id="new_email" name="new_email" type="email" class="form-control" autocomplete="email" maxlength="255"
                           value="<?= h($values['new_email']) ?>" required<?= fieldAttributes($errors, 'new_email') ?>>
                    <?= fieldError($errors, 'new_email') ?>
                </div>
                <div class="mb-3">
                    <label for="email_password" class="form-label">Current password</label>
                    <input id="email_password" name="email_password" type="password" class="form-control"
                           autocomplete="current-password" required<?= fieldAttributes($errors, 'email_password') ?>>
                    <?= fieldError($errors, 'email_password') ?>
                </div>
                <button type="submit" class="btn btn-brand">Send confirmation link</button>
            </form>
        </div>
    </section>

    <section class="col-lg-4" aria-labelledby="password-title">
        <div class="form-box h-100">
            <h2 id="password-title" class="h5">Password</h2>
            <p class="small text-muted">Changing your password logs you out on every other device.</p>
            <form method="post" action="<?= h(url('account', 'password')) ?>" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="current_password" class="form-label">Current password</label>
                    <input id="current_password" name="current_password" type="password" class="form-control"
                           autocomplete="current-password" required<?= fieldAttributes($errors, 'current_password') ?>>
                    <?= fieldError($errors, 'current_password') ?>
                </div>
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
                <button type="submit" class="btn btn-brand">Change password</button>
            </form>
        </div>
    </section>
</div>
