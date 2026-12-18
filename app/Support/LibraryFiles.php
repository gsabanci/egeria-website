<?php

namespace App\Support;

use App\Models\Library;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Kütüphane dokümanlarının güvenli saklanması ve sunulması.
 *
 * - Dosyalar web'den doğrudan erişilemeyen storage/app/library/file klasöründe, rastgele isimle tutulur.
 *   Böylece pasif dokümanlar dosya adresi bilinse bile açılamaz; yalnızca controller üzerinden verilir.
 * - Yüklemede uzantı ve dosyanın gerçek içeriği (imzası) birlikte kontrol edilir; .pdf adı verilmiş
 *   bir script ya da HTML dosyası kabul edilmez.
 * - Dosya, uzantısına göre sabit bir Content-Type ve "nosniff" başlığıyla gönderilir.
 */
class LibraryFiles
{
    /** En büyük doküman boyutu (KB) – 50 MB */
    public const MAX_KB = 51200;

    /** Uzantı => gönderilecek Content-Type */
    public const TYPES = [
        'pdf'  => 'application/pdf',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls'  => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt'  => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    ];

    private const SIG_OLE = "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"; // eski Office (doc/xls/ppt)
    private const SIG_ZIP = "PK\x03\x04";                         // yeni Office (docx/xlsx/pptx)

    public static function privateDir(): string
    {
        return storage_path('app/library/file');
    }

    /** Eski sürümde dosyaların tutulduğu herkese açık klasör (taşınmamış dosyalar için yedek) */
    public static function legacyDir(): string
    {
        return storage_path('app/public/library/file');
    }

    /** Dosya geçerli değilse kullanıcıya gösterilecek hata mesajını, geçerliyse null döndürür. */
    public static function validationError(UploadedFile $file): ?string
    {
        if (!$file->isValid()) {
            return 'Dosya yüklenemedi. Dosya en fazla ' . self::maxMb() . ' MB olabilir.';
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (!isset(self::TYPES[$ext])) {
            return 'Doküman PDF, Word, Excel veya PowerPoint dosyası olmalıdır (' . implode(', ', array_keys(self::TYPES)) . ').';
        }

        if ($file->getSize() > self::MAX_KB * 1024) {
            return 'Doküman en fazla ' . self::maxMb() . ' MB olabilir.';
        }

        $head = (string) @file_get_contents($file->getRealPath(), false, null, 0, 1024);
        $ok = false;
        if ($ext === 'pdf') {
            $ok = strpos($head, '%PDF-') !== false;
        } elseif (in_array($ext, ['docx', 'xlsx', 'pptx'], true)) {
            $ok = strncmp($head, self::SIG_ZIP, 4) === 0;
        } else {
            $ok = strncmp($head, self::SIG_OLE, 8) === 0;
        }

        return $ok ? null : 'Dosyanın içeriği uzantısıyla uyuşmuyor (ör. adı .pdf ama gerçek bir PDF değil).';
    }

    /** Doğrulanmış dosyayı korumalı klasöre rastgele bir isimle kaydeder, kaydedilen adı döndürür. */
    public static function store(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $base = self::baseName(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'dokuman';
        $name = $base . '-' . Str::random(16) . '.' . $ext;

        File::ensureDirectoryExists(self::privateDir(), 0755);
        $file->move(self::privateDir(), $name);

        return $name;
    }

    /** Dosyanın diskteki yolu; bulunamazsa null. Dizin dışına çıkmaya izin verilmez. */
    public static function path(?string $docname): ?string
    {
        $docname = basename((string) $docname);
        if ($docname === '' || $docname === '.' || $docname === '..') {
            return null;
        }
        foreach ([self::privateDir(), self::legacyDir()] as $dir) {
            $p = $dir . DIRECTORY_SEPARATOR . $docname;
            if (is_file($p)) {
                return $p;
            }
        }
        return null;
    }

    /** Kaydedilen dosya adının orijinal addan gelen kısmı (store() ve eski linklerin eşleştirilmesi için) */
    public static function baseName(string $originalName): string
    {
        return Str::limit(Str::slug($originalName), 50, '');
    }

    /**
     * Hiçbir dokümana ait olmayan, eskiden herkese açık klasörde duran dosyayı verir (ör. KVKK başvuru formu).
     * Yalnızca izin verilen doküman türleri verilir.
     */
    public static function looseFileResponse(string $docname)
    {
        $path = self::path($docname);
        abort_if(is_null($path), 404);

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        abort_unless(isset(self::TYPES[$ext]), 404);

        return self::send($path, basename($path), $ext);
    }

    public static function delete(?string $docname): void
    {
        $p = self::path($docname);
        if ($p) {
            @unlink($p);
        }
    }

    /** Dokümanı tarayıcıya gönderir: PDF tarayıcıda açılır, diğerleri indirilir. */
    public static function response(Library $lib)
    {
        $path = self::path($lib->docname);
        abort_if(is_null($path), 404);

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        abort_unless(isset(self::TYPES[$ext]), 404);

        $niceName = (Str::slug((string) $lib->title) ?: 'dokuman') . '.' . $ext;

        return self::send($path, $niceName, $ext);
    }

    private static function send(string $path, string $niceName, string $ext)
    {
        $headers = [
            'Content-Type' => self::TYPES[$ext],
            'X-Content-Type-Options' => 'nosniff',
            // Pasife alınan doküman tarayıcı/proxy önbelleğinde uzun süre kalmasın
            'Cache-Control' => 'public, max-age=300',
        ];

        return $ext === 'pdf'
            ? response()->file($path, $headers + ['Content-Disposition' => 'inline; filename="' . $niceName . '"'])
            : response()->download($path, $niceName, $headers);
    }

    public static function maxMb(): int
    {
        return (int) (self::MAX_KB / 1024);
    }
}
