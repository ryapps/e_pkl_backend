<?php

namespace App\Interfaces\Eloquent;

interface StoreInterface
{
    public function store(array $data): mixed;
}