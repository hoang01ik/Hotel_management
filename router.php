<?php

/**
 * Custom router for PHP built-in server to simulate .htaccess logic.
 */

if (file_exists(__DIR__ . '/public' . $_SERVER['REQUEST_URI'])) {
    return false; // serve the requested resource as-is.
}

// Redirect all clean URLs to index.php
$path = ltrim($_SERVER['REQUEST_URI'], '/');
$parts = explode('/', $path);

$_GET['controller'] = $parts[0] ?: 'Dashboard';
$_GET['action'] = $parts[1] ?: 'index';
$_GET['id'] = $parts[2] ?: null;

require_once __DIR__ . '/public/index.php';
