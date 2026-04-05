<?php

namespace App\Models;

class Staff
{
    public function __construct(
        public int $id,
        public string $name,
        public string $position,
        public string $phone,
        public string $salary,
        public string $join_date
    ) {}
}
