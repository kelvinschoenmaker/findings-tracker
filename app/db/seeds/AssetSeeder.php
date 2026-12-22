<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class AssetSeeder extends AbstractSeed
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
        $assets = [
    ['name' => 'SRV-FILE01', 'type' => 'server', 'location' => 'Datacenter'],
    ['name' => 'SRV-WEB01', 'type' => 'server', 'location' => 'Datacenter'],
    ['name' => 'PRN-FLOOR1', 'type' => 'printer', 'location' => 'Office floor 1'],
    ['name' => 'LT-SALES04', 'type' => 'laptop', 'location' => null],
    ['name' => 'FW-EDGE01', 'type' => 'network', 'location' => 'Datacenter'],
    ['name' => 'VPN-GW01', 'type' => 'network', 'location' => 'Datacenter'],
];

$this->table('assets')->insert($assets)->saveData();
    }
}
