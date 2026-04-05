<?php

namespace App\Repositories;

use App\Models\Staff;

interface IStaffRepository
{
    public function getAll(): array;
    public function getById(int $id): ?Staff;
    public function create(Staff $staff): void;
    public function update(Staff $staff): void;
    public function delete(int $id): void;
}
