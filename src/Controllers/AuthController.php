<?php

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function login(string $email, string $password): void
    {
        $user = (new User())->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            throw new \Exception("Invalid email or password");
        }

        $_SESSION['user_id'] = (int) $user['id'];
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: /login.php');
        exit;
    }
}
