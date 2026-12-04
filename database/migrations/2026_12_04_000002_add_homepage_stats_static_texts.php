<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Ana sayfadaki sayaç şeridi için statik metinler (Admin > Statik Metinler'den düzenlenebilir).
 * Değer alanındaki sayı animasyonla sayılır; "100+" gibi ekler korunur.
 * Var olan anahtarlara dokunulmaz.
 */
class AddHomepageStatsStaticTexts extends Migration
{
    private const TEXTS = [
        ['sayac-1-deger', 'Ana Sayfa Sayaç 1 - Değer', ['tr' => '18+', 'en' => '18+', 'bg' => '18+']],
        ['sayac-1-etiket', 'Ana Sayfa Sayaç 1 - Etiket', ['tr' => 'Yıllık deneyim', 'en' => 'Years of experience', 'bg' => 'Години опит']],
        ['sayac-2-deger', 'Ana Sayfa Sayaç 2 - Değer', ['tr' => '100+', 'en' => '100+', 'bg' => '100+']],
        ['sayac-2-etiket', 'Ana Sayfa Sayaç 2 - Etiket', ['tr' => 'Başarılı ERP projesi', 'en' => 'Successful ERP projects', 'bg' => 'Успешни ERP проекта']],
        ['sayac-3-deger', 'Ana Sayfa Sayaç 3 - Değer', ['tr' => '20+', 'en' => '20+', 'bg' => '20+']],
        ['sayac-3-etiket', 'Ana Sayfa Sayaç 3 - Etiket', ['tr' => 'Farklı sektör', 'en' => 'Industries served', 'bg' => 'Различни сектора']],
        ['sayac-4-deger', 'Ana Sayfa Sayaç 4 - Değer', ['tr' => '2', 'en' => '2', 'bg' => '2']],
        ['sayac-4-etiket', 'Ana Sayfa Sayaç 4 - Etiket', ['tr' => 'Ülkede ofis', 'en' => 'Countries with offices', 'bg' => 'Държави с офиси']],
    ];

    public function up()
    {
        $now = now();
        foreach (self::TEXTS as [$key, $label, $values]) {
            foreach ($values as $lang => $value) {
                $exists = DB::table('static_texts')->where('key', $key)->where('lang_code', $lang)->exists();
                if (!$exists) {
                    DB::table('static_texts')->insert([
                        'key' => $key,
                        'label' => $label,
                        'value' => $value,
                        'lang_code' => $lang,
                        'created_at' => $now,
                        'updated_at' => $now,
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
