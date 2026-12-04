<?php

namespace App\Support;

/**
 * Ülkeye duyarlı telefon biçimlendirme.
 * public/frontend/assets/js/phone-format.js ile aynı kuralları uygular; ikisi birlikte güncellenmelidir.
 *
 *   +90  -> +90 (532) 123 45 67
 *   +359 -> +359 87 694 7755  /  +359 2 123 4567 (Sofya sabit hat)
 *   diğer -> +<en fazla 15 hane>
 */
class Phone
{
    private const LANG_TO_CODE = ['tr' => '90', 'bg' => '359'];

    public static function defaultCodeForLang(?string $lang): string
    {
        return self::LANG_TO_CODE[strtolower((string) $lang)] ?? '90';
    }

    public static function format(?string $raw, string $defaultCode = '90'): string
    {
        $raw = trim((string) $raw);
        $digits = preg_replace('/\D/', '', $raw);
        if ($digits === '') {
            return '';
        }

        if (substr($raw, 0, 1) !== '+') {
            if (strpos($digits, '00') === 0) {
                $digits = substr($digits, 2);
            } elseif ($digits[0] === '0') {
                $digits = $defaultCode . substr($digits, 1);
            } elseif (!self::startsWithKnownCode($digits)) {
                $digits = $defaultCode . $digits;
            }
        }

        if (strpos($digits, '90') === 0) {
            $n = substr(substr($digits, 2), 0, 10);
            $p = self::group($n, [3, 3, 2, 2]);
            return $p ? '+90 (' . $p[0] . ')' . (count($p) > 1 ? ' ' . implode(' ', array_slice($p, 1)) : '') : '+90';
        }

        if (strpos($digits, '359') === 0) {
            $n = substr($digits, 3);
            $sizes = ($n !== '' && $n[0] === '2') ? [1, 3, 4] : [2, 3, 4];
            $n = substr($n, 0, array_sum($sizes));
            $p = self::group($n, $sizes);
            return $p ? '+359 ' . implode(' ', $p) : '+359';
        }

        return '+' . substr($digits, 0, 15);
    }

    /**
     * Seçilen ülkeye göre numarayı kaydedilecek biçime getirir.
     * Girdi ulusal numara (0876947755, 87 694 7755) ya da ülke kodlu (+359...) olabilir.
     *   forCountry('0876947755', 'BG') -> +359 87 694 7755
     *   forCountry('2324468110', 'TR') -> +90 (232) 446 81 10
     */
    public static function forCountry(?string $raw, ?string $iso): string
    {
        $iso = Countries::exists($iso) ? strtoupper($iso) : Countries::DEFAULT;
        $national = self::national($raw, $iso);
        if ($national === '') {
            return '';
        }
        return '+' . Countries::dial($iso) . ' ' . self::groupNational(Countries::dial($iso), $national);
    }

    /** Ülke kodu ve (gerekiyorsa) baştaki 0 olmadan ulusal numara: "+359 87 694 7755" -> "876947755" */
    public static function national(?string $raw, ?string $iso): string
    {
        $iso = Countries::exists($iso) ? strtoupper($iso) : Countries::DEFAULT;
        $dial = Countries::dial($iso);
        $raw = trim((string) $raw);
        $digits = preg_replace('/\D/', '', $raw);

        $international = substr($raw, 0, 1) === '+' || strpos($digits, '00') === 0;
        if (strpos($digits, '00') === 0) {
            $digits = substr($digits, 2);
        }
        if ($international && strpos($digits, $dial) === 0) {
            $digits = substr($digits, strlen($dial));
        } elseif (!$international && strpos($digits, $dial) === 0 && strlen($digits) > self::maxNational($dial)) {
            // ülke kodu "+" olmadan yazılmış: 359876947755
            $digits = substr($digits, strlen($dial));
        }
        if (!Countries::keepsLeadingZero($iso)) {
            $digits = ltrim($digits, '0');
        }
        return substr($digits, 0, self::maxNational($dial));
    }

    public static function telForCountry(?string $raw, ?string $iso): string
    {
        $formatted = self::forCountry($raw, $iso);
        return $formatted === '' ? '' : '+' . preg_replace('/\D/', '', $formatted);
    }

    /** Ulusal numarayı ülkenin alışılmış gruplamasıyla yazar (office-phone.js ile aynı kural) */
    public static function groupNational(string $dial, string $national): string
    {
        if ($national === '') {
            return '';
        }
        if ($dial === '90') {
            $p = self::group($national, [3, 3, 2, 2]);
            return '(' . $p[0] . ')' . (count($p) > 1 ? ' ' . implode(' ', array_slice($p, 1)) : '');
        }
        if ($dial === '359') {
            return implode(' ', self::group($national, $national[0] === '2' ? [1, 3, 4] : [2, 3, 4]));
        }
        // Diğer ülkeler: 3'erli gruplar, sonda tek hane kalırsa bir önceki gruba eklenir
        $parts = str_split($national, 3);
        if (count($parts) > 1 && strlen(end($parts)) === 1) {
            $last = array_pop($parts);
            $parts[count($parts) - 1] .= $last;
        }
        return implode(' ', $parts);
    }

    private static function maxNational(string $dial): int
    {
        return $dial === '90' ? 10 : ($dial === '359' ? 9 : 15 - strlen($dial));
    }

    /** "tel:" bağlantısında kullanılacak biçim: +905321234567 */
    public static function tel(?string $raw, string $defaultCode = '90'): string
    {
        $formatted = self::format($raw, $defaultCode);
        return $formatted === '' ? '' : '+' . preg_replace('/\D/', '', $formatted);
    }

    private static function startsWithKnownCode(string $digits): bool
    {
        foreach (self::LANG_TO_CODE as $code) {
            if (strpos($digits, $code) === 0) {
                return true;
            }
        }
        return false;
    }

    private static function group(string $digits, array $sizes): array
    {
        $parts = [];
        $i = 0;
        foreach ($sizes as $size) {
            if ($i >= strlen($digits)) {
                break;
            }
            $parts[] = substr($digits, $i, $size);
            $i += $size;
        }
        return $parts;
    }
}
