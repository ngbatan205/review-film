<?php
$selectedFilm = (int) $review['film_id'];
$rating = (int) $review['rating'];
?>
<div class="form-box form-box-wide">
    <h1 class="h3"><?= empty($review['id']) ? '🎬 Write a review' : '✏️ Edit your review' ?></h1>

    <?= loadTemplate('partials/errors.html.php', ['errors' => $errors]) ?>

    <form method="post" action="<?= h(url('review', 'edit')) ?>" novalidate>
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= h($review['id']) ?>">

        <div class="mb-3">
            <label for="film-select" class="form-label">Film</label>
            <select id="film-select" name="film_id" class="form-select" required<?= fieldAttributes($errors, 'film-select') ?>>
                <option value="">Choose a film…</option>
                <?php foreach ($films as $film): ?>
                    <option value="<?= h($film['id']) ?>"
                            data-image="<?= h(posterUrl($film['image'])) ?>"
                            data-desc="<?= h($film['description']) ?>"
                            data-category="<?= h($film['categories'] ?? '') ?>"
                        <?= (int) $film['id'] === $selectedFilm ? ' selected' : '' ?>><?= h($film['title']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= fieldError($errors, 'film-select') ?>
            <div class="form-text">You can review each film once. To change your opinion, edit your existing review.</div>
        </div>

                <div class="film-preview mb-3" id="film-preview" hidden>
            <img id="film-img" src="<?= h(asset('assets/no-poster.svg')) ?>" alt="">
            <div>
                <p class="film-cat mb-1" id="film-cat"></p>
                <p class="film-desc mb-0" id="film-desc"></p>
            </div>
        </div>

        <fieldset class="mb-3"<?= isset($errors['rating-5']) ? ' aria-describedby="rating-5-error"' : '' ?>>
            <legend class="form-label fs-6 fw-semibold">Your rating</legend>
                        <div class="star-rating">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" id="rating-<?= $i ?>" name="rating" value="<?= $i ?>"<?= $rating === $i ? ' checked' : '' ?> required<?= isset($errors['rating-5']) ? ' aria-invalid="true"' : '' ?>>
                    <label for="rating-<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>"><span class="visually-hidden"><?= $i ?> star<?= $i > 1 ? 's' : '' ?></span>★</label>
                <?php endfor; ?>
            </div>
            <?= fieldError($errors, 'rating-5') ?>
        </fieldset>

        <div class="mb-3">
            <label for="content" class="form-label">Your review</label>
            <p id="content-help" class="form-text mt-0">Between 10 and 5000 characters. You can use bold, italic, lists, quotes and links.</p>
            <textarea id="content" name="content" class="form-control" rows="8"
                      required<?= fieldAttributes($errors, 'content', 'content-help') ?>><?= h($review['content']) ?></textarea>
            <?= fieldError($errors, 'content') ?>
        </div>

        <div class="d-flex gap-2 justify-content-end">
            <a class="btn btn-outline-theme" href="<?= h(url('review', 'list', ['mine' => '1'])) ?>">Cancel</a>
            <button type="submit" class="btn btn-brand">Save review</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/tinymce@7.9.1/tinymce.min.js" referrerpolicy="origin"></script>
<script src="<?= h(asset('assets/editor.js')) ?>"></script>
