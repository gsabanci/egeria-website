# Haber API'si (marketing agent)

Marketing agent'ın siteye haber göndermesi için kullanılan uç. Her istek **tek dilde tek haber** oluşturur;
aynı haberi Türkçe, İngilizce ve Bulgarca yayınlamak için üç ayrı istek gönderilir.

## Kurulum

1. Bir token üretin (en az 32 karakter):
   ```bash
   php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
   ```
2. Sunucudaki `.env` dosyasına ekleyin, ardından `php artisan config:clear` çalıştırın:
   ```
   NEWS_API_TOKEN=<üretilen token>
   ```
3. Aynı token'ı agent panelinde saklayın. Token tanımlı değilse API `503` döner (kapalıdır).

Token'ı değiştirmek için `.env`'deki değeri güncellemek yeterli; eski token hemen geçersiz olur.

## Kimlik doğrulama

Her istekte:

```
Authorization: Bearer <NEWS_API_TOKEN>
```

Dakikada en fazla 30 istek kabul edilir (fazlası `429`).

## Uçlar

Taban adres: `https://egeria.com.tr/api/v1/news`

### `GET /categories`

Kategori ve dil listesini döner. Token'ı test etmek için de kullanılabilir.

```json
{
  "data": [
    { "slug": "haberler", "names": { "tr": "Haberler", "en": "News", "bg": "Новини" } },
    { "slug": "blog", "names": { "tr": "Blog", "en": "Blog", "bg": "Блог" } }
  ],
  "languages": ["tr", "en", "bg"],
  "default_category": "haberler"
}
```

### `POST /`

Haber oluşturur. Gövde `application/json` ya da (görsel dosyası gönderilecekse) `multipart/form-data` olabilir.

| Alan | Zorunlu | Açıklama |
|---|---|---|
| `lang` | evet | `tr`, `en` ya da `bg` |
| `title` | evet | Başlık, en fazla 255 karakter |
| `summary` | evet | Kart ve liste sayfalarında görünen kısa özet, en fazla 1000 karakter |
| `content` | evet | Haber metni (HTML). Aşağıdaki "İçerik kuralları"na göre temizlenir |
| `image` / `image_url` | biri zorunlu | Detay sayfası görseli: dosya **ya da** `https://` adresi |
| `cover_image` / `cover_image_url` | hayır | Liste kartı görseli; gönderilmezse ana görsel kullanılır |
| `category` | hayır | Kategori slug'ı (`GET /categories`); varsayılan `haberler` |
| `slug` | hayır | Adres parçası; verilmezse başlıktan üretilir |
| `status` | hayır | `published` (varsayılan, hemen yayında) ya da `draft` (sitede görünmez, admin panelinden yayına alınır) |

**Görseller:** JPEG, PNG, GIF ya da WebP; en fazla 10 MB. Sunucu görseli WebP'ye çevirir ve küçültür
(detay 1600 px, kart 900 px genişlik). `image_url` doğrudan görsel dosyasına işaret etmeli:
yalnızca `https`, yönlendirme yapan adresler kabul edilmez.

**İçerik kuralları:** Paragraf, başlık (`h2`–`h6`), liste, kalın/italik, bağlantı, görsel, tablo ve alıntı
etiketleri korunur. `style`/`class` öznitelikleri, `script`, `iframe`, form öğeleri ve `javascript:` bağlantıları
silinir. `<h1>` etiketleri `<h2>`'ye çevrilir (sayfa başlığı zaten h1).

#### Örnek: JSON + görsel adresi

```bash
curl -X POST https://egeria.com.tr/api/v1/news \
  -H "Authorization: Bearer $NEWS_API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "lang": "tr",
    "title": "IFS Cloud ile üretimde dijital dönüşüm",
    "summary": "IFS Cloud ile üretim süreçlerini nasıl hızlandırdık?",
    "content": "<p>Giriş paragrafı...</p><h2>Ara başlık</h2><ul><li>Madde</li></ul>",
    "category": "blog",
    "image_url": "https://cdn.ornek.com/gorsel.jpg"
  }'
```

#### Örnek: dosya yükleme

```bash
curl -X POST https://egeria.com.tr/api/v1/news \
  -H "Authorization: Bearer $NEWS_API_TOKEN" \
  -F lang=en \
  -F "title=Digital transformation in manufacturing with IFS Cloud" \
  -F "summary=How we accelerated production with IFS Cloud" \
  --form-string "content=<p>Intro...</p>" \
  -F image=@banner.jpg \
  -F cover_image=@card.jpg
```

## Yanıtlar

| Kod | Anlamı |
|---|---|
| `201` | Haber oluşturuldu |
| `409` | Aynı dilde aynı slug'la haber zaten var; yeni kayıt açılmadı, mevcut haber döner |
| `422` | Eksik/hatalı alan (ayrıntı `errors` içinde) |
| `401` | Token yok ya da yanlış |
| `429` | İstek sınırı aşıldı |
| `503` | Sunucuda `NEWS_API_TOKEN` tanımlı değil |

Başarılı yanıt:

```json
{
  "message": "Haber oluşturuldu.",
  "data": {
    "id": 192,
    "guid": "5c2633e5-...",
    "lang": "tr",
    "title": "IFS Cloud ile üretimde dijital dönüşüm",
    "slug": "ifs-cloud-ile-uretimde-dijital-donusum",
    "status": "published",
    "url": "https://egeria.com.tr/haber-detay/ifs-cloud-ile-uretimde-dijital-donusum?lang=tr",
    "image_url": "https://egeria.com.tr/storage/news_photos/....webp",
    "cover_image_url": "https://egeria.com.tr/storage/news_photos/....webp",
    "created_at": "2026-12-04T09:07:39+00:00"
  }
}
```

## Agent için öneriler

- **Tekrar denemek güvenli:** zaman aşımında aynı isteği yeniden gönderin; haber zaten oluştuysa `409` ile
  mevcut kayıt döner, çift haber oluşmaz.
- Üç dilde yayınlarken her dil için aynı `slug`'ı kullanın; dil sürümleri böylece aynı adreste buluşur.
- İlk denemelerde `"status": "draft"` gönderip haberi admin panelinden kontrol ederek yayına almanız önerilir.
