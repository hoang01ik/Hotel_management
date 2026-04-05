<?php

namespace App\Repositories;

use App\Models\Guest;

interface IGuestRepository
{
    public function getAll(): array;
    public function getById(int $id): ?Guest;
    public function create(Guest $guest): void;
    public function update(Guest $guest): void;
    public function delete(int $id): void;
    public function search(string $query): array;
}
