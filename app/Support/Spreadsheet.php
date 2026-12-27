<?php

namespace App\Support;

class Spreadsheet
{
    /**
     * Cegah formula injection (CSV/XLSX): nilai yang diawali = + - @ atau tab/CR
     * diberi awalan apostrof agar dibaca sebagai teks oleh Excel.
     */
    public static function safe($value)
    {
        if (!is_string($value) || $value === '') {
            return $value;
        }

        if (preg_match('/^[=+\-@\t\r]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}
