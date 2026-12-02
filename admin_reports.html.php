<?php
?>
<?= loadTemplate('partials/admin_nav.html.php', ['active' => 'reports']) ?>

<div class="page-header">
    <h1 class="h3 mb-0">Reported reviews <span class="badge rounded-pill text-bg-danger"><?= h($total) ?></span></h1>
    <p class="text-muted mb-0">Oldest reports first. Dismiss a report if the review is fine, or remove the review.</p>
</div>

<?php if ($reports === []): ?>
    <p class="alert alert-info">There are no open reports.</p>
<?php endif; ?>

<div class="d-flex flex-column gap-3">
    <?php foreach ($reports as $report): ?>
        <article class="detail-panel report-item">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <span class="badge text-bg-danger"><?= h($reasons[$report['reason']] ?? $report['reason']) ?></span>
                    <strong class="ms-1"><?= h($report['title']) ?></strong>
                    <span class="text-muted small">· review by <?= h($report['author_name']) ?> · ⭐ <?= h($report['rating']) ?>/5</span>
                </div>
                <span class="small text-muted">Reported by <?= h($report['reporter_name']) ?> on <?= h(displayDate($report['created_at'])) ?></span>
            </div>
            <?php if (!empty($report['details'])): ?>
                <p class="mt-2 mb-1"><strong>Reporter's note:</strong> <?= h($report['details']) ?></p>
            <?php endif; ?>
            <blockquote class="review-content-box my-2"><?= h(mb_strimwidth(reviewText($report['content']), 0, 400, '…')) ?></blockquote>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-outline-theme" href="<?= h(url('review', 'view', ['id' => $report['review_id']])) ?>">Open review</a>
                <form method="post" action="<?= h(url('report', 'dismiss')) ?>" class="m-0">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= h($report['id']) ?>">
                    <button type="submit" class="btn btn-sm btn-outline-success">Dismiss report</button>
                </form>
                <form method="post" action="<?= h(url('report', 'remove')) ?>" class="m-0"
                      data-confirm="Remove this review? This cannot be undone.">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= h($report['id']) ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Remove review</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?= loadTemplate('partials/pagination.html.php', [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages,
    'params' => ['controller' => 'report', 'action' => 'list'],
]) ?>
