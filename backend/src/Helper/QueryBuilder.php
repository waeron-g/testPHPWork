<?php

namespace  App\Helper;

trait QueryBuilder
{

    protected string $query = '';

    protected bool $hasError = false;
    protected array $errors = [];
    protected array $queryParams = [];
    protected function select(array $requestFields):object
    {
        $fields = array_intersect($requestFields, static::getallowedFields());
        $strSelect = "SELECT ";
        if (empty($fields))
        {
            if (empty(static::getDefaultFields()))
                $strSelect .=" * ";
            else
                $strSelect .= implode(", ", static::getDefaultFields());
        }
        else
            $strSelect .= implode(", ", $fields);

        $this->query = $strSelect;
        return  $this;
    }

    protected function from(string $tableName): object
    {
        $this->query .= " FROM `".$tableName."`";
        return $this;
    }

    protected function where(array $params):object
    {
        if (empty($params))
            return $this;
        $rules = self::$searchRules;
        $searchParams = array_intersect_key($params, $rules);
        if (empty($searchParams))
            return $this;
        $search = [];
        foreach ($searchParams as $key => $value)
        {
            $searchfield = $key;
            if (isset($rules[$key]['alias']))
                $searchfield = $rules[$key]['alias'];
            $search[] = implode(" ", [$searchfield, $rules[$key]['type'], ":$key"]);
            if ($rules[$key]['type'] == "LIKE")
                $val = "%$value%";
            else
                $val = $value;
            $this->queryParams[$key] = $val;
        }
        $this->query .= " WHERE ".implode(" AND ", $search);
        return $this;
    }

    protected function join(string $join, string $table, string $ogTableField, string $refTableField):object
    {
        $query = " $join JOIN $table ON ".$ogTableField. " = ". $refTableField;
        $this->query .= $query;
        return  $this;
    }

    protected function limit(int $page = 1, int $perPage = 20):object
    {
        $sql = " LIMIT ";
        if($page > 0 && $perPage > 0)
        {
            $pageParam = $page * $perPage - $perPage;
            $sql .= "$pageParam, $perPage";
        }
        else
            $sql .=  $perPage;
        $this->query .= $sql;

        return $this;
    }
    protected function preparePagination(int $page = 1, int $perPage = 20): string
    {
        if ($page <=0)
            return " LIMIT $perPage";
        $pageParam = $page * $perPage - $perPage;
        return " LIMIT $pageParam, $perPage";
    }

    protected function preparePageParams(array $params):array
    {
        $data = [
            'page' => 1,
            'perPage' => 20
        ];
        if(isset($params['page']) && $params['page'] > 0)
            $data['page'] = (int) $params['page'];

        if(isset($params['perPage']) && $params['perPage'] > 20)
            $data['perPage'] = (int) $params['perPage'];
        return  $data;
    }

    protected function insert(string $table, array $params):object
    {
        $fields = static::getDbFields();
        foreach ($fields as $key)
        {
            if (isset($params[$key]))
                $this->queryParams[$key] = $params[$key];
//            else
                //EXCEPTION
        }

        $keys = array_map(fn($v) => ':' . $v, $fields);
        $fields = array_map(fn($v) => '`' . $v.'`', $fields);
        $fields = implode(", ", $fields);
        $keys = implode(", ", $keys);
        $this->query = "INSERT INTO `$table` ( $fields ) VALUES ($keys)";

        return $this;
    }

    protected function edit(string $table, array $params, int $id):object
    {
        $fields = static::getDbFields();
        foreach ($fields as $key)
        {
            if (isset($params[$key]))
                $this->queryParams[$key] = $params[$key];
//            else
            //EXCEPTION
        }
        $this->queryParams["id"] = $id;

        $fields = array_map(fn($v) => '`' . $v.'` = :'.$v, $fields);
        $fields = implode(", ", $fields);
        $this->query = "UPDATE `$table` SET $fields WHERE `id` = :id";
        return $this;
    }

    protected function remove(string $table, int $id)
    {
        $this->queryParams["id"] = $id;
        $this->query = "DELETE FROM `$table` WHERE `id`=:id";
        return $this;
    }

    protected function execute(string $sql, array $params): \PDOStatement
    {
        try {
            $con = $this->pdo->prepare($sql);
            if (!empty($params))
                $con->execute($params);
            else
                $con->execute();
        }
        catch (\Throwable $e){
            $this->hasError = true;
            $this->errors[] = $e->getMessage();
        }

        return  $con;
    }

    public function getError() : bool
    {
        return $this->hasError;
    }



}