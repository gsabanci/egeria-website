<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * İngilizce ve Bulgarca sektör kayıtlarında simge (icon) boştu; sektör kartlarında kırık görsel çıkıyordu.
 * Aynı slug'a sahip Türkçe kaydın simgesi kopyalanır. Yalnızca boş olanlar doldurulur.
 */
class FillIndustryIconsFromTr extends Migration
{
    public function up()
    {
        $icons = DB::table('industries')->where('lang_code', 'tr')->whereNull('deleted_at')
            ->whereNotNull('icon')->where('icon', '!=', '')->pluck('icon', 'slug');

        foreach ($icons as $slug => $icon) {
            DB::table('industries')->where('slug', $slug)->where('lang_code', '!=', 'tr')
                ->where(function ($q) { $q->whereNull('icon')->orWhere('icon', ''); })
                ->update(['icon' => $icon]);
        }
    }

    public function down()
    {
        // Doldurulan simgeler boşaltılmaz: boş hâli zaten hatalıydı.
    }
}
