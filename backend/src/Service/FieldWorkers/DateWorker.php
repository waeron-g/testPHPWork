<?php

namespace App\Service\FieldWorkers;

use App\Service\ValidatorWorkers\ValidatorProvider;

class DateWorker extends FieldWorker
{

    protected function setValue():void
    {
        $value = $this->defaultValue;
        if (isset($this->rawField) && isset($this->rawField['value']))
            $value = $this->rawField['value'];
        if ($value == "{{time()}}")
            $value = date('d.m.Y');

        $this->value = ValidatorProvider::validate($this->type, $value, $this->configKeys);
        $this->checkError($this->value);
    }
    protected function checkError(string $value) : void
    {
        $dt = \DateTime::createFromFormat('d.m.Y', $value);
        if($dt !== false && $dt->format('d.m.Y') === $value)
            $this->hasError = false;
        else
            $this->hasError = true;
    }

}