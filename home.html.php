<?php
?>
<section class="hero mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <p class="eyebrow">Welcome to Film Review</p>
            <h1 class="display-6 fw-bold">Honest reviews of the films everyone is talking about.</h1>
            <p class="lead">Browse <?= h($totalFilms) ?> films and <?= h($totalReviews) ?> reviews. Create a free account to rate films and share your own opinion.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-brand btn-lg" href="<?= h(url('film', 'list')) ?>">Browse films</a>
                <a class="btn btn-outline-theme btn-lg" href="<?= h(url('review', 'edit')) ?>">Write a review</a>
            </div>
        </div>
        <div class="col-lg-5">
            <form method="get" action="<?= h(url('film', 'list')) ?>" class="hero-search card card-body shadow-sm" role="search">
                <?= routeFields('film', 'list') ?>
                <label for="hero-search" class="form-label fw-semibold">Find a film</label>
                <div class="input-group">
                    <input type="search" id="hero-search" name="search" class="form-control" placeholder="e.g. Mai" maxlength="100">
                    <button class="btn btn-brand" type="submit">Search</button>
                </div>
                <?php if ($categories): ?>
                    <p class="small text-muted mt-3 mb-1">Or browse by category:</p>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($categories as $category): ?>
                            <a class="badge rounded-pill category-pill" href="<?= h(url('film', 'list', ['category' => $category['id']])) ?>"><?= h($category['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="top-films">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 id="top-films" class="h4 section-title mb-0">Top rated films</h2>
        <a href="<?= h(url('film', 'list', ['sort' => 'rating'])) ?>">See all</a>
    </div>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 g-3">
        <?php foreach ($topFilms as $film): ?>
            <div class="col">
                <?= loadTemplate('partials/film_card.html.php', ['film' => $film]) ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section aria-labelledby="latest-reviews">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 id="latest-reviews" class="h4 section-title mb-0">Latest reviews</h2>
        <a href="<?= h(url('review', 'list')) ?>">See all</a>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        <?php foreach ($latestReviews as $review): ?>
            <div class="col">
                <?= loadTemplate('partials/review_card.html.php', ['review' => $review, 'userId' => null, 'isAdmin' => false]) ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
