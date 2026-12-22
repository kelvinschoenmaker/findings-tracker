<?php

namespace App\Services;

use App\Repositories\FindingRepository;

class FindingService
{
    private FindingRepository $findingRepository;

    public function __construct()
    {
        $this->findingRepository = new FindingRepository();
    }

    public function getAll(): array
    {
        return $this->findingRepository->getAll();
    }
}