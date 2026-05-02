<?php

namespace App\Repositories;

use App\Models\Room;

interface IRoomRepository
{
    public function getAll(): array;
    public function getById(int $id): ?Room;
    public function create(Room $room): int;
    public function update(Room $room): void;
    public function updateStatus(int $id, string $status): void;
    public function delete(int $id): void;
    public function getRoomInventory(int $roomId): array;
}
