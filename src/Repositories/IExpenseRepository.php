<?php

namespace App\Repositories;

use App\Models\Expense;

interface IExpenseRepository
{
    public function getAll(): array;
    public function getById(int $id): ?Expense;
    public function create(Expense $expense): void;
    public function update(Expense $expense): void;
    public function delete(int $id): void;
    public function getStats(): array;
}
