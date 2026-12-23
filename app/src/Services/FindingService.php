<?php

namespace App\Services;

use App\Models\Finding;
use App\Repositories\FindingRepository;

class FindingService
{
    private const DEADLINE_DAYS = ['critical' => 7, 'high' => 30, 'medium' => 90, 'low' => 180];

    private FindingRepository $findingRepository;

    public function __construct()
    {
        $this->findingRepository = new FindingRepository();
    }

    public function getAll(): array
    {
        return $this->findingRepository->getAll();
    }

    public function getById(int $id): ?Finding
    {
        return $this->findingRepository->getById($id);
    }

    public function create(Finding $finding): void
    {
        $finding->deadline = $this->calculateDeadline($finding->severity, 'now');

        $this->findingRepository->create($finding);
    }

    public function update(Finding $finding): void
    {
        $existing = $this->findingRepository->getById($finding->id);

        if ($existing->severity !== $finding->severity) {
            $finding->deadline = $this->calculateDeadline($finding->severity, $existing->created_at);
        }

        $this->findingRepository->update($finding);
    }

    public function delete(int $id): void
    {
        $this->findingRepository->delete($id);
    }

    public function validate(Finding $finding): array
    {
        $errors = [];

        if (trim($finding->title) === '') {
            $errors[] = 'Title is required.';
        }

        if (trim($finding->description) === '') {
            $errors[] = 'Description is required.';
        }

        if (!array_key_exists($finding->severity, self::DEADLINE_DAYS)) {
            $errors[] = 'Choose a valid severity.';
        }

        return $errors;
    }

    private function calculateDeadline(string $severity, string $startDate): string
    {
        $days = self::DEADLINE_DAYS[$severity];

        return date('Y-m-d', strtotime("+$days days", strtotime($startDate)));
    }
}