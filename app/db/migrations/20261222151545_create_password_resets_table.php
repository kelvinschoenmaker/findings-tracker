<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreatePasswordResetsTable extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
        $this->table('password_resets')
    ->addColumn('user_id', 'integer', ['signed' => false, 'null' => false])
    ->addColumn('token_hash', 'string', ['limit' => 64, 'null' => false])
    ->addColumn('expires_at', 'datetime', ['null' => false])
    ->addColumn('used_at', 'datetime', ['null' => true])
    ->addTimestamps()
    ->addIndex(['token_hash'], ['unique' => true])
    ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
    ->create();
    }
}
