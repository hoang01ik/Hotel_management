<?php

namespace App\Repositories;

use App\Models\Booking;

interface IBookingRepository
{
    public function getAll(): array;
    public function getById(int $id): ?Booking;
    public function create(Booking $booking): int;
    public function updateStatus(int $id, string $status): void;
    public function delete(int $id): void;
}
