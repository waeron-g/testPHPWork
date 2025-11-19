<?php

namespace App\Model;

use App\Helper\QueryBuilder;
use PDO;
abstract class MasterModel
{
    use QueryBuilder;

    protected static array $dbFields = [];
    protected static array $defaultFields  = [];
    protected static array $allowedFields  = [];

    protected static array $searchRules  = [];

    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = new PDO("mysql:host=mysql;dbname=testdb", 'root', 'root');
    }

    public static function getDefaultFields(): array
    {
        return static::$defaultFields;
    }

    public static function getAllowedFields(): array
    {
        return static::$allowedFields;
    }

    public static function getSearchRules(): array
    {
        return static::$searchRules;
    }

    public static function getDbFields(): array
    {
        return static::$dbFields;
    }
    protected static function getTableName(): string
    {
        return '';
    }

    public function get(array $fields = [], array $params = []) : array
    {
        $sql = $this->select($fields)->from(static::getTableName())
            ->where($params)->limit();
        $data = $this->execute($sql->query, $sql->queryParams);
        $data = $data->fetchAll();
        return $data;
    }
    public function set(array $params)
    {
        $sql = $this->insert(static::getTableName() ,$params);
        $pdo = $this->execute($sql->query, $sql->queryParams);
        $lastId = $pdo->lastInsertId();
        return $this->get([], ['id' => $lastId]);
    }

    public function update(int $id, array $params)
    {
        $sql = $this->edit(static::getTableName() ,$params, $id);
        $this->execute($sql->query, $sql->queryParams);
        return $this->get([], ['id' => $id]);
    }

    public function delete(int $id)
    {
        $sql = $this->remove(static::getTableName() , $id);
        $this->execute($sql->query, $sql->queryParams);
    }


}