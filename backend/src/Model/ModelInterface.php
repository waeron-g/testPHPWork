<?php

namespace App\Model;

interface ModelInterface
{

    public function get(array $fields = [], array $params = []) : array;

    public function set(array $params);

    public function update(int $id, array $params);

    public function delete(int $id);
}