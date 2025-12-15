<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../controllers/FilmController.php';
require_once __DIR__ . '/../models/Film.php';

$controller = new FilmController();
$action = $_GET['action'] ?? 'list';

match($action) {
    'list' => $controller->list(),
    'detail' => $controller->detail(),
    'ajouter' => $controller->ajouter(),
    'modifier' => $controller->modifier(),
    'supprimer' => $controller->supprimer(),
    default => $controller->list()
};
