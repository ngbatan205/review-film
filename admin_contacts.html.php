<?php
?>
<?= loadTemplate('partials/admin_nav.html.php', ['active' => 'contacts']) ?>

<div class="page-header">
    <h1 class="h3 mb-0">Contact messages <span class="badge rounded-pill text-bg-secondary"><?= h($total) ?></span></h1>
    <form method="get" action="<?= h(url('contact', 'list')) ?>" class="d-flex gap-2" role="search">
        <?= routeFields('contact', 'list') ?>
        <label for="search" class="visually-hidden">Search messages</label>
        <input type="search" id="search" name="search" class="form-control" placeholder="Search messages" maxlength="100" value="<?= h($search) ?>">
        <button type="submit" class="btn btn-brand">Search</button>
    </form>
</div>

<?php if ($contacts === []): ?>
    <p class="alert alert-info">No messages found.</p>
<?php endif; ?>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
    <?php foreach ($contacts as $contact): ?>
        <div class="col">
            <article class="card h-100 contact-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="contact-avatar" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($contact['name'], 0, 1))) ?></span>
                        <div>
                            <strong><?= h($contact['name']) ?></strong><br>
                            <a class="small" href="mailto:<?= h($contact['email']) ?>"><?= h($contact['email']) ?></a>
                        </div>
                    </div>
                    <p class="contact-message"><?= nl2br(h($contact['message'])) ?></p>
                    <p class="small text-muted mb-0">⏱ <?= h($contact['created_at']) ?></p>
                </div>
                <div class="card-footer bg-transparent text-end">
                    <form method="post" action="<?= h(url('contact', 'delete')) ?>" class="m-0"
                          data-confirm="Delete this message?">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= h($contact['id']) ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<?= loadTemplate('partials/pagination.html.php', [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages,
    'params' => ['controller' => 'contact', 'action' => 'list', 'search' => $search],
]) ?>
