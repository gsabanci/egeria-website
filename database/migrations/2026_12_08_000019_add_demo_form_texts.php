<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Yenilenen demo talep penceresinin sabit yazıları ve form mesajları (Admin > Statik Metinler'den düzenlenir).
 */
class AddDemoFormTexts extends Migration
{
    private const TEXTS = [
        ['demo-aciklama', 'Demo - Form Açıklaması', [
            'tr' => 'Bilgilerinizi bırakın, ekibimiz demo için sizinle iletişime geçsin.',
            'en' => 'Leave your details and our team will get in touch to schedule your demo.',
            'bg' => 'Оставете данните си и нашият екип ще се свърже с вас, за да насрочи демонстрация.',
        ]],
        ['demo-hata-alanlar', 'Demo - Hata: Eksik Alan', [
            'tr' => 'Lütfen tüm alanları doldurun.', 'en' => 'Please fill in all fields.', 'bg' => 'Моля, попълнете всички полета.',
        ]],
        ['demo-hata-eposta', 'Demo - Hata: E-posta', [
            'tr' => 'Lütfen geçerli bir e-posta adresi girin.', 'en' => 'Please enter a valid email address.', 'bg' => 'Моля, въведете валиден имейл адрес.',
        ]],
        ['demo-hata-onay', 'Demo - Hata: Aydınlatma Onayı', [
            'tr' => 'Devam etmek için aydınlatma metnini onaylayın.',
            'en' => 'Please accept the privacy notice to continue.',
            'bg' => 'Моля, приемете уведомлението за поверителност, за да продължите.',
        ]],
        ['demo-hata-robot', 'Demo - Hata: Robot Doğrulaması', [
            'tr' => 'Lütfen “Ben robot değilim” kutusunu işaretleyin.',
            'en' => 'Please tick the “I’m not a robot” box.',
            'bg' => 'Моля, отметнете полето „Не съм робот“.',
        ]],
        ['demo-hata-genel', 'Demo - Hata: Genel', [
            'tr' => 'İşlem sırasında bir sorun oluştu. Lütfen daha sonra tekrar deneyin.',
            'en' => 'Something went wrong. Please try again later.',
            'bg' => 'Възникна проблем. Моля, опитайте отново по-късно.',
        ]],
        ['demo-basarili', 'Demo - Başarı Mesajı', [
            'tr' => 'Demo talebiniz alındı. Ekibimiz en kısa sürede sizinle iletişime geçecek.',
            'en' => 'Your demo request has been received. Our team will contact you shortly.',
            'bg' => 'Заявката ви за демонстрация е получена. Нашият екип ще се свърже с вас скоро.',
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
