<?php
?>
<div class="form-box">
    <h1 class="h3">✉️ Contact us</h1>
    <p class="text-muted">Questions, suggestions or a film you would like us to add? Send us a message.</p>

    <?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>

    <form method="post" action="<?= h(url('contact', 'submit')) ?>" novalidate>
        <?= csrfField() ?>
        <div class="mb-3">
            <label for="name" class="form-label">Your name</label>
            <input id="name" name="name" type="text" class="form-control" autocomplete="name" maxlength="100"
                   value="<?= h($contact['name']) ?>" required<?= fieldAttributes($errors, 'name') ?>>
            <?= fieldError($errors, 'name') ?>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Your email</label>
            <input id="email" name="email" type="email" class="form-control" autocomplete="email" maxlength="255"
                   value="<?= h($contact['email']) ?>" required<?= fieldAttributes($errors, 'email') ?>>
            <?= fieldError($errors, 'email') ?>
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Your message</label>
            <textarea id="message" name="message" class="form-control" rows="6" minlength="10" maxlength="3000"
                      required<?= fieldAttributes($errors, 'message', 'message-help') ?>><?= h($contact['message']) ?></textarea>
            <div id="message-help" class="form-text">Between 10 and 3000 characters.</div>
            <?= fieldError($errors, 'message') ?>
        </div>
        <div class="text-end">
            <button type="submit" class="btn btn-brand">Send message</button>
        </div>
    </form>
</div>
