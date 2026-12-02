<?php
?>
<?= loadTemplate('partials/admin_nav.html.php', ['active' => 'reviewers']) ?>

<div class="page-header">
    <h1 class="h3 mb-0">Reviewers <span class="badge rounded-pill text-bg-primary"><?= h($total) ?></span></h1>
    <form method="get" action="<?= h(url('reviewer', 'list')) ?>" class="d-flex gap-2" role="search">
        <?= routeFields('reviewer', 'list') ?>
        <label for="search" class="visually-hidden">Search by email</label>
        <input type="search" id="search" name="search" class="form-control" placeholder="Search by email" maxlength="100" value="<?= h($search) ?>">
        <button type="submit" class="btn btn-brand">Search</button>
    </form>
</div>

<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <caption class="visually-hidden">Reviewer accounts</caption>
        <thead class="table-dark">
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($reviewers as $reviewer): ?>
            <?php $isSelf = (int) $reviewer['id'] === $adminId; $banned = (int) $reviewer['is_banned'] === 1; ?>
            <tr>
                <td><?= h($reviewer['name']) ?><?= $isSelf ? ' <span class="badge text-bg-secondary">you</span>' : '' ?></td>
                <td><?= h($reviewer['email']) ?></td>
                <td><span class="badge <?= $reviewer['role'] === 'admin' ? 'text-bg-warning' : 'text-bg-light' ?>"><?= h($reviewer['role']) ?></span></td>
                <td>
                    <?php if ($banned): ?>
                        <span class="badge text-bg-danger">Blocked</span>
                    <?php elseif (!$reviewer['has_password']): ?>
                        <span class="badge text-bg-secondary" title="Imported sample account without a password">No login</span>
                    <?php elseif (!$reviewer['is_verified']): ?>
                        <span class="badge text-bg-info" title="Has not opened the confirmation email yet">Unconfirmed</span>
                    <?php else: ?>
                        <span class="badge text-bg-success">Active</span>
                    <?php endif; ?>
                </td>
                <td class="text-end">
                    <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                        <a class="btn btn-sm btn-outline-theme" href="<?= h(url('reviewer', 'edit', ['id' => $reviewer['id']])) ?>">Edit</a>
                        <a class="btn btn-sm btn-outline-theme" href="<?= h(url('review', 'list', ['search' => $reviewer['name']])) ?>">Reviews</a>
                        <?php if (!$isSelf): ?>
                            <form method="post" action="<?= h(url('reviewer', 'ban')) ?>" class="m-0">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= h($reviewer['id']) ?>">
                                <button type="submit" class="btn btn-sm <?= $banned ? 'btn-success' : 'btn-warning' ?>"><?= $banned ? 'Unblock' : 'Block' ?></button>
                            </form>
                            <form method="post" action="<?= h(url('reviewer', 'delete')) ?>" class="m-0"
                                  data-confirm="Delete this account and all of its reviews?">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= h($reviewer['id']) ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= loadTemplate('partials/pagination.html.php', [
    'currentPage' => $currentPage,
    'totalPages' => $totalPages,
    'params' => ['controller' => 'reviewer', 'action' => 'list', 'search' => $search],
]) ?>
