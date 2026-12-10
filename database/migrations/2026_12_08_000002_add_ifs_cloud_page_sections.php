<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * IFS Cloud çözüm sayfası (Türkçe) için yeni bölümlü içerik: pilot sayfa.
 * Başlık ve alt başlık da yenilenir; geri alındığında eski hâline döner.
 */
class AddIfsCloudPageSections extends Migration
{
    private const OLD_TITLE = 'IFS Cloud';
    private const OLD_SUBTITLE = 'Endüstri. İnovasyon. Tercih.';

    private const NEW_TITLE = 'IFS Cloud ile Tüm Operasyonunuz Tek Platformda';
    private const NEW_SUBTITLE = 'ERP, varlık yönetimi ve saha servisini yapay zekâ destekli tek bir bulut platformunda birleştirin. '
        . 'Egeria, 19 yıllık IFS deneyimiyle analizden canlı kullanıma kadar yanınızda.';

    private function sections(): array
    {
        return [
            'lead' => 'Üretim, servis, finans ve tedarik ekipleri farklı sistemlerde çalıştığında veriler dağılır, '
                . 'raporlar gecikir ve kararlar tahmine dayanır. IFS Cloud bu süreçlerin tamamını tek bir veri modelinde '
                . 'buluşturur; gömülü yapay zekâ IFS.ai ise bu verileri tahminlere ve önerilere dönüştürür. '
                . 'Sonuç: daha az manuel iş, daha hızlı ve daha güvenilir kararlar.',

            'why' => [
                'title' => 'Neden IFS Cloud?',
                'items' => [
                    [
                        'title' => 'Tek platform, tek veri',
                        'text' => 'Kurumsal Kaynak Planlama (ERP), Kurumsal Varlık Yönetimi (EAM) ve Saha Servis Yönetimi (FSM) '
                            . 'aynı platformda çalışır. Sistemler arası entegrasyon maliyeti ve veri tekrarı ortadan kalkar; '
                            . 'her ekip aynı güncel bilgiyle çalışır.',
                    ],
                    [
                        'title' => 'İş süreçlerinin içinde yapay zekâ',
                        'text' => 'IFS.ai ayrı bir araç değil, süreçlerin içinde çalışır: arızaları oluşmadan önce tahmin eder, '
                            . 'saha ekiplerini en uygun şekilde planlar, talep ve stok için öneriler sunar.',
                    ],
                    [
                        'title' => 'Her zaman güncel, esnek altyapı',
                        'text' => 'Yılda iki ana sürümle gelen yenilikleri büyük geçiş projelerine gerek kalmadan kullanın. '
                            . 'IFS Cloud\'u bulutta ya da kendi sunucularınızda çalıştırın; işlevler ve deneyim aynı kalır.',
                    ],
                ],
            ],

            'features' => [
                'title' => 'Sonuç Odaklı Yetenekler',
                'link_text' => 'Çözümü inceleyin',
                'items' => [
                    [
                        'service' => 'valik-yasam-dongusu-yonetimi',
                        'title' => 'Kurumsal Varlık Yönetimi (EAM)',
                        'text' => 'Plansız duruşları azaltın. Bakımı arıza anına göre değil varlığınızın gerçek durumuna göre '
                            . 'planlayın; varlık ömrünü ve iş güvenliğini artırın.',
                    ],
                    [
                        'service' => 'servis-yonetimi',
                        'title' => 'Saha Servis Yönetimi (FSM)',
                        'text' => 'Doğru teknisyeni doğru parçayla, ilk seferde doğru işe gönderin. Akıllı planlama ve rota '
                            . 'optimizasyonuyla servis maliyetlerini düşürüp müşteri memnuniyetini artırın.',
                    ],
                    [
                        'service' => 'uretim',
                        'title' => 'Kurumsal Kaynak Planlama (ERP)',
                        'text' => 'Finans, üretim, tedarik zinciri, proje ve insan kaynaklarını uçtan uca yönetin; '
                            . 'siparişten teslimata tüm süreci tek ekrandan izleyin.',
                    ],
                    [
                        'service' => 'surdurulebilirlik',
                        'title' => 'Sürdürülebilirlik Yönetimi',
                        'text' => 'Karbon ayak izinizi operasyonel verilerle ölçün, raporlayın ve azaltın; sürdürülebilirlik '
                            . 'hedeflerini günlük iş süreçlerinizin bir parçası hâline getirin.',
                    ],
                ],
            ],

            // "Yenilikler" kartı: Admin > Çözümler > IFS Cloud > Detay > Yenilikler sekmesinden düzenlenir
            'whats_new' => [
                'is_active' => true,
                'heading' => 'IFS Cloud\'daki Yenilikler',
                'version' => '26R2',
                'release_label' => 'Kasım 2026',
                'title' => 'IFS Cloud 26R2: Endüstriyel yapay zekâ daha fazla süreçte',
                'text' => '26R2 sürümü endüstriyel yapay zekâyı finans, tedarik zinciri, servis ve bakım süreçlerine taşıyor. '
                    . 'Ticari, operasyonel, finansal ve sürdürülebilirlik süreçlerini birbirine bağlayarak plan ile uygulama '
                    . 'arasındaki mesafeyi kısaltıyor.',
                'highlights' => [
                    'Yapay zekâ destekli finansal kapanış: defter eşleştirme, fatura otomasyonu ve ödeme gecikmesi tahmini',
                    'Uçtan uca üretim izlenebilirliği ve tedarikçi ilk ürün muayenesi',
                    'Bakımda iş güvenliği: çakışma kontrolleri ve kontrollü izin uzatmaları',
                    'Servis yönetiminde CRM bağlantılı teklifler ve IFRS 15 uyumlu gelir kaydı',
                    'IFS Forest Trace ile EUDR uyum verileri tek yerde',
                ],
                'button_text' => 'Tüm yenilikleri inceleyin',
                'button_url' => 'https://www.ifs.com/tr/insights/assets/whats-new-in-ifs-cloud-26r2',
                'image' => null,
            ],
        ];
    }

    public function up()
    {
        DB::table('services')->where('slug', 'ifs-cloud')->where('lang_code', 'tr')->update([
            'sections' => json_encode($this->sections(), JSON_UNESCAPED_UNICODE),
        ]);
        // Başlıklar yalnızca panelden değiştirilmemişse güncellenir
        DB::table('services')->where('slug', 'ifs-cloud')->where('lang_code', 'tr')
            ->where('first_title', self::OLD_TITLE)->update(['first_title' => self::NEW_TITLE]);
        DB::table('services')->where('slug', 'ifs-cloud')->where('lang_code', 'tr')
            ->where('first_title_subtitle', self::OLD_SUBTITLE)->update(['first_title_subtitle' => self::NEW_SUBTITLE]);
    }

    public function down()
    {
        DB::table('services')->where('slug', 'ifs-cloud')->where('lang_code', 'tr')->update(['sections' => null]);
        DB::table('services')->where('slug', 'ifs-cloud')->where('lang_code', 'tr')
            ->where('first_title', self::NEW_TITLE)->update(['first_title' => self::OLD_TITLE]);
        DB::table('services')->where('slug', 'ifs-cloud')->where('lang_code', 'tr')
            ->where('first_title_subtitle', self::NEW_SUBTITLE)->update(['first_title_subtitle' => self::OLD_SUBTITLE]);
    }
}
