<?php
declare(strict_types=1);

class AdminController
{
    private FilmTable $filmsTable;
    private ReviewTable $reviewsTable;
    private DatabaseTable $reviewersTable;
    private DatabaseTable $categoriesTable;
    private DatabaseTable $contactsTable;
    private ReportTable $reportsTable;
    private Authentication $authentication;

    public function __construct(
        FilmTable $filmsTable,
        ReviewTable $reviewsTable,
        DatabaseTable $reviewersTable,
        DatabaseTable $categoriesTable,
        DatabaseTable $contactsTable,
        ReportTable $reportsTable,
        Authentication $authentication
    ) {
        $this->filmsTable = $filmsTable;
        $this->reviewsTable = $reviewsTable;
        $this->reviewersTable = $reviewersTable;
        $this->categoriesTable = $categoriesTable;
        $this->contactsTable = $contactsTable;
        $this->reportsTable = $reportsTable;
        $this->authentication = $authentication;
    }

    public function dashboard(): array
    {
        $this->authentication->requireAdmin();

        return page('Admin dashboard', 'admin_dashboard.html.php', [
            'counts' => [
                'films' => $this->filmsTable->total(),
                'reviews' => $this->reviewsTable->total(),
                'reviewers' => $this->reviewersTable->total(),
                'blocked' => $this->reviewersTable->total('is_banned', 1),
                'categories' => $this->categoriesTable->total(),
                'contacts' => $this->contactsTable->total(),
                'reports' => $this->reportsTable->openTotal(),
            ],
            'latestReviews' => $this->reviewsTable->listing([], 5, 0),
            'latestContacts' => $this->contactsTable->findAll('created_at DESC', 5),
        ]);
    }
}
