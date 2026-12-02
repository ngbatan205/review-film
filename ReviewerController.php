<?php
declare(strict_types=1);

class ReviewerController
{
    private const PER_PAGE = 15;

    private DatabaseTable $reviewersTable;
    private Authentication $authentication;
    private EmailVerification $emailVerification;

    public function __construct(DatabaseTable $reviewersTable, Authentication $authentication, EmailVerification $emailVerification)
    {
        $this->reviewersTable = $reviewersTable;
        $this->authentication = $authentication;
        $this->emailVerification = $emailVerification;
    }

    public function registrationForm(): array
    {
        if ($this->authentication->isLoggedIn()) {
            redirect(url('review', 'list', ['mine' => '1']));
        }
        return page('Create an account', 'register.html.php', [
            'errors' => [],
            'reviewer' => ['name' => '', 'email' => ''],
        ]);
    }

    public function registrationFormSubmit(): array
    {
        requirePost();

        $name = postText('name');
        $email = strtolower(postText('email'));
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';
        if (!is_string($password) || !is_string($confirm)) {
            throw new HttpError(400, 'Invalid form data.');
        }

        $errors = $this->validateProfile($name, $email, null) + self::validatePassword($password, $confirm);

        if ($errors === []) {
            try {
                $id = $this->reviewersTable->save([
                    'name' => $name,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => 'reviewer',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
                $this->emailVerification->send(['id' => $id, 'name' => $name, 'email' => $email]);
                redirect(url('reviewer', 'success'));
            } catch (PDOException $e) {
                if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                    throw $e;
                }
                $errors['email'] = 'That email address is already registered.';
            }
        }

        http_response_code(422);
        return page('Create an account', 'register.html.php', [
            'errors' => $errors,
            'reviewer' => ['name' => $name, 'email' => $email],
        ]);
    }

    public function success(): array
    {
        return page('Check your email', 'registersuccess.html.php');
    }

    public function verify(): array
    {
        $reviewer = $this->emailVerification->verify(emailToken($_GET['token'] ?? null));
        if ($reviewer === null) {
            throw new HttpError(400, 'This confirmation link is invalid or has expired. Please request a new one from the log in page.');
        }

        if ($this->authentication->isLoggedIn()) {
            flash('Your email address has been confirmed.');
            redirect(url('account', 'view'));
        }
        flash('Thank you, your email address has been confirmed. You can now log in.');
        redirect(url('login', 'loginForm'));
        return [];
    }

    public function resendForm(): array
    {
        return page('Resend confirmation email', 'resendverification.html.php', ['error' => null, 'email' => '']);
    }

    public function resendSubmit(): array
    {
        requirePost();
        $email = strtolower(postText('email'));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            http_response_code(422);
            return page('Resend confirmation email', 'resendverification.html.php', [
                'error' => 'Please enter a valid email address.',
                'email' => $email,
            ]);
        }

        $reviewer = $this->reviewersTable->find('email', $email)[0] ?? null;
        if ($reviewer !== null && !empty($reviewer['password'])
            && (int) $reviewer['is_banned'] === 0 && $reviewer['email_verified_at'] === null) {
            $this->emailVerification->send($reviewer);
        }

        flash('If that account is waiting for confirmation, a new confirmation link has been sent to it.');
        redirect(url('login', 'loginForm'));
        return [];
    }

    public function list(): array
    {
        $admin = $this->authentication->requireAdmin();

        $search = $_GET['search'] ?? '';
        if (!is_string($search) || mb_strlen($search) > 100) {
            throw new HttpError(400, 'The search text is too long.');
        }
        $search = trim($search);

        $total = $search === '' ? $this->reviewersTable->total() : $this->reviewersTable->totalSearch('email', $search);
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        $currentPage = min(isset($_GET['page']) ? positiveInt($_GET['page'], 'page number') : 1, $totalPages);
        $offset = ($currentPage - 1) * self::PER_PAGE;

        $reviewers = $search === ''
            ? $this->reviewersTable->findAll('name ASC', self::PER_PAGE, $offset)
            : $this->reviewersTable->search('email', $search, 'name ASC', self::PER_PAGE, $offset);

        foreach ($reviewers as &$reviewer) {
            $reviewer['has_password'] = !empty($reviewer['password']);
            $reviewer['is_verified'] = $reviewer['email_verified_at'] !== null;
            unset($reviewer['password']);
        }
        unset($reviewer);

        return page('Reviewers', 'admin_reviewers.html.php', [
            'reviewers' => $reviewers,
            'total' => $total,
            'search' => $search,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'adminId' => (int) $admin['id'],
        ]);
    }

    public function edit(): array
    {
        $admin = $this->authentication->requireAdmin();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requirePost();
            $reviewer = $this->findReviewer(positiveInt($_POST['id'] ?? null));

            $name = postText('name');
            $email = strtolower(postText('email'));
            $role = postText('role');

            $errors = $this->validateProfile($name, $email, (int) $reviewer['id']);
            if (!in_array($role, ['reviewer', 'admin'], true)) {
                $errors['role'] = 'Please choose a valid role.';
            } elseif ((int) $reviewer['id'] === (int) $admin['id'] && $role !== 'admin') {
                $errors['role'] = 'You cannot remove your own administrator role.';
            }

            if ($errors === []) {
                $this->reviewersTable->save([
                    'id' => (int) $reviewer['id'],
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                ]);
                flash('The reviewer account has been updated.');
                redirect(url('reviewer', 'list'));
            }

            http_response_code(422);
            $reviewer = array_merge($reviewer, ['name' => $name, 'email' => $email, 'role' => $role]);
        } else {
            $reviewer = $this->findReviewer(positiveInt($_GET['id'] ?? null));
        }

        unset($reviewer['password']);
        return page('Edit reviewer', 'admin_editreviewer.html.php', [
            'reviewer' => $reviewer,
            'errors' => $errors,
            'isSelf' => (int) $reviewer['id'] === (int) $admin['id'],
        ]);
    }

    public function ban(): array
    {
        $admin = $this->authentication->requireAdmin();
        requirePost();

        $reviewer = $this->findReviewer(positiveInt($_POST['id'] ?? null));
        if ((int) $reviewer['id'] === (int) $admin['id']) {
            throw new HttpError(403, 'You cannot block your own account.');
        }

        $banned = (int) $reviewer['is_banned'] === 1 ? 0 : 1;
        $this->reviewersTable->save(['id' => (int) $reviewer['id'], 'is_banned' => $banned]);

        flash($reviewer['name'] . ($banned ? ' has been blocked.' : ' has been unblocked.'));
        redirect(url('reviewer', 'list'));
        return [];
    }

    public function delete(): array
    {
        $admin = $this->authentication->requireAdmin();
        requirePost();

        $reviewer = $this->findReviewer(positiveInt($_POST['id'] ?? null));
        if ((int) $reviewer['id'] === (int) $admin['id']) {
            throw new HttpError(403, 'You cannot delete your own account.');
        }

        $this->reviewersTable->delete((int) $reviewer['id']);
        flash($reviewer['name'] . ' and their reviews have been deleted.');
        redirect(url('reviewer', 'list'));
        return [];
    }

    public static function validatePassword(string $password, string $confirm): array
    {
        $errors = [];
        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters long.';
        } elseif (strlen($password) > 72) {
            $errors['password'] = 'Password must be 72 characters or fewer.';
        } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            $errors['password'] = 'Password must contain at least one letter and one number.';
        }
        if ($password !== $confirm) {
            $errors['password_confirm'] = 'The two passwords do not match.';
        }
        return $errors;
    }

    private function validateProfile(string $name, string $email, ?int $currentId): array
    {
        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Name cannot be blank.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Name must be 100 characters or fewer.';
        }

        if ($email === '') {
            $errors['email'] = 'Email cannot be blank.';
        } elseif (strlen($email) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address.';
        } else {
            $owner = $this->reviewersTable->find('email', $email)[0] ?? null;
            if ($owner !== null && (int) $owner['id'] !== $currentId) {
                $errors['email'] = 'That email address is already registered.';
            }
        }
        return $errors;
    }

    private function findReviewer(int $id): array
    {
        $reviewer = $this->reviewersTable->findById($id);
        if ($reviewer === null) {
            throw new HttpError(404, 'That reviewer could not be found.');
        }
        return $reviewer;
    }
}
