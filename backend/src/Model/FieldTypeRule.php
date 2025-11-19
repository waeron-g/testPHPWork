<?php

namespace App\Model;


class FieldTypeRule extends MasterModel implements ModelInterface
{

    protected static array $dbFields = [
        'key',
        'type_id'
    ];
    protected static array $defaultFields = [
        'id',
        'key',
        'type_id'
    ];

    protected static array $allowedFields = [
        'id',
        'key',
        'type_id'
    ];

    protected static array $searchRules = [
        'id' => ['type' => "="],
        'type_id' => ['type' => "="],
        'key' => ['type' => "LIKE"]
    ];

    protected static function getTableName(): string
    {
        return 'field_type_rule';
    }



    public function get(array $fields = [], array $params = []) : array
    {
        $sql = $this->select($fields)->from(self::getTableName())
            ->where($params);
        $data = $this->execute($sql->query, $sql->queryParams);
        $data = $data->fetchAll();
        return $data;
    }

    public function set(array $params)
    {

    }

    public function update(int $id, array $params)
    {

    }

    public function delete(int $id)
    {

    }
}