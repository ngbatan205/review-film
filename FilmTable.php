<?php
declare(strict_types=1);

class FilmTable extends DatabaseTable
{
    public const SORTS = [
        'title' => 'f.title ASC',
        'newest' => 'f.id DESC',
        'rating' => 'avg_rating IS NULL, avg_rating DESC, f.title ASC',
        'reviews' => 'review_count DESC, f.title ASC',
    ];

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'film', 'id');
    }

    public function catalogue(string $search, ?int $categoryId, string $sort, int $limit, int $offset): array
    {
        [$where, $parameters] = $this->filters($search, $categoryId);
        $orderBy = self::SORTS[$sort] ?? self::SORTS['title'];

        $sql = $this->selectColumns() . ' FROM `film` f' . $where
            . ' ORDER BY ' . $orderBy
            . $this->limitClause($limit, $offset);

        return $this->query($sql, $parameters)->fetchAll();
    }

    public function catalogueTotal(string $search, ?int $categoryId): int
    {
        [$where, $parameters] = $this->filters($search, $categoryId);
        return (int) $this->query('SELECT COUNT(*) FROM `film` f' . $where, $parameters)->fetchColumn();
    }

    public function findDetail(int $id): ?array
    {
        $row = $this->query($this->selectColumns() . ' FROM `film` f WHERE f.id = :id', ['id' => $id])->fetch();
        return $row === false ? null : $row;
    }

    public function options(): array
    {
        return $this->query($this->selectColumns() . ' FROM `film` f ORDER BY f.title ASC')->fetchAll();
    }

    public function categoryIds(int $filmId): array
    {
        $rows = $this->query(
            'SELECT category_id FROM `film_category` WHERE film_id = :film',
            ['film' => $filmId]
        )->fetchAll();

        return array_map('intval', array_column($rows, 'category_id'));
    }

    public function setCategories(int $filmId, array $categoryIds): void
    {
        $this->pdo->beginTransaction();
        try {
            $this->query('DELETE FROM `film_category` WHERE film_id = :film', ['film' => $filmId]);
            foreach (array_unique($categoryIds) as $categoryId) {
                $this->query(
                    'INSERT INTO `film_category` (film_id, category_id) VALUES (:film, :category)',
                    ['film' => $filmId, 'category' => (int) $categoryId]
                );
            }
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function selectColumns(): string
    {
        return 'SELECT f.id, f.title, f.description, f.image,
            (SELECT GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR \', \')
               FROM `film_category` fc JOIN `category` c ON c.id = fc.category_id
              WHERE fc.film_id = f.id) AS categories,
            (SELECT COUNT(*) FROM `review` r WHERE r.film_id = f.id) AS review_count,
            (SELECT ROUND(AVG(r.rating), 1) FROM `review` r WHERE r.film_id = f.id) AS avg_rating';
    }

    private function filters(string $search, ?int $categoryId): array
    {
        $conditions = [];
        $parameters = [];

        if ($search !== '') {
            $conditions[] = '(f.title LIKE :search OR f.description LIKE :search2)';
            $parameters['search'] = '%' . $this->escapeLike($search) . '%';
            $parameters['search2'] = $parameters['search'];
        }
        if ($categoryId !== null) {
            $conditions[] = 'EXISTS (SELECT 1 FROM `film_category` fc2 WHERE fc2.film_id = f.id AND fc2.category_id = :category)';
            $parameters['category'] = $categoryId;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
        return [$where, $parameters];
    }
}
