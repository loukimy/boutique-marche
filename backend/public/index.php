<?php
declare(strict_types=1);

/**
 * Doukkane — Front Controller
 * Point d'entrée unique pour toutes les requêtes API.
 * Usage: php -S localhost:8000 -t public/
 */

require __DIR__ . '/../config/autoload.php';

use Doukkane\Core\Router;
use Doukkane\Core\Request;
use Doukkane\Core\Response;
use Doukkane\Middleware\AuthMiddleware;
use Doukkane\Middleware\CsrfMiddleware;

// Headers CORS pour le frontend
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Redirect index.php to frontend
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($uri === '/' || $uri === '/index.php') {
    header('Location: /frontend/pages/login.html');
    exit;
}

$request  = new Request();
$router   = new Router();

// =====================================================
// Routes publiques
// =====================================================
$router->post('/api/auth/login', [\Doukkane\Controllers\AuthController::class, 'login']);

// CSRF token
$router->get('/api/csrf-token', function () {
    $token = CsrfMiddleware::generateToken();
    Response::success(['token' => $token]);
});

// =====================================================
// Routes protégées (authentification requise)
// =====================================================
$router->post('/api/auth/logout', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    (new \Doukkane\Controllers\AuthController())->logout($req);
});

$router->get('/api/auth/me', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    (new \Doukkane\Controllers\AuthController())->me($req);
});

// =====================================================
// Dashboard
// =====================================================
$router->get('/api/dashboard/summary', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'dashboard_consulter')) return;
    (new \Doukkane\Controllers\DashboardController())->summary($req);
});

// =====================================================
// Categories
// =====================================================
$router->get('/api/categories', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'articles_consulter')) return;
    (new \Doukkane\Controllers\CategoryController())->index($req);
});

$router->post('/api/categories', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'categories_gerer')) return;
    (new \Doukkane\Controllers\CategoryController())->store($req);
});

$router->put('/api/categories/{id}', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'categories_gerer')) return;
    (new \Doukkane\Controllers\CategoryController())->update($req);
});

$router->delete('/api/categories/{id}', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'categories_gerer')) return;
    (new \Doukkane\Controllers\CategoryController())->destroy($req);
});

// =====================================================
// Products
// =====================================================
$router->get('/api/products/search', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'articles_consulter')) return;
    (new \Doukkane\Controllers\ProductController())->search($req);
});

$router->get('/api/products', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'articles_consulter')) return;
    (new \Doukkane\Controllers\ProductController())->index($req);
});

$router->get('/api/products/{id}', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'articles_consulter')) return;
    (new \Doukkane\Controllers\ProductController())->show($req);
});

$router->post('/api/products', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'articles_gerer')) return;
    (new \Doukkane\Controllers\ProductController())->store($req);
});

$router->put('/api/products/{id}', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'articles_gerer')) return;
    (new \Doukkane\Controllers\ProductController())->update($req);
});

$router->delete('/api/products/{id}', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'articles_gerer')) return;
    (new \Doukkane\Controllers\ProductController())->destroy($req);
});

// =====================================================
// Sales (Caisse)
// =====================================================
$router->post('/api/sales', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'vente')) return;
    (new \Doukkane\Controllers\SaleController())->store($req);
});

$router->get('/api/sales', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'factures_consulter')) return;
    (new \Doukkane\Controllers\SaleController())->index($req);
});

// =====================================================
// Invoices
// =====================================================
$router->get('/api/invoices', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'factures_consulter')) return;
    (new \Doukkane\Controllers\InvoiceController())->index($req);
});

$router->get('/api/invoices/{id}', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'factures_consulter')) return;
    (new \Doukkane\Controllers\InvoiceController())->show($req);
});

// =====================================================
// Users
// =====================================================
$router->get('/api/users', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'utilisateurs_gerer')) return;
    (new \Doukkane\Controllers\UserController())->index($req);
});

$router->post('/api/users', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'utilisateurs_gerer')) return;
    (new \Doukkane\Controllers\UserController())->store($req);
});

$router->put('/api/users/{id}', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'utilisateurs_gerer')) return;
    (new \Doukkane\Controllers\UserController())->update($req);
});

$router->delete('/api/users/{id}', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'utilisateurs_gerer')) return;
    (new \Doukkane\Controllers\UserController())->destroy($req);
});

// =====================================================
// Settings
// =====================================================
$router->get('/api/settings', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'parametres_gerer')) return;
    (new \Doukkane\Controllers\SettingsController())->index($req);
});

$router->put('/api/settings', function (Request $req) {
    if (AuthMiddleware::handle($req) === null) return;
    if (!\Doukkane\Middleware\PermissionMiddleware::check($req, 'parametres_gerer')) return;
    (new \Doukkane\Controllers\SettingsController())->update($req);
});

// =====================================================
// Dispatch
// =====================================================
$router->dispatch($request);
