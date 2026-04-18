<?php

namespace App\Interfaces;

use App\Interfaces\BaseInterface;

interface MentorInterface extends BaseInterface
{
    public function getAllMentor(array $filters = [], int $perPage = 10); //getallmentor
    public function findByIdCabang(string $mentorId, string $cabangId); // cari mentor berdasarkan id dan cabang
}