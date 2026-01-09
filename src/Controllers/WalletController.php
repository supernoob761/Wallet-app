<?php

namespace App\Controllers;

use App\Models\Wallet;

class WalletController
{
    public function setBudget(int $user_id, float $amount)
    {
        (new Wallet($user_id))->setBudget($amount);
    }
}
