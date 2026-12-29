<?php

namespace App\Support;

class BangladeshPhone
{
    public static function normalize(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '8801')) {
            $digits = substr($digits, 2);
        }

        if (preg_match('/^01[3-9]\d{8}$/', $digits)) {
            return '+88'.$digits;
        }

        throw new \InvalidArgumentException('Enter a valid Bangladesh mobile number.');
    }

    public static function isValid(string $phone): bool
    {
        try {
            self::normalize($phone);

            return true;
        } catch (\InvalidArgumentException) {
            return false;
        }
    }
}
