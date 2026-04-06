<?php
session_start();

require_once __DIR__ . '/../src/bootstrap.php';

// Get parameters from URL
$controllerName = $_GET['controller'] ?? 'Dashboard';
$actionName = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Simple Auth Check
if (!isset($_SESSION['user']) && $controllerName !== 'Auth') {
    header('Location: index.php?controller=Auth&action=login');
    exit();
}

// Mapping short names to full class names
$controllerClass = "App\\Controllers\\" . ucfirst($controllerName) . "Controller";

if (class_exists($controllerClass)) {
    $controller = new $controllerClass();
    
    // Log the execution
    \App\Utils\Logger::debug("Executing: {$controllerClass}::{$actionName}");

    if (method_exists($controller, $actionName)) {
        // Pass $id if any action needs it
        $controller->$actionName($id);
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
