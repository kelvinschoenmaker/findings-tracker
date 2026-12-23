<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\User;

class UserRepository extends Repository
{
    public function getByEmail(string $email): ?User
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);

        return $statement->fetchObject(User::class) ?: null;
    }
}