<?php

namespace App\Services;

use App\Repositories\FindingRepository;
use App\Models\Finding;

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

    public function create(Finding $finding): void
    {
    $days = self::DEADLINE_DAYS[$finding->severity];
    $finding->deadline = date('Y-m-d', strtotime("+$days days"));

    $this->findingRepository->create($finding);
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
}