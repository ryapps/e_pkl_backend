<?php

namespace App\Interfaces;

interface AdminCabangInterface
{
    public function getAll();
    public function getAllPaginated(array $filters = [], int $perPage = 10);
    public function findById($id);
    public function getAvatar($id);
    public function create(array $data);
    public function updateById($id, array $data);
    public function deleteById($id);
}