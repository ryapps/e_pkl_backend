<?php

namespace App\Interfaces\Eloquent;

interface UpdateInterface
{
    public function update(mixed $id, array $data): mixed;
}