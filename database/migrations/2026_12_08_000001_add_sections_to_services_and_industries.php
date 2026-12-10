<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Çözüm/sektör sayfalarının yeni bölümlü düzeni için içerik alanı (JSON).
 * Boş olan sayfalar eski düzende gösterilmeye devam eder.
 */
class AddSectionsToServicesAndIndustries extends Migration
{
    public function up()
    {
        foreach (['services', 'industries'] as $table) {
            if (!Schema::hasColumn($table, 'sections')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->longText('sections')->nullable();
                });
            }
        }
    }

    public function down()
    {
        foreach (['services', 'industries'] as $table) {
            if (Schema::hasColumn($table, 'sections')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropColumn('sections');
                });
            }
        }
    }
}
