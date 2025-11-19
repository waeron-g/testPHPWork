<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class FieldTypeTable extends AbstractMigration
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
    public function up(): void
    {
        $this->table('field_type')
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('default', 'string', ['limit' => 255])
            ->addIndex(['title'], ['unique' => true, 'name' => "uniqueType"])->create();

    }

    public function down(): void
    {
        $this->table('field_type')->drop();
    }
}
