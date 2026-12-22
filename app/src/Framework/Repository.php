<?php

namespace App\Framework;

use PDO;

abstract class Repository
{
    protected PDO $pdo;

    public function __construct()
    {
        $dsn = 'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4';

        $this->pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASSWORD'));
    }
}