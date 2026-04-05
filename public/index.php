<?php

require_once __DIR__ . '/../src/autoloader.php';

// Get controller and action from URL (default to Dashboard/index)
$controllerName = $_GET['controller'] ?? 'Dashboard';
$actionName = $_GET['action'] ?? 'index';

// Mapping short names to full class names
$controllerClass = "App\\Controllers\\" . ucfirst($controllerName) . "Controller";

if (class_exists($controllerClass)) {
    $controller = new $controllerClass();
    
    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } else {
        http_response_code(404);
        echo "<h1>404 Action Not Found</h1>";
        echo "<p>Action '{$actionName}' not found in controller '{$controllerClass}'.</p>";
    }
} else {
    http_response_code(404);
    echo "<h1>404 Controller Not Found</h1>";
    echo "<p>Controller '{$controllerClass}' does not exist.</p>";
}
