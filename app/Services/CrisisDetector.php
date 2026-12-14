<?php

namespace App\Services;

class CrisisDetector
{
    public function isUrgent(string $text): bool
    {
        $t = mb_strtolower($text);
        foreach (config('feelora.crisis_keywords', []) as $kw) {
            if (str_contains($t, $kw)) {
                return true;
            }
        }
        return false;
    }
}
