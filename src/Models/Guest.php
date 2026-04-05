<?php

namespace App\Models;

class Guest
{
    public function __construct(
        public ?int $id,
        public string $name,
        public ?string $phone,
        public ?string $email,
        public ?string $id_card,
        public ?string $address = null,
        public ?string $last_visit = null
    ) {}
}
