<?php

namespace App\Controllers;

use App\Services\AssetService;
use App\Services\FindingService;
use App\Models\Finding;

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

    public function store($vars = [])
    {
    $finding = new Finding();
    $finding->title = $_POST['title'];
    $finding->description = $_POST['description'];
    $finding->severity = $_POST['severity'];
    $finding->asset_id = (int) $_POST['asset_id'];

    $errors = $this->findingService->validate($finding);

    if ($errors) {
    $assets = $this->assetService->getAll();
    require __DIR__ . '/../Views/findings/create.php';
    return;
    }

    $this->findingService->create($finding);

    header('Location: /findings');
    exit;
    }
}