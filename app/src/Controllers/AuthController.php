<?php

namespace App\Controllers;

use App\Services\UserService;

class AuthController
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    public function showLogin($vars = [])
    {
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login($vars = [])
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userService->authenticate($email, $password);

        if ($user === null) {
            $error = 'Email or password is incorrect.';
            require __DIR__ . '/../Views/auth/login.php';
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
        $_SESSION['user_role'] = $user->role;

        header('Location: /findings');
        exit;
    }
}