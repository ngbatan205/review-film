<?php
$tiles = [
    ['Films', $counts['films'], url('film', 'list')],
    ['Reviews', $counts['reviews'], url('review', 'list')],
    ['Reviewers', $counts['reviewers'], url('reviewer', 'list')],
    ['Blocked accounts', $counts['blocked'], url('reviewer', 'list')],
    ['Categories', $counts['categories'], url('category', 'list')],
    ['Messages', $counts['contacts'], url('contact', 'list')],
    ['Open reports', $counts['reports'], url('report', 'list')],
];
?>
<?= loadTemplate('partials/admin_nav.html.php', ['active' => 'dashboard']) ?>

<h1 class="h3 mb-3">Admin dashboard</h1>

<div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
    <?php foreach ($tiles as [$label, $value, $url]): ?>
        <div class="col">
            <a class="stat-tile" href="<?= h($url) ?>">
                <span class="stat-value"><?= h($value) ?></span>
                <span class="stat-label"><?= h($label) ?></span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <section class="col-lg-7" aria-labelledby="recent-reviews">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <h2 id="recent-reviews" class="h6 mb-0">Latest reviews</h2>
                <a href="<?= h(url('review', 'list')) ?>">Moderate</a>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($latestReviews as $review): ?>
                    <li class="list-group-item">
                        <a href="<?= h(url('review', 'view', ['id' => $review['id']])) ?>"><?= h($review['title']) ?></a>
                        <span class="text-warning ms-1" aria-label="<?= h($review['rating']) ?> out of 5"><?= stars($review['rating']) ?></span>
                        <div class="small text-muted">by <?= h($review['reviewer_name']) ?> · <?= h(displayDate($review['created_at'])) ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
    <section class="col-lg-5" aria-labelledby="recent-messages">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <h2 id="recent-messages" class="h6 mb-0">Latest messages</h2>
                <a href="<?= h(url('contact', 'list')) ?>">View all</a>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($latestContacts as $contact): ?>
                    <li class="list-group-item">
                        <strong><?= h($contact['name']) ?></strong>
                        <span class="small text-muted">· <?= h(displayDate($contact['created_at'])) ?></span>
                        <div class="small text-truncate"><?= h($contact['message']) ?></div>
                    </li>
                <?php endforeach; ?>
                <?php if ($latestContacts === []): ?>
                    <li class="list-group-item text-muted">No messages yet.</li>
                <?php endif; ?>
            </ul>
        </div>
    </section>
</div>
