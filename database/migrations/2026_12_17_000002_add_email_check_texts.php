<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Formlarda e-posta adresi yazım hatası / geçersiz alan adı mesajları (Admin > Statik Metinler'den düzenlenir).
 * "eposta-oneri" metnindeki :email, önerilen doğru adresle değiştirilir.
 */
class AddEmailCheckTexts extends Migration
{
    private const TEXTS = [
        ['eposta-hata-kontrol', 'Formlar - Hata: E-posta Adresini Kontrol Edin', [
            'tr' => 'Lütfen e-posta adresinizi kontrol edin.',
            'en' => 'Please check your email address.',
            'bg' => 'Моля, проверете имейл адреса си.',
        ]],
        ['eposta-oneri', 'Formlar - E-posta Önerisi (:email önerilen adresle değiştirilir)', [
            'tr' => 'Bunu mu demek istediniz: :email?',
            'en' => 'Did you mean :email?',
            'bg' => 'Имахте предвид :email?',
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
