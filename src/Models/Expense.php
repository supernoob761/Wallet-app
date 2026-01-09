<?php

namespace App\Models;

use App\Core\BaseModel;

class Expense extends BaseModel
{
    public int $id;
    public int $wallet_id;
    public int $category_id;
    public string $title;
    public float $amount;
    public string $date;

    public function __construct()
    {
        parent::__construct();
    }


    public function all(int $wallet_id): array
    {
        $stmt = $this->db->prepare(
            "SELECT e.*, c.name AS category
             FROM expenses e
             JOIN categories c ON e.category_id = c.id
             WHERE e.wallet_id = ?"
        );
        $stmt->execute([$wallet_id]);
        return $stmt->fetchAll();
    }

    public function create(int $wallet_id, int $category_id, string $title, float $amount, string $date): void
    {
        if ($amount < 0) throw new \Exception("Amount cannot be negative");

        $stmt = $this->db->prepare(
            "INSERT INTO expenses (wallet_id, category_id, title, amount, date)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$wallet_id, $category_id, $title, $amount, $date]);
    }
}
