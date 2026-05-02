<?php

namespace App\Models;

class Room
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $type,
        public string $price,
        public string $status,
        public int $floor = 1,
        public int $capacity = 2,
        public ?float $area = null,
        public ?string $description = null,
        public ?string $image_url = null,
        public array $utilities = [],
        public ?int $active_booking_id = null
    ) {}
}
