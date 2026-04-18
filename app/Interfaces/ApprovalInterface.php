<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;

interface ApprovalInterface 
{
    public function getApprovalDaftar($filters, $scope): LengthAwarePaginator;
    public function getApprovalIzin(): LengthAwarePaginator;
}