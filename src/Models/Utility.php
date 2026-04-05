<?php

namespace App\Models;

class Utility
{
    public function __construct(
        public ?int $id,
        public string $name,
        public ?string $icon = 'fa-tag'
    ) {}
}
