<?php
$active = static function (string $name) use ($menu): string {
    return $menu === $name ? ' active" aria-current="page' : '';
};
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | Film Review</title>
        <script src="<?= h(asset('assets/theme.js')) ?>"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha256-PI8n5gCcz9cQqQXm3PEtDuPG8qx9oFsFctPg0S5zb8g=" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="<?= h(asset('assets/film.css')) ?>">
    <script src="<?= h(asset('assets/app.js')) ?>" defer></script>
</head>
<body>
<a class="visually-hidden-focusable skip-link" href="#main">Skip to main content</a>

<header class="site-header text-center">
    <a href="<?= h(basePath()) ?>" class="brand">🎬 FILM REVIEW</a>
    <span class="header-sub">Discover films · Share your reviews</span>
</header>

<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top" aria-label="Main navigation">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link<?= $active('home') ?>" href="<?= h(basePath()) ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link<?= $active('films') ?>" href="<?= h(url('film', 'list')) ?>">Films</a></li>
                <li class="nav-item"><a class="nav-link<?= $active('reviews') ?>" href="<?= h(url('review', 'list')) ?>">Reviews</a></li>
                <?php if ($user): ?>
                    <li class="nav-item"><a class="nav-link<?= $active('write') ?>" href="<?= h(url('review', 'edit')) ?>">Write a review</a></li>
                    <li class="nav-item"><a class="nav-link<?= $active('mine') ?>" href="<?= h(url('review', 'list', ['mine' => '1'])) ?>">My reviews</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link<?= $active('contact') ?>" href="<?= h(url('contact', 'form')) ?>">Contact</a></li>
                <?php if ($isAdmin): ?>
                    <li class="nav-item"><a class="nav-link admin-link<?= $active('admin') ?>" href="<?= h(url('admin', 'dashboard')) ?>">Admin</a></li>
                <?php endif; ?>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2 py-2 py-lg-0">
                <label for="theme-select" class="visually-hidden">Colour theme</label>
                <select id="theme-select" class="form-select form-select-sm theme-select" title="Colour theme">
                    <option value="auto">Theme: auto</option>
                    <option value="light">Theme: light</option>
                    <option value="dark">Theme: dark</option>
                </select>
                <?php if ($user): ?>
                    <a class="btn btn-sm btn-outline-light<?= $active('account') ?>" href="<?= h(url('account', 'view')) ?>"
                       title="My account">👤 <?= h($user['name']) ?><?= $isAdmin ? ' <span class="badge text-bg-warning">admin</span>' : '' ?></a>
                    <form method="post" action="<?= h(url('login', 'logout')) ?>" class="m-0">
                        <?= csrfField() ?>
                        <button type="submit" class="btn btn-sm btn-outline-light">Log out</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-light<?= $menu === 'login' ? ' active" aria-current="page' : '' ?>" href="<?= h(url('login', 'loginForm')) ?>">Log in</a>
                    <a class="btn btn-sm btn-brand<?= $menu === 'register' ? ' active" aria-current="page' : '' ?>" href="<?= h(url('reviewer', 'registrationForm')) ?>">Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main id="main" class="container-xl py-4">
    <?php if (!empty($flash)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="status">
            <?= h($flash) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?= $output ?>
</main>

<footer class="site-footer">
    <div class="container-xl d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; <?= date('Y') ?> Film Review · COMP1842 coursework</span>
        <a href="<?= h(url('contact', 'form')) ?>">Contact us</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
