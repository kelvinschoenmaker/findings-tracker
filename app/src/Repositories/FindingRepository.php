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

    public function getById(int $id): ?Finding
    {
        $statement = $this->pdo->prepare('SELECT * FROM findings WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->fetchObject(Finding::class) ?: null;
    }

    public function create(Finding $finding): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO findings (title, description, severity, status, asset_id, deadline)
             VALUES (:title, :description, :severity, :status, :asset_id, :deadline)'
        );

        $statement->execute([
            'title' => $finding->title,
            'description' => $finding->description,
            'severity' => $finding->severity,
            'status' => $finding->status,
            'asset_id' => $finding->asset_id,
            'deadline' => $finding->deadline,
        ]);
    }

    public function update(Finding $finding): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE findings
             SET title = :title, description = :description, severity = :severity,
                 asset_id = :asset_id, deadline = :deadline
             WHERE id = :id'
        );

        $statement->execute([
            'title' => $finding->title,
            'description' => $finding->description,
            'severity' => $finding->severity,
            'asset_id' => $finding->asset_id,
            'deadline' => $finding->deadline,
            'id' => $finding->id,
        ]);
    }

    public function delete(int $id): void
    {
        $statement = $this->pdo->prepare('DELETE FROM findings WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}