<?php

namespace App\Controllers;

use App\Models\Expense;

class ExpenseController
{
    public function add(array $data)
    {
        (new Expense())->create(
            $data['user_id'],
            $data['title'],
            $data['amount'],
            $data['date'],
            $data['category_id']
        );
    }

    public function delete(int $id)
    {
        (new Expense())->delete($id);
    }
}
