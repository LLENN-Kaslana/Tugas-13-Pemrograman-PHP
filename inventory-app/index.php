<?php
require_once 'config/database.php';
require_once 'app/controllers/ProductController.php';

$db = (new Database())->getConnection();
$controller = new ProductController($db);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'add':
        $controller->store();
        break;
    case 'delete':
        $controller->destroy($_GET['id']);
        break;
    default:
        $controller->render(); // Ini akan memanggil dashboard atau analytics berdasarkan ?page=
        break;
}