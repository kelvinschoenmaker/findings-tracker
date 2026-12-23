<?php

namespace App\Models;

class Asset
{
    public ?int $id = null;
    public string $name;
    public string $type = 'other';
    public ?string $location = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;
}