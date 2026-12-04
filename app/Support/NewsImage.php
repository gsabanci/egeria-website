<?php

namespace App\Support;

use GuzzleHttp\Client;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Haber API'sinden gelen görselleri (dosya ya da URL) doğrular, küçültür ve WebP olarak
 * storage/app/public/news_photos altına kaydeder. Görsel her durumda GD ile yeniden
 * kodlandığı için dosyaya gömülü zararlı içerik de atılmış olur.
 */
class NewsImage
{
    public const FOLDER = 'news_photos';

    private const MAX_BYTES = 10 * 1024 * 1024;   // 10 MB
    private const MAX_PIXELS = 40000000;          // ~40 MP; daha büyüğü bellek taşırır
    private const QUALITY = 82;

    /** @throws RuntimeException kullanıcıya gösterilebilir Türkçe mesajla */
    public static function fromUpload(UploadedFile $file, string $baseName, int $maxWidth): string
    {
        if (!$file->isValid()) {
            throw new RuntimeException('Görsel yüklenemedi.');
        }
        if ($file->getSize() > self::MAX_BYTES) {
            throw new RuntimeException('Görsel en fazla 10 MB olabilir.');
        }
        return self::store((string) file_get_contents($file->getRealPath()), $baseName, $maxWidth);
    }

    /** @throws RuntimeException */
    public static function fromUrl(string $url, string $baseName, int $maxWidth): string
    {
        return self::store(self::download($url), $baseName, $maxWidth);
    }

    public static function publicUrl(?string $fileName): ?string
    {
        return $fileName ? asset('storage/' . self::FOLDER . '/' . $fileName) : null;
    }

    private static function store(string $bytes, string $baseName, int $maxWidth): string
    {
        $info = @getimagesizefromstring($bytes);
        if ($info === false || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP], true)) {
            throw new RuntimeException('Görsel JPEG, PNG, GIF ya da WebP olmalı.');
        }
        [$width, $height] = $info;
        if ($width < 1 || $height < 1 || $width * $height > self::MAX_PIXELS) {
            throw new RuntimeException('Görsel boyutları geçersiz ya da çok büyük.');
        }

        $source = @imagecreatefromstring($bytes);
        if ($source === false) {
            throw new RuntimeException('Görsel okunamadı.');
        }

        $targetWidth = min($width, $maxWidth);
        $targetHeight = (int) round($height * $targetWidth / $width);

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        imagedestroy($source);

        $dir = storage_path('app/public/' . self::FOLDER);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = Str::limit(Str::slug($baseName), 60, '') . '-' . Str::random(10) . '.webp';
        $ok = imagewebp($canvas, $dir . '/' . $name, self::QUALITY);
        imagedestroy($canvas);

        if (!$ok) {
            throw new RuntimeException('Görsel kaydedilemedi.');
        }
        return $name;
    }

    /**
     * Görseli indirir. Sunucunun iç ağdaki adreslere istek atmasını (SSRF) önlemek için:
     * yalnızca https, alan adı yalnızca genel IP'lere çözülmeli, bağlantı doğrulanan IP'ye
     * sabitlenir, yönlendirme izlenmez, boyut ve süre sınırı vardır.
     */
    private static function download(string $url): string
    {
        $parts = parse_url($url);
        if (($parts['scheme'] ?? '') !== 'https' || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            throw new RuntimeException('Görsel adresi https:// ile başlamalı.');
        }
        $host = $parts['host'];
        $port = (int) ($parts['port'] ?? 443);
        if ($port !== 443) {
            throw new RuntimeException('Görsel adresi standart https portunu (443) kullanmalı.');
        }

        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);
        if (!$ips) {
            throw new RuntimeException('Görsel adresindeki alan adı çözümlenemedi.');
        }
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                throw new RuntimeException('Görsel adresi iç ağa işaret ediyor; izin verilmiyor.');
            }
        }

        $client = new Client([
            'timeout' => 15,
            'connect_timeout' => 5,
            'allow_redirects' => false,
            'http_errors' => false,
            'headers' => ['User-Agent' => 'EgeriaNewsImporter/1.0', 'Accept' => 'image/*'],
            'curl' => [CURLOPT_RESOLVE => [$host . ':443:' . $ips[0]]],
        ]);

        try {
            $response = $client->get($url, [
                'stream' => true,
            ]);
        } catch (\Throwable $e) {
            throw new RuntimeException('Görsel indirilemedi.');
        }

        $status = $response->getStatusCode();
        if ($status >= 300 && $status < 400) {
            throw new RuntimeException('Görsel adresi yönlendirme yapıyor; doğrudan görsel adresini gönderin.');
        }
        if ($status !== 200) {
            throw new RuntimeException('Görsel indirilemedi (HTTP ' . $status . ').');
        }
        $length = (int) $response->getHeaderLine('Content-Length');
        if ($length > self::MAX_BYTES) {
            throw new RuntimeException('Görsel en fazla 10 MB olabilir.');
        }

        $body = $response->getBody();
        $bytes = '';
        while (!$body->eof()) {
            $bytes .= $body->read(65536);
            if (strlen($bytes) > self::MAX_BYTES) {
                throw new RuntimeException('Görsel en fazla 10 MB olabilir.');
            }
        }
        return $bytes;
    }
}
