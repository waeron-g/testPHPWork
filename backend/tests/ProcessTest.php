<?php
namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Object\Process;
class ProcessTest extends TestCase
{
    /**
     * @dataProvider dataProvider
     */
    public function testFieldProvider(array $fields,  array $excepted):void
    {
        $res = new Process(1);
        $endField = end($fields);
        $res->addFields($fields);
        $res->addField($endField);
        $res = $res->getFields();
        self::assertEquals($excepted, $res);
    }

    public function dataProvider():array
    {
        return [
            [  ['name' => 'Number', 'type' => 'date', 'value' => "45.13.2012"], true],
            [  ['name' => 'Number', 'type' => 'date', 'value' => "05.11.2012"], false],
            [  ['type' => 'date', 'name' => 'Number',  'value' => "05.11.2012"], false],
            [  ['value' => "05.11.2012", 'type' => 'date', 'name' => 'Number'  ], false],
            [  ['value' => "05.11.2012asdf", 'type' => 'date', 'name' => 'Number'  ], true],
            [  ['value' => "5.1.12", 'type' => 'date', 'name' => 'Number'  ], true],
            [  [ 'type' => 'date', 'name' => 'Number2'  ], false],
            [  [ 'type' => 'string', 'name' => 'Number2'  ], true],
            [  [ 'type' => 'text', 'name' => 'Number2'  ], false],
            [  [ 'type' => 'text', 'value' => 'Number2'  ], true],
        ];
    }
}