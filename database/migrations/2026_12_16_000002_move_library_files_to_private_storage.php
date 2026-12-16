<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * 1) Kütüphane dokümanlarını herkese açık storage/app/public/library/file klasöründen
 *    web'den erişilemeyen storage/app/library/file klasörüne taşır. Böylece pasif dokümanlar
 *    /storage/library/file/... adresinden açılamaz; dosyalar yalnızca /kutuphane/dosya/{guid} üzerinden verilir.
 * 2) library_category_guid'i, dokümanın dilindeki ve slug'ındaki kategoriye göre düzeltir
 *    (ekleme formu bu alanı hiç doldurmuyordu, düzenleme formu yalnız bunu güncelliyordu).
 */
class MoveLibraryFilesToPrivateStorage extends Migration
{
    private function publicDir(): string
    {
        return storage_path('app/public/library/file');
    }

    private function privateDir(): string
    {
        return storage_path('app/library/file');
    }

    public function up()
    {
        File::ensureDirectoryExists($this->privateDir(), 0755);

        if (File::isDirectory($this->publicDir())) {
            foreach (File::files($this->publicDir()) as $file) {
                $target = $this->privateDir() . '/' . $file->getFilename();
                if (!File::exists($target)) {
                    File::move($file->getPathname(), $target);
                }
            }
        }

        $categories = DB::table('library_categories')->whereNull('deleted_at')->get(['slug', 'lang_code', 'library_category_guid']);
        foreach (DB::table('libraries')->get(['id', 'library_category_slug', 'lang_code']) as $lib) {
            $guid = optional($categories->first(function ($c) use ($lib) {
                return $c->slug === $lib->library_category_slug && $c->lang_code === $lib->lang_code;
            }))->library_category_guid;
            DB::table('libraries')->where('id', $lib->id)->update(['library_category_guid' => $guid]);
        }
    }

    public function down()
    {
        if (!File::isDirectory($this->privateDir())) {
            return;
        }
        File::ensureDirectoryExists($this->publicDir(), 0755);
        foreach (File::files($this->privateDir()) as $file) {
            $target = $this->publicDir() . '/' . $file->getFilename();
            if (!File::exists($target)) {
                File::move($file->getPathname(), $target);
            }
        }
    }
}
