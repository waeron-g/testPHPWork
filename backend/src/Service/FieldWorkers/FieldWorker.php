<?php

namespace App\Service\FieldWorkers;

use App\Service\ValidatorWorkers\ValidatorProvider;
class FieldWorker
{

    protected string $type;
    protected string $name;
    protected string $defaultValue = '';

    protected array $allowKeys;

    protected array $rawField;

    protected string $value = '';

    protected array $configKeys;

    protected bool $hasError = false;

    public function __construct(array $field)
    {
            $this->rawField = $field;
            $this->setName();
            $this->setType();
            $this->setAllowKeys();
            $this->setDefaultValue();
            $this->setConfigKeys();
            $this->setValue();
    }

    protected function setType():void
    {
        $className = get_class($this);
        $short = explode("\\", $className);
        $short = end($short);
        $short = str_replace("Worker", "", $short);
        $short = strtolower($short);
        $this->type = $short;
        if ($this->type == 'field')
            $this->checkError('field');
    }

    protected function setAllowKeys():void {
        $connection = new \PDO("mysql:host=mysql;dbname=testdb", 'root', 'root');
        $sql = "SELECT `key` FROM field_type_rule LEFT JOIN field_type ON field_type_rule.type_id = field_type.id WHERE field_type.title = '$this->type'";
        $cstate = $connection->prepare($sql);
        $cstate->execute();
        $allowKeys = $cstate->fetchAll();
        if (!empty($allowKeys))
            $this->allowKeys = array_column($allowKeys, 'key');
    }

    protected function setDefaultValue():void
    {
        $connection = new \PDO("mysql:host=mysql;dbname=testdb", 'root', 'root');
        $sql = "SELECT `default` FROM field_type WHERE title = '$this->type'";
        $cstate = $connection->prepare($sql);
        $cstate->execute();
        $defaultValue = $cstate->fetch();
        if (!empty($defaultValue) && isset($defaultValue['default']))
            $this->defaultValue = $defaultValue['default'];
    }

    protected function setConfigKeys():void
    {
        $config = $this->rawField;
        unset($config['name'], $config['value'], $config['type']);
        $configData = [];
        foreach ($config as $key => $value)
        {
            if (in_array($key, $this->allowKeys))
                $configData[$key] = $value;
        }
        $this->configKeys = $configData;
    }

    protected function setValue():void
    {
        $value = $this->defaultValue;
        if (isset($this->rawField) && isset($this->rawField['value']))
            $value = $this->rawField['value'];
        $this->checkError($this->value);
        $this->value = ValidatorProvider::validate($this->type, $value, $this->configKeys);
    }

    protected function setName():void
    {
        if (isset($this->rawField) && isset($this->rawField['name']))
            $this->name = $this->rawField['name'];
    }

    public function getField():array
    {
        return ['name' => $this->rawField['name'], 'type' => $this->type, 'value' => $this->value];
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getError(): bool
    {
        return $this->hasError;
    }

    protected function checkError(string $value):void
    {
        $this->hasError = true;
    }


}