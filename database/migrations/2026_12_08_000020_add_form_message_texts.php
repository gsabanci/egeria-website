<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * İletişim, kariyer başvurusu ve e-bülten formlarının ziyaretçiye gösterilen mesajları (Admin > Statik Metinler'den düzenlenir).
 * Önceden kodda yalnızca Türkçe yazılıydı; EN/BG sayfalarda da Türkçe görünüyordu.
 */
class AddFormMessageTexts extends Migration
{
    private const TEXTS = [
        ['form-hata-robot-basarisiz', 'Formlar - Hata: Robot Doğrulaması Başarısız', [
            'tr' => 'Robot doğrulaması başarısız oldu, lütfen tekrar deneyin.',
            'en' => 'The robot check failed. Please try again.',
            'bg' => 'Проверката „Не съм робот“ не бе успешна. Моля, опитайте отново.',
        ]],
        ['iletisim-basarili', 'İletişim Formu - Başarı Mesajı', [
            'tr' => 'İletişim talebiniz başarıyla alınmıştır.',
            'en' => 'Your message has been received. We will get back to you shortly.',
            'bg' => 'Съобщението ви е получено. Ще се свържем с вас скоро.',
        ]],
        ['basvuru-basarili', 'Kariyer Başvurusu - Başarı Mesajı', [
            'tr' => 'İş başvurunuz başarıyla alınmıştır.',
            'en' => 'Your job application has been received.',
            'bg' => 'Кандидатурата ви е получена.',
        ]],
        ['basvuru-hata-cv-tur', 'Kariyer Başvurusu - Hata: CV Dosya Türü', [
            'tr' => 'CV dosyası PDF, DOC veya DOCX formatında olmalıdır.',
            'en' => 'Your CV must be a PDF, DOC or DOCX file.',
            'bg' => 'Автобиографията трябва да е във формат PDF, DOC или DOCX.',
        ]],
        ['basvuru-hata-cv-boyut', 'Kariyer Başvurusu - Hata: CV Dosya Boyutu', [
            'tr' => 'CV dosyası en fazla 10 MB olabilir.',
            'en' => 'Your CV file can be at most 10 MB.',
            'bg' => 'Файлът с автобиографията може да бъде най-много 10 MB.',
        ]],
        ['bulten-kayitli', 'E-bülten - Hata: Zaten Kayıtlı', [
            'tr' => 'Girmiş olduğunuz e-posta adresi e-bülten listesinde mevcuttur.',
            'en' => 'This email address is already subscribed to our newsletter.',
            'bg' => 'Този имейл адрес вече е абониран за нашия бюлетин.',
        ]],
        ['bulten-basarili', 'E-bülten - Başarı Mesajı', [
            'tr' => 'Abonelik işleminiz başarıyla gerçekleşti.',
            'en' => 'You have successfully subscribed to our newsletter.',
            'bg' => 'Успешно се абонирахте за нашия бюлетин.',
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
