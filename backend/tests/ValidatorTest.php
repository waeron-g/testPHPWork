<?php
namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Service\ValidatorWorkers\ValidatorProvider;
class ValidatorTest extends TestCase
{
    /**
     * @dataProvider dataProvider
     */
    public function testValidationFormat(string $type, string $value, array $formats, string $excepted):void
    {
        $res = ValidatorProvider::validate($type, $value, $formats);
        self::assertEquals($excepted, $res);
    }

    public function dataProvider():array
    {
        return [
            ['string', "Test string 1", ['length' => 11], "Test string"],
            ['string', "SOME LONG STRING", ['length' => 16], "SOME LONG STRING"],
            ['string', "Zero length", ['length' => 0], "Zero length"],
            ['string', "format rule", ['format' => '%+.2f'], 'format rule'],
            ['number', "256", ['format' => 'Y.m.d'], 'Y.m.d'],
            ['number', "123.456", ['format' => "%.2f"], '123.46'],
            ['number', "42", ['format' => "%08d"], '00000042'],
            ['number', "9000", ['format' => "%-10d"], '9000      '],
            ['number', "-12.3456", ['format' => "%+.3f"], '-12.346'],
            ['date', '25.08.2025', ['format' => 'Y.m.d'], '2025.08.25'],
            ['date', '25.08.2025', ['format' => '%+.2f'], '25.08.2025'],
        ];
    }
}