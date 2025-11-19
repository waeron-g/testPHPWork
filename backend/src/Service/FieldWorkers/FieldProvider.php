<?php

namespace App\Service\FieldWorkers;

class FieldProvider
{

    public static function getField(array $field) : ?Object
    {
        $type = $field['type'];
        $classNameSpace = 'App\Service\FieldWorkers\\';
        $className = $classNameSpace.ucfirst($type)."Worker";
        if (class_exists($className) && isset($field['name']) && !empty(($field['name'])))
           return  new $className($field);
        $fieldWorker = new FieldWorker($field);
        return $fieldWorker;
    }
}