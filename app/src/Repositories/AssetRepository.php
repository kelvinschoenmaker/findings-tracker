<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\Asset;
use PDO;

class AssetRepository extends Repository
{
    public function getAll(): array
    {
        $statement = $this->pdo->query('SELECT * FROM assets ORDER BY name');

        return $statement->fetchAll(PDO::FETCH_CLASS, Asset::class);
    }
}