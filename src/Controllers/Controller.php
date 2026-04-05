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
}
