<?php

namespace App\Support;

class Format
{
    /** Angka berformat Indonesia (titik ribuan, koma desimal); null menjadi tanda hubung. */
    public static function angka($nilai, int $desimal = 0): string
    {
        if ($nilai === null || $nilai === '') {
            return '-';
        }

        return number_format((float) $nilai, $desimal, ',', '.');
    }

    public static function persen($nilai, int $desimal = 1): string
    {
        if ($nilai === null || $nilai === '') {
            return '-';
        }

        return number_format((float) $nilai, $desimal, ',', '.') . '%';
    }
}
