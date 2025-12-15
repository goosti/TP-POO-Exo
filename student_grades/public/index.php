<?php
declare(strict_types=1);


$basePath = dirname(__DIR__);

require $basePath . '/config/config.php';
require $basePath . '/config/Database.php';
require $basePath . '/models/Student.php';
require $basePath . '/controllers/StudentController.php';


$controller = new StudentController();

$route = $_GET['action'] ?? null;

$routes = [
    'index'  => 'index',
    'show'   => 'show',
    'create' => 'create',
    'edit'   => 'edit',
    'delete' => 'delete',
];

$method = $routes[$route] ?? 'index';

if (!method_exists($controller, $method)) {
    $method = 'index';
}

$controller->$method();
