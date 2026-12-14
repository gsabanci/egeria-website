<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class Dates
{
    /**
     * Sayfa diline göre uzun tarih: "10 Şubat 2026" (tr), "10 февруари 2026" (bg), "10 February 2026" (en).
     */
    public static function long($date): string
    {
        if (empty($date)) {
            return '';
        }

        return Carbon::parse($date)->locale(app()->getLocale())->translatedFormat('d F Y');
    }
}
