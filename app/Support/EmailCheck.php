<?php

namespace App\Support;

use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\DNSCheckValidation;
use Egulias\EmailValidator\Validation\MultipleValidationWithAnd;
use Egulias\EmailValidator\Validation\RFCValidation;

/**
 * Site formlarında e-posta adresi kontrolü (demo, iletişim, kariyer, e-bülten).
 *
 *  1) Biçim (RFC) ve alan adının gerçekten e-posta alıp alamadığı (DNS): "ahmet@gmial.con", "ahmet@firma" reddedilir.
 *  2) Yaygın sağlayıcıların yazım hataları: "gmial.com", "hotmial.com", "outlok.com" gibi alan adları
 *     başkaları tarafından kayıtlı olduğu için DNS kontrolünden geçer; bunlar benzerlikten yakalanır
 *     ve doğrusu önerilir ("ahmet@gmail.com").
 *
 * Adresin (posta kutusunun) gerçekten var olup olmadığı kontrol edilmez.
 */
class EmailCheck
{
    /** Yazım hatası aranan yaygın sağlayıcılar. Çok kısa alan adları (me.com, abv.bg...) yanlış alarm vereceği için yok. */
    private const POPULAR = [
        'gmail.com', 'googlemail.com',
        'hotmail.com', 'hotmail.com.tr', 'outlook.com', 'outlook.com.tr', 'windowslive.com',
        'yahoo.com', 'yahoo.com.tr', 'icloud.com',
        'yandex.com', 'yandex.com.tr', 'protonmail.com',
    ];

    /** Yaygın sağlayıcılara benzeyen ama kendisi de geçerli olan alan adları: bunlarda öneri gösterilmez */
    private const KNOWN_VALID = [
        'mail.com', 'email.com', 'gmx.com', 'gmx.de', 'gmx.net', 'live.com', 'msn.com', 'me.com', 'mac.com',
        'yahoo.co.uk', 'yahoo.de', 'yahoo.fr', 'hotmail.co.uk', 'hotmail.de', 'hotmail.fr', 'outlook.de', 'outlook.fr',
        'yandex.ru', 'mail.ru', 'abv.bg', 'dir.bg', 'mail.bg', 'aol.com', 'proton.me', 'ymail.com',
    ];

    /** Sık yapılan uzantı hataları: önce bunlar düzeltilir, sonra sağlayıcı adı karşılaştırılır (gmial.con -> gmail.com) */
    private const TLD_TYPOS = [
        '.con' => '.com', '.cmo' => '.com', '.ocm' => '.com', '.comm' => '.com', '.coom' => '.com',
        '.vom' => '.com', '.xom' => '.com', '.cpm' => '.com', '.co' => '.com', '.om' => '.com',
        '.con.tr' => '.com.tr', '.cmo.tr' => '.com.tr', '.co.tr' => '.com.tr',
    ];

    /** Yazım hatası varsa önerilen doğru adres ("ahmet@gmail.com"), yoksa null */
    public static function suggestion(?string $email): ?string
    {
        $email = trim((string) $email);
        $at = strrpos($email, '@');
        if ($at === false) {
            return null;
        }
        $local = substr($email, 0, $at);
        $domain = strtolower(substr($email, $at + 1));
        if ($domain === '' || in_array($domain, self::POPULAR, true) || in_array($domain, self::KNOWN_VALID, true)) {
            return null;
        }

        $fixed = $domain;
        foreach (self::TLD_TYPOS as $typo => $correct) {
            if (substr($domain, -strlen($typo)) === $typo) {
                $fixed = substr($domain, 0, -strlen($typo)) . $correct;
                break;
            }
        }
        if ($fixed !== $domain && in_array($fixed, self::POPULAR, true)) {
            return $local . '@' . $fixed;
        }

        $best = null;
        $bestDistance = PHP_INT_MAX;
        foreach (self::POPULAR as $candidate) {
            $distance = min(self::distance($domain, $candidate), self::distance($fixed, $candidate));
            $limit = strlen($candidate) >= 12 ? 2 : 1;
            if ($distance <= $limit && $distance < $bestDistance) {
                $best = $candidate;
                $bestDistance = $distance;
            }
        }

        return $best ? $local . '@' . $best : null;
    }

    /** Biçim ve alan adı (DNS) geçerli mi */
    public static function domainAcceptsMail(?string $email): bool
    {
        return (new EmailValidator())->isValid(
            trim((string) $email),
            new MultipleValidationWithAnd([new RFCValidation(), new DNSCheckValidation()])
        );
    }

    /**
     * Harf değiştirme, ekleme, silme ve yan yana iki harfin yer değiştirmesi (gmial -> gmail) birer hata sayılır.
     */
    private static function distance(string $a, string $b): int
    {
        $la = strlen($a);
        $lb = strlen($b);
        if (abs($la - $lb) > 2) {
            return PHP_INT_MAX;
        }
        $d = [];
        for ($i = 0; $i <= $la; $i++) {
            $d[$i][0] = $i;
        }
        for ($j = 0; $j <= $lb; $j++) {
            $d[0][$j] = $j;
        }
        for ($i = 1; $i <= $la; $i++) {
            for ($j = 1; $j <= $lb; $j++) {
                $cost = $a[$i - 1] === $b[$j - 1] ? 0 : 1;
                $d[$i][$j] = min($d[$i - 1][$j] + 1, $d[$i][$j - 1] + 1, $d[$i - 1][$j - 1] + $cost);
                if ($i > 1 && $j > 1 && $a[$i - 1] === $b[$j - 2] && $a[$i - 2] === $b[$j - 1]) {
                    $d[$i][$j] = min($d[$i][$j], $d[$i - 2][$j - 2] + 1);
                }
            }
        }
        return $d[$la][$lb];
    }
}
