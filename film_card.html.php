<?php
?>
<article class="card film-card h-100">
    <a href="<?= h(url('film', 'view', ['id' => $film['id']])) ?>" class="poster" aria-label="<?= h($film['title']) ?> - film details">
        <img src="<?= h(posterUrl($film['image'])) ?>" alt="" loading="lazy">
        <?php if ($film['avg_rating'] !== null): ?>
            <span class="rating-badge" aria-label="Average rating <?= h($film['avg_rating']) ?> out of 5">⭐ <?= h($film['avg_rating']) ?></span>
        <?php endif; ?>
        <span class="poster-title"><?= h($film['title']) ?></span>
    </a>
    <div class="card-body py-2">
        <p class="category mb-1">🎬 <?= h($film['categories'] ?: 'No category') ?></p>
        <p class="meta mb-0"><?= (int) $film['review_count'] ?> review<?= (int) $film['review_count'] === 1 ? '' : 's' ?></p>
    </div>
</article>
