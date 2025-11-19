<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class FieldTypeRuleTable extends AbstractMigration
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
        $this->table('field_type_rule')
            ->addColumn('type_id', 'integer' , ['null' => false, 'signed' => false])
            ->addColumn('key', 'string', ['null' => false])
            ->addForeignKey('type_id', 'field_type', 'id', ['delete'=> 'CASCADE', 'update'=> 'NO_ACTION'])
            ->addIndex(['type_id', 'key'], ['unique' => true, 'name' => "uniqueTypeRule"])
            ->create();
    }

    public function down(): void
    {
        $this->table('field_type_rule')->dropForeignKey('type_id')->drop();
    }
}
