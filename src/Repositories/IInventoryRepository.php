<?php

namespace App\Repositories;

use App\Models\Inventory;

interface IInventoryRepository
{
    public function getAll(): array;
    public function getById(int $id): ?Inventory;
    public function create(Inventory $item): int;
    public function update(Inventory $item): void;
    public function delete(int $id): void;
    public function getLowStockItems(int $threshold): array;
}
