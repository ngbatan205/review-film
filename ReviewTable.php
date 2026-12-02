<?php
declare(strict_types=1);

class ReviewTable extends DatabaseTable
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'review', 'id');
    }

    public function listing(array $filters, int $limit, int $offset): array
    {
        [$where, $parameters] = $this->filters($filters);

        $sql = $this->selectColumns() . $where
            . ' ORDER BY r.created_at DESC, r.id DESC'
            . $this->limitClause($limit, $offset);

        return $this->query($sql, $parameters)->fetchAll();
    }

    public function listingTotal(array $filters): int
    {
        [$where, $parameters] = $this->filters($filters);

        $sql = 'SELECT COUNT(*) FROM `review` r'
            . ' JOIN `film` f ON f.id = r.film_id'
            . ' JOIN `reviewer` rv ON rv.id = r.reviewer_id' . $where;

        return (int) $this->query($sql, $parameters)->fetchColumn();
    }

    public function findDetail(int $id): ?array
    {
        $row = $this->query($this->selectColumns() . ' WHERE r.id = :id', ['id' => $id])->fetch();
        return $row === false ? null : $row;
    }

    private function selectColumns(): string
    {
        return 'SELECT r.id, r.film_id, r.reviewer_id, r.content, r.rating, r.created_at, r.updated_at,
                f.title, f.description, f.image,
                rv.name AS reviewer_name,
                (SELECT GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR \', \')
                   FROM `film_category` fc JOIN `category` c ON c.id = fc.category_id
                  WHERE fc.film_id = f.id) AS categories
            FROM `review` r
            JOIN `film` f ON f.id = r.film_id
            JOIN `reviewer` rv ON rv.id = r.reviewer_id';
    }

    private function filters(array $filters): array
    {
        $conditions = [];
        $parameters = [];

        $search = (string) ($filters['search'] ?? '');
        if ($search !== '') {
            $conditions[] = '(f.title LIKE :search OR r.content LIKE :search2 OR rv.name LIKE :search3)';
            $like = '%' . $this->escapeLike($search) . '%';
            $parameters += ['search' => $like, 'search2' => $like, 'search3' => $like];
        }
        if (!empty($filters['filmId'])) {
            $conditions[] = 'r.film_id = :film';
            $parameters['film'] = (int) $filters['filmId'];
        }
        if (!empty($filters['reviewerId'])) {
            $conditions[] = 'r.reviewer_id = :reviewer';
            $parameters['reviewer'] = (int) $filters['reviewerId'];
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
        return [$where, $parameters];
    }
}
