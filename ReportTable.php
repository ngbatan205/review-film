<?php
declare(strict_types=1);

class ReportTable extends DatabaseTable
{
    public const REASONS = [
        'spam' => 'Spam or advertising',
        'offensive' => 'Offensive or abusive language',
        'spoiler' => 'Contains spoilers',
        'other' => 'Something else',
    ];

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'review_report', 'id');
    }

    public function openReports(int $limit, int $offset): array
    {
        $sql = 'SELECT rp.id, rp.review_id, rp.reason, rp.details, rp.created_at,
                    r.content, r.rating, f.title,
                    author.name AS author_name, reporter.name AS reporter_name
                FROM `review_report` rp
                JOIN `review` r ON r.id = rp.review_id
                JOIN `film` f ON f.id = r.film_id
                JOIN `reviewer` author ON author.id = r.reviewer_id
                JOIN `reviewer` reporter ON reporter.id = rp.reviewer_id
                WHERE rp.status = \'open\'
                ORDER BY rp.created_at ASC, rp.id ASC'
            . $this->limitClause($limit, $offset);

        return $this->query($sql)->fetchAll();
    }

    public function openTotal(): int
    {
        return $this->total('status', 'open');
    }

    public function hasReported(int $reviewId, int $reviewerId): bool
    {
        return $this->totalWhere(['review_id' => $reviewId, 'reviewer_id' => $reviewerId]) > 0;
    }
}
