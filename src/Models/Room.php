<?php

namespace App\Models;

class Room
{
    public function __construct(
        public int $id,
        public string $name,
        public string $type,
        public string $status,
        public string $price,
        public array $utilities = []
    ) {}
}
