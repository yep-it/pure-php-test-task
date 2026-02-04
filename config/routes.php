<?php

use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Core\Router;

/** @var Router $router */
$router->get('/', [UserController::class, 'index']);
$router->post('/users/store', [UserController::class, 'store']);
$router->post('/users/update', [UserController::class, 'update']);
$router->delete('/users/delete', [UserController::class, 'delete']);
$router->get('/users/table', [UserController::class, 'fetchTable']);

$router->get('/products/table', [ProductController::class, 'fetchTable']);
