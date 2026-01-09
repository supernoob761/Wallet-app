<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Interfaces\CalculableInterface;

class Wallet extends BaseModel implements CalculableInterface
{
    public int $id;
    public int $user_id;
    public string $name;
    public float $budget;

    public function __construct(int $id = 0, int $user_id = 0, string $name = '', float $budget = 0)
    {
        parent::__construct();
        $this->id = $id;
        $this->user_id = $user_id;
        $this->name = $name;
        $this->budget = $budget;
    }


    public function create(): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO wallets (user_id, name, budget) VALUES (?, ?, ?)"
        );
        $stmt->execute([$this->user_id, $this->name, $this->budget]);
        $this->id = (int) $this->db->lastInsertId();
    }

    public function setBudget(float $amount): void
    {
        if ($amount < 0) throw new \Exception("Budget cannot be negative");

        $stmt = $this->db->prepare("UPDATE wallets SET budget = ? WHERE id = ?");
        $stmt->execute([$amount, $this->id]);
        $this->budget = $amount;
    }


    public function total(): float
    {
        $stmt = $this->db->prepare("SELECT budget FROM wallets WHERE id = ?");
        $stmt->execute([$this->id]);
        return (float) ($stmt->fetchColumn() ?? 0);
    }

    public function remaining(): float
    {
        $stmt = $this->db->prepare("SELECT SUM(amount) FROM expenses WHERE wallet_id = ?");
        $stmt->execute([$this->id]);
        $spent = (float) ($stmt->fetchColumn() ?? 0);
        return $this->budget - $spent;
    }

    public function allByUser(int $user_id): array
    {
        $stmt = $this->db->prepare("SELECT * FROM wallets WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }
}
