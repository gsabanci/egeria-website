<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * İş başvurusu CV'leri (kişisel veri – KVKK).
 * Web'den doğrudan erişilemeyen storage/app/cv klasöründe tutulur;
 * yalnızca admin girişi yapılmışken /admin/job-apply-cv/{ja_guid} üzerinden indirilebilir.
 */
class CvFiles
{
    public const TYPES = [
        'pdf'  => 'application/pdf',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    public static function privateDir(): string
    {
        return storage_path('app/cv');
    }

    /** Eski sürümde CV'lerin tutulduğu herkese açık klasör (taşınmamış dosyalar için yedek) */
    public static function legacyDir(): string
    {
        return storage_path('app/public/cv');
    }

    /** CV'yi tahmin edilemeyen bir isimle korumalı klasöre kaydeder, kaydedilen adı döndürür. */
    public static function store(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        abort_unless(isset(self::TYPES[$ext]), 422);

        $name = 'cv-' . Str::random(32) . '.' . $ext;
        File::ensureDirectoryExists(self::privateDir(), 0750);
        $file->move(self::privateDir(), $name);

        return $name;
    }

    /** Dosyanın diskteki yolu; bulunamazsa null. Dizin dışına çıkmaya izin verilmez. */
    public static function path(?string $name): ?string
    {
        $name = basename((string) $name);
        if ($name === '' || $name === '.' || $name === '..') {
            return null;
        }
        foreach ([self::privateDir(), self::legacyDir()] as $dir) {
            $p = $dir . DIRECTORY_SEPARATOR . $name;
            if (is_file($p)) {
                return $p;
            }
        }
        return null;
    }

    /** İndirmede kullanılacak okunaklı dosya adı: cv-ad-soyad.pdf */
    public static function downloadName(?string $fullName, string $path): string
    {
        return 'cv-' . (Str::slug((string) $fullName) ?: 'aday') . '.' . strtolower(pathinfo($path, PATHINFO_EXTENSION));
    }

    public static function mime(string $path): string
    {
        return self::TYPES[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
    }
}
