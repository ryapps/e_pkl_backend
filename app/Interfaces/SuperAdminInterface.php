<?php

namespace App\Interfaces;
use App\Interfaces\Eloquent\GetInterface;
use Illuminate\Http\UploadedFile;

interface SuperAdminInterface
{
     public function getProfile(): mixed;
     public function updateAvatar(?UploadedFile $avatar): array;
     
}
