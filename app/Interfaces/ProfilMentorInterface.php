<?php

namespace App\Interfaces;

use App\Interfaces\Base\UpdateInterface;

interface ProfilMentorInterface
{
    public function index();
    public function find($id);
    public function update(array $data);
}
