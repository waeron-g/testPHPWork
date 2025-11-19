<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class FieldTypeSeeder extends AbstractSeed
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
            $typeData = [
            ['title' => 'text', 'default' =>  ''],
            ['title' => 'number', 'default' => '0'],
            ['title' => 'date', 'default' => '{{time()}}']
        ];

        $this->table('field_type')->insert($typeData)->saveData();



        $types = $this->fetchAll('SELECT id, title FROM field_type');
        $typeId = [];
        foreach ($types as $type)
            $typeId[$type['title']] = $type['id'];
        $properties = [
            ['type_id'=> $typeId['text'], 'key' => 'length'],
            ['type_id' => $typeId['number'], 'key' => 'format'],
            ['type_id' => $typeId['date'], 'key' => 'format']
        ];
        $this->table('field_type_rule')->insert($properties)->saveData();

    }
}
