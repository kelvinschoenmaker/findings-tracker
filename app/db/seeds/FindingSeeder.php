<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class FindingSeeder extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeders is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     */
    public function run(): void
    {
        $findings = [
    [
        'title' => 'Default password on printer',
        'description' => 'The admin page of the printer still uses the factory password.',
        'severity' => 'high',
        'status' => 'assigned',
        'asset_id' => 3,
        'assigned_to' => 2,
        'deadline' => date('Y-m-d', strtotime('+30 days')),
        'closed_at' => null,
    ],
    [
        'title' => 'No MFA on VPN',
        'description' => 'Users can log in to the VPN with only a password.',
        'severity' => 'critical',
        'status' => 'in_progress',
        'asset_id' => 6,
        'assigned_to' => 3,
        'deadline' => date('Y-m-d', strtotime('-3 days')),
        'closed_at' => null,
    ],
    [
        'title' => 'Outdated web server software',
        'description' => 'The web server is missing several security updates.',
        'severity' => 'critical',
        'status' => 'new',
        'asset_id' => 2,
        'assigned_to' => null,
        'deadline' => date('Y-m-d', strtotime('+7 days')),
        'closed_at' => null,
    ],
    [
        'title' => 'Laptop disk not encrypted',
        'description' => 'Data on the laptop can be read if it is stolen.',
        'severity' => 'medium',
        'status' => 'closed',
        'asset_id' => 4,
        'assigned_to' => 2,
        'deadline' => date('Y-m-d', strtotime('+90 days')),
        'closed_at' => date('Y-m-d H:i:s'),
    ],
];

$this->table('findings')->insert($findings)->saveData();
    }
}
