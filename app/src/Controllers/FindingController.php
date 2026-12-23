<?php

namespace App\Controllers;

use App\Models\Finding;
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
        $this->showForm('Add finding', '/findings');
    }

    public function store($vars = [])
    {
        $finding = new Finding();
        $this->fillFromForm($finding);

        $errors = $this->findingService->validate($finding);

        if ($errors) {
            $this->showForm('Add finding', '/findings', $finding, $errors);
            return;
        }

        $this->findingService->create($finding);

        header('Location: /findings');
        exit;
    }

    public function edit($vars = [])
    {
        $finding = $this->findingService->getById((int) $vars['id']);

        if ($finding === null) {
            $this->showNotFound();
            return;
        }

        $this->showForm('Edit finding', "/findings/$finding->id/edit", $finding);
    }

    public function update($vars = [])
    {
        $finding = $this->findingService->getById((int) $vars['id']);

        if ($finding === null) {
            $this->showNotFound();
            return;
        }

        $this->fillFromForm($finding);

        $errors = $this->findingService->validate($finding);

        if ($errors) {
            $this->showForm('Edit finding', "/findings/$finding->id/edit", $finding, $errors);
            return;
        }

        $this->findingService->update($finding);

        header('Location: /findings');
        exit;
    }

    public function delete($vars = [])
    {
        $this->findingService->delete((int) $vars['id']);

        header('Location: /findings');
        exit;
    }

    private function fillFromForm(Finding $finding): void
    {
        $finding->title = $_POST['title'] ?? '';
        $finding->description = $_POST['description'] ?? '';
        $finding->severity = $_POST['severity'] ?? '';
        $finding->asset_id = (int) ($_POST['asset_id'] ?? 0);
    }

    private function showForm(string $title, string $action, ?Finding $finding = null, array $errors = []): void
    {
        $assets = $this->assetService->getAll();

        require __DIR__ . '/../Views/findings/form.php';
    }

    private function showNotFound(): void
    {
        http_response_code(404);
        echo 'Finding not found';
    }
}