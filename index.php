<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/AppModel.php';

$page = $_GET['page'] ?? (is_logged_in() ? 'dashboard' : 'login');

try {
    $db = Database::connect();
    $model = new AppModel($db);
} catch (Throwable $databaseError) {
    $dbError = $databaseError->getMessage();
    $page = 'setup_required';
}

function redirect_to(string $page): void
{
    header("Location: index.php?page={$page}");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($dbError)) {
    require __DIR__ . '/controllers/actions.php';
}

if ($page === 'logout') {
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

$publicPages = ['login', 'register'];
if (!in_array($page, $publicPages, true) && empty($dbError)) {
    require_login();
}

$view = __DIR__ . "/views/{$page}.php";
if (!file_exists($view)) {
    $page = 'dashboard';
    $view = __DIR__ . '/views/dashboard.php';
}

require __DIR__ . '/views/layout/header.php';
require $view;
require __DIR__ . '/views/layout/footer.php';
