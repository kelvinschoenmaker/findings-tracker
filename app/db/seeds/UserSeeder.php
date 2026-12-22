<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class UserSeeder extends AbstractSeed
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
        $password = password_hash('Password123!', PASSWORD_DEFAULT);

        $users = [
        ['name' => 'Sanne de Vries', 'email' => 'admin@example.com', 'password_hash' => $password, 'role' => 'admin'],
        ['name' => 'Tom Bakker', 'email' => 'tom@example.com', 'password_hash' => $password, 'role' => 'standard'],
        ['name' => 'Lisa Jansen', 'email' => 'lisa@example.com', 'password_hash' => $password, 'role' => 'standard'],
        ];

        $this->table('users')->insert($users)->saveData();
    }
}
