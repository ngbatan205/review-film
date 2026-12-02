<div class="form-box text-center">
    <h1 class="h3">📧 Check your email</h1>
    <p>Your account has been created. We have sent you an email with a link to confirm your email address.
        You can log in after you have opened that link. The link is valid for 24 hours.</p>
    <p class="small text-muted">No email? Check your spam folder, or
        <a href="<?= h(url('reviewer', 'resendForm')) ?>">send the confirmation link again</a>.</p>
    <a class="btn btn-brand" href="<?= h(url('login', 'loginForm')) ?>">Go to log in</a>
</div>
