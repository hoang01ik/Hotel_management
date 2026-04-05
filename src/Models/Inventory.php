<?php

namespace App\Models;

class Inventory
{
    public function __construct(
        public ?int $id,
        public string $name,
        public int $qty,
        public string $unit,
        public string $status
    ) {}
}
