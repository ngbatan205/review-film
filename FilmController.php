<?php
declare(strict_types=1);

class FilmController
{
    private const PER_PAGE = 12;

    private FilmTable $filmsTable;
    private ReviewTable $reviewsTable;
    private DatabaseTable $categoriesTable;
    private Authentication $authentication;
    private ImageUpload $imageUpload;

    public function __construct(
        FilmTable $filmsTable,
        ReviewTable $reviewsTable,
        DatabaseTable $categoriesTable,
        Authentication $authentication,
        ImageUpload $imageUpload
    ) {
        $this->filmsTable = $filmsTable;
        $this->reviewsTable = $reviewsTable;
        $this->categoriesTable = $categoriesTable;
        $this->authentication = $authentication;
        $this->imageUpload = $imageUpload;
    }

    public function home(): array
    {
        return page('Home', 'home.html.php', [
            'latestReviews' => $this->reviewsTable->listing([], 4, 0),
            'topFilms' => $this->filmsTable->catalogue('', null, 'rating', 6, 0),
            'categories' => $this->categoriesTable->findAll('name ASC'),
            'totalFilms' => $this->filmsTable->total(),
            'totalReviews' => $this->reviewsTable->total(),
        ]);
    }

    public function list(): array
    {
        $search = $this->searchParameter();
        $categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? positiveInt($_GET['category'], 'category') : null;
        $sort = $_GET['sort'] ?? 'title';
        if (!is_string($sort) || !isset(FilmTable::SORTS[$sort])) {
            $sort = 'title';
        }

        $total = $this->filmsTable->catalogueTotal($search, $categoryId);
        [$currentPage, $totalPages, $offset] = $this->paginate($total);

        return page('Films', 'films.html.php', [
            'films' => $this->filmsTable->catalogue($search, $categoryId, $sort, self::PER_PAGE, $offset),
            'categories' => $this->categoriesTable->findAll('name ASC'),
            'total' => $total,
            'search' => $search,
            'categoryId' => $categoryId,
            'sort' => $sort,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'isAdmin' => $this->authentication->isAdmin(),
        ]);
    }

    public function view(): array
    {
        $film = $this->filmsTable->findDetail(positiveInt($_GET['id'] ?? null));
        if ($film === null) {
            throw new HttpError(404, 'That film could not be found.');
        }

        $user = $this->authentication->getUser();
        $ownReview = $user === null ? null
            : ($this->reviewsTable->findWhere(['film_id' => (int) $film['id'], 'reviewer_id' => (int) $user['id']])[0] ?? null);

        return page($film['title'], 'film.html.php', [
            'film' => $film,
            'reviews' => $this->reviewsTable->listing(['filmId' => (int) $film['id']], 100, 0),
            'userId' => $user === null ? null : (int) $user['id'],
            'isAdmin' => $this->authentication->isAdmin(),

            'ownReviewId' => $ownReview === null ? null : (int) $ownReview['id'],
        ]);
    }

    public function edit(): array
    {
        $this->authentication->requireAdmin();
        $categories = $this->categoriesTable->findAll('name ASC');
        $validCategoryIds = array_map('intval', array_column($categories, 'id'));
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requirePost();

            $rawId = $_POST['id'] ?? '';
            $existing = null;
            if ($rawId !== '') {
                $existing = $this->filmsTable->findById(positiveInt($rawId));
                if ($existing === null) {
                    throw new HttpError(404, 'That film could not be found.');
                }
            }

            $title = postText('title');
            $description = postText('description');
            $selected = $_POST['categories'] ?? [];
            if (!is_array($selected)) {
                throw new HttpError(400, 'Invalid categories.');
            }
            $categoryIds = [];
            foreach ($selected as $value) {
                $categoryId = positiveInt($value, 'category');
                if (!in_array($categoryId, $validCategoryIds, true)) {
                    $errors['categories'] = 'One of the selected categories does not exist.';
                    break;
                }
                $categoryIds[] = $categoryId;
            }

            if ($title === '') {
                $errors['title'] = 'Please enter the film title.';
            } elseif (mb_strlen($title) > 150) {
                $errors['title'] = 'The title must be 150 characters or fewer.';
            }
            if ($description === '') {
                $errors['description'] = 'Please enter a short description.';
            } elseif (mb_strlen($description) > 3000) {
                $errors['description'] = 'The description must be 3000 characters or fewer.';
            }
            if ($existing === null && (empty($_FILES['image']) || (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)) {
                $errors['image'] = 'Please choose a poster image for the new film.';
            }

            $newImage = null;
            if ($errors === []) {
                try {
                    $newImage = $this->imageUpload->store($_FILES['image'] ?? null);
                } catch (InvalidArgumentException $e) {
                    $errors['image'] = $e->getMessage();
                }
            }

            if ($errors === []) {
                $record = ['title' => $title, 'description' => $description];
                if ($newImage !== null) {
                    $record['image'] = $newImage;
                }
                if ($existing !== null) {
                    $record['id'] = (int) $existing['id'];
                }

                $filmId = $this->filmsTable->save($record);
                $this->filmsTable->setCategories($filmId, $categoryIds);

                if ($existing !== null && $newImage !== null) {
                    $this->imageUpload->remove($existing['image']);
                }

                flash($existing === null ? 'The film has been added.' : 'The film has been updated.');
                redirect(url('film', 'view', ['id' => $filmId]));
            }

            http_response_code(422);
            $film = [
                'id' => $existing['id'] ?? '',
                'title' => $title,
                'description' => $description,
                'image' => $existing['image'] ?? null,
            ];
            $selectedIds = $categoryIds;
        } elseif (isset($_GET['id'])) {
            $film = $this->filmsTable->findById(positiveInt($_GET['id']));
            if ($film === null) {
                throw new HttpError(404, 'That film could not be found.');
            }
            $selectedIds = $this->filmsTable->categoryIds((int) $film['id']);
        } else {
            $film = ['id' => '', 'title' => '', 'description' => '', 'image' => null];
            $selectedIds = [];
        }

        return page(empty($film['id']) ? 'Add a film' : 'Edit film', 'admin_editfilm.html.php', [
            'film' => $film,
            'categories' => $categories,
            'selectedIds' => $selectedIds,
            'errors' => $errors,
        ]);
    }

    public function delete(): array
    {
        $this->authentication->requireAdmin();
        requirePost();

        $film = $this->filmsTable->findById(positiveInt($_POST['id'] ?? null));
        if ($film === null) {
            throw new HttpError(404, 'That film could not be found.');
        }

        $this->filmsTable->delete((int) $film['id']);
        $this->imageUpload->remove($film['image']);

        flash('"' . $film['title'] . '" and its reviews have been deleted.');
        redirect(url('film', 'list'));
        return [];
    }

    private function searchParameter(): string
    {
        $search = $_GET['search'] ?? '';
        if (!is_string($search) || mb_strlen($search) > 100) {
            throw new HttpError(400, 'The search text is too long.');
        }
        return trim($search);
    }

    private function paginate(int $total): array
    {
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        $currentPage = isset($_GET['page']) ? positiveInt($_GET['page'], 'page number') : 1;
        $currentPage = min($currentPage, $totalPages);
        return [$currentPage, $totalPages, ($currentPage - 1) * self::PER_PAGE];
    }
}
