<?php

namespace App\Repositories;

use App\Models\Utility;

interface IUtilityRepository
{
    public function getAll(): array;
    public function getById(int $id): ?Utility;
    public function create(Utility $utility): void;
    public function update(Utility $utility): void;
    public function delete(int $id): void;
}
