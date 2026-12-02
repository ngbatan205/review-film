<?php
declare(strict_types=1);

date_default_timezone_set('Europe/London');

$cookiePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
session_name('COMP1842FILMS');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => $cookiePath,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', '1');
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

header("Content-Security-Policy: default-src 'self'; "
    . "script-src 'self' https://cdn.jsdelivr.net; "
    . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com; "
    . "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net data:; "
    . "img-src 'self' data: blob:; connect-src 'self' https://cdn.jsdelivr.net; "
    . "form-action 'self'; frame-ancestors 'self'; base-uri 'self'; object-src 'none'");

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/classes/DatabaseTable.php';
require __DIR__ . '/classes/FilmTable.php';
require __DIR__ . '/classes/ReviewTable.php';
require __DIR__ . '/classes/ReportTable.php';
require __DIR__ . '/classes/HtmlSanitizer.php';
require __DIR__ . '/classes/Authentication.php';
require __DIR__ . '/classes/LoginThrottle.php';
require __DIR__ . '/classes/ImageUpload.php';
require __DIR__ . '/classes/Mailer.php';
require __DIR__ . '/classes/EmailVerification.php';
require __DIR__ . '/controllers/FilmController.php';
require __DIR__ . '/controllers/ReviewController.php';
require __DIR__ . '/controllers/ReviewerController.php';
require __DIR__ . '/controllers/Login.php';
require __DIR__ . '/controllers/PasswordController.php';
require __DIR__ . '/controllers/CategoryController.php';
require __DIR__ . '/controllers/ContactController.php';
require __DIR__ . '/controllers/AdminController.php';
require __DIR__ . '/controllers/AccountController.php';
require __DIR__ . '/controllers/ReportController.php';

$routes = [
    'film' => [
        'home' => ['GET'],
        'list' => ['GET'],
        'view' => ['GET'],
        'edit' => ['GET', 'POST'],
        'delete' => ['POST'],
    ],
    'review' => [
        'list' => ['GET'],
        'view' => ['GET'],
        'edit' => ['GET', 'POST'],
        'delete' => ['POST'],
    ],
    'reviewer' => [
        'registrationForm' => ['GET'],
        'registrationFormSubmit' => ['POST'],
        'success' => ['GET'],
        'verify' => ['GET'],
        'resendForm' => ['GET'],
        'resendSubmit' => ['POST'],
        'list' => ['GET'],
        'edit' => ['GET', 'POST'],
        'ban' => ['POST'],
        'delete' => ['POST'],
    ],
    'login' => [
        'loginForm' => ['GET'],
        'loginSubmit' => ['POST'],
        'logout' => ['POST'],
    ],
    'password' => [
        'forgotForm' => ['GET'],
        'forgotSubmit' => ['POST'],
        'resetForm' => ['GET'],
        'resetSubmit' => ['POST'],
    ],
    'category' => [
        'list' => ['GET'],
        'edit' => ['GET', 'POST'],
        'delete' => ['POST'],
    ],
    'contact' => [
        'form' => ['GET'],
        'submit' => ['POST'],
        'list' => ['GET'],
        'delete' => ['POST'],
    ],
    'admin' => [
        'dashboard' => ['GET'],
    ],
    'account' => [
        'view' => ['GET'],
        'profile' => ['POST'],
        'email' => ['POST'],
        'password' => ['POST'],
    ],
    'report' => [
        'submit' => ['POST'],
        'list' => ['GET'],
        'dismiss' => ['POST'],
        'remove' => ['POST'],
    ],
];

$user = null;
$controllerName = 'film';

try {
    $controllerName = $_GET['controller'] ?? 'film';
    $action = $_GET['action'] ?? 'home';

    if (isset($_GET['notfound']) || !is_string($controllerName) || !is_string($action) || !isset($routes[$controllerName][$action])) {
        $controllerName = 'film';
        throw new HttpError(404, 'The page you requested does not exist.');
    }

    $method = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];
    if (!in_array($method, $routes[$controllerName][$action], true)) {
        header('Allow: ' . implode(', ', $routes[$controllerName][$action]));
        throw new HttpError(405, 'This page does not accept that request method.');
    }

    require __DIR__ . '/includes/DatabaseConnection.php';

    $filmsTable = new FilmTable($pdo);
    $reviewsTable = new ReviewTable($pdo);
    $reportsTable = new ReportTable($pdo);
    $reviewersTable = new DatabaseTable($pdo, 'reviewer', 'id');
    $categoriesTable = new DatabaseTable($pdo, 'category', 'id');
    $contactsTable = new DatabaseTable($pdo, 'contact', 'id');
    $resetsTable = new DatabaseTable($pdo, 'password_reset', 'id');
    $verificationsTable = new DatabaseTable($pdo, 'email_verification', 'id');

    $authentication = new Authentication($reviewersTable);
    $imageUpload = new ImageUpload(__DIR__ . '/uploads');
    $mailer = new Mailer(__DIR__ . '/storage/mail');

    switch ($controllerName) {
        case 'film':
            $controller = new FilmController($filmsTable, $reviewsTable, $categoriesTable, $authentication, $imageUpload);
            break;
        case 'review':
            $controller = new ReviewController($reviewsTable, $filmsTable, $reportsTable, $authentication, new HtmlSanitizer());
            break;
        case 'reviewer':
            $controller = new ReviewerController(
                $reviewersTable,
                $authentication,
                new EmailVerification($reviewersTable, $verificationsTable, $mailer)
            );
            break;
        case 'login':
            $controller = new Login($authentication, new LoginThrottle($pdo));
            break;
        case 'password':
            $controller = new PasswordController($reviewersTable, $resetsTable, $mailer);
            break;
        case 'category':
            $controller = new CategoryController($categoriesTable, $authentication);
            break;
        case 'contact':
            $controller = new ContactController($contactsTable, $authentication, $mailer);
            break;
        case 'account':
            $controller = new AccountController(
                $reviewersTable,
                $reviewsTable,
                $authentication,
                new EmailVerification($reviewersTable, $verificationsTable, $mailer)
            );
            break;
        case 'report':
            $controller = new ReportController($reportsTable, $reviewsTable, $authentication);
            break;
        default:
            $controller = new AdminController($filmsTable, $reviewsTable, $reviewersTable, $categoriesTable, $contactsTable, $reportsTable, $authentication);
    }

    $page = $controller->$action();
    $user = $authentication->getUser();
} catch (HttpError $e) {
    http_response_code($e->status);
    $page = page('Error ' . $e->status, 'error.html.php', [
        'status' => $e->status,
        'message' => $e->getMessage(),
    ]);
    if (isset($authentication)) {
        $user = $authentication->getUser();
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    $page = page('Database error', 'error.html.php', [
        'status' => 500,
        'message' => 'A database error occurred. Check includes/DatabaseConnection.php and that database/comp1842_films.sql has been imported.',
    ]);
}

function activeMenu(string $controller, string $action): string
{
    switch ($controller) {
        case 'film':
            return $action === 'home' ? 'home' : 'films';
        case 'review':
            if ($action === 'edit') {
                return empty($_GET['id']) && empty($_POST['id']) ? 'write' : 'mine';
            }
            return $action === 'list' && isset($_GET['mine']) ? 'mine' : 'reviews';
        case 'contact':
            return in_array($action, ['form', 'submit'], true) ? 'contact' : 'admin';
        case 'admin':
        case 'category':
        case 'report':
            return 'admin';
        case 'account':
            return 'account';
        case 'reviewer':
            return in_array($action, ['list', 'edit', 'ban', 'delete'], true) ? 'admin' : 'register';
        case 'login':
        case 'password':
            return 'login';
        default:
            return '';
    }
}

$output = loadTemplate($page['template'], $page['variables']);
$requestedAction = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'home';

echo loadTemplate('layout.html.php', [
    'title' => $page['title'],
    'output' => $output,
    'user' => $user,
    'isAdmin' => $user !== null && $user['role'] === 'admin',
    'menu' => activeMenu($controllerName, $requestedAction),
    'flash' => takeFlash(),
]);
