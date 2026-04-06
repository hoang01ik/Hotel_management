<?php

namespace App\Models;

class Expense
{
    public function __construct(
        public ?int $id,
        public string $date,
        public string $category,
        public float $amount,
        public string $description,
        public string $status, // Paid, Pending
        public string $type = 'Expense', // Income, Expense
        public ?int $booking_id = null
    ) {}
}
