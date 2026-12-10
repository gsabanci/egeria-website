<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Çözüm ve sektör sayfalarındaki büyük başlıkların (first_title) yazımını düzeltir:
 * TAMAMI BÜYÜK HARF başlıklar normal yazıma çevrilir (TR/EN: Baş Harfler Büyük, BG: yalnız ilk harf),
 * eski otomatik dönüşümden kalan "Için", "Ve", "IFS.aı" hataları düzeltilir.
 *
 * Her kayıt id + eski metinle eşleştirilir: panelden değiştirilmiş bir başlığa dokunulmaz.
 */
class FixUppercasePageTitles extends Migration
{
    private const CHANGES = [
        // [tablo, id, eski, yeni]
        ['services', 40, 'ТРАНСФОРМИРАЙТЕ БИЗНЕСА СИ С IFS.AI', 'Трансформирайте бизнеса си с IFS.ai'],
        ['services', 43, 'УПРАВЛЕНИЕ НА ЖИЗНЕНИЯ ЦИКЪЛ НА КОРПОРАТИВНИТЕ АКТИВИ', 'Управление на жизнения цикъл на корпоративните активи'],
        ['services', 44, 'РЕШЕНИЕ ЗА ПОДДРЪЖКА И ИНЖЕНЕРИНГ НА САМОЛЕТИ', 'Решение за поддръжка и инженеринг на самолети'],
        ['services', 45, 'ИНТЕГРИРАНИ ФИНАНСОВИ РЕШЕНИЯ', 'Интегрирани финансови решения'],
        ['services', 46, 'УПРАВЛЕНИЕ НА ЧОВЕШКИЯ КАПИТАЛ', 'Управление на човешкия капитал'],
        ['services', 48, 'УПРАВЛЕНИЕ НА МОБИЛНА РАБОТНА СИЛА', 'Управление на мобилна работна сила'],
        ['services', 49, 'УПРАВЛЕНИЕ НА ВЕРИГАТА ЗА ДОСТАВКИ', 'Управление на веригата за доставки'],
        ['services', 50, 'СЪЗДАДЕНО ЗА ПРОЕКТНО ОРИЕНТИРАНИ ИНДУСТРИИ', 'Създадено за проектно ориентирани индустрии'],
        ['services', 51, 'РЕШЕНИЯ ЗА УПРАВЛЕНИЕ НА КОРПОРАТИВНИ УСЛУГИ', 'Решения за управление на корпоративни услуги'],
        ['services', 52, 'AI-ЗАДВИЖВАНО РЕШЕНИЕ НА IFS ЗА ПЛАНИРАНЕ И ОПТИМИЗАЦИЯ НА ГРАФИЦИ', 'AI-задвижвано решение на IFS за планиране и оптимизация на графици'],
        ['services', 23, 'INTEGRATED FINANCIAL SOLUTIONS', 'Integrated Financial Solutions'],
        ['services', 25, 'TRANSFORM YOUR BUSINESS WITH IFS.AI', 'Transform Your Business with IFS.ai'],
        ['services', 28, 'DRIVE SUSTAINABLE TRANSFORMATION WITH IFS CLOUD', 'Drive Sustainable Transformation with IFS Cloud'],
        ['services', 29, 'ENTERPRISE ASSET LIFECYCLE MANAGEMENT', 'Enterprise Asset Lifecycle Management'],
        ['services', 30, 'AIRCRAFT MAINTENANCE & ENGINEERING SOLUTION', 'Aircraft Maintenance & Engineering Solution'],
        ['services', 31, 'HUMAN CAPITAL MANAGEMENT', 'Human Capital Management'],
        ['services', 32, 'MANUFACTURING EXCELLENCE', 'Manufacturing Excellence'],
        ['services', 33, 'MOBILE WORKFORCE MANAGEMENT', 'Mobile Workforce Management'],
        ['services', 34, 'SUPPLY CHAIN MANAGEMENT', 'Supply Chain Management'],
        ['services', 35, 'TAILORED FOR PROJECT-BASED INDUSTRIES', 'Tailored for Project-Based Industries'],
        ['services', 36, 'ENTERPRISE SERVICE MANAGEMENT SOLUTIONS', 'Enterprise Service Management Solutions'],
        ['services', 37, 'AI-POWERED IFS PLANNING AND SCHEDULING OPTIMIZATION SOLUTION', 'AI-Powered IFS Planning and Scheduling Optimization Solution'],
        ['services', 13, 'UÇAK BAKIM VE MÜHENDİSLİĞİ ÇÖZÜMÜ', 'Uçak Bakım ve Mühendisliği Çözümü'],
        ['services', 17, 'KURUMSAL SERVİS YÖNETİMİ ÇÖZÜMLERİ', 'Kurumsal Servis Yönetimi Çözümleri'],
        ['services', 18, 'Yapay Zekâ Destekli IFS Planlama Ve Çizelgeleme Optimizasyonu Çözümü', 'Yapay Zekâ Destekli IFS Planlama ve Çizelgeleme Optimizasyonu Çözümü'],
        ['services', 20, 'IFS.aı ile işinizi dönüştürün.', 'IFS.ai ile işinizi dönüştürün.'],
        ['industries', 38, 'СЪЗДАДЕНО ЗА ОТБРАНИТЕЛНАТА И АВИАЦИОННАТА ИНДУСТРИЯ', 'Създадено за отбранителната и авиационната индустрия'],
        ['industries', 39, 'СПЕЦИАЛИЗИРАНО ЗА ИНДУСТРИИ С ВИСОКА ИНТЕНЗИВНОСТ НА СЪОРЪЖЕНИЯ И ОБОРУДВАНЕ', 'Специализирано за индустрии с висока интензивност на съоръжения и оборудване'],
        ['industries', 40, 'СПЕЦИАЛИЗИРАНО ЗА СТРОИТЕЛСТВО, ИЗПЪЛНИТЕЛСТВО И ПРОЕКТНО ОРИЕНТИРАНИ ИНДУСТРИИ', 'Специализирано за строителство, изпълнителство и проектно ориентирани индустрии'],
        ['industries', 42, 'ЗА ЕЛЕКТРОННИ УСТРОЙСТВА И ОФИС ОБОРУДВАНЕ', 'За електронни устройства и офис оборудване'],
        ['industries', 43, 'ЗА ПРОИЗВОДСТВЕНИТЕ ИНДУСТРИИ', 'За производствените индустрии'],
        ['industries', 44, 'ЗА НЕФТНАТА И ГАЗОВАТА ИНДУСТРИЯ', 'За нефтната и газовата индустрия'],
        ['industries', 45, 'ЗА УСЛУГИ ПО УПРАВЛЕНИЕ НА СЪОРЪЖЕНИЯ', 'За услуги по управление на съоръжения'],
        ['industries', 46, 'ЗА ТЕЛЕКОМУНИКАЦИОННИ ОПЕРАТОРИ И ДОСТАВЧИЦИ', 'За телекомуникационни оператори и доставчици'],
        ['industries', 47, 'ЗА ДОСТАВЧИЦИ НА УСЛУГИ И РЕШЕНИЯ', 'За доставчици на услуги и решения'],
        ['industries', 25, 'TAILORED FOR THE DEFENSE & AVIATION INDUSTRIES', 'Tailored for the Defense & Aviation Industries'],
        ['industries', 26, 'SPECIALIZED FOR PLANT & EQUIPMENT-INTENSIVE INDUSTRIES', 'Specialized for Plant & Equipment-Intensive Industries'],
        ['industries', 27, 'SPECIALIZED FOR CONSTRUCTION, CONTRACTING AND PROJECT INDUSTRIES', 'Specialized for Construction, Contracting and Project Industries'],
        ['industries', 29, 'FOR ELECTRONIC DEVICES & OFFICE EQUIPMENT', 'For Electronic Devices & Office Equipment'],
        ['industries', 30, 'FOR MANUFACTURING INDUSTRIES', 'For Manufacturing Industries'],
        ['industries', 31, 'FOR THE OIL & GAS INDUSTRIES', 'For the Oil & Gas Industries'],
        ['industries', 32, 'FOR FACILITY MANAGEMENT SERVICES', 'For Facility Management Services'],
        ['industries', 33, 'FOR TELECOMMUNICATION OPERATORS AND SUPPLIERS', 'For Telecommunication Operators and Suppliers'],
        ['industries', 34, 'FOR SERVICE & SOLUTION PROVIDERS', 'For Service & Solution Providers'],
        ['industries', 15, 'SAVUNMA & HAVACILIK ENDÜSTRİLERİNE ÖZEL', 'Savunma & Havacılık Endüstrilerine Özel'],
        ['industries', 16, 'TESİS & EKİPMAN YOĞUN ENDÜSTRİLERE ÖZEL', 'Tesis & Ekipman Yoğun Endüstrilere Özel'],
        ['industries', 19, 'Elektronik Cihazlar & Ofis Ekipmanları Için', 'Elektronik Cihazlar & Ofis Ekipmanları İçin'],
        ['industries', 22, 'Tesis Yönetimi Hizmetleri Için', 'Tesis Yönetimi Hizmetleri İçin'],
        ['industries', 23, 'Telekom Operatörleri Ve Tedarikçileri Için', 'Telekom Operatörleri ve Tedarikçileri İçin'],
    ];

    public function up()
    {
        foreach (self::CHANGES as [$table, $id, $old, $new]) {
            DB::table($table)->where('id', $id)->where('first_title', $old)->update(['first_title' => $new]);
        }
    }

    public function down()
    {
        foreach (self::CHANGES as [$table, $id, $old, $new]) {
            DB::table($table)->where('id', $id)->where('first_title', $new)->update(['first_title' => $old]);
        }
    }
}
