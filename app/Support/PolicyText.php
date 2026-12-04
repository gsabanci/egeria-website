<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * "gizlilik-metni" statik metnindeki [[slug]] yer tutucularını, ilgili sözleşme modalını
 * açan bağlantılara çevirir. Modallar sayfada tek kez, global/policyModals içinde basılır.
 */
class PolicyText
{
    public static function render(?string $raw, $policies): string
    {
        return preg_replace_callback('/\[\[([a-z0-9\-]+)\]\]/i', function ($m) use ($policies) {
            $slug = $m[1];
            $p = $policies instanceof Collection ? $policies->get($slug) : ($policies[$slug] ?? null);
            if (!$p) {
                return e($slug);
            }

            return '<span style="cursor: pointer; text-decoration: underline" class="c-policy-link" role="button" tabindex="0"'
                . ' data-toggle="modal" data-target="#' . e($slug) . '-modal">' . e($p->title ?? $slug) . '</span>';
        }, (string) $raw);
    }
}
