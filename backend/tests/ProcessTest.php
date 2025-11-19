<?php
namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Object\Process;
class ProcessTest extends TestCase
{

    public function testFieldProvider():void
    {
        $fields = [
            ['name' => 'Text', 'type' => 'text', 'value' => 'Text'],
            ['name' => 'Number', 'type' => 'number', 'value' => 455, 'format' => '%+.2f'],
            ['name' => 'Text2', 'type' => 'text', 'value' => 'Text 2'],
            ['name' => 'Start', 'type' => 'date', 'value' => '12.03.2023']
        ];
        $field = ['name' => 'Text2res', 'type' => 'text', 'value' => 'Text 2 new result'];
        $excepted = [
            'Text' => ['name' => 'Text', 'type' => 'text', 'value' => 'Text'],
            'Number' =>  ['name' => 'Number', 'type' => 'number', 'value' => '+455.00'],
            'Text2' => ['name' => 'Text2', 'type' => 'text', 'value' => 'Text 2'],
            'Start' => ['name' => 'Start', 'type' => 'date', 'value' => '12.03.2023'],
            'Text2res' =>  ['name' => 'Text2res', 'type' => 'text', 'value' => 'Text 2 new result']
        ];
        $res = new Process(1);
        $res->addFields($fields);
        $res->addField($field);
        $res = $res->getFields();

        self::assertEqualsCanonicalizing($excepted, $res);
    }
}