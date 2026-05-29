<?php

require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Models/Client.php';
require_once __DIR__ . '/../src/Controllers/ClientController.php';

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
