<?php

namespace App\Models;

class Payroll
{
    public function __construct(
        public ?int $id,
        public int $staff_id,
        public string $month,
        public float $amount,
        public string $status, // Pending, Paid
        public float $bonus = 0,
        public float $penalty = 0,
        public ?string $bonus_reason = null,
        public ?string $penalty_reason = null,
        public ?string $paid_at = null,
        public ?string $staff_name = null,
        public ?string $position = null
    ) {}

    public function getNetAmount(): float {
        return $this->amount + $this->bonus - $this->penalty;
    }
}
