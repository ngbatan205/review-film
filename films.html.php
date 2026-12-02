<?php
$sortLabels = ['title' => 'Title (A-Z)', 'newest' => 'Newest added', 'rating' => 'Highest rated', 'reviews' => 'Most reviewed'];
?>
<?php if ($isAdmin): ?>
    <?= loadTemplate('partials/admin_nav.html.php', ['active' => 'films']) ?>
<?php endif; ?>

<div class="page-header">
    <h1 class="h3 mb-0">Films <span class="badge rounded-pill text-bg-primary"><?= h($total) ?></span></h1>
    <?php if ($isAdmin): ?>
        <a class="btn btn-brand" href="<?= h(url('film', 'edit')) ?>">+ Add film</a>
    <?php endif; ?>
</div>

<form method="get" action="<?= h(url('film', 'list')) ?>" class="filter-bar row g-2 align-items-end mb-4" role="search">
    <?= routeFields('film', 'list') ?>
    <div class="col-12 col-md-5">
        <label for="search" class="form-label">Search title or description</label>
        <input type="search" id="search" name="search" class="form-control" maxlength="100" value="<?= h($search) ?>">
    </div>
    <div class="col-6 col-md-3">
        <label for="category" class="form-label">Category</label>
        <select id="category" name="category" class="form-select">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= h($category['id']) ?>"<?= (int) $category['id'] === $categoryId ? ' selected' : '' ?>><?= h($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <label for="sort" class="form-label">Sort by</label>
        <select id="sort" name="sort" class="form-select">
            <?php foreach ($sortLabels as $value => $label): ?>
                <option value="<?= h($value) ?>"<?= $value === $sort ? ' selected' : '' ?>><?= h($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-brand flex-fill">Apply</button>
        <a class="btn btn-outline-theme" href="<?= h(url('film', 'list')) ?>">Reset</a>
    </div>
</form>

<?php if ($films === []): ?>
    <p class="alert alert-info">No films match your search.</p>
<?php endif; ?>

<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-6 g-3">
    <?php foreach ($films as $film): ?>
        <div class="col">
            <?= loadTemplate('partials/film_card.html.php', ['film' => $film]) ?>
        </div>
    <?php endforeach; ?>
</div>

<?= loadTemplate('partials/pagination.html.php', [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages,
    'params' => ['controller' => 'film', 'action' => 'list', 'search' => $search, 'category' => $categoryId, 'sort' => $sort],
]) ?>
