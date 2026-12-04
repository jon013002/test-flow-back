<?php

namespace App\Helpers;

use App\Models\TestCase;

class Formatters
{
    public static function generateCode(string $moduleId): string
    {
        $codes = TestCase::where('module_id', $moduleId)->pluck('code');

        $maxNumber = $codes->map(function ($code) {
            preg_match('/TC-(\d+)/', $code, $matches);
            return isset($matches[1]) ? (int) $matches[1] : 0;
        })->max() ?? 0;

        return 'TC-' . str_pad($maxNumber + 1, 3, '0', STR_PAD_LEFT);
    }
}
