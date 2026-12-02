<?php
$isOwner = $userId !== null && $userId === (int) $review['reviewer_id'];
?>
<nav aria-label="Breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= h(url('review', 'list')) ?>">Reviews</a></li>
        <li class="breadcrumb-item"><a href="<?= h(url('film', 'view', ['id' => $review['film_id']])) ?>"><?= h($review['title']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page">Review by <?= h($review['reviewer_name']) ?></li>
    </ol>
</nav>

<article class="detail-panel">
    <div class="row g-4">
        <div class="col-sm-4 col-lg-3">
            <div class="poster">
                <img src="<?= h(posterUrl($review['image'])) ?>" alt="Poster of <?= h($review['title']) ?>">
                <span class="rating-badge">⭐ <?= h($review['rating']) ?>/5</span>
            </div>
        </div>
        <div class="col-sm-8 col-lg-9">
            <h1 class="h2">🎬 <?= h($review['title']) ?></h1>
            <p class="category"><?= h($review['categories'] ?: 'No category') ?></p>
            <p class="film-description"><?= nl2br(h($review['description'])) ?></p>
            <hr>
            <p class="stars-large mb-1" aria-label="Rated <?= h($review['rating']) ?> out of 5"><?= stars($review['rating']) ?></p>
            <p class="meta">
                👤 <?= h($review['reviewer_name']) ?> ·
                <time datetime="<?= h($review['created_at']) ?>">⏱ <?= h(displayDate($review['created_at'])) ?></time>
                <?php if (!empty($review['updated_at'])): ?> · edited <?= h(displayDate($review['updated_at'])) ?><?php endif; ?>
            </p>
                        <div class="review-content-box"><?= reviewHtml($review['content']) ?></div>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="<?= h(url('film', 'view', ['id' => $review['film_id']])) ?>" class="btn btn-outline-theme">← All reviews of this film</a>
                <?php if ($isOwner): ?>
                    <a class="btn btn-outline-theme" href="<?= h(url('review', 'edit', ['id' => $review['id']])) ?>">Edit</a>
                <?php endif; ?>
                <?php if ($isOwner || $isAdmin): ?>
                    <form method="post" action="<?= h(url('review', 'delete')) ?>" class="m-0"
                          data-confirm="Delete this review?">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= h($review['id']) ?>">
                        <button type="submit" class="btn btn-danger"><?= $isOwner ? 'Delete' : 'Remove (admin)' ?></button>
                    </form>
                <?php endif; ?>
            </div>

            <?php if ($canReport): ?>
                <details class="report-box mt-4">
                    <summary>Report this review</summary>
                    <?php if ($alreadyReported): ?>
                        <p class="mb-0 mt-2">You have already reported this review. An administrator will check it.</p>
                    <?php else: ?>
                        <form method="post" action="<?= h(url('report', 'submit')) ?>" class="mt-2">
                            <?= csrfField() ?>
                            <input type="hidden" name="review_id" value="<?= h($review['id']) ?>">
                            <div class="mb-2">
                                <label for="reason" class="form-label">Reason</label>
                                <select id="reason" name="reason" class="form-select" required>
                                    <?php foreach ($reasons as $value => $label): ?>
                                        <option value="<?= h($value) ?>"><?= h($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label for="details" class="form-label">Details (optional)</label>
                                <textarea id="details" name="details" class="form-control" rows="2" maxlength="500"></textarea>
                            </div>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Send report</button>
                        </form>
                    <?php endif; ?>
                </details>
            <?php endif; ?>
        </div>
    </div>
</article>
