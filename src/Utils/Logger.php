<?php

namespace App\Utils;

class Logger
{
    private static bool $debug_enabled = true; // Hardcoded or from env
    private static string $base_path = __DIR__ . '/../../logs/';

    public static function setDebug(bool $enabled): void {
        self::$debug_enabled = $enabled;
    }

    public static function debug(string $message, array $context = []): void {
        if (!self::$debug_enabled) return;
        self::log('DEBUG', $message, $context, 'log_debug');
    }

    public static function info(string $message, array $context = []): void {
        self::log('INFO', $message, $context, 'log_debug');
    }

    public static function error(string $message, array $context = []): void {
        self::log('ERROR', $message, $context, 'log_error');
    }

    private static function log(string $level, string $message, array $context, string $subfolder): void {
        $date = date('d-m-Y');
        $time = date('H:i:s');
        $file = self::$base_path . $subfolder . "/log-{$date}.txt";
        
        $context_str = !empty($context) ? json_encode($context, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : "";
        $url = $_SERVER['REQUEST_URI'] ?? 'CLI';
        $method = $_SERVER['REQUEST_METHOD'] ?? '-';
        
        $log_entry = "[{$time}] [{$level}] [{$method} {$url}] - {$message} {$context_str}\n";

        if (!is_dir(dirname($file))) {
            mkdir(dirname($file), 0777, true);
        }

        file_put_contents($file, $log_entry, FILE_APPEND);
    }

    public static function handleException(\Throwable $exception): void {
        $message = sprintf(
            "Uncaught Exception: %s in %s on line %d",
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine()
        );
        $session_data = isset($_SESSION) ? $_SESSION : [];
        if (isset($session_data['user']['password'])) {
            $session_data['user']['password'] = '******';
        }

        $context = [
            'trace' => $exception->getTraceAsString(),
            'previous' => $exception->getPrevious() ? $exception->getPrevious()->getMessage() : null,
            'input' => $_POST + $_GET,
            'session' => $session_data,
            'server' => [
                'SERVER_SOFTWARE' => $_SERVER['SERVER_SOFTWARE'] ?? '-',
                'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? '-',
                'HTTP_USER_AGENT' => $_SERVER['HTTP_USER_AGENT'] ?? '-'
            ]
        ];
        self::error($message, $context);
    }

    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool {
        $message = "PHP Error [{$errno}]: {$errstr} in {$errfile} on line {$errline}";
        self::error($message);
        return false; // Let internal PHP error handler continue
    }
}
