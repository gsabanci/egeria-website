<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Ana sayfa "Ofislerimiz" bölümü: yeni sabit yazılar ve güncel alt başlık.
 * Alt başlık yalnızca panelde hâlâ eski metin duruyorsa güncellenir (elle değiştirilmişse dokunulmaz).
 */
class UpdateHomeOfficesTexts extends Migration
{
    private const TEXTS = [
        ['anasayfa-ofisler-etiket', 'Ana Sayfa - Ofisler Üst Etiketi', ['tr' => 'Ofislerimiz', 'en' => 'Our offices', 'bg' => 'Нашите офиси']],
    ];

    private const SUBTITLE = [
        'tr' => [
            'old' => "Türkiye'nin her noktasına tecrübeli ekibimizle hizmet vermekten gurur duyuyoruz.",
            'new' => "İzmir, İstanbul ve Sofya'daki ofislerimizle Türkiye ve Bulgaristan'da yanınızdayız.",
        ],
        'en' => [
            'old' => 'We are proud to serve every corner of Turkey with our experienced team.',
            'new' => 'With offices in Izmir, Istanbul and Sofia, we are by your side in Türkiye and Bulgaria.',
        ],
        'bg' => [
            'old' => 'Гордеем се, че обслужваме всяко кътче на Турция с нашия опитен екип.',
            'new' => 'С офиси в Измир, Истанбул и София сме до вас в Турция и България.',
        ],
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

        foreach (self::SUBTITLE as $lang => $t) {
            DB::table('settings')->where('slug', 'ofis-alt-baslik')->where('lang_code', $lang)
                ->where('text', $t['old'])->update(['text' => $t['new'], 'updated_at' => $now]);
        }
    }

    public function down()
    {
        DB::table('static_texts')->whereIn('key', array_column(self::TEXTS, 0))->delete();
        foreach (self::SUBTITLE as $lang => $t) {
            DB::table('settings')->where('slug', 'ofis-alt-baslik')->where('lang_code', $lang)
                ->where('text', $t['new'])->update(['text' => $t['old']]);
        }
    }
}
