<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Yenilenen kurumsal sayfaların sabit yazıları (Admin > Statik Metinler'den düzenlenir).
 */
class AddCorporatePageTexts extends Migration
{
    private const TEXTS = [
        ['kurumsal-sektorler-baslik', 'Kurumsal - Sektörler Başlığı', [
            'tr' => 'Hizmet verdiğimiz sektörler', 'en' => 'Industries we serve', 'bg' => 'Индустрии, които обслужваме',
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
