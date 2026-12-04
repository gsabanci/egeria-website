<?php

namespace App\Support;

/**
 * Ofis formunda kullanılan ülke listesi ve telefon kodları.
 * Şimdilik yalnızca Avrupa ülkeleri; yeni ülke eklemek için listeye bir satır eklemek yeterli.
 * Anahtarlar ISO 3166-1 alpha-2 kodlarıdır (offices.country_code sütununda bu kod tutulur).
 */
class Countries
{
    public const DEFAULT = 'TR';

    /** [ISO kodu => [Türkçe ad, telefon kodu]] — Türkçe alfabetik sırada */
    private const LIST = [
        'DE' => ['Almanya', '49'],
        'AD' => ['Andorra', '376'],
        'AL' => ['Arnavutluk', '355'],
        'AT' => ['Avusturya', '43'],
        'BY' => ['Belarus', '375'],
        'BE' => ['Belçika', '32'],
        'GB' => ['Birleşik Krallık', '44'],
        'BA' => ['Bosna-Hersek', '387'],
        'BG' => ['Bulgaristan', '359'],
        'CZ' => ['Çekya', '420'],
        'DK' => ['Danimarka', '45'],
        'EE' => ['Estonya', '372'],
        'FI' => ['Finlandiya', '358'],
        'FR' => ['Fransa', '33'],
        'HR' => ['Hırvatistan', '385'],
        'NL' => ['Hollanda', '31'],
        'IE' => ['İrlanda', '353'],
        'ES' => ['İspanya', '34'],
        'SE' => ['İsveç', '46'],
        'CH' => ['İsviçre', '41'],
        'IT' => ['İtalya', '39'],
        'IS' => ['İzlanda', '354'],
        'ME' => ['Karadağ', '382'],
        'XK' => ['Kosova', '383'],
        'MK' => ['Kuzey Makedonya', '389'],
        'CY' => ['Kıbrıs', '357'],
        'LV' => ['Letonya', '371'],
        'LI' => ['Lihtenştayn', '423'],
        'LT' => ['Litvanya', '370'],
        'LU' => ['Lüksemburg', '352'],
        'HU' => ['Macaristan', '36'],
        'MT' => ['Malta', '356'],
        'MD' => ['Moldova', '373'],
        'MC' => ['Monako', '377'],
        'NO' => ['Norveç', '47'],
        'PL' => ['Polonya', '48'],
        'PT' => ['Portekiz', '351'],
        'RO' => ['Romanya', '40'],
        'SM' => ['San Marino', '378'],
        'RS' => ['Sırbistan', '381'],
        'SK' => ['Slovakya', '421'],
        'SI' => ['Slovenya', '386'],
        'TR' => ['Türkiye', '90'],
        'UA' => ['Ukrayna', '380'],
        'GR' => ['Yunanistan', '30'],
    ];

    /** İtalya ve San Marino'da numaranın başındaki 0 numaranın parçasıdır, atılmaz */
    private const KEEP_LEADING_ZERO = ['IT', 'SM'];

    /** @return array<string, array{name: string, dial: string}> */
    public static function all(): array
    {
        $out = [];
        foreach (self::LIST as $iso => [$name, $dial]) {
            $out[$iso] = ['name' => $name, 'dial' => $dial];
        }
        return $out;
    }

    public static function exists(?string $iso): bool
    {
        return isset(self::LIST[strtoupper((string) $iso)]);
    }

    public static function dial(?string $iso): ?string
    {
        return self::LIST[strtoupper((string) $iso)][1] ?? null;
    }

    public static function name(?string $iso): ?string
    {
        return self::LIST[strtoupper((string) $iso)][0] ?? null;
    }

    public static function keepsLeadingZero(?string $iso): bool
    {
        return in_array(strtoupper((string) $iso), self::KEEP_LEADING_ZERO, true);
    }

    /**
     * Eski kayıtlar için: kayıtlı numaranın başındaki ülke kodundan ülkeyi bulur (en uzun eşleşen kod).
     * Ofis dili ülkeyi göstermez (ör. İstanbul ofisinin Bulgarca kaydı), bu yüzden numaraya bakılır.
     *   "+90 (232) 446 81 10" -> TR,  "+35 (987) 694 77 55" -> BG
     */
    public static function fromPhone(?string $phone): ?string
    {
        $raw = trim((string) $phone);
        $digits = preg_replace('/\D/', '', $raw);
        if (strpos($digits, '00') === 0) {
            $digits = substr($digits, 2);
        } elseif (substr($raw, 0, 1) !== '+') {
            return null; // ülke kodu yazılmamış ulusal numara
        }

        $best = null;
        foreach (self::LIST as $iso => [, $dial]) {
            if (strpos($digits, $dial) === 0 && ($best === null || strlen($dial) > strlen(self::LIST[$best][1]))) {
                $best = $iso;
            }
        }
        return $best;
    }
}
