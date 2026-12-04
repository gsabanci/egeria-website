<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Şehirlere ülke alanı ekler; ofis formunda şehir listesi seçilen ülkeye göre süzülür.
 * Mevcut kayıtlar: Bulgaristan şehirleri (Latin ve Kiril yazımları aynı slug'ı taşıyor) BG,
 * geri kalanlar (Türkiye'nin 81 ili) TR olarak işaretlenir.
 */
class AddCountryCodeToCitiesTable extends Migration
{
    private const BG_SLUGS = ['sofia', 'plovdiv', 'varna', 'burgas'];

    public function up()
    {
        if (!Schema::hasColumn('cities', 'country_code')) {
            Schema::table('cities', function (Blueprint $table) {
                $table->char('country_code', 2)->nullable()->after('city_guid')->index();
            });
        }

        DB::table('cities')->whereNull('country_code')->whereIn('slug', self::BG_SLUGS)->update(['country_code' => 'BG']);
        DB::table('cities')->whereNull('country_code')->update(['country_code' => 'TR']);
    }

    public function down()
    {
        if (Schema::hasColumn('cities', 'country_code')) {
            Schema::table('cities', function (Blueprint $table) {
                $table->dropIndex(['country_code']);
                $table->dropColumn('country_code');
            });
        }
    }
}
