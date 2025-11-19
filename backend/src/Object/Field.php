<?php

namespace App\Object;
use App\Model\Field as Model;
use App\Model\FieldType;
class Field
{
    protected int $id = 0;
    protected string $name = '';
    protected string $value = '';
    protected string $type = '';
    protected int $type_id = 0;
    protected int $pid = 0;

    public function setNewField(array $field, int $pid):void
    {
        $this->name = $field['name'];
        $this->value = $field['value'];
        $this->type = $field['type'];
        $this->pid = $pid;
    }

    public function setField(array $field)
    {
        $this->id = $field['id'];
        $this->pid = $field['pid'];
        $this->name = $field['title'];
        $this->type_id = $field['type_id'];
        $this->value = $field['value'];
        $this->type = $field['type'];
    }

    public function getName() : string
    {
        return  $this->name;
    }
    public function getField() : array
    {
        return ['name' => $this->name, 'type' => $this->type, 'value' => $this->value];
    }

    public function save()
    {

        if ($this->id == 0)
        {
            $typeModel = new FieldType();
            $data = $typeModel->get([],['title' => $this->type]);
            $data = end($data);
            $type_id = $data['id'];
            $model = new Model();
            $model->set(['title' => $this->name, 'pid' => $this->pid, 'type_id' => $type_id, 'value' => $this->value]);
            var_dump($data['id']); die;
        }
        else
        {
            $model = new Model();
            $model->update($this->id, ['title' => $this->name, 'pid' => $this->pid, 'type_id' => $this->type_id, 'value' => $this->value]);
        }
    }
}