<?php

namespace App\Support;

class ZrkFormatter
{
    public static function format(mixed $amount): string
    {
        return number_format((float) ($amount ?? 0), 5, '.', ',');
    }
}