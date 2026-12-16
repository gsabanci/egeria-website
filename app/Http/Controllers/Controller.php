<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use App\Models\StaticText;
use App\Support\EmailCheck;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\App;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Str;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /** Görsel yüklemelerinde izin verilen uzantılar */
    protected const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

    /** Doküman yüklemelerinde izin verilen uzantılar */
    protected const DOCUMENT_EXTENSIONS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

    /**
     * Ziyaretçiye gösterilen form mesajlarını sayfa diline göre getirir (Admin > Statik Metinler).
     * Metin bulunamazsa verilen Türkçe yedek metin kullanılır.
     */
    protected function localText(string $key, string $fallback): string
    {
        $v = StaticText::where('key', $key)->where('lang_code', App::getLocale())->value('value');
        return trim(strip_tags((string) $v)) ?: $fallback;
    }

    /**
     * Formlardaki e-posta adresi için ziyaretçiye gösterilecek hata mesajı; adres uygunsa null.
     * Yaygın sağlayıcılarda yazım hatası varsa doğrusu önerilir: "... Bunu mu demek istediniz: ahmet@gmail.com?"
     * Alan adı e-posta alamıyorsa (ör. "gmial.con") adresin kontrol edilmesi istenir.
     */
    protected function emailProblem(?string $email): ?string
    {
        $base = $this->localText('eposta-hata-kontrol', 'Lütfen e-posta adresinizi kontrol edin.');

        $suggestion = EmailCheck::suggestion($email);
        if ($suggestion) {
            return $base . ' ' . str_replace(':email', $suggestion,
                $this->localText('eposta-oneri', 'Bunu mu demek istediniz: :email?'));
        }

        return EmailCheck::domainAcceptsMail($email) ? null : $base;
    }

    /**
     * Yüklenen dosyayı storage/app/public/{$folder} altına benzersiz bir isimle kaydeder
     * ve kaydedilen dosya adını döndürür.
     *
     * Orijinal dosya adı olduğu gibi kullanılmaz: böylece aynı isimli dosyalar birbirinin
     * üzerine yazmaz ve .php gibi çalıştırılabilir dosyalar sunucuya yüklenemez.
     */
    protected function storeUpload(UploadedFile $file, string $folder, array $allowedExtensions = self::IMAGE_EXTENSIONS): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (!$file->isValid() || !in_array($extension, $allowedExtensions, true)) {
            abort(422, 'Geçersiz dosya türü. İzin verilenler: ' . implode(', ', $allowedExtensions));
        }

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'dosya';
        $fileName = Str::limit($baseName, 50, '') . '-' . Str::random(12) . '.' . $extension;

        $file->move(storage_path('app/public/' . trim($folder, '/') . '/'), $fileName);

        return $fileName;
    }
}
