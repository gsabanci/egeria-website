<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Yenilenen haberler sayfalarının sabit yazıları (Admin > Statik Metinler'den düzenlenir).
 * ":n" okuma süresindeki dakika sayısıyla değiştirilir.
 */
class AddNewsPageTexts extends Migration
{
    private const TEXTS = [
        ['haber-tumu', 'Haberler - Tümü Filtresi', ['tr' => 'Tümü', 'en' => 'All', 'bg' => 'Всички']],
        ['haber-devami', 'Haberler - Kart Butonu', ['tr' => 'Devamını okuyun', 'en' => 'Read more', 'bg' => 'Прочетете още']],
        ['haber-okuma-suresi', 'Haberler - Okuma Süresi', ['tr' => ':n dk okuma', 'en' => ':n min read', 'bg' => ':n мин. четене']],
        ['haber-diger', 'Haberler - Diğer Haberler Başlığı', ['tr' => 'Bunlar da ilginizi çekebilir', 'en' => 'You may also like', 'bg' => 'Може да ви хареса още']],
        ['haber-paylas', 'Haberler - Paylaş', ['tr' => 'Paylaş', 'en' => 'Share', 'bg' => 'Споделете']],
        ['haber-link-kopyala', 'Haberler - Bağlantıyı Kopyala', ['tr' => 'Bağlantıyı kopyala', 'en' => 'Copy link', 'bg' => 'Копирайте връзката']],
        ['haber-link-kopyalandi', 'Haberler - Bağlantı Kopyalandı', ['tr' => 'Kopyalandı', 'en' => 'Copied', 'bg' => 'Копирано']],
        ['haber-tum-haberler', 'Haberler - Tüm Haberlere Dön', ['tr' => 'Tüm haberler', 'en' => 'All news', 'bg' => 'Всички новини']],
        ['haber-yok', 'Haberler - Boş Liste', ['tr' => 'Bu kategoride henüz içerik yok.', 'en' => 'There is no content in this category yet.', 'bg' => 'В тази категория все още няма съдържание.']],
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
