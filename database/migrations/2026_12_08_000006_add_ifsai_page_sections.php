<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * IFS.ai çözüm sayfası (Türkçe): bölümlü yeni düzen.
 * "Nasıl çalışır" (üç katmanlı mimari) ve "Neler yapabilirsiniz" (yetenekler) bölümleri eklenir.
 * Başlıklar yalnızca panelden değiştirilmemişse güncellenir; geri alındığında eski hâline döner.
 */
class AddIfsaiPageSections extends Migration
{
    private const OLD_TITLE = 'IFS.ai ile işinizi dönüştürün.';
    private const NEW_TITLE = 'Endüstriyel Yapay Zekâ, İş Süreçlerinizin Tam İçinde';

    private const NEW_SUBTITLE = 'IFS.ai, IFS Cloud\'daki verilerinizi tahminlere, önerilere ve otomatik aksiyonlara dönüştürür. '
        . 'Egeria ile yapay zekâyı gerçek iş senaryolarınıza doğru noktadan uygulayın.';

    private function sections(): array
    {
        return [
            'lead' => 'Genel amaçlı yapay zekâ araçları şirketinizin varlıklarını, siparişlerini ve ekiplerini tanımaz. '
                . 'IFS.ai ise IFS Cloud ile tam entegre çalışır ve şirketinize ait verilerden size özel içgörüler üretir: '
                . 'bakım planlamacısına arıza riskini, satın almacıya tedarik gecikmesini, finans uzmanına eşleşmeyen '
                . 'kayıtları kendi ekranında gösterir. Bunun için ayrı bir araca geçmeniz gerekmez; IFS.ai, alıştığınız '
                . 'ekranların içindedir.',

            // Nasıl çalışır: katmanlar alttan üste (veri → orkestrasyon → deneyim)
            'how' => [
                'title' => 'IFS.ai Nasıl Çalışır?',
                'intro' => 'IFS.ai üç katmandan oluşur. Veri en alttan yukarı doğru akar; her katman bir öncekinin üzerine '
                    . 'değer katar ve sonuç, kullanıcının ekranında bir öneri ya da otomatik bir aksiyon olarak belirir.',
                'rail' => 'IFS Cloud',
                'layers' => [
                    [
                        'title' => 'Veri Temeli',
                        'text' => 'Kurumsal sistemlerden, IoT cihazlarından ve dış kaynaklardan gelen veriler tek bir noktada '
                            . 'birleşir ve gerçek zamanlı akar. Veri siloları ortadan kalkar; tüm operasyon şeffaf ve doğru '
                            . 'biçimde izlenebilir.',
                        'tags' => ['ERP kayıtları', 'IoT ve sensörler', 'Dış veri kaynakları'],
                    ],
                    [
                        'title' => 'Yönetim ve Orkestrasyon',
                        'text' => 'Bu katman, veri temeli ile kullanıcı deneyimi arasında köprü kurar: tüm yapay zekâ '
                            . 'servislerini ve modellerini bir araya getirir, uygulamayla tam entegre çalıştırır. Modüler '
                            . 'yapısı sayesinde servisler kolayca güncellenir, yeni teknolojilere hızla uyum sağlanır.',
                        'tags' => ['Yapay zekâ servisleri', 'Makine öğrenimi', 'Modüler yapı'],
                    ],
                    [
                        'title' => 'Yapay Zekâ Destekli Deneyim',
                        'text' => 'Sonuçlar, gerçek zamanlı verilerle beslenen sezgisel bir arayüzde rolünüze özel içgörüler '
                            . 'olarak karşınıza çıkar. Copilot, teknik uzmanlık gerektirmeden sizi en uygun önerilere '
                            . 'yönlendirir; kararlar hızlanır.',
                        'tags' => ['Copilot', 'Role özel içgörüler', 'Anlık bilgilendirme'],
                    ],
                ],
                'outcome' => [
                    'title' => 'Sonuç: otomasyon ve sürekli iyileşme',
                    'text' => 'Tekrarlayan işler otomatikleşir, darboğazlar erkenden görünür. IFS.ai kullanıldıkça '
                        . 'operasyonlarınızdan öğrenir ve önerilerini zamanla daha isabetli hâle getirir.',
                ],
            ],

            'capabilities' => [
                'title' => 'IFS.ai ile Neler Yapabilirsiniz?',
                'example_label' => 'Örnek',
                'items' => [
                    [
                        'icon' => 'content',
                        'title' => 'İçerik Üretimi',
                        'text' => 'Sipariş oluşturma ya da sorulara yanıt verme gibi işlerde IFS.ai arka planda içerik '
                            . 'üretir; manuel iş yükü ve zaman kaybı azalır.',
                        'example' => 'Sipariş girişinin otomatikleşmesi',
                    ],
                    [
                        'icon' => 'recommend',
                        'title' => 'Öneriler',
                        'text' => 'İç ve dış verilerden beslenen gerçek zamanlı önerilerle bir sonraki doğru adımı görün; '
                            . 'ekipler daha hızlı ve güvenli karar verir.',
                        'example' => 'Satın almada alternatif tedarikçi',
                    ],
                    [
                        'icon' => 'knowledge',
                        'title' => 'Doğru Bilgi, Doğru Kişiye',
                        'text' => 'IFS.ai, IFS Cloud\'daki verilerden gereken bilgiyi çıkarır ve doğru zamanda doğru kişiye '
                            . 'sunar; ekipler güncel kalır, önceliklerine odaklanır.',
                        'example' => 'Planlamacıya güncel durum özeti',
                    ],
                    [
                        'icon' => 'anomaly',
                        'title' => 'Anomali Tespiti',
                        'text' => 'IFS.ai performansı sürekli izler ve belirlenen normlardan sapmaları erkenden fark eder; '
                            . 'siz de operasyonlar aksamadan müdahale edersiniz.',
                        'example' => 'Arıza öncesi titreşim artışı',
                    ],
                    [
                        'icon' => 'optimize',
                        'title' => 'Optimizasyon',
                        'text' => 'Yerleşik optimizasyonla en iyi planı oluşturun; IFS.ai güvenlik ve sürdürülebilirlik gibi '
                            . 'etkenleri de hesaba katar.',
                        'example' => 'Saha ekiplerinin günlük rotası',
                    ],
                    [
                        'icon' => 'forecast',
                        'title' => 'Tahmin ve Simülasyon',
                        'text' => 'İç ve dış verilerle birden fazla senaryo çalıştırın, gelecekteki eğilimleri öngörün; '
                            . 'zorluklara ve fırsatlara önceden hazırlanın.',
                        'example' => 'Yeni siparişin üretim planına etkisi',
                    ],
                ],
            ],

            'why' => [
                'title' => 'IFS.ai Neyi Değiştirir?',
                'items' => [
                    [
                        'title' => 'Veriye dayalı kararlar',
                        'text' => 'Sezgiye değil güncel veriye dayanın. Tahmine dayalı analizler, riskleri gerçekleşmeden '
                            . 'önce görmenizi ve kaynaklarınızı buna göre planlamanızı sağlar.',
                    ],
                    [
                        'title' => 'Daha az manuel iş, daha yüksek verimlilik',
                        'text' => 'Tekrarlayan kontrol ve veri girişi işleri azalır; ekipler zamanlarını müşteriye ve katma '
                            . 'değerli işe ayırır. Duruş süreleri kısalır, ilk seferde çözüm oranı artar.',
                    ],
                    [
                        'title' => 'Sürdürülebilirlik hedeflerine somut katkı',
                        'text' => 'Enerji tüketimini, varlık performansını ve israfı izleyerek karbon ayak izinizi ölçülebilir '
                            . 'biçimde azaltın; tedarik zincirindeki sürdürülebilirlik verilerini görünür kılın.',
                    ],
                ],
            ],
        ];
    }

    public function up()
    {
        $row = DB::table('services')->where('slug', 'ifsai')->where('lang_code', 'tr')->first();
        if (!$row) {
            return;
        }

        DB::table('services')->where('id', $row->id)->update([
            'sections' => json_encode($this->sections(), JSON_UNESCAPED_UNICODE),
        ]);

        // eski alt başlık metni değişken olduğundan, yalnızca başlık panelden değiştirilmemişse ikisi birlikte güncellenir
        if ($row->first_title === self::OLD_TITLE) {
            DB::table('services')->where('id', $row->id)->update([
                'first_title' => self::NEW_TITLE,
                'first_title_subtitle' => self::NEW_SUBTITLE,
            ]);
            // eski alt başlık geri alma için saklanır
            DB::table('services')->where('id', $row->id)->update([
                'sections' => json_encode($this->sections() + ['_previous_subtitle' => $row->first_title_subtitle], JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    public function down()
    {
        $row = DB::table('services')->where('slug', 'ifsai')->where('lang_code', 'tr')->first();
        if (!$row) {
            return;
        }
        $sections = json_decode((string) $row->sections, true) ?: [];

        $update = ['sections' => null];
        if ($row->first_title === self::NEW_TITLE && array_key_exists('_previous_subtitle', $sections)) {
            $update['first_title'] = self::OLD_TITLE;
            $update['first_title_subtitle'] = $sections['_previous_subtitle'];
        }
        DB::table('services')->where('id', $row->id)->update($update);
    }
}
