<?php

namespace App\Controllers;

abstract class Controller
{
    protected function render(string $viewPath, array $data = []): void
    {
        // Extract data to be available in view
        extract($data);

        // Buffer the output
        ob_start();
        $base_dir = dirname(__DIR__) . '/Views/';
        $viewFile = $base_dir . str_replace('.', '/', $viewPath) . '.php';

        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "View file not found: {$viewFile}";
        }

        $content = ob_get_clean();

        // Wrap with layout if necessary
        require $base_dir . 'layout/main.php';
    }
    protected function checkAccess(array $allowedRoles): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit();
        }

        $userRole = $_SESSION['user']['role'];
        if (!in_array($userRole, $allowedRoles)) {
            // In a real app, render a nice 403 page
            http_response_code(403);
            die("<div style='font-family:sans-serif; text-align:center; margin-top:50px;'><h1>403 - Truy cập bị từ chối</h1><p>Bạn không có quyền thực hiện hành động này.</p><a href='index.php'>Quay lại trang chủ</a></div>");
        }
    }
}
