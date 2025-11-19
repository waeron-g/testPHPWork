<?php

namespace App\Service\FieldWorkers;
class NumberWorker extends FieldWorker
{
    protected function checkError(string $value) : void
    {
        $this->hasError =  is_numeric($value);
    }

}