<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Sürüm görselleri: database/data/releases altındaki dosyalar storage/app/public/industry_photos'a
 * kopyalanır ve görseli olmayan sürüm kayıtlarına (tüm diller) atanır.
 * Panelden yüklenmiş bir görsel varsa dokunulmaz.
 */
class AddIfsCloudReleaseImages extends Migration
{
    private const IMAGES = [
        'ifs-cloud-26r2' => 'ifs-cloud-26r2.jpg',
        'ifs-cloud-26r1' => 'ifs-cloud-26r1.jpg',
        'ifs-cloud-25r2' => 'ifs-cloud-25r2.jpg',
        'ifs-cloud-25r1' => 'ifs-cloud-25r1.jpg',
    ];

    private function target(string $file): string
    {
        return storage_path('app/public/industry_photos/release-' . $file);
    }

    public function up()
    {
        File::ensureDirectoryExists(storage_path('app/public/industry_photos'));

        foreach (self::IMAGES as $slug => $file) {
            $source = database_path('data/releases/' . $file);
            if (!File::exists($source)) {
                continue;
            }
            File::copy($source, $this->target($file));

            DB::table('releases')->where('slug', $slug)
                ->where(function ($q) { $q->whereNull('image')->orWhere('image', ''); })
                ->update(['image' => 'release-' . $file]);
        }
    }

    public function down()
    {
        foreach (self::IMAGES as $slug => $file) {
            DB::table('releases')->where('slug', $slug)->where('image', 'release-' . $file)->update(['image' => null]);
            File::delete($this->target($file));
        }
    }
}
