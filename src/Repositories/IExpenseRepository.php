<?php

namespace App\Repositories;

use App\Models\Expense;

interface IExpenseRepository
{
    public function getAll(): array;
    public function getById(int $id): ?Expense;
    public function create(Expense $expense): int;
    public function update(Expense $expense): void;
    public function delete(int $id): void;
    public function getStats(): array;
    public function getDailyStats(string $month): array;
    public function getWeeklyStats(string $month): array;
    public function getMonthlyStats(string $year): array;
    public function getYearlyStats(): array;
}
