<?php

namespace App\Models;

class Finding
{
    public ?int $id = null;
    public string $title;
    public string $description;
    public string $severity;
    public string $status = 'new';
    public int $asset_id;
    public ?int $assigned_to = null;
    public string $deadline;
    public ?string $closed_at = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;
    public ?string $asset_name = null;
    public ?string $assignee_name = null;
}