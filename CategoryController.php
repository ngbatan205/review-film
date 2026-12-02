<?php
declare(strict_types=1);

class CategoryController
{
    private DatabaseTable $categoriesTable;
    private Authentication $authentication;

    public function __construct(DatabaseTable $categoriesTable, Authentication $authentication)
    {
        $this->categoriesTable = $categoriesTable;
        $this->authentication = $authentication;
    }

    public function list(): array
    {
        $this->authentication->requireAdmin();
        return $this->listPage([], ['id' => '', 'name' => '']);
    }

    public function edit(): array
    {
        $this->authentication->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $category = $this->findCategory(positiveInt($_GET['id'] ?? null));
            return page('Edit category', 'admin_editcategory.html.php', ['category' => $category, 'errors' => []]);
        }

        requirePost();
        $rawId = $_POST['id'] ?? '';
        $existing = $rawId === '' ? null : $this->findCategory(positiveInt($rawId));
        $name = postText('name');

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Please enter a category name.';
        } elseif (mb_strlen($name) > 50) {
            $errors['name'] = 'The category name must be 50 characters or fewer.';
        } else {
            $same = $this->categoriesTable->find('name', $name)[0] ?? null;
            if ($same !== null && (int) $same['id'] !== (int) ($existing['id'] ?? 0)) {
                $errors['name'] = 'A category with that name already exists.';
            }
        }

        if ($errors === []) {
            $record = ['name' => $name];
            if ($existing !== null) {
                $record['id'] = (int) $existing['id'];
            }
            $this->categoriesTable->save($record);
            flash($existing === null ? 'Category added.' : 'Category renamed.');
            redirect(url('category', 'list'));
        }

        http_response_code(422);
        $category = ['id' => $existing['id'] ?? '', 'name' => $name];
        if ($existing !== null) {
            return page('Edit category', 'admin_editcategory.html.php', ['category' => $category, 'errors' => $errors]);
        }
        return $this->listPage($errors, $category);
    }

    public function delete(): array
    {
        $this->authentication->requireAdmin();
        requirePost();

        $category = $this->findCategory(positiveInt($_POST['id'] ?? null));
        $this->categoriesTable->delete((int) $category['id']);

        flash('Category "' . $category['name'] . '" has been deleted.');
        redirect(url('category', 'list'));
        return [];
    }

    private function listPage(array $errors, array $newCategory): array
    {
        return page('Categories', 'admin_categories.html.php', [
            'categories' => $this->categoriesTable->findAll('name ASC'),
            'errors' => $errors,
            'newCategory' => $newCategory,
        ]);
    }

    private function findCategory(int $id): array
    {
        $category = $this->categoriesTable->findById($id);
        if ($category === null) {
            throw new HttpError(404, 'That category could not be found.');
        }
        return $category;
    }
}
