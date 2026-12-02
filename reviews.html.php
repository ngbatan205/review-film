<?php
?>
<?php if ($isAdmin && !$mine): ?>
    <?= loadTemplate('partials/admin_nav.html.php', ['active' => 'reviews']) ?>
<?php endif; ?>

<div class="page-header">
    <h1 class="h3 mb-0"><?= $mine ? 'My reviews' : 'Film reviews' ?> <span class="badge rounded-pill text-bg-primary"><?= h($total) ?></span></h1>
    <a class="btn btn-brand" href="<?= h(url('review', 'edit')) ?>">+ Write a review</a>
</div>

<form method="get" action="<?= h(url('review', 'list')) ?>" class="filter-bar row g-2 align-items-end mb-4" role="search">
    <?= routeFields('review', 'list') ?>
    <?php if ($mine): ?><input type="hidden" name="mine" value="1"><?php endif; ?>
    <div class="col-12 col-md-6">
        <label for="search" class="form-label">Search film, review text or reviewer</label>
        <input type="search" id="search" name="search" class="form-control" maxlength="100" value="<?= h($search) ?>">
    </div>
    <div class="col-12 col-md-4">
        <label for="film" class="form-label">Film</label>
        <select id="film" name="film" class="form-select">
            <option value="">All films</option>
            <?php foreach ($films as $film): ?>
                <option value="<?= h($film['id']) ?>"<?= (int) $film['id'] === $filmId ? ' selected' : '' ?>><?= h($film['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-brand flex-fill">Search</button>
        <a class="btn btn-outline-theme" href="<?= h(url('review', 'list', ['mine' => $mine ? 1 : null])) ?>">Reset</a>
    </div>
</form>

<?php if ($reviews === []): ?>
    <p class="alert alert-info">
        <?= $mine ? 'You have not written any reviews yet.' : 'No reviews match your search.' ?>
        <a href="<?= h(url('review', 'edit')) ?>">Write a review</a>.
    </p>
<?php endif; ?>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-3">
    <?php foreach ($reviews as $review): ?>
        <div class="col">
            <?= loadTemplate('partials/review_card.html.php', ['review' => $review, 'userId' => $userId, 'isAdmin' => $isAdmin]) ?>
        </div>
    <?php endforeach; ?>
</div>

<?= loadTemplate('partials/pagination.html.php', [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages,
    'params' => array_filter(['controller' => 'review', 'action' => 'list', 'search' => $search, 'film' => $filmId, 'mine' => $mine ? 1 : null], static fn($v) => $v !== null && $v !== ''),
]) ?>
