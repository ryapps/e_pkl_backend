<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;


interface JadwalPresentasiInterface extends CreateInterface, DeleteInterface
{
    public function getAll(array $filters = []);
    public function filterByMentor(string $view, string $tanggal, string $idMentor);
    public function update(string $id, array $data);
    public function find(string $id);
    public function findUpdate(string $id);
}