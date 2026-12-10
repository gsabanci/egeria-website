<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Yenilenen kariyer sayfasının sabit yazıları (Admin > Statik Metinler'den düzenlenir).
 */
class AddCareerPageTexts extends Migration
{
    private const TEXTS = [
        ['kariyer-ilan-yok-baslik', 'Kariyer - İlan Yok Başlığı', [
            'tr' => 'Aktif bir iş ilanımız bulunmamaktadır.',
            'en' => 'We currently have no open positions.',
            'bg' => 'В момента нямаме активни обяви за работа.',
        ]],
        ['kariyer-ilan-yok-metin', 'Kariyer - İlan Yok Metni', [
            'tr' => 'İleride oluşabilecek pozisyonlar için bizi LinkedIn üzerinden takip edebilirsiniz.',
            'en' => 'You can follow us on LinkedIn to hear about positions that may open in the future.',
            'bg' => 'Можете да ни последвате в LinkedIn, за да научавате за позиции, които може да се отворят в бъдеще.',
        ]],
        ['kariyer-linkedin', 'Kariyer - LinkedIn Butonu', [
            'tr' => 'LinkedIn\'de takip edin', 'en' => 'Follow us on LinkedIn', 'bg' => 'Последвайте ни в LinkedIn',
        ]],
        ['kariyer-genel-baslik', 'Kariyer - Genel Başvuru Başlığı', [
            'tr' => 'Aradığınız pozisyonu bulamadınız mı?', 'en' => "Didn't find the right role?", 'bg' => 'Не намирате подходяща позиция?',
        ]],
        ['kariyer-genel-metin', 'Kariyer - Genel Başvuru Metni', [
            'tr' => 'Özgeçmişinizi genel başvuru olarak iletin; uygun bir pozisyon açıldığında sizinle iletişime geçelim.',
            'en' => "Send us your CV as a general application and we'll get in touch when a suitable role opens.",
            'bg' => 'Изпратете ни автобиографията си като обща кандидатура и ще се свържем с вас, когато се отвори подходяща позиция.',
        ]],
        ['kariyer-genel-buton', 'Kariyer - Genel Başvuru Butonu', [
            'tr' => 'Genel başvuru yapın', 'en' => 'Send a general application', 'bg' => 'Изпратете обща кандидатура',
        ]],
        ['kariyer-tum-ofisler', 'Kariyer - Tüm Ofisler', ['tr' => 'Tüm ofisler', 'en' => 'All offices', 'bg' => 'Всички офиси']],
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
