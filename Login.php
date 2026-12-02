<?php
declare(strict_types=1);

class Login
{
    private Authentication $authentication;
    private LoginThrottle $throttle;

    public function __construct(Authentication $authentication, LoginThrottle $throttle)
    {
        $this->authentication = $authentication;
        $this->throttle = $throttle;
    }

    public function loginForm(): array
    {
        return page('Log in', 'loginform.html.php', ['error' => null, 'email' => '', 'unverified' => false]);
    }

    public function loginSubmit(): array
    {
        requirePost();

        $email = postText('email');
        $password = $_POST['password'] ?? '';
        if (!is_string($password)) {
            throw new HttpError(400, 'Invalid form data.');
        }

        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        if ($this->throttle->isBlocked($email, $ip)) {
            http_response_code(429);
            header('Retry-After: ' . LoginThrottle::WINDOW_MINUTES * 60);
            return page('Log in', 'loginform.html.php', [
                'error' => 'Too many failed log in attempts. Please wait ' . LoginThrottle::WINDOW_MINUTES
                    . ' minutes and try again, or reset your password.',
                'email' => $email,
                'unverified' => false,
            ]);
        }

        $result = $this->authentication->login($email, $password);

        if ($result === Authentication::INVALID) {
            $this->throttle->recordFailure($email, $ip);
        } else {
            $this->throttle->clear($email);
        }

        if ($result === Authentication::OK) {
            flash('Welcome back! You are now logged in.');
            redirect($this->authentication->isAdmin()
                ? url('admin', 'dashboard')
                : url('review', 'list', ['mine' => '1']));
        }

        $unverified = false;
        if ($result === Authentication::BANNED) {
            http_response_code(403);
            $error = 'This account has been blocked by an administrator. Please use the contact page if you think this is a mistake.';
        } elseif ($result === Authentication::UNVERIFIED) {
            http_response_code(403);
            $error = 'Please confirm your email address first. Open the link in the email we sent when you signed up.';
            $unverified = true;
        } else {
            http_response_code(401);
            $error = 'Invalid email address or password.';
        }

        return page('Log in', 'loginform.html.php', ['error' => $error, 'email' => $email, 'unverified' => $unverified]);
    }

    public function logout(): array
    {
        requirePost();
        $this->authentication->logout();
        flash('You have been logged out.');
        redirect(basePath());
        return [];
    }
}
