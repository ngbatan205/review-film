<?php
if ($totalPages <= 1) {
    return;
}
$link = static function (int $number) use ($params): string {
    $controller = $params['controller'];
    $action = $params['action'];
    unset($params['controller'], $params['action']);
    return h(url($controller, $action, $params + ['page' => $number]));
};
?>
<nav aria-label="Pages" class="mt-4">
    <ul class="pagination justify-content-center flex-wrap">
        <li class="page-item<?= $currentPage <= 1 ? ' disabled' : '' ?>">
            <a class="page-link" href="<?= $link(max(1, $currentPage - 1)) ?>" aria-label="Previous page">&laquo; Previous</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item<?= $i === $currentPage ? ' active' : '' ?>">
                <a class="page-link" href="<?= $link($i) ?>"<?= $i === $currentPage ? ' aria-current="page"' : '' ?>><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item<?= $currentPage >= $totalPages ? ' disabled' : '' ?>">
            <a class="page-link" href="<?= $link(min($totalPages, $currentPage + 1)) ?>" aria-label="Next page">Next &raquo;</a>
        </li>
    </ul>
</nav>
