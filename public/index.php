<?php

require_once __DIR__ . '/../src/autoloader.php';

use App\Core\Router;
use App\Controllers\DashboardController;
use App\Controllers\RoomController;

$router = new Router();

// Define routes
$router->get('/', [DashboardController::class, 'index']);
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/rooms', [RoomController::class, 'index']);
// TODO: Add more routes for guests, bookings, etc.

$router->dispatch();
