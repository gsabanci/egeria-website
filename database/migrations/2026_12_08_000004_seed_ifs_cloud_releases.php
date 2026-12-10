<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * IFS Cloud sürümlerinin Türkçe içerikleri (kaynak: IFS'in resmî sürüm sayfaları; metinler özgün yazıldı).
 * Var olan (aynı slug + dil) kayıtlara dokunulmaz; panelden yapılan düzenlemeler korunur.
 * Ayrıca IFS Cloud sayfasındaki "Yenilikler" kartının butonu sitedeki 26R2 sayfasına yönlendirilir.
 */
class SeedIfsCloudReleases extends Migration
{
    private const OLD_WN_URL = 'https://www.ifs.com/tr/insights/assets/whats-new-in-ifs-cloud-26r2';
    private const NEW_WN_URL = '/ifs-cloud-surumleri/ifs-cloud-26r2';

    private function releases(): array
    {
        return [
            [
                'version' => '26R2',
                'slug' => 'ifs-cloud-26r2',
                'title' => "IFS Cloud 26R2'deki Yenilikler",
                'release_label' => 'Kasım 2026',
                'summary' => '26R2, endüstriyel yapay zekâyı finans, tedarik zinciri, servis ve bakım süreçlerine taşıyor; '
                    . 'plan ile uygulama arasındaki mesafeyi kısaltıyor.',
                'intro' => '26R2 sürümü; ticari, operasyonel, finansal ve sürdürülebilirlik süreçlerini birbirine bağlamaya odaklanıyor. '
                    . 'Yapay zekâ en çok emek isteyen finans ve satın alma işlerine giriyor, izlenebilirlik kendi tesisinizde '
                    . 'yapılmayan üretime kadar uzanıyor, bakım işleri ise ancak doğru güvenlik onayıyla başlıyor.',
                'highlights' => [
                    ['area' => 'Tedarik Zinciri ve Finans', 'title' => 'Yapay zekâ destekli finansal kapanış',
                        'text' => 'Gelişmiş defter eşleştirme, fatura otomasyonu, ödeme gecikmesi tahmini ve finans verileri üzerinde Copilot ile istisnaları aramak yerine çözün.'],
                    ['area' => 'Tedarik Zinciri ve Finans', 'title' => 'Uçtan uca üretim izlenebilirliği',
                        'text' => 'Tedarikçide yapılan ilk ürün muayenesiyle izlenebilirlik, kendi tesisinizde yapılmayan üretime kadar uzanıyor.'],
                    ['area' => 'Servis Yönetimi', 'title' => 'Ticari süreç kontrolü',
                        'text' => 'CRM bağlantılı teklifler, doğru vergi hesaplaması ve IFRS 15\'e uygun sözleşme geliri kaydı.'],
                    ['area' => 'Servis Yönetimi', 'title' => 'Planlama, yüklenici ve parça yönetimi',
                        'text' => 'Planlama ve iş dağıtımında iyileştirmeler, çalışanlar ve yüklenicilerle kapasiteyi büyütme, sadeleşen parça ve onarım süreçleri.'],
                    ['area' => 'Varlık Yönetimi', 'title' => 'İş güvenliği',
                        'text' => 'Çakışma kontrolleri, kontrollü izin uzatmaları ve güçlü izlenebilirlik: doğru güvenlik onayı olmadan iş başlamaz.'],
                    ['area' => 'Varlık Yönetimi', 'title' => 'Yüklenici yönetimi ve FMECA',
                        'text' => 'Varlık yönetiminde yüklenici yönetimi, FMECA iyileştirmeleri ve yapay zekâ destekli mükerrer kayıt tespiti.'],
                    ['area' => 'Havacılık Bakımı', 'title' => 'Yenilenen Maintenix deneyimi',
                        'text' => 'Mühendislik, değişiklik yönetimi, planlama ve filo ekranları daha net gezinme ve bağlama duyarlı veri girişiyle yenilendi; bakım maliyetleri oluştukça izlenebiliyor.'],
                    ['area' => 'Sürdürülebilirlik', 'title' => 'IFS Forest Trace',
                        'text' => 'EUDR kapsamındaki ormansızlaşma durum tespiti verileri, entegrasyonları ve raporlaması tek yerde.'],
                ],
                'factsheet_url' => 'https://www.ifs.com/tr/insights/assets/whats-new-in-ifs-cloud-26r2',
                'queue' => 1,
            ],
            [
                'version' => '26R1',
                'slug' => 'ifs-cloud-26r1',
                'title' => "IFS Cloud 26R1'deki Yenilikler",
                'release_label' => 'Mayıs 2026',
                'summary' => '26R1, planın sahadaki gerçeklikle karşılaştığı anlar için tasarlandı: malzeme hazırlığı, iş izinleri '
                    . 've emisyon yönetimi uçtan uca kontrol altında.',
                'intro' => 'Endüstriyel operasyonlar çoğu zaman küçük kopukluklarda aksar: ayrılmamış bir parça, göreve bağlanmamış bir iş izni, '
                    . 'tablolardan yeniden derlenen bir emisyon raporu. 26R1; ERP, kurumsal varlık yönetimi, servis yönetimi, havacılık '
                    . 'bakımı ve sürdürülebilirlik alanlarında bu boşlukları kapatmaya odaklanıyor ve IFS Zero\'yu platforma ekliyor.',
                'highlights' => [
                    ['area' => 'Yapay Zekâ', 'title' => 'IFS.ai Operational Intelligence',
                        'text' => 'Dağınık endüstriyel verileri canlı ve öngörücü bir operasyon tablosuna dönüştüren, mevcut ERP, EAM, SCADA ve historian sistemlerini güçlendiren eklenti.'],
                    ['area' => 'ERP ve Üretim', 'title' => 'Konfigüre et, fiyatla, teklif ver (CPQ)',
                        'text' => 'Yönlendirmeli satış, kurala dayalı ürün konfigürasyonu ve ticari yönetişim.'],
                    ['area' => 'ERP ve Üretim', 'title' => 'İlk ürün muayenesi ve MRP simülasyonu',
                        'text' => 'AS9102C sürecinin dijitalleşmesi; talep, tedarik ve kapasite senaryolarının canlı planı değiştirmeden test edilmesi.'],
                    ['area' => 'Varlık Yönetimi', 'title' => 'İş güvenliği ve yüklenici yönetimi',
                        'text' => 'İzinler, gereksinimler ve görevler birbirine bağlanıyor; kontroller iş başlamadan yerinde oluyor. Yüklenici yönetimi artık varlık yönetiminde de var.'],
                    ['area' => 'Varlık Yönetimi', 'title' => 'Bakım deposu verimliliği',
                        'text' => 'Yoğun bakım dönemleri için dalga ve bölge bazlı toplama ile malzeme hazırlığı hızlanıyor.'],
                    ['area' => 'Servis Yönetimi', 'title' => 'Servis projeleri ve ticari sözleşmeler',
                        'text' => 'Uzun soluklu, proje tipi servis işleri ve fiyat, hak ve kullanımı sözleşme koşullarıyla uyumlu tutan sözleşme yönetimi.'],
                    ['area' => 'Havacılık Bakımı', 'title' => 'Otomatik malzeme rezervasyonu ve onarım kütüphanesi',
                        'text' => 'Yerel stok, muadil parçalar ve alternatif lokasyonlar arasında otomatik rezervasyon; CAMO onaylı merkezi onarım referansları.'],
                    ['area' => 'Sürdürülebilirlik', 'title' => 'IFS Zero',
                        'text' => 'Varlık yoğun sektörler için Kapsam 1, 2 ve 3 emisyonlarını ölçmeye, raporlamaya ve azaltmaya yönelik yapay zekâ tabanlı emisyon yönetimi.'],
                    ['area' => 'Diğer', 'title' => 'Microsoft Teams entegrasyonu',
                        'text' => 'IFS Cloud CRM ile Teams içinde anlık fırsat bilgisi, yapay zekâ ile hazırlanan toplantı özetleri ve görüşme sonrası notlar.'],
                ],
                'factsheet_url' => 'https://www.ifs.com/tr/insights/assets/ifs-cloud-26r1',
                'queue' => 2,
            ],
            [
                'version' => '25R2',
                'slug' => 'ifs-cloud-25r2',
                'title' => "IFS Cloud 25R2'deki Yenilikler",
                'release_label' => 'Ekim 2025',
                'summary' => '25R2, iş akışlarının içinde düşünen, karar veren ve harekete geçen yapay zekâ ajanları '
                    . 'IFS Loops Digital Workers\'ı tanıtıyor.',
                'intro' => '25R2 sürümü, temel modüllerdeki yeniliklerin yanında IFS Loops Digital Workers\'ı getiriyor: sistemler arasında '
                    . 'çalışan ve sanal bir ekip arkadaşı gibi iş akışlarına yerleşen endüstriyel yapay zekâ ajanları. Sürüm üç hedefe odaklanıyor.',
                'highlights' => [
                    ['area' => 'Yapay Zekâ', 'title' => 'IFS Loops Digital Workers',
                        'text' => 'Sistemler arasında düşünen, karar veren ve harekete geçen; doğrudan iş akışlarına yerleşen yapay zekâ ajanları.'],
                    ['area' => 'Odak Alanları', 'title' => 'Dönüştürücü büyüme',
                        'text' => 'Dijital çalışanlar ve gelişmiş yeteneklerle yeni iş modellerini hayata geçirme.'],
                    ['area' => 'Odak Alanları', 'title' => 'Otonom operasyonlar',
                        'text' => 'Maliyetleri düşürme, kaynakları optimize etme ve verimliliği en az insan müdahalesiyle artırma.'],
                    ['area' => 'Odak Alanları', 'title' => 'Kârlı sürdürülebilirlik',
                        'text' => 'Sürdürülebilir uygulamaları iş modeline yerleştirerek finansal getiri ve uzun vadeli değer üretme.'],
                ],
                'factsheet_url' => 'https://www.ifs.com/tr/insights/assets/what-new-in-ifs-cloud-25r2',
                'queue' => 3,
            ],
            [
                'version' => '25R1',
                'slug' => 'ifs-cloud-25r1',
                'title' => "IFS Cloud 25R1'deki Yenilikler",
                'release_label' => '2025',
                'summary' => '25R1, karmaşık sorunları çözmek ve ölçülebilir sonuçlar üretmek için tasarlanmış endüstriyel yapay zekâ yenilikleri getiriyor.',
                'intro' => 'IFS Cloud kullanıcıları yılda iki ana sürümle yeni yeteneklere, aylık servis güncellemeleriyle de düzeltme ve güvenlik '
                    . 'yamalarına sahip oluyor. 25R1, karmaşık sorunları çözmek ve ölçülebilir sonuçlar üretmek için tasarlanmış endüstriyel '
                    . 'yapay zekâ yeniliklerine odaklanıyor.',
                'highlights' => [
                    ['area' => 'Odak Alanları', 'title' => 'Dönüştürücü büyüme',
                        'text' => 'Çığır açan teknolojilerle yeni fikirleri ve iş modellerini benimseyerek pazarda öne çıkma.'],
                    ['area' => 'Odak Alanları', 'title' => 'Otonom operasyonlar',
                        'text' => 'Maliyetleri düşürme, kaynakları optimize etme ve verimliliği en az insan müdahalesiyle artırma.'],
                    ['area' => 'Odak Alanları', 'title' => 'Kârlı sürdürülebilirlik',
                        'text' => 'Sürdürülebilir uygulamaları iş modeline yerleştirerek finansal getiri ve uzun vadeli değer üretme.'],
                ],
                'factsheet_url' => 'https://www.ifs.com/tr/insights/assets/whats-new-in-ifs-cloud-25r1',
                'queue' => 4,
            ],
        ];
    }

    public function up()
    {
        $now = now();
        foreach ($this->releases() as $r) {
            if (DB::table('releases')->where('slug', $r['slug'])->where('lang_code', 'tr')->exists()) {
                continue;
            }
            DB::table('releases')->insert(array_merge($r, [
                'release_guid' => (string) Str::uuid(),
                'lang_code' => 'tr',
                'highlights' => json_encode($r['highlights'], JSON_UNESCAPED_UNICODE),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        $this->setWhatsNewUrl(self::OLD_WN_URL, self::NEW_WN_URL);
    }

    public function down()
    {
        DB::table('releases')->where('lang_code', 'tr')
            ->whereIn('slug', array_column($this->releases(), 'slug'))->delete();
        $this->setWhatsNewUrl(self::NEW_WN_URL, self::OLD_WN_URL);
    }

    /** IFS Cloud (TR) "Yenilikler" kartının butonu: yalnızca panelden değiştirilmemişse güncellenir */
    private function setWhatsNewUrl(string $from, string $to): void
    {
        $row = DB::table('services')->where('slug', 'ifs-cloud')->where('lang_code', 'tr')->first();
        if (!$row || empty($row->sections)) {
            return;
        }
        $sections = json_decode($row->sections, true);
        if (($sections['whats_new']['button_url'] ?? null) !== $from) {
            return;
        }
        $sections['whats_new']['button_url'] = $to;
        DB::table('services')->where('id', $row->id)
            ->update(['sections' => json_encode($sections, JSON_UNESCAPED_UNICODE)]);
    }
}
