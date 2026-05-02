<?php

namespace App\Repositories;

use App\Models\Expense;
use App\Core\Database;
use PDO;

class SqlExpenseRepository implements IExpenseRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(?string $type = null, ?string $category = null, ?string $month = null): array
    {
        $sql = "SELECT * FROM expenses WHERE 1=1";
        $params = [];
        
        if ($type) {
            $sql .= " AND type = ?";
            $params[] = $type;
        }
        
        if ($category) {
            $sql .= " AND category = ?";
            $params[] = $category;
        }
        
        if ($month) {
            $sql .= " AND expense_date LIKE ?";
            $params[] = $month . "%";
        }

        $sql .= " ORDER BY expense_date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        
        $expenses = [];
        foreach ($results as $row) {
            $expenses[] = new Expense(
                (int)$row['id'],
                $row['expense_date'],
                $row['category'],
                (float)$row['amount'],
                $row['description'] ?? '',
                $row['status'],
                $row['type'] ?? 'Expense'
            );
        }
        return $expenses;
    }

    public function getById(int $id): ?Expense
    {
        $stmt = $this->db->prepare("SELECT * FROM expenses WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Expense(
            (int)$row['id'],
            $row['expense_date'],
            $row['category'],
            (float)$row['amount'],
            $row['description'] ?? '',
            $row['status'],
            $row['type'] ?? 'Expense'
        );
    }

    public function create(Expense $expense): int
    {
        $stmt = $this->db->prepare("INSERT INTO expenses (expense_date, category, amount, description, status, type, booking_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $expense->date,
            $expense->category,
            $expense->amount,
            $expense->description,
            $expense->status,
            $expense->type,
            $expense->booking_id ?? null
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(Expense $expense): void
    {
        $stmt = $this->db->prepare("UPDATE expenses SET expense_date = ?, category = ?, amount = ?, description = ?, status = ?, type = ?, booking_id = ? WHERE id = ?");
        $stmt->execute([
            $expense->date,
            $expense->category,
            $expense->amount,
            $expense->description,
            $expense->status,
            $expense->type,
            $expense->booking_id ?? null,
            $expense->id
        ]);
    }

    public function getByBookingId(int $bookingId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM expenses WHERE booking_id = ? ORDER BY expense_date ASC");
        $stmt->execute([$bookingId]);
        $results = $stmt->fetchAll();
        
        $expenses = [];
        foreach ($results as $row) {
            $expenses[] = new Expense(
                (int)$row['id'],
                $row['expense_date'],
                $row['category'],
                (float)$row['amount'],
                $row['description'] ?? '',
                $row['status'],
                $row['type'] ?? 'Expense',
                (int)$row['booking_id']
            );
        }
        return $expenses;
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM expenses WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function getStats(): array
    {
        $stmt = $this->db->query("SELECT type, SUM(amount) as total FROM expenses GROUP BY type");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function getDailyStats(string $month): array
    {
        $stmt = $this->db->prepare("SELECT DAY(expense_date) as day, SUM(amount) as total FROM expenses WHERE expense_date LIKE ? GROUP BY day");
        $stmt->execute([$month . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWeeklyStats(string $month): array
    {
        $stmt = $this->db->prepare("SELECT WEEK(expense_date) as week, SUM(amount) as total FROM expenses WHERE expense_date LIKE ? GROUP BY week");
        $stmt->execute([$month . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMonthlyStats(string $year): array
    {
        $stmt = $this->db->prepare("SELECT MONTH(expense_date) as month, SUM(amount) as total FROM expenses WHERE expense_date LIKE ? GROUP BY month");
        $stmt->execute([$year . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getYearlyStats(): array
    {
        $stmt = $this->db->query("SELECT YEAR(expense_date) as year, SUM(amount) as total FROM expenses GROUP BY year");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryStats(string $month): array
    {
        $stmt = $this->db->prepare("SELECT category, SUM(amount) as total FROM expenses WHERE expense_date LIKE ? AND type = 'Expense' GROUP BY category");
        $stmt->execute([$month . '%']);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
