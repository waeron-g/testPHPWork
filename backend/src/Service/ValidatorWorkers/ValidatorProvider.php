<?php

namespace App\Service\ValidatorWorkers;

class ValidatorProvider
{

    public static function validate(string $type, string $rawValue, array $formats):string
    {
        $classNameSpace = 'App\Service\ValidatorWorkers\\';
        $value = $rawValue;
        foreach ($formats as $key => $format)
        {
            $className = $classNameSpace.ucfirst($key)."Validator";
            if (class_exists($className))
                $value = $className::format($type, $format, $value);
        }
        return $value;
    }
}