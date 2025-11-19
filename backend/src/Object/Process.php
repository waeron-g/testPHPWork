<?php

namespace  App\Object;

use App\Service\FieldWorkers\FieldProvider;
use App\Model\Field as Model;
class Process
{
    protected array $fields = [];
    protected int $pid;

    public function __construct(int $pid = null)
    {
        if (!$pid)
            $this->pid = time();
        else
            $this->pid = $pid;
    }

    public function getFields(): array
    {
        $data = [];
        foreach ($this->fields as $key => $field)
            $data[$key] = $field->getField();
        return $data;
    }

    public function addFields(array $fields): void
    {
        foreach ($fields as $field)
        {
         $this->addField($field);
        }
    }

    public function addField(array $field):void
    {

        $normalizeField = FieldProvider::getField($field);
        if (!$normalizeField->getError())
        {
            $field = new Field();
            $field->setNewField($normalizeField->getField(), $this->pid);
            if (!isset($this->fields[$field->getName()]))
                $this->fields[$field->getName()] = $field;
        }

    }

    public function getPid(): int
    {
        return $this->pid;
    }

    public function setPid(int $pid): void
    {
        $this->pid = $pid;
    }

    public function loadFields(array $params)
    {
        $params['pid'] = $this->pid;
        $model = new Model();
        $data = $model->get([], $params);
        foreach ($data as $row)
        {
            $field = new Field();
            if (!isset($this->fields[$field->getName()]))
            {
                $field->setField($row);
                $this->fields[$field->getName()] = $field;
            }
        }
    }

    public function saveFields()
    {
        foreach ($this->fields as $field)
            $field->save();
    }


}