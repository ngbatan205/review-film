<?php
declare(strict_types=1);

class ReviewController
{
    private const PER_PAGE = 12;

    private ReviewTable $reviewsTable;
    private FilmTable $filmsTable;
    private ReportTable $reportsTable;
    private Authentication $authentication;
    private HtmlSanitizer $sanitizer;

    public function __construct(
        ReviewTable $reviewsTable,
        FilmTable $filmsTable,
        ReportTable $reportsTable,
        Authentication $authentication,
        HtmlSanitizer $sanitizer
    ) {
        $this->reviewsTable = $reviewsTable;
        $this->filmsTable = $filmsTable;
        $this->reportsTable = $reportsTable;
        $this->authentication = $authentication;
        $this->sanitizer = $sanitizer;
    }

    public function list(): array
    {
        $search = $_GET['search'] ?? '';
        if (!is_string($search) || mb_strlen($search) > 100) {
            throw new HttpError(400, 'The search text is too long.');
        }
        $search = trim($search);
        $filmId = isset($_GET['film']) && $_GET['film'] !== '' ? positiveInt($_GET['film'], 'film') : null;

        $mine = isset($_GET['mine']);
        $user = $mine ? $this->authentication->requireUser() : $this->authentication->getUser();

        $filters = [
            'search' => $search,
            'filmId' => $filmId,
            'reviewerId' => $mine ? (int) $user['id'] : null,
        ];

        $total = $this->reviewsTable->listingTotal($filters);
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        $currentPage = isset($_GET['page']) ? positiveInt($_GET['page'], 'page number') : 1;
        $currentPage = min($currentPage, $totalPages);

        return page($mine ? 'My reviews' : 'Reviews', 'reviews.html.php', [
            'reviews' => $this->reviewsTable->listing($filters, self::PER_PAGE, ($currentPage - 1) * self::PER_PAGE),
            'films' => $this->filmsTable->findAll('title ASC'),
            'total' => $total,
            'search' => $search,
            'filmId' => $filmId,
            'mine' => $mine,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'userId' => $user === null ? null : (int) $user['id'],
            'isAdmin' => $this->authentication->isAdmin(),
        ]);
    }

    public function view(): array
    {
        $review = $this->reviewsTable->findDetail(positiveInt($_GET['id'] ?? null));
        if ($review === null) {
            throw new HttpError(404, 'That review could not be found.');
        }

        $user = $this->authentication->getUser();
        $userId = $user === null ? null : (int) $user['id'];
        $isOwner = $userId === (int) $review['reviewer_id'];

        return page('Review: ' . $review['title'], 'review.html.php', [
            'review' => $review,
            'userId' => $userId,
            'isAdmin' => $this->authentication->isAdmin(),

            'canReport' => $userId !== null && !$isOwner,
            'alreadyReported' => $userId !== null && !$isOwner && $this->reportsTable->hasReported((int) $review['id'], $userId),
            'reasons' => ReportTable::REASONS,
        ]);
    }

    public function edit(): array
    {
        $user = $this->authentication->requireUser();
        $films = $this->filmsTable->options();
        $errors = [];

        if ($films === []) {
            throw new HttpError(404, 'There are no films to review yet.');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requirePost();

            $rawId = $_POST['id'] ?? '';

            $existing = $rawId === '' ? null : $this->findOwnReview(positiveInt($rawId), $user);

            $content = $_POST['content'] ?? '';
            if (!is_string($content)) {
                throw new HttpError(400, 'Invalid form data.');
            }

            $content = isRichText($content) ? $this->sanitizer->clean($content) : trim($content);

            $review = [
                'id' => $existing['id'] ?? '',
                'film_id' => $_POST['film_id'] ?? '',
                'rating' => $_POST['rating'] ?? '',
                'content' => $content,
            ];

            $filmId = filter_var($review['film_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($filmId === false || $this->filmsTable->findById($filmId) === null) {
                $errors['film-select'] = 'Please choose a film from the list.';
            } else {
                $other = $this->reviewsTable->findWhere(['film_id' => $filmId, 'reviewer_id' => (int) $user['id']])[0] ?? null;
                if ($other !== null && (int) $other['id'] !== (int) ($existing['id'] ?? 0)) {
                    $errors['film-select'] = 'You have already reviewed this film. Edit your existing review instead.';
                }
            }

            $rating = filter_var($review['rating'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
            if ($rating === false) {
                $errors['rating-5'] = 'Please give the film a rating from 1 to 5 stars.';
            }

            $length = mb_strlen(HtmlSanitizer::toPlainText($content));
            if ($length < 10) {
                $errors['content'] = 'The review must be at least 10 characters long.';
            } elseif ($length > 5000 || strlen($content) > 20000) {
                $errors['content'] = 'The review must be 5000 characters or fewer.';
            }

            if ($errors === []) {
                $record = [
                    'film_id' => $filmId,
                    'rating' => $rating,
                    'content' => $content,
                ];

                try {
                    if ($existing === null) {
                        $record['reviewer_id'] = (int) $user['id'];
                        $record['created_at'] = date('Y-m-d H:i:s');
                        $id = $this->reviewsTable->save($record);
                        flash('Thank you, your review has been published.');
                    } else {
                        $record['id'] = (int) $existing['id'];
                        $record['updated_at'] = date('Y-m-d H:i:s');
                        $id = $this->reviewsTable->save($record);
                        flash('Your review has been updated.');
                    }
                    redirect(url('review', 'view', ['id' => $id]));
                } catch (PDOException $e) {
                    if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                        throw $e;
                    }
                    $errors['film-select'] = 'You have already reviewed this film. Edit your existing review instead.';
                }
            }

            http_response_code(422);
        } elseif (isset($_GET['id'])) {
            $review = $this->findOwnReview(positiveInt($_GET['id']), $user);
        } else {
            $filmId = isset($_GET['film']) ? positiveInt($_GET['film'], 'film') : null;
            if ($filmId !== null) {
                $own = $this->reviewsTable->findWhere(['film_id' => $filmId, 'reviewer_id' => (int) $user['id']])[0] ?? null;
                if ($own !== null) {
                    flash('You have already reviewed this film, so you can edit your review here.');
                    redirect(url('review', 'edit', ['id' => (int) $own['id']]));
                }
            }
            $review = ['id' => '', 'film_id' => $filmId ?? '', 'rating' => 5, 'content' => ''];
        }

        if ($review['content'] !== '' && !isRichText($review['content'])) {
            $review['content'] = '<p>' . nl2br(h($review['content'])) . '</p>';
        }

        return page(empty($review['id']) ? 'Write a review' : 'Edit your review', 'editreview.html.php', [
            'review' => $review,
            'films' => $films,
            'errors' => $errors,
        ]);
    }

    public function delete(): array
    {
        $user = $this->authentication->requireUser();
        requirePost();

        $review = $this->reviewsTable->findById(positiveInt($_POST['id'] ?? null));
        if ($review === null) {
            throw new HttpError(404, 'That review could not be found.');
        }
        if ((int) $review['reviewer_id'] !== (int) $user['id'] && $user['role'] !== 'admin') {
            throw new HttpError(403, 'You can only delete your own reviews.');
        }

        $this->reviewsTable->delete((int) $review['id']);
        flash('The review has been deleted.');
        redirect($user['role'] === 'admin' ? url('review', 'list') : url('review', 'list', ['mine' => 1]));
        return [];
    }

    private function findOwnReview(int $id, array $user): array
    {
        $review = $this->reviewsTable->findById($id);
        if ($review === null) {
            throw new HttpError(404, 'That review could not be found.');
        }
        if ((int) $review['reviewer_id'] !== (int) $user['id']) {
            throw new HttpError(403, 'You can only edit your own reviews.');
        }
        return $review;
    }
}
