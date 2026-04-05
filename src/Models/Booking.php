<?php

namespace App\Models;

class Booking
{
    public function __construct(
        public ?int $id,
        public int $guest_id,
        public int $room_id,
        public string $check_in,
        public string $check_out,
        public float $total_price,
        public string $status, // Confirmed, CheckedIn, CheckedOut, Cancelled
        public ?string $guest_name = null,
        public ?string $room_name = null
    ) {}
}
