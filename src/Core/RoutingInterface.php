<?php

namespace App\Core;

interface RoutingInterface
{
    public function get(string $path, callable|array $action): void;
    public function post(string $path, callable|array $action): void;
    public function dispatch(): void;
}
