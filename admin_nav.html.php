<?php
$items = [
    'dashboard' => ['Dashboard', url('admin', 'dashboard')],
    'films' => ['Films', url('film', 'list')],
    'reviews' => ['Reviews', url('review', 'list')],
    'reports' => ['Reports', url('report', 'list')],
    'reviewers' => ['Reviewers', url('reviewer', 'list')],
    'categories' => ['Categories', url('category', 'list')],
    'contacts' => ['Messages', url('contact', 'list')],
];
?>
<nav aria-label="Admin sections" class="admin-tabs mb-4">
    <ul class="nav nav-pills flex-wrap gap-1">
        <?php foreach ($items as $key => [$label, $url]): ?>
            <li class="nav-item">
                <a class="nav-link<?= $key === $active ? ' active" aria-current="page' : '' ?>" href="<?= h($url) ?>"><?= h($label) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
