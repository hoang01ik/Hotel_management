<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../src/bootstrap.php';

// Parse the REQUEST_URI for clean URLs
$requestUri = $_SERVER['REQUEST_URI'];
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if ($basePath !== '/' && strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

$path = parse_url($requestUri, PHP_URL_PATH);
$parts = explode('/', trim($path, '/'));

// Defaults
$controllerName = 'Dashboard';
$actionName = 'index';
$id = null;

// Routing logic
if (!empty($parts[0])) {
    // Check for special routes like /login
    if (strtolower($parts[0]) === 'login') {
        $controllerName = 'Auth';
        $actionName = 'login';
    } elseif (strtolower($parts[0]) === 'logout') {
        $controllerName = 'Auth';
        $actionName = 'logout';
    } else {
        $controllerName = ucfirst($parts[0]);
        if (!empty($parts[1])) {
            $actionName = $parts[1];
            if (!empty($parts[2])) {
                $id = $parts[2];
            }
        }
    }
}

// Fallback for query parameters if they exist (compatibility)
if (isset($_GET['controller'])) $controllerName = ucfirst($_GET['controller']);
if (isset($_GET['action'])) $actionName = $_GET['action'];
if (isset($_GET['id'])) $id = $_GET['id'];

// Simple Auth Check
if (!isset($_SESSION['user']) && $controllerName !== 'Auth') {
    header('Location: /login');
    exit();
}

// Mapping short names to full class names
$controllerClass = "App\\Controllers\\" . $controllerName . "Controller";

if (class_exists($controllerClass)) {
    $controller = new $controllerClass();
    
    // Log the execution
    \App\Utils\Logger::debug("Executing: {$controllerClass}::{$actionName} with ID: " . ($id ?? 'none'));

    if (method_exists($controller, $actionName)) {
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
