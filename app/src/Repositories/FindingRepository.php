<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\Finding;
use PDO;

class FindingRepository extends Repository
{
    public function getAll(): array
    {
        $statement = $this->pdo->query('SELECT * FROM findings ORDER BY deadline');

        return $statement->fetchAll(PDO::FETCH_CLASS, Finding::class);
    }
}