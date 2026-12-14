<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Haber API'si için "Authorization: Bearer <NEWS_API_TOKEN>" kontrolü.
 * Token .env'de tanımlı değilse (ya da çok kısaysa) API tamamen kapalı kalır.
 */
class VerifyNewsApiToken
{
    private const MIN_TOKEN_LENGTH = 32;

    public function handle(Request $request, Closure $next)
    {
        // Doğrulama hataları yönlendirme yerine her zaman JSON dönsün
        $request->headers->set('Accept', 'application/json');

        $expected = (string) config('services.news_api.token');

        if (strlen($expected) < self::MIN_TOKEN_LENGTH) {
            return response()->json(['message' => 'Haber API\'si yapılandırılmamış.'], 503);
        }

        $given = (string) $request->bearerToken();
        if ($given === '' || !hash_equals($expected, $given)) {
            Log::warning('News API: geçersiz token', ['ip' => $request->ip()]);
            return response()->json(['message' => 'Yetkisiz istek.'], 401);
        }

        return $next($request);
    }
}
