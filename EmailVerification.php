<?php
declare(strict_types=1);

class EmailVerification
{
    private const TOKEN_HOURS = 24;
    private const RESEND_INTERVAL_SECONDS = 120;

    private DatabaseTable $reviewersTable;
    private DatabaseTable $tokensTable;
    private Mailer $mailer;

    public function __construct(DatabaseTable $reviewersTable, DatabaseTable $tokensTable, Mailer $mailer)
    {
        $this->reviewersTable = $reviewersTable;
        $this->tokensTable = $tokensTable;
        $this->mailer = $mailer;
    }

    public function send(array $reviewer): bool
    {
        $link = $this->createLink((int) $reviewer['id'], null);
        if ($link === null) {
            return false;
        }

        return $this->mailer->send(
            $reviewer['email'],
            'Confirm your Film Review account',
            "Hello " . $reviewer['name'] . ",\r\n\r\n"
            . "Thank you for signing up to Film Review.\r\n"
            . "Please confirm your email address by opening this link within " . self::TOKEN_HOURS . " hours:\r\n\r\n"
            . $link . "\r\n\r\n"
            . "If you did not create this account, you can ignore this email."
        );
    }

    public function sendEmailChange(array $reviewer, string $newEmail): bool
    {
        $link = $this->createLink((int) $reviewer['id'], $newEmail);
        if ($link === null) {
            return false;
        }

        $this->mailer->send(
            $newEmail,
            'Confirm your new Film Review email address',
            "Hello " . $reviewer['name'] . ",\r\n\r\n"
            . "Please confirm that this is your new email address by opening this link within "
            . self::TOKEN_HOURS . " hours:\r\n\r\n"
            . $link . "\r\n\r\n"
            . "Your email address will not change until you open the link."
        );
        $this->mailer->send(
            $reviewer['email'],
            'Your Film Review email address is being changed',
            "Hello " . $reviewer['name'] . ",\r\n\r\n"
            . "A change of email address to " . $newEmail . " was requested for your account.\r\n"
            . "If this was not you, log in and change your password, or contact us."
        );
        return true;
    }

    public function verify(string $token): ?array
    {
        $row = $this->tokensTable->find('token_hash', hash('sha256', $token))[0] ?? null;
        if ($row === null || strtotime((string) $row['expires_at']) < time()) {
            return null;
        }

        $reviewer = $this->reviewersTable->findById((int) $row['reviewer_id']);
        if ($reviewer === null) {
            return null;
        }

        if ($row['new_email'] !== null) {
            $owner = $this->reviewersTable->find('email', $row['new_email'])[0] ?? null;
            if ($owner !== null && (int) $owner['id'] !== (int) $reviewer['id']) {
                $this->deleteTokens((int) $reviewer['id']);
                return null;
            }
            $this->reviewersTable->save([
                'id' => (int) $reviewer['id'],
                'email' => $row['new_email'],
                'email_verified_at' => date('Y-m-d H:i:s'),
            ]);
        } elseif ($reviewer['email_verified_at'] === null) {
            $this->reviewersTable->save([
                'id' => (int) $reviewer['id'],
                'email_verified_at' => date('Y-m-d H:i:s'),
            ]);
        }
        $this->deleteTokens((int) $reviewer['id']);

        return $reviewer;
    }

    private function createLink(int $reviewerId, ?string $newEmail): ?string
    {
        if ($this->sentRecently($reviewerId)) {
            return null;
        }

        $this->deleteTokens($reviewerId);

        $token = bin2hex(random_bytes(32));
        $this->tokensTable->save([
            'reviewer_id' => $reviewerId,
            'token_hash' => hash('sha256', $token),
            'new_email' => $newEmail,
            'expires_at' => date('Y-m-d H:i:s', time() + self::TOKEN_HOURS * 3600),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return absoluteUrl(url('reviewer', 'verify', ['token' => $token]));
    }

    private function sentRecently(int $reviewerId): bool
    {
        $rows = $this->tokensTable->find('reviewer_id', $reviewerId, 'created_at DESC', 1);
        return $rows !== [] && strtotime((string) $rows[0]['created_at']) > time() - self::RESEND_INTERVAL_SECONDS;
    }

    private function deleteTokens(int $reviewerId): void
    {
        foreach ($this->tokensTable->find('reviewer_id', $reviewerId) as $row) {
            $this->tokensTable->delete((int) $row['id']);
        }
    }
}
