<?php

namespace App\Model;

class Field extends MasterModel implements ModelInterface
{
    protected static array $dbFields = [
        'pid',
        'title',
        'type_id',
        'value'
    ];
    protected static array $defaultFields = [
        'field.id',
        'field.title',
        'type_id',
        'value',
        'field_type.title as type',
        'pid'
    ];

    protected static array $allowedFields = [
        'id',
        'key',
        'type_id'
    ];

    protected static array $searchRules = [
        'id' => ['type' => "="],
        'type_id' => ['type' => "="],
        'type' => ['type' => "LIKE", 'alias' => 'field_type.title'],
        'pid' => ['type' => "="],
        'value' => ['type' => "LIKE"]
    ];

    protected static function getTableName(): string
    {
        return 'field';
    }

    public function get(array $fields = [], array $params = []): array
    {
        if (!isset($params['perPage']))
            $params['perPage'] = 20;
        if (!isset($params['page']))
            $params['page'] = 1;
        $sql = $this->select($fields)->from(self::getTableName())->join("left", 'field_type', 'field.type_id', 'field_type.id')
            ->where($params)->limit( $params['page'], $params['perPage']);
        $data = $this->execute($sql->query, $sql->queryParams);
        $data = $data->fetchAll();
        return $data;
    }

}