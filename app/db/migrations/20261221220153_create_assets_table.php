<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateAssetsTable extends AbstractMigration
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
        $this->table('assets')
    ->addColumn('name', 'string', ['limit' => 100, 'null' => false])
    ->addColumn('type', 'enum', ['values' => ['server', 'laptop', 'desktop', 'printer', 'network', 'other'], 'default' => 'other', 'null' => false])
    ->addColumn('location', 'string', ['limit' => 100, 'null' => true])    
    ->addTimestamps()
    ->addIndex(['type'])    
    ->create();
    }
}
