<?php
namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;

interface RekapCabangInterface extends GetAllInterface, CreateInterface, FindInterface, UpdateInterface
{
    public function getTotalPeserta();
    public function getAllDashboard();

}
