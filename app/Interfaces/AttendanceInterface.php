<?php

namespace App\Interfaces;

interface AttendanceInterface extends BaseInterface
{
    public function getAllAttendance(array $filters = [], int $perPage = 10, $idCabang = null);
}