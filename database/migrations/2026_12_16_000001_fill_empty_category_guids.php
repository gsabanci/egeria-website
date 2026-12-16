<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * c_guid'i boş olan kategorilere (ör. elle eklenen BG "Корпоративно") GUID atar.
 * Boş c_guid admin panelindeki Kategoriler sayfasının açılmamasına sebep oluyordu.
 */
class FillEmptyCategoryGuids extends Migration
{
    public function up()
    {
        DB::table('categories')
            ->where(function ($q) {
                $q->whereNull('c_guid')->orWhere('c_guid', '');
            })
            ->pluck('id')
            ->each(function ($id) {
                DB::table('categories')->where('id', $id)->update(['c_guid' => (string) Str::uuid()]);
            });
    }

    public function down()
    {
        // Geri alınacak bir şey yok: atanan GUID'ler zararsızdır.
    }
}
