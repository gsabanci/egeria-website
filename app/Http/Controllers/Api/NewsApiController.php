<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\News;
use App\Models\NewsCategory;
use App\Support\HtmlSanitizer;
use App\Support\NewsImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

/**
 * Marketing agent'ın haber gönderdiği uç. Kullanım: docs/news-api.md
 */
class NewsApiController extends Controller
{
    private const DEFAULT_CATEGORY = 'haberler';
    private const DETAIL_MAX_WIDTH = 1600;
    private const COVER_MAX_WIDTH = 900;

    /** GET /api/v1/news/categories — kategori listesi (token testi için de kullanılabilir) */
    public function categories(): JsonResponse
    {
        $data = NewsCategory::orderBy('slug')->get(['slug', 'name', 'lang_code'])
            ->groupBy('slug')
            ->map(function ($rows, $slug) {
                return ['slug' => $slug, 'names' => $rows->pluck('name', 'lang_code')];
            })
            ->values();

        return response()->json([
            'data' => $data,
            'languages' => $this->languages(),
            'default_category' => self::DEFAULT_CATEGORY,
        ]);
    }

    /** POST /api/v1/news — haber oluşturur */
    public function store(Request $r): JsonResponse
    {
        $data = $r->validate([
            'lang' => ['required', Rule::in($this->languages())],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:200'],
            'summary' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string', 'max:200000'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['published', 'draft'])],
            'image' => ['nullable', 'file', 'max:10240'],
            'image_url' => ['nullable', 'string', 'url', 'max:2048'],
            'cover_image' => ['nullable', 'file', 'max:10240'],
            'cover_image_url' => ['nullable', 'string', 'url', 'max:2048'],
        ]);

        if (!$r->hasFile('image') && empty($data['image_url'])) {
            return $this->error('Görsel zorunlu: "image" (dosya) ya da "image_url" gönderin.', 422, 'image');
        }

        // Kategori: slug + dil eşleşmeli
        $categorySlug = $data['category'] ?? self::DEFAULT_CATEGORY;
        $category = NewsCategory::where('slug', $categorySlug)->where('lang_code', $data['lang'])->first();
        if (!$category) {
            return $this->error('Kategori bulunamadı: "' . $categorySlug . '" (' . $data['lang'] . '). GET /api/v1/news/categories ile listeyi alın.', 422, 'category');
        }

        // Slug: verilmediyse başlıktan; aynı dilde varsa tekrar gönderim sayılır (409)
        $slug = Str::slug($data['slug'] ?? $data['title']);
        if ($slug === '') {
            return $this->error('Başlıktan geçerli bir slug üretilemedi; "slug" alanını gönderin.', 422, 'slug');
        }
        $existing = News::where('lang_code', $data['lang'])->where('slug', $slug)->first();
        if ($existing) {
            return response()->json([
                'message' => 'Bu dilde aynı slug ile bir haber zaten var; tekrar oluşturulmadı.',
                'data' => $this->present($existing),
            ], 409);
        }

        $content = HtmlSanitizer::clean($data['content']);
        if (trim(strip_tags($content)) === '') {
            return $this->error('İçerik temizlendikten sonra boş kaldı.', 422, 'content');
        }

        $saved = [];
        try {
            $image = $r->hasFile('image')
                ? NewsImage::fromUpload($r->file('image'), $slug, self::DETAIL_MAX_WIDTH)
                : NewsImage::fromUrl($data['image_url'], $slug, self::DETAIL_MAX_WIDTH);
            $saved[] = $image;

            if ($r->hasFile('cover_image')) {
                $cover = NewsImage::fromUpload($r->file('cover_image'), $slug . '-kapak', self::COVER_MAX_WIDTH);
            } elseif (!empty($data['cover_image_url'])) {
                $cover = NewsImage::fromUrl($data['cover_image_url'], $slug . '-kapak', self::COVER_MAX_WIDTH);
            } elseif ($r->hasFile('image')) {
                $cover = NewsImage::fromUpload($r->file('image'), $slug . '-kapak', self::COVER_MAX_WIDTH);
            } else {
                $cover = NewsImage::fromUrl($data['image_url'], $slug . '-kapak', self::COVER_MAX_WIDTH);
            }
            $saved[] = $cover;
        } catch (RuntimeException $e) {
            $this->deleteImages($saved);
            return $this->error($e->getMessage(), 422, 'image');
        }

        $news = new News();
        $news->news_guid = (string) Str::uuid();
        $news->nc_guid = $category->nc_guid;
        $news->lang_code = $data['lang'];
        $news->title = strip_tags($data['title']);
        $news->slug = $slug;
        $news->short_desc = strip_tags($data['summary']);
        $news->detail = $content;
        $news->image = $image;
        $news->coverimage = $cover;
        $news->is_active = ($data['status'] ?? 'published') === 'published' ? '1' : '0';
        // Admin panelindeki gibi: listenin en başına gelsin
        $first = News::orderBy('queue')->first();
        $news->queue = $first ? $first->queue - 1 : 0;

        try {
            $news->save();
        } catch (\Throwable $e) {
            $this->deleteImages($saved);
            Log::error('News API: kayıt hatası', ['error' => $e->getMessage()]);
            return $this->error('Haber kaydedilemedi.', 500);
        }

        Log::info('News API: haber oluşturuldu', ['id' => $news->id, 'lang' => $news->lang_code, 'slug' => $news->slug, 'status' => $news->is_active ? 'published' : 'draft']);

        return response()->json(['message' => 'Haber oluşturuldu.', 'data' => $this->present($news)], 201);
    }

    private function present(News $n): array
    {
        return [
            'id' => $n->id,
            'guid' => $n->news_guid,
            'lang' => $n->lang_code,
            'title' => $n->title,
            'slug' => $n->slug,
            'status' => (string) $n->is_active === '1' ? 'published' : 'draft',
            'url' => route('news_detail', $n->slug) . '?lang=' . $n->lang_code,
            'image_url' => NewsImage::publicUrl($n->image),
            'cover_image_url' => NewsImage::publicUrl($n->coverimage),
            'created_at' => optional($n->created_at)->toIso8601String(),
        ];
    }

    private function languages(): array
    {
        return Language::where('is_active', 1)->pluck('code')->map(function ($c) {
            return strtolower($c);
        })->values()->all();
    }

    private function deleteImages(array $names): void
    {
        foreach ($names as $name) {
            Storage::disk('public')->delete(NewsImage::FOLDER . '/' . $name);
        }
    }

    private function error(string $message, int $status, ?string $field = null): JsonResponse
    {
        $body = ['message' => $message];
        if ($field) {
            $body['errors'] = [$field => [$message]];
        }
        return response()->json($body, $status);
    }
}
