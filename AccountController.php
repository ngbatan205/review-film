<?php
declare(strict_types=1);

class AccountController
{
    private DatabaseTable $reviewersTable;
    private ReviewTable $reviewsTable;
    private Authentication $authentication;
    private EmailVerification $emailVerification;

    public function __construct(
        DatabaseTable $reviewersTable,
        ReviewTable $reviewsTable,
        Authentication $authentication,
        EmailVerification $emailVerification
    ) {
        $this->reviewersTable = $reviewersTable;
        $this->reviewsTable = $reviewsTable;
        $this->authentication = $authentication;
        $this->emailVerification = $emailVerification;
    }

    public function view(): array
    {
        $user = $this->authentication->requireUser();
        return $this->accountPage($user, [], ['name' => $user['name'], 'new_email' => '']);
    }

    public function profile(): array
    {
        $user = $this->authentication->requireUser();
        requirePost();

        $name = postText('name');
        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Name cannot be blank.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Name must be 100 characters or fewer.';
        }

        if ($errors !== []) {
            http_response_code(422);
            return $this->accountPage($user, $errors, ['name' => $name, 'new_email' => '']);
        }

        $this->reviewersTable->save(['id' => (int) $user['id'], 'name' => $name]);
        flash('Your name has been updated.');
        redirect(url('account', 'view'));
        return [];
    }

    public function email(): array
    {
        $user = $this->authentication->requireUser();
        requirePost();

        $newEmail = strtolower(postText('new_email'));
        $password = $_POST['email_password'] ?? '';
        if (!is_string($password)) {
            throw new HttpError(400, 'Invalid form data.');
        }

        $errors = [];
        if (strlen($newEmail) > 255 || filter_var($newEmail, FILTER_VALIDATE_EMAIL) === false) {
            $errors['new_email'] = 'Please enter a valid email address.';
        } elseif ($newEmail === strtolower($user['email'])) {
            $errors['new_email'] = 'This is already your email address.';
        } elseif ($this->reviewersTable->total('email', $newEmail) > 0) {
            $errors['new_email'] = 'That email address is already registered.';
        }
        if (!$this->passwordMatches($user, $password)) {
            $errors['email_password'] = 'Your current password is not correct.';
        }

        if ($errors !== []) {
            http_response_code(422);
            return $this->accountPage($user, $errors, ['name' => $user['name'], 'new_email' => $newEmail]);
        }

        if (!$this->emailVerification->sendEmailChange($user, $newEmail)) {
            flash('An email was sent less than two minutes ago. Please wait a moment and try again.');
        } else {
            flash('We have sent a confirmation link to ' . $newEmail . '. Your email address will change after you open it.');
        }
        redirect(url('account', 'view'));
        return [];
    }

    public function password(): array
    {
        $user = $this->authentication->requireUser();
        requirePost();

        $current = $_POST['current_password'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';
        if (!is_string($current) || !is_string($password) || !is_string($confirm)) {
            throw new HttpError(400, 'Invalid form data.');
        }

        $errors = [];
        if (!$this->passwordMatches($user, $current)) {
            $errors['current_password'] = 'Your current password is not correct.';
        }
        $errors += ReviewerController::validatePassword($password, $confirm);
        if (!isset($errors['password']) && $current === $password) {
            $errors['password'] = 'The new password must be different from the current one.';
        }

        if ($errors !== []) {
            http_response_code(422);
            return $this->accountPage($user, $errors, ['name' => $user['name'], 'new_email' => '']);
        }

        $reviewer = $this->reviewersTable->findById((int) $user['id']);
        $version = (int) $reviewer['session_version'] + 1;
        $this->reviewersTable->save([
            'id' => (int) $user['id'],
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'session_version' => $version,
        ]);

        $this->authentication->renewSession($version);

        flash('Your password has been changed. You have been logged out on other devices.');
        redirect(url('account', 'view'));
        return [];
    }

    private function passwordMatches(array $user, string $password): bool
    {
        $reviewer = $this->reviewersTable->findById((int) $user['id']);
        return $reviewer !== null && !empty($reviewer['password']) && password_verify($password, $reviewer['password']);
    }

    private function accountPage(array $user, array $errors, array $values): array
    {
        return page('My account', 'account.html.php', [
            'user' => $user,
            'errors' => $errors,
            'values' => $values,
            'reviewCount' => $this->reviewsTable->total('reviewer_id', (int) $user['id']),
        ]);
    }
}
