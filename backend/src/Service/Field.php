<?php

namespace App\Service;

use App\Helper\QueryBuilder;
use App\Model\MasterModel;

class Field extends  MasterModel
{
    use QueryBuilder;
    protected static array $defaultFields = [
        'title',
        'value'
    ];

    protected static array $allowedFields = [
        'id',
        'title',
        'value',
        'pid',
        'type_id'
    ];

    protected static array $searchRules = [
        'id' => ['type' => "="],
        'title' => ['type' => "LIKE"],
        'value' => ['type' => 'LIKE']
    ];

    public static function getDefaultFields(): array
    {
        return self::$defaultFields;
    }

    public static function getAllowedFields(): array
    {
        return self::$allowedFields;
    }

    public static function getSearchRules(): array
    {
        return self::$searchRules;
    }


    protected static function getTableName(): string
    {
        return 'field_type';
    }

}