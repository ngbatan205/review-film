<?php
$isOwner = $userId !== null && $userId === (int) $review['reviewer_id'];
?>
<article class="card film-card h-100">
    <a href="<?= h(url('review', 'view', ['id' => $review['id']])) ?>" class="poster" aria-label="Read the review of <?= h($review['title']) ?>">
        <img src="<?= h(posterUrl($review['image'])) ?>" alt="" loading="lazy">
        <span class="rating-badge" aria-label="Rated <?= h($review['rating']) ?> out of 5">⭐ <?= h($review['rating']) ?>/5</span>
        <span class="poster-title"><?= h($review['title']) ?></span>
    </a>
    <div class="card-body d-flex flex-column">
        <p class="category mb-1">🎬 <?= h($review['categories'] ?: 'No category') ?></p>
        <p class="review-snippet mb-2"><?= h(reviewText($review['content'])) ?></p>
        <p class="meta mt-auto mb-0">
            👤 <?= h($review['reviewer_name']) ?><br>
            <time datetime="<?= h($review['created_at']) ?>">⏱ <?= h(displayDate($review['created_at'])) ?></time>
        </p>
        <?php if ($isOwner || $isAdmin): ?>
            <div class="card-actions">
                <?php if ($isOwner): ?>
                    <a class="btn btn-sm btn-outline-theme" href="<?= h(url('review', 'edit', ['id' => $review['id']])) ?>">Edit</a>
                <?php endif; ?>
                <form method="post" action="<?= h(url('review', 'delete')) ?>" class="m-0"
                      data-confirm="Delete this review?">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= h($review['id']) ?>">
                    <button type="submit" class="btn btn-sm btn-danger"><?= $isOwner ? 'Delete' : 'Remove' ?></button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</article>
