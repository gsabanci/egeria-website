<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * TR "Danışmanlık Hizmetleri" metninde "UYGULAMA DANIŞMANLARI" ara başlığı önceki paragrafın içine yazılmış;
 * diğer ara başlıklar gibi ayrı paragrafa alınır (sayfada başlık olarak görünsün diye).
 * Metin panelde değiştirilmişse ve bu kalıp artık yoksa hiçbir şey yapılmaz.
 */
class SplitConsultingInlineHeading extends Migration
{
    private const OLD = 'bulunur. UYGULAMA DANIŞMANLARI Uygulama danışmanları,';
    private const NEW = "bulunur. </p>\n<p>UYGULAMA DANIŞMANLARI </p>\n<p>Uygulama danışmanları,";

    public function up()
    {
        $this->swap(self::OLD, self::NEW);
    }

    public function down()
    {
        $this->swap(self::NEW, self::OLD);
    }

    private function swap(string $from, string $to): void
    {
        $rows = DB::table('labors')->where('slug', 'danismanlik-hizmetleri')->where('lang_code', 'tr')->get(['id', 'content']);
        foreach ($rows as $row) {
            if (substr_count((string) $row->content, $from) === 1) {
                DB::table('labors')->where('id', $row->id)->update([
                    'content' => str_replace($from, $to, $row->content),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
