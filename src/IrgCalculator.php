<?php

namespace Calcirg\CalcIrgdz2022;

final class IrgCalculator
{
    public static function calculateFromText(string $text): float
    {
        return self::calculate(self::parseLikeDelphi($text));
    }

    public static function calculate(float $valeur): float
    {
        if ($valeur <= 30000) {
            return 0.0;
        }

        if ($valeur <= 40000) {
            $valmin = ($valeur - 20000) * 0.23;
            $valmin = self::applyAbatement($valmin);

            if ($valeur >= 30000 && $valeur <= 35000) {
                $valmin = (($valmin * 137) / 51) - (27925 / 8);
            }

            return $valmin;
        }

        if ($valeur <= 80000) {
            $valmin = (($valeur - 40000) * 0.27) + 4600;
            return self::applyAbatement($valmin);
        }

        if ($valeur <= 160000) {
            return (($valeur - 80000) * 0.3) + 13900;
        }

        if ($valeur <= 320000) {
            $valmin = (($valeur - 160000) * 0.33) + 4600 + 10800 + 24000;
            return self::applyAbatement($valmin);
        }

        $valmin = (($valeur - 320000) * 0.35) + 4600 + 10800 + 24000 + 52800;
        return self::applyAbatement($valmin);
    }

    public static function format2(float $value): string
    {
        return number_format($value, 2, '.', '');
    }

    private static function applyAbatement(float $valmin): float
    {
        $abat = $valmin * 0.4;

        if ($abat < 1000) {
            return $valmin - 1000;
        }

        if ($abat > 1500) {
            return $valmin - 1500;
        }

        return $valmin - $abat;
    }

    private static function parseLikeDelphi(string $text): float
    {
        $text = trim($text);
        $beforeDot = explode('.', $text, 2)[0] ?? '';

        // Keep only digits to mimic typical numeric input fields.
        $digits = preg_replace('/\D+/', '', $beforeDot) ?? '';
        if ($digits === '') {
            return 0.0;
        }

        // Delphi: str3 := copy(str2, 1, length(trim(str2)) - 1); valeur := strtofloat(str3 + '0');
        $str3 = substr($digits, 0, max(strlen($digits) - 1, 0));
        $asString = ($str3 === '' ? '0' : $str3) . '0';

        return (float) $asString;
    }
}

