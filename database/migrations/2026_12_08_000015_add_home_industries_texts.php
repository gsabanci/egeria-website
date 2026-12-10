<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Ana sayfa sektörler bölümünün sabit yazıları (Admin > Statik Metinler'den düzenlenir).
 */
class AddHomeIndustriesTexts extends Migration
{
    private const TEXTS = [
        ['anasayfa-sektorler-etiket', 'Ana Sayfa - Sektörler Üst Etiketi', ['tr' => 'Sektörler', 'en' => 'Industries', 'bg' => 'Индустрии']],
        ['anasayfa-sektorler-baslik', 'Ana Sayfa - Sektörler Başlığı', [
            'tr' => 'Sektörünüze özel IFS çözümleri', 'en' => 'IFS solutions tailored to your industry', 'bg' => 'IFS решения, съобразени с вашата индустрия',
        ]],
        ['anasayfa-sektorler-metin', 'Ana Sayfa - Sektörler Açıklaması', [
            'tr' => "2007'den bu yana savunma ve havacılıktan üretime, servis ve proje endüstrilerinden tesis yoğun sektörlere kadar entegre iş çözümleri (ERP, FSM, PLM, EAM) sunuyoruz.",
            'en' => 'Since 2007, we have delivered integrated business solutions (ERP, FSM, PLM, EAM) across industries, from aerospace and defense to manufacturing, from service and project-based businesses to asset-intensive sectors.',
            'bg' => 'От 2007 г. предлагаме интегрирани бизнес решения (ERP, FSM, PLM, EAM) за редица индустрии – от отбраната и авиацията до производството, от услугите и проектните индустрии до секторите с интензивно използване на активи.',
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
