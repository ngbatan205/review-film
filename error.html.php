<?php
$headings = [
    400 => 'Bad request',
    401 => 'Please log in',
    403 => 'Access denied',
    404 => 'Not found',
    405 => 'Method not allowed',
    500 => 'Server error',
];
?>
<div class="form-box text-center">
    <p class="display-4 fw-bold text-brand mb-0"><?= h($status) ?></p>
    <h1 class="h3"><?= h($headings[$status] ?? 'Something went wrong') ?></h1>
    <p role="alert"><?= h($message) ?></p>
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <a class="btn btn-outline-theme" href="<?= h(basePath()) ?>">Home</a>
        <?php if ($status === 401): ?>
            <a class="btn btn-brand" href="<?= h(url('login', 'loginForm')) ?>">Log in</a>
        <?php endif; ?>
    </div>
</div>
