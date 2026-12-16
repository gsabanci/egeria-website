<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;

/**
 * İş başvurusu CV'lerini herkese açık storage/app/public/cv klasöründen web'den erişilemeyen
 * storage/app/cv klasörüne taşır (KVKK). Taşındıktan sonra /storage/cv/... adresleri çalışmaz;
 * CV'ler yalnızca admin panelinden (giriş yapılmışken) indirilebilir.
 */
class MoveCvsToPrivateStorage extends Migration
{
    private function publicDir(): string
    {
        return storage_path('app/public/cv');
    }

    private function privateDir(): string
    {
        return storage_path('app/cv');
    }

    public function up()
    {
        $this->moveAll($this->publicDir(), $this->privateDir(), 0750);
    }

    public function down()
    {
        $this->moveAll($this->privateDir(), $this->publicDir(), 0755);
    }

    private function moveAll(string $from, string $to, int $mode): void
    {
        if (!File::isDirectory($from)) {
            return;
        }
        File::ensureDirectoryExists($to, $mode);
        foreach (File::files($from, true) as $file) {
            $target = $to . '/' . $file->getFilename();
            if (!File::exists($target)) {
                File::move($file->getPathname(), $target);
            }
        }
    }
}
