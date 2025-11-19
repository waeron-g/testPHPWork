<?php

namespace App\Service\ValidatorWorkers;

interface ValidatorInterface
{
    public static function format(string $type, string $format, string $rawValue) : string;
}