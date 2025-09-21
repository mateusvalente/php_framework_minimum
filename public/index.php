<?php

require_once '../Core/Router.php';
require_once '../Core/Database.php';
require_once '../Controllers/ClienteController.php';
require_once '../DAO/ClienteDAO.php';
require_once '../Models/Cliente.php';

use App\Core\Router;
use App\Controllers\ClienteController;

$router = new Router();

// Definindo rotas
$router->get('/clientes', [App\Controllers\ClienteController::class, 'index']);
$router->post('/cliente', [App\Controllers\ClienteController::class, 'store']);
$router->get('/cliente', [App\Controllers\ClienteController::class, 'show']);
$router->post('/cliente/update', [App\Controllers\ClienteController::class, 'update']);
$router->post('/cliente/delete', [App\Controllers\ClienteController::class, 'destroy']);
$router->get('/form', [ClienteController::class, 'form']);

$router->run();

/*
// Autoloader simples baseado em namespaces
spl_autoload_register(function ($class) {
    $baseDir = dirname(__DIR__) . '/app/';
    $class = str_replace('App\\', '', $class);
    $file = $baseDir . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;
use App\Controllers\ClienteController;

// Define e executa rotas
$router = new Router();

$router->get('/', [ClienteController::class, 'index']);
$router->post('/cliente', [ClienteController::class, 'store']);
$router->get('/cliente', [ClienteController::class, 'show']);
$router->post('/cliente/update', [ClienteController::class, 'update']);
$router->post('/cliente/delete', [ClienteController::class, 'destroy']);

$router->run();*/