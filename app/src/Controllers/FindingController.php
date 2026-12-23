<?php

namespace App\Controllers;

use App\Services\AssetService;
use App\Services\FindingService;

class FindingController
{
    private FindingService $findingService;
    private AssetService $assetService;

    public function __construct()
    {
        $this->findingService = new FindingService();
        $this->assetService = new AssetService();
    }

    public function index($vars = [])
    {
        $findings = $this->findingService->getAll();

        require __DIR__ . '/../Views/findings/index.php';
    }

    public function create($vars = [])
    {
        $assets = $this->assetService->getAll();

        require __DIR__ . '/../Views/findings/create.php';
    }
}