<?php
declare(strict_types=1);

class ContactController
{
    private const PER_PAGE = 12;

    private DatabaseTable $contactsTable;
    private Authentication $authentication;
    private Mailer $mailer;

    public function __construct(DatabaseTable $contactsTable, Authentication $authentication, Mailer $mailer)
    {
        $this->contactsTable = $contactsTable;
        $this->authentication = $authentication;
        $this->mailer = $mailer;
    }

    public function form(): array
    {
        $user = $this->authentication->getUser();
        return page('Contact us', 'contact.html.php', [
            'errors' => [],
            'contact' => [
                'name' => $user['name'] ?? '',
                'email' => $user['email'] ?? '',
                'message' => '',
            ],
        ]);
    }

    public function submit(): array
    {
        requirePost();

        $contact = [
            'name' => postText('name'),
            'email' => strtolower(postText('email')),
            'message' => postText('message'),
        ];

        $errors = [];
        if ($contact['name'] === '' || mb_strlen($contact['name']) > 100) {
            $errors['name'] = 'Please enter your name (up to 100 characters).';
        }
        if (filter_var($contact['email'], FILTER_VALIDATE_EMAIL) === false || strlen($contact['email']) > 255) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        $length = mb_strlen($contact['message']);
        if ($length < 10 || $length > 3000) {
            $errors['message'] = 'Your message must be between 10 and 3000 characters.';
        }

        if ($errors === []) {
            $contact['created_at'] = date('Y-m-d H:i:s');
            $this->contactsTable->save($contact);
            $this->mailer->send(
                'admin@filmreview.test',
                'New contact message from ' . $contact['name'],
                'From: ' . $contact['name'] . ' <' . $contact['email'] . ">\r\n\r\n" . $contact['message']
            );
            flash('Thank you, your message has been sent. We will reply by email.');
            redirect(url('contact', 'form'));
        }

        http_response_code(422);
        return page('Contact us', 'contact.html.php', ['errors' => $errors, 'contact' => $contact]);
    }

    public function list(): array
    {
        $this->authentication->requireAdmin();

        $search = $_GET['search'] ?? '';
        if (!is_string($search) || mb_strlen($search) > 100) {
            throw new HttpError(400, 'The search text is too long.');
        }
        $search = trim($search);

        $total = $search === '' ? $this->contactsTable->total() : $this->contactsTable->totalSearch('message', $search);
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        $currentPage = min(isset($_GET['page']) ? positiveInt($_GET['page'], 'page number') : 1, $totalPages);
        $offset = ($currentPage - 1) * self::PER_PAGE;

        $contacts = $search === ''
            ? $this->contactsTable->findAll('created_at DESC', self::PER_PAGE, $offset)
            : $this->contactsTable->search('message', $search, 'created_at DESC', self::PER_PAGE, $offset);

        return page('Contact messages', 'admin_contacts.html.php', [
            'contacts' => $contacts,
            'total' => $total,
            'search' => $search,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
        ]);
    }

    public function delete(): array
    {
        $this->authentication->requireAdmin();
        requirePost();

        $id = positiveInt($_POST['id'] ?? null);
        if ($this->contactsTable->findById($id) === null) {
            throw new HttpError(404, 'That message could not be found.');
        }
        $this->contactsTable->delete($id);

        flash('The message has been deleted.');
        redirect(url('contact', 'list'));
        return [];
    }
}
