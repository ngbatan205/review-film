<?php
declare(strict_types=1);

class ReportController
{
    private const PER_PAGE = 10;

    private ReportTable $reportsTable;
    private ReviewTable $reviewsTable;
    private Authentication $authentication;

    public function __construct(ReportTable $reportsTable, ReviewTable $reviewsTable, Authentication $authentication)
    {
        $this->reportsTable = $reportsTable;
        $this->reviewsTable = $reviewsTable;
        $this->authentication = $authentication;
    }

    public function submit(): array
    {
        $user = $this->authentication->requireUser();
        requirePost();

        $review = $this->reviewsTable->findById(positiveInt($_POST['review_id'] ?? null, 'review'));
        if ($review === null) {
            throw new HttpError(404, 'That review could not be found.');
        }
        if ((int) $review['reviewer_id'] === (int) $user['id']) {
            throw new HttpError(403, 'You cannot report your own review.');
        }

        $reason = postText('reason');
        $details = postText('details');
        if (!isset(ReportTable::REASONS[$reason])) {
            throw new HttpError(422, 'Please choose a reason for the report.');
        }
        if (mb_strlen($details) > 500) {
            throw new HttpError(422, 'The details must be 500 characters or fewer.');
        }

        $back = url('review', 'view', ['id' => (int) $review['id']]);
        if ($this->reportsTable->hasReported((int) $review['id'], (int) $user['id'])) {
            flash('You have already reported this review. An administrator will check it.');
            redirect($back);
        }

        try {
            $this->reportsTable->save([
                'review_id' => (int) $review['id'],
                'reviewer_id' => (int) $user['id'],
                'reason' => $reason,
                'details' => $details === '' ? null : $details,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }
        }

        flash('Thank you. The review has been reported and an administrator will check it.');
        redirect($back);
        return [];
    }

    public function list(): array
    {
        $this->authentication->requireAdmin();

        $total = $this->reportsTable->openTotal();
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        $currentPage = min(isset($_GET['page']) ? positiveInt($_GET['page'], 'page number') : 1, $totalPages);

        return page('Reported reviews', 'admin_reports.html.php', [
            'reports' => $this->reportsTable->openReports(self::PER_PAGE, ($currentPage - 1) * self::PER_PAGE),
            'reasons' => ReportTable::REASONS,
            'total' => $total,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
        ]);
    }

    public function dismiss(): array
    {
        $this->authentication->requireAdmin();
        requirePost();

        $report = $this->findReport(positiveInt($_POST['id'] ?? null));
        $this->reportsTable->save(['id' => (int) $report['id'], 'status' => 'dismissed']);

        flash('The report has been dismissed and the review stays published.');
        redirect(url('report', 'list'));
        return [];
    }

    public function remove(): array
    {
        $this->authentication->requireAdmin();
        requirePost();

        $report = $this->findReport(positiveInt($_POST['id'] ?? null));
        $this->reviewsTable->delete((int) $report['review_id']);

        flash('The review has been removed.');
        redirect(url('report', 'list'));
        return [];
    }

    private function findReport(int $id): array
    {
        $report = $this->reportsTable->findById($id);
        if ($report === null) {
            throw new HttpError(404, 'That report could not be found.');
        }
        return $report;
    }
}
