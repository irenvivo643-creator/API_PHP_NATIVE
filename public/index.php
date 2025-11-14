<?php
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/controllers/UserController.php';

use Src\Router;
use Src\Controllers\UserController;

$router = new Router();
$userController = new UserController();

// Sekarang path-nya cukup ini:
$router->add('GET', '/api/v1/users', [$userController, 'index']);
// Route user berdasarkan ID (ini penting)
$router->add('GET', '/api/v1/users/1',fn()=>$userController->show(1));


$router->run();
