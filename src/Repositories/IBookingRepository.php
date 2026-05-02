<?php

namespace App\Repositories;

use App\Models\Booking;

interface IBookingRepository
{
    public function getAll(?int $roomId = null, ?int $guestId = null, ?string $status = null): array;
    public function getById(int $id): ?Booking;
    public function create(Booking $booking): int;
    public function updateStatus(int $id, string $status): void;
    public function updatePrice(int $id, float $totalPrice): void;
    public function autoCheckoutExpired(): int;
    public function delete(int $id): void;
}
