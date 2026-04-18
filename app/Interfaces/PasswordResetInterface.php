<?php

namespace App\Interfaces;

use App\Models\PasswordReset;

interface PasswordResetInterface
{
    public function createOtp(array $data): void;

    public function deleteOldOtps(string $email): void;

    public function verifyOtp(string $email, string $otp): bool;

    public function findValidOtp(string $email, string $otp): ?PasswordReset;
}
