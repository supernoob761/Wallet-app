<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Wallet;

class RegisterController
{
    public function register(string $name, string $email, string $password): void
    {
        if (strlen($password) < 6) {
            throw new \Exception("Password must be at least 6 characters");
        }

        $user = new User();
        $user->create($name, $email, $password);

        $userId = $user->lastInsertId();


        (new Wallet($userId))->setBudget(0);

        $_SESSION['user_id'] = $userId;
    }
}
