<?php

namespace App\Controllers;

use App\Services\FindingService;

class FindingController
{
    private FindingService $findingService;

    public function __construct()
    {
        $this->findingService = new FindingService();
    }

    public function index($vars = [])
{
    $findings = $this->findingService->getAll();

    require __DIR__ . '/../Views/findings/index.php';
}
}