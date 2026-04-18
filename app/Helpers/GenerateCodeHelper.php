<?php

namespace App\Helpers;

class GenerateCodeHelper
{
    /**
     * Generate random 8 digit numeric code with leading zeros
     * Example: 00078921
     */
    public static function generateNumericCode(int $length = 8): string
    {
        $max = pow(10, $length) - 1;

        return str_pad(
            random_int(0, $max),
            $length,
            '0',
            STR_PAD_LEFT
        );
    }
}