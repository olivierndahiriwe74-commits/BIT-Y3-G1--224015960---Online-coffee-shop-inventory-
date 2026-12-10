<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/models/Model.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/CrudController.php';
require_once __DIR__ . '/../app/controllers/StockController.php';

$page = $_GET['page'] ?? (is_logged_in() ? 'dashboard' : 'home');
$action = $_POST['action'] ?? '';

try {
    if ($action !== '') {
        verify_csrf();
        switch ($action) {
            case 'register': AuthController::register(); break;
            case 'login': AuthController::login(); break;
            case 'logout': AuthController::logout(); break;
            case 'save_product': CrudController::save('products'); break;
            case 'delete_product': CrudController::delete('products'); break;
            case 'save_supplier': CrudController::save('suppliers'); break;
            case 'delete_supplier': CrudController::delete('suppliers'); break;
            case 'save_user': CrudController::save('users'); break;
            case 'delete_user': CrudController::delete('users'); break;
            case 'save_movement': StockController::save(); break;
            case 'delete_movement': StockController::delete(); break;
            default: http_response_code(404); exit('Unknown action.');
        }
    }

    if (!in_array($page, ['home', 'login', 'register'], true)) {
        require_login();
    }
    if ($page === 'users') require_admin();
    if (in_array($page, ['products','suppliers'], true) && isset($_GET['edit'])) require_admin();
    if ($page === 'stock' && isset($_GET['edit'])) require_admin();

    $title = 'Online Coffee Shop Inventory';
    $contentFile = __DIR__ . '/../app/views/' . $page . '.php';
    $allowed = ['home','dashboard','products','suppliers','stock','users','login','register'];
    if (!in_array($page, $allowed, true) || !is_file($contentFile)) {
        http_response_code(404);
        $page = 'dashboard';
        $contentFile = __DIR__ . '/../app/views/dashboard.php';
    }

    if (in_array($page, ['login','register'], true) && is_logged_in()) {
        redirect('index.php?page=dashboard');
    }

    include __DIR__ . '/../app/views/layout.php';
} catch (Throwable $e) {
    http_response_code(500);
    error_log((string)$e);
    $errorMessage = 'Something went wrong. Please check the application logs.';
    if (APP_DEBUG) $errorMessage .= ' Details: ' . $e->getMessage();
    include __DIR__ . '/../app/views/error.php';
}
