<?php

namespace App\Services;

class PolishPlural
{
    public static function format(int $number, string $one, string $few, string $many): string
    {
        if ($number === 1) {
            return $one;
        }

        $lastDigit = $number % 10;
        $lastTwoDigits = $number % 100;

        if (
            $lastDigit >= 2 &&
            $lastDigit <= 4 &&
            ($lastTwoDigits < 12 || $lastTwoDigits > 14)
        ) {
            return $few;
        }

        return $many;
    }
}