<?php

namespace App\Model;

use App\Helper\QueryBuilder;
class FieldType extends MasterModel implements ModelInterface
{
    use QueryBuilder;


    protected static array $dbFields = [
        'title',
        'default'
    ];
    protected static array $defaultFields = [
        'id',
        'title'
    ];

    protected static array $allowedFields = [
        'id',
        'title',
        'default'
    ];

    protected static array $searchRules = [
            'id' => ['type' => "="],
            'title' => ['type' => "LIKE"]
        ];




    protected static function getTableName(): string
    {
        return 'field_type';
    }



    public function get(array $fields = [], array $params = []) : array
    {
        $sql = $this->select($fields)->from(self::getTableName())
            ->where($params)->limit();
        $data = $this->execute($sql->query, $sql->queryParams);
        $data = $data->fetchAll();
        return $data;
    }



}