<?php

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    // Fallback simple autoloader
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        $base_dir = __DIR__ . '/../src/';
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    });
}

use App\Core\Router;
use App\Controllers\ClientController;

$router = new Router();

// Rotas
$router->get('/', [ClientController::class, 'index']);
$router->get('/create', [ClientController::class, 'create']);
$router->post('/store', [ClientController::class, 'store']);
$router->get('/edit', [ClientController::class, 'edit']);
$router->post('/update', [ClientController::class, 'update']);
$router->get('/delete', [ClientController::class, 'delete']);

// Despacha a rota atual
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($uri, $method);
