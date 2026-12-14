<?php

use App\Support\Countries;
use App\Support\Phone;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ofislere ülke alanı ekler (telefon ülke kodu buradan gelir).
 * Mevcut kayıtların ülkesi kayıtlı numaranın ülke kodundan bulunur (+90 -> TR, +359 -> BG);
 * numara da seçilen ülkeye göre yeniden biçimlendirilir (bozuk "+35 (987) ..." kaydı düzelir).
 */
class AddCountryCodeToOfficesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('offices', 'country_code')) {
            Schema::table('offices', function (Blueprint $table) {
                $table->char('country_code', 2)->nullable()->after('city_guid');
            });
        }

        DB::table('offices')->whereNull('country_code')->orderBy('id')->get(['id', 'phone'])
            ->each(function ($office) {
                $iso = Countries::fromPhone($office->phone) ?? Countries::DEFAULT;
                DB::table('offices')->where('id', $office->id)->update([
                    'country_code' => $iso,
                    'phone' => Phone::forCountry($office->phone, $iso),
                ]);
            });
    }

    public function down()
    {
        if (Schema::hasColumn('offices', 'country_code')) {
            Schema::table('offices', function (Blueprint $table) {
                $table->dropColumn('country_code');
            });
        }
    }
}
