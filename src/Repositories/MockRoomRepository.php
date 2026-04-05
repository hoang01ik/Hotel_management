<?php

namespace App\Repositories;

use App\Models\Room;

class MockRoomRepository implements IRoomRepository
{
    private array $rooms = [];

    public function __construct()
    {
        // Initial Mock Data
        $this->rooms = [
            new Room(1, '101', 'Phòng Đơn', 'Vacant', '500,000 ₫'),
            new Room(2, '102', 'Phòng Đôi', 'Occupied', '850,000 ₫'),
            new Room(3, '201', 'Phòng VIP', 'Cleaning', '1,200,000 ₫'),
            new Room(4, '202', 'Phòng VIP', 'Vacant', '1,200,000 ₫'),
            new Room(5, '301', 'Phòng Gia Đình', 'Stayover', '1,500,000 ₫'),
        ];
    }

    public function getAll(): array
    {
        return $this->rooms;
    }

    public function getById(int $id): ?Room
    {
        foreach ($this->rooms as $room) {
            if ($room->id === $id) return $room;
        }
        return null;
    }

    public function create(Room $room): void { $this->rooms[] = $room; }
    public function update(Room $room): void { /* Mock update */ }
    public function delete(int $id): void { /* Mock delete */ }
}
