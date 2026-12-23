<?php

namespace App\Models;

class User
{
    public ?int $id = null;
    public string $name;
    public string $email;
    public string $password_hash;
    public string $role = 'standard';
    public ?string $created_at = null;
    public ?string $updated_at = null;
}