
<?php

require_once __DIR__ . '/../app/helpers/auth.php';

requireLogin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/controllers/SirkulasiController.php';

$controller = new SirkulasiController($pdo);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'return':
        $controller->returnBook();
        break;

    default:
        $controller->index();
        break;
}
