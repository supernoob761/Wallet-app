<?php

namespace App\Models;

use App\Core\BaseModel;

abstract class Transaction extends BaseModel
{
    protected function format(float $amount): string
    {
        return number_format($amount, 2);
    }
}
