<?php

namespace App\Interfaces\Eloquent;

interface DeleteInterface
{
    public function delete(mixed $id): mixed;
}