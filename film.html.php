<?php
?>
<nav aria-label="Breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= h(url('film', 'list')) ?>">Films</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= h($film['title']) ?></li>
    </ol>
</nav>

<section class="detail-panel mb-4">
    <div class="row g-4">
        <div class="col-sm-4 col-lg-3">
            <img class="detail-poster" src="<?= h(posterUrl($film['image'])) ?>" alt="Poster of <?= h($film['title']) ?>">
        </div>
        <div class="col-sm-8 col-lg-9">
            <h1 class="h2"><?= h($film['title']) ?></h1>
            <p class="category">🎬 <?= h($film['categories'] ?: 'No category') ?></p>
            <p class="rating-summary">
                <?php if ($film['avg_rating'] !== null): ?>
                    <span class="stars" aria-hidden="true"><?= stars($film['avg_rating']) ?></span>
                    <strong><?= h($film['avg_rating']) ?>/5</strong>
                    from <?= (int) $film['review_count'] ?> review<?= (int) $film['review_count'] === 1 ? '' : 's' ?>
                <?php else: ?>
                    Not reviewed yet - be the first!
                <?php endif; ?>
            </p>
            <p class="film-description"><?= nl2br(h($film['description'])) ?></p>

            <div class="d-flex flex-wrap gap-2">
                <?php if ($ownReviewId !== null): ?>
                    <a class="btn btn-brand" href="<?= h(url('review', 'edit', ['id' => $ownReviewId])) ?>">Edit your review</a>
                <?php else: ?>
                    <a class="btn btn-brand" href="<?= h(url('review', 'edit', ['film' => $film['id']])) ?>">Write a review</a>
                <?php endif; ?>
                <?php if ($isAdmin): ?>
                    <a class="btn btn-outline-theme" href="<?= h(url('film', 'edit', ['id' => $film['id']])) ?>">Edit film</a>
                    <form method="post" action="<?= h(url('film', 'delete')) ?>" class="m-0"
                          data-confirm="Delete this film and all of its reviews?">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= h($film['id']) ?>">
                        <button type="submit" class="btn btn-danger">Delete film</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<h2 class="h4 section-title">Reviews of <?= h($film['title']) ?></h2>
<?php if ($reviews === []): ?>
    <p>There are no reviews for this film yet.</p>
<?php endif; ?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
    <?php foreach ($reviews as $review): ?>
        <div class="col">
            <?= loadTemplate('partials/review_card.html.php', ['review' => $review, 'userId' => $userId, 'isAdmin' => $isAdmin]) ?>
        </div>
    <?php endforeach; ?>
</div>
