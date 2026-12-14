<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Yenilenen iletişim sayfasının sabit yazıları (Admin > Statik Metinler'den düzenlenir).
 */
class AddContactPageTexts extends Migration
{
    private const TEXTS = [
        ['iletisim-alt-baslik', 'İletişim - Sayfa Alt Başlığı', [
            'tr' => 'IFS projeleriniz, destek ihtiyaçlarınız ya da iş birlikleri için bize yazın; ekibimiz en kısa sürede size dönüş yapsın.',
            'en' => 'Write to us about your IFS projects, support needs or partnerships, and our team will get back to you shortly.',
            'bg' => 'Пишете ни за вашите IFS проекти, нужди от поддръжка или партньорства и нашият екип ще се свърже с вас възможно най-скоро.',
        ]],
    ];

    public function up()
    {
        $now = now();
        foreach (self::TEXTS as [$key, $label, $values]) {
            foreach ($values as $lang => $value) {
                if (!DB::table('static_texts')->where('key', $key)->where('lang_code', $lang)->exists()) {
                    DB::table('static_texts')->insert([
                        'key' => $key, 'label' => $label, 'value' => $value, 'lang_code' => $lang,
                        'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        DB::table('static_texts')->whereIn('key', array_column(self::TEXTS, 0))->delete();
    }
}
