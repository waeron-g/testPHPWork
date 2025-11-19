<?php

namespace App\Service\ValidatorWorkers;

class LengthValidator implements ValidatorInterface
{
    public static function format(string $type, string $format, string $rawValue):string
    {
        $strlen = (int) $format;
        if ($format <= 0)
            return $rawValue;
        if(mb_strlen($rawValue, 'UTF-8') <= $strlen)
            return  $rawValue;
        else
            return mb_substr($rawValue, 0, $strlen, 'UTF-8');
    }
}