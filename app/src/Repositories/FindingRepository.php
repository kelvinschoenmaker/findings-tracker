<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\Finding;
use PDO;

class FindingRepository extends Repository
{
    public function getAll(): array
    {
        $statement = $this->pdo->query(
    'SELECT findings.*, assets.name AS asset_name, users.name AS assignee_name
     FROM findings
     JOIN assets ON assets.id = findings.asset_id
     LEFT JOIN users ON users.id = findings.assigned_to
     ORDER BY findings.deadline'
);

        return $statement->fetchAll(PDO::FETCH_CLASS, Finding::class);
    }
}