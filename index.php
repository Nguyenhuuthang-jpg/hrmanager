<?php
require_once 'controllers/EmployeeController.php';

$action = $_GET['action'] ?? 'list';

$controller = new EmployeeController();

switch ($action) {
    case 'list':
        $controller->index();
        break;

    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'show':
        $controller->show();
        break;

    case 'edit':
        $controller->edit();
        break;

    case 'update':
        $controller->update();
        break;

    case 'delete':
        $controller->delete();
        break;

    default:
        $controller->index();
        break;
}