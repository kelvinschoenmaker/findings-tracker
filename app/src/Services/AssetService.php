<?php

namespace App\Services;

use App\Repositories\AssetRepository;

class AssetService
{
    private AssetRepository $assetRepository;

    public function __construct()
    {
        $this->assetRepository = new AssetRepository();
    }

    public function getAll(): array
    {
        return $this->assetRepository->getAll();
    }
}