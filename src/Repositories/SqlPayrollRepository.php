<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\Payroll;
use PDO;

class SqlPayrollRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getByMonth(string $month): array
    {
        $sql = "SELECT p.*, s.name as staff_name, s.position 
                FROM payrolls p 
                JOIN staff s ON p.staff_id = s.id 
                WHERE p.month = :month";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['month' => $month]);
        
        $payrolls = [];
        while ($row = $stmt->fetch()) {
            $payrolls[] = new Payroll(
                (int)$row['id'],
                (int)$row['staff_id'],
                $row['month'],
                (float)$row['amount'],
                $row['status'],
                (float)$row['bonus'],
                (float)$row['penalty'],
                $row['bonus_reason'],
                $row['penalty_reason'],
                $row['paid_at'],
                $row['staff_name'],
                $row['position']
            );
        }
        return $payrolls;
    }

    public function generateForMonth(string $month): void
    {
        // Get all staff who don't have a payroll entry for this month
        $sql = "INSERT INTO payrolls (staff_id, month, amount, status, bonus, penalty, bonus_reason, penalty_reason)
                SELECT id, :month1, salary, 'Pending', 0, 0, '', ''
                FROM staff s
                WHERE NOT EXISTS (
                    SELECT 1 FROM payrolls p 
                    WHERE p.staff_id = s.id AND p.month = :month2
                )";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['month1' => $month, 'month2' => $month]);
    }

    public function markAsPaid(int $id): bool
    {
        $sql = "UPDATE payrolls SET status = 'Paid', paid_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getById(int $id): ?Payroll
    {
        $sql = "SELECT p.*, s.name as staff_name, s.position 
                FROM payrolls p 
                JOIN staff s ON p.staff_id = s.id 
                WHERE p.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        $row = $stmt->fetch();
        if (!$row) return null;

        return new Payroll(
            (int)$row['id'],
            (int)$row['staff_id'],
            $row['month'],
            (float)$row['amount'],
            $row['status'],
            (float)$row['bonus'],
            (float)$row['penalty'],
            $row['bonus_reason'],
            $row['penalty_reason'],
            $row['paid_at'],
            $row['staff_name'],
            $row['position']
        );
    }

    public function update(Payroll $payroll): bool
    {
        $sql = "UPDATE payrolls SET bonus = :bonus, penalty = :penalty, 
                bonus_reason = :bonus_reason, penalty_reason = :penalty_reason 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'bonus' => $payroll->bonus,
            'penalty' => $payroll->penalty,
            'bonus_reason' => $payroll->bonus_reason,
            'penalty_reason' => $payroll->penalty_reason,
            'id' => $payroll->id
        ]);
    }
}
