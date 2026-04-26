<?php

require_once __DIR__ . '/../app/Helpers.php';
require_once __DIR__ . '/../app/Controllers/TaskController.php';

// Parse URL
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$controller = new TaskController();

switch ($requestUri) {
    case '/':
    case '/index.php':
        $controller->index();
        break;
        
    case '/store':
        $controller->store();
        break;
        
    case '/update':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $controller->update($id);
        } else {
            redirect('/');
        }
        break;
        
    case '/destroy':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $controller->destroy($id);
        } else {
            redirect('/');
        }
        break;
        
    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
