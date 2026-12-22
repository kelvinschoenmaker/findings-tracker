<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateFindingsTable extends AbstractMigration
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
        $this->table('findings')
    ->addColumn('title', 'string', ['limit' => 150, 'null' => false])
    ->addColumn('description', 'text', ['null' => false])
    ->addColumn('severity', 'enum', ['values' => ['critical', 'high', 'medium', 'low'], 'null' => false])
    ->addColumn('status', 'enum', ['values' => ['new', 'assigned', 'in_progress', 'ready_for_retest', 'closed'], 'default' => 'new', 'null' => false])
    ->addColumn('asset_id', 'integer', ['signed' => false, 'null' => false])
    ->addColumn('assigned_to', 'integer', ['signed' => false, 'null' => true])
    ->addColumn('deadline', 'date', ['null' => false])
    ->addColumn('closed_at', 'datetime', ['null' => true])
    ->addTimestamps()
    ->addIndex(['severity'])
    ->addIndex(['status'])
    ->addForeignKey('asset_id', 'assets', 'id', ['delete' => 'RESTRICT'])
    ->addForeignKey('assigned_to', 'users', 'id', ['delete' => 'SET_NULL'])
    ->create();
    }
}
