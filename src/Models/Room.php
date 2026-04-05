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
        public float $electricity_price = 0.0,
        public array $utilities = []
    ) {}
}
