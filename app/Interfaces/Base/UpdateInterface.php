<?php

namespace App\Interfaces\Base;

use Illuminate\Database\Eloquent\Model;

interface UpdateInterface
{
    public function update(mixed $id, array $data): Model;
}