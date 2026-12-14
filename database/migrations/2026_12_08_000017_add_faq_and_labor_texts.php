<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Yenilenen SSS ve hizmet detayı sayfalarının sabit yazıları (Admin > Statik Metinler'den düzenlenir).
 */
class AddFaqAndLaborTexts extends Migration
{
    private const TEXTS = [
        ['sss-alt-baslik', 'SSS - Sayfa Alt Başlığı', [
            'tr' => 'IFS ERP ve Egeria hizmetleri hakkında en çok merak edilen soruların yanıtları.',
            'en' => 'Answers to the most common questions about IFS ERP and Egeria services.',
            'bg' => 'Отговори на най-често задаваните въпроси за IFS ERP и услугите на Egeria.',
        ]],
        ['sss-cta-baslik', 'SSS - Alt Kutu Başlığı', [
            'tr' => 'Sorunuzun cevabını bulamadınız mı?', 'en' => "Didn't find your answer?", 'bg' => 'Не намерихте отговор на въпроса си?',
        ]],
        ['sss-cta-metin', 'SSS - Alt Kutu Metni', [
            'tr' => 'Ekibimize yazın, en kısa sürede size dönüş yapalım.',
            'en' => "Write to our team and we'll get back to you shortly.",
            'bg' => 'Пишете на нашия екип и ще се свържем с вас възможно най-скоро.',
        ]],
        ['hizmet-cta-baslik', 'Hizmet Detayı - Alt Kutu Başlığı', [
            'tr' => 'Projeniz için bizimle görüşün', 'en' => "Let's talk about your project", 'bg' => 'Нека обсъдим вашия проект',
        ]],
        ['hizmet-cta-metin', 'Hizmet Detayı - Alt Kutu Metni', [
            'tr' => 'İhtiyaçlarınızı dinleyelim, size en uygun yol haritasını birlikte çıkaralım.',
            'en' => "Tell us what you need and we'll map out the right path together.",
            'bg' => 'Разкажете ни за нуждите си и заедно ще начертаем най-подходящия път.',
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
